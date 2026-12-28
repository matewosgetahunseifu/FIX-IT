# FIX IT progress record (27 December 2026)

## Status
| Phase | State |
|---|---|
| 0 Inspection | Done |
| 1 Database | IMPLEMENTED, REVIEWED, TESTED on MariaDB 10.11.14; UNTESTED on XAMPP |
| 2 Foundation | Parts 1 and 2 IMPLEMENTED; UNTESTED on XAMPP |
| 3 Authentication | Parts 1 and 2 IMPLEMENTED; UNTESTED on XAMPP |
| 4-10 | Not started (public page layouts exist) |

## Owner approvals
- Master Pack v1.2 is the working source of truth.
- Missing specifications: follow the Master Pack, mark own choices PROPOSED.
- Code may be written before all gates pass, marked UNTESTED.
- Database checks for blank title and assignment end before start.
- Rate-limit counters as private files in storage/.
- First administrator by one-time command-line script.
- Email worker in app/core/ unless Chapter 16 says otherwise.
- .htaccess and .gitkeep files; PHPMailer; simple accessible design.
- TEST campus locations only.

## Phase 1 report
Changed: database/schema.sql (two CHECK constraints only). seed.sql unchanged.
Added: verify_database.sql, test_locations.sql, DATABASE_SETUP.md, PROGRESS.md, two .gitkeep.

Services must still enforce: valid technician on assignment, location loops,
workflow rules such as verifier on completion.
The connection must set strict sql_mode and time_zone '+00:00'
(done in app/core/Database.php).

## Not available
Chapter 16 v1.1 and the separate detailed specifications. Database compared
with the Master Pack summary only.

## Phase 2 part 1
Fixed: blank line before <?php (fatal error); form length limits; login logo text.
Home markup moved unchanged to app/modules/public/views/home.php.
PROPOSED: database settings in app/config/database.local.php.
Awaiting owner decision: public/about.php and contact.php are outside the frozen public/ structure.

## Phase 2 part 2
IMPLEMENTED: role middleware, validator, error view. No protected route uses it yet.
PROPOSED: unverified requesters are refused.

## Phase 3 part 1
IMPLEMENTED: registration, login, logout, rate limits. UNTESTED on XAMPP.
PROPOSED: 5 logins per 15 minutes, 5 registrations per hour, password 12-72.
Checked outside XAMPP: register, test activation, login and logout passed.

## Phase 3 part 2
IMPLEMENTED: email verification and resend. UNTESTED on XAMPP.
PROPOSED: 24-hour links; temporary mail log until PHPMailer is set up.
Checked outside XAMPP: verify once, reuse refused, login after verifying passed.
Next: password reset, PHPMailer with Mailpit, first admin script.
## Phase 3 part 3
IMPLEMENTED: password reset and first administrator script. UNTESTED on XAMPP.
PROPOSED: 1-hour reset links; script location app/core/.
Open: end other sessions after a password reset; link to reset page on Login; PHPMailer.
# Progress

| Part | State |
|---|---|
| Database | Done; not yet tested on XAMPP |
| PHP foundation | Done; not yet tested on XAMPP |
| Registration, login, email verification, password reset | In progress; not yet tested on XAMPP |
| Requester, administrator and technician pages | Not started |

## To do
- Sign out other sessions after a password reset.
- Add a "Forgot password" link on the login page.
- Send real email with PHPMailer and Mailpit.
- Decide where the About and Contact page content should live.