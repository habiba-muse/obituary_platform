-- Run this in phpMyAdmin SQL tab

CREATE DATABASE IF NOT EXISTS obituary_platform;

USE obituary_platform;

DROP TABLE IF EXISTS obituaries;

CREATE TABLE obituaries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    date_of_death DATE NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(100) NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    submission_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    slug VARCHAR(255) UNIQUE NOT NULL
);
