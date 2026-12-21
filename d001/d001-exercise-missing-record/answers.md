# Find and add the missing record: my answers

One to three sentences for each answer is enough.

## 1. Before your INSERT: copy the result of your SELECT, and write the `id` of the row for each card, or "missing".

Before the `INSERT`, `SELECT * FROM registrations;` returns the two seeded rows from `start.sql`

+----+-------+------------+
| id | name  | workshop   |
+----+-------+------------+
|  1 | Aisha | Web design |
|  2 | Ben   | Robotics   |
+----+-------+------------+

- Card A (`Aisha`, `Web design`): `1`
- Card B (`Ben`, `Robotics`): `2`
- Card C (`Aisha`, `Robotics`): `missing`

## 2. Your INSERT, the number of rows that you expected after it, and the `id` that MySQL gave the new row.

INSERT INTO registrations (name, workshop) VALUES ('Aisha', 'Robotics'); — after running it once on the two-row table from `start.sql`, I expected 3 rows in total, and MySQL gives the new row `id` `3`.

## 3. A classmate checked only the names, and said: "Aisha is in the table, so her card is there." Why is this not enough? Which card shows it?

Checking only the `name` column is not enough because a member can register for more than one workshop, so one row with Aisha's name does not prove all of her cards are in the table. Card C (`Aisha`, `Robotics`) shows this: Aisha is already in the table for Card A (`Aisha`, `Web design`), yet Card C is still missing.

## 4. Another classmate's table has three rows after their INSERT: `1 Aisha Web design`, `2 Ben Robotics`, `3 Aisha Web design`. Three rows is the right number. Is their table right? What did they do?

No, their table is not right, even though it has three rows. They inserted a duplicate of Card A (`Aisha`, `Web design`) instead of the missing Card C (`Aisha`, `Robotics`), so Card C is still missing and Card A appears twice.

## 5. After you connected again, did the table still have three rows with the same `id`? What does this show about where the rows are kept?

Yes, after reconnecting to `club_registrations`, the table still has three rows with the same `id` values (`1`, `2`, and `3`). This shows that rows are persisted on disk by the MySQL server rather than kept in the `mysql` client session's memory.

