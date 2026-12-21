-- The two reports of the competition.
-- Write one SELECT for each report below.
-- Run this file at the mysql> prompt with: SOURCE reports.sql;

-- Highest scores
SELECT card_num, name, final_score FROM results ORDER BY final_score DESC, card_num ASC LIMIT 5;

-- Qualifying results

SELECT card_num, name, final_score FROM results WHERE final_score >= 70 ORDER BY card_num ASC;