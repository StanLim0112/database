-- The competition table of the coding club.
-- Write your DROP TABLE IF EXISTS, your CREATE TABLE and the INSERT of the eight cards below.
-- Run this file at the mysql> prompt, in the database competition_results, with: SOURCE competition.sql;

-- CREATE DATABASE IF NOT EXISTS competition_results;
-- USE competition_results;

DROP TABLE IF EXISTS results;

CREATE TABLE results (
  id INT NOT NULL AUTO_INCREMENT,
--   Made it 5 just for my own buffer, I know it's 3, but used CHAR instead of VARCHAR
  card_num CHAR(5) NOT NULL,
  name VARCHAR(100) NOT NULL,
  final_score INT NOT NULL,
  PRIMARY KEY (id)
);

INSERT INTO results (card_num, name, final_score) VALUES 
  ('001', 'Aisha', 82),
  ('002', 'Ben', 65),
  ('003', 'Chen', 90),
  ('004', 'Aisha', 70),
  ('005', 'Devi', 90),
  ('006', 'Evan', 48),
  ('007', 'Farah', 76),
  ('008', 'Gita', 69);
