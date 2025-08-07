# Student Attendance Management System

## Overview
The Student Attendance Management System is a full-stack web application designed to manage student attendance efficiently. It provides a user-friendly interface for faculty to log in, manage student records, mark attendance, and view attendance reports.

## Features
- **User Authentication**: Secure login and logout functionality for faculty members.
- **Dashboard**: An overview of attendance and student data.
- **Add Student**: A module to input and manage student details.
- **Mark Attendance**: A feature to record attendance for students.
- **View Attendance**: A module to display attendance records for students.

## Technologies Used
- **Backend**: PHP with PDO for database interactions.
- **Database**: MySQL for storing user, student, and attendance data.
- **Frontend**: HTML, CSS (Bootstrap for responsive design), and JavaScript for interactivity.

## Project Structure
```
student-attendance-management-system
├── backend
│   ├── config
│   │   └── db.php
│   ├── controllers
│   │   ├── AuthController.php
│   │   ├── StudentController.php
│   │   └── AttendanceController.php
│   ├── models
│   │   ├── User.php
│   │   ├── Student.php
│   │   └── Attendance.php
│   ├── routes
│   │   ├── auth.php
│   │   ├── students.php
│   │   └── attendance.php
│   ├── public
│   │   └── index.php
│   └── README.md
├── frontend
│   ├── assets
│   │   ├── css
│   │   │   └── styles.css
│   │   └── js
│   │       └── scripts.js
│   ├── views
│   │   ├── login.html
│   │   ├── dashboard.html
│   │   ├── add-student.html
│   │   ├── mark-attendance.html
│   │   ├── view-attendance.html
│   │   └── logout.html
│   ├── components
│   │   ├── navbar.html
│   │   └── footer.html
│   └── README.md
├── database
│   └── schema.sql
└── README.md
```

## Setup Instructions
1. Clone the repository to your local machine.
2. Import the `schema.sql` file into your MySQL database to create the necessary tables.
3. Update the database connection settings in `backend/config/db.php`.
4. Run the application by accessing `backend/public/index.php` in your web browser.

## Contributing
Contributions are welcome! Please feel free to submit a pull request or open an issue for any enhancements or bug fixes.

## License
This project is open-source and available under the MIT License.