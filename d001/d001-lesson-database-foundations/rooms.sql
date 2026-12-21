DROP TABLE IF EXISTS rooms;

CREATE TABLE rooms (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(60) NOT NULL,
  seats INT NOT NULL,
  has_projector INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  CHECK (has_projector IN (0, 1))
);

-- INSERT INTO rooms (name, seats, has_projector) VALUES ('Lab 3', 30, 1);
-- INSERT INTO rooms (name, seats) VALUES ('Room 101', 24);
-- INSERT INTO rooms (name, seats, has_projector) VALUES ('Hall', 120, 2);
-- INSERT INTO rooms (name, seats) VALUES (NULL, 10);
-- INSERT INTO rooms (name) VALUES ('Library');
-- SELECT * FROM rooms;