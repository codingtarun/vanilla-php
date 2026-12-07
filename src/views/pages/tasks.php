<?php
/*
 * ==========================================================================
 * VIEW: Task Manager  (loaded by index.php when ?page=tasks)
 * ==========================================================================
 * Static design for now (no PHP data yet). Same page recipe as contacts.php
 * (header row, grid lg:grid-cols-3, form card 1/3, list 2/3); see the comment
 * there for those classes. New things in this view:
 *
 * STATS ROW
 *   grid grid-cols-2 gap-4 sm:grid-cols-4   2×2 tiles on phones, one row of 4 from 640px
 *   <dl> / <dt> / <dd>                      "description list": the right HTML for
 *                                           label → value pairs (Total → 8)
 *   text-2xl font-semibold tabular-nums     big number; tabular-nums gives every digit the
 *                                           same width so numbers line up
 *   order-first (on <dd>)                   shows the number ABOVE its label visually while
 *                                           the HTML keeps label-then-value for screen readers
 *
 * FORM: new field types
 *   <select> + <option>                     dropdown; the option with `selected` is the default;
 *                                           `value` is what PHP receives, the text is what people see
 *   <input type="date">                     native date picker; always sends YYYY-MM-DD
 *   grid grid-cols-2 gap-4                  two fields side by side inside the form
 *
 * FILTER TABS (a "segmented control")
 *   inline-flex rounded-lg bg-slate-100 p-1     grey track around the buttons
 *   aria-[current=page]:bg-white ... :shadow-xs the active tab looks raised (same aria-current
 *                                               trick as the sidebar; PHP will set it later)
 *   href="/?page=tasks&status=todo"             filters will be query-string links (& joins params)
 *
 * TASK ROWS
 *   group (on <li>)                         marks the row as the parent for group-* variants
 *   has-checked:bg-slate-50                 :has() — style the ROW when something inside it is checked
 *   group-has-checked:line-through          the TITLE reacts to the checkbox in its row:
 *   group-has-checked:text-slate-400        ticking the box strikes the title through, with no JavaScript
 *   accent-indigo-600                       colours the native checkbox (CSS accent-color)
 *   size-4 shrink-0 mt-0.5                  checkbox size; never squashed; nudged to line up with the text
 *   <label for="task-1"> as the title       clicking the title toggles the checkbox, and screen
 *                                           readers use it as the checkbox's name
 *   items-start                             rows align to the TOP (the text can wrap to 2 lines)
 *   flex-wrap gap-x-2 gap-y-1               meta badges wrap onto a new line on narrow screens
 *
 * BADGES (small coloured pills)
 *   inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
 *   bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20
 *       light background + dark text of the same colour + a faint inner border.
 *       ring-inset draws the ring INSIDE the element, so it doesn't change its size.
 *   Colour meaning: red = high/overdue, amber = medium/in progress, emerald = done, slate = low/to do.
 *   In PHP later: map each priority/status to a FULL class string (match), never build
 *   "bg-" . $colour . "-50" — Tailwind only generates classes it can read in full.
 */
?>
<!-- Page header -->
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Task Manager</h1>
        <p class="mt-1 text-sm text-slate-500">Plan, track and finish your work.</p>
    </div>
    <a href="#add-task"
        class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
        New task
    </a>
</div>

<!-- Stats -->
<dl class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
    <div class="flex flex-col rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-xs">
        <dt class="text-sm text-slate-500">Total</dt>
        <dd class="order-first text-2xl font-semibold tabular-nums text-slate-900">6</dd>
    </div>
    <div class="flex flex-col rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-xs">
        <dt class="text-sm text-slate-500">To do</dt>
        <dd class="order-first text-2xl font-semibold tabular-nums text-slate-900">2</dd>
    </div>
    <div class="flex flex-col rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-xs">
        <dt class="text-sm text-slate-500">In progress</dt>
        <dd class="order-first text-2xl font-semibold tabular-nums text-amber-600">2</dd>
    </div>
    <div class="flex flex-col rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-xs">
        <dt class="text-sm text-slate-500">Done</dt>
        <dd class="order-first text-2xl font-semibold tabular-nums text-emerald-600">2</dd>
    </div>
