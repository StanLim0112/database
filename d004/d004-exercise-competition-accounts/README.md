# E01: Add accounts to the competition board

Your competition board shows the results to everybody. The organiser wants it to have accounts, so that
in D005 only the club's members can open it. In this exercise, you'll add a registration page to your
board of D003, with its own accounts table, and you'll test it with six forms in a fixed order. You
change a page that already works, so be careful with one thing: the competition results must not change.

## What you practise

- Designing an accounts table with `UNIQUE` rules.
- A registration page with `trim`, checks before saving, a lookup, `password_hash` and a prepared
  `INSERT`.
- Checking what the table holds after each form, not only what the page says.

## Make your working folder

1. Copy the folder `d004-exercise-competition-accounts`
   to a place outside the lesson folder. This is your working folder for the exercise. It has `README.md` with these instructions,
   the starter files `accounts.sql`, the folder `vendor` with Bootstrap, and `answers.md`,
   the questions that you answer.
2. Copy `index.php` and `results-start.sql` from your D003 working folder
   `d003-exercise-competition-results` into this folder.
3. Open the folder in VS Code, and open the terminal with `` Ctrl+` ``.
4. Check the path of the terminal before you run a command in it. Some VS Code settings open the
   terminal in another folder. The prompt must end with the name of your working folder, for example
   `PS C:\Users\you\Documents\d004-exercise-competition-accounts>` on Windows, or
   `you@MacBook d004-exercise-competition-accounts %` on macOS. Then run `ls`: the list must show
   `accounts.sql`.
   - If the prompt shows another folder, or `ls` does not show `accounts.sql`, type `exit` to close
     this terminal. In the VS Code Explorer, right-click `accounts.sql`, click "Open in Integrated
     Terminal", and check again.
5. In this terminal, run `mysql -u root -p competition_results`, and run
   `SOURCE results-start.sql;`.
6. Open a second terminal: click `+` in the terminal panel. Check its path as in step 4, and run
   `php -S localhost:8000`.
7. Open `http://localhost:8000`, and check that both reports show the eight cards as in D003.

## Part A: the accounts table

Write the table in `accounts.sql`, and run it. The rules:

- The table name is `accounts`, in the database `competition_results`.
- A generated `id`, the primary key.
- A username of up to 30 characters, an email of up to 254, and a password hash of up to 255.
  All three are required.
- No two accounts have the same username, and no two have the same email.
- `accounts.sql` must not change the table `results`.

## Part B: the registration page

Make `register.php`. Write it yourself from what you learned in the lesson, with your own table
and column names. The rules:

- The form has the fields `username`, `email`, `password` and `confirm_password`.
- The username and the email go through `trim`. The password does not.
- The checks, in this order, each with its own message: an empty username or email, two
  different passwords, a password of fewer than 8 characters, a username that is taken, an email
  that has an account.
- The password is saved only as a hash, with `PASSWORD_ARGON2ID`.
- After a rejected form, the page fills in the username and the email, and never the password.
  After a saved account, all fields are empty, and the message says that the member is not
  logged in.
- If the connection fails, the page shows a message, and the terminal shows the error.
- `index.php` has a link to `register.php`, and `register.php` has a link back to `index.php`.

## Part C: six forms in order

Start with an empty `accounts` table: run `SOURCE accounts.sql;`. Send the six forms in this
order. The spaces in form 1 are part of the values: one space before and one after.

| Form | Username | Email | Password | Password again |
| --- | --- | --- | --- | --- |
| 1 | ` score_reader ` | `reader@example.test` | ` reader-pass ` | ` reader-pass ` |
| 2 | `event_reader` | `event@example.test` | `event-pass-1` | `event-pass-2` |
| 3 | `event_reader` | `event@example.test` | `event-pass-1` | `event-pass-1` |
| 4 | `score_reader` | `changed@example.test` | `other-pass-1` | `other-pass-1` |
| 5 | `another_reader` | `reader@example.test` | `other-pass-1` | `other-pass-1` |
| 6 | `short_reader` | `short@example.test` | `short12` | `short12` |

These are test passwords for this exercise. Never use a real password in a test.

After each form, write down the message of the page. Then, at the `mysql>` prompt, look at the
accounts, without the hash:

~~~sql
SELECT id, username, email FROM accounts;
~~~

Write down the rows after each form in `answers.md`.

At the end, open `index.php` again, and check that both reports still show the eight cards of
the start.

## If you get stuck

<details>
<summary>A rejected form saved a row</summary>

Find the first form where the page and the table do not agree. Then check which `if` the
`INSERT` is in.

</details>

<details>
<summary>Form 4 saved a second score_reader</summary>

Does the lookup compare the trimmed username? Does `accounts.sql` have the `UNIQUE` rule for the
username?

</details>

<details>
<summary>Form 5 shows "not available" in place of the email message</summary>

`UNIQUE` stopped the `INSERT`, but the lookup for the email did not run, or did not find the row.
Check the lookup for the email.

</details>

If the hints do not help, show your instructor what you expected, what the page shows, and the
line of code that you are looking at.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Add accounts to the competition board: my answers

One to three sentences for each answer is enough.

## 1. Look at each of the six forms.

(a) Give the message of the page.

(b) Give the rows of `SELECT id, username, email FROM accounts;`.


## 2. Look at the values of form 1.

(a) Identify the values that were saved as they were typed, the values that were trimmed, and the values that were changed before saving.

(b) Explain why each value was saved in this way.


## 3. Form 3 has the same username as form 2.

(a) Explain why form 3 was saved.

(b) State the `id` that form 3 got.

(c) Explain why form 3 got that `id`.


## 4. Forms 4 and 5 were rejected.

(a) Identify the part of your code that rejected each one: the lookup or `UNIQUE`.

(b) Explain how you can tell from the page and the terminal.


## 5. The check of the results reports at the end must show the same eight cards.

(a) Explain why the check must show the same eight cards.

(b) Identify the line of `accounts.sql` that could have changed the cards, if the line was wrong.
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What you submit

- Your `accounts.sql`, `register.php` and `index.php`, with `YOUR_PASSWORD` in place of your
  MySQL password.
- Your `answers.md`.

Your instructor tells you how to submit your working folder.

You can ask an AI tool to explain an error message. Do not submit code from an AI tool that you
did not follow and test yourself, because you must be able to explain each line.
