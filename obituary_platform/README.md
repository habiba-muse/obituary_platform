# Obituary Management Platform
**BSD 322 – Internet Programming II**
**Name:** Habiba Amelia Abigail
**Adm No:** BCS-03-0076/2025

---

## About
A web-based obituary submission and management system built with PHP and MySQL (XAMPP).

---

## Project Files

| File | Purpose |
|---|---|
| `db_connect.php` | Connects to the MySQL database |
| `obituary_form.php` | HTML form for submitting obituaries |
| `submit_obituary.php` | Handles form submission and inserts data |
| `view_obituaries.php` | Displays all obituaries with pagination |
| `setup.sql` | SQL to create the database and table |
| `sitemap.xml` | XML sitemap for SEO |

---

## Setup Instructions

### 1. Requirements
- XAMPP (Apache + MySQL running)

### 2. Database Setup
- Open phpMyAdmin at `http://localhost/phpmyadmin`
- Click the **SQL** tab
- Paste and run the contents of `setup.sql`

### 3. Run the Project
- Copy the `obituary_platform` folder into `C:\xampp\htdocs\`
- Open browser and go to: `http://localhost/obituary_platform/obituary_form.php`

---

## Features
- Submit obituaries via validated HTML form
- JavaScript client-side validation
- PHP server-side validation
- Data stored in MySQL with prepared statements (SQL injection safe)
- Paginated obituary listing (5 per page)
- SEO meta tags (title, description, keywords)
- Open Graph tags for social media sharing
- Schema.org structured data
- Facebook and Twitter share buttons
- Canonical tags
- XML Sitemap

---

## Database Structure

**Database:** `obituary_platform`
**Table:** `obituaries`

| Column | Type |
|---|---|
| id | INT, PK, AUTO INCREMENT |
| name | VARCHAR(100) |
| date_of_birth | DATE |
| date_of_death | DATE |
| content | TEXT |
| author | VARCHAR(100) |
| submission_date | DATETIME (default now) |
| slug | VARCHAR(255), UNIQUE |
