# Red Team Checklist and VAPT Report Template

## Scope rules (from the project brief)

- Test only the assigned peer system, only in the scheduled window
- No DoS, no dropping tables, no deleting data, no locking out accounts
- Safe proof-of-concept only: screenshots and logs

## Checklist

### Access control
- [ ] Can a normal user open admin pages by typing the URL?
- [ ] Change the ID in a URL (for example `/records/1` to `/records/2`). Can you see someone else's record? (IDOR)
- [ ] Can you edit or delete another user's record with a forged request?
- [ ] Can you set your own role during registration (mass assignment)?

### Authentication and sessions
- [ ] Are weak passwords accepted?
- [ ] Is there a rate limit on login? (Test lightly, do not lock out accounts.)
- [ ] Does the password reset page reveal whether an email exists?
- [ ] Are cookies marked HttpOnly and SameSite?

### Input and output
- [ ] Search bar: try a single quote and basic SQL characters. Any SQL error shown? (SQL injection)
- [ ] Forms and search: enter `<b>test</b>`. Is it shown as bold instead of text? (XSS)
- [ ] Are validation errors clear, and are long inputs rejected?

### File upload
- [ ] Can you upload a non-PDF file renamed to .pdf?
- [ ] Can you upload a very large file?
- [ ] Can you open an uploaded file by guessing its URL?
- [ ] Is the original file name used on the server?

### Configuration
- [ ] Is debug mode on? (Detailed error pages with code and settings)
- [ ] Is `/.env` or `/.git` reachable?
- [ ] Security headers present? (X-Frame-Options, X-Content-Type-Options, Referrer-Policy)
- [ ] Do error pages leak server details?

### CSRF
- [ ] Do all state-changing forms include a CSRF token?

## Finding template (copy one per finding)

**Title:**

**Severity:** Critical / High / Medium / Low / Info

**Where:** (URL or feature)

**Steps to reproduce:**
1.
2.
3.

**Proof of concept:** (screenshot or log file name)

**Impact:**

**Suggested fix:**
