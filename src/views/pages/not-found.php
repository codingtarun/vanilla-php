<?php
/*
 * VIEW: 404 (loaded by index.php when ?page= is not in the $pages allow-list).
 * index.php has already sent http_response_code(404) before any output.
 *   py-24 text-center          lots of vertical space, everything centred
 *   text-indigo-600 (the 404)  small coloured label above the heading
 *   mt-6 inline-flex ...       a button-styled link back to a known section
 */
?>
<div class="py-24 text-center">
    <p class="text-sm font-semibold text-indigo-600">404</p>
    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Section not found</h1>
    <p class="mt-2 text-sm text-slate-500">That section doesn't exist. Pick one from the sidebar.</p>
    <a href="/?page=contacts"
        class="mt-6 inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        Go to Contact Manager
    </a>
</div>
