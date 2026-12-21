# Record equipment kits: my answers

One to three sentences for each answer is enough.

## 1. Write your table: for each column, its name, its type and its rules, and why this type keeps the fact of the card.

| Column | Type | Rules / Constraints | Why this type keeps the fact of the card |
| --- | --- | --- | --- |
| `id` | `INT` | `NOT NULL`, `AUTO_INCREMENT`, `PRIMARY KEY` | Generates a unique kit ID automatically so renaming a kit or moving its cabinet keeps the same identity. |
| `label` | `VARCHAR(80)` | `NOT NULL` | Stores variable-length kit names (allowing duplicates across kits) while requiring a label on every row. |
| `cabinet_code` | `CHAR(5)` | `NOT NULL` | Stores text rather than a number so leading zeros in codes like `007` and `010` are preserved. |
| `pieces` | `INT` | `NOT NULL` | Stores the kit's piece count as a required whole number without a default that could hide missing data. |
| `availability` | `INT` | `NOT NULL`, `DEFAULT 1`, `CHECK (availability IN (0, 1))` | Records borrowable status as `1` or `0`, defaults omitted values (like Card C) to `1`, and blocks invalid values. |

## 2. Your four tries of step 4: for each try, write the statement, your prediction, what MySQL did, and the rule that decided it.

## 2. Your four tries of step 4: for each try, write the statement, your prediction, what MySQL did, and the rule that decided it.

| Try | Statement | Prediction | What MySQL did | Rule that decided it |
| --- | --- | --- | --- | --- |
| 1 | `INSERT INTO equipments (label, cabinet_code, pieces, availability) VALUES (NULL, '007', 2, 1);` | Rejected because `label` cannot be empty (`NULL`). | Returned `ERROR 1048 (23000): Column 'label' cannot be null` and did not add a row. | `NOT NULL` on `label`. |
| 2 | `INSERT INTO equipments (label, cabinet_code, pieces, availability) VALUES ('Sensor kit', '012', 5, 2);` | Rejected because `availability` only allows `0` or `1`. | Returned `ERROR 3819 (HY000): Check constraint 'equipments_chk_1' is violated.` and did not add a row. | `CHECK (availability IN (0, 1))`. |
| 3 | `INSERT INTO equipments (label, cabinet_code, pieces, availability) VALUES ('Soldering kit', '015', 6, 1);` | Accepted as a new valid kit row with generated `id` `4`. | Inserted row `4` (`Soldering kit`, `015`, `6`, `1`) into `equipments`. | Valid data matching all column types and constraints (`AUTO_INCREMENT` assigned `4`). |
| 4 | `INSERT INTO equipments (label, cabinet_code, pieces, availability) VALUES ('Meter kit', '020', NULL, 1);` | Rejected because `pieces` is required and cannot be `NULL`. | Returned `ERROR 1048 (23000): Column 'pieces' cannot be null` and did not add a row. | `NOT NULL` on `pieces`. |

## 3. The table has three rows, and card B has 12 pieces. How many kits does the club have, and how many pieces? Which part of the table tells you each number?

The club has 3 kits and 19 pieces in total (3 + 12 + 4). The number of rows in the table tells you the number of kits (one row equals one kit), and the sum of the pieces column tells you the total number of pieces across all kits.

## 4. The club renames card A to "Network kit". Which values of its row change, and which value stays the same? Why does the club need that value?

The label value changes from Cable kit to Network kit, while id (1) stays the same along with cabinet_code (007), pieces (3), and availability (1). The club needs id to stay the same because it is the primary key that uniquely identifies that kit row in the database even after its label is updated.

## 5. A classmate made the cabinet code `INT` and says: "It is fine, I can add the zeros again on the page." What is wrong with this? Give one cabinet code that shows it.

Using INT for cabinet_code throws away leading zeros when the database stores the number, so the page cannot reliably tell which zeros were part of the original code and which were just padding. For example, 007 becomes 7 in INT, and if the page pads to three digits, 007 looks right, while a code like 0070 (if four-character codes exist) or 07 vs 007 becomes ambiguous without the original text.

