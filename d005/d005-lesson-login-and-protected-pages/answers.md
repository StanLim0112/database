# Login and protected pages: my answers

One to three sentences for each answer is enough.

## 1. A classmate writes `if ($account === [])` in place of `if ($account === false)`.

(a) Describe what happens when someone logs in as `zed`.
- The check does not catch the missing user, so PHP moves on to `password_verify($password, $account['password_hash'])`, which triggers a warning/error about an undefined array key or trying to access array offset on `false` (and may show the wrong-credentials message or fail to log in cleanly).

(b) Explain why the login gives this result.
- `$statement->fetch(PDO::FETCH_ASSOC)` returns `false` when no row is found, not an empty array `[]`. Because `===` checks both value and type, `false === []` is `false`, so short-circuiting does not stop `password_verify()` from running on a non-existent row.

## 2. A classmate's login page says "No account with this username" for `zed`, and "Wrong password" for `ana` with a wrong password.

(a) State what a visitor can learn from the two messages.
- A visitor can enumerate valid usernames—learning that `zed` does not have an account while `ana` does—which makes targeted password guessing or phishing easier.

(b) Write the corrected lines of the two messages.
- For `zed` (unknown username): `$message = 'The username or the password is wrong.';`
- For `ana` (wrong password): `$message = 'The username or the password is wrong.';`

## 3. A classmate puts the guard of `done.php` below the `SELECT` of the jobs. The page still sends a visitor to `login.php`.

(a) Explain why the classmate's order is still wrong.
  - Even though the visitor is redirected at the end, PHP still opens the database connection and runs the `SELECT` query for unauthenticated requests. A guard is supposed to stop protected work before it happens, not only after the data has already been queried.

(b) Identify the part of the response, or of the server, that shows the problem.
  - The server/MySQL side shows the problem—the database still executes the `SELECT` query (and records it in query/general logs or increments query counters), whereas the HTTP response itself still just looks like a normal `302 Found` redirect to `login.php`.

## 4. A classmate's `logout.php` has only `session_destroy();` and the redirect.

(a) State whether the member is logged out.
  - Practically, they are usually treated as logged out on subsequent requests once the server-side session is destroyed, but the cleanup is incomplete—the `$_SESSION` array in memory isn't cleared during the current script, and the browser still holds the `club_session` cookie.

(b) Describe what the other two lines of `logout.php` add.
  - `$_SESSION = [];` empties the session data in the current request so no stale session values remain in memory, and `setcookie('club_session', '', time() - 3600, '/');` tells the browser to expire and delete the `club_session` cookie so it isn't sent back on later requests.

## 5. A member logs in on a computer in the library and closes the browser tab without logging out.

(a) State whether the session is over.
  - No—closing a tab does not reliably end the session. The server-side session data can still exist until it expires or is destroyed, and the `club_session` cookie may still be kept in the browser profile (especially if other tabs or windows stay open, or if the cookie is not configured to expire strictly on exit).

(b) State what the member should do instead.
  - Click the **Log out** button before leaving so `logout.php` clears `$_SESSION`, expires the `club_session` cookie, and calls `session_destroy()`.

(c) Explain why the site uses `POST` for logging out.
  - Logging out changes authentication state, and `GET` requests can be triggered unintentionally or by another site (for example, via an `<img>` tag or prefetching). Using `POST` prevents drive-by logouts across origins.
