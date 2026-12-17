# Jobsite Work Request Tracker

I made this app for CIS 344 Homework 4. The idea came from construction work, where a foreman might need to tell the office about a repair or a task that still needs to be done. I wanted to make a simple form where they could enter the details and see the request on the same page.

## Setup

Run `database.sql` in MySQL to create the database and the `work_requests` table. Enter your local MySQL login in `db.php`, start Apache in XAMPP, and open `http://localhost/jobsite-tracker/index.php`.

In db.php, replace jobsite_app and YOUR_LOCAL_PASSWORD with your own MySQL username and password. Use an account that can read and add rows in jobsite_tracker.

## How it works

The form asks for the jobsite, floor, work category, and a short description. When you click **Submit Request**, PHP checks that all four fields are filled in and uses a prepared statement to save the request to MySQL. MySQL gives the request its own number and sets the status to **Pending**. A confirmation message appears after the request is saved.

## What I added

I added a **Submitted Requests** table below the form. It shows the newest requests first, so the office can quickly see what came in and where the work is needed. I also used a blue theme and added spacing between the columns to make the list easier to read.

## Example

For a test request, I entered **Midtown Hotel**, **Floor 12**, and **Drywall**. The description was **“Patch ceiling near elevator.”** The request showed up in the table with the status **Pending**.

## Screenshot

![Jobsite Work Request Tracker](SCREENSHOTS%20/tracker-screenshot.png)