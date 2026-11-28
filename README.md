# Student Task Manager

## Project Description

Student Task Manager is a web application developed for CS 2450 Software Engineering. It helps college students organize assignments by recording the assignment name, class, and due date.

## Technologies Used

- PHP
- HTML
- CSS
- XAMPP (Apache and PHP)

## Project Structure

- `assignment/` – Assignment class and assignment management service.
- `canvas_import/` – Canvas import service placeholder.
- `data/` – Assignment repository.
- `docs/` – Project documentation.
- `task_list/` – Task list class and service.
- `web_ui/` – Web interface and CSS.
- `README.md` – Project instructions.
- `.gitignore` – Files excluded from Git.

## Requirements

- Windows computer
- XAMPP with Apache and PHP
- Web browser

## How to Run the Project

1. Install and open XAMPP.
2. Start Apache using the XAMPP Control Panel.
3. Copy the `Student-Task-Manager` project folder into the XAMPP `htdocs` folder.
4. Open a web browser.
5. Visit:

   `http://localhost/Student-Task-Manager/web_ui/`

6. The Student Task Manager page should appear.

## How to Test

1. Enter an assignment name.
2. Enter a class name.
3. Select a due date.
4. Click **Add Assignment**.
5. Confirm that the success message and assignment appear in the table.
6. Leave a required field empty and submit again to test the validation message.
7. Click **Mark Complete** beside an incomplete assignment.
8. Confirm that its status changes to **Completed**.

## Current Prototype Features

- Add an assignment.
- Validate required assignment information.
- Display saved assignments in a table.
- Store assignments during the PHP session.
- Display a clear error when required information is missing.
- Mark assignments as completed through the web interface.

## Not Yet Implemented

- Full Canvas calendar integration.
- Filtering assignments by class through the web interface.
- A separate view showing only incomplete assignments.

## Notes

This is a working prototype for the CS 2450 Software Engineering project. Assignment data is stored in the PHP session and is not permanent database storage.