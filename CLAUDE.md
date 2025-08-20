# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

PanicStudy is a PHP-based educational platform providing tutoring services, study groups, and educational resources. The codebase follows a traditional PHP architecture with server-side rendering and jQuery-based frontend interactions.

## Tech Stack

- **PHP 7.4** - Primary backend language
- **MySQL 8.4** - Database
- **Apache** - Web server with mod_rewrite
- **SendGrid** - Email service
- **Bootstrap & jQuery** - Frontend frameworks
- **Docker** - Development environment

## Development Setup

### Starting the Development Environment
```bash
# Start all services
docker-compose up

# Stop services
docker-compose down

# Restart containers after code changes (no build needed)
docker-compose restart php
```

### Database Access
- Host: `localhost` (from host machine) or `mysql` (from PHP container)
- Port: `3306`
- Database: `panicstudy`
- User: `ps_host`
- Password: `password`

## Code Architecture

### Directory Structure
- `/c/` - Core functionality organized by user role:
  - `/admin/` - Administrative dashboard and tools
  - `/session/` - Tutoring session management
  - `/tutee/` - Student-specific features
  - `/tutor/` - Tutor-specific features
  - `/chatrooms/` - Real-time chat functionality
  
- `/imports/` - Shared PHP includes containing:
  - Database connection utilities
  - Authentication functions
  - Common helper functions
  
- `/php/` - Standalone PHP scripts for AJAX actions
- `/emails/` - Email template files
- `/vendor/` - Composer dependencies (SendGrid only)

### Key Architectural Patterns

1. **File-based Routing**: URLs map directly to `.php` files with Apache rewrite rules removing extensions
2. **Session-based Authentication**: Uses PHP sessions with custom salt-based password hashing
3. **Database Access**: PDO with prepared statements, connection details in environment variables
4. **No MVC Framework**: Traditional PHP with mixed PHP/HTML templating
5. **Frontend**: Server-rendered HTML with jQuery for dynamic behavior

### Important Files
- `/imports/connect.php` - Database connection setup
- `/imports/session.php` - Session management and authentication
- `/.htaccess.local` - Local development Apache configuration
- `/c/admin/` - Administrative functions for managing users, sessions, and content

## Common Development Tasks

### Working with Database Queries
Always use PDO prepared statements:
```php
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $userId]);
```

### Adding New Pages
1. Create `.php` file in appropriate directory
2. Include necessary imports at the top:
   ```php
   require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/session.php");
   require_once($_SERVER['DOCUMENT_ROOT'] . "/imports/connect.php");
   ```
3. Use existing header/footer includes for consistent layout

### Modifying Email Templates
Email templates are in `/emails/` directory. They use PHP variables for dynamic content.

### Working with User Roles
The system has multiple user types:
- Students (tutees)
- Tutors
- Parents
- Administrators

Check user type before allowing access to features.

## Testing

No automated test suite exists. Manual testing required:
1. Test in Docker environment
2. Check different user roles
3. Verify database operations
4. Test email functionality with SendGrid

## Security Considerations

- Google reCAPTCHA integration for forms
- Multiple salt values for password hashing
- PDO prepared statements for SQL injection prevention
- Session-based authentication
- Apache headers for clickjacking protection

## Notes

- No build process - changes to PHP files take effect immediately
- Frontend assets served directly (no bundling)
- Environment variables set in `.htaccess.local` for local development
- Production environment uses different `.htaccess` file