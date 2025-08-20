import { Tutor, Tutee, MatchingResult, TutorTuteeRatio } from './types';
import { db } from '@/lib/db';

export class SATMatcher {
  private readonly OPTIMAL_RATIO = 0.4; // 2 tutors per 5 tutees
  private readonly MIN_TUTEES = 2;
  private readonly MAX_TUTEES = 6;
  private readonly WAIT_TIME_OVERRIDE_HOURS = 24; // 24 hours
  private readonly LONG_WAIT_TIME_HOURS = 48; // 48 hours
  
  constructor(private clubId: number) {}

  /**
   * Main matching algorithm that finds optimal tutor-tutee groups
   */
  async matchmake(): Promise<MatchingResult | null> {
    console.log(`-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-`);
    console.log(`Function iteration started with club_id ${this.clubId}`);
    console.log('');

    // Get math tutor
    const mathTutor = await this.getMathTutor();
    if (!mathTutor) {
      console.log('No math tutor found... Ending this iteration.');
      return null;
    }

    // Get grammar tutor
    const grammarTutor = await this.getGrammarTutor();
    if (!grammarTutor) {
      console.log('No grammar tutor found... Ending this iteration.');
      return null;
    }

    // Get waiting tutees
    const waitingTutees = await this.getWaitingTutees();
    if (waitingTutees.length < this.MIN_TUTEES) {
      console.log(`Not enough tutees (${waitingTutees.length}). Minimum is ${this.MIN_TUTEES}.`);
      return null;
    }

    // Calculate tutor/tutee ratio
    const ratio = this.calculateRatio(2, waitingTutees.length); // 2 tutors (math + grammar)
    
    // Select optimal tutees based on composite scores and wait time
    const selectedTutees = await this.selectOptimalTutees(waitingTutees, ratio);
    
    if (!selectedTutees || selectedTutees.length < this.MIN_TUTEES) {
      console.log('Could not select enough tutees for a session.');
      return null;
    }

    console.log(`\nMatching complete:`);
    console.log(`Ratio: ${ratio.ratio}`);
    console.log(`Tutor Count: 2`);
    console.log(`Tutee Count: ${waitingTutees.length}`);
    console.log(`Math Tutor User ID: ${mathTutor.user_id}`);
    console.log(`Grammar Tutor User ID: ${grammarTutor.user_id}`);
    console.log(`Selected ${selectedTutees.length} tutees for session`);

    return {
      mathTutor,
      grammarTutor,
      tutees: selectedTutees
    };
  }

  /**
   * Get the math tutor with the oldest enlistment time
   */
  private async getMathTutor(): Promise<Tutor | null> {
    const result = await db
      .selectFrom('tutors')
      .innerJoin('users', 'tutors.user_id', 'users.id')
      .select([
        'tutors.user_id',
        'tutors.time_enlisted',
        'tutors.enlisted_as',
        'tutors.status',
        'users.club_id'
      ])
      .where('users.club_id', '=', this.clubId)
      .where('tutors.status', '=', 'enlisted')
      .where('tutors.enlisted_as', '=', 'SAT.MATH')
      .orderBy('tutors.time_enlisted', 'asc')
      .limit(1)
      .executeTakeFirst();

    return result as Tutor | null;
  }

  /**
   * Get the grammar tutor with the oldest enlistment time
   */
  private async getGrammarTutor(): Promise<Tutor | null> {
    const result = await db
      .selectFrom('tutors')
      .innerJoin('users', 'tutors.user_id', 'users.id')
      .select([
        'tutors.user_id',
        'tutors.time_enlisted',
        'tutors.enlisted_as',
        'tutors.status',
        'users.club_id'
      ])
      .where('users.club_id', '=', this.clubId)
      .where('tutors.status', '=', 'enlisted')
      .where('tutors.enlisted_as', '=', 'SAT.GRAMMAR')
      .orderBy('tutors.time_enlisted', 'asc')
      .limit(1)
      .executeTakeFirst();

    return result as Tutor | null;
  }

  /**
   * Get all waiting tutees ordered by enlistment time
   */
  private async getWaitingTutees(): Promise<Tutee[]> {
    const results = await db
      .selectFrom('tutees')
      .innerJoin('users', 'tutees.user_id', 'users.id')
      .select([
        'tutees.user_id',
        'tutees.time_enlisted',
        'tutees.status',
        'tutees.sat_math_score',
        'tutees.sat_randg_score',
        'users.club_id'
      ])
      .where('users.club_id', '=', this.clubId)
      .where('tutees.status', '=', 'SAT.waiting')
      .orderBy('tutees.time_enlisted', 'asc')
      .execute();

    // Calculate composite scores
    return results.map(tutee => ({
      ...tutee,
      composite_score: this.calculateCompositeScore(tutee)
    })) as Tutee[];
  }

