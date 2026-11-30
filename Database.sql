
CREATE DATABASE careernest_ai;

USE careernest_ai;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    education VARCHAR(255) NOT NULL,
    skills TEXT NOT NULL,
    interests TEXT NOT NULL,
    experience VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE career_recommendations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    career_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
);
