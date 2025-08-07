# Student Attendance Management System - Backend

This is the backend component of the Student Attendance Management System, built using PHP and MySQL. The application is designed to manage student attendance efficiently and provides a user-friendly interface for faculty and administrators.

## Project Structure

- **config/db.php**: Contains the database connection settings using PDO.
- **controllers/**: 
  - **AuthController.php**: Handles user authentication (login/logout).
  - **StudentController.php**: Manages student-related operations (add/update/retrieve).
  - **AttendanceController.php**: Manages attendance operations (mark/retrieve).
- **models/**:
  - **User.php**: Represents the user model with properties and methods for user operations.
  - **Student.php**: Represents the student model with properties and methods for student operations.
  - **Attendance.php**: Represents the attendance model with properties and methods for attendance operations.
- **routes/**:
  - **auth.php**: Defines routes for authentication actions.
  - **students.php**: Defines routes for student actions.
  - **attendance.php**: Defines routes for attendance actions.
- **public/index.php**: Entry point for the backend application, initializing and handling requests.

## Installation

1. Clone the repository to your local machine.
2. Navigate to the `backend` directory.
3. Update the database connection settings in `config/db.php`.
4. Import the SQL schema from `database/schema.sql` into your MySQL database.
5. Set up a web server (e.g., Apache or Nginx) to serve the `public` directory.

## Features

- User authentication for faculty and administrators.
- Add, update, and view student details.
- Mark and view attendance records for students.
- Responsive UI built with Bootstrap for a seamless user experience.

## Usage

- Access the application through your web server's URL.
- Use the login page to authenticate and access the dashboard.
- Navigate through the dashboard to manage students and attendance records.

## Contributing

Contributions are welcome! Please submit a pull request or open an issue for any enhancements or bug fixes.

## License

This project is licensed under the MIT License. See the LICENSE file for more details.