# Obituary Management Platform

**Unit:** BSD 322 – Internet Programming II  
**Name:** Habiba Amelia Abigail  
**Admission No:** BCS-03-0076/2025  
**GitHub:** https://github.com/habiba-muse/obituary_platform

---

## About

A web-based obituary submission and management platform built with PHP and MySQL on XAMPP. Users can submit, view, edit, and delete obituaries with photo uploads. Includes full SEO and social media optimisation.

**Tech Stack:** PHP · MySQL · XAMPP (Apache) · HTML5 · CSS3 · JavaScript

---

## Page Overview

### 1. Submit Obituary — `obituary_form.php`

The main form where users submit an obituary. Includes fields for Full Name, Date of Birth, Date of Death, Obituary Content, Author, and an optional photo upload with live preview. JavaScript validates all fields before submission.

```
┌─────────────────────────────────────────────┐
│  MenorialPlatform        Submit | View       │  ← Dark header nav
├─────────────────────────────────────────────┤
│         Submit an Obituary                  │  ← Form header
│  Full Name of Deceased *  [____________]    │
│  Date of Birth *          [____________]    │
│  Date of Death *          [____________]    │
│  Obituary Content *       [____________]    │
│                           [____________]    │
│  Author *                 [____________]    │
│  Photo (optional)         [ Choose file ]   │
│             [ Submit Obituary ]             │  ← Dark button
└─────────────────────────────────────────────┘
```

### 2. View Obituaries — `view_obituaries.php`

Displays all submitted obituaries in a styled table with photo thumbnails, edit and delete buttons, and Facebook / Twitter / WhatsApp share buttons. Paginated at 6 records per page.

```
┌──────────────────────────────────────────────────────┐
│  MenorialPlatform              Submit | View          │
├──────────────────────────────────────────────────────┤
│  All Obituaries   3 obituaries — Page 1 of 1         │
│ ┌────┬───────┬──────────────┬──────┬───────────────┐ │
│ │ #  │ Photo │ Name & Dates │Author│    Actions    │ │
│ ├────┼───────┼──────────────┼──────┼───────────────┤ │
│ │ 1  │  👤   │ John Kamau   │ Jane │ Edit Del FB TW│ │
│ │    │       │ 1945–2024    │      │               │ │
│ ├────┼───────┼──────────────┼──────┼───────────────┤ │
│ │ 2  │  👤   │ Mary Wanjiku │ John │ Edit Del FB TW│ │
│ │    │       │ 1952–2025    │      │               │ │
│ └────┴───────┴──────────────┴──────┴───────────────┘ │
│              « 1  2  Next »                           │
└──────────────────────────────────────────────────────┘
```

### 3. Edit Obituary — `edit_obituary.php`

Pre-filled form for updating an existing obituary. Supports replacing the current photo. Saves changes directly to the database using a prepared statement UPDATE query.

```
┌─────────────────────────────────────────────┐
│  MenorialPlatform        Submit | View       │
├─────────────────────────────────────────────┤
│         ✏️ Edit Obituary                    │  ← Orange header
│  Full Name     [John Kamau Mwangi_______]   │
│  Date of Birth [1945-03-12______________]   │
│  Date of Death [2024-11-20______________]   │
│  Content       [________________________]   │
│  Author        [________________________]   │
│  Photo         [ Current photo ] [Upload]   │
│    [ Cancel ]      [ 💾 Save Changes ]      │
└─────────────────────────────────────────────┘
```

### 4. Database Structure — `obituary_platform.obituaries`

| Column | Type | Constraint |
|---|---|---|
| id | INT | PK, AUTO INCREMENT |
| name | VARCHAR(100) | NOT NULL |
| date_of_birth | DATE | NOT NULL |
| date_of_death | DATE | NOT NULL |
| content | TEXT | NOT NULL |
| author | VARCHAR(100) | NOT NULL |
| photo | VARCHAR(255) | NULL |
| submission_date | DATETIME | DEFAULT NOW() |
| slug | VARCHAR(255) | UNIQUE |

---

## Tasks Completed

| Task | Description | Status |
|---|---|---|
| Task 1 | Environment setup — XAMPP, Apache, MySQL, PHP | ✅ Done |
| Task 2 | Database creation — obituary_platform + obituaries table | ✅ Done |
| Task 3 | HTML form — CSS styled, JS validation, photo upload | ✅ Done |
| Task 4 | Submit script — prepared statements, file upload, error handling | ✅ Done |
| Task 5 | View script — table display, pagination, edit, delete | ✅ Done |
| Task 6 | SEO + Social media — OG tags, Schema.org, sitemap, FB/TW/WA | ✅ Done |
| Task 7 | Testing — client + server validation, edge cases, cross-browser | ✅ Done |

---

## Features

- Submit obituaries with photo upload (JPG, PNG, GIF — max 5MB)
- JavaScript client-side validation with real-time inline errors
- PHP server-side validation (second security layer)
- SQL injection protection via prepared statements
- XSS protection via htmlspecialchars() on all output
- Paginated obituary listing (6 per page)
- Edit existing obituaries with photo replacement
- Delete with confirmation modal (prevents accidental deletion)
- SEO meta tags on all pages (title, description, keywords)
- Open Graph tags for Facebook and social media sharing
- Twitter Card tags
- Schema.org structured data (JSON-LD)
- Social sharing buttons: Facebook, Twitter, WhatsApp
- Canonical tags to prevent duplicate content
- XML sitemap for search engine submission

---

## Project Files

| File | Task | Purpose |
|---|---|---|
| `setup.sql` | Task 2 | Creates database and obituaries table |
| `db_connect.php` | Task 1 | Connects PHP to MySQL |
| `obituary_form.php` | Task 3 | HTML form for submitting obituaries |
| `submit_obituary.php` | Task 4 | Handles form submission and database insert |
| `view_obituaries.php` | Task 5 & 6 | Displays all obituaries with edit, delete, share |
| `edit_obituary.php` | Task 5 | Edit and update an existing obituary |
| `sitemap.xml` | Task 6 | XML sitemap for search engines |
| `uploads/` | Task 4 | Stores uploaded photos |

---

## Setup Instructions

1. Open phpMyAdmin at `http://localhost/phpmyadmin`
2. Click the SQL tab and run the contents of `setup.sql`
3. Copy the `obituary_platform` folder to `C:\xampp\htdocs\`
4. Start Apache and MySQL in XAMPP Control Panel
5. Visit `http://localhost/obituary_platform/obituary_form.php`

---

## Security

- Prepared statements on all database queries (prevents SQL injection)
- `mime_content_type()` used for file type validation (not just extension)
- 5MB file size limit enforced on uploads
- `htmlspecialchars()` on all output (prevents XSS)
- Server-side validation on every form submission
- Confirmation modal before any delete action
