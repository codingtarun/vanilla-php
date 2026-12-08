<?php

require_once(__DIR__ . '/src/bootstrap/database.php');

/*
 * ==========================================================================
 * PHP CONCEPT: how a .php page runs
 * ==========================================================================
 * - PHP runs on the SERVER (here: `php -S localhost:8000`). The browser never
 *   sees PHP code, only the OUTPUT it produces (HTML). Check with View Source (Ctrl+U).
 * - The file is read top to bottom. Text OUTSIDE <?php ... ?> is sent to the
 *   browser as-is (that is all the HTML below). Code INSIDE the tags is executed.
 * - You can switch in and out of PHP as often as you like: that is how the
 *   foreach loops below repeat chunks of HTML.
 * - Closing tag: PHP swallows ONE newline right after it. A file that is
 *   pure PHP (no HTML) should leave the closing tag out entirely, so no stray
 *   whitespace is ever sent (that would break header()/session_start() later).
 *
 * ==========================================================================
 * PHP CONCEPT: comments
 * ==========================================================================
 *   // one line       # one line (older style)       / * many lines * /
 *   / ** ... * /  = a "docblock", used above functions/classes for documentation
 * - PHP comments are removed on the server: users never see them.
 *   HTML comments are sent to the browser and visible in View Source.
 *   That is why the explanations in this file are PHP comments.
 * - Careful: a // comment ends at the PHP closing tag on the same line;
 *   a block comment does not.
 *
 * ==========================================================================
 * PHP CONCEPT: variables
 * ==========================================================================
 * - Start with $, then a letter or _. Case-sensitive: $navLinks is not $navlinks.
 * - No declaration needed: the first assignment (=) creates the variable.
 * - Dynamically typed: the VALUE has a type (here: array), not the variable.
 * - Using a variable that was never assigned → "Warning: Undefined variable"
 *   and its value is null. Variables must be created BEFORE the line that uses them.
 * - Naming: camelCase ($navLinks) is the common PHP style for variables.
 *   (note 01, Part A)
 *
 * ==========================================================================
 * PHP CONCEPT: arrays (the data below)
 * ==========================================================================
 * A PHP array is an ORDERED MAP: a list of key => value pairs.
 * One structure does the job of a list, a dictionary, a stack and a set.
 *
 * 1) Indexed array (a list): keys are 0, 1, 2... added automatically.
 *      ['Home', 'Games', 'About']   → keys 0, 1, 2
 *
 * 2) Associative array: YOU choose the keys (strings).
 *      ['label' => 'Home', 'href' => '/']
 *      =>  separates key and value ("label maps to Home").
 *      Read a value with its key: $row['label'] → 'Home'
 *
 * 3) Multidimensional array: an array whose values are arrays.
 *    $navLinks is an INDEXED list (keys 0, 1, 2) of ASSOCIATIVE arrays (label/href).
 *    This "list of rows" shape is how database results look too, so you
 *    will use it constantly:
 *      $navLinks[0]            → ['label' => 'Home', 'href' => '/']
 *      $navLinks[0]['label']   → 'Home'
 *      $navLinks[2]['href']    → '/about.php'
 *      count($navLinks)        → 3
 *
 * Syntax details:
 * - [ ... ] is the short syntax (since PHP 5.4); array( ... ) is the old form.
 * - Items are separated by commas. A trailing comma after the LAST item is
 *   allowed and recommended: adding a row later then changes only one line in git.
 * - Keys can only be int or string. 'href' and "href" are the same key.
 * - Single quotes '...' = literal text (no variables parsed inside), slightly
 *   clearer intent than double quotes when there is nothing to interpolate.
 * - The statement ends with ; (every PHP statement does).
 * - Arrays are COPIED when assigned ($b = $navLinks makes an independent copy,
 *   lazily: copy-on-write).
 *
 * WHY an array here: the links are DATA, the HTML below is PRESENTATION.
 * Both menus (desktop + mobile) loop over this ONE array, so adding a page
 * means adding one row here, not editing two lists (DRY: Don't Repeat Yourself).
 * Later this array could come from a config file or the database, and the HTML
 * would not change at all.
 * (note 01, B6 arrays)
 */
