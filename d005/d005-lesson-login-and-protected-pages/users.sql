-- The accounts of the coding club, from D004.
-- Run it at the mysql> prompt, in the database club_tasks, with: SOURCE users.sql;
-- It deletes the table users and all its accounts, and makes it again, empty.

DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT,
  username VARCHAR(30) NOT NULL,
  email VARCHAR(254) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE (username),
  UNIQUE (email)
);
