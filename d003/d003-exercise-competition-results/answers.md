# Display the competition results: my answers

One to three sentences for each answer is enough.

## 1. Your code has two reads.

(a) Identify the read that uses `query`, and the read that uses `prepare` and `execute`.
  - In my current `index.php`, **neither** read uses `query()`—both reads use `prepare()` and `execute()` (`$highStatement` for the highest-scores report and `$qualifyingStatement` for the qualifying-results report). By the exercise's intended split, highest scores would use `query()` and qualifying results would use `prepare()` and `execute()`.
(b) Explain why each read uses its method.
  - The qualifying-results read uses `prepare()` and `execute()` because it filters on a variable (`:qualifyingScore` bound to `$qualifyingScore = 70`), keeping the SQL statement separate from the value. I also used `prepare()` and `execute()` on the highest-scores read to reinforce the habit, even though that SQL has no values and could use `query()`.

## 2. Case 1: follow the new score of card 002 from the `UPDATE` at the prompt to the browser.

(a) Identify the report that shows the new score.
  - The **Qualifying results** report shows card `002`'s updated score (`74`) after a browser reload, because `74` satisfies `final_score >= :qualifyingScore` (`70`) and the reload triggers a fresh PHP request that re-runs the prepared query against MySQL.

(b) Explain why the other report does not show card 002.
  - The **Highest scores** report does not include card `002` because it sorts by `final_score DESC, card_num ASC` with `LIMIT 5`, and `74` is behind the top five results (`009` at `95`, followed by the top five cards from the baseline set: `003`, `005`, `001`, `007`, and `004`).

## 3. Case 4: the highest-scores report shows two rows, and the qualifying report shows its message. Describe how your code makes each decision.

Case 4 deletes everything except cards `006` and `008` and sets `006`'s `final_score` to `0`, leaving both scores below `70`. The highest-scores query (`ORDER BY final_score DESC, card_num ASC LIMIT 5`) returns both rows (`008` then `006`), so `$highScores` is non-empty and the `else` branch renders a two-row table. The qualifying query (`WHERE final_score >= :qualifyingScore` with `70`) returns no rows, so `$qualifyingResults === []` is true and the `elseif` branch displays `No qualifying results.`.

## 4. Case 6: the name is `<Team & Co>`.

(a) State what is in the page source for this name.
  - In the page source (`Ctrl+U`), `htmlspecialchars` encodes `<Team & Co>` as `&lt;Team &amp; Co&gt;`.

(b) Describe what the browser would do with the name without `htmlspecialchars`.
  - Without `htmlspecialchars`, the browser would treat `<Team & Co>` as HTML markup rather than plain text, parsing `<Team ...>` as a tag and potentially breaking the page layout or injecting HTML/scripts.

## 5. The organiser changes the qualifying score to 75.

(a) Write the old line and the new line of `index.php`.
  - Old line: `$qualifyingScore = 70;`
  - New line: `$qualifyingScore = 75;`

(b) Identify the cards that the qualifying report shows at the start.
  - From the starting rows in `starter.sql`, the cards with `final_score >= 75` in `card_num ASC` order are `001` (82), `003` (90), `005` (90), and `007` (76).