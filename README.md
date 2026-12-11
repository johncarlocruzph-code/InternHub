# InternHub

OJT (internship) tracker built with Laravel for ITM 112 - Information Assurance and Security 2.
Students log their daily time record (DTR) and upload weekly reports and certificates as PDF.
An admin reviews and approves or rejects each entry and document.

> Staging system for a class project. Use fake data only. No real student IDs, no real documents.

## Roles

| Role | Can do |
|---|---|
| Student | Register, log in, manage only their own DTR entries and documents |
| Admin | See all records, approve or reject entries and documents, see full student IDs |

## Seeded test accounts (fake data)

| Role | Email | Password |
|---|---|---|
| Admin | admin@internhub.test | Admin#Intern2026! |
| Student 1 | student1@internhub.test | Student#One2026! |
| Student 2 | student2@internhub.test | Student#Two2026! |

Fake student IDs for new registrations use the format `2026-00001` (four digits, a dash, five digits).

## Security features (Blue Team)

- Strong passwords: at least 12 characters with upper and lower case letters, a number, and a symbol
- Role-based access control: `admin` middleware on all admin routes
- Ownership checks with policies (prevents IDOR) on DTR entries and documents
- Server-side validation on every form, and escaped output in Blade (`{{ }}`)
- Search and filter use Eloquent bound queries (no raw SQL)
- CSRF tokens on every form
- Login rate limit (5 attempts) and registration rate limit (5 per minute per IP)
- PDF-only uploads: type, content, and size (2 MB) checked, random file names, private storage, download only through an authorized route
- Student ID stored encrypted, masked for everyone except admin
- Security headers on every response
- `APP_DEBUG=false` in production
- Suspicious activity logged to `storage/logs/laravel.log` (failed logins, lockouts, access denied, CSRF failures)

## Run locally (Windows CMD)

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Open http://127.0.0.1:8000

## Run the access-control tests

```
php artisan test --filter=AccessControlTest
```

## Rules for testers (Red Team)

- Test only your assigned target, only during the scheduled window
- No denial of service, no dropping tables, no deleting other people's data, no locking out accounts
- Capture safe proof-of-concept screenshots and logs only
- Report findings using the template in `docs/redteam-checklist.md`

## Team

John Carlo Cruz, Francis Lawas, Michelle Amor Calzada, Joseph Tano, Dave Nino Edison Lato
