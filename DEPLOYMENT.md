# Deployment & Manual QA Guide

This covers Phase 7 items 6 (end-to-end test pass) and 7 (deployment notes) from
[plan.md](plan.md).

**Update:** the app has since been run and tested live — no admin rights were
available to install real XAMPP, so a portable, no-install PHP + MySQL stack
was set up instead (under `.tools/`) and the app was driven over real HTTP
with `curl` through a full session/CSRF cycle. Three real bugs were found and
fixed as a result. See "Bugs found by live testing" and "Portable dev stack"
in [plan.md](plan.md#bugs-found-by-live-testing-all-fixed) for the details and
results. **What that pass did *not* cover:** real Apache/`.htaccess`/
`mod_rewrite` behavior (a dev router script stood in for it) and anything only
visible in an actual browser. The steps below are still the real path to a
proper XAMPP deployment and the remaining checks worth running once XAMPP is
actually installed.

## 1. Prerequisites

- XAMPP with PHP 8.1+ and MySQL 8.x (the app uses `str_contains()`, constructor
  property promotion is not used but `match` expressions and typed properties
  require PHP 8.0+; PHP 8.1+ recommended).
- Apache's `mod_rewrite` enabled and `AllowOverride All` set for the directory
  this project lives in — the app depends entirely on `.htaccess` for routing.
  In `xampp/apache/conf/httpd.conf`:
  ```
  LoadModule rewrite_module modules/mod_rewrite.so   # uncomment if commented
  ```
  and inside the relevant `<Directory>` block:
  ```
  AllowOverride All
  ```
  Restart Apache after changing either.

## 2. Get the code into place

Copy (or clone) this project folder into `xampp/htdocs/`, e.g.
`xampp/htdocs/AI_Based_Job_portal/`. `BASE_URL` in `public/index.php` is
derived at runtime from `dirname($_SERVER['SCRIPT_NAME'])`, so the app should
work under any folder name — this is the first thing the manual test pass
should confirm (see checklist below).

## 3. Create the database

1. Start Apache + MySQL from the XAMPP control panel.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) or a `mysql` CLI session.
3. Import [database/schema.sql](database/schema.sql) — it drops and recreates
   `job_portal_db` from scratch, then seeds demo accounts:
   ```
   mysql -u root -p < database/schema.sql
   ```
   or via phpMyAdmin: **Import** → choose the file → **Go**.
4. All seeded accounts (1 admin, 3 job seekers, 3 recruiters) share the
   password `password`. **Rotate these before showing the app to anyone else**
   — the hash is a well-known example straight from PHP's own documentation.

## 4. Configure the database connection

[config/database.php](config/database.php) hardcodes local XAMPP defaults
(`root` / no password / `127.0.0.1:3306`) as class constants. If your MySQL
instance differs, edit the constants at the top of that file directly — there
is no `.env` layer yet (see Known Gaps in plan.md).

## 5. Make the uploads directory writable

`public/uploads/resumes/` must be writable by the web server process (on
XAMPP for Windows this is usually not an issue; on Linux/macOS XAMPP,
`chmod -R 775 public/uploads` if uploads fail). `public/uploads/.htaccess`
intentionally blocks script execution in that directory — don't remove it.

## 6. Load the app

Visit `http://localhost/AI_Based_Job_portal/public/` (adjust the folder name
to match step 2). The root `.htaccess` rewrites `/` into `/public/`, so
`http://localhost/AI_Based_Job_portal/` should also work — that redirect is
itself one of the things to verify.

## 7. Manual QA checklist (Phase 7 item 6)

Nothing below has been run yet — this is the script to work through on your
XAMPP install. Check off each as you confirm it; anything that fails is worth
reporting back with the exact URL and error so it can be fixed.

**Routing & base setup**
- [ ] Visiting the bare domain root (no `/public/`) lands on the home page.
- [ ] Visiting `/public/` directly also lands on the home page.
- [ ] A bad route (e.g. `/public/nonsense`) doesn't fatal-error the app.

**Job seeker flow**
- [ ] Register a new job seeker (`auth/registerSeeker`) with skills matching
      one of the seeded jobs (e.g. `PHP,MySQL,JavaScript,Bootstrap`).
- [ ] Log in as that seeker; dashboard shows recommendations sorted by score,
      with the seeded "PHP Backend Developer" job scoring highest.
- [ ] Open a job detail page (`job/show/{id}`) and confirm the live match-score
      badge matches the dashboard's cached score.
- [ ] Apply to a job; confirm the flash message, that "Apply Now" becomes an
      application-status badge, and that re-visiting doesn't create a
      duplicate row in `Job_Applications` (unique constraint should also
      prevent this at the DB level as a backstop).
- [ ] Check `jobseeker/applications` lists it.
- [ ] Edit the profile (`jobseeker/profile`): change skills/location and
      confirm the dashboard's recommendation scores change accordingly on
      next load.
- [ ] Upload a resume: try a valid PDF (should succeed), an oversized file
      (should be rejected with a clear error), and a `.txt` file renamed to
      `.pdf` (should be rejected by the `finfo` content check, not just the
      extension).
- [ ] Confirm the uploaded resume downloads correctly from the profile page.

**Recruiter flow**
- [ ] Register a new recruiter; confirm login is blocked with a "pending
      approval" message before an admin approves them.
- [ ] As admin (see below), approve the recruiter; confirm they can now log
      in.
- [ ] Post a job (`recruiter/postJob`); confirm it appears on the recruiter
      dashboard and in the public `job` listing.
- [ ] Confirm a job seeker whose profile matches the new job sees it in their
      recommendations without needing to re-register.
- [ ] Edit the job; confirm changes persist and the job listing reflects them.
- [ ] Close the job; confirm it disappears from the public `job` listing and
      from seeker recommendations, and that "Reopen" restores it.
- [ ] View applicants for a job that's received an application; confirm the
      resume download link works and Shortlist/Reject/Select buttons update
      status.
- [ ] Try accessing another recruiter's `recruiter/applicants/{jobId}` or
      `recruiter/editJob/{id}` URL directly — should be blocked (403), not
      leak the other company's data.

**Admin flow**
- [ ] Log in as `admin` / `password` (rotate after testing).
- [ ] Dashboard counts (seekers, approved recruiters, open jobs) match what
      you'd expect from the seed data plus anything you've added.
- [ ] Approve/reject a pending recruiter; confirm the flash message and that
      the recruiter's login access changes accordingly.

**Security checks**
- [ ] Submit any POST form (login, apply, post job, etc.) with the
      `csrf_token` field stripped or altered — should be rejected, not
      processed.
- [ ] Attempt 6+ failed logins in a row for the same account; the 6th attempt
      should show the throttle message rather than "Invalid credentials."
      Wait out the 5-minute window (or clear the `Login_Attempts` table row
      for your IP) and confirm login works again.
- [ ] Confirm a plain HTTP GET to `public/uploads/resumes/<known-filename>.php`
      (if you can craft one) is denied — the uploads `.htaccess` should block
      PHP execution there regardless of how a file got in.

## 8. Before showing this to anyone besides yourself

- Rotate every seeded password (`admin`, all seeded seekers/recruiters).
- Set `display_errors` off in `public/index.php` (already off by default —
  confirm it wasn't flipped on during debugging) and check the PHP error log
  instead.
- Move `config/database.php` credentials out of hardcoded class constants —
  environment variables or a git-ignored config file, so real credentials
  never end up in version control.
- Consider HTTPS if this leaves localhost — sessions and passwords currently
  travel in the clear over plain HTTP, which is fine for local XAMPP testing
  only.
