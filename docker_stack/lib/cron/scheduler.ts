import crypto from 'crypto';

/**
 * Cron job configuration for the application
 */
export const cronJobs = {
  // SAT/ACT Matchmaking - runs every 15 minutes
  'matchmake-sat': {
    schedule: '*/15 * * * *', // Every 15 minutes
    endpoint: '/api/cron/matchmake-sat',
    description: 'Match SAT tutors with tutees'
  },
  
  // Add other cron jobs here as needed
} as const;

/**
 * Generate a signature for cron requests
 */
export function generateCronSignature(timestamp: number): string {
  const secret = process.env.CRON_SECRET || 'default-secret';
  const data = `${timestamp}-${secret}`;
  return crypto.createHash('sha256').update(data).digest('hex');
}

/**
 * Cron job runner for local development
 * In production, use a service like Vercel Cron or AWS EventBridge
 */
export class CronRunner {
  private intervals: Map<string, NodeJS.Timeout> = new Map();

  start() {
    if (process.env.NODE_ENV === 'production') {
      console.log('Cron jobs should be configured in production environment');
      return;
    }

    console.log('Starting local cron jobs...');

    // For local development, we'll use a simple interval
    // In production, this would be handled by Vercel Cron or similar
    const runMatchmaking = async () => {
      const timestamp = Date.now();
      const signature = generateCronSignature(timestamp);
      
      try {
        const response = await fetch(`http://localhost:3000/api/cron/matchmake-sat`, {
          headers: {
            'x-cron-signature': signature,
            'x-cron-timestamp': timestamp.toString()
          }
        });

        if (!response.ok) {
          console.error('Matchmaking cron failed:', response.statusText);
        } else {
          const result = await response.json();
          console.log('Matchmaking cron completed:', result);
        }
      } catch (error) {
        console.error('Error running matchmaking cron:', error);
      }
    };

    // Run every 15 minutes
    const interval = setInterval(runMatchmaking, 15 * 60 * 1000);
    this.intervals.set('matchmake-sat', interval);

    // Run once immediately for testing
    if (process.env.RUN_CRON_IMMEDIATELY === 'true') {
      runMatchmaking();
    }
  }

  stop() {
    this.intervals.forEach(interval => clearInterval(interval));
    this.intervals.clear();
    console.log('Stopped all cron jobs');
  }
}

// Singleton instance
export const cronRunner = new CronRunner();