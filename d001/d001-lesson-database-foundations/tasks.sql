DROP TABLE IF EXISTS tasks;

CREATE TABLE tasks (
  id INT NOT NULL AUTO_INCREMENT,
  title VARCHAR(120) NOT NULL,
  is_complete INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  CHECK (is_complete IN (0, 1))
);

INSERT INTO tasks (title, is_complete)
VALUES ('Book the room', 0), ('Print name tags', 1), ('Test the projector', 0);
