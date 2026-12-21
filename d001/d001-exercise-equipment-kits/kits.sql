-- The kits table of the coding club.
-- Write your DROP TABLE IF EXISTS and your CREATE TABLE below.
-- Then write the INSERT of the three kit cards A, B and C.
-- Run this file at the mysql> prompt with: SOURCE kits.sql;

-- Created a new database for the exercise (Already created so I commented it)
-- CREATE DATABASE IF NOT EXISTS club_kits;
-- USE club_kits;

DROP TABLE IF EXISTS equipments;

CREATE TABLE equipments (
  id INT NOT NULL AUTO_INCREMENT,
  label VARCHAR(80) NOT NULL,
  cabinet_code CHAR(5) NOT NULL,
  pieces INT NOT NULL,
  availability INT NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
--   pieces is always 0 or more as a check
  CHECK (pieces >= 0),
  CHECK (availability IN (0, 1))
);

INSERT INTO equipments (label, cabinet_code, pieces, availability)
VALUES ('Cable kit', '007', 3, 1);

INSERT INTO equipments (label, cabinet_code, pieces, availability)
VALUES ('Cable kit', '010', 12, 0);

INSERT INTO equipments (label, cabinet_code, pieces)
VALUES ('Tool kit', '007', 4);

-- No label
-- INSERT INTO equipments (label, cabinet_code, pieces, availability)
-- VALUES (NULL, '007', 2, 1);

-- SELECT * FROM equipments;

-- -- Avail value = 2
-- INSERT INTO equipments (label, cabinet_code, pieces, availability)
-- VALUES ('Sensor kit', '012', 5, 2);

-- SELECT * FROM equipments;

-- Valid Kit
-- INSERT INTO equipments (label, cabinet_code, pieces, availability)
-- VALUES ('Soldering kit', '015', 6, 1);

-- SELECT * FROM equipments;

-- -- Wrong kit that is different (pieces = NULL)
-- INSERT INTO equipments (label, cabinet_code, pieces, availability)
-- VALUES ('Meter kit', '020', NULL, 1);

-- SELECT * FROM equipments;

