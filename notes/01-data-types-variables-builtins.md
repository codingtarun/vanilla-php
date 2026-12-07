# 01 · Data Types, Variables & Built-in Functions

> Revision notes for core PHP. Behaviour checked on **PHP 8.4.27 (CLI)**.
> Docs: [Types](https://www.php.net/manual/en/language.types.php) · [Variables](https://www.php.net/manual/en/language.variables.php) · [Type juggling](https://www.php.net/manual/en/language.types.type-juggling.php) · [Comparison table](https://www.php.net/manual/en/types.comparisons.php) · [Function reference](https://www.php.net/manual/en/funcref.php)

---

## Part A: Variables

### A1. The basics
- Every variable starts with `$`. A name begins with a letter or `_`, followed by letters, digits or `_`. `$1abc` is invalid; `$_abc` is fine.
- **Variable names are case-sensitive** (`$name` ≠ `$Name`). **Function, class and method names are case-insensitive** (`STRLEN()` works). Constants are case-sensitive.
- PHP is **dynamically typed**: a variable has no fixed type, the *value* does. The same variable can hold an int now and a string later.
- You don't declare variables. The first assignment creates the variable.
- Reading a variable that was never assigned → **Warning: Undefined variable** (since PHP 8.0; it was a Notice before) and the value is `null`.

### A2. Assignment: by value vs by reference
| Kind | Syntax | What happens |
|---|---|---|
| By value (default) | `$b = $a` | `$b` gets a **copy**. Changing `$b` doesn't touch `$a`. |
| By reference | `$b = &$a` | Both names point to the **same slot**. Changing either one changes both. |
| Objects | `$b = $a` (object) | Copies the **object handle**, so both point to the same object. Use `clone` for a real copy. |

- **Arrays are copied by value**, but lazily: PHP uses **copy-on-write**. Assigning a big array is cheap until one side is modified; only then is it actually copied.
- Interview trap: "Are objects passed by reference in PHP?" → **No.** They're passed by value, but the value is a *handle*. Reassigning the parameter inside a function doesn't affect the caller; mutating the object's properties does.
- Gotcha: `foreach ($arr as &$v)` leaves `$v` still referencing the **last element** after the loop. Reuse `$v` in a later loop and you silently overwrite that last element. Always `unset($v)` after a by-reference loop.

### A3. Variable scope
- **Functions don't see outer variables.** No automatic access to globals (unlike JS).
- `global $x;` inside a function imports the global `$x` by reference. Avoid it in real code because it creates hidden dependencies.
- `$GLOBALS['x']`: the superglobal array of globals. Since PHP 8.1 you can't overwrite `$GLOBALS` as a whole, but writing `$GLOBALS['x']` still works.
- `static $count = 0;` inside a function: the variable **keeps its value between calls** (initialised once). Since PHP 8.3 the initialiser can be any expression.
- Closures capture outer vars with `use ($x)` (by value) or `use (&$x)` (by reference). Arrow functions `fn` capture **automatically by value**. Week 1 Friday covers these.

### A4. Variable variables
- `$$name` uses the *value* of `$name` as a variable name. Legal, but almost always a code smell. Use an array instead. Know it exists for interviews.

### A5. Superglobals (available everywhere)
`$_GET`, `$_POST`, `$_REQUEST`, `$_SERVER`, `$_COOKIE`, `$_SESSION`, `$_FILES`, `$_ENV`, `$GLOBALS`.
- `$_REQUEST` merges GET, POST and COOKIE. Avoid it because you can't tell where a value came from.
- **Never trust any of these.** They're user input: validate, then escape on output.

### A6. Constants
| | `const NAME = value;` | `define('NAME', value);` |
|---|---|---|
| When | Compile time | Runtime |
| Where | Top level of a file **or inside a class** | Anywhere, **including inside `if` / functions** |
| Name | Fixed identifier | Can be built dynamically (a string) |
| Namespaced | Yes, follows the current namespace | Global unless you put the namespace in the string |

- Constants have no `$`, can't be reassigned, and can hold scalars, arrays and (8.1+) enum cases / `new` in some contexts.
- Class constants: `const` inside a class, accessed with `ClassName::NAME`. Since 8.3 they can be **typed**.
- **Magic constants** (their value depends on where they're written): `__LINE__`, `__FILE__`, `__DIR__`, `__FUNCTION__`, `__CLASS__`, `__METHOD__`, `__NAMESPACE__`, `__TRAIT__`, plus `ClassName::class`, which gives the fully-qualified class name as a string.
- Useful built-in constants: `PHP_VERSION`, `PHP_EOL`, `PHP_INT_MAX`, `PHP_INT_MIN`, `PHP_INT_SIZE` (8 on 64-bit), `PHP_FLOAT_EPSILON`, `PHP_FLOAT_MAX`, `M_PI`, `E_ALL`.

### A7. Checking whether a variable is set
| Expression | Undefined var | `null` | `""` | `"0"` | `0` | `[]` | `"a"` |
|---|---|---|---|---|---|---|---|
| `isset($x)` | false | **false** | true | true | true | true | true |
| `empty($x)` | true | true | true | **true** | true | true | false |
| `is_null($x)` | true + Warning | true | false | false | false | false | false |

- `isset()` and `empty()` are **language constructs, not functions**. They don't warn on undefined variables or missing array keys.
- `isset()` is false for a key that exists with value `null`. To check that the key exists at all, use `array_key_exists()`.
- `empty("0")` is **true**, a classic bug when validating form input such as a quantity of "0".
- Null coalescing: `$a ?? 'default'` returns `$a` if it's set and not null; no warning. `$a ??= 'default'` assigns only if it's null or unset (7.4+).
- `unset($x)` destroys the variable (or an array key). `(unset)` casting was **removed** in PHP 8.0.

---

## Part B: Data types

PHP has **10 core types**, plus some types that exist only in declarations.

| Group | Types |
|---|---|
| Scalar | `bool`, `int`, `float`, `string` |
| Compound | `array`, `object`, `callable`, `iterable` |
| Special | `null`, `resource` |
| Declaration-only | `mixed`, `void`, `never`, `false`, `true` (8.2), `self`, `static`, `parent` |

Identify a type with `get_debug_type()` (8.0+, modern names such as `float`, `null`, or the class name) or the older `gettype()` (legacy names such as `double`, `NULL`). Prefer `get_debug_type()`.

### B1. `bool`
Literals `true` / `false` (case-insensitive, but write them lowercase).

**The falsy list. Memorise it; everything else is truthy:**
`false`, `0`, `0.0`, `-0.0`, `""`, `"0"`, `[]` (empty array), `null`, and an empty SimpleXML element.

Truthy surprises (verified): `"0.0"` → **true**, `" "` → **true**, `"false"` → **true**, `[0]` → **true**, every object → true.

### B2. `int`
- 64-bit signed on 64-bit systems: `PHP_INT_MIN` … `PHP_INT_MAX` (≈ ±9.22 × 10¹⁸). `PHP_INT_SIZE` = 8.
- Literals: decimal `255`, hex `0xFF`, octal `0o377` (8.1+, explicit) or legacy `0377`, binary `0b11111111`. Underscore separators for readability: `1_000_000` (7.4+).
- **Overflow doesn't wrap:** `PHP_INT_MAX + 1` silently becomes a **float** (`9.2233720368547758E+18`), losing precision.
- Division:
  - `/` returns an **int only if it divides exactly**, otherwise a float: `6/2` → `int(3)`, `7/2` → `float(3.5)`.
  - `intdiv(7, 2)` → `3` (integer division, truncates toward zero).
  - `%` works on ints, and **the result takes the sign of the left operand**: `-7 % 3` → `-1`, `7 % -3` → `1`.
  - `fmod()` is the float modulo: `fmod(7.5, 2)` → `1.5`.
  - Division or modulo by zero throws **`DivisionByZeroError`** (PHP 8). In PHP 7 it was a warning.

### B3. `float` (a.k.a. double)
- IEEE-754 double precision: about 15–17 significant digits.
- **`0.1 + 0.2 == 0.3` is false** (it's `0.30000000000000004`). Never compare floats with `==`; compare `abs($a - $b) < PHP_FLOAT_EPSILON` (or a tolerance that fits your domain).
- **Never store money as float.** Use integer minor units (cents/paise) or arbitrary precision: the `bcmath` functions, or the **`BcMath\Number` class (new in 8.4, available on your install)**.
- Special values: `INF`, `-INF`, `NAN`. Check with `is_nan()`, `is_infinite()`, `is_finite()`. `NAN` is not equal to anything, including itself.
- Casting a float to int **truncates** toward zero: `(int) 12.9` → `12`, `(int) -12.9` → `-12`.

### B4. `string`
A string is a **sequence of bytes**, not characters. No built-in encoding awareness.

| Syntax | Variables interpolated? | Escapes like `\n` work? |
|---|---|---|
| Single quotes `'...'` | No | Only `\'` and `\\` |
| Double quotes `"..."` | Yes | Yes (`\n \t \$ \" \\ \u{1F600}`) |
| Heredoc `<<<EOT` | Yes | Yes |
| Nowdoc `<<<'EOT'` | No | No |

- Interpolation forms: simple `"$name"`, `"$arr[key]"`, `"$obj->prop"`. Complex (curly) `"{$arr['key']}"`, `"{$obj->a->b}"`, `"{$obj->method()}"`.
  - The `"${var}"` form is **deprecated since 8.2**. Use `"{$var}"`.
- Heredoc/nowdoc: since 7.3 the closing marker can be indented, and that indentation is stripped from every line.
- Concatenation: `.` and `.=`. (`+` is **not** concatenation; it does numeric addition.)
- String offsets: `$s[0]` gives the first byte; **negative offsets** work, so `$s[-1]` is the last byte. `{}` offset syntax was removed in 8.0.
- **Bytes vs characters:** `strlen("héllo")` → **6**, `mb_strlen("héllo")` → **5**. Use `mb_*` functions for any user-facing text (names, Hindi, emoji).

### B5. `null`
- The only value of type `null`. A variable is `null` if it was assigned `null`, never assigned, or `unset()`.
- Nullable type in declarations: `?int`, which is the same as `int|null`.

### B6. `array`
PHP's array is an **ordered hash map**. The same structure works as a list, a dictionary, a stack, a queue and a set. **This is your hash table for DSA.**

- Literal `[...]` (or legacy `array(...)`). Keys are **only int or string**.
- **Key casting rules (verified):**
  | Key you write | Stored as |
  |---|---|
  | `"8"` (canonical decimal string) | int `8` |
  | `"08"`, `"8.0"`, `" 8"` | stays a string |
  | `true` / `false` | `1` / `0` |
  | `null` | `""` |
  | `1.7` (float) | `1` (truncated; **deprecated since 8.1** when it has a fractional part) |
  Because of this, `[1 => 'a', "1" => 'b', true => 'c']` has **one** element.
- Appending with `$a[] = x` uses the next key: the **largest int key so far + 1**.
- Copied by value (copy-on-write, see A2).
- `array_is_list()` (8.1) checks whether keys are exactly `0, 1, 2, …` in order.
- Destructuring: `[$a, $b] = $pair;`, keyed `['id' => $id] = $row;`, skipping `[, $second] = ...`, swapping `[$a, $b] = [$b, $a];`.
- Spread: `[...$a, ...$b]` works, **including string keys since 8.1** (later keys win, like `array_merge`).
- **Complexity (big for DSA):**
  - `isset($map[$key])` / `array_key_exists()` → **O(1)** average
  - `in_array()` / `array_search()` → **O(n)** (linear scan)
  - So "have I seen this value?" means **store the values as keys** (or use `array_flip()`), not `in_array` in a loop.

### B7. `object`
- An instance of a class. The generic empty class is `stdClass`.
- `(object) ['a' => 1]` gives a `stdClass` with property `a`. `(array) $obj` gives an array of its properties.
- Assignment and parameter passing copy the **handle** (see A2). `clone` makes a shallow copy.
- OOP has its own topic later.

### B8. `callable`, `iterable`, `resource`
- `callable`: anything you can call: a closure, a function-name string `'strlen'`, `[$obj, 'method']`, `[Class::class, 'staticMethod']`, an invokable object, or a first-class callable `strlen(...)` (8.1).
- `iterable`: `array|Traversable` (it's literally an alias for that union since 8.2). Accepts arrays and generators/iterators.
- `resource`: a handle to something external (a file, a stream). PHP 8 converted many of them to real objects (`CurlHandle`, `GdImage`, `PDO` was always an object). `fopen()` still returns a resource.

### B9. Declaration-only types (preview of tomorrow's type-system topic)
`mixed` (anything, including null) · `void` (returns nothing) · `never` (never returns: always throws or exits) · `false` / `true` as standalone or union types · `self` / `static` / `parent`.
Union `int|string`, intersection `A&B` (8.1), DNF `(A&B)|null` (8.2).

---

## Part C: Type juggling, casting and comparison

### C1. Explicit casts
`(int)` / `(integer)`, `(float)` / `(double)`, `(string)`, `(bool)` / `(boolean)`, `(array)`, `(object)`. `(unset)` was removed in 8.0.

| Expression | Result | Why |
|---|---|---|
| `(int) "12abc"` | `12` | Reads the leading digits |
| `(int) "abc"` | `0` | No leading digits |
| `(int) "1e3"` | `1000` | Numeric strings include exponent notation (7.1+) |
| `(int) 12.9` | `12` | Truncates; doesn't round |
| `(bool) "0"` | `false` | Falsy list |
| `(bool) "0.0"` | `true` | Not on the falsy list |
| `(string) false` | `""` | Empty string, **not** `"0"` |
| `(string) true` | `"1"` | |
| `(array) "x"` | `[0 => "x"]` | A scalar is wrapped |
| `(array) null` | `[]` | |

Function equivalents: `intval($v, $base)` (supports bases such as 16 or 2), `floatval()`, `strval()`, `boolval()`, `settype($var, 'int')` (changes the variable in place).

### C2. Numeric strings (PHP 8 "saner numeric strings")
- **Numeric string:** optional surrounding whitespace plus a valid int/float, e.g. `"42"`, `" 42"`, `"42 "` (trailing whitespace allowed since 8.0), `"1.5e3"`.
- **Leading-numeric string:** starts numeric, then has junk, e.g. `"5 apples"`. In arithmetic it uses the leading number **with a Warning** (`"5 apples" + 1` → `6` + Warning).
- **Non-numeric string:** `"abc"`. In arithmetic, **on your PHP 8.4.27, `"abc" + 1` throws `TypeError: Unsupported operand types: string + int`** (older PHP 8 releases gave a warning and treated it as 0).
- `is_numeric()`: true for `"1e3"`, `" 1"`, `"1 "`; **false for hex `"0x1A"`**.

### C3. `==` (loose) vs `===` (strict)
- `===` is true only if **same type and same value**. No juggling.
- `==` converts types first. **The PHP 8 change you must know:** comparing a number with a **non-numeric string** now compares them **as strings**, so `0 == "foo"` is **false** (it was **true** in PHP 7). Number vs *numeric* string still compares as numbers.

| Expression (PHP 8) | Result | Note |
|---|---|---|
| `0 == "foo"` | false | PHP 7 said true |
| `"1" == "01"` | **true** | Two numeric strings compare numerically |
| `"10" == "1e1"` | **true** | Same: 10 == 10 |
| `100 == "1e2"` | true | |
| `null == false` | true | Both falsy |
| `"" == null` | true | |
| `" 1" == 1`, `"1 " == 1` | true | Whitespace allowed |
| `"abc" == 0` | false | PHP 8 change |

Rule for real code: **always use `===` / `!==`** unless you can explain why you need loose comparison.

### C4. Spaceship `<=>` and ordering
- `$a <=> $b` returns `-1`, `0` or `1`. Exactly what `usort()` callbacks need.
- Arrays compare element by element: `[1,2,3] <=> [1,2,4]` → `-1`.
- String comparison is **byte-wise**: `"Z" < "a"` is **true** (uppercase sorts before lowercase in ASCII).
- `"10" < "9"` → **false** (both numeric, so compared as numbers). `"10" < "9a"` → **true** (`"9a"` is non-numeric, so compared as strings and `"1"` < `"9"`).
- `max("apple", 10)` → `"apple"`. Mixed comparisons are confusing, so don't mix types.

### C5. Strictness preview
`declare(strict_types=1);` at the top of a file makes **function calls made from that file** reject juggling for scalar parameters (only `int` → `float` widening is allowed). Full detail in the type-system topic.

---

## Part D: Output and debugging constructs

| Tool | What it is | Use for |
|---|---|---|
| `echo a, b` | Language construct, no return value, takes several args | Normal output |
| `print a` | Construct, takes one arg, **returns 1** (so it can be used in an expression) | Rarely needed |
| `printf()` / `sprintf()` | Formatted output / formatted string | `%d %s %f %.2f %05d %x %b %%` and padding |
| `print_r($v)` | Human-readable view of arrays/objects. Pass `true` as the 2nd arg to get a string back | Quick look |
| `var_dump($v)` | **Types and lengths** included. Shows the difference between `"1"` and `1` | Real debugging |
| `var_export($v)` | Outputs **valid PHP code** that recreates the value | Generating config, test fixtures |
| `debug_zval_refcount` / `xdebug` | Advanced | Later |

`print_r(false)` and `print_r(null)` both print **nothing**, so you can't tell them apart. That's why `var_dump` is the debugging tool.

---

## Part E: Built-in functions you must know

> Naming gotchas you'll be asked about: PHP's standard library is **inconsistent**. `str_replace` vs `strpos` (underscore or not), and **needle/haystack order** differs: `in_array($needle, $haystack)` but `strpos($haystack, $needle)`. Look it up rather than guessing; IDE hints help.

### E1. Strings
| Function | Purpose | Gotcha |
|---|---|---|
| `strlen($s)` | Length in **bytes** | Use `mb_strlen` for characters |
| `mb_strlen`, `mb_substr`, `mb_strtolower`, `mb_strtoupper` | Unicode-safe versions | Default encoding is UTF-8 |
| `mb_str_pad` (8.3), `mb_trim` / `mb_ltrim` / `mb_rtrim` (8.4), `mb_ucfirst` / `mb_lcfirst` (8.4) | Newer multibyte helpers | All available on your 8.4 install |
| `str_contains`, `str_starts_with`, `str_ends_with` (8.0) | Substring checks returning **bool** | Prefer these to `strpos` for yes/no checks |
| `strpos`, `stripos`, `strrpos` | **Position** of a substring, or `false` | **Returns `0` when the match is at the start.** Always compare `=== false` |
| `substr($s, $start, $len)` | Slice | Negative start/length count from the end |
| `str_replace($search, $replace, $subject)` | Replace all | Arrays allowed for each arg; `str_ireplace` ignores case |
| `trim`, `ltrim`, `rtrim` | Strip whitespace (or the chars you list) | The char list is a set, not a substring |
| `explode($sep, $s, $limit)` / `implode($glue, $arr)` | Split / join | `explode` with an empty separator throws `ValueError` |
| `str_split($s, $n)` | Into chunks of n bytes | Use `mb_str_split` for characters |
| `strtolower`, `strtoupper`, `ucfirst`, `lcfirst`, `ucwords` | Case | Byte-based since 8.2 (locale-insensitive) |
| `str_pad($s, $len, $pad, STR_PAD_LEFT)` | Pad | Zero-padding IDs |
| `str_repeat`, `strrev` | Repeat / reverse | `strrev` breaks multibyte text |
| `sprintf`, `printf`, `number_format($n, 2)` | Formatting | `number_format` returns a string |
| `strcmp`, `strcasecmp`, `strncmp`, `strnatcmp` | Compare, returns <0, 0 or >0 | `strnatcmp` sorts "img2" before "img10" |
| `nl2br`, `wordwrap`, `strip_tags` | Text helpers | `strip_tags` is **not** XSS protection |
| `htmlspecialchars($s)` | **Escape for HTML output** | Your main XSS defence; escape on output, always |
| `preg_match`, `preg_match_all`, `preg_replace`, `preg_split` | Regex (PCRE) | `preg_match` returns `1`, `0` or `false` |
| `similar_text`, `levenshtein`, `soundex`, `metaphone` | Fuzzy matching | |
| `ord`, `chr` | Byte ↔ code | Handy in DSA (character counting) |
| `count_chars`, `substr_count` | Counting | |

### E2. Math
| Function | Notes |
|---|---|
| `abs`, `ceil`, `floor` | `ceil` / `floor` **return float** |
| `round($n, $precision)` | Half away from zero by default: `round(2.5)` → `3`, `round(-2.5)` → `-3`. 8.4 adds the `RoundingMode` enum (e.g. half-even) |
| `intdiv`, `%`, `fmod` | See B2 |
| `**` / `pow` | Power |
| `sqrt`, `max`, `min`, `array_sum`, `array_product` | `max` / `min` accept several args or one array |
| `random_int($min, $max)` | **Cryptographically secure.** Use it for tokens, OTPs, shuffling anything security-related |
| `rand`, `mt_rand` | Fast and predictable. **Never for security** |
| `number_format`, `base_convert`, `bindec`, `decbin`, `hexdec`, `dechex` | Formatting and base conversion |
| `is_nan`, `is_infinite`, `is_finite` | Special floats |

### E3. Arrays (the most-used family; also your DSA toolkit)
**Inspect and search**
| Function | Notes |
|---|---|
| `count($a)` | O(1) |
| `in_array($needle, $a, true)` | O(n). **Pass `true` for strict mode.** Without it, `in_array("1e1", ["10"])` → true |
| `array_search($needle, $a, true)` | Returns the **key** or `false`. The key can be `0`, so compare `=== false` |
| `array_key_exists($k, $a)` vs `isset($a[$k])` | Both O(1). `isset` is false when the value is `null`; `array_key_exists` isn't |
| `array_keys`, `array_values` | `array_keys($a, $value)` finds all keys holding a value |
| `array_key_first`, `array_key_last` (7.3) | Without moving the internal pointer |
| `array_find`, `array_find_key`, `array_any`, `array_all` (**8.4**) | Search with a callback |
| `array_is_list` (8.1) | |

**Add and remove**
| Function | Notes |
|---|---|
| `array_push` / `array_pop` | Stack at the end. O(1) |
| `array_unshift` / `array_shift` | At the front. **O(n)**, it reindexes. For a real queue use `SplQueue` |
| `unset($a[$k])` | Removes the key **without reindexing**, so holes remain. `array_values()` reindexes |
| `array_splice` | Remove/insert in the middle (modifies in place) |
| `array_slice` | Returns a piece (doesn't modify). Pass `preserve_keys` to keep keys |

**Combine and transform**
| Function | Notes |
|---|---|
| `array_merge($a, $b)` | **Int keys are renumbered** and appended; **string keys: later wins** |
| `$a + $b` (union) | **Keys from `$a` win**; only missing keys are added from `$b`. `[1,2] + [5,6,7]` → `[1,2,7]` |
| `array_combine($keys, $values)` | Two lists into a map |
| `array_flip` | Values become keys. Turns a list into an O(1) lookup set |
| `array_fill`, `array_fill_keys`, `range($start, $end, $step)` | Builders. `range` also works on letters |
| `array_unique` | Dedupe (keeps the first key) |
| `array_count_values` | Frequency map of values. **A hashing shortcut for DSA** |
| `array_column($rows, 'col', 'keyCol')` | Pluck a column from rows; optionally key by another column |
| `array_chunk`, `array_pad`, `array_reverse` | |
| `array_diff`, `array_diff_key`, `array_intersect`, `array_intersect_key` | Set operations (by value or by key) |
| `array_map`, `array_filter`, `array_reduce`, `array_walk` | Covered on Week 1 Friday. Note: `array_filter` **keeps the original keys** |
| `compact('a', 'b')` / `extract($arr)` | Variables ↔ array. Avoid `extract` on user input |

**Sorting: all of these sort *in place* and return `true`, not the sorted array**
| Function | Sorts by | Keeps key association? |
|---|---|---|
| `sort` / `rsort` | value | No (reindexes) |
| `asort` / `arsort` | value | **Yes** |
| `ksort` / `krsort` | key | Yes |
| `usort` / `uasort` / `uksort` | your comparator (use `<=>`) | `uasort` / `uksort` yes, `usort` no |
| `natsort`, `natcasesort` | "natural" order | Yes |
| `shuffle` | random | No |
Sorting has been **stable since PHP 8.0** (equal elements keep their relative order).
Classic bug: `$sorted = sort($arr);` leaves `$sorted` as `true`.

### E4. Type and variable functions
`gettype`, `get_debug_type`, `is_int`, `is_float`, `is_string`, `is_bool`, `is_array`, `is_object`, `is_null`, `is_numeric`, `is_callable`, `is_iterable`, `is_countable`, `is_scalar`, `settype`, `intval` / `floatval` / `strval` / `boolval`, `isset`, `empty`, `unset`.
`filter_var($v, FILTER_VALIDATE_INT)` / `FILTER_VALIDATE_EMAIL` / `FILTER_VALIDATE_BOOL` (with `FILTER_NULL_ON_FAILURE`) is the proper way to **validate** user input that arrives as strings.

### E5. Date and time (brief; deeper later)
`time()` (Unix timestamp), `date('Y-m-d H:i:s')`, `strtotime('+1 day')`, `mktime()`, `checkdate()`.
In real code prefer **`DateTimeImmutable`**, which doesn't mutate when you add an interval. `DateTime` does, and that's a classic bug. Set the timezone (`date_default_timezone_set` or `php.ini`).

---

## Part F: Gotchas checklist (quick revision)
1. `strpos()` returns `0` for a match at the start. Use `=== false` (or `str_contains`).
2. `empty("0")` is true.
3. `isset()` is false for a null value. Use `array_key_exists` when null is meaningful.
4. `"0.0"`, `" "` and `"false"` are truthy.
5. `0.1 + 0.2 !== 0.3`. Don't use floats for money.
6. `PHP_INT_MAX + 1` silently becomes a float.
7. `-7 % 3 === -1` (sign follows the left operand).
8. `"1" == "01"` and `"10" == "1e1"` are true. Use `===`.
9. Array keys `"8"` and `8` are the same key; `"08"` is different.
10. `sort()` returns `true`, not the array.
11. `array_merge` renumbers int keys; `+` keeps the left side's keys.
12. `array_filter` keeps keys, leaving holes. `array_values()` if you need a list.
13. `in_array` is O(n) and loose by default. Pass `true`, or use keys and `isset`.
14. `strlen` counts bytes. Use `mb_*` for text.
15. After `foreach ($a as &$v)`, `unset($v)`.
16. `print_r(false)` prints nothing. Debug with `var_dump`.
17. `rand()` isn't secure. Use `random_int()`.

---

## Part G: Interview questions (answer out loud, then write short answers below)
1. What are PHP's data types? Which are scalar?
2. `==` vs `===`. What changed in PHP 8 for comparisons between strings and numbers?
3. List every falsy value in PHP.
4. `isset` vs `empty` vs `is_null` vs `array_key_exists`.
5. Are objects passed by reference in PHP? Explain handles and `clone`.
6. What is copy-on-write?
7. `const` vs `define`.
8. Single vs double quotes; heredoc vs nowdoc.
9. Why is `0.1 + 0.2 != 0.3`, and how do you handle money?
10. `array_merge` vs `+` on arrays.
11. `echo` vs `print` vs `print_r` vs `var_dump` vs `var_export`.
12. Why does `strlen("héllo")` return 6?
13. `sort` vs `asort` vs `ksort` vs `usort`.
14. What's the time complexity of `in_array` vs `isset($arr[$key])`, and why does it matter?
15. What does a `static` variable inside a function do?

> My answers:
>
> 1.
> 2.

---

## Part H: Your practice tasks (write the code yourself, then send it for review)
Create `apps/vanilla-php/01-basics/` and make one file per task. Before running each line, **write your prediction in a comment**, then run it with `php file.php` and note where you were wrong.

1. **`types.php`**: create one variable of each scalar type plus an array, null and an object. Print each with `var_dump` and `get_debug_type`. Try every cast from table C1 and check the results.
2. **`truthy.php`**: loop over a list of tricky values (`0`, `"0"`, `"0.0"`, `""`, `" "`, `[]`, `[0]`, `null`, `"false"`, `0.0`) and print a table with `isset`, `empty`, `(bool)` and `is_null` for each one.
3. **`compare.php`**: reproduce the C3 table yourself with both `==` and `===`.
4. **`scope.php`**: show local vs global scope, the `global` keyword, a `static` counter, by-value vs by-reference assignment, and the `foreach` by-reference bug (then fix it).
5. **`strings.php`**: given a full name with extra spaces and mixed case (include a non-English name), produce a trimmed, title-cased version, initials, a character count (bytes vs chars), a check for whether it contains a given word, and a username slug.
6. **`arrays.php`**: given a list of student rows (name, city, marks), produce: the names column, a city → count frequency map, the rows sorted by marks descending (keep stability in mind), the top 3, the average marks, and rows grouped by city. Use built-ins, not hand loops, where one exists.
7. **`money.php`**: show why floats fail for money (sum 0.1 ten times), then do the same sum correctly with integer paise and with `BcMath\Number`.
8. **DSA (Arrays and hashing)**: *Contains Duplicate*, then *Valid Anagram*. For each, do it once with a nested loop / `in_array` and once with keys plus `isset` (or `array_count_values`). Write the Big-O of each in a comment.