</dl>

<div class="mt-8 grid gap-8 lg:grid-cols-3">

    <!-- New task form -->
    <section id="add-task" aria-labelledby="add-task-title"
        class="h-fit rounded-lg border border-slate-200 bg-white p-6 shadow-xs">
        <h2 id="add-task-title" class="text-base font-semibold text-slate-900">New task</h2>

        <form action="#" method="post" class="mt-6 space-y-4">
            <div>
                <label for="task-title" class="block text-sm font-medium text-slate-700">Title</label>
                <input type="text" id="task-title" name="title" required maxlength="120" placeholder="Write the weekly report"
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
            </div>

            <div>
                <label for="task-description" class="block text-sm font-medium text-slate-700">
                    Description <span class="font-normal text-slate-400">(optional)</span>
                </label>
                <textarea id="task-description" name="description" rows="3"
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="task-priority" class="block text-sm font-medium text-slate-700">Priority</label>
                    <select id="task-priority" name="priority"
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

                <div>
                    <label for="task-due" class="block text-sm font-medium text-slate-700">Due date</label>
                    <input type="date" id="task-due" name="due_date"
                        class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
                </div>
            </div>

            <div>
                <label for="task-status" class="block text-sm font-medium text-slate-700">Status</label>
                <select id="task-status" name="status"
                    class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-hidden focus:ring-2 focus:ring-indigo-500/30">
                    <option value="todo" selected>To do</option>
                    <option value="in_progress">In progress</option>
                    <option value="done">Done</option>
                </select>
            </div>

            <button type="submit"
                class="w-full rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Add task
            </button>
        </form>
    </section>

    <!-- Task list -->
    <section aria-labelledby="tasks-title"
        class="rounded-lg border border-slate-200 bg-white shadow-xs lg:col-span-2">

        <!-- List header: title + filter tabs -->
        <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 id="tasks-title" class="text-base font-semibold text-slate-900">Tasks</h2>

            <nav aria-label="Filter tasks" class="inline-flex w-fit rounded-lg bg-slate-100 p-1">
                <a href="/?page=tasks" aria-current="page"
                    class="rounded-md px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-900 aria-[current=page]:bg-white aria-[current=page]:text-slate-900 aria-[current=page]:shadow-xs">All</a>
                <a href="/?page=tasks&amp;status=todo"
                    class="rounded-md px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-900 aria-[current=page]:bg-white aria-[current=page]:text-slate-900 aria-[current=page]:shadow-xs">To do</a>
                <a href="/?page=tasks&amp;status=in_progress"
                    class="rounded-md px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-900 aria-[current=page]:bg-white aria-[current=page]:text-slate-900 aria-[current=page]:shadow-xs">In progress</a>
                <a href="/?page=tasks&amp;status=done"
                    class="rounded-md px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-slate-900 aria-[current=page]:bg-white aria-[current=page]:text-slate-900 aria-[current=page]:shadow-xs">Done</a>
            </nav>
        </div>

        <ul role="list" class="divide-y divide-slate-200">

            <!-- High priority, overdue, to do -->
            <li class="group flex items-start gap-4 px-6 py-4 has-checked:bg-slate-50">
                <input type="checkbox" id="task-1" name="done[]" value="1"
                    class="mt-0.5 size-4 shrink-0 accent-indigo-600">
                <div class="min-w-0 flex-1">
                    <label for="task-1"
                        class="block cursor-pointer text-sm font-medium text-slate-900 group-has-checked:text-slate-400 group-has-checked:line-through">
                        Submit the client invoice
                    </label>
                    <p class="mt-1 line-clamp-2 text-sm text-slate-500">Include the November hours and the hosting renewal.</p>
                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="inline-flex items-center rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">High</span>
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20">To do</span>
                        <time datetime="2026-12-05" class="text-xs font-medium text-red-600">Overdue · 5 Dec</time>
                    </div>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>

            <!-- Medium priority, in progress -->
            <li class="group flex items-start gap-4 px-6 py-4 has-checked:bg-slate-50">
                <input type="checkbox" id="task-2" name="done[]" value="2"
                    class="mt-0.5 size-4 shrink-0 accent-indigo-600">
                <div class="min-w-0 flex-1">
                    <label for="task-2"
                        class="block cursor-pointer text-sm font-medium text-slate-900 group-has-checked:text-slate-400 group-has-checked:line-through">
                        Build the Task Manager page
                    </label>
                    <p class="mt-1 line-clamp-2 text-sm text-slate-500">Static design first, then load tasks from a JSON file with PHP.</p>
                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">Medium</span>
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">In progress</span>
                        <time datetime="2026-12-09" class="text-xs text-slate-500">Due 9 Dec</time>
                    </div>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>

            <!-- Low priority, to do, no description -->
            <li class="group flex items-start gap-4 px-6 py-4 has-checked:bg-slate-50">
                <input type="checkbox" id="task-3" name="done[]" value="3"
                    class="mt-0.5 size-4 shrink-0 accent-indigo-600">
                <div class="min-w-0 flex-1">
                    <label for="task-3"
                        class="block cursor-pointer text-sm font-medium text-slate-900 group-has-checked:text-slate-400 group-has-checked:line-through">
                        Revise note 02 (operators and control flow)
                    </label>
                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20">Low</span>
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20">To do</span>
                        <time datetime="2026-12-12" class="text-xs text-slate-500">Due 12 Dec</time>
                    </div>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>

            <!-- High priority, in progress -->
            <li class="group flex items-start gap-4 px-6 py-4 has-checked:bg-slate-50">
                <input type="checkbox" id="task-4" name="done[]" value="4"
                    class="mt-0.5 size-4 shrink-0 accent-indigo-600">
                <div class="min-w-0 flex-1">
                    <label for="task-4"
                        class="block cursor-pointer text-sm font-medium text-slate-900 group-has-checked:text-slate-400 group-has-checked:line-through">
                        Prepare for the Laravel interview
                    </label>
                    <p class="mt-1 line-clamp-2 text-sm text-slate-500">Service container, request lifecycle, queues. Practise answers out loud and record them.</p>
                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="inline-flex items-center rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">High</span>
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">In progress</span>
                        <time datetime="2026-12-15" class="text-xs text-slate-500">Due 15 Dec</time>
                    </div>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>

            <!-- Done (checked: strike-through comes from group-has-checked) -->
            <li class="group flex items-start gap-4 px-6 py-4 has-checked:bg-slate-50">
                <input type="checkbox" id="task-5" name="done[]" value="5" checked
                    class="mt-0.5 size-4 shrink-0 accent-indigo-600">
                <div class="min-w-0 flex-1">
                    <label for="task-5"
                        class="block cursor-pointer text-sm font-medium text-slate-900 group-has-checked:text-slate-400 group-has-checked:line-through">
                        Set up Tailwind CSS v4
                    </label>
                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">Medium</span>
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Done</span>
                        <time datetime="2026-12-07" class="text-xs text-slate-500">Completed 7 Dec</time>
                    </div>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>

            <!-- Done -->
            <li class="group flex items-start gap-4 px-6 py-4 has-checked:bg-slate-50">
                <input type="checkbox" id="task-6" name="done[]" value="6" checked
                    class="mt-0.5 size-4 shrink-0 accent-indigo-600">
                <div class="min-w-0 flex-1">
                    <label for="task-6"
                        class="block cursor-pointer text-sm font-medium text-slate-900 group-has-checked:text-slate-400 group-has-checked:line-through">
                        Push the repo to GitHub
                    </label>
                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-500/20">Low</span>
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Done</span>
                        <time datetime="2026-12-07" class="text-xs text-slate-500">Completed 7 Dec</time>
                    </div>
                </div>
                <div class="flex shrink-0 gap-1">
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">Edit</button>
                    <button type="button" class="rounded-md px-2.5 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                </div>
            </li>
        </ul>
    </section>
</div>
