# CampusCare 
Campus Complaint and Maintenance Management System

CampusCare is a small web application where students report problems with university facilities and an administrator reviews them, updates their status and prints a summary. It was built as the final-term project for **CSE-494 Software Project Management** (BSE, Semester 7, Fall 2026) at **COMSATS University Islamabad, Sahiwal Campus**.

- **Author:** Muhammad Hamdan Aslam (FA23-BSE-099), solo project
- **Instructor:** Mr. Bilal Shabbir Qaisar
- **Three-day project plan:** 16–18 December 2026. Published on 19 December. Follow-up checks completed on 21 December.

## What it does

| Module | Who uses it | What it does |
| --- | --- | --- |
| Complaint submission | Student | Submit a complaint with a category (classroom, laboratory, furniture, electricity, internet), a location and a description. Every complaint gets a reference number and starts as Pending. A student sees only their own complaints. |
| Administration | Administrator | View all complaints and change a status to Pending, In Progress or Resolved. |
| Summary reporting | Administrator | Totals by status and by category, plus the resolution rate. |

Supporting functions: first-run administrator setup, student registration and sign-in.
Two extra features: a status filter on the complaint list, and a Print summary button.

## Project scope

Three modules, one database type (MariaDB/MySQL), two roles (student, admin), two tables (`users`, `complaints`), no AI features, no external APIs, no payment gateway and no cloud service. The application runs locally and accepts only local requests.

## Technology

PHP 8.2 (PDO MySQL, mbstring), MariaDB, HTML, CSS and JavaScript, run on XAMPP. Security: passwords are hashed, SQL uses bound parameters, displayed text is escaped, forms carry tokens, and permissions are enforced on the server.

## Run it locally (XAMPP)

1. Download and extract the repository ZIP. Rename the extracted folder `campuscare` and place it in `C:\xampp\htdocs` so that `C:\xampp\htdocs\campuscare\index.php` exists.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel. Use PHP 8.2 with `pdo_mysql` and `mbstring` enabled.
3. Open `http://localhost/campuscare/`. If Apache uses another port, add it after `localhost`.
4. Create the first administrator with a name, email and password. There is no preconfigured password.
5. Sign out, choose **Create account** and register a student. Use a private browser window to sign in as both at once.

The app creates the database `cui_campuscare` and its two tables automatically. If your XAMPP MySQL uses other credentials or a port other than 3306, edit `config/database.php`. The default is user `root`, no password, `127.0.0.1`, port 3306. This setup is for local use only; do not expose XAMPP to the internet.

## Database files

**For a working login**, follow the XAMPP setup above. CampusCare creates its own tables. You can also use [schema.sql](database/schema.sql) to create the empty database manually before opening the app.

**For a restore test**, use [campuscare_sample_export.sql](database/campuscare_sample_export.sql). It contains two synthetic users (one administrator and one student) and 100 complaints. Both password fields are set to `DISABLED`, so neither account can sign in. Importing this file into the application database would also prevent first-run administrator setup.

### Verify the sample in phpMyAdmin

1. Create a separate, empty database named `campuscare_restore_test`. Keep `cui_campuscare` unchanged.
2. Select the new database, choose **Import**, and upload `database/campuscare_sample_export.sql`. The export creates both tables, so skip the schema import here.
3. Open the **SQL** tab in the test database and run these queries.

```sql
SELECT COUNT(*) AS users_restored FROM users;
SELECT COUNT(*) AS complaints_restored FROM complaints;
SELECT status, COUNT(*) AS complaints FROM complaints GROUP BY status;
```

Expect **2 users** and **100 complaints** distributed as follows.

| Pending | In Progress | Resolved |
| ---: | ---: | ---: |
| 34 | 33 | 33 |

To back up your own application data, select `cui_campuscare` in phpMyAdmin and choose **Export → Quick → SQL**. Keep that export private because it contains user details and password hashes.

## Check it manually

| Action | Expected result |
| --- | --- |
| Submit Internet, A Block Lab 2, Wi-Fi disconnects | A new numbered Pending complaint appears |
| Enter only spaces in the description | Validation error and no new record |
| Sign in as a second student | The first student's complaint stays private |
| As admin, expand the row and save In Progress | Both accounts show the new status after refresh |
| Mark Resolved and open Summary | Resolved increases by one and the total stays the same |
| Use Print summary | The browser print preview opens |
| Restart and sign back in | Previous complaints remain available |

## Folder guide

- `index.php` handles requests and decides which page to show.
- `config/database.php` holds the local database settings.
- `app/bootstrap.php` starts sessions, connects to the database and defines the shared validation lists. If you change the statuses, update the SQL enum as well.
- `app/reports.php` loads the records each role may see and computes the totals.
- `actions/auth.php` handles first setup, sign-in and student registration.
- `actions/complaints.php` handles submissions and administrator status updates.
- `views/` holds the HTML templates.
- `assets/` holds the stylesheet (including print styles), `app.js` (status filter and print), the logo and the campus illustration.
- `database/` holds the SQL files described above.

## Known limits

The app is designed for a small dataset and loads a user's permitted complaints as one list. Student registration does not verify enrollment or email ownership, and there is no password recovery. A Resolved status records an administrator's decision; it does not verify a physical repair.

## Project management report

The full Project Management Report for CSE-494 (all twelve knowledge areas, test results, screenshots and closure report) is submitted as a separate PDF.
