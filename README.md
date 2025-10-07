## A WEB-BASED SOLUTION FOR PATIENT CENTERED CARE

This is a minimal PHP + MySQL web application scaffold for patient-centered care: user authentication, role-aware dashboard (patient/doctor/admin), appointments, and medical records.

### Tech Stack
- PHP 8+
- MySQL 8+ (or MariaDB 10.6+)
- Vanilla HTML/CSS/JS

### Quick Start
1. Create a database and user in MySQL.
2. Copy `.env.example` to `.env` and fill in values.
3. Run the SQL migration in `migrations/001_init.sql` against your database.
4. Serve the `public/` directory via PHP built-in server or your web server.

#### PHP built-in server (development)
```bash
php -S localhost:8000 -t public
```

### Environment
Create `.env` in project root using the example file.

### Default Roles
- patient (default on registration)
- doctor
- admin

### Security Notes
- Passwords are hashed with `password_hash` (PASSWORD_DEFAULT).
- Sessions use `httponly` and `samesite` cookies; set `SESSION_SECURE=true` when serving over HTTPS.
- All data access uses prepared statements.
- Forms include CSRF tokens.

### Structure
```
public/           # public endpoints and pages
src/              # PHP libraries (db, auth, csrf, helpers)
migrations/       # SQL schema
assets/           # css/js
```

### Deployment
- Set strong secrets in `.env`.
- Serve `public/` via Apache/Nginx with PHP-FPM.
- Ensure HTTPS is enabled and `SESSION_SECURE=true`.


