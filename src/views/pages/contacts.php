<?php
/*
 * ==========================================================================
 * VIEW: Contact Manager  (loaded by index.php when ?page=contacts or no ?page)
 * ==========================================================================
 * A "view" file holds ONLY the HTML for one section. index.php decides WHICH
 * view to show and wraps it in the layout (navbar, sidebar, <main>).
 * This file is not meant to be opened directly in the browser.
 *
 * TAILWIND used in this view:
 * Page header row
 *   flex flex-col gap-4                      phones: title and button stacked
 *   sm:flex-row sm:items-center sm:justify-between   ≥640px: side by side, button pushed right
 *   text-2xl font-bold tracking-tight        page title (h1: ONE per page)
 *   mt-1 text-sm text-slate-500              subtitle, quieter colour
 *   inline-flex items-center justify-center  centre the button text (also when it is full-width)
 * Two-column area
 *   grid gap-8                               CSS grid, 2rem gaps; one column on phones
 *   lg:grid-cols-3                           ≥1024px: three equal columns
 *   lg:col-span-2                            (on the list) take 2 of the 3 columns → form 1/3, list 2/3
 *   h-fit                                    (on the form card) height = its content; grid items stretch by default
 * Cards
 *   rounded-lg border border-slate-200 bg-white shadow-xs p-6   the standard "card" recipe
 * Form
 *   space-y-4                                vertical space BETWEEN children (margin-top on all but the first)
 *   <label for="x"> + <input id="x">         clicking the label focuses the input; screen readers read the label
 *   block w-full                             inputs fill the card width
 *   border-slate-300 px-3 py-2 text-sm       field look
 *   placeholder:text-slate-400               styles the placeholder text (placeholder: variant)
 *   focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30   focus = coloured border + soft ring
 *   focus:outline-hidden                     hides the default outline but keeps it in Windows high-contrast mode
 *                                            (v4: prefer outline-hidden over outline-none)
 *   type="email" / type="tel"                right mobile keyboard + built-in validation
 *   autocomplete="name|email|tel|organization"   lets the browser autofill
 *   name="..."                               the KEY PHP will receive in $_POST later
 *   required                                 browser blocks submit when empty (still validate in PHP!)
 * List
 *   role="list"                              Safari drops list semantics when bullets are removed; this restores them
 *   divide-y divide-slate-200                lines BETWEEN rows, none after the last
 *   flex items-center gap-4                  avatar | text | buttons in one row
 *   shrink-0                                 avatar and buttons never get squashed
 *   min-w-0 flex-1                           text column takes the remaining space AND is allowed to shrink
 *   truncate                                 one line, cut with "…" (needs min-w-0 on the flex item to work)
 *   rounded-full size-10 grid place-items-center   round avatar with centred initials
 *   text-red-600 hover:bg-red-50             destructive action is red
 */
?>
<!-- Page header: title + action -->
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Contact Manager</h1>
        <p class="mt-1 text-sm text-slate-500">Add, view and manage your contacts.</p>
    </div>
    <a href="#add-contact"
       class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        Add contact
    </a>
</div>

<!-- Two columns on large screens: form (1/3) + list (2/3) -->
<div class="mt-8 grid gap-8 lg:grid-cols-3">

    <!-- Add contact form -->
    <section id="add-contact" aria-labelledby="add-contact-title"
             class="h-fit rounded-lg border border-slate-200 bg-white p-6 shadow-xs">
        <h2 id="add-contact-title" class="text-base font-semibold text-slate-900">Add a contact</h2>

        <form action="#" method="post" class="mt-6 space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Full name</label>
                <input type="text" id="name" name="name" required autocomplete="name" placeholder="Asha Sharma"
                       class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" id="email" name="email" required autocomplete="email" placeholder="asha@example.com"
                       class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700">Phone</label>
                <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder="+91 98765 43210"
                       class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
            </div>

            <div>
                <label for="company" class="block text-sm font-medium text-slate-700">
                    Company <span class="font-normal text-slate-400">(optional)</span>
                </label>
                <input type="text" id="company" name="company" autocomplete="organization"
                       class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-slate-700">Notes</label>
                <textarea id="notes" name="notes" rows="3"
                          class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30"></textarea>
            </div>

            <button type="submit"
                    class="w-full rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Save contact
            </button>
        </form>
    </section>

    <!-- Contacts list -->
    <section aria-labelledby="contacts-title"
             class="rounded-lg border border-slate-200 bg-white shadow-xs lg:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 id="contacts-title" class="text-base font-semibold text-slate-900">Contacts</h2>
            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">3</span>
        </div>

        <ul role="list" class="divide-y divide-slate-200">
            <li class="flex items-center gap-4 px-6 py-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">AS</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-slate-900">Asha Sharma</p>
                    <p class="truncate text-sm text-slate-500">asha@example.com · +91 98765 43210</p>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>

            <li class="flex items-center gap-4 px-6 py-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-emerald-100 text-sm font-semibold text-emerald-700">RV</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-slate-900">Rahul Verma</p>
                    <p class="truncate text-sm text-slate-500">rahul.verma@example.com · +91 91234 56789</p>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>

            <li class="flex items-center gap-4 px-6 py-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-amber-100 text-sm font-semibold text-amber-700">ZK</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-slate-900">Zoë Kapoor</p>
                    <p class="truncate text-sm text-slate-500">zoe@example.com · +91 99887 76655</p>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>
        </ul>
    </section>
</div>
