<?php
/*
 * ==========================================================================
 * VIEW: Notes  (loaded by index.php when ?page=notes)
 * ==========================================================================
 * Same layout recipe as contacts.php (header row, grid lg:grid-cols-3, form
 * card 1/3, content 2/3); see the comment there for those classes.
 * New things in this view:
 *
 *   ids note-title / note-body   ids must be unique in a page; prefixed so they
 *                                never clash with the contact form's fields
 *   maxlength="100"              browser stops typing after 100 characters
 *                                (convenience only; PHP must re-check later)
 *   name="title" / name="body"   keys PHP will read from $_POST
 *
 * Notes grid (cards instead of rows)
 *   grid gap-4 sm:grid-cols-2    one card per row on phones, two from 640px
 *   flex flex-col                each card stacks its parts vertically
 *   flex-1 (on the text)         the text grows to fill spare height, which pushes
 *                                the date/buttons row to the BOTTOM: cards in the
 *                                same grid row line up even with different text lengths
 *   line-clamp-3                 show at most 3 lines, then "…"
 *   <h3>                         card titles: h1 page → h2 section → h3 card (heading order)
 *   <time datetime="2026-12-07"> human-readable date for people, machine-readable
 *                                ISO date in datetime for browsers/search engines
 *   px-2 py-1 text-xs            smaller buttons, sized for a card
 */
?>
<!-- Page header -->
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Notes</h1>
        <p class="mt-1 text-sm text-slate-500">Quick notes, ideas and reminders.</p>
    </div>
    <a href="#add-note"
        class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        New task
    </a>
</div>

<div class="mt-8 grid gap-8 lg:grid-cols-3">

    <!-- New note form -->
    <section id="add-note" aria-labelledby="add-note-title"
        class="h-fit rounded-lg border border-slate-200 bg-white p-6 shadow-xs">
        <h2 id="add-note-title" class="text-base font-semibold text-slate-900">New note</h2>

        <form action="#" method="post" class="mt-6 space-y-4">
            <div>
                <label for="note-title" class="block text-sm font-medium text-slate-700">Title</label>
                <input type="text" id="note-title" name="title" required maxlength="100" placeholder="Follow up with Asha"
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
            </div>

            <div>
                <label for="note-body" class="block text-sm font-medium text-slate-700">Note</label>
                <textarea id="note-body" name="body" rows="6" required placeholder="Write something…"
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30"></textarea>
            </div>

            <button type="submit"
                class="w-full rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Save note
            </button>
        </form>
    </section>

    <!-- Notes grid -->
    <section aria-labelledby="notes-title" class="lg:col-span-2">
        <div class="flex items-center justify-between">
            <h2 id="notes-title" class="text-base font-semibold text-slate-900">All notes</h2>
            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">3</span>
        </div>

        <ul role="list" class="mt-4 grid gap-4 sm:grid-cols-2">
            <li class="flex flex-col rounded-lg border border-slate-200 bg-white p-5 shadow-xs">
                <h3 class="font-semibold text-slate-900">Follow up with Asha</h3>
                <p class="mt-2 line-clamp-3 flex-1 text-sm text-slate-600">Send the proposal draft and ask about the timeline for the second round.</p>
                <div class="mt-4 flex items-center justify-between">
                    <time datetime="2026-12-07" class="text-xs text-slate-400">7 Dec 2026</time>
                    <div class="flex gap-1">
                        <button type="button" class="rounded-md px-2 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                        <button type="button" class="rounded-md px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50">Delete</button>
                    </div>
                </div>
            </li>

            <li class="flex flex-col rounded-lg border border-slate-200 bg-white p-5 shadow-xs">
                <h3 class="font-semibold text-slate-900">PHP revision</h3>
                <p class="mt-2 line-clamp-3 flex-1 text-sm text-slate-600">Revise note 02: match vs switch, ?? vs ?:, and the foreach by-reference gotcha.</p>
                <div class="mt-4 flex items-center justify-between">
                    <time datetime="2026-12-06" class="text-xs text-slate-400">6 Dec 2026</time>
                    <div class="flex gap-1">
                        <button type="button" class="rounded-md px-2 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                        <button type="button" class="rounded-md px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50">Delete</button>
                    </div>
                </div>
            </li>

            <li class="flex flex-col rounded-lg border border-slate-200 bg-white p-5 shadow-xs">
                <h3 class="font-semibold text-slate-900">Ideas for JobTrack</h3>
                <p class="mt-2 line-clamp-3 flex-1 text-sm text-slate-600">Status badges with colours, a follow-up reminder after 14 days, and a salary chart on the dashboard. Maybe export to CSV later.</p>
                <div class="mt-4 flex items-center justify-between">
                    <time datetime="2026-12-05" class="text-xs text-slate-400">5 Dec 2026</time>
                    <div class="flex gap-1">
                        <button type="button" class="rounded-md px-2 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                        <button type="button" class="rounded-md px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50">Delete</button>
                    </div>
                </div>
            </li>
        </ul>
    </section>
</div>
