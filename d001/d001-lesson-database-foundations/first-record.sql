-- The first saved task of the coding club.
-- Run it at the mysql> prompt with: SOURCE first-record.sql;
-- It makes the database club_tasks, and in it a table tasks with one row.
-- If the table tasks already exists, this file deletes it and all its rows first.
-- You learn each statement of this file in the lesson.

CREATE DATABASE IF NOT EXISTS club_tasks;

USE club_tasks;

DROP TABLE IF EXISTS tasks;

CREATE TABLE tasks (
  id INT NOT NULL AUTO_INCREMENT,
  title VARCHAR(120) NOT NULL,
  is_complete INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  CHECK (is_complete IN (0, 1))
);

INSERT INTO tasks (title, is_complete) VALUES ('Book the room', 0);
