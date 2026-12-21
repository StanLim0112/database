-- 1. Meeting view
SELECT title FROM tasks WHERE is_complete = 0 ORDER BY id DESC LIMIT 2;

-- 2. Both rooms are booked
UPDATE tasks SET is_complete = 1 WHERE title = 'Book the room';