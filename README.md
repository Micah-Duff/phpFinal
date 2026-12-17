<h1><strong>Micah Duff - PHP Final | Events App - XAMPP and Database Setup</strong></h1>
Hello, and welcome to the README.md for my final Events App project. For the theme of my events I chose to base them off real ESports events that take place online for the video game Deadlock. Each of my events display information about the tournament, and users can register to co-stream the event online. This is all mock of course, but I found it made the project interesting to make it something based in reality.

<h2><strong>XAMPP Setup</strong></h2>
To load the project, first you must have the XAMPP Control Panel installed and begin running the Apache and MySQL servers within the control panel. The project itself will be stored in the directory: '../xampp/htdocs/phpFinal'

<h2><strong>Database Import</strong></h2>
Once the project is properly in htdocs, and XAMPP Control Panel is up and running, the event_planner database needs imported to phpMyAdmin. To access phpMyAdmin. Open the browser and type 'localhost/phpmyadmin' into the url address bar. After the dashboard loads and you make sure you're in the main server only, click the SQL button in the top navigation bar. Here, just simply copy & paste this SQL statement:<br><br>
CREATE DATABASE event_planner
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE event_planner;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

-- Classroom admin username: admin
-- Classroom admin password: finalproject
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2y$10$Fsvfburg2RL/LVPczaH1Deb6auT8Z0fS6jLsHFOnh92zejQKwEgKC');

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    event_date DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
);

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    registered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);<br>
Confirm your database has successfully imported by selecting Databases at the top navigation bar in the dashboard. You should see event_planner, and should be able to look further at the three empty tables within.
<h2><strong>db-config.php</strong></h2>
To properly connect to the database we've created, we need to setup a config file in our xampp directory. In the xampp folder(contains htdocs) create a new folder called 'config'. Within this folder, create a file named 'db-config', then copy & paste the following code into it:<br><br>

<?php
return [
    'host' => 'localhost',
    'dbname' => 'event_planner',
    'user' => 'root',
    'password' => '',
];<br><br>
After you have created this file, save it, and the connection should work. The project and PHP handle the rest of the setup.

<h2><strong>Advanced Requirement - Filter and Export Registrations</strong></h2>
For the advanced requirement, I chose to do the filter and export registrations to a CSV file. This made more sense for my site since I based the events on livestreamed ESports tournaments that cant have a fixed or set capacity. Writing to a CSV file gives a clear example of all people who signed up to co-stream with the ESports event on Twitch. To properly test it, an event must be created, then at least one user must register to co-stream the event, providing their Twitch username and email. Once one person has registered, through the admin side of the site you can go to the Registrations page. Here every registration is listed by default with the corresponding event. Using the drop down and the filter button you can select the event you added a registration to. Once you press filter, a link to download the CSV for that specific event's registrations should appear. CSV is a spreadsheet format, so excel or sheets works fine, there are also extensions to read CSVs in Visual Studio Code. 
