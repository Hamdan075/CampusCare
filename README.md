# CampusCare | COMSATS University Islamabad, Sahiwal Campus

Local learning project. AI-assisted reference implementation. The CSE-494 paper requires independent student development. This package is not evidence of that work or an official university service.

## Start in XAMPP

1. Extract the campuscare folder into C:\xampp\htdocs so that C:\xampp\htdocs\campuscare\index.php exists.
2. Start Apache and MySQL in XAMPP Control Panel. Use PHP 8.2 with pdo_mysql and mbstring enabled.
3. Open http://localhost/campuscare/ on this computer. If Apache uses another port, add it after localhost.
4. Create the first administrator with a name, email and password. Save these credentials locally. There is no preconfigured password.
5. Sign out. Select Create account to register a student. To use both accounts at once, open a private browser window for one of them.

The app creates cui_campuscare and the users and complaints tables automatically. No cloud, package installation or external API is needed. If you have changed XAMPP's MySQL credentials or port, edit config/database.php. The default is root with an empty password on 127.0.0.1 port 3306. This setup is for local development only. The portal accepts only loopback requests. Use sample data and do not expose XAMPP to the internet.

If automatic creation is unavailable, import database/schema.sql through phpMyAdmin with an account allowed to create the database. The schema contains no test data. To back up actual records, select cui_campuscare in phpMyAdmin, choose Export, Quick, SQL and save outside htdocs. Keep the export private. It includes user details and password hashes.

## Verify manually

| Action | Expected result |
| --- | --- |
| Submit Internet, A Block Lab 2, Wi-Fi disconnects | A new numbered Pending complaint appears |
| Enter only spaces in the description | Validation error and no new record |
| Sign in as a second student | First student's complaint stays private |
| As admin, expand the row and save In Progress | Both accounts show the new status after refresh |
| Mark Resolved and open Summary | Resolved increases by one and the total stays constant |
| Use Print summary | Browser print preview opens |
| Restart and sign back in | Previous complaints remain available |

## Maintenance map

- index.php handles requests and permitted pages.
- config/database.php holds local settings.
- database/schema.sql defines both tables.
- app/bootstrap.php starts sessions, connects to MariaDB and defines common validation lists. If you change statuses, update the SQL enum and the existing database too.
- app/reports.php retrieves role-scoped records and computes totals.
- actions/auth.php handles first setup, login and student registration.
- actions/complaints.php handles submissions and administrator updates.
- views/ contains separate HTML templates with PHP for dynamic content.
- assets/style.css holds colors, responsive layout and print styles.
- assets/app.js handles status filtering and print.
- assets/logo.png is the campus seal. Replace this file to change the logo. assets/seal.jpg is the fallback from the question paper. assets/campus.svg is a decorative campus illustration.

The app intentionally uses a small dataset. It loads the current user's permitted complaints as one list. Student registration does not verify enrollment or email ownership. There is no password recovery service.
