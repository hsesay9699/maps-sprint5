
# MAPS Bird Data Management System

## Project Overview

The MAPS Bird Data Management System is a PHP and MySQL application developed to support bird monitoring and data management for the Ohio Department of Natural Resources (ODNR).

The application allows users to enter, view, edit, and search bird records. It supports 13 nets, eight collection days per season, and historical years from 2016 through 2026. The year 2024 is represented as no data collected rather than zero birds.

## Technologies Used

- HTML
- CSS
- PHP
- MySQL
- XAMPP
- Visual Studio Code
- GitHub
- Trello

## Sprint 5 - Working Prototype

- Created a relational MySQL database.
- Developed a working bird entry form.
- Connected the website to the database.
- Implemented initial data validation.
- Supported 13 nets and eight collection days.
- Implemented historical year filtering.
- Created the technology decision matrix.

## Sprint 6 - Core Feature Development

- Added individual bird record viewing.
- Implemented editing and updating existing records.
- Added search filters for year, species, and net.
- Updated band-size and status options.
- Improved validation and error handling.
- Tested record submission and data persistence.

## Setup Instructions

1. Install XAMPP and Visual Studio Code.
2. Start Apache and MySQL in XAMPP.
3. Open the MAPS-Sprint5 project folder in Visual Studio Code.
4. For a new installation, open http://localhost/phpmyadmin and import database/schema.sql.
5. Create a restricted local database account with SELECT, INSERT, and UPDATE permissions on the maps database.
6. Copy src/config.example.php to src/config.local.php and configure the local database credentials.
7. Open the Visual Studio Code terminal from the project folder.
8. Run the following PowerShell command:

```powershell
& 'C:\xampp\php\php.exe' -S localhost:8000 -t public
```

9. Open http://localhost:8000 in a web browser.

Do not reimport the initial database schema over an existing database without reviewing the changes.

## Project Structure

- database/ - Database schema and table definitions.
- docs/ - Technology decisions, assumptions, and testing documentation.
- public/ - Website interface and application functionality.
- src/ - Database connection and server-side validation.
- tests/ - Application validation tests.
- .gitignore - Excludes private configuration files from Git.

## Testing

The application was tested for the following:

- Successful bird record submission.
- Viewing existing bird records.
- Editing and updating records.
- Searching by year, species, and net.
- Missing required fields.
- Invalid measurements.
- Database connectivity.
- Database error handling.
- Data persistence after refreshing.
- Responsive design and keyboard navigation.
- Correct representation of 2024 as no data collected.

## Security

The application uses parameterized SQL queries and server-side validation to improve data security.

Local database credentials must remain in config.local.php and must not be uploaded to GitHub.

Permanent deletion is not implemented to protect historical research records. Users can correct existing records through the Edit feature.

The application is currently intended for local development and testing. Authentication, authorization, and a security review are needed before public deployment.

## Current Limitations

Actual historical bird records have not been included in the project. Scientific validation rules for band-size and status values require further client confirmation.

## Dependencies

- PHP 8 or higher
- PDO MySQL
- MySQL or compatible MariaDB
- XAMPP for local development

No additional Composer packages or JavaScript dependencies are required.

## GitHub Repository

https://github.com/hsesay9699/maps-sprint5

## Future Improvements

- Expand historical data management.
- Develop reporting and visualization features.
- Improve the user interface based on feedback.
- Continue improving security and data validation.
