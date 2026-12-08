# 02 · Operators & Control Flow

> Revision notes for core PHP. Behaviour checked on **PHP 8.4.27 (CLI)**.
> Used in: **JobTrack Milestone 1** (CLI report).
> Docs: [Operators](https://www.php.net/manual/en/language.operators.php) · [Operator precedence](https://www.php.net/manual/en/language.operators.precedence.php) · [Control structures](https://www.php.net/manual/en/language.control-structures.php) · [match](https://www.php.net/manual/en/control-structures.match.php)

---

## Part A: Operators

### A1. Arithmetic
`+  -  *  /  %  **` and unary `-` / `+`.

| Expression | Result | Note |
|---|---|---|
| `10 / 4` | `float(2.5)` | `/` returns an int only when it divides exactly |
| `10 % 3` | `1` | `%` converts operands to **int** first. Use `fmod()` for floats |
| `-7 % 3` | `-1` | Sign follows the **left** operand |
| `2 ** 3 ** 2` | `512` | `**` is **right-associative**: `2 ** (3 ** 2)` |
| `-2 ** 2` | `-4` | `**` binds tighter than unary minus: `-(2 ** 2)` |
| `2 ** -1` | `float(0.5)` | |
| `1 + 1.0` | `float(2)` | int + float gives a float |
| `"5" + "5"` | `int(10)` | `+` is always numeric |
| `"5" . "5"` | `"55"` | `.` is always string |

Division or modulo by zero throws `DivisionByZeroError`.

### A2. Assignment
- `=` assigns and the expression **returns the assigned value**. That's why `while (($line = fgets($fh)) !== false)` works.
- Combined: `+=  -=  *=  /=  %=  **=  .=  ??=` and bitwise `&=  |=  ^=  <<=  >>=`.
- `=&` assigns by reference (see note 01, A2).
- Classic bug: `if ($x = 5)` assigns (and is always truthy) instead of comparing. Some teams write "Yoda conditions" (`5 === $x`) to make this a syntax error; with `===` it's rarely needed.

### A3. Increment / decrement
- `++$i` (pre): increments, then returns the **new** value. `$i++` (post): returns the **old** value, then increments.
- Don't mix them in one expression. `$i++ + ++$i` with `$i = 5` gives `12`, which is legal but unreadable.
- On strings, Perl-style: `"a"++` → `"b"`, `"z"++` → `"aa"`, `"A9"++` → `"B0"`. Since 8.3, incrementing non-alphanumeric strings is deprecated, and `str_increment()` / `str_decrement()` exist. Avoid relying on it.
- `null++` → `1`, but `null--` stays `null`. A known oddity.

### A4. Comparison
| Operator | Meaning |
|---|---|
| `==` / `!=` (also `<>`) | Loose equal / not equal, **after type juggling** |
| `===` / `!==` | Identical: same type **and** value |
| `<  >  <=  >=` | Ordering (with juggling rules, see note 01 C3/C4) |
| `<=>` | Spaceship: `-1`, `0` or `1`. `7 <=> 3` → `1` |

- Arrays: `==` means same key/value pairs; `===` also requires the **same order and same types**.
- Objects: `==` means same class and equal properties; `===` means the **same instance**.
- Default rule: **use `===`**.

### A5. Logical
| Operator | Note |
|---|---|
| `&&`, `||`, `!` | Normal ones. Use these |
| `and`, `or`, `xor` | **Lower precedence than `=`**: `$x = true and false;` leaves `$x === true`, because it's parsed as `($x = true) and false` |
| `xor` | True if exactly one side is true. There's no symbol version |

- **Short-circuit:** `&&` stops at the first falsy operand, `||` stops at the first truthy one. You can use this for guards: `isset($a['k']) && $a['k'] > 0` never warns.
- The result is always a **bool** (unlike JS, where `||` returns an operand).

### A6. Null coalescing, Elvis and ternary
| Operator | Returns the right side when the left is… | Warning on undefined? |
|---|---|---|
| `$a ?? $b` (null coalescing) | `null` or **unset** | No |
| `$a ?: $b` (Elvis / short ternary) | **falsy** (`0`, `""`, `"0"`, `[]`, …) | **Yes**, if undefined |
| `$c ? $a : $b` (ternary) | `$c` falsy | |

- Verified: `0 ?: 'zero'` → `'zero'`, but `0 ?? 'zero'` → `0`. Pick the one whose meaning you want: "missing" (`??`) or "empty" (`?:`).
- `??` chains: `$_GET['a'] ?? $_GET['b'] ?? 'default'`.
- **Nested ternaries without parentheses are a fatal error** in PHP 8: `1 ? 2 : 3 ? 4 : 5` won't compile. Add parentheses, or better, use `match`.

### A7. Nullsafe `?->` (8.0)
- `$a?->b` evaluates to `null` instead of erroring when `$a` is null, and **short-circuits the rest of the chain**.
- It works for reading only, not for writing (`$a?->b = 1` is a compile error).
- More useful with objects (note 07); know it now.

### A8. String operators
`.` concatenates, `.=` appends.
**Precedence change in PHP 8:** `+` / `-` now bind **tighter** than `.`. `"Sum: " . 1 + 2` → `"Sum: 3"` (PHP 7 produced `"Sum: 1"` + 2, which gave a warning and `2`). Still, add parentheses for readability.

### A9. Array operators
| Operator | Meaning |
|---|---|
| `$a + $b` | Union. **Left keys win**; only missing keys are added from `$b` |
| `$a == $b` | Same key/value pairs (any order, loose) |
| `$a === $b` | Same pairs, **same order**, same types |
| `...$a` | Spread inside an array literal or a function call |

### A10. Bitwise (rare in web code, sometimes in interviews and for flags)
`&` AND, `|` OR, `^` XOR, `~` NOT, `<<` shift left, `>>` shift right.
`6 & 3` → `2`, `0b101 | 0b010` → `7`, `1 << 3` → `8`, `~0` → `-1`.
Real-world use: combining flags, as in `json_encode($x, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)` and `error_reporting(E_ALL & ~E_DEPRECATED)`.

### A11. Other operators
- `instanceof`: is this object of a class/interface? (note 07)
- `@`: error suppression. **Avoid it**; it hides real bugs and is slow. Since PHP 8 it no longer silences fatal errors.
- Backticks `` `ls` ``: run a shell command. Avoid; it's a security risk.
- `clone`, `new`, `print`: covered elsewhere.

### A12. Precedence: the short version
From high to low (simplified):
`clone new` → `**` → `++ -- ~ (casts) @` → `instanceof` → `!` → `* / %` → `+ -` → `<< >>` → `.` → `< <= > >=` → `== != === !== <> <=>` → `&` → `^` → `|` → `&&` → `||` → `??` → `? :` → `= += …` → `yield` → `print` → `and` → `xor` → `or`

Practical rules:
1. When in doubt, **add parentheses**. Readers don't memorise this table either.
2. Never use `and` / `or` for logic; that's where precedence bites.
3. `??` is lower than most operators: `$a ?? $b + 1` means `$a ?? ($b + 1)`.

---

## Part B: Control flow

### B1. `if` / `elseif` / `else`
- `elseif` (one word) and `else if` (two words) behave the same with braces. With the **colon syntax** only `elseif` works.
- The condition is converted to bool, so the falsy rules from note 01 B1 apply. Prefer explicit conditions: `if ($count > 0)` rather than `if ($count)`, and `if ($name !== '')` rather than `if ($name)` (because `"0"` is falsy).
- **Guard clauses / early return:** handle the bad cases first and exit, so the happy path isn't nested 4 levels deep. Reviewers love this.

### B2. `switch`
- Compares with **loose `==`** (verified: `switch ("1")` matches `case 1:` first).
- **Falls through** unless you `break`. Forgetting `break` is a classic bug; an intentional fall-through deserves a comment.
- Several cases can share one body by stacking `case` labels.
- `default` can appear anywhere but is conventionally last.
- Inside a loop, `continue` within a `switch` acts like `break` and PHP warns you. Use `continue 2` to continue the **outer loop**.

### B3. `match` (8.0): prefer it over `switch` for mapping values
| | `switch` | `match` |
|---|---|---|
| Comparison | Loose `==` | **Strict `===`** (verified: `match("1")` picks the `"1"` arm, not `1`) |
| Is it an expression? | No, it's a statement | **Yes**, it returns a value you can assign or return |
| Fall-through | Yes, needs `break` | **Never** |
| Several values per arm | Stacked `case` labels | Comma list in one arm |
| No match | Silently does nothing | **Throws `UnhandledMatchError`** |
| Arm body | Any statements | **A single expression** |

- The `match (true)` pattern replaces `if/elseif` chains of ranges: each arm is a condition, and the first arm that evaluates to `true` wins. Great for "salary bands" or "days-ago → label".
- Add a `default` arm when "anything else" is valid. Leave it out when an unknown value **should** blow up (e.g. an unknown status). The exception tells you about bad data instead of hiding it.

### B4. Loops
| Loop | Use when | Note |
|---|---|---|
| `foreach ($arr as $value)` / `foreach ($arr as $key => $value)` | Iterating arrays/iterables. **The default choice** | Works on a **copy** of the value. Use `&$value` to modify in place (then `unset($value)`!) |
| `for (init; condition; step)` | You need an index or a counted loop | Don't call `count()` in the condition on every pass: compute it once in the init |
| `while (cond)` | Unknown number of iterations; the condition is checked **first** | Reading lines, consuming a queue |
| `do { } while (cond);` | Must run **at least once** | Retry loops, menus |

- `foreach` with destructuring: `foreach ($rows as ['company' => $c, 'status' => $s])` pulls the keys out directly.
- Modifying an array while iterating over it with `foreach`: by value, you iterate the original copy, so changes don't affect the loop.
- `foreach` works on **objects** too (it iterates public properties), and on generators/iterators (later).
- Big-O awareness: a loop inside a loop over the same data is O(n²). With 8 rows that's fine; the habit matters for DSA.

### B5. `break` and `continue`
- `break` exits the loop or `switch`. `break 2` exits two nesting levels.
- `continue` skips to the next iteration. `continue 2` continues the outer loop.
- **Filtering pattern:** `if (not interesting) { continue; }` at the top of a loop body keeps the rest flat (a guard clause for loops).

### B6. Alternative (colon) syntax for templates
`if (...): … elseif (...): … else: … endif;`, and likewise `foreach … endforeach;`, `for … endfor;`, `while … endwhile;`, `switch … endswitch;`.
- Used **inside HTML templates** (Milestone 4) because `endforeach;` is easier to match than a lone `}` among HTML tags.
- In plain PHP logic files, use braces (PSR-12).

### B7. `include` / `require`
| | Missing file → | Typical use |
|---|---|---|
| `include` | Warning, script continues | Optional partials |
| `require` | **Fatal error**, script stops | Files the app can't run without |
| `include_once` / `require_once` | Same as above, but skips a file already loaded | Function/class files (before Composer autoloading) |

- The included file **shares the scope** of the line that includes it (inside a function, it sees that function's locals).
- An included file can `return` a value, e.g. a config file that `return`s an array.
- Paths: build them from `__DIR__` (`__DIR__ . '/config.php'`) so they don't depend on the current working directory.
- **Never** include a path built from user input. That's Local File Inclusion, a real vulnerability.

### B8. Exiting
- `exit` / `die` (aliases) stop the script, optionally with a message string or an **exit code int** (`0` means success; anything else means error, which matters for CLI scripts and CI). In 8.4 `exit` behaves like a real function.
- `return` at the top level of a file stops **that file** only.

### B9. `declare`
`declare(strict_types=1);` must be the **very first statement** in the file. Covered properly in note 03.

---

## Part C: Formatting output for the CLI (needed for Milestone 1)
- `printf` / `sprintf` format spec: `%[argnum$][flags][width][.precision]specifier`
  - specifiers: `s` string, `d` int, `f` float, `F` non-locale float, `e` scientific, `x` hex, `b` binary, `%` a literal percent
  - flags: `-` left-align (default is right), `0` zero-pad, `+` always show sign, `'*` pad with the char `*`
  - `%-20s` = left-aligned in 20 columns, `%8.1f` = right-aligned, 8 wide, 1 decimal, `%05d` = zero-padded to 5
- `str_pad()` / `printf` widths count **bytes**. A name with `é` (2 bytes) will push its column out by one. Fix it with `mb_str_pad()` (8.3+) or by measuring with `mb_strwidth()` / `mb_strlen()` and padding yourself.
- `number_format($n)` gives `1,200,000` (international grouping). Indian grouping (`12,00,000`) isn't built into `number_format`. Either write the grouping logic yourself (a good exercise) or use `NumberFormatter` from the `intl` extension with the `en_IN` locale, if `intl` is enabled.
- `str_repeat('-', 60)` for separator lines. `PHP_EOL` for newlines in CLI output.
- Dates: `date('Y-m-d')` for today. "Days since" means turning both dates into something you can subtract: timestamps via `strtotime()` (then divide by 86400), or `DateTimeImmutable` + `->diff()` + `->days` (more correct across DST). Look up `DateInterval::$days`.

---

## Part D: Gotchas checklist
1. `$x = true and false;` leaves `$x === true`. Use `&&`.
2. `0 ?? 'x'` → `0`, but `0 ?: 'x'` → `'x'`.
3. Nested unparenthesised ternary is a fatal error. Use `match`.
4. `switch` is loose and falls through; `match` is strict, returns a value and throws on no match.
5. `continue` inside a `switch` inside a loop acts like `break`. Use `continue 2`.
6. `foreach ($a as &$v)` then forgetting `unset($v)`.
7. `-2 ** 2 === -4`, and `**` is right-associative.
8. `%` truncates floats to int. Use `fmod`.
9. `if ($x = 5)` assigns.
10. `printf` / `str_pad` widths are in bytes, not characters.
11. `@` hides bugs. Don't use it.
12. Use `require` with `__DIR__` paths, and never include user-controlled paths.

---

## Part E: Interview questions
1. `==` vs `===` for arrays and for objects.
2. `??` vs `?:`. When does each return the right side?
3. `switch` vs `match`: list four differences.
4. Why does `$x = true and false;` give `true`?
5. `include` vs `require` vs `require_once`.
6. Pre-increment vs post-increment.
7. What does `break 2` do? And `continue` inside a `switch`?
8. When would you use `do…while`?
9. What does the nullsafe operator do, and can you assign through it?
10. What changed about `.` and `+` precedence in PHP 8?

> My answers:
>
> 1.

---

## Part F: Practice (outside the project, optional warm-ups)
1. FizzBuzz with `match (true)`, no `if`.
2. Print a multiplication table (1–10) with aligned columns using `printf` widths.
3. Number guessing with a `do…while` and `random_int` (read input with `readline()`).
4. Given a mark (0–100), return a grade with `match (true)`, and make out-of-range input throw.
5. Loop over a 2D array (rows of tasks) with nested `foreach`, and use `continue` and `break 2` to stop at the first "blocked" task.

Then do **JobTrack Milestone 1** (see `../../PROJECT.md`).
