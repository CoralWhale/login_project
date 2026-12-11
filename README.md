# 🔐 PHP Login System – login_project

A simple user authentication system built with PHP, MySQL, and XAMPP. Users can securely log in using hashed passwords, access a protected dashboard, and log out using session management.

---

## 📖 Table of Contents

- [📋 Features](#-features)
- [🛠 Technologies Used](#-technologies-used)
- [🗄 Database Schema](#-database-schema)
- [🔑 Authentication Workflow](#-authentication-workflow)
- [🚀 Installation](#-installation)
- [📼 Video Demo](#-video-demo)
- [🎓 Attributions](#-attributions)
- [🧪 Test Credentials](#-test-credentials)
- [📝 Reflection](#-reflection)
- [📁 Project Structure](#-project-structure)

---

## 📋 Features

- Secure password hashing
- User authentication with PHP
- MySQL database integration
- Protected dashboard page
- Session-based login management
- Logout functionality

---

## 🛠 Technologies Used

| Technology | Purpose |
|------------|---------|
| PHP | Server-side scripting |
| MySQL | Database storage |
| phpMyAdmin | Database administration |
| XAMPP | Local development environment |
| HTML | Page structure |
| CSS | Styling |

---

## 🗄 Database Schema

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);
```
);

---

## 🔑 Authentication Workflow

Login Page -> User Enters Credentials -> Database Validation -> password_verify() -> Session Created -> Dashboard Access -> Logout -> Session Destroyed

---


## 🚀 Installation

1. Install XAMPP full stack from https://www.apachefriends.org/
2. Start Apache Web Server and MySQL Database in XAMPP Control Panel
3. Copy the repository project folder into: 'htdocs' XAMPP folder
4. Open a browser and go to localhost/phpMyAdmin
5. Create a database called 'user_auth'
6. Inside the database create a table called 'users' with the following columns:
    ```text
    1 - id (INT, PRIMARY KEY, AUTO_INCREMENT)
    2 - username (VARCHAR(50), UNIQUE)
    3 - password_hash (VARCHAR(255))
    ```
8. Insert a test user using this SQL query and test credentials found near the bottom of the README.
      ```sql
    INSERT INTO `users` (`username`, `password_hash`) VALUES ('test_username_here', 'your_hashed_password_here');
      ```
8. To get the hashed password, create a temporary PHP file in your htdocs folder
    (e.g., hash.php) containing the code below. Run it once by visiting http://localhost/hash.php, then copy the
    hash and delete the file for security.
      ```php
      <?php
      echo password_hash("your_plain_text_password", PASSWORD_DEFAULT);
      ?>
      ```
9. Go to http://localhost/login_project/login.php to verify the login_project is working correctly.

---

## 📼 Video Demo

- GitHub Video Link: https:/github.com/CoralWhale/login_project/demo_video
- YouTube Link: https://youtu.be/XuqzvZNgbGw

---

## 🎓 Attributions
- Developer: Avery Mitchell
- MUID Number: 903033145

---

## 🧪 Test Credentials
- Username: CoralWhale
- Password: DrawstringNap!5654

---

## 📝 Reflection
I learned a lot doing this login_project. Prior to this project, I had never worked with PHP, HTML, CSS or a full stack implementation. I have some experience with MySQL previously in a databases course and some personal projects. So, most of this project was a large learning process for me. It was interesting to see how all of the technologies worked together in concert to produce a product that none of the technologies could do on their own. One of the most challenging parts for me was just figuring out how to get everything initially setup. The XAMPP setup was relatively straightforward. However, since I had never worked with PHP before, it was difficult to create a password hash for my test user. However, after getting a grasp on PHP syntax I was able to generate the password hash and get it inserted. Overall it was a fun experience and something I will undoubtedly reference down the line.  

---

## 📁 Project Structure

```text
login_project/
├── login.php
├── dashboard.php
├── logout.php
├── mysqli-connect.php
├── style.css
└── README.md
```
