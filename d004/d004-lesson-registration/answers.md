# Registration: my answers

One to three sentences for each answer is enough.

## 1. A member registers with the username ` dana ` (with a space before and after) and the password ` dana-pass ` (with a space before and after).

(a) State what is saved in `username`.
  - `dana` (without the leading and trailing spaces).

(b) State whether the space in the password is kept.
  - Yes, both spaces at the start and end of the password are kept before it is hashed.
(c) Explain why the two are treated differently.
  - `trim()` is applied to `username` to strip accidental leading and trailing spaces, whereas `$password` is left untouched because spaces can be intentional characters chosen by the member as part of their password.

## 2. Two members both choose the password `club-2026`.

(a) State whether their two `password_hash` values are the same.
  - No, their two `password_hash` values are different.

(b) Explain why the result is important if someone copies the table.
  - Because `password_hash()` with `PASSWORD_ARGON2ID` generates a fresh random salt for each account, someone who copies the `users` table cannot tell that both members share the same password, making precomputed/rainbow-table lookups and cross-account credential guessing much harder.

## 3. A classmate checks the password length with `strlen($password) <= 8`.

(a) Identify the password length that is now rejected, but should be accepted.
  - 8 characters (a password with a length of 8).

(b) Explain why the classmate's check rejects that length.
  - The `<=` operator means "less than or equal to," so when `$password` is 8 characters long, `strlen($password) <= 8` evaluates to `true` and triggers the rejection message. To require at least 8 characters and accept length 8, the check should use `< 8`.

## 4. A classmate removed the lookup of the email, and kept `UNIQUE (email)`. A member registers with an email that already has an account.

(a) Describe what the member sees, and what the terminal shows.
  - The member sees the generic error message `Registration is not available right now. Try again later.`. The PHP server terminal shows a `PDOException` integrity constraint violation for duplicate entry `1062` on `users.email` (for example, `SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry '...' for key 'users.email'`).

(b) State whether the table is still right.
  - Yes, the table is still right because `UNIQUE (email)` enforces uniqueness at the database level and causes MySQL to reject the duplicate row.

## 5. A classmate puts `value="<?= htmlspecialchars($password) ?>"` in the password field, so that the member does not type it again. Why is this a bad idea, even with `htmlspecialchars`?
  - Even with `htmlspecialchars()`, putting `$password` into the `value` attribute embeds the member's plain-text password inside the returned HTML response. Anyone who inspects the page source, views browser history/cache, or accesses a saved/leaked copy of the page can read the password directly—and `htmlspecialchars()` only prevents broken HTML/XSS parsing, not exposure of the secret itself.