<?php
/*
 * ==========================================================================
 * src/bootstrap/database.php: connects to MySQL and creates $pdo
 * ==========================================================================
 * "Bootstrap" = code that sets things up before the page does its real work.
 * index.php `require`s this file only when it needs the database (e.g. when the
 * contact form is submitted). Afterwards the variable $pdo (the open
 * connection) exists in index.php's scope, so the action files can use it.
 *
 * This file is PURE PHP (no HTML), so it has NO closing  ? >  tag at the end:
 * any space or blank line after a closing tag would be sent to the browser as
 * output, and then header() redirects would fail with "headers already sent".
 * PSR-12 rule: omit the closing tag in PHP-only files.
 */


/*
 * ==========================================================================
 * STEP 1: Read the .env file
 * ==========================================================================
 * WHY A .env FILE?
 * Passwords and server-specific settings must NOT live in the code, because the
 * code is in a public GitHub repo. They go in .env, which .gitignore excludes.
 * .env.example (committed) lists the same KEYS with empty values so anyone
 * cloning the project knows what to fill in. Each machine (your laptop, a
 * server) has its own .env; the code stays identical everywhere.
 *
 * ==========================================================================
 * PHP CONCEPT: parse_ini_file()
 * ==========================================================================
 *   parse_ini_file(string $filename, bool $process_sections, int $scanner_mode)
 * Reads a file of  KEY=value  lines (the "INI" format, the same one php.ini uses)
 * and RETURNS an associative array:
 *     DB_HOST=127.0.0.1     →   ['DB_HOST' => '127.0.0.1', 'DB_PORT' => '3306', ...]
 * On failure (file missing or unreadable) it returns FALSE (and emits a warning).
 *
 * The three arguments used here:
 *   __DIR__ . '/../../.env'
 *       __DIR__ = the folder of THIS file: .../vanilla-php/src/bootstrap
 *       ..      = "go up one folder"   → .../vanilla-php/src
 *       ../..   = "go up two folders"  → .../vanilla-php   (the project root)
 *       .       = string concatenation (joins the two strings)
 *       Result: the absolute path .../vanilla-php/.env, correct no matter which
 *       folder the server was started from.
 *   false
 *       $process_sections. INI files can have [sections]; false = ignore them
 *       and return ONE flat array (our .env has no sections).
 *   INI_SCANNER_RAW
 *       A built-in CONSTANT (a named fixed value; no $ in front) that picks the
 *       scanner mode. RAW = take values literally. The default mode would turn
 *       words like true/false/yes/no/null into 1 or "", and treat characters like
 *       ! ; = specially, which could silently break a password.
 *       Quoted values ("p@ss;word") still have their quotes removed. Tested on PHP 8.4.
 *
 * THE CHECK BELOW: if ($env === false)
 *   parse_ini_file() returns an ARRAY on success but FALSE on failure (a
 *   "mixed" return type: array|false). Code that ignores the false case reads
 *   $env['DB_HOST'] from false → a "Trying to access array offset on false"
 *   warning for every key, then a confusing "Access denied for user ''" error.
 *   So: test for the failure value right after the call, and stop early.
 *   - === false (strict): checks for exactly the boolean false. A loose
 *     `if (!$env)` would ALSO be true for an empty .env (an empty array is
 *     falsy), which is a different problem with a different message.
 *   - "Guard clause": handle the bad case first and exit, so the rest of the
 *     file can assume $env is a real array (note 02, B1).
 *   - Known side effect (dev only): when the file is missing, parse_ini_file
 *     itself prints a Warning first, so output has started and
 *     http_response_code(500) can't change the status ("headers already sent").
 *     With display_errors off (production) the status is set correctly.
 *     A stricter version checks is_file($path) BEFORE calling parse_ini_file.
 */
$env = parse_ini_file(__DIR__ . '/../../.env', false, INI_SCANNER_RAW);

if($env === false){
    http_response_code(500);
    exit('Missing .env file: copy .env.example to .env and fill it in.');
}

/*
 * ==========================================================================
 * STEP 2: Build the DSN (Data Source Name)
 * ==========================================================================
 * The DSN is ONE string that tells PDO which database to connect to:
 *     mysql:host=127.0.0.1;port=3306;dbname=vanilla_php;charset=utf8mb4
 *     │     │              │         │                  │
 *     │     │              │         │                  └ connection charset: full
 *     │     │              │         │                    Unicode both ways (Zoë, ₹, emoji).
 *     │     │              │         │                    The PDO version of SET NAMES utf8mb4.
 *     │     │              │         └ which database (like USE vanilla_php;)
 *     │     │              └ MySQL's port (3306 is the default)
 *     │     └ the server's address. 127.0.0.1 = this computer, over TCP.
 *     │       ("localhost" also works but may try a socket/pipe instead.)
 *     └ the DRIVER prefix: which database system (mysql, pgsql, sqlite...)
 * Key=value pairs are separated by ;  The user and password are NOT in the DSN;
 * they are passed separately to new PDO() below.
 *
 * ==========================================================================
 * PHP CONCEPT: sprintf()
 * ==========================================================================
 *   sprintf(string $format, mixed ...$values): string
 * Builds a string from a TEMPLATE. Each placeholder in the template is replaced,
 * in order, by the next argument:
 *     %s  → the 1st value as a string ($env['DB_HOST'])
 *     %s  → the 2nd value             ($env['DB_PORT'])
 *     %s  → the 3rd value             ($env['DB_NAME'])
 * Other placeholders: %d integer, %.2f float with 2 decimals, %05d zero-padded,
 * %% a literal percent sign. (printf() is the same but PRINTS instead of returning.)
 * Why not just glue with dots?  'mysql:host=' . $env['DB_HOST'] . ';port=' . ...
 * works too, but the template shows the final shape of the string at a glance.
 *
 * Arguments split over several lines: PHP ignores line breaks inside a call, so
 * long calls are written one argument per line for readability (PSR-12 style).
 *
 * Note: sprintf does NOT make values safe for SQL. That's fine here (values come
 * from our own .env, not from users). For user input we use prepared statements.
 * (note 02, Part C covers printf/sprintf formats)
 */