  /**
   * Calculate composite SAT score (math + reading/writing)
   */
  private calculateCompositeScore(tutee: { sat_math_score: number; sat_randg_score: number }): number {
    return (tutee.sat_math_score || 0) + (tutee.sat_randg_score || 0);
  }

  /**
   * Calculate tutor to tutee ratio
   */
  private calculateRatio(tutorCount: number, tuteeCount: number): TutorTuteeRatio {
    const ratio = tutorCount / tuteeCount;
    return { ratio, tutorCount, tuteeCount };
  }

  /**
   * Select optimal tutees based on composite scores and wait times
   */
  private async selectOptimalTutees(
    tutees: Tutee[], 
    ratio: TutorTuteeRatio
  ): Promise<Tutee[] | null> {
    if (tutees.length === 0) return null;

    // Get the oldest 8 tutees or all if less than 8
    const upperLimit = Math.min(tutees.length, 8);
    const potentialTutees = tutees.slice(0, upperLimit);

    // Filter out tutees with no scores
    const scoredTutees = potentialTutees.filter(t => t.composite_score && t.composite_score > 0);
    
    // Sort by composite score (lowest first - those who need help most)
    scoredTutees.sort((a, b) => (a.composite_score || 0) - (b.composite_score || 0));

    // Determine optimal group size based on ratio
    let targetGroupSize: number;
    
    if (ratio.ratio >= 1.0) {
      // More tutors than tutees - allow 2 tutees minimum
      targetGroupSize = 2;
    } else if (ratio.ratio > this.OPTIMAL_RATIO) {
      // Less than optimal - 4 tutees per session
      targetGroupSize = 4;
    } else if (ratio.ratio === this.OPTIMAL_RATIO) {
      // Optimal ratio - 5 tutees per session
      targetGroupSize = 5;
    } else {
      // Too many tutees - 6 tutees per session
      targetGroupSize = 6;
    }

    // Adjust based on available tutees
    targetGroupSize = Math.min(targetGroupSize, scoredTutees.length);
    
    // Select the lowest scoring tutees (those who need help most)
    let finalTutees = scoredTutees.slice(0, targetGroupSize);

    // Check for long wait time override
    if (tutees.length > 0) {
      const oldestTutee = tutees[0]; // Already sorted by time_enlisted
      const waitTimeHours = (Date.now() / 1000 - oldestTutee.time_enlisted) / 3600;
      
      if (waitTimeHours >= this.LONG_WAIT_TIME_HOURS) {
        // Someone has been waiting for 48+ hours
        const isOldestIncluded = finalTutees.some(t => t.user_id === oldestTutee.user_id);
        
        if (!isOldestIncluded && finalTutees.length > 0) {
          // Replace the highest scoring tutee with the longest waiting one
          finalTutees[finalTutees.length - 1] = oldestTutee;
          console.log(`\nPriority override: Including tutee ${oldestTutee.user_id} who has waited ${waitTimeHours.toFixed(1)} hours`);
        }
      }
    }

    // Check if we need to apply wait time override for small groups
    if (finalTutees.length < 4 && finalTutees.length >= this.MIN_TUTEES) {
      const avgWaitTime = await this.checkAverageWaitTime(finalTutees);
      if (!avgWaitTime) {
        console.log('Minimum tutee requirement not met - average wait time too short.');
        return null;
      }
    }

    return finalTutees;
  }

  /**
   * Check if average wait time exceeds 24 hours (for override)
   */
  private async checkAverageWaitTime(tutees: Tutee[]): Promise<boolean> {
    if (tutees.length === 0) return false;

    const totalWaitTime = tutees.reduce((sum, tutee) => {
      const waitTimeSeconds = Date.now() / 1000 - tutee.time_enlisted;
      return sum + waitTimeSeconds;
    }, 0);

    const avgWaitTimeHours = (totalWaitTime / tutees.length) / 3600;
    
    if (avgWaitTimeHours >= this.WAIT_TIME_OVERRIDE_HOURS) {
      console.log(`\nMinimum tutee requirement is overridable. Average wait time: ${avgWaitTimeHours.toFixed(1)} hours`);
      return true;
    }

    return false;
  }

  /**
   * Get longest and shortest wait times for logging
   */
  getWaitTimeStats(tutees: Tutee[]): { 
    longest: { hours: number; userId: number };
    shortest: { hours: number; userId: number };
  } | null {
    if (tutees.length === 0) return null;

    const now = Date.now() / 1000;
    const waitTimes = tutees.map(t => ({
      userId: t.user_id,
      hours: (now - t.time_enlisted) / 3600
    }));

    waitTimes.sort((a, b) => b.hours - a.hours);

    return {
      longest: waitTimes[0],
      shortest: waitTimes[waitTimes.length - 1]
    };
  }
}