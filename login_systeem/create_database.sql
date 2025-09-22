CREATE DATABASE kennisquiz;
USE kennisquiz;

CREATE TABLE user_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255),
    phone VARCHAR(255),
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE vraag (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vraag VARCHAR(255) NOT NULL,
    antwoorden TEXT NOT NULL,
    juiste_antwoord VARCHAR(255) NOT NULL
);

CREATE TABLE resultaten (
    resultaat_id INT AUTO_INCREMENT PRIMARY KEY,
    vraag_id INT NOT NULL,
    user_id INT NOT NULL,
    is_antwoord_goed TINYINT(1) NOT NULL,
    FOREIGN KEY (vraag_id) REFERENCES vraag(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user_info(id) ON DELETE CASCADE
);
