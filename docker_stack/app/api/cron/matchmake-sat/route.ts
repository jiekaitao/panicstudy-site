import { NextResponse } from 'next/server';
import { db } from '@/lib/db';
import { SATMatcher } from '@/lib/matching/sat-matcher';
import { SessionCreator } from '@/lib/matching/session-creator';
import { verifySignature } from '@/lib/cron/verify';

export const runtime = 'nodejs';
export const maxDuration = 300; // 5 minutes max

/**
 * SAT/ACT Matchmaking Cron Job
 * Runs periodically to match tutors with tutees for SAT tutoring sessions
 */
export async function GET(request: Request) {
  try {
    // Verify the request is from our cron service
    const signature = request.headers.get('x-cron-signature');
    if (!verifySignature(signature)) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    console.log('Starting SAT matchmaking process...');
    
    // Get all active clubs with SAT tutoring enabled
    const activeClubs = await db
      .selectFrom('clubs')
      .select(['club_id', 'club_name'])
      .where('status', '>', 0)
      .where('sep_sat', '=', 1)
      .execute();

    console.log(`Found ${activeClubs.length} clubs with SAT tutoring enabled`);

    const results = {
      processed: 0,
      matches: 0,
      errors: 0,
      details: [] as any[]
    };

    // Process each club
    for (const club of activeClubs) {
      try {
        console.log(`\nProcessing club ${club.club_id}: ${club.club_name}`);
        
        const matcher = new SATMatcher(club.club_id);
        const matchResult = await matcher.matchmake();

        if (matchResult) {
          // Get session configuration
          const sessionCreator = new SessionCreator();
          const sessionLength = await sessionCreator.getSessionLength(club.club_id, 'SAT');
          
          const config = {
            type: 'SAT' as const,
            club_id: club.club_id,
            length: sessionLength,
            math_tutor_rating: '', // These could be populated with actual ratings if needed
            grammar_tutor_rating: ''
          };

          // Create the session
          const sessionId = await sessionCreator.createSATSession(matchResult, config);
          
          if (sessionId) {
            results.matches++;
            results.details.push({
              club_id: club.club_id,
              session_id: sessionId,
              tutors: 2,
              tutees: matchResult.tutees.length
            });

            // Log wait time statistics
            const waitStats = matcher.getWaitTimeStats(matchResult.tutees);
            if (waitStats) {
              console.log(`Longest wait: ${waitStats.longest.hours.toFixed(1)} hours (User ${waitStats.longest.userId})`);
              console.log(`Shortest wait: ${waitStats.shortest.hours.toFixed(1)} hours (User ${waitStats.shortest.userId})`);
            }
          }
        }

        results.processed++;
      } catch (error) {
        console.error(`Error processing club ${club.club_id}:`, error);
        results.errors++;
      }
    }

    console.log('\nMatchmaking complete:', results);

    return NextResponse.json({
      success: true,
      timestamp: new Date().toISOString(),
      results
    });

  } catch (error) {
    console.error('Fatal error in SAT matchmaking:', error);
    return NextResponse.json(
      { 
        error: 'Internal server error',
        message: error instanceof Error ? error.message : 'Unknown error'
      },
      { status: 500 }
    );
  }
}

// Health check endpoint
export async function HEAD() {
  return new NextResponse(null, { status: 200 });
}