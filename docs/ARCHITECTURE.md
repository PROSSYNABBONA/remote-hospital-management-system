## Architecture Overview

### Frontend (SPA)
- React + TypeScript (Vite)
- Routing via React Router
- Data fetching/caching via React Query
- Auth via Laravel Sanctum (cookie-based)
- Charts: Recharts

### Backend (API)
- Laravel 11 (PHP 8.2+)
- Sanctum for SPA auth, Spatie Permission for RBAC
- PostgreSQL (RDS when in cloud)
- Redis for cache/queues
- Storage: local in dev, S3 in prod

### Core Services
- Users & Roles (patient/doctor/admin)
- Appointments (CRUD, availability rules)
- Medical Records (add/view, role policies, audit trail)
- Teleconsultation integration (Twilio/Jitsi) [later]

### Security
- TLS, CSRF (Sanctum), validation (FormRequests), policies/gates
- Audit access to PHI, strong secrets, backups

### Local Dev
- `docker-compose` for Postgres + Redis
- Backend `php artisan serve` on 8000; Frontend Vite on 5173


