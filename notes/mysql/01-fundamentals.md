# MySQL 01 · Fundamentals: Databases, Tables, Data Types & CRUD

> Revision notes. Written for **MySQL 8.4 LTS** (installed on this machine as the `MySQL84` Windows service).
> Used in: designing the database for this app (Contacts, Notes, Tasks). Later it replaces the hard-coded HTML (JobTrack Milestone 10, PDO).
> Docs: [MySQL 8.4 Reference Manual](https://dev.mysql.com/doc/refman/8.4/en/) · [Data types](https://dev.mysql.com/doc/refman/8.4/en/data-types.html) · [CREATE TABLE](https://dev.mysql.com/doc/refman/8.4/en/create-table.html) · [SELECT](https://dev.mysql.com/doc/refman/8.4/en/select.html)
> Examples use a made-up `library` database (books, members) so that **your app's tables stay yours to design**.

---

## The MySQL learning path (one note per topic)
| # | Topic | Applied to this app |
|---|---|---|
| **01** | **Fundamentals: databases, tables, data types, constraints, basic CRUD** (this note) | Create the `contacts`, `notes`, `tasks` tables |
| 02 | SELECT in depth: WHERE, operators, NULL, ORDER BY, LIMIT, built-in functions | Search contacts, filter tasks by status/priority, sort by due date |
| 03 | Relationships and foreign keys: one-to-many, many-to-many, ON DELETE | A task belongs to a contact; tags on notes |
| 04 | JOINs: inner, left, right, self, anti-join | "Contacts with their open tasks" |
| 05 | GROUP BY, HAVING, aggregates | The Tasks stats row (to do / in progress / done counts) |
| 06 | Subqueries, EXISTS vs IN, CTEs (`WITH`), recursive CTEs | "Contacts with no tasks", overdue reports |
| 07 | Window functions: ROW_NUMBER, RANK, LAG/LEAD, running totals | "Latest note per contact" |
| 08 | Indexes and EXPLAIN | Make the search and filters fast |
| 09 | Transactions, isolation levels, locking (InnoDB) | Safe multi-step changes |
| 10 | Schema design and normalisation (1NF to 3NF), when to denormalise | Review the whole schema |
| 11 | MySQL from PHP: PDO, prepared statements, SQL injection | Load and save real data in the app |

Your learning plan's Week 3–4 drills use the free **Sakila** sample database (a DVD-rental shop) for query practice. We'll install it at topic 02.

---

## Part A: The core ideas

### A1. What MySQL is
- A **relational database management system (RDBMS)**. It stores data in **tables** (rows and columns) and you talk to it in **SQL** (Structured Query Language).
- It's a **server**: a background program (here, the Windows service `MySQL84`, on **port 3306**) that clients connect to. Your PHP code, the `mysql` command-line client and GUI tools are all *clients*.
- **Relational** means tables are linked through keys: a task row stores the `id` of the contact it belongs to (topic 03).

### A2. The hierarchy
**Server** → contains **databases** (MySQL also calls them **schemas**; the words are synonyms here) → each contains **tables** → made of **columns** (with a fixed data type) and **rows** (records).

| Spreadsheet idea | Database term |
|---|---|
| The whole workbook | Database / schema |
| A sheet | Table |
| A column header and its type | Column (field) |
| A row | Row (record) |
| A row number | **Primary key** (but chosen deliberately, see C1) |

### A3. The kinds of SQL statement
| Group | Statements | What they do |
|---|---|---|
| **DDL** (Data Definition Language) | `CREATE`, `ALTER`, `DROP`, `TRUNCATE`, `RENAME` | Change the **structure** |
| **DML** (Data Manipulation Language) | `INSERT`, `UPDATE`, `DELETE` | Change the **data** |
| **DQL** (Data Query Language) | `SELECT` | Read data |
| **DCL** (Data Control Language) | `GRANT`, `REVOKE` | Permissions |
| **TCL** (Transaction Control Language) | `START TRANSACTION`, `COMMIT`, `ROLLBACK` | Transactions (topic 09) |

"CRUD" = **C**reate (`INSERT`), **R**ead (`SELECT`), **U**pdate (`UPDATE`), **D**elete (`DELETE`).

### A4. SQL syntax rules
- Every statement ends with `;`.
- **Keywords are case-insensitive.** Convention: write them in UPPERCASE (`SELECT`) and names in lowercase snake_case (`due_date`).
- **String literals use single quotes:** `'Asha'`. Double quotes also work in MySQL's default mode, but they're non-standard. Stick to single quotes.
- **Identifiers** (table and column names) can be wrapped in **backticks**: `` `order` ``. You only need them when a name is a reserved word or contains odd characters. Better: **don't choose reserved words as names** (`order`, `group`, `key`, `desc`, `status` is fine).
- Comments: `-- ` (**the space after the two dashes is required**), `#`, or `/* … */`.
- Whitespace and new lines don't matter. Format your queries over several lines for readability.
- **Gotcha, table-name case:** on **Windows** table names are case-*insensitive*; on **Linux** (most servers) they're case-*sensitive*. Always use lowercase names so code that works locally also works when deployed.

---

## Part B: Connecting

### B1. The `mysql` command-line client (already installed)
- `mysql -u root -p` connects as user `root` and prompts for the password you set during installation.
- Useful client commands (these are not SQL, so no `;` is needed): `status`, `help`, `exit` (or `quit`, `\q`).
- Run a whole `.sql` file:
  - from PowerShell: `Get-Content file.sql | mysql -u root -p` (the `<` redirect works in Git Bash and cmd, not in PowerShell)
  - from inside the client: `SOURCE D:/path/to/file.sql;` (forward slashes work on Windows)
- If `mysql` isn't recognised in a terminal, its folder (`C:\Program Files\MySQL\MySQL Server 8.4\bin`) isn't on your PATH for that terminal. Restart VS Code, or use the full path.

### B2. GUI tools (pick one; all free)
| Tool | Notes |
|---|---|
| **MySQL Workbench** | Official; schema diagrams, visual EXPLAIN |
| **DBeaver Community** | Works with every database, popular in companies |
| **HeidiSQL** | Lightweight, Windows-only, fast |
| VS Code extensions (e.g. SQLTools + its MySQL driver) | Write and run SQL next to your code |

**Write your SQL in `.sql` files in the project and run them.** Typing into a GUI grid teaches nothing, and files can be committed to git (e.g. `database/schema.sql`).

### B3. Users and security (basics)
- `root` is the all-powerful admin. **Apps should never connect as root.** Later you'll create an app user that has rights on one database only (`CREATE USER` + `GRANT`).
- MySQL 8.4 uses the `caching_sha2_password` authentication method by default. The old `mysql_native_password` is **disabled by default in 8.4**, so very old tutorials and tools may fail to connect. PHP 8's PDO supports the new one.
- **Never commit passwords.** Later they go into a `.env` file, which is already in your `.gitignore`.

---

## Part C: Creating structure (DDL)

### C1. Databases
- Create: `CREATE DATABASE library CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;`
- Safe re-run: `CREATE DATABASE IF NOT EXISTS library …;`
- List: `SHOW DATABASES;` · Select one to work in: `USE library;` · Show the current one: `SELECT DATABASE();`
- Delete (**irreversible**): `DROP DATABASE library;` (or `DROP DATABASE IF EXISTS library;`)

### C2. Character sets and collations (get this right once)
- **Character set** = how text is stored as bytes. **Always `utf8mb4`**: full Unicode (Hindi, é, ₹, emoji 🎉). It's the default in MySQL 8.
  - ⚠️ MySQL's `utf8` is an old, **incomplete** 3-byte version (an alias of `utf8mb3`, deprecated) that **can't store emoji**. Never use it.
- **Collation** = how text is **compared and sorted**. The default `utf8mb4_0900_ai_ci` means:
  - `ai` = **accent-insensitive** (`'e' = 'é'`)
  - `ci` = **case-insensitive** (`'asha' = 'ASHA'`), so `WHERE name = 'asha'` finds `Asha`
  - `_bin` / `_as_cs` collations compare exactly (case- and accent-sensitive).
- These are set per server, database, table or column. Set them on the database, and tables inherit them.

### C3. Tables
**General form:**
`CREATE TABLE table_name ( column_name DATA_TYPE [constraints], …, [table constraints] ) ENGINE=InnoDB;`

**Example (library):**
- `id` `INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY`
- `title` `VARCHAR(200) NOT NULL`
- `isbn` `CHAR(13) NULL UNIQUE`
- `price` `DECIMAL(8,2) NOT NULL DEFAULT 0.00`
- `is_available` `BOOLEAN NOT NULL DEFAULT TRUE`
- `published_on` `DATE NULL`
- `created_at` `DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP`
- `updated_at` `DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`

(Written as a list to show each column; in SQL they're comma-separated inside the brackets.)

**Inspecting:** `SHOW TABLES;` · `DESCRIBE books;` (or `DESC books;`) · `SHOW CREATE TABLE books;` (the exact definition, very useful) · `SHOW COLUMNS FROM books;`

**Changing (`ALTER TABLE`):**
- add a column: `ALTER TABLE books ADD COLUMN pages INT UNSIGNED NULL AFTER title;`
- change a column: `ALTER TABLE books MODIFY COLUMN title VARCHAR(255) NOT NULL;`
- rename a column: `ALTER TABLE books RENAME COLUMN pages TO page_count;`
- remove a column: `ALTER TABLE books DROP COLUMN page_count;`
- rename a table: `RENAME TABLE books TO book;`

**Removing:** `DROP TABLE books;` deletes the structure and data. `TRUNCATE TABLE books;` empties it fast, resets `AUTO_INCREMENT`, and can't be rolled back.

**Storage engine:** **InnoDB** is the default and the only one you should use. It gives you transactions, foreign keys, row-level locking and crash recovery. (MyISAM is legacy.)

### C4. Constraints: rules the database enforces for you
| Constraint | Meaning | Notes |
|---|---|---|
| `PRIMARY KEY` | Uniquely identifies each row; implies `NOT NULL` + `UNIQUE` | **Every table has one.** Usually `id INT UNSIGNED AUTO_INCREMENT` (or `BIGINT UNSIGNED` for huge tables) |
| `AUTO_INCREMENT` | MySQL assigns the next number automatically | Numbers aren't reused after a delete, and **gaps are normal**. Never rely on ids being consecutive |
| `NOT NULL` | Value required | Default to `NOT NULL`; allow `NULL` only when "unknown / not provided" is a real state |
| `NULL` | Value may be missing | |
| `UNIQUE` | No two rows share this value | Allows several `NULL`s. Creates an index automatically |
| `DEFAULT value` | Used when an `INSERT` omits the column | `DEFAULT CURRENT_TIMESTAMP` for timestamps |
| `CHECK (condition)` | Row must satisfy the condition | **Enforced since MySQL 8.0.16**. Older tutorials say it's ignored, which is no longer true |
| `FOREIGN KEY … REFERENCES` | Value must exist in another table | Topic 03 |

**Natural vs surrogate keys:** a *natural* key is real data (an email, an ISBN); a *surrogate* key is a meaningless id. Use a **surrogate `id` as the primary key**, and put `UNIQUE` on natural keys like email. Real-world values change (people change emails); ids don't.

---

## Part D: Data types (choose the smallest type that is always big enough)

### D1. Numbers
| Type | Range (signed / unsigned) | Use for |
|---|---|---|
| `TINYINT` | −128…127 / 0…255 | Small codes, flags |
| `SMALLINT` | ±32,767 / 0…65,535 | |
| `INT` | ±2.1 billion / 0…4.29 billion | **Most ids and counts** |
| `BIGINT` | ±9.2 × 10¹⁸ | Huge tables, big counters (matches PHP's `int` range) |
| `DECIMAL(p, s)` | Exact; `p` total digits, `s` after the point | **Money.** `DECIMAL(10,2)` → up to 99,999,999.99 |
| `FLOAT` / `DOUBLE` | Approximate (IEEE-754, like PHP floats) | Scientific measurements. **Never money** (same 0.1 + 0.2 problem as PHP) |
- `UNSIGNED` = no negatives, which doubles the positive range. Use it for ids, quantities and ages.
- `INT(11)`: that number is an old "display width", **deprecated**, and it does **not** limit size. Just write `INT`.
- `BOOLEAN` / `BOOL` is an alias of `TINYINT(1)`: `TRUE` = 1, `FALSE` = 0. MySQL has no real boolean type.

### D2. Strings
| Type | Max | Use for |
|---|---|---|
| `CHAR(n)` | 255 chars, **fixed** length (padded) | Fixed-length codes: country `CHAR(2)`, ISBN `CHAR(13)` |
| `VARCHAR(n)` | Up to 65,535 **bytes** per row in total | **Most text with a known limit**: names, emails, titles |
| `TEXT` | ~64 KB | Long text: note bodies, descriptions |
| `MEDIUMTEXT` / `LONGTEXT` | 16 MB / 4 GB | Very long content |
| `ENUM('a','b','c')` | One value from a fixed list | Statuses (`'todo','in_progress','done'`) |
| `JSON` | Validated JSON document | Flexible extra data. Don't use it to avoid designing tables |
- `n` in `VARCHAR(n)` counts **characters**, not bytes. In `utf8mb4` one character can take up to 4 bytes.
- Sensible sizes: email `VARCHAR(254)` (the maximum allowed length of an email address), names `VARCHAR(100)`–`VARCHAR(150)`, titles `VARCHAR(200)`, phone `VARCHAR(30)`. **Phone numbers are strings, not numbers**: they have leading zeros and a `+`, and you never do maths on them.
- `ENUM` vs a lookup table: `ENUM` is simple and compact, but adding a value needs an `ALTER TABLE`. A separate `statuses` table is more flexible (topic 03/10). Both are valid; know the trade-off.

### D3. Dates and times
| Type | Format | Range | Use for |
|---|---|---|---|
| `DATE` | `'2026-12-08'` | year 1000–9999 | Birthdays, due dates (no time) |
| `TIME` | `'14:30:00'` | | Time of day or durations |
| `DATETIME` | `'2026-12-08 14:30:00'` | 1000–9999 | **Created/updated timestamps, event times** |
| `TIMESTAMP` | same look | **1970 to 2038** only | Stored as UTC and converted using the connection's time zone |
| `YEAR` | `2026` | 1901–2155 | Rare |
- Always write dates as `'YYYY-MM-DD'`, the same format that PHP's `date('Y-m-d')` and `<input type="date">` produce.
- **DATETIME vs TIMESTAMP** is a common interview question: TIMESTAMP stops working in 2038 and converts time zones automatically; DATETIME stores exactly what you give it. A common modern approach is `DATETIME`, with the app always storing UTC.
- Fractional seconds: `DATETIME(3)` for milliseconds.

### D4. NULL is not a value
- `NULL` means **unknown or missing**. It isn't `0`, it isn't `''`, and it isn't `'NULL'`.
- **Any comparison with NULL gives NULL** (which counts as not true): `col = NULL` never matches anything. Use **`IS NULL` / `IS NOT NULL`**.
- `<=>` is the null-safe equal: `NULL <=> NULL` is `1`.
- `COALESCE(a, b, 'default')` returns the first non-NULL value, like PHP's `??`.

---

## Part E: Basic CRUD (DML + SELECT)

### E1. INSERT (Create)
- One row: `INSERT INTO books (title, isbn, price) VALUES ('Clean Code', '9780132350884', 499.00);`
- **Always list the columns.** Without them, your insert breaks the day someone adds a column.
- Several rows in one statement: `INSERT INTO books (title, price) VALUES ('A', 100.00), ('B', 200.00), ('C', 300.00);` (faster than separate inserts).
- Omitted columns get their `DEFAULT` (or `NULL`). `AUTO_INCREMENT` columns are filled automatically.
- `SELECT LAST_INSERT_ID();` gives the id just generated on **this connection**. PDO's `lastInsertId()` uses it.
- Inserting a duplicate into a `UNIQUE` column gives **Error 1062 "Duplicate entry"**.
- **The column list and the value list must match in count and order.** A mismatch gives **Error 1136 "Column count doesn't match value count"**.
- **Quotes inside strings:** write the quote twice, as in `'Asha''s colleague'`. (`\'` also works in MySQL, but `''` is standard SQL.)
- `NULL` without quotes means "no value". `'NULL'` in quotes is the four-letter text "NULL", a classic bug.
- **An explicit value overrides the `DEFAULT`.** For example, give `created_at` a past date in seed data: `'2026-12-07 10:15:00'`.
- **Where inserts belong:** sample data goes in a **seed file** (`02-seed.sql`), not the schema file. A schema file that drops tables deletes the data on every run anyway.
- **Re-runnable seed files:** start with `TRUNCATE TABLE …;` so running the file twice gives the same rows, not duplicates. It also resets the ids to 1, 2, 3.
- **In PHP, never build an INSERT by gluing strings together with user input.** Use prepared statements with placeholders (PDO, topic 11), otherwise you have SQL injection.

### E2. SELECT (Read): the basics (deep dive in topic 02)
- All columns: `SELECT * FROM books;` Fine for exploring, but **name the columns in application code**: `SELECT id, title, price FROM books;`
- Filter: `… WHERE price < 300;` · combine with `AND` / `OR` / `NOT`, and use brackets when mixing them.
- Text matching: `WHERE title LIKE '%code%'` (`%` = any characters, `_` = exactly one).
- Lists and ranges: `WHERE id IN (1, 2, 5)` · `WHERE price BETWEEN 100 AND 300` (both ends included).
- Sort: `ORDER BY price DESC, title ASC` (`ASC` is the default). **Without `ORDER BY` the row order is not guaranteed.**
- Limit: `LIMIT 10` · paging: `LIMIT 10 OFFSET 20` (rows 21–30).
- Rename an output column: `SELECT title AS book_title …`
- Remove duplicate rows: `SELECT DISTINCT …`
- **Logical order of execution** (not the order you write it): `FROM` → `WHERE` → `GROUP BY` → `HAVING` → `SELECT` → `ORDER BY` → `LIMIT`. That's why a column alias from `SELECT` can't be used in `WHERE`.

### E3. UPDATE
- `UPDATE books SET price = 449.00, is_available = FALSE WHERE id = 3;`
- ⚠️ **Without `WHERE`, every row is updated.** Write the `WHERE` first, or test it with a `SELECT … WHERE` before you run the UPDATE.
- Arithmetic is fine: `SET price = price * 0.9`.

**The safe 3-step routine (use it every time):**
1. **Look first:** `SELECT id, title, price FROM books WHERE id = 3;` Check that the `WHERE` finds exactly the row(s) you mean.
2. **Update with the same `WHERE`:** `UPDATE books SET price = 449.00 WHERE id = 3;`
3. **Check:** run the `SELECT` again.

**Reading the reply:** `Query OK, 1 row affected` / `Rows matched: 1  Changed: 1  Warnings: 0`
- *Rows matched* is how many rows the `WHERE` found.
- *Changed* is how many actually got a different value. Setting a value a row already has gives Matched 1, Changed 0, and then `ON UPDATE CURRENT_TIMESTAMP` does **not** fire.

**Prefer `WHERE id = …`** (the primary key). It hits exactly one row. `WHERE name = 'Asha Sharma'` could match two people.

**Common patterns**
| Goal | Example |
|---|---|
| Several columns at once | `SET price = 399.00, is_available = TRUE` |
| Clear a value | `SET isbn = NULL` (only if the column allows `NULL`, otherwise **1048**) |
| Calculate from the current value | `SET price = price * 0.9` · `SET due_date = due_date + INTERVAL 3 DAY` |
| "Now" / "today" | `SET completed_at = NOW()` · `CURDATE()` gives today's date |
| Several rows on purpose | `UPDATE tasks SET priority = 'high' WHERE status = 'todo' AND due_date < CURDATE();` |
| Limit how many rows change (MySQL extension) | `UPDATE … WHERE … ORDER BY created_at LIMIT 10;` |

**Constraints still apply to updates:** a duplicate value in a `UNIQUE` column gives **1062**, an invalid `ENUM` value **1265**, and `NULL` in a `NOT NULL` column **1048**.

**Two safety nets while learning**
1. **Safe-updates mode:** log in with `mysql -u root -p --safe-updates` (or run `SET SQL_SAFE_UPDATES = 1;`). MySQL then **refuses** an `UPDATE`/`DELETE` whose `WHERE` doesn't use a key column (and has no `LIMIT`), with error **1175**.
2. **Try it, look, undo it, with a transaction** (InnoDB):
   - `START TRANSACTION;`
   - run the `UPDATE` (or `DELETE`)
   - `SELECT …` to look at the result
   - `ROLLBACK;` undoes everything since `START TRANSACTION`, and `COMMIT;` keeps it.

   Transactions get a full topic later (09). DDL statements such as `CREATE`, `DROP` and `TRUNCATE` **commit automatically** and can't be rolled back.

### E4. DELETE
- `DELETE FROM books WHERE id = 3;`
- ⚠️ **Without `WHERE`, every row is deleted.** Same habit: run a `SELECT` with that `WHERE` first.
- `DELETE` (removes chosen rows, can be rolled back, keeps the `AUTO_INCREMENT` counter) vs `TRUNCATE` (empties the whole table, resets the counter, can't be rolled back) vs `DROP` (removes the table itself).
- **Soft delete:** many apps don't delete rows. They add a `deleted_at DATETIME NULL` column and filter on `deleted_at IS NULL`. Laravel calls this SoftDeletes.

### E5. Safety habits
- Your GUI may have a "safe updates" mode that blocks `UPDATE`/`DELETE` without a key in the `WHERE`. Keep it on while learning.
- Keep schema and seed scripts **re-runnable**: `DROP TABLE IF EXISTS …` then `CREATE TABLE …`, so you can rebuild your practice database from scratch at any time.

---

## Part F: Strict mode and errors
- MySQL 8 runs in **strict mode** by default (`STRICT_TRANS_TABLES` is in `sql_mode`). A value that's too long, a wrong type or a missing `NOT NULL` value is an **error**, not a silent truncation. Old tutorials show silent truncation; that was the old non-strict behaviour.
- See the current modes: `SELECT @@sql_mode;`
- Common errors: **1062** duplicate entry · **1048** column cannot be null · **1406** data too long · **1452** foreign key constraint fails · **1146** table doesn't exist · **1064** SQL syntax error (look just *before* the point it mentions) · **1045** access denied (wrong user or password).

---

## Part G: Gotchas checklist
1. Use `utf8mb4`, never `utf8`.
2. `= NULL` never matches. Use `IS NULL`.
3. `UPDATE` / `DELETE` without `WHERE` hits every row.
4. No `ORDER BY` means no guaranteed order.
5. Money is `DECIMAL`, never `FLOAT`.
6. Phone numbers and postcodes are strings.
7. `INT(11)` doesn't limit size; the number is a deprecated display width.
8. `AUTO_INCREMENT` gaps are normal.
9. `--` comments need a space after them.
10. Lowercase table names (case-sensitivity differs on Linux).
11. Default collation is case- and accent-insensitive: `'asha' = 'Asha'`.
12. `TIMESTAMP` ends in 2038.
13. Always name columns in `INSERT` and in app `SELECT`s.
14. Apps don't connect as root.

---

## Part H: Interview questions
1. What is a primary key? Natural vs surrogate key?
2. `CHAR` vs `VARCHAR` vs `TEXT`?
3. `DATETIME` vs `TIMESTAMP`?
4. Why `DECIMAL` for money?
5. What's the difference between `DELETE`, `TRUNCATE` and `DROP`?
6. `utf8` vs `utf8mb4` in MySQL?
7. What does `NULL` mean, and why doesn't `= NULL` work?
8. DDL vs DML?
9. What does InnoDB give you over MyISAM?
10. In what order is a `SELECT` logically executed, and why can't you use a `SELECT` alias in `WHERE`?
11. What is a collation? What does `_ci` mean?
12. What does `AUTO_INCREMENT` guarantee, and what does it not guarantee?

> My answers:
>
> 1.

---

## Part I: Practice (you write all the SQL)
Create a folder `apps/vanilla-php/database/` and write each task as a `.sql` file. Run it with the `mysql` client and commit it.

1. **`00-database.sql`**: create a database for this app (pick a name, e.g. `vanilla_php`) with `utf8mb4` and the default 8.4 collation. Make it re-runnable.
2. **`01-schema.sql`**: design and create three tables, **`contacts`**, **`notes`** and **`tasks`**, based on the forms you built in the UI:
   - look at each form's fields (`name="…"`) and pick a column, data type, size and `NULL` / `NOT NULL` for each one
   - every table: a surrogate primary key, plus `created_at` / `updated_at` with sensible defaults
   - `contacts`: email must be unique
   - `tasks`: priority and status limited to the values in your `<select>`s (choose `ENUM` or `CHECK`, and write a comment saying why); due date without a time
   - leave relationships out for now (topic 03 adds "a task belongs to a contact")
   - make the script re-runnable (`DROP TABLE IF EXISTS` first)
3. **`02-seed.sql`**: insert the sample data shown in your UI (3 contacts, 3 notes, 6 tasks) using multi-row inserts. Include "Zoë Kapoor" and check the ë survives.
4. **`03-crud-practice.sql`**: write queries for:
   - all contacts sorted by name
   - tasks that are not done, highest priority first, then earliest due date
   - notes whose title or body contains "PHP"
   - mark task "Build the Task Manager page" as done (UPDATE with a safe WHERE)
   - delete one contact by id, after first running the matching SELECT
   - try to insert a contact with a duplicate email, and write the error code in a comment
   - try inserting a task with an invalid status, and write down what happens
5. **Explore:** run `SHOW CREATE TABLE tasks;` and compare it with what you wrote. What did MySQL add by itself?

When you're done, send me the files and I'll review the schema (types, sizes, NULLs, naming, constraints) line by line.
