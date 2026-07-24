# Obituary Management Platform
**Unit:** BSD 322 – Internet Programming II
**Name:** Habiba Amelia Abigail
**Admission No:** BCS-03-0076/2025

---

## Project Overview

A web-based obituary submission and management platform built with PHP and MySQL (XAMPP).
The platform allows users to submit, view, edit, and delete obituaries, with full SEO and
social media optimisation features.

---

## Framework Used
PHP (server-side scripting) with MySQL database running on XAMPP (Apache).

---

## Project Files

| File | Task | Purpose |
|---|---|---|
| `setup.sql` | Task 2 | Creates the database and obituaries table |
| `db_connect.php` | Task 1 & 4 | Connects PHP to the MySQL database |
| `obituary_form.php` | Task 3 | HTML form for submitting obituaries |
| `submit_obituary.php` | Task 4 | Handles form submission and database insertion |
| `view_obituaries.php` | Task 5 & 6 | Displays all obituaries with pagination, edit, delete, and share |
| `edit_obituary.php` | Task 5 | Edit and update an existing obituary |
| `sitemap.xml` | Task 6 | XML sitemap for search engine submission |
| `uploads/` | Task 4 | Folder where uploaded photos are stored |

---

## Setup Instructions

### 1. Requirements
- XAMPP installed with Apache and MySQL running

### 2. Database Setup
- Open phpMyAdmin: `http://localhost/phpmyadmin`
- Click the SQL tab
- Paste and run the contents of `setup.sql`

### 3. Copy Project to XAMPP
- Copy the `obituary_platform` folder to `C:\xampp\htdocs\`
- Final path: `C:\xampp\htdocs\obituary_platform\`

### 4. Access the Application
- Submit form: `http://localhost/obituary_platform/obituary_form.php`
- View obituaries: `http://localhost/obituary_platform/view_obituaries.php`

---

## Features Implemented

### Task 1 - Environment Setup
- XAMPP used as the local development environment
- MySQL database service running locally
- PHP used as the server-side scripting language

### Task 2 - Database Creation
- Database: `obituary_platform`
- Table: `obituaries` with columns: id, name, date_of_birth, date_of_death, content, author, photo, submission_date, slug

### Task 3 - HTML Form
- Fields: Name, Date of Birth, Date of Death, Content, Author, Photo
- Method: POST, Action: submit_obituary.php
- CSS styling for visual appeal
- JavaScript validation (client-side) before submission
- Real-time inline error messages
- Live photo preview before submission

### Task 4 - Backend Submission Script
- Captures all form data server-side
- Validates data server-side (second layer of security)
- Handles photo file upload with type and size validation
- Generates unique slug for each obituary
- Inserts data using prepared statements (SQL injection safe)
- Redirects with success or error status messages
- Full error handling for database failures

### Task 5 - Backend Retrieval Script
- Retrieves all records from obituaries table
- Displays data in a styled HTML table
- Shows photo thumbnails in the table
- Pagination: 6 records per page
- Edit button: opens pre-filled edit form
- Delete button: confirmation modal before deletion
- Deletes associated photo file on record deletion

### Task 6 - SEO and Social Media Optimisation
- Meta tags: title, description, keywords on all pages
- Semantic HTML tags used throughout (header, main, nav, footer)
- Schema.org structured data (JSON-LD) on all pages
- Open Graph tags for Facebook and social media sharing previews
- Twitter Card tags
- Social media sharing buttons: Facebook, Twitter, WhatsApp
- Canonical tags on all pages to prevent duplicate content
- XML sitemap (sitemap.xml) for search engine submission
- robots meta tag to control indexing

---

## Security Features
- Prepared statements used on all database queries (prevents SQL injection)
- Server-side validation on all form submissions
- File type validation using mime_content_type() for photo uploads
- File size limit (5MB) enforced on uploads
- htmlspecialchars() used on all output (prevents XSS attacks)
- Confirmation modal before any delete action

---

## Cross-Browser Compatibility (Task 7)
- Uses standard HTML5 and CSS3 supported across all modern browsers
- Tested on Chrome, Firefox, Edge
- Responsive layout using flexbox and CSS grid
- No browser-specific CSS properties used

---

## GitHub Repository
https://github.com/habiba-muse/obituary_platform
