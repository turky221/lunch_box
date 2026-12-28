# Lunch Box – Online Food Ordering and Subscription System

**Lunch Box** is a web-based food ordering and subscription management application developed using PHP, MySQL, HTML, and CSS. It allows users to explore food menus, view nutrition information, register and log in, submit comments, and interact with different food subscription packages.

## Technologies Used

- **Frontend:** HTML, CSS
- **Backend:** PHP
- **Database:** MySQL
- **Development Environment:** XAMPP

## Prerequisites

Before running the project, make sure you have:

- XAMPP installed
- PHP 7.4 or later
- MySQL database server
- A web browser

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/turky221/lunch_box.git
```

Or download the repository and extract it into:

```text
C:/xampp/htdocs/lunch_box
```

### 2. Start XAMPP

1. Open the XAMPP Control Panel.
2. Start **Apache**.
3. Start **MySQL**.

### 3. Configure the Database

1. Open [phpMyAdmin](http://localhost/phpmyadmin).
2. Create a MySQL database named `lunch_box`.
3. Configure the database connection using your local `db.php` file.
4. Add the required database tables according to your project's database structure.

**Note:** The database export file is not included in this repository. You need to configure the database tables separately before using database-dependent features.

### 4. Configure Database Connection

Update your local database configuration with your own credentials.

Example:

```php
$conn = new mysqli(
    'localhost',
    'root',
    '',
    'lunch_box'
);
```

Keep your actual database credentials private. Do not upload your local `db.php` file to a public repository.

### 5. Run the Application

Open your browser and visit:

```text
http://localhost/lunch_box/
```

### 6. Login and Registration

- Visit the registration page to create a new account.
- Log in using your registered credentials.
- Explore the available food menus and subscription features.

## Troubleshooting

- Make sure Apache and MySQL are running.
- Verify the database name and connection credentials.
- Check that the project folder is inside the XAMPP `htdocs` directory.
- Ensure the required database tables exist.
- Check PHP error messages if any page fails to load.

---

**Lunch Box – Making food ordering and subscription management easier.**
