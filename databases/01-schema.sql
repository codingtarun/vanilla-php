-- =====================================================================
-- 01-schema.sql : creates the app's database and its tables
--   contacts · notes · tasks
--
-- RE-RUNNABLE: every table is DROPPED and recreated, so ALL DATA IN THESE
-- TABLES IS LOST each time you run it. Fine while designing the schema;
-- sample data will live in its own file (02-seed.sql) and is re-inserted.
--
-- HOW TO RUN (PowerShell, from apps/vanilla-php):
--   Get-Content databases/01-schema.sql | mysql -u root -p
-- or inside the mysql> client:
--   SOURCE D:/Apps/SkillWorkspace/apps/vanilla-php/databases/01-schema.sql;
--
-- CHECK IT WORKED (mysql> client):
--   USE vanilla_php;  SHOW TABLES;  DESCRIBE contacts;  SHOW CREATE TABLE tasks;
--
-- COMMENTS IN SQL:
--   -- text     one line (the SPACE after -- is required in MySQL)
--   #  text     one line (MySQL-only)
--   /* text */  several lines
-- Every statement ends with ;  Keywords are case-insensitive (CREATE = create);
-- convention: UPPERCASE keywords, lowercase snake_case names.
-- =====================================================================


-- ---------------------------------------------------------------------
-- 0) CONNECTION CHARACTER SET
-- ---------------------------------------------------------------------
-- SET NAMES utf8mb4: the text this CLIENT sends and receives is UTF-8.
-- The tables being utf8mb4 is not enough on its own: if the connection
-- used another charset, "Zoë" could be garbled on its way in or out.
SET NAMES utf8mb4;


-- ---------------------------------------------------------------------
-- 1) THE DATABASE
-- ---------------------------------------------------------------------
-- CREATE DATABASE <name>   creates an empty database (a "schema") on the server.
--   Name: the APP's name, lowercase snake_case (no spaces or hyphens).
-- IF NOT EXISTS            a second run gives a WARNING instead of an ERROR,
--                          and the existing database (and its data) is kept.
-- CHARACTER SET utf8mb4    how text is stored: full Unicode (Zoë, ₹, emoji 🎉).
--                          Never MySQL's "utf8": an old 3-byte version without emoji.
-- COLLATE utf8mb4_0900_ai_ci
--                          how text is COMPARED and SORTED (MySQL 8 default):
--                          ai = accent-insensitive ('e' = 'é')
--                          ci = case-insensitive   ('asha' = 'Asha')
-- Tables created inside this database inherit the charset and collation.
CREATE DATABASE IF NOT EXISTS vanilla_php
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_0900_ai_ci;

-- USE <database>: every following statement runs INSIDE this database.
-- Without it, CREATE TABLE fails on a fresh connection with
-- ERROR 1046 (3D000): No database selected.
USE vanilla_php;


-- ---------------------------------------------------------------------
-- 2) DROP OLD TABLES (this is what makes the file re-runnable)
-- ---------------------------------------------------------------------
-- DROP TABLE removes the table AND its data. IF EXISTS: no error when the
-- table isn't there yet (first run).
-- Order: in REVERSE dependency order (child tables before parents).
-- There are no foreign keys yet, but once tasks references contacts
-- (MySQL topic 03), dropping contacts first would fail.
DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS notes;
DROP TABLE IF EXISTS contacts;


