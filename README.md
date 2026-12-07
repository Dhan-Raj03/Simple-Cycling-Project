# Cit-E Cycling Web Portal

A full-stack web application built for a college Software Engineering assignment. The project simulates a national cycling competition portal where users can register their interest, and event administrators can log in to manage participant data, update scores, and search for club statistics.

## Project Overview

The application is built using vanilla PHP and MySQL, focusing on secure database connections (using PDO), server-side validation, and session management. The UI is styled with custom CSS to provide a clean, responsive experience. 

Originally, all files were kept in a single directory. To follow modern development practices, the project was refactored into a structured architecture separating the frontend views, backend logic, and database exports.

## Features

- **Public Registration**: Users can register their interest for future events. The form includes both front-end and back-end validation to ensure all fields are filled and the email is valid.
- **Admin Authentication**: A secure login system restricts access to the admin dashboard. Sessions are used to protect sensitive pages.
- **Participant Management**: Admins can view a full list of participants, update their power output and distance travelled, and safely delete records using a confirmation step.
- **Search Functionality**: Admins can search for individual participants by first name or surname. They can also search for clubs, which dynamically calculates and displays total and average club statistics (distance and power).
- **Security**: Uses PHP Data Objects (PDO) with prepared statements to prevent SQL injection.

## Tech Stack

- **Language**: PHP 8.x
- **Database**: MySQL
- **Frontend**: HTML5, Custom CSS3
- **Environment**: XAMPP (Apache & MySQL)

## Project Structure

```text
├── frontend/       # UI files (HTML, CSS, and form templates)
├── backend/        # Application logic, PHP sessions, and SQL queries
├── database/       # SQL dump file for database setup
└── .gitignore      # Prevents logs and OS files from being tracked