$navLinks = [
    [
        'label' => 'Home',
        'href' => '/'
    ],
    [
        'label' => 'Games',
        'href' => '/games.php'
    ],
    [
        'label' => 'About',
        'href' => '/about.php'
    ]
];

/*
 * ==========================================================================
 * ONE PAGE, SEVERAL SECTIONS: the "pages" table
 * ==========================================================================
 * Each section of this single page has a SLUG (short URL-safe name) as the
 * array KEY, and a label + view file as the value:
 *   'notes' => ['label' => 'Notes', 'view' => '.../notes.php']
 * The sidebar loops over this array to build its menu, and the code below
 * uses it to decide which view to load. One table, two uses (DRY again).
 * Adding a section = add one row here + create its view file.
 *
 * ==========================================================================
 * PHP CONCEPT: __DIR__ (magic constant)
 * ==========================================================================
 * __DIR__ = the absolute folder of THIS file (e.g. D:\...\vanilla-php).
 * Paths built from it work no matter which folder the server was started
 * from or which file does the including. A path like './src/...' is relative
 * to the CURRENT WORKING DIRECTORY instead, and breaks when that changes.
 * The dot (.) joins strings: __DIR__ . '/src/views/pages/notes.php'
 * (note 01, A6 magic constants · note 02, B7 include/require)
 */
$pages = [
    'contacts' => [
        'label' => 'Contacts',
        'view'  => __DIR__ . '/src/views/pages/contacts.php',
    ],
    'notes' => [
        'label' => 'Notes',
        'view'  => __DIR__ . '/src/views/pages/notes.php',
    ],
    'tasks' => [
        'label' => 'Tasks',
        'view' => __DIR__.'/src/views/pages/tasks.php',
    ]
];

/*
 * ==========================================================================
 * PHP CONCEPT: $_GET and the query string
 * ==========================================================================
 * In the URL  /?page=notes  everything after ? is the QUERY STRING:
 * name=value pairs joined with &  (e.g. ?page=notes&sort=new).
 * PHP parses it automatically into the SUPERGLOBAL array $_GET:
 *   /?page=notes           → $_GET = ['page' => 'notes']
 *   /                      → $_GET = []             (no 'page' key at all)
 *   /?page[]=x             → $_GET = ['page' => ['x']]  (an ARRAY! visitors can send this)
 * - Superglobals ($_GET, $_POST, $_SERVER, $_SESSION...) are available everywhere,
 *   even inside functions.
 * - Values in $_GET are ALWAYS strings (or arrays), never ints, and the
 *   visitor controls them completely: treat them as untrusted input.
 * - Links that change the query string reload the page, so the browser's
 *   Back button, bookmarks and refresh all keep working.
 *
 * ?? 'contacts'  (null coalescing, note 02 A6): if $_GET has no 'page' key,
 * use 'contacts'. No "Undefined array key" warning, unlike $_GET['page'] alone.
 */
$currentPage = $_GET['page'] ?? 'contacts';

/*
 * ==========================================================================
 * PHP CONCEPT: allow-list validation (never trust input)
 * ==========================================================================
 * Only slugs that exist as KEYS in $pages are accepted. Anything else → 404.
 * The file we load comes from OUR array, never from the URL itself.
 *   ❌ require __DIR__ . '/src/views/pages/' . $_GET['page'] . '.php';
 *      → ?page=../../secret lets a visitor load ANY file on the server.
 *        That vulnerability is "Local File Inclusion" (LFI).
 *   ✅ look the slug up in a fixed list, use the path stored there.
 *
 * is_string($currentPage)
 *   True only for strings. Needed because ?page[]=x makes $currentPage an ARRAY,
 *   and array_key_exists() with an array key throws a TypeError (fatal).
 *   && short-circuits: if is_string() is false, the right side never runs.
 *   (note 01 E4 type checks · note 02 A5 logical operators)
 *
 * array_key_exists($key, $array)
 *   True if the KEY exists in the array, O(1) (hash lookup).
 *   vs isset($pages[$key]): also O(1), but false when the value is null.
 *   vs in_array($value, $array): searches VALUES, O(n). Wrong tool here.
 *
 * if / else (note 02 B1): exactly one branch runs. Both branches set the same
 * two variables, so the rest of the page can always rely on $view and $pageTitle.
 *
 * http_response_code(404)
 *   Sets the HTTP status the browser receives: 200 = OK (default), 404 = Not Found.
 *   Search engines and tools read it; check it in DevTools → Network → Status.
 *   It must run BEFORE any output (HTML, even a space), because the status is
 *   sent first, ahead of the page body. That is why this block sits above <!DOCTYPE>.
 */
