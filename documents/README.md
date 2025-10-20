# Attendance Management Prototype (Vanilla HTML/CSS/JS)

Login + dashboard prototype for Faculty Interns with Course List and Reports. Uses local JSON files as a mock API served via a simple Python server.

## Run locally

```bash
cd webtech
python -m http.server 8000
# or on Windows
py -m http.server 8000
```

Then open:
- `http://localhost:8000/index.html`

## Login/Signup
- Demo logins:
  - `fi1@ashesi.edu.gh` / `password123`
  - `fi2@ashesi.edu.gh` / `password123`
- Or use `signup.html` to see validation UX (it redirects back to login with a success notice). No data is stored.

## Files
- `index.html` — Login (+ link to signup)
- `signup.html` — Create account (validation only)
- `dashboard.html` — Dashboard (nav: Courses, Reports)
- `login.css`, `signup.css`, `dashboard.css` — Page-specific styles
- `js/auth.js` — Validation (min 6-char passwords), checks JSON users
- `js/signup.js` — Validation only; redirects back to login
- `js/dashboard.js` — Fetch courses/enrollments and render sections + reports
- `api/*.json` — Mock API (users, courses, enrollments)

## Notes
- Demo only; do not store plaintext passwords in production.