-- ---------------------------------------------------------------------
-- 3) TABLE: contacts   (one row per person; matches the Contact Manager form)
-- ---------------------------------------------------------------------
-- CREATE TABLE <name> ( column definitions, ..., table constraints ) options;
-- Each column:  name  TYPE  [NULL | NOT NULL]  [DEFAULT ...]  [other options]
-- Columns are separated by commas; NO comma after the last item.
--
-- Backticks (`contacts`) quote an identifier. Only REQUIRED when a name is a
-- reserved word or has odd characters, which none of ours are, so they're
-- left out for consistency.
-- Table names: lowercase, plural (contacts). Columns: lowercase snake_case, singular.
CREATE TABLE contacts (

    -- id: SURROGATE PRIMARY KEY (a meaningless number that identifies the row).
    --   INT             whole number, up to ~2.1 billion
    --   UNSIGNED        no negatives → range doubles to 0 … ~4.29 billion
    --   NOT NULL        every row must have one (a primary key can never be NULL)
    --   AUTO_INCREMENT  MySQL fills it in: 1, 2, 3 … (don't insert it yourself).
    --                   Gaps after deletes are normal; never rely on consecutive ids.
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,

    -- name: VARCHAR(150) = text up to 150 CHARACTERS (not bytes), stored with
    --   its real length (no padding). Required in the form → NOT NULL.
    name        VARCHAR(150)  NOT NULL,

    -- email: 254 = the maximum length of a valid email address.
    --   Required → NOT NULL. Uniqueness is enforced by uq_contacts_email below.
    email       VARCHAR(254)  NOT NULL,

    -- phone: a STRING, not a number: "+91 98765 43210" has +, spaces and
    --   leading zeros, and you never do maths on it.
    --   NOT required in the form → NULL allowed (NULL = "no phone given").
    --   Rule: form and database agree on what is optional.
    phone       VARCHAR(30)   NULL,

    -- company: the form says "(optional)" → NULL allowed.
    company     VARCHAR(150)  NULL,

    -- notes: free text of unknown length → TEXT (up to ~64 KB). Optional → NULL.
    --   (TEXT columns can't have a DEFAULT value in MySQL.)
    notes       TEXT          NULL,

    -- created_at: DATETIME = 'YYYY-MM-DD HH:MM:SS'.
    --   DEFAULT CURRENT_TIMESTAMP → set to "now" when the row is INSERTED, then never changes.
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- updated_at: when the row last CHANGED.
    --   DEFAULT CURRENT_TIMESTAMP           → "now" on INSERT (same as created_at)
    --   ON UPDATE CURRENT_TIMESTAMP         → refreshed to "now" on every UPDATE
    --                                         that actually changes a value.
    updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                                       ON UPDATE CURRENT_TIMESTAMP,

    -- ---- table-level constraints (after the columns) ----

    -- PRIMARY KEY (id): id uniquely identifies each row (implies UNIQUE + NOT NULL).
    --   InnoDB stores the table's rows ordered by the primary key.
    PRIMARY KEY (id),

    -- UNIQUE KEY <name> (column): no two rows may have the same email.
    --   Breaking it → ERROR 1062: Duplicate entry '...' for key 'contacts.uq_contacts_email'
    --   Also creates an INDEX, so "find contact by email" is fast.
    --   The collation is case-insensitive, so 'Asha@x.com' and 'asha@x.com' clash too.
    --   Naming it (uq_<table>_<column>) makes errors and later changes readable.
    UNIQUE KEY uq_contacts_email (email)

-- ENGINE=InnoDB: the storage engine. InnoDB (the default) gives transactions,
--   foreign keys, row-level locking and crash recovery. Written for clarity.
) ENGINE=InnoDB;


-- ---------------------------------------------------------------------
-- 4) TABLE: notes   (quick notes; matches the Notes form: title, body)
-- ---------------------------------------------------------------------
CREATE TABLE notes (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,

    -- title: matches the form's maxlength="100", so the form and the DB agree.
    --   The DB is the real guard: a form's limits can be bypassed.
    --   Required in the form → NOT NULL.
    title       VARCHAR(100)  NOT NULL,

    -- body: a note can be long → TEXT. Required in the form → NOT NULL.
    body        TEXT          NOT NULL,

    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                                       ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id)
) ENGINE=InnoDB;


