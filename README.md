# Futurize – Career Counseling Website.

## Overview

**Futurize** is a career counseling web application built using **HTML, CSS, JavaScript, and PHP**.
The purpose of the website is to help students get career suggestions based on their interests and answers to a quiz.

Users can create an account, log in, take a career quiz, and receive a suggested career path based on their responses.



## Features

* User **registration and login** with email and password
* **Secure authentication**: passwords hashed with bcrypt (`password_hash`), all queries use prepared statements (safe from SQL injection), session ID regenerated on login
* **Career quiz** with a progress bar and keyboard navigation
* **Career suggestions** scored across 7 fields (tech, business, creative, science, education, law, trades)
* **Logout** that ends the session
* Simple and clean user interface


## How the Website Works

### 1. Registration

New users first create an account by registering on the website.
Their **name, email and hashed password are stored in the database**. Each email can register only once.

### 2. Login

After registration, users **log in with their email and password**.
Once authenticated, they are redirected to the dashboard.

### 3. Career Quiz

Logged-in users take a **career quiz** that contains multiple questions about their interests, preferences, and skills.

### 4. Answer Processing

Each answer adds points to one career field. The quiz (JavaScript, in the browser) adds up the points and picks the field(s) with the highest score.

### 5. Career Suggestion

After the quiz, the website **shows the best-fit career field(s)** with suggestions, and the user can retake the quiz.

### 6. Logout

Users can log out of the system, which **ends the session and returns them to the login page**.


## Technologies Used

* **HTML** – Structure of the website
* **CSS** – Styling and layout
* **JavaScript** – Client-side interaction
* **PHP** – Backend logic and authentication
* **MySQL** – Database for storing user information

## How to Run Locally (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this folder to `C:\xampp\htdocs\futurize`.
3. Open http://localhost/phpmyadmin → **Import** → choose `database.sql` → **Go**.
4. Open http://localhost/futurize in your browser.

Database settings are in `db.php` (default: user `root`, no password, database `futurize_db`).

## Project Purpose

This project was built during my **internship at iThub (Dec 2025 – Jan 2026)**, and improved later (new design, login-protected quiz). It demonstrates full-stack web development skills, including:

* Frontend development
* Backend programming
* User authentication
* Database integration


## Future Improvements

Possible improvements for the project:

* Save quiz results per user
* Admin panel to view registered users
* More advanced career recommendation algorithm
* Additional quizzes and career categories
* User progress tracking
* AI-based career suggestions



