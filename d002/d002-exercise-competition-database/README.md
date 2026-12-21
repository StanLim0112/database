# E01: Build the competition database

The coding club ran a coding competition. The organiser gives you one card for each result. The
club wants the results in a database, two reports for the notice board, and a way to correct a
result without changing any other. In this exercise, you build that database. You keep it: in
D003 to D006, it becomes the results board of the club's website.

## What you practise

- Designing a table yourself, from the facts of the cards.
- Writing reports with `WHERE`, `ORDER BY` and `LIMIT`.
- Changing exact rows with `UPDATE`, `DELETE` and `INSERT`, and checking the rows that must stay.
- Making a backup with `mysqldump`, and restoring it.

## Make your working folder

1. Copy the folder `d002-exercise-competition-database`
   to a place outside the lesson folder. This is your working folder for the exercise. It has `README.md` with these instructions,
   the starter files `competition.sql`, `reports.sql`, `changes.sql` and `answers.md`,
   the questions that you answer.
2. Open `d002-exercise-competition-database` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Check the path of the terminal before you run a command in it. Some VS Code settings open the
   terminal in another folder. The prompt must end with the name of your working folder, for example
   `PS C:\Users\you\Documents\d002-exercise-competition-database>` on Windows, or
   `you@MacBook d002-exercise-competition-database %` on macOS. Then run `ls`: the list must show
   `competition.sql`.
   - If the prompt shows another folder, or `ls` does not show `competition.sql`, type `exit` to
     close this terminal. In the VS Code Explorer, right-click `competition.sql`, click "Open in
     Integrated Terminal", and check again.
4. Run `mysql -u root -p`, and type your password.
5. Make the database of this exercise, and choose it:

   ~~~sql
   CREATE DATABASE competition_results;
   USE competition_results;
   ~~~

## Part A: the table and the cards

| Card number | Name | Final score |
| --- | --- | ---: |
| 001 | Aisha | 82 |
| 002 | Ben | 65 |
| 003 | Chen | 90 |
| 004 | Aisha | 70 |
| 005 | Devi | 90 |
| 006 | Evan | 48 |
| 007 | Farah | 76 |
| 008 | Gita | 69 |

The table must do this:

- The table name is `results`. One row is one card.
- Each row has a generated `id`, the primary key.
- The card number keeps its three characters: `001`, not `1`.
- Two members can have the same name, as the two Aisha cards show.
- The score is a whole number from 0 to 100. The organiser already checked the range, so the
  table needs no rule for it.
- Every fact is required.

1. Write the table and the `INSERT` of the eight cards in `competition.sql`. Choose your own
   column names.
2. Run `SOURCE competition.sql;`, and read all the rows. Write down the `id` of each card in
   `answers.md`.
3. Make a backup of the eight cards: type `exit`, and run this in the terminal, in your working
   folder:

   ~~~text
   mysqldump -u root -p competition_results results --result-file=results-start.sql
   ~~~

   Keep `results-start.sql` unchanged. It is the start of the exercises of D003 to D006.

## Part B: two reports

Write both reports in `reports.sql`. Each report shows the card number, the name and the score,
and no other column.

**Highest scores:** at most five results, the highest score first. When two scores are equal, the
smaller card number comes first. The result must be:

| Card number | Name | Final score |
| --- | --- | ---: |
| 003 | Chen | 90 |
| 005 | Devi | 90 |
| 001 | Aisha | 82 |
| 007 | Farah | 76 |
| 004 | Aisha | 70 |

**Qualifying results:** every result with a score of at least 70, in the order of the card
number. The report has no limit. The result must be:

| Card number | Name | Final score |
| --- | --- | ---: |
| 001 | Aisha | 82 |
| 003 | Chen | 90 |
| 004 | Aisha | 70 |
| 005 | Devi | 90 |
| 007 | Farah | 76 |

The two reports show the same five members today. That does not make their rules the same: Part C
shows the difference.

## Part C: the corrections

The organiser sends three corrections:

- Card `002` has a corrected score: `74`.
- Card `006` was entered by mistake, and must go.
- A new card: `009`, `Hana`, `95`.

Every other value, and every `id`, must stay the same.

1. Write the three statements in `changes.sql`. Before an `UPDATE` or a `DELETE`, write a `SELECT`
   with the same `WHERE`, and run it first.
2. Run the statements at the prompt, one at a time, and read the result of each.
3. Read all the rows. Compare them with your `id` list of Part A.
4. Run `SOURCE reports.sql;` again. Do not change the reports. This part gives no expected
   results: check each report against its rules yourself.

## Part D: back to the start

At the `mysql>` prompt, run `SOURCE results-start.sql;`. Read all the rows, and compare them with
your `id` list of Part A: the eight cards are back, with the same `id`. Leave the table like
this for D003.

## If you get stuck

<details>
<summary>The card number shows 1 in place of 001</summary>

Is a card number a number that you count with, or a name? Look at the type of the column.

</details>

<details>
<summary>A report has the right rows in the wrong order</summary>

Check the direction (`ASC` or `DESC`) first, then the rule for a tie. Which column decides the
order of Chen and Devi?

</details>

<details>
<summary>A report has too few or too many rows</summary>

Which report has a limit, and which one has a condition on the score? Is a score of exactly 70 in
the qualifying report?

</details>

<details>
<summary>The number of rows is right, but a row is wrong</summary>

Compare each row with the cards and the corrections, one at a time, by its `id`. If you are not
sure of the state of the table, run `SOURCE results-start.sql;` and start Part C again.

</details>

If the hints do not help, show your instructor what you expected, what MySQL shows, and the
statement that you are looking at.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Build the competition database: my answers

One to three sentences for each answer is enough.

## 1. Part A: write each column of your table, with its type and its rules, and the `id` that MySQL gave each card.


## 2. Part C: after the corrections, write the rows of each report. Which report changed more, and why? Use the rules of the two reports in your answer.


## 3. Part C: choose one row that did not change. Compare its `id` and its values before and after the corrections. Why is it not enough to count the rows to check the corrections?


## 4. A classmate wrote the correction of card 002 as `UPDATE results SET score = 74 WHERE name = 'Ben';`. It worked today. When would it change the wrong rows? Which `WHERE` is safer, and why?


## 5. A classmate wrote the highest-scores report with `ORDER BY score DESC LIMIT 5` and no second column. Their result has Devi before Chen. Is their report wrong? What can happen on another day?
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What you submit

- Your `competition.sql`, `reports.sql` and `changes.sql`.
- Your `results-start.sql`, the backup of Part A.
- Your `answers.md`.

Your instructor tells you how to submit your working folder.

You can ask an AI tool to explain an error message. Do not submit code from an AI tool that you
did not follow and test yourself, because you must be able to explain each line.
