import { db } from '@/lib/db';
import { MatchingResult, SessionConfig } from './types';
import { sendEmail } from '@/lib/email';
import crypto from 'crypto';

export class SessionCreator {
  /**
   * Create a new SAT session after successful matching
   */
  async createSATSession(
    matchResult: MatchingResult,
    config: SessionConfig
  ): Promise<number | null> {
    const { mathTutor, grammarTutor, tutees } = matchResult;

    if (!mathTutor || !grammarTutor || tutees.length === 0) {
      console.error('Invalid match result for session creation');
      return null;
    }

    // Prepare tutee IDs as JSON
    const tuteeIds = tutees.reduce((acc, tutee) => {
      acc[tutee.user_id] = tutee.composite_score || 0;
      return acc;
    }, {} as Record<number, number>);

    // Randomly assign tutor1 and tutor2 positions
    const randomOrder = Math.random() < 0.5;
    const tutor1 = randomOrder ? mathTutor.user_id : grammarTutor.user_id;
    const tutor2 = randomOrder ? grammarTutor.user_id : mathTutor.user_id;

    try {
      // Insert the new session
      const result = await db
        .insertInto('sep_sessions')
        .values({
          type: config.type,
          id_tutor_math: mathTutor.user_id,
          id_tutor_grammar: grammarTutor.user_id,
          id_tutee: JSON.stringify(tuteeIds),
          time_stamp: Math.floor(Date.now() / 1000),
          math_tutor_rating: config.math_tutor_rating,
          grammar_tutor_rating: config.grammar_tutor_rating,
          club_id: config.club_id,
          tutor1,
          tutor2,
          length: config.length,
          status: 'pending', // Initial status
          tutee_survey_hash: this.generateSurveyHash()
        })
        .executeTakeFirst();

      const sessionId = Number(result.insertId);

      if (sessionId) {
        console.log(`Created new SAT session with ID: ${sessionId}`);
        
        // Update participant statuses
        await this.updateParticipantStatuses(matchResult, sessionId);
        
        // Send notification emails
        await this.sendNotificationEmails(matchResult, sessionId);
        
        return sessionId;
      }

      return null;
    } catch (error) {
      console.error('Error creating SAT session:', error);
      return null;
    }
  }

  /**
   * Update tutor and tutee statuses after session creation
   */
  private async updateParticipantStatuses(
    matchResult: MatchingResult,
    sessionId: number
  ): Promise<void> {
    const { mathTutor, grammarTutor, tutees } = matchResult;

    // Update tutor statuses
    const tutorIds = [mathTutor!.user_id, grammarTutor!.user_id];
    
    await db
      .updateTable('tutors')
      .set({ 
        status: 'tutoring',
        last_sep_session_id: sessionId
      })
      .where('user_id', 'in', tutorIds)
      .execute();

    // Update tutee statuses
    const tuteeIds = tutees.map(t => t.user_id);
    
    await db
      .updateTable('tutees')
      .set({ 
        status: 'SAT.active',
        last_sep_session_id: sessionId
      })
      .where('user_id', 'in', tuteeIds)
      .execute();

    console.log(`Updated statuses for ${tutorIds.length} tutors and ${tuteeIds.length} tutees`);
  }

  /**
   * Send notification emails to all session participants
   */
  private async sendNotificationEmails(
    matchResult: MatchingResult,
    sessionId: number
  ): Promise<void> {
    const { mathTutor, grammarTutor, tutees } = matchResult;

    // Get all participant emails
    const userIds = [
      mathTutor!.user_id,
      grammarTutor!.user_id,
      ...tutees.map(t => t.user_id)
    ];

    const users = await db
      .selectFrom('users')
      .select(['id', 'email', 'name'])
      .where('id', 'in', userIds)
      .execute();

    // Send emails to each participant
    let emailCount = 0;
    
    for (const user of users) {
      try {
        await sendEmail({
          to: user.email,
          subject: 'SAT Tutoring Match Found',
          template: 'newSEPsession',
          data: {
            name: user.name,
            sessionId,
            sessionUrl: `${process.env.NEXT_PUBLIC_APP_URL}/c/session/${sessionId}`
          }
        });
        emailCount++;
      } catch (error) {
        console.error(`Failed to send email to user ${user.id}:`, error);
      }
    }

    console.log(`Sent ${emailCount} notification emails`);
  }

  /**
   * Generate a unique survey hash for the session
   */
  private generateSurveyHash(): string {
    return crypto.createHash('md5')
      .update(`${Date.now()}-${Math.random()}`)
      .digest('hex');
  }

  /**
   * Get session length configuration for a club
   */
  async getSessionLength(clubId: number, type: 'SAT' | 'ACT'): Promise<number> {
    const result = await db
      .selectFrom('clubs')
      .select(`sep_${type.toLowerCase()}_length as length`)
      .where('club_id', '=', clubId)
      .executeTakeFirst();

    // Default to 60 minutes if not configured
    return result?.length || 60;
  }
}