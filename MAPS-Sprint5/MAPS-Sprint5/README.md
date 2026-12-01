# MAPS — Sprint 5 working prototype

A local PHP/MySQL application for entering and viewing individual bird captures. Supports 13 nets, eight collection-day slots per season, and historical years 2016–2026, explicitly distinguishing 2024 as no data collected. No actual historical records are bundled.

## Setup in Windows / VS Code
1. Install XAMPP (PHP 8 and a supported MySQL/MariaDB version) and VS Code. Start MySQL from the XAMPP Control Panel. Start Apache if you need phpMyAdmin.
2. Extract this folder and open it using VS Code > File > Open Folder. You may keep it outside htdocs.
3. Open http://localhost/phpmyadmin and import `database/schema.sql` into a fresh database. The script creates `maps`. Do not rerun it against an existing project database without reviewing migrations.
4. Create a local database user with SELECT, INSERT and UPDATE privileges on maps.*. In phpMyAdmin's SQL tab as an administrator, run the following, replacing the example password with your own strong local password:
   ```sql
   CREATE USER 'maps_app'@'localhost' IDENTIFIED BY 'REPLACE_WITH_LOCAL_PASSWORD';
   GRANT SELECT, INSERT, UPDATE ON maps.* TO 'maps_app'@'localhost';
   ```
5. Copy `src/config.example.php` to `src/config.local.php`. Enter the matching local credentials. This file is ignored by Git. Alternatively set DB_HOST, DB_NAME, DB_USER and DB_PASSWORD environment variables. If connecting locally fails, verify the MySQL port and account host configuration.
6. In the VS Code terminal (PowerShell), run `& 'C:\xampp\php\php.exe' -S localhost:8000 -t public` from the project root (adjust path if needed). On systems with PHP in PATH use `php -S localhost:8000 -t public`. The PDO MySQL driver must be enabled. Open http://localhost:8000 . Keep terminal running during testing.
7. Enter a synthetic example: date 2026-05-20, time 08:30, day 1, net 3, species American Robin. Optional fields may be blank. These values are demonstration data, not historical observations. Save, verify the record and refresh. Use year filters to inspect 2024 and 2026.

## Project structure
- `public/`: form, request processing, record display and CSS. Only this directory should be exposed by the web server.
- `src/`: PDO configuration and server-side validation.
- `database/schema.sql`: relational schema and station lookup values.
- `docs/`: decision matrix, assumptions, Trello and test plan.
- `tests/`: standalone validation tests.

## Dependencies and deployment
PHP 8+, PDO MySQL, MySQL 8.0.16+ or a compatible MariaDB 10.11+ server. No Composer packages or JavaScript dependencies. For future hosting select a maintained PHP/MySQL provider with HTTPS, backups, restricted database permissions, secret configuration, access control and logging. Do not publicly deploy this prototype before authentication/authorization and security review. Public source repository does not mean public client records.

## GitHub submission
Create an empty PUBLIC repository named maps-sprint5 (do not initialize with a README). In the VS Code terminal run:
```sh
git init
git add .gitignore README.md docs/Technology-Matrix.md docs/Assumptions.md
git commit -m "Document technology decisions and setup"
git add database src
git commit -m "Implement relational schema and server validation"
git add public tests docs
git commit -m "Add capture form, record listing and test plan"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/maps-sprint5.git
git push -u origin main
```
Replace YOUR-USERNAME with your account. These are suggested staging steps; continue to commit real changes as you develop and test. Verify that local credentials and client data are not visible. If Git asks for identity, configure your own name and email. Submit the repository URL and update Trello. Do not claim tests or tasks completed until verified.
