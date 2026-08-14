# AI-Based Job Portal — Execution Plan & Status

Last updated: 2026-08-13

Tech stack: HTML5/CSS3/Bootstrap 5/vanilla JS · PHP 8.x custom MVC · MySQL 8.x (PDO) · XAMPP.

## Phase 1 — Project Scaffolding & Database — ✅ Done
- Directory layout: `config/`, `app/core|controllers|models|views|helpers|engine/`, `public/`, `database/`.
- [database/schema.sql](database/schema.sql): all 6 tables (`Admin`, `Job_Seeker`, `Recruiter`, `Job_Details`, `Job_Applications`, `Recommendations`), InnoDB + utf8mb4, foreign keys, indexes (incl. a fulltext index on job title/skills, unique keys preventing duplicate applications/recommendations per user+job), seed data.
- Seed accounts all share the password `password` (bcrypt hash taken from PHP's own docs, not generated locally — this machine has no PHP CLI). **Rotate before any non-local use.**

## Phase 2 — Core MVC Framework — ✅ Done
- [config/database.php](config/database.php): `Database::getConnection()` PDO singleton (exceptions on, emulated prepares off).
- [app/core/App.php](app/core/App.php): front-controller router, `/controller/method/params` from `public/index.php?url=...`.
- [app/core/Controller.php](app/core/Controller.php) / [app/core/Model.php](app/core/Model.php): base classes (`model()`, `view()`, `redirect()`, `input()`, `isPost()`).
- [public/index.php](public/index.php): entry point, session bootstrap, autoloader, dynamic `BASE_URL`.
- `.htaccess` (root + `public/`) for clean URLs.

## Phase 3 — Auth & Authorization — ✅ Done
- [app/helpers/Auth.php](app/helpers/Auth.php): session-based guard, roles `admin` | `job_seeker` | `recruiter`.
- [app/helpers/Csrf.php](app/helpers/Csrf.php): token generate/verify, applied to every POST form.
- [app/controllers/AuthController.php](app/controllers/AuthController.php): unified login (role selector), separate seeker/recruiter registration, logout.
- Recruiters register in `Pending` status and are **blocked from login** until an admin approves them.
- `password_hash` / `password_verify` throughout; no plaintext passwords stored.

## Phase 4 — AI Matching Engine — ✅ Done
- [app/engine/MatchingEngine.php](app/engine/MatchingEngine.php): `Score = Skills×0.50 + Experience×0.25 + Qualification×0.15 + Location×0.10`.
  - Skills: % of a job's required skills present in the seeker's skill list.
  - Experience: scales toward 100 as seeker years approach the requirement, capped at the requirement.
  - Qualification: exact match = 100, substring/fuzzy match = 70, else 0.
  - Location: exact match (or job marked "Remote") = 100, else 0.
- Scores are cached via `RecommendationModel::upsert()` (`INSERT ... ON DUPLICATE KEY UPDATE`) so dashboards read pre-computed values instead of recalculating on every request.
- Triggers: `generateForSeeker()` runs on job-seeker dashboard load; `generateForJob()` runs once when a recruiter posts a new job.

## Phase 5 — Job Posting & Application Workflow — ✅ Done
- [app/controllers/RecruiterController.php](app/controllers/RecruiterController.php): `postJob` (Approved recruiters only, calls `generateForJob()` on save), `editJob/{id}` (ownership-checked, re-runs `generateForJob()` since requirements may have changed), `toggleJobStatus/{id}` (Open ↔ Closed, ownership-checked), `applicants/{jobId}` (ownership-checked), `updateApplication/{id}` (Shortlist/Reject/Select, ownership-checked via the application's parent job).
- [app/controllers/JobController.php](app/controllers/JobController.php): `index` (browse open jobs), `show/{id}` (detail page, live match score for logged-in seekers), `apply/{id}` (CSRF-checked, idempotent — checks for an existing application before inserting).
- [app/controllers/JobseekerController.php](app/controllers/JobseekerController.php): `dashboard` (top recommendations), `applications` (my application history + status).
- [app/models/ApplicationModel.php](app/models/ApplicationModel.php): all `Job_Applications` CRUD, prepared statements throughout.

## Phase 6 — Admin Moderation — ✅ Done
- [app/controllers/AdminController.php](app/controllers/AdminController.php): dashboard (seeker/recruiter/job counts, each linking to its management page), recruiter approve/reject queue.
- `manageSeekers` / `toggleSeekerStatus/{id}`: full seeker list with Suspend/Reactivate. Suspending sets `Job_Seeker.Status = Inactive`, which `AuthController::handleLogin` now checks and blocks (mirroring the recruiter `Approved` gate).
- `manageRecruiters`: full recruiter list (not just pending) with contextual Approve/Reject buttons — reuses the existing `approve`/`reject` actions, which already worked for any recruiter regardless of current status, so this also doubles as **revoke** (Approved → Rejected) and **reinstate** (Rejected → Approved).
- `manageJobs` / `toggleJobStatus/{id}`: every job across every recruiter, admin can Close/Reopen any posting regardless of who owns it (no ownership check, unlike the recruiter's own `toggleJobStatus`).
- Deliberately left out: hard-delete of a job posting. Closing (soft state via `Status`) was judged the safer default — a delete would cascade to that job's `Job_Applications` and `Recommendations` rows (the schema's `ON DELETE CASCADE` supports it if ever needed), which is a more destructive, harder-to-undo action than this phase called for.

## Phase 7 — Polish, Hardening & Deployment — 🟡 In progress
Done:

1. ✅ Job seeker profile edit + **resume upload**. `JobseekerController::profile()` / `handleResumeUpload()`: 2MB limit, extension whitelist (`pdf`/`doc`/`docx`) checked against the actual file content via `finfo` (not just the extension), random filename (not user-supplied), stored under `public/uploads/resumes/`. `public/uploads/.htaccess` disables script execution in that directory as defense-in-depth against a disguised upload. Saving a profile re-runs `MatchingEngine::generateForSeeker()` since skills/experience/qualification/location may have changed. Recruiters can download an applicant's resume from `recruiter/applicants/{jobId}`.
2. ✅ Job search/filter + pagination. `JobModel::search()` / `searchCount()` filter by keyword (title or skills, `LIKE`), location, and qualification; `JobController::index()` paginates at 10/page. Filter form + page links live in `jobs/index.php`.
3. ✅ Recruiter job edit/close. `RecruiterController::editJob/{id}` and `toggleJobStatus/{id}`, both ownership-checked against `Auth::id()` so a recruiter can't touch another company's posting. Editing re-triggers `MatchingEngine::generateForJob()`.
4. ✅ Flash-message pattern. [app/helpers/Flash.php](app/helpers/Flash.php) — session-backed, one-shot, consumed and rendered once per request by `layouts/header.php`. Used for post-redirect-get outcomes (job posted/edited/closed, application status changed, recruiter approved/rejected, application submitted, profile saved). Deliberately **not** used for form-validation errors (login, registration, post/edit job, profile) — those still re-render the view inline with `$error` so the user's typed input isn't lost on a redirect.
5. ✅ Rate limiting / login throttling. DB-backed (new `Login_Attempts` table, [app/models/LoginAttemptModel.php](app/models/LoginAttemptModel.php)) rather than session-based, so it survives a cleared session/cookie: 5 failed attempts per IP within a 5-minute window blocks further tries until the window rolls off. A successful login clears that IP's history. **Caveat:** keyed on `$_SERVER['REMOTE_ADDR']`, which is spoofable behind a misconfigured proxy and shared (e.g. NAT/campus Wi-Fi) — acceptable for a local/demo deployment, not a substitute for a real WAF in production.

6. ✅ End-to-end test pass — **actually executed**, not just traced. This machine has no admin rights (no UAC), so a system XAMPP install wasn't possible; instead a portable, no-install PHP 8.3 + MySQL 8/26 stack was set up under `.tools/` (git-ignored, safe to delete — see "Portable dev stack" below) and the full app was driven over real HTTP with `curl`, including a genuine session/cookie/CSRF cycle (fetch page → scrape token → submit → follow redirect), not just direct PHP calls. Covered: home/routing, registration + login for job seeker and recruiter, the recommendation engine against live seeded data (hand-verified the weighted-formula math against the actual returned scores — exact match), apply flow with duplicate-prevention, resume upload (including a deliberate plain-text-renamed-`.pdf` that the `finfo` content check correctly rejected, and a genuine PDF that was correctly accepted and served back), recruiter post/edit/close-reopen job with live recommendation regeneration, admin approve/suspend/moderate across all three new management pages, the DB-backed login throttle (blocked on the 6th failure, confirmed IP-scoped not account-scoped), CSRF rejection on a bare request, and cross-recruiter ownership isolation (403 on another company's job). Three real bugs were found and fixed as a direct result — see "Bugs found by live testing" below.
   - Two things intentionally **not** covered: real Apache/`.htaccess` (tested via a `router.php` dev shim for PHP's built-in server instead — see caveat below) and the manual QA checklist's browser-only checks (visual layout, JS-driven UI bits like Bootstrap's dismissible alerts) since this was a `curl`-driven pass, not a browser session.
7. ✅ Deployment notes. [DEPLOYMENT.md](DEPLOYMENT.md): prerequisites, `mod_rewrite`/`AllowOverride` requirement, getting the code into `htdocs`, importing `schema.sql`, configuring `config/database.php`, making `public/uploads/resumes/` writable, and a pre-launch hardening list (rotate seeded passwords, confirm `display_errors` is off, move DB credentials out of hardcoded constants, HTTPS if off localhost).

**⚠️ Schema migration note:** item 5 added a new `Login_Attempts` table to [database/schema.sql](database/schema.sql). If you already imported the schema from an earlier version of this project, either re-import the full file (drops and recreates `job_portal_db`, losing any data you've added since) or run just the new `CREATE TABLE Login_Attempts (...)` block from the current schema.sql against your existing database.

### Bugs found by live testing (all fixed)

1. **`JobController::show()` — `false` vs `null`.** `ApplicationModel::findByUserAndJob()` returns `array|false` (PDO's `fetch()` contract), but the result was assigned straight to `$application` and the view checked `$application !== null`. Since `false !== null` is `true` in PHP, every job a seeker *hadn't* applied to wrongly rendered the "Applied" status badge instead of the Apply button. Caught immediately by testing a job with no existing application. Fix: normalize `false` to `null` in the controller before handing it to the view.
2. **`AdminController` method names didn't match their routes.** The methods were named `manageSeekers()`/`manageRecruiters()`/`manageJobs()`, but every link, nav item, and internal `redirect()` in the app pointed at `admin/seekers`, `admin/recruiters`, `admin/jobs`. Router dispatch matches the URL segment to a method name directly, so all three admin management pages 404'd — this was caught the moment the admin nav links were clicked. Fix: renamed the three methods to `seekers()`/`recruiters()`/`jobs()` to match every call site, which was already consistent everywhere else.
3. **Missing route params caused an uncaught fatal.** Hitting a route whose handler requires an `{id}` (e.g. `recruiter/editJob` with no ID segment) threw an uncaught `ArgumentCountError` — a raw 500 rather than a controlled response (no data leaked since `display_errors` is off, but still an ungraceful failure on any malformed direct URL). Fix: `App::run()` now wraps dispatch in a `try/catch` for `ArgumentCountError`/`TypeError`, logs the real exception via `error_log()` for diagnosis, and returns a clean `400 Bad Request` to the client.

No other errors or warnings appeared in the PHP server log across the entire test session (registration, login, apply, 3 resume upload attempts, admin approve/suspend, recruiter post/edit/close×2, 7 throttle attempts, ownership checks) — everything else held up as designed on the first real run.

### Portable dev stack (how the live test was run)

No PHP CLI or XAMPP was present on this machine, and the environment has no admin/UAC access, so a normal XAMPP install wasn't possible. Instead:
- **PHP 8.3.33 NTS x64**, downloaded from windows.php.net, extracted to `.tools/php/` — no installer, no admin rights needed. `php.ini` enables `pdo_mysql`, `mysqli`, `fileinfo` (required for the resume-upload MIME check), and `mbstring`.
- **MySQL 8/26.7.0 Community Server**, ZIP archive (no-install) from `cdn.mysql.com`, extracted to `.tools/mysql/`. Data directory initialized with `mysqld --initialize-insecure` (passwordless `root`, matching `config/database.php`'s defaults) and run standalone on port 3306 — not registered as a Windows service.
- `database/schema.sql` imported via the bundled `mysql` client; verified table-by-table and row-count-by-row-count against the expected seed data before testing began.
- [public/router.php](public/router.php) — a small **dev-only** script added so PHP's built-in server (`php -S`, which has no `.htaccess`/`mod_rewrite` support) can still front-controller-route requests the same way Apache does. It is not used, and not needed, under real Apache — `public/.htaccess` still governs that path.
- Both processes were left **running in the background** (`mysqld` on `127.0.0.1:3306`, `php -S 127.0.0.1:8080` serving `public/`) so the app is live and browsable right now at `http://127.0.0.1:8080/` without any further setup. Everything under `.tools/` is self-contained and can be deleted without touching the project or system.
- This validates the application logic end-to-end but is **not** a substitute for the DEPLOYMENT.md checklist's real-Apache pass (`.htaccess`/`mod_rewrite` behavior specifically) or a from-a-browser visual check — both still worth doing once XAMPP is actually available.

## Known Gaps / Risks
- **Update:** a PHP CLI is now available via the portable `.tools/php/` stack described above, and the app has been run and exercised live (see Phase 7 item 6) — this superseded the original "nothing has been executed" caveat. What's *still* unverified is behavior specific to real Apache + `mod_rewrite` (the live test used a `php -S` + dev router shim instead) and anything only visible in an actual browser (layout, JS interactions).
- `BASE_URL` is derived at runtime from `dirname($_SERVER['SCRIPT_NAME'])`, so the app should work regardless of which folder it's checked out into under `htdocs` — exercised at `http://127.0.0.1:8080/` (root path) during live testing, but not yet under a non-root subfolder path the way a real `htdocs/AI_Based_Job_portal/public/` deployment would use.
- Route params (`{id}` segments) are intentionally left untyped (`mixed`) in controller method signatures and cast internally, because `app/core/App.php` declares `strict_types=1` and `call_user_func_array` would throw a `TypeError` on a typed `int` parameter receiving a string route segment.
- `config/database.php` currently hardcodes local XAMPP defaults (`root` / no password) as class constants — fine for local dev, should move to environment-based config before any shared/deployed use.

## File Map (current)

```
config/database.php
app/core/{App,Controller,Model}.php
app/helpers/{Auth,Csrf,Flash}.php
app/engine/MatchingEngine.php
app/models/{JobSeekerModel,RecruiterModel,AdminModel,JobModel,ApplicationModel,RecommendationModel,LoginAttemptModel}.php
app/controllers/{HomeController,AuthController,JobseekerController,RecruiterController,AdminController,JobController}.php
app/views/
  home/index.php
  layouts/{header,footer}.php
  auth/{login,register_seeker,register_recruiter}.php
  job_seeker/{dashboard,applications,profile}.php
  recruiter/{dashboard,post_job,edit_job,applicants}.php
  jobs/{index,show}.php
  admin/{dashboard,seekers,recruiters,jobs}.php
database/schema.sql
public/{index.php,.htaccess}
public/uploads/.htaccess
public/uploads/resumes/         (created at deploy time, seeker resumes)
.htaccess
```
