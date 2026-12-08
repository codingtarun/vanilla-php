# JobTrack: a job-application tracker in plain PHP

We learn core PHP by building one small app step by step, with no framework and no AI-written code.
It's the plain-PHP twin of your Laravel capstone (`Company` + `Application`). When you reach Laravel in Week 5 you'll know exactly what the framework is doing for you.

## How we work
1. **Claude explains** the new concept and writes a complete note in `notes/<subject>/`.
2. **You read the note** and build the milestone yourself.
3. **Claude reviews** your code with line references. You fix it. Then tick the milestone below.

## What the app does in the end
Track the jobs you've applied to: company, role, status (Applied → Interview → Offer / Rejected), salary, date applied and notes. It has a list with filters and search, add/edit/delete, a stats dashboard, login, and a MySQL database.

## Milestones

| # | Milestone | New concepts (note) | Done |
|---|---|---|---|
| 1 | **CLI report:** hard-coded applications printed as a table plus stats | Data types, variables, built-ins ([01](notes/php/01-data-types-variables-builtins.md)) · Operators and control flow ([02](notes/php/02-operators-control-flow.md)) | [ ] |
| 2 | **Functions refactor:** split the script into small typed functions with `strict_types` | Functions and the PHP 8 type system (03) | [ ] |
| 3 | **Save to a file:** load/save applications as JSON; CLI commands `add`, `list`, `status` | File I/O, JSON, `$argv`, errors vs exceptions (04) | [ ] |
| 4 | **Move to the browser:** a list page and an add form using the built-in server | HTTP, forms, superglobals, escaping output, validation, Post/Redirect/Get (05) | [ ] |
| 5 | **Sessions:** flash messages, remembered filters | Sessions and cookies (06) | [ ] |
| 6 | **OOP refactor:** `Application` class, `Status` enum | Classes, constructor promotion, `readonly`, enums, `match` (07) | [ ] |
| 7 | **Repository and exceptions:** a `JsonApplicationRepository` behind an interface | Interfaces, abstract classes, traits, custom exceptions (08) | [ ] |
| 8 | **Composer:** namespaces and PSR-4 autoloading, plus code style | Namespaces, Composer, PSR-4 / PSR-12 (09) | [ ] |
| 9 | **Front controller:** a tiny router and controllers | Routing, the request lifecycle, a hand-made DI container (10) | [ ] |
| 10 | **MySQL:** a `PdoApplicationRepository` replaces JSON | PDO, prepared statements, transactions (11) | [ ] |
| 11 | **Users and security:** register/login, CSRF | `password_hash`, sessions for auth, CSRF, XSS, SQL injection (12) | [ ] |
| 12 | **Tests:** PHPUnit tests for the domain classes and repository | PHPUnit, test doubles (13) | [ ] |

Folder plan: one folder per milestone (`m01-cli-report/`, `m02-functions/`, …) so you can compare how the code evolved.

---

## Milestone 1: CLI report

**Concepts:** notes 01 and 02. No user-defined functions yet; that's Milestone 2.

**Build:** `m01-cli-report/report.php`, run with `php m01-cli-report/report.php`.

**Requirements**
1. Hard-code **at least 8 applications** as an array of associative arrays. Each has `company` (string), `role` (string), `status` (one of `applied`, `interview`, `offer`, `rejected`), `salary` (int, yearly, in rupees; can be `null` if not disclosed), `applied_on` (a `Y-m-d` string) and `remote` (bool).
   Include edge cases: a `null` salary, a company name with extra spaces and odd casing, and a non-English (multibyte) character in a name.
2. Print a **header** with the total count and today's date.
3. Print an **aligned table**: #, Company (trimmed and title-cased), Role, Status (uppercase), Salary (formatted like `12,00,000` or `1,200,000`, or `n/a` when null), Remote (`Yes` / `No`), and **days since applied**. Columns must line up even when names have different lengths.
4. Print **stats**:
   - count per status (a frequency map)
   - average, minimum and maximum salary, **ignoring nulls**
   - % of applications that are remote, to one decimal place
   - the most recent and the oldest application
5. Print a **"needs follow-up" list**: status `applied` and applied more than 14 days ago.
6. Sort the main table by `applied_on`, newest first.
7. Use `match` for the status → label mapping, at least one `foreach`, and `continue` somewhere it makes sense. No `==`: use only `===` / `!==`.

**Stretch**
- Sort a second copy by salary descending, with `null` salaries last.
- Read an optional status filter from the command line (`$argv[1]`). It's fine to just look `$argv` up in the manual now; it's properly covered in note 04.

**Self-check before you send it for review**
- Did any comparison rely on type juggling?
- Does the table still line up if a company name has `é` or `ü` in it? (`str_pad` counts bytes…)
- Run with `error_reporting(E_ALL)`: are there any warnings?
