# Git & GitHub Notes

> Side notes (not part of the PHP sequence). Docs: [Pro Git book (free)](https://git-scm.com/book/en/v2) · [git push](https://git-scm.com/docs/git-push) · [GitHub Docs](https://docs.github.com/en/get-started)

---

## 1. Mental model: the four places your code lives

| Place | What it is | Moved by |
|---|---|---|
| **Working directory** | The files you edit in VS Code | You |
| **Staging area (index)** | The changes you've picked for the next commit | `git add` |
| **Local repo** | Your commit history, in the hidden `.git/` folder | `git commit` |
| **Remote repo** | A copy on GitHub | `git push` / `git fetch` / `git pull` |

The `.git/` folder **is** the repository. Delete it and the folder becomes plain files again (your files stay, the history is gone).

---

## 2. Remotes, `origin` and "upstream"

### Remote
A **remote** is a named URL that points to another copy of the repo.
- `git remote -v` lists them.
- `git remote add <name> <url>` adds one.
- **`origin`** is just the conventional name for "the main remote I cloned from / push to". It isn't special; you could call it anything.

### Remote-tracking branches
When you fetch, Git stores the last-known state of the remote's branches **locally** under names like `origin/main`.
- `origin/main` is **not** the live GitHub branch. It's a snapshot from your last `fetch` / `pull` / `push`.
- `git fetch` updates these snapshots without touching your own branches.

### Upstream (tracking branch)
Your local branch `main` can be **linked** to a remote branch such as `origin/main`. That linked remote branch is called its **upstream** (or **tracking branch**).

Git stores the link in `.git/config`:
- `branch.main.remote = origin`
- `branch.main.merge = refs/heads/main`

### So what does `-u` do?
`git push -u origin main` is short for `git push --set-upstream origin main`. It does two things:
1. **Pushes** your local `main` to `origin`, creating `main` there if needed.
2. **Records the link**: "local `main` tracks `origin/main`".

**Why it matters: once the upstream is set:**
| Without upstream | With upstream |
|---|---|
| `git push` fails: *"The current branch has no upstream branch"* | `git push` just works |
| `git pull` asks you where to pull from | `git pull` just works |
| `git status` can't compare you with the remote | `git status` says *"Your branch is ahead of 'origin/main' by 2 commits"* |

You only need `-u` **once per branch**, on its first push.

**Other ways to set or see it**
- `git branch -u origin/main` sets the upstream for the current branch without pushing.
- `git branch -vv` shows each local branch with its upstream and ahead/behind counts.
- `git config --global push.autoSetupRemote true` makes the first plain `git push` of a new branch set the upstream automatically, so you never need `-u` again.

### ⚠️ Two meanings of "upstream"
1. **The tracking branch** (above): what `-u` sets.
2. **A remote named `upstream`**: when you **fork** someone's repo, by convention `origin` is *your fork* and you add the original project as a remote called `upstream` to pull their updates (`git fetch upstream`).
Same word, different things. Context tells you which.

---

## 3. First-time setup (once per machine)
- `git config --global user.name "Your Name"`
- `git config --global user.email "you@example.com"` (use your GitHub email, or GitHub's private `noreply` address, so commits link to your profile)
- `git config --global init.defaultBranch main`
- `git config --global core.autocrlf true` (**Windows**: stores LF in the repo, gives CRLF in your files. The *"LF will be replaced by CRLF"* warnings come from this; they're harmless)
- `git config --global --list` shows what's set.
- Authenticate with GitHub: `gh auth login` (GitHub CLI) or the browser prompt from Git Credential Manager on your first push.

---

## 4. Starting a repo

### A. New local project → new GitHub repo
1. `cd` into the folder → `git init -b main`
2. Create `.gitignore` **before** the first `git add`.
3. `git add .` → `git status` (check!) → `git commit -m "Initial commit"`
4. Create the GitHub repo:
   - **CLI:** `gh repo create <name> --public --source=. --remote=origin --push`
   - **Website:** New repository, **with no README / .gitignore / license** (otherwise the histories conflict), then `git remote add origin <url>` and `git push -u origin main`

### B. Existing GitHub repo → your machine
- `git clone <url>`. This sets up `origin` and the upstream for `main` automatically, so no `-u` is needed.

---

## 5. Everyday workflow
1. `git status`: what changed?
2. `git diff`: see the unstaged changes. `git diff --staged`: see what will be committed.
3. `git add <file>` (or `git add .`)
4. `git commit -m "Short summary in imperative mood"`
5. `git push`
6. On another machine, or after editing on GitHub: `git pull`

**`git add .` vs `git add -A`:** since Git 2.x both stage new, modified **and deleted** files. `.` only covers the current folder and below; `-A` covers the whole repo wherever you run it.

**Good commit messages**
- The subject line is about 50 characters, in the **imperative mood**: "Add salary stats to report", not "added stuff".
- One logical change per commit. For JobTrack: at least **one commit per milestone**.
- Leave a blank line, then a body explaining *why* if it isn't obvious.

---

## 6. `.gitignore`
- One pattern per line. `#` starts a comment.
- `vendor/` ignores a folder with that name **anywhere**. `/vendor/` ignores it **only at the repo root**.
- `*.log` matches by extension. `!keep.log` re-includes a file (negation).
- **Already-committed files aren't affected.** To stop tracking one: `git rm --cached <file>` and commit.
- Always ignore: `vendor/`, `node_modules/`, `.env` (secrets!), logs, build output, OS junk (`.DS_Store`, `Thumbs.db`).
- Check why a file is ignored: `git check-ignore -v <path>`.
- If a secret was ever pushed, **rotate it** (change the password or key). Deleting the file doesn't remove it from the history.

---

## 7. A repo inside another repo (our setup)
- `SkillWorkspace/` is a repo, and `apps/vanilla-php/` has its own `.git/`.
- If the parent doesn't ignore the inner folder, `git add` in the parent records it as an **embedded repo** (a broken half-submodule: just a commit pointer, none of the files). Git warns *"adding embedded git repository"*.
- Fix: add `/apps/vanilla-php/` to the **parent's** `.gitignore`.
- The proper alternative for intentionally linked repos is **submodules** (`git submodule add <url> <path>`), which are more complex. Not needed here.
- Always check **which repo you're in** before committing: `git rev-parse --show-toplevel`.

---

## 8. Branches (you'll want these from Milestone 2 on)
- `git switch -c feature/m02-functions`: create and switch to a branch (newer than `git checkout -b`).
- `git switch main`: go back.
- `git push -u origin feature/m02-functions`: first push of the branch (**`-u` again**, see section 2).
- Merge via a **Pull Request** on GitHub, or locally with `git switch main` → `git merge feature/m02-functions`.
- `git branch -d <name>` deletes a merged local branch.
- Recommended practice for your portfolio: **one branch + PR per milestone**, even working alone. It shows reviewers how you work.

---

## 9. Syncing: fetch vs pull
- `git fetch` downloads remote changes and updates `origin/*`. **Your files don't change.** It's always safe.
- `git pull` = `fetch` + integrate into your branch (merge by default, or rebase if configured).
- `git config --global pull.rebase true` makes pulls rebase, which keeps the history linear.
- Push rejected with *"Updates were rejected because the remote contains work you do not have"*: `git pull` first, resolve any conflicts, then push.

---

## 10. Undoing things (safest first)
| Situation | Command | Destroys work? |
|---|---|---|
| Unstage a file (keep the changes) | `git restore --staged <file>` | No |
| Throw away uncommitted edits to a file | `git restore <file>` | **Yes**, the edits are gone |
| Fix the **last** commit's message or add a forgotten file (not pushed yet) | `git commit --amend` | No |
| Undo a commit that's **already pushed** | `git revert <hash>` (makes a new commit that reverses it) | No |
| Undo local commits, keeping the changes | `git reset --soft HEAD~1` | No |
| Wipe local commits **and** changes | `git reset --hard <hash>` | **Yes** |
| Park work temporarily | `git stash` / `git stash pop` | No |
| "I lost a commit" | `git reflog` shows every place HEAD has been | Rescue tool |

Rule: **never rewrite (amend/reset/rebase) commits you've already pushed** to a shared branch. Use `revert`. `git push --force` overwrites the remote history; if you ever must, use `--force-with-lease` instead.

---

## 11. Inspecting history
- `git log --oneline --graph --all`: compact visual history
- `git show <hash>`: one commit's changes
- `git blame <file>`: who last changed each line
- `git diff main..feature`: what a branch changes

---

## 12. GitHub-side things worth knowing
- **README.md** at the repo root is shown on the repo page. Give JobTrack a good one (what, why, how to run, screenshots) because recruiters read it.
- **Issues** are a to-do list / bug tracker. You could create one per milestone.
- **Pull Requests** are proposed merges, with review and comments.
- **Actions** are CI. Later: run PHPUnit automatically on every push.
- **Visibility:** public or private can be changed in Settings at any time.
- **SSH vs HTTPS remotes:** HTTPS (`https://github.com/...`) with a credential manager or `gh` is easiest on Windows. SSH (`git@github.com:...`) needs a key added to GitHub.

---

## 13. Interview / self-check questions
1. Working directory vs staging area vs commit: what moves code between them?
2. What does `git push -u` do, and why only the first time?
3. What's `origin`? What's `origin/main`, and how is it different from `main`?
4. `fetch` vs `pull`.
5. `merge` vs `rebase`. When would you avoid rebase?
6. `reset` vs `revert`. Which is safe on pushed commits?
7. A `.env` file with a password was pushed. What do you do?
8. Why doesn't adding a file to `.gitignore` stop it from being tracked?

> My answers:
>
> 1.
