<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/80 backdrop-blur">
    <?php
    /*
     * <nav aria-label="Main">: navigation landmark; the label names it (useful when a page has 2 navs).
     * FULL WIDTH (no mx-auto / max-w-*): in an app layout with a sidebar, the brand lines up with
     * the sidebar on the left edge. (A centred website would add mx-auto max-w-6xl here.)
     *   px-4 sm:px-6 lg:px-8     side padding grows with screen: 1rem → 1.5rem (≥640px) → 2rem (≥1024px). Mobile-first!
     *   h-16                     fixed height 4rem (64px) so vertical centring has a box to centre in
     *   flex                     direct children (brand, desktop group, hamburger) become flex items in a ROW
     *   items-center             CROSS axis (vertical): centre the children inside the 64px
     *   justify-between          MAIN axis (horizontal): first child far left, last child far right
     *                            (phones: brand ↔ hamburger · desktop: brand ↔ desktop group, the other one is hidden)
     */
    ?>
    <nav aria-label="Main" class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">

        <!-- Brand -->
        <?php
        /*
         * Brand link (a link because it GOES somewhere: home).
         *   inline-flex      flex container that still sits inline; lines up logo box + text
         *   items-center     vertically centre logo box and text
         *   gap-2            0.5rem space between them (prefer gap over margins in flex)
         *   text-xl          font size 1.25rem
         *   font-bold        weight 700
         *   tracking-tight   slightly tighter letter spacing (logos/headings)
         *   text-slate-900   darkest text = most important item
         * Logo box <span>:
         *   grid place-items-center   quickest way to centre one thing both ways
         *   size-8                    width AND height 2rem (v4 shorthand)
         *   rounded-lg                rounded corners
         *   bg-indigo-600 text-white  brand colour, white initials
         *   text-sm                   smaller text so the initials fit
         */
        ?>
        <a href="/" class="inline-flex items-center gap-2 text-xl font-bold tracking-tight text-slate-900">
            <span class="grid size-8 place-items-center rounded-lg bg-indigo-600 text-sm text-white">JT</span>
            VanillaPHP
        </a>

        <!-- Desktop: links + button (hidden on phones) -->
        <?php
        /*
         * Desktop group = ONE flex item of the nav, holding the list + the Log in button.
         *   hidden        display:none on phones
         *   md:flex       from 768px up, display:flex. flex, not block: list and button must sit in a row
         *   items-center  vertically align list and button
         *   gap-6         1.5rem between the list and the button
         * <ul>: a flex ITEM of the group AND a flex CONTAINER for its own <li>s (nested flex)
         *   flex items-center   links in a row, vertically centred
         *   gap-1               small gap; each link has its own padding
         *
         * ======================================================================
         * PHP CONCEPT: foreach loop
         * ======================================================================
         * foreach runs its body ONCE PER ITEM of an array, in order.
         *
         *   foreach ($navLinks as $link)          → $link = the current VALUE
         *   foreach ($navLinks as $i => $link)    → $i = the current KEY too (0, 1, 2)
         *
         * Here each $link is one row, e.g. ['label' => 'Home', 'href' => '/'],
         * so inside the loop you read $link['label'] and $link['href'].
         * Pass 1: $link = Home row · pass 2: Games row · pass 3: About row · then stop.
         *
         * Details:
         * - $link is a COPY of the item. Changing $link does not change $navLinks
         *   (use &$link to modify in place, then unset($link) after the loop).
         * - $link still exists AFTER the loop (holding the last row). PHP loops
         *   do not create their own scope.
         * - foreach is the default choice for arrays; for (with a counter) is for
         *   when you need the index arithmetic.
         * - Looping over something that is not an array (e.g. null from an
         *   undefined variable) → "Warning: foreach() argument must be of type array|object".
         *
         * Two syntaxes, same behaviour:
         *   Braces:       foreach (...) { ... }         ← use in pure PHP files
         *   Alternative:  foreach (...): ... endforeach; ← use in HTML templates
         * In templates the body is HTML, so we open PHP, start the loop, close PHP,
         * write HTML, then open PHP again for endforeach;. A lone "}" floating among
         * HTML tags is hard to match; "endforeach;" says exactly what it closes.
         * The same exists for if: / elseif: / else: / endif;, for: / endfor;, while: / endwhile;.
         * (note 02, B4 loops · B6 alternative syntax)
         */
        ?>
        <div class="hidden items-center gap-6 md:flex">
            <ul class="flex items-center gap-1">
                <?php foreach ($navLinks as $link): ?>
                    <?php
                    /*
                     * Desktop link:
                     *   rounded-md px-3 py-2                 pill shape + padding = bigger clickable area
                     *   text-sm font-medium                  0.875rem, weight 500
                     *   text-slate-600                       secondary colour, quieter than the brand
                     *   transition-colors                    hover colour fades instead of snapping
                     *   hover:bg-slate-100 hover:text-slate-900   only while the mouse is over it
                     *   focus-visible:outline-2              2px outline ONLY for keyboard focus (Tab), not mouse clicks
                     *   focus-visible:outline-offset-2       gap between outline and element
                     *   focus-visible:outline-indigo-600     outline colour
                     *   aria-[current=page]:bg-indigo-50 / :text-indigo-700
                     *        apply only when the element has aria-current="page" → active-link highlight
                     *        without building class names in PHP (Tailwind can't see concatenated names)
                     *
                     * ==================================================================
                     * PHP CONCEPT: echo (sending output)
                     * ==================================================================
                     * echo writes text into the page at exactly that spot.
                     *   <?php echo $something ?>   → the value appears in the HTML
                     * - echo is a language construct, not a function: no brackets needed.
                     * - It can take several values: echo $a, ' ', $b;
                     * - The ; before the closing tag is optional (the closing tag ends
                     *   the statement), but writing it is a good habit.
                     * - Short form <?= $x ?> means the same as <?php echo $x ?>,
                     *   used in the mobile menu below. Pick ONE style per file.
                     *
                     * ==================================================================
                     * PHP CONCEPT: reading an array value by key
                     * ==================================================================
                     *   $link['href']  → the value stored under key 'href' in this row
                     * - A key that does not exist → "Warning: Undefined array key"
                     *   and null. Safe read with a fallback: $link['href'] ?? '#'
                     *   (?? = "use the right side if the left is missing or null").
                     *
                     * ==================================================================
                     * PHP CONCEPT: calling a built-in function
                     * ==================================================================
                     *   htmlspecialchars($link['label'])
                     *   name(arguments) → runs the function and RETURNS a value,
                     *   which echo then prints. PHP has thousands of built-ins (note 01, Part E);
                     *   function names are case-insensitive, but always write them lowercase.
                     *
                     * htmlspecialchars() itself:
                     * - Converts the 5 HTML-special characters into entities:
                     *     &  → &amp;    <  → &lt;    >  → &gt;    "  → &quot;    '  → &#039;
                     *   so the browser SHOWS them as text instead of treating them as HTML.
                     * - Why: if a value ever contains <script>...</script> (from a user or
                     *   the database), unescaped it would RUN in every visitor's browser.
                     *   That attack is XSS (Cross-Site Scripting).
                     * - Rules: escape at OUTPUT (store raw data), escape everything that is
                     *   not a literal you typed, and keep attributes in quotes (href="...").
                     * - It only protects HTML. A "javascript:..." URL in href needs extra
                     *   validation; SQL needs prepared statements.
                     * - Since PHP 8.1 the defaults escape both quote types. Passing null is deprecated.
                     *   (notes/php/htmlspecialchars-xss.md)
                     */
                    ?>
                        <li>
                            <a href="<?php echo htmlspecialchars($link['href']) ?>"
                                class="rounded-md px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 aria-[current=page]:bg-indigo-50 aria-[current=page]:text-indigo-700">
                                <?php echo htmlspecialchars($link['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
            </ul>

            <?php
            /*
             * Primary button (a <button> because it DOES something; <a> is for going somewhere).
             *   type="button"            default type is "submit": inside a form it would submit it. Always set it.
             *   bg-indigo-600 text-white solid = the visual focal point (one primary action per area)
             *   px-3 py-2 rounded-md     same size/shape as the links so they line up
             *   text-sm font-semibold    weight 600, slightly stronger than the links
             *   shadow-xs                very subtle shadow (v3 called this shadow-sm)
             *   transition-colors hover:bg-indigo-500   lighter shade on hover
             *   focus-visible:*          same keyboard focus ring as the links
             */
            ?>
            <button type="button"
                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Log in
            </button>
        </div>

        <!-- Mobile: hamburger button (hidden from md up) -->
        <?php
        /*
         * Hamburger button (phones only).
         *   group                        marks this as the PARENT so children can react to its state (group-*: variants)
         *   inline-flex items-center justify-center   centre the icon inside the button
         *   p-2                          padding → ~40px tap target
         *   rounded-md hover:bg-slate-100 hover:text-slate-900   hover feedback (icon recolours too: SVG uses currentColor)
         *   focus-visible:outline-2 focus-visible:outline-indigo-600   keyboard focus ring
         *   md:hidden                    visible on phones, hidden from 768px up (mobile-first: no prefix = all sizes)
         *   id="menu-button"             so script.js can find it
         *   aria-controls="mobile-menu"  tells screen readers which element this button opens (matches the panel's id)
         *   aria-expanded="false"        tells screen readers if the menu is open; JS flips it to "true"
         * <span class="sr-only">: visually hidden, still read by screen readers. Icon-only buttons NEED a text label.
         * Icons (inline SVG from heroicons.com):
         *   size-6                              1.5rem × 1.5rem
         *   ☰ group-aria-expanded:hidden        hide when the parent button has aria-expanded="true"
         *   ✕ hidden group-aria-expanded:block  hidden by default, shown when expanded → icons swap with no extra JS
         *   stroke="currentColor"               icon uses the button's text colour
         *   aria-hidden="true"                  screen readers skip the decorative icon (they read the sr-only text)
         */
        ?>
        <button type="button" id="menu-button" aria-controls="mobile-menu" aria-expanded="false"
            class="group inline-flex items-center justify-center rounded-md p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-indigo-600 md:hidden">
            <span class="sr-only">Open main menu</span>
            <!-- ☰ bars-3 (heroicons) -->
            <svg class="size-6 group-aria-expanded:hidden" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <!-- ✕ x-mark (heroicons) -->
            <svg class="hidden size-6 group-aria-expanded:block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    <!-- Mobile menu panel (starts closed; never shows on desktop) -->
    <?php
    /*
     * Mobile panel: inside <header> (so it sticks too) but below the nav bar.
     *   id="mobile-menu"            matches the button's aria-controls; JS finds it by this id
     *   hidden                      starts closed; JS removes/adds this class to open/close
     *   md:hidden                   ALWAYS hidden on desktop, even if JS left it open (resizing can't break layout)
     *   border-t border-slate-200   separator line from the bar
     * <ul>:
     *   flex flex-col               main axis becomes VERTICAL → links stack (justify/items swap directions!)
     *   gap-1                       small space between rows
     *   px-4 py-3                   padding, lines up with the bar's px-4
     * Mobile link:
     *   block                       <a> is inline by default; block makes the whole row clickable
     *   text-base                   1rem: bigger than desktop for easier tapping
     *   rounded-md px-3 py-2 text-slate-700 hover:bg-slate-100   same idea as desktop links
     *   aria-[current=page]:*       active-page highlight, same as desktop
     *
     * ==========================================================================
     * PHP CONCEPT: short echo tag
     * ==========================================================================
     *   <?= $x ?>  is exactly  <?php echo $x ?>   (always enabled since PHP 5.4)
     * Made for templates: short, readable, one value per tag.
     *
     * ==========================================================================
     * PHP CONCEPT: strict comparison ===
     * ==========================================================================
     *   $a === $b  is true only if SAME TYPE and SAME VALUE.
     *   $a == $b   converts types first ("1" == "01" is true!). Avoid it.
     *   !== is the "not identical" version. Rule in this project: always === / !==.
     *   (note 01, C3 · note 02, A4)
     *
     * ==========================================================================
     * PHP CONCEPT: ternary operator ? :
     * ==========================================================================
     *   condition ? valueIfTrue : valueIfFalse
     * An if/else that PRODUCES A VALUE, so it fits inside an echo:
     *   $link['href'] === $currentPath ? 'aria-current="page"' : ''
     * - If this row's href equals the current page's path → output the attribute.
     * - Otherwise → output '' (an empty string = nothing printed).
     * Result: only the current page's link gets aria-current="page", and the
     * aria-[current=page]: Tailwind classes highlight it.
     * - Never nest ternaries without brackets (fatal error in PHP 8); use match instead.
     * - Related: $a ?: $b ("Elvis") and $a ?? $b (null coalescing) are shortcuts (note 02, A6).
     * - $currentPath must hold the current URL path (e.g. "/games.php"), and like
     *   every variable it must be assigned BEFORE this line runs.
     *   Look up $_SERVER['REQUEST_URI'] and parse_url() with PHP_URL_PATH.
     */
    ?>
    <div id="mobile-menu" class="hidden border-t border-slate-200 md:hidden">
        <ul class="flex flex-col gap-1 px-4 py-3">
            <?php foreach ($links as $link): ?>
                <li>
                    <a href="<?= htmlspecialchars($link['href']) ?>" <?= $link['href'] === $currentPath ? 'aria-current="page"' : '' ?>
                        class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100
                    aria-[current=page]:bg-indigo-50 aria-[current=page]:text-indigo-700">
                        <?= htmlspecialchars($link['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
        /*
         * Mobile Log in area:
         *   border-t border-slate-200 px-4 py-3   separator + padding
         *   w-full                                button fills the width = easy tap target on phones
         */
        ?>
        <div class="border-t border-slate-200 px-4 py-3">
            <button type="button"
                class="w-full rounded-md bg-indigo-600 px-3 py-2 text-base font-semibold text-white hover:bg-indigo-500">
                Log in
            </button>
        </div>
    </div>
</header>
