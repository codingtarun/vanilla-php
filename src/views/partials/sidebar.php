<!-- ===================== SIDEBAR ===================== -->
<?php
/*
 * SIDEBAR: lists the sections of the page and highlights the active one.
 * Uses $pages and $currentPage from index.php (a required file shares the
 * variables of the place it is required from, see index.php <main> comment).
 *
 * <aside aria-label="Sidebar">: complementary-content landmark.
 *   Phones (no prefix): a normal block at the top of the page
 *     border-b border-slate-200 bg-white   white strip with a bottom line
 *   ≥1024px (lg:): a fixed column on the left
 *     lg:fixed               pinned to the viewport, OUT of the page flow (main needs lg:pl-64)
 *     lg:top-16 lg:bottom-0  starts below the 64px navbar (h-16), stretches to the bottom
 *     lg:left-0 lg:w-64      left edge, 16rem wide
 *     lg:overflow-y-auto     the sidebar scrolls on its own if the menu gets long
 *     lg:border-r lg:border-b-0   line moves from the bottom to the right side
 *
 * <nav aria-label="Apps">: a second navigation landmark; the label tells it
 *   apart from the navbar's "Main" nav for screen-reader users.
 *   px-4 py-3 lg:py-6       padding, more vertical room on desktop
 * "Apps" heading: hidden on phones, lg:block on desktop;
 *   text-xs font-semibold uppercase tracking-wider text-slate-400 = small section label
 *
 * <ul role="list">
 *   flex gap-1              phones: menu items in a ROW
 *   overflow-x-auto         ...that scrolls sideways if it doesn't fit
 *   lg:flex-col lg:mt-3     desktop: the same list becomes a COLUMN (one HTML, two layouts)
 */
?>
<aside aria-label="Sidebar"
    class="border-b border-slate-200 bg-white lg:fixed lg:top-16 lg:bottom-0 lg:left-0 lg:w-64 lg:overflow-y-auto lg:border-r lg:border-b-0">
    <nav aria-label="Apps" class="px-4 py-3 lg:py-6">
        <p class="hidden px-3 text-xs font-semibold uppercase tracking-wider text-slate-400 lg:block">Apps</p>

        <ul role="list" class="flex gap-1 overflow-x-auto lg:mt-3 lg:flex-col">
            <?php
            /*
             * ==================================================================
             * PHP CONCEPT: foreach with KEY => VALUE
             * ==================================================================
             * foreach ($pages as $slug => $page)
             *   $slug = the current KEY   ('contacts', then 'notes')
             *   $page = the current VALUE (['label' => ..., 'view' => ...])
             * Use the key form whenever the key itself carries meaning, like the slug here.
             *
             * ==================================================================
             * PHP CONCEPT: urlencode()
             * ==================================================================
             * Makes a value safe INSIDE A URL: spaces → +, & → %26, etc.
             * Without it, a slug like "a&b" would split into two query parameters.
             * Context matters: urlencode for URL parts, htmlspecialchars for HTML.
             * (rawurlencode() is the same but encodes space as %20, for path segments.)
             *
             * href="/?page=notes": a link to the same page (/ = index.php) with a
             *   query string; clicking it reloads index.php with $_GET['page'] = 'notes'.
             *
             * ACTIVE MENU:  $slug === $currentPage ? 'aria-current="page"' : ''
             *   Only the link whose slug equals the requested section gets
             *   aria-current="page" (screen readers announce "current page"), and the
             *   aria-[current=page]:bg-indigo-50 / :text-indigo-700 classes highlight it.
             *   No class names are built in PHP, so Tailwind sees them all.
             *
             * Link classes:
             *   block whitespace-nowrap   whole row clickable; label never wraps (matters in the phone row)
             *   rounded-md px-3 py-2      pill shape + tap area
             *   text-sm font-medium text-slate-600   quiet default
             *   hover:bg-slate-100 hover:text-slate-900   hover feedback
             *   focus-visible:outline-*   keyboard focus ring
             */
            ?>
            <?php foreach ($pages as $slug => $page): ?>
                <li>
                    <a href="/?page=<?= urlencode($slug) ?>"
                        <?= $slug === $currentPage ? 'aria-current="page"' : '' ?>
                        class="block whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 aria-[current=page]:bg-indigo-50 aria-[current=page]:text-indigo-700">
                        <?= htmlspecialchars($page['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</aside>
