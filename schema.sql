CREATE DATABASE task_dashboard;

USE task_dashboard;

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(30) NOT NULL,
    due_date DATE NOT NULL
);