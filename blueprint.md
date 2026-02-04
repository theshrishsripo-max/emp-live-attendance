# Live Attendance Web App Blueprint

## 1. Project Overview

This document outlines the development plan for a simple, single-page Live Attendance web application built with Laravel. The application will allow for adding employees, tracking their attendance for a selected date, and displaying a summary of attendance data. The focus is on a clean, professional, and mobile-friendly user interface.

## 2. Core Features

- **Employee Management:**
  - Add a new employee with just a name.
  - Display a list of all employees.
- **Attendance Tracking:**
  - Select a date to view and mark attendance.
  - Mark each employee as "Present" or "Absent" using a toggle or button.
- **Attendance Summary:**
  - Display a real-time count of total employees, the number of present employees, and the number of absent employees.
- **Heartbeat API:**
  - A set of API endpoints to handle creating employees and updating attendance records without requiring a full page reload.

## 3. Application Structure (MVC)

- **Models:**
  - `Employee`: Represents an employee with a `name`.
  - `Attendance`: Records attendance with `employee_id`, `date`, and `status` (`Present` or `Absent`).
- **Controller:**
  - `AttendanceController`: Manages all application logic, including:
    - Displaying the main view with employee and attendance data.
    - Handling the addition of new employees.
    - Managing the marking of attendance.
- **Views:**
  - A single Blade template (`attendance.blade.php`) will render the entire user interface.
- **Routes:**
  - Web routes (`routes/web.php`) for the main page.
  - API routes (`routes/api.php`) for the "Heartbeat API" to handle asynchronous actions.

## 4. UI/UX Design

- **Layout:** A mobile-first, responsive design that adapts to various screen sizes.
- **Styling:** A modern and clean aesthetic with a soft color palette, ample spacing, and readable fonts.
- **Components:**
  - **Cards:** Employee information and attendance status will be displayed in individual cards.
  - **Buttons/Toggles:** Interactive elements for marking attendance.
  - **Date Picker:** An intuitive way to select the attendance date.
- **Iconography:** Use of icons to enhance usability and visual appeal.

## 5. Development Plan

1.  **Database Setup:**
    - Create migrations for the `employees` and `attendances` tables.
    - Run the migrations to update the database schema.
2.  **Model & Controller Creation:**
    - Generate the `Employee` and `Attendance` models.
    - Generate the `AttendanceController`.
3.  **Route Definition:**
    - Define the necessary web and API routes.
4.  **Backend Logic:**
    - Implement the methods in `AttendanceController` to handle all functionalities.
5.  **Frontend Development:**
    - Create the `attendance.blade.php` view.
    - Style the view with CSS.
    - Add JavaScript for API interactions and dynamic UI updates.
6.  **Testing & Refinement:**
    - Thoroughly test all features.
    - Ensure all buttons and interactive elements work as expected.

This plan establishes a clear path for developing the Live Attendance web application, ensuring all requirements are met while adhering to Laravel best practices.
