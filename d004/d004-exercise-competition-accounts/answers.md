# Add accounts to the competition board: my answers

One to three sentences for each answer is enough.

## 1. Look at each of the six forms.

(a) Give the message of the page.

- **Form 1:** `Your account is ready. You are not logged in yet.`
- **Form 2:** `The two passwords are not the same.`
- **Form 3:** `Your account is ready. You are not logged in yet.`
- **Form 4:** `This username is already taken.`
- **Form 5:** `This email already has an account.`
- **Form 6:** `The password needs to be at least 8 characters.`

(b) Give the rows of `SELECT id, username, email FROM accounts;`.
- **After Form 1:**
  `1 | score_reader | reader@example.test`
- **After Form 2:**
  `1 | score_reader | reader@example.test`
- **After Form 3:**
  `1 | score_reader | reader@example.test`
  `2 | event_reader | event@example.test`
- **After Form 4:**
  `1 | score_reader | reader@example.test`
  `2 | event_reader | event@example.test`
- **After Form 5:**
  `1 | score_reader | reader@example.test`
  `2 | event_reader | event@example.test`
- **After Form 6:**
  `1 | score_reader | reader@example.test`
  `2 | event_reader | event@example.test`

## 2. Look at the values of form 1.

(a) Identify the values that were saved as they were typed, the values that were trimmed, and the values that were changed before saving.
- **Trimmed before saving:** `username` (`score_reader`) and `email` (`reader@example.test`) had their leading and trailing spaces removed by `trim()`.
- **Changed before saving:** `password` (`reader-pass`) was transformed into an Argon2id hash via `password_hash($password, PASSWORD_ARGON2ID)` and stored in `password_hash` (not saved in plain text).
- **Saved as typed (after trimming):** None of the fields were stored raw with their surrounding spaces intact—the inner characters of `username` and `email` stayed the same after trimming, while the password was replaced by its hash.

(b) Explain why each value was saved in this way.
- **Trimming `username` and `email`:** Removes accidental leading/trailing spaces so accounts are not duplicated or broken by whitespace during lookups and `UNIQUE` checks.
- **Hashing `password` with `PASSWORD_ARGON2ID`:** Protects member credentials if the database is leaked or inspected, since plain-text passwords must never be stored.

## 3. Form 3 has the same username as form 2.

(a) Explain why form 3 was saved.
  - Form 2 failed validation because `password` and `confirm_password` did not match, so it was rejected before the database checks and `INSERT` ever ran—no row for `event_reader` was saved in `accounts`. When Form 3 was submitted with matching passwords (`event-pass-1`), neither `username` nor `email` existed in `accounts` yet, so the uniqueness checks passed and the row was inserted.

(b) State the `id` that form 3 got.
  - `2`

(c) Explain why form 3 got that `id`.
  - Form 1 received `id` `1`. Form 2 never reached the `INSERT` statement (and in InnoDB, a failed/aborted validation before insert does not consume an `AUTO_INCREMENT` value), so the next generated `id` for Form 3's `INSERT` was `2`.


## 4. Forms 4 and 5 were rejected.

(a) Identify the part of your code that rejected each one: the lookup or `UNIQUE`.
- **Form 4:** The **lookup** (`SELECT id FROM accounts WHERE username = :username`).
- **Form 5:** The **lookup** (`SELECT id FROM accounts WHERE email = :email`).

(b) Explain how you can tell from the page and the terminal.
- **From the page:** Each form shows the specific lookup message from `register.php`—`This username is already taken.` for Form 4 and `This email already has an account.` for Form 5—rather than the generic PDO `catch` message (`Registration is not available right now. Please try again later.`).
- **From the terminal:** No `PDOException` or MySQL duplicate-key error (`1062` / `23000`) is logged or printed during submission, and `SELECT id, username, email FROM accounts;` stays unchanged at the existing two rows.


## 5. The check of the results reports at the end must show the same eight cards.

(a) Explain why the check must show the same eight cards.
  - Adding user registration (`accounts`) and re-running `accounts.sql` is meant to extend the database without altering the existing competition data in `results`. Checking `index.php` at the end verifies that no rows were deleted, modified, or lost—and that the page's queries and rendering still work as expected.

(b) Identify the line of `accounts.sql` that could have changed the cards, if the line was wrong.
  - The `DROP TABLE IF EXISTS accounts;` statement at the top of `accounts.sql`. If that line mistakenly named `results` instead of `accounts` (for example, `DROP TABLE IF EXISTS results;`), running `SOURCE accounts.sql;` would wipe the `results` table and remove its rows before recreating it (if at all).
