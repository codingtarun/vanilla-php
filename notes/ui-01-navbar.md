# UI 01 · Building a Responsive Top Navbar with Tailwind

> A step-by-step build guide for JobTrack's navbar. **You write all the markup**; this explains *what* to add at each step and *why*.
> Concept reference: [tailwind-css.md](tailwind-css.md) · Docs: [Flexbox](https://tailwindcss.com/docs/flex) · [Responsive design](https://tailwindcss.com/docs/responsive-design) · [Hover, focus & other states](https://tailwindcss.com/docs/hover-focus-and-other-states) · [MDN: Flexbox basics](https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Flexbox)

**How to use this:** do one step, save, look at the browser, and only then move on. Keep `npm run dev` and `php -S localhost:8000` running in two terminals. Use DevTools (F12) → **Inspect element** after every step to see the real CSS each class produced.

---

## What we're building
**Desktop (md and wider)**
- Left: the brand, "JobTrack"
- Middle or right: the links **Dashboard · Applications · Add application**, with the current page highlighted
- Far right: a **Log in** button (it doesn't do anything until Milestone 11)

**Mobile (narrower than md)**
- Left: the brand. Right: a **hamburger button** (☰)
- Tapping ☰ opens a panel **below** the bar with the links stacked vertically; the icon becomes ✕
- The bar stays stuck to the top while you scroll

Sketch both layouts on paper before coding. Real developers do this too.

---

## Step 1: Semantic HTML skeleton (no classes yet)
**Do:** inside `<body>`, add a `<header>`. Inside it a `<nav>` with an `aria-label` (e.g. "Main"). Inside the nav: a brand **link** pointing to the home page, a `<ul>` with three `<li>`, each holding an `<a>`, and a `<button>` for Log in.

**Why each element**
- `<header>` + `<nav>` are **landmarks**. Screen-reader users can jump straight to "navigation". A `<div>` gives them nothing.
- `aria-label` names the nav, which matters once you have two navs (e.g. a footer nav).
- `<ul>` / `<li>`: assistive tech announces "list, 3 items", so users know how many links there are.
- `<a>` for things that **go somewhere**, `<button>` for things that **do something**. Never a clickable `<div>`.

**Observe:** it looks like plain, unstyled text, with no bullets on the list and no blue underlined links. That's **Preflight**, Tailwind's reset (see tailwind-css.md section 6). You're starting from a clean slate on purpose.

Also remove `bg-amber-500` from `<body>` and give the body neutral page colours instead, e.g. a very light gray background, dark gray text, and `antialiased` for smoother font rendering.

---

## Step 2: The bar: background and separation
**Do:** on the `<header>`, add a white background and a **bottom border** in a light slate/gray (`border-b` + a colour).

**Concepts**
- **Colour scale:** every colour has shades from `50` (lightest) to `950` (darkest). A common recipe for subtle UI: backgrounds `white` / `50`, borders `200`, secondary text `500`–`600`, main text `900`.
- `border-b` adds a 1px bottom border. **In v4 the default border colour is `currentColor`**, so always add a colour class (`border-slate-200`), otherwise you get a dark line.
- Border vs shadow: a border is crisp and flat; `shadow-xs` / `shadow-sm` is soft. Pick one, not both, for a clean look.

---

## Step 3: The inner container: centre the content
**Do:** put a `<div>` *inside* the header that wraps the nav content. Give it: auto horizontal margins, a max width (e.g. `max-w-6xl`), horizontal padding that **grows with screen size**, and a fixed height (`h-16`).

**Concepts**
- **Two layers, two jobs.** The **outer** element (header) spans the full width so the background and border reach the screen edges. The **inner** container limits how wide the *content* gets, so on a 2560px monitor your links aren't 2000px apart. This outer/inner pattern is used for every section of a page.
- `mx-auto` centres a block that has a max width (equal auto margins left and right).
- `max-w-6xl` = 72rem. `max-w-*` sets a ceiling; `w-*` would force an exact width.
- **Responsive padding:** `px-4 sm:px-6 lg:px-8` means 1rem on phones, 1.5rem from 640px, 2rem from 1024px. Your **first responsive classes**: no prefix applies to all sizes, and a prefix means "from this breakpoint and **up**" (mobile-first).
- `h-16` = 4rem = 64px, a standard navbar height. A fixed height makes vertical centring predictable in the next step.

---

## Step 4: Flexbox, the heart of a navbar
**Do:** make the inner container a **flex container**: add `flex`, then `items-center`, then `justify-between`. Add them **one at a time** and watch what changes.

**Concepts: how flexbox works**
- `flex` makes the element a **flex container**. Its **direct children** become **flex items** and line up in a **row** (left to right) instead of stacking.
- There are two axes:
  - **Main axis**: the direction items flow. A row by default (horizontal). `flex-col` switches it to vertical.
  - **Cross axis**: perpendicular to the main axis (vertical, for a row).
- **`justify-*` aligns along the main axis** (horizontal here):
  - `justify-start`: everything bunched left (default)
  - `justify-center`: bunched in the middle
  - `justify-between`: the first item at the left edge, the last at the right edge, **the rest of the space distributed between them**. Classic navbar layout.
  - `justify-around` / `justify-evenly`: space around / evenly between items
- **`items-*` aligns along the cross axis** (vertical here):
  - `items-stretch`: the default; items stretch to the full height
  - `items-center`: vertically centred. **This is why the bar has a fixed height and the content sits in the middle.**
- Memory trick: **j**ustify = **j**ourney direction (main axis); **i**tems = **i**n the other direction.

**Experiment:** temporarily try `justify-center`, `justify-around` and `justify-end`, and `items-start` vs `items-center`. Seeing them is worth more than reading this.

**What counts as an item?** Only **direct children**. If the brand, the `<ul>` and the button are direct children of the flex container, you have 3 items and `justify-between` puts the `<ul>` in the middle. If you want the links and the button grouped together on the right, wrap them in one `<div>` so there are **2 items**: brand | (links + button). Decide which layout you want and structure the HTML to match. **The layout comes from the HTML structure plus classes, not from the classes alone.**

---

## Step 5: The brand
**Do:** style the brand link with a larger size (`text-lg` or `text-xl`), heavier weight (`font-semibold` / `font-bold`), tight letter spacing (`tracking-tight`) and the darkest text colour. Optional: a small icon before the text, using `inline-flex items-center gap-2` on the link.

**Concepts**
- **Typography utilities**: `text-*` (size), `font-*` (weight), `tracking-*` (letter spacing), `leading-*` (line height).
- `inline-flex` is a flex container that still sits **inline**. Use it to align an icon and text inside one link.
- `gap-*` is the space **between** flex/grid items without adding margin to each one. Prefer `gap` over margins inside flex layouts.

---

## Step 6: The links row
**Do:**
1. On the `<ul>`: make it `flex` with a `gap` (e.g. `gap-1` or `gap-2` if the links have their own padding; `gap-6` if not).
2. On each `<a>`: small text (`text-sm`), medium weight, a secondary text colour (`slate-600`), and a **hover state** that darkens the text and adds a light background (`hover:text-…`, `hover:bg-…`). Add padding (`px-3 py-2`) and rounding (`rounded-md`) so the hover background looks like a pill.
3. Add `transition-colors` so the hover fades instead of snapping.

**Concepts**
- **Nested flex:** the `<ul>` is a flex **item** of the bar **and** a flex **container** for its own `<li>`s. Flex layouts nest all the time.
- **State variants:** `hover:bg-slate-100` applies only while hovering. Any utility can take a variant prefix.
- **Clickable area:** padding on the `<a>` makes the click/tap target bigger. Aim for about **44×44px** on touch devices (accessibility guidance). Padding on the `<li>` instead would **not** be clickable.
- `transition-colors` animates only colour properties. `duration-150` (or similar) controls speed.

---

## Step 7: Highlight the current page (PHP + Tailwind)
**Do:** the link for the page you're on should look different (darker text and a tinted background, or an underline/bottom border) and carry `aria-current="page"`.

**How (PHP: you work this out)**
1. Find the current path. Look up `$_SERVER['REQUEST_URI']` and `parse_url()` (with `PHP_URL_PATH`) in the manual. Why do you need `parse_url`? Think about what happens when the URL has `?status=offer` in it.
2. Compare it to each link's path (with `===`, note 02).
3. Output **one of two complete class strings**: the "active" set or the "inactive" set.

**Concepts**
- **Never build class names from pieces** (`"bg-" . $colour`). Tailwind scans your files as text, so concatenated names are never generated (tailwind-css.md section 3). Write each full class string out once.
- `aria-current="page"` tells screen readers "you are here". Styling alone only helps sighted users.
- Bonus Tailwind trick: Tailwind has an `aria-[current=page]:` variant, so you can put the active styles on **every** link with that prefix and let PHP output only the attribute. Then you don't need two class strings at all. Try both approaches and pick the one you find cleaner.
- **Escape output:** if a link label or URL ever comes from data, wrap it in `htmlspecialchars()`. Make it a habit now.

---

## Step 8: Keyboard focus styles
**Do:** press **Tab** repeatedly on your page. Can you see which link is focused? Add `focus-visible:` styles to the links and button, e.g. an outline of width 2, an outline offset of 2 and a brand colour (`focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600`).

**Concepts**
- `focus:` applies on **any** focus, including mouse clicks (it looks odd after clicking). `focus-visible:` applies only when the browser decides focus should be visible, i.e. **keyboard navigation**. Prefer `focus-visible`.
- Never remove focus outlines without replacing them. That's an accessibility failure, and interviewers do ask about it.

---

## Step 9: The Log in button
**Do:** style the `<button>` as a **primary call-to-action**: a solid brand background (`bg-indigo-600`), white text, `text-sm font-semibold`, padding, rounding, a subtle shadow (`shadow-xs`), and a hover background one shade **lighter or darker**. Add the same `focus-visible` styles as Step 8. Give it `type="button"`.

**Concepts**
- **Visual hierarchy:** one solid primary button; links stay quieter. If everything is bold, nothing stands out.
- Hover shade: a 100-step change (600 → 500 or 700) is usually enough.
- `type="button"`: a `<button>`'s default type is `submit`. Inside a form it would submit the form. Always set the type explicitly.

---

## Step 10: Responsive: hide the links on mobile
**Do:** open DevTools → **Toggle device toolbar** (Ctrl+Shift+M) and pick a phone width. The links overflow or squash. Fix it:
1. On the desktop links wrapper: `hidden md:flex`.
2. Add a **hamburger button** to the bar (next to the brand, or inside the right group) with `md:hidden`.

**Concepts: the most important responsive idea**
- **Mobile-first:** a class with no prefix applies everywhere. `md:` means **48rem (768px) and wider**.
- `hidden md:flex` reads as "hidden by default (phones); from md up, display as flex". It's the standard "desktop only" pattern.
- `md:hidden` reads as "visible by default; hidden from md up". It's the standard "mobile only" pattern.
- **Why `md:flex` and not `md:block`?** `hidden` sets `display: none`. At md you must say which display to restore. The wrapper needs to be a **flex** container so its children stay in a row. `md:block` would make the links stack.
- Common misconception: `sm:` does **not** mean "on small screens". It means "**from** small up". For "only below md", use `max-md:`.

**Test widths:** 375px (phone), 768px (exactly md: what happens at the boundary?), 1280px (desktop).

---

## Step 11: The hamburger button and icons
**Do:**
1. Get two icons, "bars-3" (☰) and "x-mark" (✕), as **inline SVG** from [heroicons.com](https://heroicons.com) (free, by the Tailwind team; click an icon, then copy the SVG).
2. Put both SVGs inside the button. Size them with `size-6` (width and height together). The SVGs use `stroke="currentColor"`, so their colour comes from the button's `text-*` class.
3. Add a visually hidden label inside the button: a `<span>` with `sr-only` and text such as "Open main menu".
4. Give the button `aria-controls` (pointing to the mobile panel's `id`, Step 12) and `aria-expanded="false"`.
5. Initially the ✕ icon should be hidden.

**Concepts**
- `currentColor`: icons inherit the text colour, so `hover:text-…` on the button recolours the icon too.
- `sr-only` hides content visually but keeps it for screen readers. An icon-only button **must** have a text label, otherwise a screen reader just says "button".
- `aria-expanded` tells assistive tech whether the menu is open, and `aria-controls` says which element it opens.

**Tailwind trick that saves you JavaScript:** put `group` on the button. Then on the icons:
- the ☰ icon gets `group-aria-expanded:hidden` (hide when the parent button has `aria-expanded="true"`)
- the ✕ icon gets `hidden group-aria-expanded:block`

Now your JS only needs to flip **one attribute**, and the icons swap themselves. That's the `group` / parent-state concept from tailwind-css.md section 4.2.

---

## Step 12: The mobile menu panel
**Do:** **after** the inner container but still **inside** `<header>`, add a `<div>` with an `id` (matching `aria-controls`). It holds the same links, stacked, plus the Log in button. Give the panel `md:hidden` so it never shows on desktop, and the `hidden` class so it starts closed.

Inside: a `<ul>` with `flex flex-col` (or `space-y-1`) and padding. Links should be `block` with generous padding (`px-3 py-2`), `text-base`, and a hover background. That gives full-width, easy-to-tap rows. Add a top border to separate the panel from the bar.

**Concepts**
- `flex-col` switches the main axis to vertical. Now `justify-*` works vertically and `items-*` horizontally (they swap!).
- `block` on an `<a>`: links are inline by default, so padding and width behave oddly. `block` makes the whole row clickable.
- **Duplicate links?** Yes: desktop and mobile each have their own list, and CSS shows only one at a time. That's normal. Step 14 removes the duplication in the *source* by looping over one PHP array.

---

## Step 13: JavaScript toggle (in `assets/script.js`)
**Do (you write it):** when the hamburger button is clicked:
1. toggle the `hidden` class on the panel
2. flip `aria-expanded` between `"true"` and `"false"`, and update the `sr-only` label text ("Open" / "Close")

**What to look up (MDN):** `document.getElementById` (or `querySelector`), `addEventListener('click', …)`, `element.classList.toggle()`, `element.getAttribute()` / `setAttribute()`.

**Make sure:**
- The script tag is at the end of `<body>` (as you have it) or has `defer`, otherwise the button doesn't exist yet when the script runs.
- Bonus: close the menu when the **Escape** key is pressed (a `keydown` listener and `event.key`).
- Bonus: if you resize to desktop while the menu is open, what happens? (Hint: `md:hidden` on the panel already handles it. Explain to yourself why.)

---

## Step 14: Make it reusable (PHP partial + loop)
Right now the navbar lives inside `index.php`. Every new page would copy it, which is a maintenance trap.

**Do:**
1. Create `partials/navbar.php` and move the whole `<header>` into it.
2. In `index.php`, include it with `require` and a `__DIR__`-based path (note 02, section B7).
3. In the partial, define the links **once** as a PHP array (label → path, or an array of `['label' => …, 'href' => …]` rows), then build **both** the desktop and mobile lists with `foreach` (note 02, section B4). The active-page check from Step 7 goes inside the loop.
4. If you're mixing PHP into HTML, use the **alternative syntax** (`foreach (...):` … `endforeach;`, note 02 B6) and `<?= ... ?>` (short echo) for output.

**Concepts**
- **DRY** (Don't Repeat Yourself): one array is the single source of truth for the links.
- This "partial + data array + loop" is exactly what Blade components and `@foreach` do in Laravel. You're building the underlying idea.

---

## Step 15: Sticky navbar (polish)
**Do:** on the `<header>`: `sticky top-0 z-50`. Optional glass effect: a semi-transparent background (`bg-white/80`) + `backdrop-blur`. Add some tall dummy content to the page to test scrolling.

**Concepts**
- `sticky` + `top-0`: the element scrolls normally until it reaches the top edge, then **sticks**. It stays in the document flow, so no content hides underneath it.
- `fixed` would remove it from the flow (content slides under it, and you'd need a `pt-16` on the body to compensate). Prefer `sticky` for headers.
- `z-50`: stacking order, so the header stays above page content that's positioned or transformed. A higher z-index wins, but only among elements in the same **stacking context** (a deeper topic for later).
- `/80` is the opacity modifier (80%). `backdrop-blur` blurs whatever is **behind** the element. It only shows when the background is semi-transparent.

---

## Step 16 (optional): Dark mode
Add `dark:` variants: a dark background (`dark:bg-slate-900`), a dark border, light text. Test it by switching your OS theme, or in DevTools → Rendering → "Emulate CSS prefers-color-scheme". For a manual toggle button later, see tailwind-css.md section 4.3 (`@custom-variant`).

---

## Final checklist (do all of these before sending it for review)
- [ ] 375px, 768px and 1280px widths all look right
- [ ] **Tab** through everything: every link and button shows a visible focus ring, in a logical order
- [ ] The hamburger opens and closes the menu; `aria-expanded` changes (check it in the Elements panel)
- [ ] The current page link is highlighted and has `aria-current="page"`
- [ ] No class name is concatenated from pieces in PHP
- [ ] The navbar is a partial; the links come from one array
- [ ] There are no console errors (F12 → Console)
- [ ] Commit: e.g. `Add responsive navbar partial with mobile menu`

## Self-check questions
1. What's the difference between `justify-*` and `items-*`, and what happens to them with `flex-col`?
2. Why does the navbar need an outer element *and* an inner container?
3. Explain `hidden md:flex` in words. Why not `md:block`?
4. `focus` vs `focus-visible`?
5. Why must the hamburger button contain `sr-only` text?
6. `sticky` vs `fixed`?
7. How does `group-aria-expanded:` let you swap icons without extra JS?
8. Why are there two link lists in the HTML, and how did PHP remove the duplication?

> My answers:
>
> 1.
