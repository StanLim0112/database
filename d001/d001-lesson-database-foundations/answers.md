# Database foundations: my answers

One to three sentences for each answer is enough.

## 1. A classmate keeps the phone numbers of the club members in a column `phone INT`. They add the number `0123456789`. What does `SELECT` show, and which type should the column have? Why?

`SELECT` shows `123456789` (the leading `0` is dropped). The column should use a text type such as `VARCHAR` (for example `VARCHAR(20)`), because a phone number is an identifier/label rather than a number you do math on, so it needs to preserve leading zeros, spaces, dashes, or a `+` country code.

## 2. The `tasks` table of the lesson has `is_complete INT NOT NULL DEFAULT 0`. A member runs this statement. Does MySQL add the row? If it does, what is in `is_complete`? If it does not, which rule refuses it?

```sql
INSERT INTO tasks (title, is_complete) VALUES ('Clean the whiteboard', NULL);
```

No, MySQL refuses the row because of the `NOT NULL` constraint on `is_complete`. Explicitly supplying `NULL` does not trigger `DEFAULT 0` (which only applies when the column is omitted from the insert), so strict mode rejects the row with an error.

## 3. A member runs this statement on the table of the lesson. Is the row added? What is in `title`, and what is in `is_complete`?

```sql
INSERT INTO tasks (is_complete, title) VALUES (1, 'Water the plants');
```

Yes, the row is added. SQL matches values to columns by position in the column list, so `title` is `'Water the plants'` and `is_complete` is `1` (with MySQL assigning the next `AUTO_INCREMENT` `id`).

## 4. A classmate says: "I closed `mysql` and opened it again, and MySQL added my rows again." Their `SELECT * FROM tasks;` shows the `id` 1 to 6, and each title twice. What did really add the rows? Which value of the result shows it?

Running the `INSERT` statement a second time added the rows, not closing and reopening `mysql`. The `id` values `1` to `6` (instead of `1` to `3`) and the duplicated titles show that `AUTO_INCREMENT` assigned three new IDs for a second batch of rows.

## 5. The club has three job cards: A "Test the projector, not done", B "Buy snacks, not done", and C "Test the projector, done". The table has these rows. Which card is missing? Why is it not enough to compare only the titles?

```text
+----+--------------------+-------------+
| id | title              | is_complete |
+----+--------------------+-------------+
|  7 | Test the projector |           0 |
|  8 | Buy snacks         |           0 |
+----+--------------------+-------------+
```

Card C ("Test the projector, done") is missing. Comparing only titles is not enough because both A and C share the title `'Test the projector'`, so matching on `title` alone makes it look as though both cards are present when only the `is_complete = 0` row is in the table.

