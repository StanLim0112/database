-- The accounts table of the competition board.
-- Write your DROP TABLE IF EXISTS and your CREATE TABLE below.
-- Run this file at the mysql> prompt, in the database competition_results, with: SOURCE accounts.sql;
-- It must not change the table results.

DROP TABLE IF EXISTS accounts;

CREATE TABLE accounts (
    id INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(30) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    PRIMARY KEY(id),
    UNIQUE(username),
    UNIQUE(email)
);