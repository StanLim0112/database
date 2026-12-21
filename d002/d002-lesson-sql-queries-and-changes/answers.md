# SQL queries and changes: my answers

One to three sentences for each answer is enough.

## 1. Start from `tasks.sql`. Which rows does each statement give? Write their `id`, in order.

```sql
SELECT * FROM tasks WHERE id <= 2;
SELECT * FROM tasks WHERE is_complete = 0 ORDER BY title DESC, id ASC;
SELECT * FROM tasks WHERE is_complete = 1 LIMIT 3;
```

- `1, 2`
- `3, 1, 4`
- `2`

## 2. The club changes its rule "the jobs from the third one" from `WHERE id >= 3` to `WHERE id > 3`. Which row is no longer in the result? Why?

Row `3` (`Test the projector`) is no longer in the result. `id >= 3` includes `3` as a boundary match, whereas `id > 3` requires a strictly greater value, so it keeps only row `4`.

## 3. A classmate wanted to mark the job 3 as done, and ran this. MySQL answered `Rows matched: 4  Changed: 3`. What did the statement do? How could a `SELECT` before it have shown the mistake?

```sql
UPDATE tasks SET is_complete = 1 WHERE id >= 1;
```

It matched all four rows in `tasks` (`id` 1 to 4) and set `is_complete = 1` on every one of them, actually changing 3 rows (`1`, `3`, and `4`) because row `2` was already `1`. Running `SELECT * FROM tasks WHERE id >= 1;` before the update would have returned all four rows instead of just row `3`, revealing the overly broad `WHERE` condition.

## 4. A classmate made a backup with `mysqldump`, then marked the job 1 as done, then deleted the job 2 by mistake, and then ran `SOURCE backup.sql;`. Which of the two changes are still in the table? Why?

Neither change is still in the table. `backup.sql` starts by dropping and recreating `tasks`, then inserts the rows as they were when the backup was made, so running `SOURCE backup.sql;` overwrites both edits.

## 5. A member says: "After I deleted the job 4, I added a new job. It must be the job 4 again, because the number is free." What `id` does the new job get? Why does MySQL work this way?

The new job gets `id` `5`. MySQL's `AUTO_INCREMENT` tracks the next unused counter value rather than recycling deleted IDs, keeping each row's identifier unique and avoiding confusion with old or referenced records.
