# CampusCare — Campus Complaint and Maintenance Management System

CampusCare is a small web application where students report problems with university facilities and an administrator reviews them, updates their status and prints a summary. It was built as the final-term project for **CSE-494 Software Project Management** (BSE, Semester 7, Fall 2026) at **COMSATS University Islamabad, Sahiwal Campus**.

- **Author:** Muhammad Hamdan Aslam (FA23-BSE-099), solo project
- **Instructor:** Mr. Bilal Shabbir Qaisar
- **Developed:** 16, 17 and 18 December 2026 (three days). Published to GitHub on 19 December 2026.
- **Development note:** The code was written with AI assistance. The author presents the project, explains its design and code, and is responsible for the project management report.

## What it does

| Module | Who uses it | What it does |
| --- | --- | --- |
| Complaint submission | Student | Submit a complaint with a category (classroom, laboratory, furniture, electricity, internet), a location and a description. Every complaint gets a reference number and starts as Pending. A student sees only their own complaints. |
| Administration | Administrator | View all complaints and change a status to Pending, In Progress or Resolved. |
| Summary reporting | Administrator | Totals by status and by category, plus the resolution rate. |

Supporting functions: first-run administrator setup, student registration and sign-in.
Two extra features: a status filter on the complaint list, and a Print summary button.

## Project limits followed

Three days, three modules, one database type (MariaDB/MySQL), two roles (student, admin), two tables (`users`, `complaints`), no AI features, no external APIs, no payment gateway and no cloud service. The application runs locally and accepts only local requests.

## Technology

PHP 8.2 (PDO MySQL, mbstring), MariaDB, HTML, CSS and JavaScript, run on XAMPP. Security: passwords are hashed, SQL uses bound parameters, displayed text is escaped, forms carry tokens, and permissions are enforced on the server.

## Run it locally (XAMPP)

1. Extract the `campuscare` folder into `C:\xampp\htdocs` so that `C:\xampp\htdocs\campuscare\index.php` exists.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel. Use PHP 8.2 with `pdo_mysql` and `mbstring` enabled.
3. Open `http://localhost/campuscare/`. If Apache uses another port, add it after `localhost`.
4. Create the first administrator with a name, email and password. There is no preconfigured password.
5. Sign out, choose **Create account** and register a student. Use a private browser window to sign in as both at once.

The app creates the database `cui_campuscare` and its two tables automatically. If your XAMPP MySQL uses other credentials or a port other than 3306, edit `config/database.php`. The default is user `root`, no password, `127.0.0.1`, port 3306. This setup is for local use only; do not expose XAMPP to the internet.

## Database files

| File | Contents |
| --- | --- |
| `database/schema.sql` | Empty database: the `users` and `complaints` tables. |
| `database/campuscare_sample_export.sql` | Export of a sample database with synthetic data: 3 demo accounts and 5 complaints (1 Pending, 1 In Progress, 3 Resolved). |

To load the sample data, import `campuscare_sample_export.sql` in phpMyAdmin (Import tab). The demo accounts are `admin@campuscare.local`, `demo.student@campuscare.local` and `second.student@campuscare.local`, all with the password `Demo@12345`. They are for local demonstration only. Importing the sample skips the first-run administrator setup because an admin already exists.

To back up real records, select `cui_campuscare` in phpMyAdmin and choose Export, Quick, SQL. Keep that file private, because it contains user details and password hashes.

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
