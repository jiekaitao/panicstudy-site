# PanicStudy Data Migration Guide

This guide provides comprehensive instructions for migrating data from the legacy PHP/MySQL application to the new Next.js/PostgreSQL application.

## Table of Contents

1. [Overview](#overview)
2. [Prerequisites](#prerequisites)
3. [Pre-Migration Checklist](#pre-migration-checklist)
4. [Migration Process](#migration-process)
5. [Post-Migration Tasks](#post-migration-tasks)
6. [Verification](#verification)
7. [Rollback Plan](#rollback-plan)
8. [Troubleshooting](#troubleshooting)

## Overview

The migration process transfers all data from MySQL to PostgreSQL while:
- Converting password hashes from MD5+salt to bcrypt
- Maintaining referential integrity
- Preserving all relationships
- Updating sequences for auto-increment fields
- Creating audit trails for verification

## Prerequisites

### 1. System Requirements

- Node.js 18+ installed
- Docker and Docker Compose installed
- At least 2GB free disk space
- Network access to both databases

### 2. Database Access

Both databases must be accessible:

```bash
# MySQL Connection (Legacy)
MYSQL_HOST=localhost
MYSQL_PORT=3306
MYSQL_USER=ps_host
MYSQL_PASSWORD=password
MYSQL_DATABASE=panicstudy

# PostgreSQL Connection (New)
DATABASE_URL=postgresql://ps_user:password@localhost:5432/panicstudy
```

### 3. Dependencies

Install all required dependencies:

```bash
npm install
npm install -D mysql2  # If not already installed
```

### 4. Database Preparation

Ensure PostgreSQL has the target database:

```bash
createdb -h localhost -U ps_user panicstudy
```

## Pre-Migration Checklist

Complete these steps before starting migration:

- [ ] **Notify users**: Inform about planned downtime
- [ ] **Stop legacy application**: Prevent new data during migration
- [ ] **Backup MySQL database**: 
  ```bash
  mysqldump -h localhost -u ps_host -p panicstudy > backup_mysql_$(date +%Y%m%d_%H%M%S).sql
  ```
- [ ] **Document current stats**: Record user counts, session counts, etc.
- [ ] **Test database connections**: Verify both MySQL and PostgreSQL are accessible
- [ ] **Review disk space**: Ensure sufficient space for migration logs

## Migration Process

### Step 1: Prepare the Target Database

1. **Start PostgreSQL**:
   ```bash
   docker-compose up -d postgres
   ```

2. **Create database schema**:
   ```bash
   npm run prisma:generate
   npm run prisma:db:push
   ```

3. **Verify schema**:
   ```bash
   npm run prisma:studio
   # Check that all tables are created
   ```

### Step 2: Run Pre-Migration Checks

1. **Test database connections**:
   ```bash
   # Test MySQL connection
   mysql -h $MYSQL_HOST -u $MYSQL_USER -p$MYSQL_PASSWORD $MYSQL_DATABASE -e "SELECT COUNT(*) FROM users;"
   
   # Test PostgreSQL connection
   psql -h localhost -U ps_user -d panicstudy -c "SELECT COUNT(*) FROM users;"
   ```

2. **Check for data anomalies**:
   ```bash
   # Check for orphaned records in MySQL
   mysql -h localhost -u ps_host -p panicstudy -e "
   SELECT COUNT(*) as orphaned_sessions 
   FROM tutor_sessions 
   WHERE tutor_id NOT IN (SELECT id FROM users);
   "
   ```

### Step 3: Execute the Migration

1. **Set migration environment**:
   ```bash
   export NODE_ENV=migration
   export MIGRATION_BATCH_SIZE=1000  # Adjust based on data size
   ```

2. **Run the migration script**:
   ```bash
   npm run migrate:data
   ```

3. **Monitor progress**:
   The migration will display real-time progress:
   ```
   Migrating schools... 150/150 ✓
   Migrating users... 5000/5000 ✓
   Migrating subjects... 25/25 ✓
   ...
   ```

### Step 4: Verify Migration Success

1. **Run automated verification**:
   ```bash
   npm run migrate:verify
   ```

2. **Review verification report**:
   ```
   ================================================================================
   MIGRATION VERIFICATION REPORT
   ================================================================================
   
   Record Count Verification:
   ------------------------------------------------------------
   Table                    MySQL     PostgreSQL  Status
   ------------------------------------------------------------
   schools                  150       150         ✓ PASS
   users                    5000      5000        ✓ PASS
   tutor_sessions          2500      2500        ✓ PASS
   ...
   
   Overall Status: ✓ ALL TESTS PASSED
   ```

3. **Manual spot checks**:
   ```sql
   -- Check a specific user
   SELECT * FROM users WHERE email = 'known.user@school.edu';
   
   -- Verify relationships
   SELECT COUNT(*) FROM tutor_sessions ts
   JOIN users u ON ts.tutor_id = u.id
   WHERE u.user_type = 'tutor';
   ```

### Step 5: Test Application Functionality

1. **Start the application**:
   ```bash
   npm run dev
   ```

2. **Test critical paths**:
   - [ ] User login with temporary password
   - [ ] Create new tutoring session
   - [ ] Reserve existing session
   - [ ] View session history
   - [ ] Access blog posts
   - [ ] Club membership features
   - [ ] Admin dashboard access

3. **Run integration tests**:
   ```bash
   npm run test:e2e
   ```

### Step 6: Password Migration Strategy

All users receive temporary passwords: `TempPass{userId}!`

#### Immediate Actions:

1. **Enable password reset flow**:
   - Add banner on login page about password reset
   - Auto-detect temporary password pattern
   - Force password change on first login

2. **Bulk email notification**:
   ```bash
   # Generate email list from migration
   psql -h localhost -U ps_user panicstudy -c "
   SELECT email, first_name, last_name 
   FROM users 
   WHERE verified = true
   " > users_to_notify.csv
   ```

3. **Progressive migration**:
   - Track password reset completion
   - Send reminders after 3, 7, and 14 days
   - Disable accounts after 30 days if not reset

## Post-Migration Tasks

### 1. Production Cutover

1. **Update DNS/Load Balancer**:
   ```bash
   # Update A records or CNAME
   # Point domain to new application servers
   ```

2. **Enable SSL certificates**:
   ```bash
   # If using Let's Encrypt
   certbot --nginx -d panicstudy.com -d www.panicstudy.com
   ```

3. **Configure monitoring**:
   - Set up application monitoring (e.g., New Relic, DataDog)
   - Configure error tracking (e.g., Sentry)
   - Set up uptime monitoring

### 2. Performance Optimization

1. **Analyze PostgreSQL tables**:
   ```sql
   ANALYZE;  -- Update table statistics
   ```

2. **Create missing indexes**:
   ```sql
   -- Example: Add index for session lookups
   CREATE INDEX idx_sessions_date_status 
   ON tutor_sessions(session_date, status) 
   WHERE status = 'scheduled';
   ```

3. **Configure connection pooling**:
   ```javascript
   // In prisma configuration
   datasources: {
     db: {
       url: env("DATABASE_URL"),
       connectionLimit: 20
     }
   }
   ```

### 3. Monitoring and Maintenance

1. **Set up automated backups**:
   ```bash
   # Daily backup cron job
   0 2 * * * pg_dump -h localhost -U ps_user panicstudy | gzip > /backups/panicstudy_$(date +\%Y\%m\%d).sql.gz
   ```

2. **Monitor key metrics**:
   - User login success rate
   - Session creation/reservation rates
   - Database query performance
   - Application response times

3. **Track migration success**:
   ```sql
   -- Password reset progress
   SELECT 
     COUNT(*) FILTER (WHERE user_password LIKE '$2a$%') as reset_complete,
     COUNT(*) FILTER (WHERE user_password NOT LIKE '$2a$%') as pending_reset,
     COUNT(*) as total_users
   FROM users;
   ```

### 4. Cleanup Tasks

After 30-60 days:

1. **Remove migration artifacts**:
   ```sql
   -- Drop temporary tables
   DROP TABLE IF EXISTS password_migrations;
   DROP TABLE IF EXISTS migration_reports;
   ```

2. **Archive MySQL database**:
   ```bash
   # Final backup
   mysqldump --all-databases > final_mysql_backup.sql
   
   # Compress and archive
   tar -czf mysql_archive_$(date +%Y%m%d).tar.gz final_mysql_backup.sql
   ```

3. **Update documentation**:
   - Remove references to PHP system
   - Update API documentation
   - Update deployment procedures

## Verification

### Automated Verification

The verification script checks:

1. **Record Counts**: Ensures all records migrated
2. **Data Integrity**: Validates relationships
3. **Password Migration**: Confirms bcrypt conversion
4. **Sequence Updates**: Verifies auto-increment values

### Manual Verification Checklist

- [ ] Sample user can login with temp password
- [ ] Sessions display correct tutor/student info
- [ ] Enrollment data shows properly
- [ ] Blog posts render with correct authors
- [ ] Club memberships are intact
- [ ] Hour logs calculate correctly
- [ ] Email notifications work
- [ ] File uploads function properly

### Performance Verification

```sql
-- Check query performance
EXPLAIN ANALYZE
SELECT * FROM tutor_sessions
WHERE session_date >= CURRENT_DATE
AND status = 'scheduled'
ORDER BY session_date, start_time;

-- Verify indexes are being used
SELECT schemaname, tablename, indexname, idx_scan
FROM pg_stat_user_indexes
ORDER BY idx_scan;
```

## Rollback Plan

### Immediate Rollback (< 1 hour)

1. **Stop new application**:
   ```bash
   docker-compose down
   ```

2. **Restore DNS settings** to point to legacy app

3. **Notify users** of temporary reversion

### Full Rollback (> 1 hour with new data)

1. **Export new data**:
   ```sql
   -- Export data created after migration
   COPY (
     SELECT * FROM users 
     WHERE created_at > 'migration_timestamp'
   ) TO '/tmp/new_users.csv' CSV HEADER;
   ```

2. **Restore legacy system**

3. **Merge new data** into MySQL:
   ```sql
   -- Import new records into MySQL
   LOAD DATA INFILE '/tmp/new_users.csv'
   INTO TABLE users
   FIELDS TERMINATED BY ','
   ENCLOSED BY '"'
   LINES TERMINATED BY '\n'
   IGNORE 1 ROWS;
   ```

## Troubleshooting

### Common Issues

#### 1. Migration Hangs
```bash
# Check for blocking queries
SELECT pid, now() - pg_stat_activity.query_start AS duration, query
FROM pg_stat_activity
WHERE (now() - pg_stat_activity.query_start) > interval '5 minutes';

# Kill blocking query
SELECT pg_cancel_backend(pid);
```

#### 2. Out of Memory
```bash
# Increase Node.js memory
NODE_OPTIONS="--max-old-space-size=4096" npm run migrate:data
```

#### 3. Foreign Key Violations
```sql
-- Find orphaned records
SELECT * FROM tutor_sessions
WHERE tutor_id NOT IN (SELECT id FROM users);

-- Fix or remove orphaned records
DELETE FROM tutor_sessions
WHERE tutor_id NOT IN (SELECT id FROM users);
```

#### 4. Encoding Issues
```bash
# Convert MySQL dump to UTF-8
iconv -f latin1 -t utf-8 mysql_dump.sql > mysql_dump_utf8.sql
```

### Emergency Contacts

- **Database Admin**: [Contact Info]
- **DevOps Lead**: [Contact Info]
- **Development Team**: [Contact Info]

### Migration Logs

All migration activities are logged:

```bash
# View migration logs
tail -f logs/migration_$(date +%Y%m%d).log

# Search for errors
grep -i error logs/migration_*.log
```

## Final Checklist

### Pre-Production
- [ ] All tests passing
- [ ] Performance benchmarks met
- [ ] Security scan completed
- [ ] Backup procedures tested
- [ ] Rollback plan verified

### Go-Live
- [ ] DNS updated
- [ ] SSL certificates active
- [ ] Monitoring enabled
- [ ] Support team briefed
- [ ] Users notified

### Post-Production (Day 1)
- [ ] Login success rate > 95%
- [ ] No critical errors in logs
- [ ] Performance metrics normal
- [ ] User feedback positive

### Post-Production (Week 1)
- [ ] 50% password resets complete
- [ ] All features functioning
- [ ] No data integrity issues
- [ ] Legacy system archived

### Post-Production (Month 1)
- [ ] 90% password resets complete
- [ ] Migration artifacts cleaned
- [ ] Documentation updated
- [ ] Team retrospective completed