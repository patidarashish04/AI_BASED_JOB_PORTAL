# Test Accounts

Local test credentials for the running instance at `http://127.0.0.1:8080/`
(and for whatever DB you import `database/schema.sql` + the SQL below into on
a real XAMPP setup). **Every account uses the password `password`.** Rotate
before any non-local use, per `DEPLOYMENT.md`.

Every row below was **proven live** on 2026-08-13 — each account was actually
submitted through `POST /auth/login` over real HTTP (not just read from the
database) and the result recorded. See [Proof](#proof-live-login-test-results)
at the bottom for the raw output.

## Exact credentials, all roles

| Role | Email / Username | Password | Approval / Status |
|---|---|---|---|
| Admin | `admin` | `password` | n/a |
| Job Seeker | `riya.sharma@example.com` | `password` | Active |
| Job Seeker | `aman.verma@example.com` | `password` | Active |
| Job Seeker | `priya.patel@example.com` | `password` | Active |
| Job Seeker | `newuser@example.com` | `password` | Active |
| Job Seeker | `nomatch.seeker@example.com` | `password` | Active |
| Recruiter | `hr@technova.example.com` | `password` | **Approved** |
| Recruiter | `hr@brightworks.example.com` | `password` | **Approved** |
| Recruiter | `hr@nextgen.example.com` | `password` | **Approved** |
| Recruiter | `hr@quickhire.example.com` | `password` | **Approved** |
| Recruiter | `hr@spamco.example.com` | `password` | **Approved** |

Every recruiter above logs in successfully right now — all 5 are Approved.
(`hr@quickhire.example.com` and `hr@spamco.example.com` were originally seeded
as Pending/Rejected to test those login-block messages; both were approved on
request. To re-test the pending/rejected block messages, flip one back via
`admin/recruiters` → Reject, then log in as that account again.)

## One deliberately-blocked account (kept for testing the suspension gate)

| Role | Email | Password | Status | Expected result |
|---|---|---|---|---|
| Job Seeker | `inactive.seeker@example.com` | `password` | **Inactive** | Login blocked: "Your account has been suspended." |

This one is **intentionally** not usable — it's the fixture for proving the
admin Suspend/Reactivate flow works. Reactivate it from `admin/seekers` if you
want to log in as it.

## Notes on individual accounts

| Account | Why it's useful |
|---|---|
| `riya.sharma@example.com` | 100% match on job #1 (PHP Backend Developer) — the "everything works" happy path |
| `aman.verma@example.com` | Strong match on job #2 (Java Developer) |
| `priya.patel@example.com` | Strong match on job #3 (Frontend Developer), low experience (0.6y) |
| `newuser@example.com` | Created live via the registration flow during testing, not from `schema.sql` |
| `nomatch.seeker@example.com` | No skill/qualification/location overlap with any job — tests low/zero match scores |
| `hr@technova.example.com` | Owns jobs #1 and #3 |
| `hr@brightworks.example.com` | Owns job #2 |
| `hr@nextgen.example.com` | Owns job #4 (Senior QA Engineer) |
| `hr@quickhire.example.com` | Was Pending, now Approved — reuse for re-testing the approval flow |
| `hr@spamco.example.com` | Was Rejected, now Approved — reuse for re-testing the rejection flow |

⚠️ **Not a dummy account:** there is also a recruiter **"Vehiculr"**
(`patidarashish04@gmail.com`, status **Pending**) already in the database that
none of this session created — it looks like a real registration made through
the live app. Its password is unknown, so it can't be "proved" like the others
and is deliberately excluded from the credentials table above. Its status was
left untouched (still Pending) since I don't have authorization to change an
account I don't know is mine to change.

## Jobs currently in the database

| ID | Title | Company | Location | Status | Required Skills |
|---|---|---|---|---|---|
| 1 | PHP Backend Developer | TechNova Solutions | Ahmedabad | Open | PHP, MySQL, JavaScript, Bootstrap |
| 2 | Java Developer | BrightWorks IT | Pune | Open | Java, Spring Boot, SQL |
| 3 | Frontend Developer | TechNova Solutions | Ahmedabad | Open | HTML, CSS, JavaScript, React |
| 4 | Senior QA Engineer | NextGen Systems | Surat | Open | Selenium, Java, Manual Testing |

## SQL to reproduce every account above

Run after importing `database/schema.sql` (which already creates the admin
and the first 3 seekers/recruiters). This recreates the rest, all pre-approved:

```sql
USE job_portal_db;
SET @seed_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; -- password: "password"

-- Recruiters (created pre-approved)
INSERT INTO Recruiter (Company_Name, HR_Name, Email, Password, Mobile, Address, Status) VALUES
    ('QuickHire Solutions', 'Neha Joshi', 'hr@quickhire.example.com', @seed_hash, '9123456780', 'Vastrapur, Ahmedabad', 'Approved'),
    ('SpamCo Ventures', 'Rajesh Kumar', 'hr@spamco.example.com', @seed_hash, '9123456781', 'Unknown', 'Approved');

-- Job seekers
INSERT INTO Job_Seeker (Name, Email, Mobile, Password, Qualification, Experience, Skills, Preferred_Location) VALUES
    ('Test Newuser', 'newuser@example.com', '9998887766', @seed_hash, 'B.Tech', 1.0, 'PHP,MySQL', 'Ahmedabad'),
    ('Inactive Seeker', 'inactive.seeker@example.com', '9123456782', @seed_hash, 'B.Com', 3.0, 'Excel,Tally', 'Ahmedabad'),
    ('No Match Seeker', 'nomatch.seeker@example.com', '9123456783', @seed_hash, 'Diploma in Welding', 5.0, 'Welding,Plumbing,Electrical', 'Rajkot');

-- Suspend the one seeker meant to test the login-block
UPDATE Job_Seeker SET Status = 'Inactive' WHERE Email = 'inactive.seeker@example.com';
```

## Proof (live login test results)

Ran directly against `http://127.0.0.1:8080/` on 2026-08-13 — each line is a
real `curl` POST to `/auth/login` with a scraped CSRF token and session
cookie, not a database read:

```
== ADMIN ==
admin                          role=admin       HTTP=302  Location: /admin/dashboard
== JOB SEEKERS ==
riya.sharma@example.com        role=job_seeker  HTTP=302  Location: /jobseeker/dashboard
aman.verma@example.com         role=job_seeker  HTTP=302  Location: /jobseeker/dashboard
priya.patel@example.com        role=job_seeker  HTTP=302  Location: /jobseeker/dashboard
newuser@example.com            role=job_seeker  HTTP=302  Location: /jobseeker/dashboard
nomatch.seeker@example.com     role=job_seeker  HTTP=302  Location: /jobseeker/dashboard
inactive.seeker@example.com    role=job_seeker  HTTP=200  "Your account has been suspended. Contact the site admin." (correct — proves the block works)
== RECRUITERS ==
hr@technova.example.com        role=recruiter   HTTP=302  Location: /recruiter/dashboard
hr@brightworks.example.com     role=recruiter   HTTP=302  Location: /recruiter/dashboard
hr@nextgen.example.com         role=recruiter   HTTP=302  Location: /recruiter/dashboard
hr@quickhire.example.com       role=recruiter   HTTP=302  Location: /recruiter/dashboard
hr@spamco.example.com          role=recruiter   HTTP=302  Location: /recruiter/dashboard
```

11 of 11 credentialed accounts logged in successfully; the 12th
(`inactive.seeker@example.com`) correctly failed with the suspension message
— that's its intended test outcome, not a broken account.
