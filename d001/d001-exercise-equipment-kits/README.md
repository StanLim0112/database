# E01: Record equipment kits

The coding club lends equipment to its members in kits: a box with cables, a box with tools. One
kit holds several pieces, and each kit is kept in a cabinet. The club wants a table of its kits,
to see where each kit is, and whether a member can borrow it now. In this exercise, you choose
the columns, their types and their rules yourself.

## What you practise

- Choosing a column for each fact, and a type for what the fact means.
- Choosing the rules: a generated `id`, required values, a default, and a check.
- Testing each rule with a row that breaks only that rule.

## Make your working folder

1. Copy the folder `d001-exercise-equipment-kits` to a place
   outside the lesson folder. This is your working folder for the exercise. It has three files:
   `README.md`, these instructions, `kits.sql`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d001-exercise-equipment-kits` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `mysql -u root -p`, and type your password.

## Make the database

Each exercise has its own database, so that your work does not change the `tasks` of the lesson.
At the `mysql>` prompt, make the database of this exercise and choose it:

~~~sql
CREATE DATABASE club_kits;
USE club_kits;
~~~

`CREATE DATABASE` makes an empty database. `first-record.sql` made `club_tasks` in the same way,
with `IF NOT EXISTS`, so that it did not stop when the database was already there. If
`club_kits` already exists, you see `ERROR 1007 (HY000): Can't create database 'club_kits';
database exists`; then only run `USE club_kits;`.

## The kit cards

Each card is one kit, however many pieces it holds:

| Card | Label | Cabinet code | Pieces in this kit | Available to borrow |
| --- | --- | --- | ---: | --- |
| A | Cable kit | 007 | 3 | Yes |
| B | Cable kit | 010 | 12 | No |
| C | Tool kit | 007 | 4 | Not on the card |

## What the table must do

- One row is one kit.
- Each kit has a generated `id`. The label or the cabinet of a kit can change, and the kit keeps
  its `id`.
- Two kits can have the same label, and two kits can be in the same cabinet.
- The cabinet code keeps all three characters: `007`, not `7`.
- The label, the cabinet code and the number of pieces are required. The number of pieces is a
  whole number.
- Available is `1` (yes) or `0` (no), and no other value. It is required, and it is `1` when a row
  gives no value.

## Build and test it

1. Write the table in `kits.sql`: first `DROP TABLE IF EXISTS`, then `CREATE TABLE`. Choose your
   own table name and column names.
2. Below the table, write the `INSERT` of the three cards. For card C, leave out the available
   column, so that the insert tests your default.
3. Run `SOURCE kits.sql;`, then read all the rows with `SELECT`. Compare each value with its card.
4. Test your rules. Run each of these tries, one at a time, and read the rows after each one:
   - a row with no label (`NULL`);
   - a row with the available value `2`;
   - one more valid kit card that you invent;
   - one wrong row that you invent, which tests a rule that the first two tries do not test.
   Before each try, write your prediction and the rule in `answers.md`.
5. Type `exit`, connect again with `mysql -u root -p club_kits`, and read the rows again.

When you want to start again, run `SOURCE kits.sql;`.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and run it again.

<details>
<summary>The cabinet code of card A shows 7</summary>

Compare the value in the table with the card, character by character. Which fact did the table
not keep? Is a cabinet code a number that you count with, or a name?

</details>

<details>
<summary>A wrong row was added</summary>

Look at the rules one at a time. Which one makes a value required, which one gives a value when
there is none, and which one limits the values? Run `SHOW CREATE TABLE` with your table name, and
check that the rule is there.

</details>

<details>
<summary>Card C is not available</summary>

Look at the `DEFAULT` of your available column. Which value must a kit get when its card says
nothing?

</details>

If the hints do not help, show your instructor three things: what you expected, what MySQL shows,
and the line of `kits.sql` that you are looking at.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Record equipment kits: my answers

One to three sentences for each answer is enough.

## 1. Write your table: for each column, its name, its type and its rules, and why this type keeps the fact of the card.


## 2. Your four tries of step 4: for each try, write the statement, your prediction, what MySQL did, and the rule that decided it.


## 3. The table has three rows, and card B has 12 pieces. How many kits does the club have, and how many pieces? Which part of the table tells you each number?


## 4. The club renames card A to "Network kit". Which values of its row change, and which value stays the same? Why does the club need that value?


## 5. A classmate made the cabinet code `INT` and says: "It is fine, I can add the zeros again on the page." What is wrong with this? Give one cabinet code that shows it.
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What you submit

- Your `kits.sql`, with the table and the three cards.
- Your `answers.md`.

Your instructor tells you how to submit your working folder.

You can ask an AI tool to explain an error message. Do not submit code from an AI tool that you
did not follow and test yourself, because you must be able to explain each line.
