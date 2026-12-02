# Sprint 5 testing and Trello

## Manual acceptance tests (run locally; record actual outcome)
| Test | Action | Expected result | Actual |
|---|---|---|---|
| Valid capture | Use the synthetic example in README | Saved confirmation and new row | Pending |
| Required fields | Leave species blank | Rejected | Pending |
| Invalid date/year | Submit 2024 or invalid calendar date | Rejected | Pending |
| Net/day constraints | Try net 14 or day 9 using modified request | Server rejects | Pending |
| Measurement | Enter negative or nonnumeric value | Rejected | Pending |
| Band size | Submit an unapproved value using modified request | Rejected | Pending |
| Collection conflict | Use existing day with a different date | Rejected | Pending |
| Suspicious duplicate | Submit same nonblank band, date, net and time twice | Second rejected | Pending |
| Persistence | Refresh, then restart local PHP server | Record remains, no duplicate | Pending |
| Database | Run SELECT * FROM maps.birds in phpMyAdmin | Saved row present | Pending |
| Year filter | Choose 2024 | No data collected, not zero birds | Pending |
| Record not found | Filter an empty collected season | No matching records found | Pending |
| Server error | Stop database and reload | Clear server error, no credentials exposed | Pending |
| Responsive | Resize to phone width | Form usable, table scrolls | Pending |

Run `php tests/validation-test.php` (or XAMPP PHP executable) for isolated server validation checks. Full database tests require MySQL/MariaDB and PDO MySQL; PHP syntax and isolated validation checks do not establish end-to-end success.

## Suggested Trello cards
Create these in Sprint 5, attach relevant commit links, add labels and move to the correct column as work is actually verified.

| Card | Label | Acceptance criteria |
|---|---|---|
| Evaluate and choose stack | Research | Compare front/back end, database, hosting and supporting tools; publish matrix |
| Set up public repo | Infrastructure | README, dependencies, ignored secrets and public link |
| Implement relational schema | Database | Keys, relationships, 13 nets, eight days and 2024 distinction |
| Build bird entry and records UI | Front end | Form, confirmation, retrieved record and responsive layout |
| Implement validation | Back end | Reject invalid values; confirm rules with client |
| Confirm approved band sizes and prior designs | Blocked / client review | Obtain approved codes and reconcile Sprint 3–4 |
| Test prototype locally | Testing | Record actual results for acceptance checks |
| Update repository and submit | Documentation | Push meaningful commits and submit public link |

## Final checklist
Verify local application and database connection, complete testing, review assumptions with client, update Trello statuses and push code/documentation to GitHub. Submit public repository URL. No final deployment or complete historical digitization is required in Sprint 5.


## Sprint 6 Testing Results

| Test | Result |
|---|---|
| View individual bird records | Passed |
| Edit and update records | Passed |
| Filter by year, species, and net | Passed |
| Clear search filters | Passed |
| Missing required fields | Passed |
| Invalid measurements | Passed |
| Band-size and status options | Passed |
| 2024 historical year display | Passed |
| Database error handling | Passed |
| Data persistence after refreshing | Passed |
| Responsive design | Passed |
| Keyboard navigation | Passed |

The MAPS application successfully allows users to view, edit, and search existing bird records. Updated records are saved in the MySQL database.

The supplied band-size and status options are available, but their scientific rules still require client confirmation.
