CREATE DATABASE IF NOT EXISTS jobsite_tracker;

USE jobsite_tracker;

CREATE TABLE IF NOT EXISTS work_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    jobsite VARCHAR(100) NOT NULL,
    floor VARCHAR(20) NOT NULL,
    work_category VARCHAR(50) NOT NULL,
    work_description VARCHAR(500) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending'
);