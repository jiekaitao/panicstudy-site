# SAT/ACT Matching System

This directory contains the TypeScript implementation of the SAT/ACT tutoring matching algorithm, converted from the original PHP implementation.

## Overview

The matching system automatically pairs SAT tutors with tutees based on:
- Composite SAT scores (math + reading/writing)
- Wait time prioritization
- Optimal tutor:tutee ratios
- Club-specific settings

## Algorithm Details

### Key Features

1. **Tutor Selection**: Selects the oldest enlisted math and grammar tutors
2. **Tutee Selection**: Prioritizes tutees with lowest composite scores (those needing most help)
3. **Group Sizing**: 
   - Optimal: 2 tutors to 5 tutees (0.4 ratio)
   - Range: 2-6 tutees per session
   - Adjusts based on availability
4. **Wait Time Override**: 
   - 48+ hour wait: Forces inclusion in next session
   - 24+ hour average wait: Allows smaller groups (2-3 tutees)

### Matching Process

1. Find available math tutor (oldest enlisted)
2. Find available grammar tutor (oldest enlisted)
3. Get all waiting tutees ordered by enlistment time
4. Calculate composite scores for each tutee
5. Select lowest-scoring tutees (up to 8 candidates)
6. Determine optimal group size based on tutor:tutee ratio
7. Apply wait time overrides if necessary
8. Create session and update participant statuses
9. Send notification emails to all participants

## Usage

### Manual Trigger (Development)

```bash
# Set environment variable to skip cron auth in development
SKIP_CRON_AUTH=true

# Trigger the matchmaking endpoint
curl -X GET http://localhost:3000/api/cron/matchmake-sat \
  -H "x-cron-signature: dev-signature"
```

### Production Setup (Vercel)

Add to `vercel.json`:

```json
{
  "crons": [{
    "path": "/api/cron/matchmake-sat",
    "schedule": "*/15 * * * *"
  }]
}
```

Set environment variable:
```
CRON_SECRET=your-secret-key
```

## Database Schema

The system expects these tables:

- `tutors`: Enlisted tutors with status and specialty
- `tutees`: Students waiting for tutoring with SAT scores
- `sep_sessions`: Session records
- `users`: User information including club_id
- `clubs`: Club settings including SAT tutoring configuration

## Configuration

Session length and other settings are stored per club in the `clubs` table:
- `sep_sat`: Whether SAT tutoring is enabled (0/1)
- `sep_sat_length`: Session length in minutes

## Files

- `types.ts`: TypeScript interfaces for the matching system
- `sat-matcher.ts`: Core matching algorithm
- `session-creator.ts`: Creates sessions and handles notifications
- `scheduler.ts`: Cron job configuration
- `verify.ts`: Cron authentication utilities