$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $env['DB_HOST'],
    $env['DB_PORT'],
    $env['DB_NAME']
);


/*
 * ==========================================================================
 * STEP 3: Open the connection
 * ==========================================================================
 * ==========================================================================
 * PHP CONCEPT: try / catch and exceptions
 * ==========================================================================
 * An EXCEPTION is an object PHP "throws" when something goes wrong. A thrown
 * exception stops the normal flow immediately and travels up until something
 * CATCHES it. If nothing catches it, the script dies with "Fatal error:
 * Uncaught ...", which also prints details (file paths, maybe the DB user)
 * to the visitor.
 *
 *   try {
 *       code that might fail
 *   } catch (SomeExceptionClass $e) {
 *       runs ONLY if that kind of exception was thrown in the try block;
 *       $e is the exception object (message, code, file, line)
 *   }
 *
 * If the try block succeeds, the catch block is skipped entirely.
 * (Optional third part:  finally { ... }  runs in both cases; not needed here.)
 *
 * ==========================================================================
 * PHP CONCEPT: classes, objects and `new` (a first look; OOP comes later)
 * ==========================================================================
 * PDO is a CLASS built into PHP (the pdo_mysql extension is enabled on your
 * machine). `new PDO(...)` creates an OBJECT of that class, which is a live
 * connection to the database, and we store it in $pdo.
 * Later you call METHODS on it with ->  e.g.  $pdo->prepare($sql).
 *
 * new PDO(string $dsn, ?string $username, ?string $password, ?array $options)
 *   $dsn                    where to connect (built above)
 *   $env['DB_USER']         the MySQL user (vanilla_app, NOT root)
 *   $env['DB_PASSWORD']     its password, read from .env, never written in code
 *   [ ... ]                 OPTIONS: an associative array of setting => value
 *
 * PDO::ATTR_ERRMODE etc.: CLASS CONSTANTS. The :: ("scope resolution operator")
 * reads a constant that belongs to a class: PDO::NAME. They're named numbers;
 * the names make the code readable.
 *
 * The three options:
 *   PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
 *       How PDO reports SQL errors: THROW a PDOException. (Since PHP 8.0 this is
 *       the default, but writing it makes the intent explicit.) The old modes
 *       (silent / warning) let a failed query go unnoticed.
 *   PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
 *       When you read rows (fetch), each row comes back as an ASSOCIATIVE array
 *       keyed by column name: ['id' => 1, 'name' => 'Asha', ...]. The default
 *       (FETCH_BOTH) returns every value TWICE (by name AND by number).
 *   PDO::ATTR_EMULATE_PREPARES => false
 *       Use REAL prepared statements: the SQL is sent to MySQL first, the data
 *       separately afterwards, so data can never be mistaken for SQL (the defence
 *       against SQL injection). With emulation on, PDO would build the final SQL
 *       string itself in PHP. Bonus: with real prepares, INT columns come back as
 *       PHP ints instead of strings.
 *
 * Trailing commas: the last option has no comma after it; a trailing comma
 * there would also be allowed (and is common in multi-line arrays).
 *
 * ==========================================================================
 * The catch block, line by line
 * ==========================================================================
 * catch (PDOException $e)
 *     Catch only DATABASE exceptions (wrong password, server down, unknown
 *     database...). PDOException is the class PDO throws. Other exception types
 *     would still go up: catch what you can actually handle.
 *
 * error_log('...' . $e->getMessage());
 *     $e->getMessage() = the exception's text, e.g. "SQLSTATE[HY000] [1045]
 *     Access denied for user 'vanilla_app'@'localhost'".
 *     error_log() writes it to the SERVER's error log (with `php -S` it appears
 *     in that terminal), NOT to the page. Developers need the details; visitors
 *     must never see them (they can reveal usernames, hosts, file paths).
 *
 * http_response_code(500);
 *     Sets the HTTP status to 500 "Internal Server Error": tells the browser,
 *     search engines and monitoring that the page failed (not a normal 200 OK).
 *     Must run before any output is sent.
 *
 * exit('Sorry, ...');
 *     Prints the message and STOPS the script right here. Without a database the
 *     page can't work, so nothing after this should run. exit and die are the
 *     same thing; exit(string) prints, exit(int) sets an exit code (CLI scripts).
 *
 * Result: either $pdo holds a working connection, or the visitor sees a short,
 * safe message, the log holds the details, and the status code is 500.
 */
try {
    $pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASSWORD'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    error_log('Database Connection Failed ' . $e->getMessage());
    http_response_code(500);
    exit('Sorry, the database is not available right now');
}
