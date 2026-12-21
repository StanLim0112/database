# E02: Find and add the missing record

The coding club runs two workshops this month, and members register on paper cards. A member can
register for more than one workshop. A helper typed the cards into a table, but the club has
three cards and the table has two rows. In this exercise, you find the card that is missing, and
add it.

## What you practise

- Reading a whole table with `SELECT`.
- Comparing each row with a card, with all its facts.
- Adding exactly one row with `INSERT`, and checking the result.

## Make your working folder

1. Copy the folder `d001-exercise-missing-record` to a place
   outside the lesson folder. This is your working folder for the exercise. It has three files:
   `README.md`, these instructions, `start.sql`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d001-exercise-missing-record` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `mysql -u root -p`, and type your password.
4. At the `mysql>` prompt, run `SOURCE start.sql;`. It makes the database `club_registrations`,
   chooses it, and makes the table `registrations` with the two rows that the helper typed.

## The table

| Column | What it keeps |
| --- | --- |
| `id` | A generated number, the primary key. Leave it out when you add a row. |
| `name` | The member's name: required text, up to 80 characters. |
| `workshop` | The workshop: required text, up to 80 characters. |

## The cards

Each card is one registration:

| Card | Name | Workshop |
| --- | --- | --- |
| A | Aisha | Web design |
| B | Ben | Robotics |
| C | Aisha | Robotics |

## What to do

1. Read all the rows of `registrations`. Write the result in `answers.md`.
2. For each card, find the row that has all the facts of the card. Write its `id`, or "missing".
3. Before you add anything, write the row that you will add, and the number of rows that you
   expect after it.
4. In your working folder, make a file `registrations.sql`, and write your `INSERT` in it. Run it
   once with `SOURCE registrations.sql;`. Each run adds one more row.
5. Read all the rows again. Each card must have exactly one row, and the two first rows must keep
   their `id`.
6. Type `exit`, connect again with `mysql -u root -p club_registrations`, and read the rows once
   more. Do not run `start.sql` or your `INSERT` again.

If you added a row twice, run `SOURCE start.sql;` to start again, and read the two rows again.

## If you get stuck

<details>
<summary>I cannot see which card is missing</summary>

Take one card at a time. Look for a row that has the name and the workshop of that card, both.
Write its `id` only when both facts match.

</details>

<details>
<summary>I am not sure how to write the INSERT</summary>

Look at the section "Add rows with INSERT" of the lesson. Which columns do you name, and in which
order do the values come?

</details>

If the hints do not help, show your instructor what you expected, what MySQL shows, and the line
of `registrations.sql` that you are looking at.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Find and add the missing record: my answers

One to three sentences for each answer is enough.

## 1. Before your INSERT: copy the result of your SELECT, and write the `id` of the row for each card, or "missing".


## 2. Your INSERT, the number of rows that you expected after it, and the `id` that MySQL gave the new row.


## 3. A classmate checked only the names, and said: "Aisha is in the table, so her card is there." Why is this not enough? Which card shows it?


## 4. Another classmate's table has three rows after their INSERT: `1 Aisha Web design`, `2 Ben Robotics`, `3 Aisha Web design`. Three rows is the right number. Is their table right? What did they do?


## 5. After you connected again, did the table still have three rows with the same `id`? What does this show about where the rows are kept?
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What you submit

- Your `registrations.sql`.
- Your `answers.md`.

Your instructor tells you how to submit your working folder.

You can ask an AI tool to explain an error message. Do not submit code from an AI tool that you
did not follow and test yourself, because you must be able to explain each line.
