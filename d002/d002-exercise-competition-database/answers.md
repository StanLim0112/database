# Build the competition database: my answers

One to three sentences for each answer is enough.

## 1. Part A: write each column of your table, with its type and its rules, and the `id` that MySQL gave each card.

- `id`: `INT NOT NULL AUTO_INCREMENT`, `PRIMARY KEY`
- `card_num`: `CHAR(5) NOT NULL`
- `name`: `VARCHAR(100) NOT NULL`
- `final_score`: `INT NOT NULL`

MySQL gave the eight cards IDs `1` through `8` in insertion order: `001` = 1, `002` = 2, `003` = 3, `004` = 4, `005` = 5, `006` = 6, `007` = 7, `008` = 8.

## 2. Part C: after the corrections, write the rows of each report. Which report changed more, and why? Use the rules of the two reports in your answer.

**Highest scores** (`ORDER BY final_score DESC, card_num ASC LIMIT 5`):
- `009` Hana (95)
- `003` Chen (90)
- `005` Devi (90)
- `001` Aisha (82)
- `007` Farah (76)

**Qualifying results** (`WHERE final_score >= 70 ORDER BY card_num ASC`):
- `001` Aisha (82)
- `002` Ben (74)
- `003` Chen (90)
- `004` Aisha (70)
- `005` Devi (90)
- `007` Farah (76)
- `009` Hana (95)

The qualifying results report changed more: it gained two rows (`002` Ben and `009` Hana) for a total of 7 because it has no `LIMIT` and includes every row with `final_score >= 70`. The **highest scores** report is capped at `LIMIT 5`, so adding `009` Hana (95) simply pushed `004` Aisha (70) off the bottom while keeping the total at 5.

## 3. Part C: choose one row that did not change. Compare its `id` and its values before and after the corrections. Why is it not enough to count the rows to check the corrections?

Card `001` (Aisha) kept the same `id` (`1`), `card_num` (`'001'`), `name` (`'Aisha'`), and `final_score` (`82`) before and after the corrections. Counting rows alone is not enough because deleting one row (`006`) and inserting one row (`009`) keeps the total at 8, hiding mistakes like editing the wrong card or changing a value unintentionally.

## 4. A classmate wrote the correction of card 002 as `UPDATE results SET score = 74 WHERE name = 'Ben';`. It worked today. When would it change the wrong rows? Which `WHERE` is safer, and why?

It would change the wrong rows if another competitor named Ben were added later (just as there are already two Aisha rows in `results`), or if a different Ben card were corrected. Using `WHERE card_num = '002'` (or `WHERE id = 2`) is safer because each card number and primary key `id` uniquely identifies one specific card rather than a name that can repeat.

## 5. A classmate wrote the highest-scores report with `ORDER BY score DESC LIMIT 5` and no second column. Their result has Devi before Chen. Is their report wrong? What can happen on another day?

Yes, their report is wrong because the rule requires the smaller `card_num` to come first when two scores are equal (`003` Chen before `005` Devi). Without `card_num ASC` as a second sort column, MySQL does not guarantee any order for tied rows, so Devi and Chen could swap positions on another day or as rows change.
