# InternHub

OJT (internship) tracker built with Laravel for ITM 112 - Information Assurance and Security 2.
Students log their daily time record (DTR) and upload weekly reports and certificates as PDF.
An admin reviews and approves or rejects each entry and document.

> Staging system for a class project. Use fake data only. No real student IDs, no real documents.

## Live Staging URL

https://internhub-dar0.onrender.com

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