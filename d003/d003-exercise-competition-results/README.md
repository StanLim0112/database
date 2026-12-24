# E01: Display the competition results

The organiser of the coding competition wants the two reports of D002 on the club's website: the
highest scores, and everyone who qualifies, on one page. In this exercise, you write that page.
It reads the results from your `competition_results` database, so a correction at the `mysql>`
prompt appears at the next reload.

## What you practise

- Connecting to MySQL from PHP, and reading rows with `query` and `fetchAll`.
- Using a prepared query for a value: the score that qualifies.
- Showing rows in an HTML table, with `htmlspecialchars` for each text.
- An empty message for each report, and a message when the connection fails.

## Make your working folder

1. Copy the folder `d003-exercise-competition-results` to
   a place outside the lesson folder. This is your working folder for the exercise. It has `README.md` with these instructions,
   the starter files `index.php`, the page with its layout and no PHP, the folder `vendor` with
   Bootstrap, and `answers.md`, the questions that you answer.
2. Copy `results-start.sql` from your D002 working folder `d002-exercise-competition-database`
   into this folder.
3. Open the folder in VS Code, and open the terminal with `` Ctrl+` ``.
4. Check the path of the terminal before you run a command in it. Some VS Code settings open the
   terminal in another folder. The prompt must end with the name of your working folder, for example
   `PS C:\Users\you\Documents\d003-exercise-competition-results>` on Windows, or
   `you@MacBook d003-exercise-competition-results %` on macOS. Then run `ls`: the list must show
   `results-start.sql`.
   - If the prompt shows another folder, or `ls` does not show `results-start.sql`, type `exit` to
     close this terminal. In the VS Code Explorer, right-click `results-start.sql`, click "Open in
     Integrated Terminal", and check again.
5. In this terminal, run `mysql -u root -p competition_results`, and run
   `SOURCE results-start.sql;`.
6. Open a second terminal: click `+` in the terminal panel. Check its path as in step 4, and run
   `php -S localhost:8000`.
7. Open `http://localhost:8000`. The page shows the two report headings and no results.

Use your own column names from D002 in all your code.

## Part A: the two reports

Write the connection and the two reads in the PHP block at the top of `index.php`. Each report is
an HTML table with three columns: card number, name, score. Use one `<tr>` for each row, made by
a `foreach`. You can use the Bootstrap class `table` on the `<table>`.

**Highest scores:** the same rules as in D002: at most five results, the highest score first, and
for equal scores, the smaller card number first. The cards in order: `003`, `005`, `001`, `007`,
`004`.

**Qualifying results:** every result with a score of at least 70, in the order of the card
number, with no limit. The cards in order: `001`, `003`, `004`, `005`, `007`.

More rules:

- The score 70 is in a PHP variable, `$qualifyingScore = 70;`. The query uses a placeholder for
  it, with `prepare` and `execute`.
- Each text from the database goes through `htmlspecialchars`.
- Each report has its own empty message: `No results yet.` for the highest scores, and
  `No qualifying results.` for the qualifying results. An empty report does not hide the other
  report.
- If the connection fails, the page shows `The results are not available right now.` in place of
  both reports, and the terminal of the PHP server shows the error.
- The page has no result written in the HTML: every row comes from MySQL.

## Part B: test one case at a time

For each case, start with `SOURCE results-start.sql;`. Then write the SQL for the change of that
case at the `mysql>` prompt, check the rows with `SELECT`, and reload the page. Do not change
`index.php` between the cases.

| Case | The change from the start | Highest scores | Qualifying results |
| --- | --- | --- | --- |
| 1 | The corrections of D002: card 002 has 74, card 006 goes, add card 009 Hana 95 | 009, 003, 005, 001, 007 | 001, 002, 003, 004, 005, 007, 009 |
| 2 | Only the cards 001, 002 and 003 stay | 003, 001, 002 | 001, 003 |
| 3 | Card 008 has 70 | 003, 005, 001, 007, 004 | 001, 003, 004, 005, 007, 008 |
| 4 | Only the cards 006 and 008 stay, and card 006 has 0 | 008, 006 | `No qualifying results.` |
| 5 | Every row goes, and the table stays | `No results yet.` | `No qualifying results.` |
| 6 | Card 001 has the name `<Team & Co>` | as at the start | as at the start |

In case 6, open the page source too (`Ctrl+U`). The name must be `&lt;Team &amp; Co&gt;` there,
and the page must show `<Team & Co>` as text.

Then test the connection: change the password in `index.php` to `wrong`, reload, and put it back.

At the end, run `SOURCE results-start.sql;` again, so that the table has the eight cards for D004.

## If you get stuck

<details>
<summary>A report has the wrong rows</summary>

Run the same SQL at the `mysql>` prompt. If the prompt gives the wrong rows too, the SQL is wrong,
not the PHP. Compare it with your `reports.sql` of D002.

</details>

<details>
<summary>Both reports show the same rows in case 1</summary>

Check which array each `foreach` uses. Each report needs its own variable.

</details>

<details>
<summary>Case 4 shows no qualifying rows, and no message either</summary>

Each report needs its own `if` with its own array. Check which array the `if` of the qualifying
report checks.

</details>

<details>
<summary>The card number shows 1 in place of 001</summary>

Check the type of the column in `DESCRIBE results;`. A card number is text, as in D002.

</details>

If the hints do not help, show your instructor what you expected, what the page shows, and the
line of code that you are looking at.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Display the competition results: my answers

One to three sentences for each answer is enough.

## 1. Your code has two reads.

(a) Identify the read that uses `query`, and the read that uses `prepare` and `execute`.

(b) Explain why each read uses its method.


## 2. Case 1: follow the new score of card 002 from the `UPDATE` at the prompt to the browser.

(a) Identify the report that shows the new score.

(b) Explain why the other report does not show card 002.


## 3. Case 4: the highest-scores report shows two rows, and the qualifying report shows its message. Describe how your code makes each decision.


## 4. Case 6: the name is `<Team & Co>`.

(a) State what is in the page source for this name.

(b) Describe what the browser would do with the name without `htmlspecialchars`.


## 5. The organiser changes the qualifying score to 75.

(a) Write the old line and the new line of `index.php`.

(b) Identify the cards that the qualifying report shows at the start.
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What you submit

- Your `index.php`, with `YOUR_PASSWORD` in place of your MySQL password.
- Your `answers.md`.

Your instructor tells you how to submit your working folder.

You can ask an AI tool to explain an error message. Do not submit code from an AI tool that you
did not follow and test yourself, because you must be able to explain each line.
