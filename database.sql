CREATE DATABASE IF NOT EXISTS blog;

USE blog;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password) VALUES
('demo', '$2y$10$wRflzWFhd9BEO1hWUBYx3OXR2Dayfx7bNLd7d/6pl.eDwSjsZEPnG');
-- password hash corresponds to: demo123

INSERT INTO posts (title, content) VALUES
('Morning Routine', 'Started the day with tea and a walk.'),
('Travel Notes', 'A short trip to the hills last weekend.'),
('Cooking Diary', 'Tried a simple pasta recipe at home.'),
('Weekend Plans', 'Planning to relax and watch a movie.'),
('Daily Journal', 'Work was busy but productive.'),
('Book Corner', 'Finished reading a novel and enjoyed the story.'),
('Fitness Log', 'Went for jogging in the park, felt refreshed.'),
('Evening Thoughts', 'Had a nice chat with friends over coffee.'),
('Learning Note', 'Practicing PHP daily improves my coding confidence.'),
('Simple Joys', 'Watched the sunset, a calming experience.'),
('Sunday Recap', 'Spent time with family and enjoyed home cooked meals.');