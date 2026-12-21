# EventHub – Event Registration Website

## 1. Project Description

EventHub is a web-based Event Registration Website developed to make event discovery and registration simple and convenient. It allows users to explore different events, view event information, and register for their preferred events by submitting their personal details through an online registration form.

The website provides a simple and user-friendly interface with event categories, registration forms, input validation, and database integration. Registered participants' details are securely stored in a MySQL database, making it easier to maintain and manage registration records.

The website is deployed using InfinityFree hosting and can be accessed through a web browser.

## 2. Objectives

- To develop a user-friendly event registration website.
- To display different events and their details.
- To allow users to register for upcoming events online.
- To validate user information before submitting the form.
- To store participant details in a MySQL database.
- To make event registration accessible from different devices.

## 3. Features

- **Home Page:** Provides an introduction to EventHub and navigation to different sections.
- **Events Page:** Displays available events with their descriptions and status.
- **Online Registration:** Allows participants to register for upcoming events.
- **Form Validation:** Checks required fields and validates name, email, phone number, event selection, and gender.
- **Database Integration:** Stores registration details in a MySQL database.
- **Registration Confirmation:** Displays a success message and participant details after successful registration.
- **Responsive Design:** Provides a user-friendly interface across different screen sizes.
- **Information Pages:** Includes separate pages for learning skills, meeting people, and showcasing talent.

## 4. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Structures the website pages. |
| CSS3 | Provides styling and layout. |
| JavaScript | Handles client-side form validation and interactions. |
| PHP | Handles server-side processing and registration. |
| MySQL | Stores participant registration details. |
| phpMyAdmin | Manages the MySQL database. |
| InfinityFree | Hosts the live website. |

## 5. Pages in the Website

| Page | Description |
|---|---|
| index.php | Homepage of the EventHub website. |
| events.php | Displays available events and their status. |
| register.php | Provides the participant registration form and confirmation page. |
| learn-skills.php | Provides information about learning new skills. |
| meet-people.php | Provides information about connecting with people. |
| show-talent.php | Provides information about showcasing talent. |

## 6. Database Design

The project uses a MySQL database named `eventhub` to store participant registration information.

### Table: registrations

The `registrations` table stores the details submitted through the registration form.

| Field Name | Data Type | Description |
|---|---|---|
| id | INT | Unique registration ID and primary key. |
| name | VARCHAR(100) | Participant's full name. |
| email | VARCHAR(255) | Participant's email address. |
| phone | VARCHAR(20) | Participant's phone number. |
| college | VARCHAR(255) | Participant's college name. |
| event_name | VARCHAR(150) | Name of the selected event. |
| gender | VARCHAR(20) | Participant's gender. |
| registered_at | TIMESTAMP | Automatically records registration date and time. |

The `id` field uses AUTO_INCREMENT to generate a unique registration number for each participant.

## 7. Files in the Project

| File | Purpose |
|---|---|
| index.php | Displays the homepage. |
| events.php | Displays event details and availability. |
| register.php | Handles registration, validation, database insertion, and confirmation. |
| db.php | Establishes the connection between PHP and the MySQL database. |
| learn-skills.php | Displays information about learning skills. |
| meet-people.php | Displays information about meeting people. |
| show-talent.php | Displays information about showcasing talent. |
| style.css | Provides styling and responsive layout for the website. |
| script.js | Handles client-side validation and form interactions. |

## 8. How to Run the Project Locally

1. Install and open XAMPP Control Panel.
2. Start Apache and MySQL.
3. Copy the project folder into the `htdocs` directory of XAMPP.
4. Open phpMyAdmin using `http://localhost/phpmyadmin/`.
5. Create a database named `eventhub`.
6. Create the `registrations` table using the required SQL query.
7. Configure the local database credentials in `db.php`.
8. Open the website in a browser using:

   `http://localhost/Assignment2/index.php`

## 9. Deployment

The EventHub website is deployed using InfinityFree, a free web hosting platform.

The deployment process involves uploading the website files to the hosting account's `htdocs` directory, creating a MySQL database through the hosting control panel, creating the required registration table, and configuring the database connection details in `db.php`.

The live website allows users to access the registration form and submit their details from different devices. The submitted information is stored in the hosted MySQL database and can be viewed through the hosting account's phpMyAdmin.

**Live Website:** https://azrakounine.infinityfree.me/

## 10. Future Enhancements

- Add an administrator login system.
- Provide an admin dashboard to view and manage registrations.
- Allow administrators to add, update, and delete events.
- Send registration confirmation emails.
- Generate downloadable participant reports.
- Add search and filtering options for registrations.

**Project Name:** EventHub – Event Registration Website  
**Project Type:** Web Development  
**Hosting Platform:** InfinityFree  
**Database:** MySQL
