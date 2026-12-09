CREATE DATABASE dbtp10;
USE dbtp10;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    rating INT NOT NULL DEFAULT 0,
    problem_score INT NOT NULL DEFAULT 0
);

CREATE TABLE problems (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    difficulty VARCHAR(50) NOT NULL,
    score INT NOT NULL
);

CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    problem_id INT NOT NULL,
    status VARCHAR(20) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (problem_id) REFERENCES problems(id)
);

CREATE TABLE testcases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    problem_id INT NOT NULL,
    input TEXT NOT NULL,
    expected_output TEXT NOT NULL,
    FOREIGN KEY (problem_id) REFERENCES problems(id)
);

INSERT INTO users (username, rating, problem_score) VALUES
    ('andi_dev', 1200, 100),
    ('budi_codes', 950, 50),
    ('citra_algo', 1450, 150);

INSERT INTO problems (title, difficulty, score) VALUES
    ('Jumlah Dua Bilangan', 'Easy', 50),
    ('Luas Persegi Panjang', 'Easy', 100);

INSERT INTO submissions (user_id, problem_id, status) VALUES
    (1, 1, 'Accepted'),
    (2, 1, 'Wrong Answer'),
    (2, 2, 'Accepted'),
    (3, 2, 'Accepted');

INSERT INTO testcases (problem_id, input, expected_output) VALUES
    (1, '3 5', '8'),
    (1, '-2 7', '5'),
    (1, '0 0', '0'),
    (2, '4 6', '24'),
    (2, '1 9', '9'),
    (2, '0 5', '0');