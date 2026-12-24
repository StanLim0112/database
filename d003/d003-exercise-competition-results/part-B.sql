-- Ignore this page, I created it for my own testing and to keep it for future reference
-- Case 1
UPDATE results SET final_score = 74 WHERE card_num = '002';
DELETE FROM results WHERE card_num = '006';
INSERT INTO results (card_num, name, final_score) VALUES ('009', 'Hana', 95);

-- Case 2
-- To remove the rest without removing 1,2,3 (NOT IN)
DELETE FROM results WHERE card_num NOT IN ('001', '002', '003');

-- Case 3
UPDATE results SET final_score = 70 WHERE card_num = '008';

-- Case 4
DELETE FROM results WHERE card_num NOT IN ('006', '008');
UPDATE results SET final_score = 0 WHERE card_num = '006';

-- Case 5
DELETE FROM results;

-- Case 6
UPDATE results SET name = '<Team & Co>' WHERE card_num = '001';