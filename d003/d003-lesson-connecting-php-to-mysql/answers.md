# Connecting PHP to MySQL: my answers

One to three sentences for each answer is enough.

## 1. Run `SOURCE tasks.sql;`, and then this code.

```php
$result = $db->query('SELECT title, id FROM tasks ORDER BY id DESC LIMIT 1');
$tasks = $result->fetchAll(PDO::FETCH_ASSOC);
print_r($tasks[0]);
```

(a) State what the code shows.
  - It prints an associative array with one row: `title` set to `Book the room` and `id` set to `4` (in that key order).
(b) Explain this output, using the query.
  - `ORDER BY id DESC` sorts the `tasks` rows from highest `id` to lowest so row `4` comes first, `LIMIT 1` keeps only that top row, and `SELECT title, id` with `PDO::FETCH_ASSOC` returns just those two columns in the order listed.

## 2. A member runs `UPDATE tasks SET title = 'Book the hall' WHERE id = 1;` at the prompt.

(a) Describe, step by step, what happens to the new title at the next reload, from MySQL to the browser.
  - On reload, the browser sends a new `GET /` request to `index.php`, which runs `SELECT id, title, is_complete FROM tasks ORDER BY id` over PDO and fetches the updated row (`id = 1`, `title = 'Book the hall'`). PHP loops through `$tasks`, escapes the title with `htmlspecialchars()`, sends the new HTML response back, and the browser renders **Book the hall** in the list.

(b) Identify the line of `index.php` that writes the new title into the HTML.
  - `<?= htmlspecialchars($task['title']) ?>` inside `<li class="list-group-item">` in `index.php`.

## 3. A classmate writes `<li><?= $task['title'] ?></li>`. Their page looks right with the four jobs of `tasks.sql`.

(a) Explain why the line is still wrong.
  - It does not escape database text with `htmlspecialchars()`, so the four plain `tasks.sql` titles look fine now, but any HTML characters (`<`, `>`, `&`, `"`, `'`) in a row are interpreted as markup instead of text—allowing cross-site scripting (XSS) if a member enters malicious HTML or a `<script>` tag.

(b) Give a title that shows the problem.
  - `<script>alert('xss')</script>` (or `Bring <b>snacks</b> & tea`).
  Note: This script is for my own understanding please ignore the script

## 4. A classmate's page reads the jobs of one member with `$db->query("SELECT * FROM tasks WHERE title = '" . $title . "'")`. Their tests pass.

(a) Explain what can go wrong with the value `O'Neil's room`.
  - The apostrophes in `O'Neil's room` break out of the single-quoted SQL string literal, causing a SQL syntax error (`PDOException` / 1064) because the query is built by string concatenation instead of a prepared statement. Worse, if `$title` comes from user input, an attacker can craft SQL to alter the query logic (SQL injection).

(b) Write the corrected code that reads the jobs.
```php
$statement =$db->prepare('SELECT * FROM tasks WHERE title = :title');
$statement->execute(['title' =>$title]);
$tasks =$statement->fetchAll(PDO::FETCH_ASSOC);
```

## 5. In the `catch` part of `index.php`, a classmate writes `$message = $error->getMessage();`, so that the page shows the real error.

(a) Explain why this is a bad idea.
  - Showing `$error->getMessage()` to visitors leaks internal details—such as database names, table/column names, file paths, or authentication failures—that help attackers map the application and plan targeted attacks, while giving ordinary users an unhelpful message.

(b) State where the developer sees the real error instead.
  - The developer sees the real error in the PHP server log/terminal output written by `error_log($error->getMessage())` (the terminal running `php -S localhost:8000` in this setup).