if (is_string($currentPage) && array_key_exists($currentPage, $pages)) {
    $view      = $pages[$currentPage]['view'];
    $pageTitle = $pages[$currentPage]['label'];
} else {
    http_response_code(404);
    $view      = __DIR__ . '/src/views/pages/not-found.php';
    $pageTitle = 'Page not found';
}
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <?php /* charset utf-8: the page's text encoding; needed for é, ₹, emoji. Matches htmlspecialchars' default. */ ?>
    <meta charset='utf-8'>
    <?php /* viewport: without this, phones render a zoomed-out desktop page and md:/lg: breakpoints never behave. */ ?>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <?php /* Tab title changes per section. $pageTitle was set above; escaped like any output. */ ?>
    <title><?= htmlspecialchars($pageTitle) ?> · VanillaPHP</title>
    <?php /* Link the GENERATED file (output.css, built by `npm run dev`), never input.css. */ ?>
    <!--Styles-->
    <link rel="stylesheet" href="./assets/css/output.css">
    <!--/Styles-->
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
<?php
/*
 * <header>: landmark element (screen readers can jump to it). Full-width bar.
 *   sticky top-0      scrolls normally, then sticks at the top edge; stays in page flow (fixed would not)
 *   z-50              stacking order: stays above page content that overlaps it
 *   border-b          1px bottom border
 *   border-slate-200  border colour (v4 default is currentColor = dark line, so always set one)
 *   bg-white/80       white background at 80% opacity (/80 = opacity modifier)
 *   backdrop-blur     blurs what scrolls BEHIND the bar; visible only because the bg is see-through
 */
?>
<?php require_once(__DIR__.'/src/views/partials/navbar.php'); ?>
<?php require_once(__DIR__ . '/src/views/partials/sidebar.php');?>

<!-- ===================== MAIN CONTENT ===================== -->
<?php
/*
 * <main>: the page's main-content landmark (one per page).
 *   lg:pl-64   left padding = the sidebar's width (lg:w-64). The sidebar is
 *              position:fixed, i.e. OUT of the page flow, so without this the
 *              content would slide underneath it. The two numbers must match.
 * Inner wrapper: mx-auto max-w-6xl = centred, max 72rem wide;
 *   px-4 sm:px-6 lg:px-8 = padding grows with the screen; py-8 = 2rem top/bottom.
 *
 * ==========================================================================
 * PHP CONCEPT: require with a variable (loading the chosen view)
 * ==========================================================================
 * require $view;  inserts and runs the file whose path is in $view, right here.
 * - The path came from the $pages allow-list (or the 404 view), never from the URL.
 * - require vs include: a missing file is FATAL with require (the page cannot
 *   work without its view), only a warning with include.
 * - require_once (used for the partials) skips a file already loaded; for views
 *   plain require is fine because each is loaded once.
 * - SCOPE: an included file sees the variables of the place it is required
 *   from. That is how sidebar.php and the views can use $pages and $currentPage
 *   defined at the top of this file. (Convenient, but invisible: later, in
 *   Milestone 2, you will pass data to views explicitly through a function.)
 * (note 02, B7)
 */
?>
<main class="lg:pl-64">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <?php require $view; ?>
    </div>
</main>



<?php /* Script at the END of <body>: the HTML above already exists when it runs, so getElementById finds the button. (Or put it in <head> with `defer`.) */ ?>


<!--Scripts-->
<script src="assets/script.js"></script>
<!--Scritps-->
</body>
</html>
