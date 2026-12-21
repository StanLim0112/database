-- The workshop registrations of the coding club, as they are today.
-- Run it at the mysql> prompt with: SOURCE start.sql;
-- It makes the database club_registrations, and in it the table registrations with two rows.
-- If the table already exists, this file deletes it and all its rows first,
-- so you can run it again to start the exercise again.

CREATE DATABASE IF NOT EXISTS club_registrations;

USE club_registrations;

DROP TABLE IF EXISTS registrations;

CREATE TABLE registrations (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(80) NOT NULL,
  workshop VARCHAR(80) NOT NULL,
  PRIMARY KEY (id)
);

INSERT INTO registrations (name, workshop)
VALUES ('Aisha', 'Web design'), ('Ben', 'Robotics');
