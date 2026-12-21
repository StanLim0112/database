# SQL queries and changes: my answers

One to three sentences for each answer is enough.

## 1. Start from `tasks.sql`. Which rows does each statement give? Write their `id`, in order.

```sql
SELECT * FROM tasks WHERE id <= 2;
SELECT * FROM tasks WHERE is_complete = 0 ORDER BY title DESC, id ASC;
SELECT * FROM tasks WHERE is_complete = 1 LIMIT 3;
```


## 2. The club changes its rule "the jobs from the third one" from `WHERE id >= 3` to `WHERE id > 3`. Which row is no longer in the result? Why?


## 3. A classmate wanted to mark the job 3 as done, and ran this. MySQL answered `Rows matched: 4  Changed: 3`. What did the statement do? How could a `SELECT` before it have shown the mistake?

```sql
UPDATE tasks SET is_complete = 1 WHERE id >= 1;
```


## 4. A classmate made a backup with `mysqldump`, then marked the job 1 as done, then deleted the job 2 by mistake, and then ran `SOURCE backup.sql;`. Which of the two changes are still in the table? Why?


## 5. A member says: "After I deleted the job 4, I added a new job. It must be the job 4 again, because the number is free." What `id` does the new job get? Why does MySQL work this way?
