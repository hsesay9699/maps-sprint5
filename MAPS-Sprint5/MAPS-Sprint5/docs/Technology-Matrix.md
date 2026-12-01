# Sprint 5 — Technology Decision Matrix

Proposed stack for MAPS: HTML/CSS, PHP 8, MySQL 8.0.16+ (or MariaDB 10.11+ after compatibility testing), Git/GitHub, and XAMPP for local development. A client-approved PHP/MySQL host with HTTPS is the proposed deployment target, not a purchased or configured service.

| Technology selected | Purpose | Risks / limitations | Alternatives considered | Reason for selecting |
|---|---|---|---|---|
| HTML5 and CSS3 (front end) | Responsive forms and record tables | More manual UI work; native validation can be bypassed | React, Bootstrap | Accessible native controls, minimal dependencies and straightforward maintenance for a form-centered workflow. |
| PHP 8 (back end) | Server validation, requests, database access | Requires secure configuration and maintained PHP version | Node.js/Express, Python/Flask | PDO supports prepared statements and transactions; simple deployment alongside a relational database. |
| MySQL 8 (database) | Relational storage for seasons, days, nets, species and captures | Requires database administration, backups and migrations | PostgreSQL, SQLite | Foreign keys, constraints, transactions and SQL filtering fit the related data and multi-user growth. |
| XAMPP locally; managed PHP/MySQL hosting later | Development and eventual deployment | XAMPP is not production hosting; managed hosting has ongoing cost and provider restrictions | VPS, Docker, cloud application hosting | Local development is simple; a managed host can reduce client maintenance if it meets security and backup requirements. |

## Supporting choices
Git and public GitHub: meaningful commits and code review; no real bird data or credentials in public source. Trello: task tracking. Native HTML controls and CSS rather than a component dependency. Charts deferred until the data and analysis requirements are confirmed; Chart.js is a candidate. Authentication is deferred for this local-only prototype; before external deployment, implement role-based access, password hashing, secure sessions and HTTPS. CSV import/export is a future candidate with staging and validation, not a completed feature.

## Evaluation summary
Relational integrity, accessibility, low dependency overhead, development speed and long-term support favor this stack. Open-source components reduce licensing costs; hosting and maintenance are separate costs to confirm with the client. Official documentation: https://www.php.net/docs.php ; https://dev.mysql.com/doc/ ; https://developer.mozilla.org/ ; https://docs.github.com/ . These are reference links for review, not a claim that external research was conducted.
