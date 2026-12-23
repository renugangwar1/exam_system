# Online Exam System

A Laravel app for running multiple-choice exams online. An admin uploads a question paper from Excel, students take the exam in the browser, and the app marks it and works out ranks. Students see their result once the admin publishes it.

## Features

**Admin**

- Upload a question paper as an Excel or CSV file, using a downloadable template
- Turn each exam on or off for students
- View submitted attempts with scores and ranks
- Publish or unpublish the results of an exam
- Download a student's answer sheet as a PDF
- View and delete students and submissions

**Student**

- Register and get a roll number automatically
- See the exams that are open and take each one once
- See the score and rank after the results are published

## Built with

- PHP 8.1+ and Laravel 10
- MySQL
- Blade and Bootstrap
- [Laravel Excel](https://laravel-excel.com) for reading question papers
- [Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf) for answer sheets

## Setup

You need PHP 8.1 or newer (with the `gd` and `zip` extensions), Composer and MySQL.

1. Get the code and install the packages:

   ```bash
   git clone https://github.com/renugangwar1/exam_system.git
   cd exam_system
   composer install
   ```

2. Create your settings file and app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Create an empty MySQL database, then set its name and login in `.env`:

   ```env
   DB_DATABASE=exam_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Create the tables and the first admin account:

   ```bash
   php artisan migrate --seed
   ```

5. Start the app and open <http://127.0.0.1:8000>:

   ```bash
   php artisan serve
   ```

The admin login is set in [`database/seeders/AdminUserSeeder.php`](database/seeders/AdminUserSeeder.php). **Change the email and password there before you run step 4** on any computer other people can reach.

## Running an exam

1. Log in as admin and open **Create Exam**.
2. Download the template, fill in your questions and upload it with a title.
3. Turn the exam on so students can see it.
4. Students register, log in and submit their answers.
5. Open **View Results** and publish them.

### Question paper format

The first row is the heading and is skipped. Each row after it is one question:

| Question | Option A | Option B | Option C | Option D | Correct Answer | Marks |
| :-- | :-- | :-- | :-- | :-- | :-- | :-- |
| What is the capital of India? | Mumbai | Delhi | Kolkata | Chennai | B | 1 |

`Correct Answer` must be A, B, C or D.

## Good to know

- Exams have no time limit yet.
- Students see their rank so far as soon as they submit. The score and final rank appear after the results are published.
- Every question must be answered before the exam can be submitted.
- Each exam gets its own table for attempts (`exam_attempt_<id>`), created when the first student starts it. This part needs MySQL or MariaDB.
