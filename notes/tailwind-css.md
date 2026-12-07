# Tailwind CSS Notes (v4)

> Side notes for styling JobTrack. Written for **Tailwind v4.3** (latest on npm when written).
> Docs: [tailwindcss.com/docs](https://tailwindcss.com/docs) · [Install with the CLI](https://tailwindcss.com/docs/installation/tailwind-cli) · [Upgrade guide v3 → v4](https://tailwindcss.com/docs/upgrade-guide) · [Functions & directives](https://tailwindcss.com/docs/functions-and-directives)
> ⚠️ Many tutorials and AI answers online are still **v3**. If you see `tailwind.config.js`, `@tailwind base;` or `content: [...]`, that's the old way.

---

## 1. What Tailwind is
- A **utility-first** CSS framework. Instead of writing a `.card` class in a CSS file, you compose small single-purpose classes in the HTML: `p-4 rounded-lg shadow-sm bg-white`.
- A **build tool scans your files** for class names and generates a CSS file containing **only the classes you used**. So the output stays small.
- It's **not** a component library (like Bootstrap). There are no ready-made buttons; you build the look yourself, with a well-designed default scale.

**Why people like it:** no naming things, no jumping between files, no dead CSS, and a consistent design scale.
**The criticisms (know them for interviews):** long class lists ("ugly HTML"), a learning curve, and repetition. The answer to repetition is **components / partials** (in PHP: an included template or a function that renders the button), not `@apply` everywhere.

---

## 2. How the build works
1. **Input CSS** (e.g. `assets/css/input.css`) contains `@import "tailwindcss";` plus your customisations.
2. The **CLI** reads the input, **scans your project files** for class names, and writes the **output CSS** (e.g. `assets/css/output.css`).
3. Your page links the **output** file, never the input.
4. `--watch` rebuilds on every save. `--minify` produces a small production file.

**Typical npm scripts in `package.json`**
- `dev`: the CLI with `-i input -o output --watch`
- `build`: the same with `--minify` instead of `--watch`

**Setup options**
| Option | Needs Node? | Use when |
|---|---|---|
| **Tailwind CLI via npm** (`tailwindcss` + `@tailwindcss/cli`) | Yes | **Our choice.** Simple projects without a bundler |
| **Vite plugin** (`@tailwindcss/vite`) | Yes | Projects already using Vite (your Laravel and React apps) |
| **PostCSS plugin** (`@tailwindcss/postcss`) | Yes | Older build setups |
| **Standalone CLI executable** | **No** | Pure PHP projects; download one `.exe` from GitHub releases |
| **Play CDN** (`@tailwindcss/browser` script tag) | No | Quick experiments only. **Not for production** (it compiles in the browser) |

---

## 3. How Tailwind finds your classes (content detection)
- v4 **detects source files automatically**: it scans the project folder, including `.php`, `.html` and `.js` files.
- It **skips** anything in `.gitignore`, `node_modules`, binary files and CSS files.
- Add extra paths with `@source "../some/path";` in the input CSS (e.g. a folder outside the project, or a gitignored folder you still want scanned).
- Exclude paths with `@source not "../legacy";` (4.1+).
- Force classes to always be generated ("safelist") with `@source inline("bg-red-500 bg-green-500");` (4.1+).

### ⚠️ The #1 bug: dynamically built class names
Tailwind reads your files **as plain text**. It never runs your PHP. So:
- ❌ Building a name from pieces, such as `"bg-" . $color . "-500"` → the scanner never sees `bg-green-500`, so the class isn't generated and the style silently doesn't apply.
- ✅ Map each value to a **complete class name written out in full** (an array lookup or `match` from status to the full class string). Perfect for JobTrack statuses: applied / interview / offer / rejected → full badge classes.

---

## 4. Core concepts

### 4.1 Mobile-first responsive design
- A class **without** a prefix applies at **all** sizes. A prefix means **"from this width and up"**.
- Default breakpoints: `sm` 40rem (640px), `md` 48rem (768px), `lg` 64rem (1024px), `xl` 80rem (1280px), `2xl` 96rem (1536px).
- So style for phones first, then add `md:` / `lg:` for bigger screens. `sm:` does **not** mean "on small screens".
- Ranges: `md:max-lg:...` applies only between md and lg. `max-md:` applies below md.
- **Container queries are built in** (v4): mark a parent with `@container`, then children use `@sm:`, `@md:`… based on the **parent's** width, not the viewport. Great for reusable cards.

### 4.2 State variants
- `hover:`, `focus:`, `focus-visible:`, `active:`, `disabled:`, `visited:`, `first:`, `last:`, `odd:`, `even:`, `empty:`, `required:`, `invalid:`, `placeholder:`, `checked:`.
- **Parent state:** mark the parent with `group`, then a child uses `group-hover:`.
- **Sibling state:** mark an element with `peer`, then a *later* sibling uses `peer-invalid:` (e.g. show an error message when an input is invalid, with no JS).
- `has-[...]:` styles a parent based on its children (CSS `:has()`).
- `not-*:` negates a variant (v4), e.g. `not-last:`.
- `aria-*:` / `data-*:` style based on attributes, e.g. `aria-expanded:` or `data-[state=open]:`.
- Variants **stack**: `dark:md:hover:...`. In v4 they apply **left to right**.

### 4.3 Dark mode
- `dark:` uses the operating system's preference (`prefers-color-scheme`) by default.
- For a **manual toggle** (a `.dark` class on `<html>`), redefine the variant in the input CSS with `@custom-variant dark (...)`. See the "Dark mode" docs page for the exact selector.

### 4.4 Arbitrary values and properties
- A value outside the scale: square brackets, e.g. `w-[37px]`, `bg-[#1da1f2]`, `grid-cols-[200px_1fr]` (an underscore means a space).
- A CSS variable: `bg-(--brand)` (v4 shorthand for `var(--brand)`).
- An arbitrary property: `[mask-type:luminance]`.
- Use these sparingly. If you repeat one, it belongs in `@theme`.

### 4.5 Modifiers
- Opacity: `bg-black/50`, `text-blue-600/75`. (v3's `bg-opacity-*` is **removed** in v4.)
- Important: a `!` at the **end** in v4, e.g. `bg-red-500!` (v3 put it at the start).
- Negative values: `-mt-4`.

### 4.6 The spacing scale
- v4 uses one variable: `--spacing` (default `0.25rem` = 4px). `p-4` = 4 × 0.25rem = **1rem (16px)**.
- **Any integer works** in v4 (`w-17`, `mt-13`); you're not limited to a fixed list.
- The same scale is used by padding, margin, width, height, gap, inset…

---

## 5. Utility cheat sheet (most used)
| Area | Classes |
|---|---|
| **Layout** | `block` `inline-block` `hidden` `flex` `inline-flex` `grid` `container` `mx-auto` |
| **Flexbox** | `flex-row` / `flex-col`, `items-center`, `justify-between`, `gap-4`, `flex-1`, `shrink-0`, `flex-wrap` |
| **Grid** | `grid-cols-3`, `col-span-2`, `gap-x-6`, `place-items-center` |
| **Spacing** | `p-4` `px-6` `py-2` `m-4` `mt-8` `space-y-4` (prefer `gap` on flex/grid) |
| **Sizing** | `w-full` `w-1/2` `max-w-3xl` `min-h-screen` `size-10` (width + height together) |
| **Typography** | `text-sm`…`text-4xl`, `font-medium` / `font-bold`, `text-gray-700`, `leading-relaxed`, `tracking-tight`, `uppercase`, `truncate`, `text-center` |
| **Colours** | The palette `slate gray zinc neutral stone red orange amber yellow lime green emerald teal cyan sky blue indigo violet purple fuchsia pink rose`, shades `50`, `100`…`900`, `950`. Used with `bg-` `text-` `border-` `ring-` `fill-` … |
| **Borders** | `border` `border-2` `border-gray-200` `rounded` `rounded-lg` `rounded-full` `divide-y` |
| **Effects** | `shadow-xs` `shadow-sm` `shadow-md` `opacity-50` `ring-2 ring-blue-500` |
| **Positioning** | `relative` `absolute` `fixed` `sticky top-0` `inset-0` `z-10` |
| **Tables** | `table-auto` `w-full` `text-left`, plus `divide-y` / `odd:bg-gray-50` on rows (useful for the JobTrack list) |
| **Transitions** | `transition` `duration-200` `ease-out` `hover:scale-105` |
| **Accessibility** | `sr-only` (visible to screen readers only), `focus-visible:ring-2` (**always** give interactive elements a visible focus style) |

---

## 6. Customising: CSS-first in v4 (no JS config file)
All in the **input CSS**, after `@import "tailwindcss";`:

| Directive | Purpose |
|---|---|
| `@theme { ... }` | Define **design tokens** as CSS variables. A token such as `--color-brand-500` automatically creates `bg-brand-500`, `text-brand-500`, … Fonts: `--font-display`. Breakpoints: `--breakpoint-3xl`. |
| `@source` | Add, exclude or safelist scanned content (section 3) |
| `@utility name { ... }` | Create your **own utility class** that works with variants (`hover:name`) |
| `@custom-variant` | Create or redefine a variant (e.g. class-based dark mode) |
| `@layer base { ... }` | Base styles for plain elements (e.g. default link colour) |
| `@layer components { ... }` | Component classes; utilities can still override them |
| `@apply` | Use utilities inside your own CSS rule. **Use it sparingly**; it brings back the problems Tailwind solves |
| `@plugin "..."` | Load a plugin, e.g. `@tailwindcss/typography` (the `prose` class for long-form text, nice for rendering notes) or `@tailwindcss/forms` |
| `@config "..."` | Load a legacy v3 JS config (migration only) |

- Theme values become **real CSS variables** in v4, so you can use them in plain CSS too, e.g. `var(--color-brand-500)`.
- Tailwind's base styles (**Preflight**) reset browser defaults: headings are unstyled, lists have no bullets, and so on. That surprises everyone the first time: an `<h1>` looks like normal text until you add classes.

---

## 7. v3 → v4 changes worth knowing
| v3 | v4 |
|---|---|
| `tailwind.config.js` with `content: [...]` | CSS-first `@theme`; automatic content detection |
| `@tailwind base; @tailwind components; @tailwind utilities;` | `@import "tailwindcss";` |
| `bg-opacity-50` | `bg-black/50` |
| `shadow-sm` / `shadow` | renamed `shadow-xs` / `shadow-sm` (same for `rounded-*` and `blur-*`) |
| `outline-none` | `outline-hidden` (`outline-none` now really sets `outline-style: none`) |
| `ring` = 3px blue | `ring` = 1px, `currentColor` |
| Default border colour gray-200 | `currentColor`, so set a colour explicitly |
| `!bg-red-500` | `bg-red-500!` |
| `bg-gradient-to-r` | `bg-linear-to-r` (plus `bg-radial`, `bg-conic`) |
| Fixed spacing list | Any integer (`w-17`) |
| Plugin for container queries | Built in (`@container`, `@md:`) |
| Variants stack right to left | **Left to right** |

v4 targets modern browsers only: Safari 16.4+, Chrome 111+, Firefox 128+.
There's an automatic upgrader: `npx @tailwindcss/upgrade`.

---

## 8. Using Tailwind with PHP (JobTrack specifics)
- **Status badge colours:** map each status to a **full class string** (`match`, see note 02), never build it from pieces.
- **Reusable UI** = PHP partials (`require __DIR__ . '/partials/button.php'`) or small render functions. That's the "component" answer to long repeated class lists.
- **Toggling classes conditionally:** a ternary that outputs one full class string or another. Again, both strings must be written out in full.
- **Escaping:** classes are trusted strings you wrote. Never put **user input** into a `class` attribute without `htmlspecialchars` (note 05).
- Run the watcher **and** `php -S localhost:8000` in two terminals while developing.
- Before committing: run the `build` script (minified) if you commit `output.css`.

---

## 9. Tooling
- **VS Code extension "Tailwind CSS IntelliSense"**: autocomplete, hover previews showing the actual CSS, and lint warnings for conflicting classes. Strongly recommended. For it to work in `.php` files, check the extension's `includeLanguages` setting if suggestions don't appear.
- **`prettier-plugin-tailwindcss`** sorts classes into a consistent order (useful later with Prettier).
- **Browser DevTools**: inspect an element to see exactly which utility produced which CSS rule.

---

## 10. Troubleshooting checklist
| Symptom | Check |
|---|---|
| No styles at all | Is the page linking **output.css**, not input.css? Is the path right (Network tab shows a 404?) |
| A new class doesn't work | Is the watcher running? Is the class name complete in the source (not concatenated)? Is the file gitignored or outside the project? (Then add `@source`) |
| Headings and lists look "unstyled" | That's Preflight; add utilities |
| Styles are stale | Hard refresh (Ctrl+F5); the browser cached the old output.css |
| A v3 tutorial class does nothing | Check the v3 → v4 table above |
| `npx` command not found | Run it inside the project folder after `npm install` |

---

## 11. Self-check / interview questions
1. What does "utility-first" mean, and what are its trade-offs vs BEM / component CSS?
2. How does Tailwind keep the CSS file small?
3. Why does `"text-" . $color . "-600"` fail, and what's the fix?
4. What does `md:flex` mean exactly (mobile-first)?
5. `group` / `peer`: what problem do they solve?
6. When is `@apply` appropriate, and when is it an anti-pattern?
7. What is Preflight?
8. Name four differences between Tailwind v3 and v4.
9. Media queries vs container queries: when would you pick each?

> My answers:
>
> 1.
