-- The task list of the coding club at the start of D002.
-- Run it at the mysql> prompt, in the database club_tasks, with: SOURCE tasks.sql;
-- It deletes the table tasks and all its rows, and makes it again with four jobs.
-- Run it again each time that you want to start again.

DROP TABLE IF EXISTS tasks;

CREATE TABLE tasks (
  id INT NOT NULL AUTO_INCREMENT,
  title VARCHAR(120) NOT NULL,
  is_complete INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  CHECK (is_complete IN (0, 1))
);

INSERT INTO tasks (title, is_complete)
VALUES ('Book the room', 0), ('Print name tags', 1), ('Test the projector', 0),
       ('Book the room', 0);

-- Challenge
-- INSERT INTO tasks (title) VALUES ('Buy snacks'), ('Charge the laptops');
