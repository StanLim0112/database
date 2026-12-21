-- The corrections of the organiser.
-- Write one statement for each correction below, each with its SELECT before it.
-- Run each statement at the mysql> prompt, one at a time.

-- 1st Correction
SELECT * FROM results WHERE card_num = '002';
UPDATE results SET final_score = 74 WHERE card_num = '002';

-- 2nd Correction
SELECT * FROM results WHERE card_num = '006';
DELETE FROM results WHERE card_num = '006';

-- 3rd Correction
INSERT INTO results (card_num, name, final_score) VALUES ('009', 'Hana', 95);