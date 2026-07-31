# QR Digital Menu

A PHP MVC web application that provides a responsive QR-based digital menu along with an administrative dashboard for managing the restaurant's menu.

---

## Requirements

Before running the project, make sure the following software is installed:

- PHP 8.2 or later
- MySQL
- Apache (XAMPP or any compatible web server)
- Composer

---

## Project Setup

### 1. Extract the Project

Copy the project folder into your web server directory.

Example using XAMPP:

```
C:\xampp\htdocs\QR_Digital_Menu
```

---

### 2. Install Dependencies

Open a terminal inside the project directory and run:

```bash
composer install
```

---

### 3. Create the Database

Create a MySQL database named:

```
qr_menu
```

or update the `.env` file to match your preferred database name.

---

### 4. Import the Database

The project includes a SQL export file containing:

- Database structure
- Sample business information
- Menu categories
- Menu items
- Administrator account

Import the provided `.sql` file into the database using phpMyAdmin or MySQL Workbench.

---

### 5. Configure Environment Variables

Open the `.env` file and update the database credentials if necessary.

Example:

```env
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=qr_menu
DB_USERNAME=root
DB_PASSWORD=YOUR_DATABASE_PASSWORD

APP_URL=http://localhost:8080/qr_digital_menu/public
```

#### APP_URL

`APP_URL` is used for:

- Generating the QR Code URL
- Building internal application links
- Resolving the application's base path

If the project is placed in a different directory or hosted using a different URL, update this value accordingly.

Otherwise, no changes are required.

---

### 6. Start Apache and MySQL

Start both services from your local server environment (e.g. XAMPP Control Panel).

---

### 7. Open the Project

Navigate to:

```
http://localhost:8080/qr_digital_menu/public
```

If Apache is configured to use a different port or the project is placed in another directory, update the URL accordingly.

---

## Administrator Account

The administrator account is already included in the provided SQL database.

Use the following credentials to access the dashboard:

**Email**

```
admin@gmail.com

```

**Password**

```
admin123
```

---

## Features

### Public Menu

- Responsive digital menu
- Categories
- Menu items
- Prices
- Item descriptions
- Item images
- Availability status
- QR Code access

### Admin Dashboard

- Secure authentication
- Business information management
- Category management
- Menu item management
- Image uploads
- Availability control
- QR Code generation

---

## Notes

- All uploaded images are stored inside the project and are included with the submission.
- The SQL file already contains sample data for demonstration purposes.
- Passwords are securely stored using PHP password hashing.
- The project follows a custom PHP MVC architecture.

---

## Troubleshooting

### Database connection error

Verify that:

- MySQL is running.
- The database exists.
- The credentials in `.env` are correct.

---

### Images are not displayed

Make sure the project folder has been extracted completely and the uploaded image files are present.

---

### QR Code does not open the menu

Verify that the `APP_URL` value in `.env` matches the URL used to access the project.

---

## Project Structure

```
app/
config/
database/
public/
scripts/
uploads/
vendor/
```