-- ---------------------------------------------------------------------
-- 5) TABLE: tasks   (to-dos; matches the Task Manager form:
--                    title, description, priority, due_date, status)
-- ---------------------------------------------------------------------
CREATE TABLE tasks (
    id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,

    -- title: matches the form's maxlength="120". Required → NOT NULL.
    title         VARCHAR(120)  NOT NULL,

    -- description: "(optional)" in the form → NULL. Could be long → TEXT.
    description   TEXT          NULL,

    -- ENUM('a','b',...): the column accepts ONLY these values.
    --   The values are the form's <option value="..."> codes EXACTLY
    --   (lowercase, in_progress with an underscore). The labels people see
    --   ("In progress") are presentation; the database stores the codes.
    --   DEFAULT = the option marked "selected" in the form.
    --   In strict mode (MySQL 8 default) an invalid value is an ERROR:
    --   ERROR 1265 (01000): Data truncated for column 'status'.
    -- Why ENUM (not CHECK): short fixed lists, compact, self-documenting.
    -- Trade-off: adding a value later needs ALTER TABLE; a separate lookup
    -- table (MySQL topics 03/10) would avoid that.
    priority      ENUM('low', 'medium', 'high')
                                NOT NULL DEFAULT 'medium',
    status        ENUM('todo', 'in_progress', 'done')
                                NOT NULL DEFAULT 'todo',

    -- due_date: <input type="date"> sends 'YYYY-MM-DD' with no time → DATE.
    --   Not required in the form → NULL means "no due date".
    due_date      DATE          NULL,

    -- completed_at: WHEN the task was finished ("Completed 7 Dec" in the UI).
    --   NULL until the status becomes 'done'; PHP will set it then.
    completed_at  DATETIME      NULL,

    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
                                         ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id)
) ENGINE=InnoDB;





 -- Adding some data

-- ---------------------------------------------------------------------
-- INSERT: add a new row (the C in CRUD)
-- ---------------------------------------------------------------------
-- INSERT INTO <table> (col1, col2, ...) VALUES (val1, val2, ...);
-- - The column list and the value list must match in COUNT and ORDER:
--   name ← 'Tarun Chauhan', email ← '...', phone ← '...', company ← '...', notes ← '...'
-- - id is not listed → AUTO_INCREMENT gives it the next number (1 on a fresh table).
-- - created_at / updated_at are not listed → their DEFAULT CURRENT_TIMESTAMP (now) is used.
-- - Strings go in SINGLE quotes. To leave an optional column empty, write NULL
--   (no quotes) or simply leave the column out of the list.
-- - Several rows in one statement: VALUES (...), (...), (...);
-- - After an insert, SELECT LAST_INSERT_ID(); returns the id just created.
-- - If this email already exists → ERROR 1062 Duplicate entry (uq_contacts_email).
-- NOTE: this file DROPS all tables at the top, so this row is deleted and
--   re-inserted on every run. Sample data is clearer in its own 02-seed.sql.
INSERT INTO `contacts` (name,email,phone,company,notes) VALUES
('Tarun Chauhan','coding.tarun@gmail.com','+91 8091334020','Unnat Digital Pvt Ltd','I am Full-stack Developer');


-- update data
-- ---------------------------------------------------------------------
-- UPDATE: change existing rows (the U in CRUD)
-- ---------------------------------------------------------------------
-- UPDATE <table> SET col1 = value1, col2 = value2 WHERE <condition>;
-- - SET: the column(s) to change and their new values (comma-separated).
-- - WHERE id=1: picks WHICH rows change. Using the PRIMARY KEY guarantees
--   exactly one row. ⚠️ Without WHERE, EVERY row in the table is updated.
-- - Safe routine: run  SELECT * FROM contacts WHERE id=1;  first (same WHERE),
--   then the UPDATE, then the SELECT again to check.
-- - MySQL replies "Rows matched: 1  Changed: 1": matched = rows the WHERE found,
--   changed = rows whose value really differed (setting the same value → Changed: 0).
-- - updated_at changes by itself here (ON UPDATE CURRENT_TIMESTAMP), but only
--   when a value actually changed.
-- - id=1 works because the INSERT above runs on a freshly created table. In real
--   code you'd use the id you got back (LAST_INSERT_ID() / PDO lastInsertId()).
UPDATE `contacts` SET notes = 'I am an Agency Owner and I provide Digital Product services' WHERE id=1;
