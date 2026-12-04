## Installation Guide

Follow the steps below to install and run the Christmas Wishlist application locally.

### Requirements

Before getting started, make sure you have installed:

- [XAMPP](https://www.apachefriends.org/) (includes Apache, PHP and MariaDB)
- [Git](https://git-scm.com/) (to clone the repository)
- A web browser

### 1. Download the Project

Clone the GitHub repository:

```bash
git clone https://github.com/DanMass566/SecureApplicationProgrammingProject.git
```

Navigate into the project folder:

```bash
cd SecureApplicationProgrammingProject
```

To use the secure implementation, switch to the secure branch:

```bash
git checkout secure
```

Move or clone the project into your XAMPP `htdocs` directory.

### 2. Start XAMPP

1. Open the XAMPP Control Panel.
2. Start **Apache**.
3. Start **MySQL** (MariaDB).

### 3. Set Up the Database

1. Open your browser and visit `http://localhost/phpmyadmin`.
2. Create a database named `christmas_wishlist`.
3. Import the supplied database SQL file from the project's `database` folder.

### 4. Configure the Database Connection

1. Open the project's `config` folder.
2. Copy `database.example.php` and rename the copy to `database.php`.
3. Open `database.php` and configure the database connection details:

   - Host: `localhost`
   - Database: `christmas_wishlist`
   - Username: `root`
   - Password: Leave blank if using the default XAMPP configuration

 The local `database.php` configuration file is excluded from GitHub to prevent database credentials from being uploaded

### 5. Run the Application

Open your browser and visit:

```text
http://localhost/SecureApplicationProgrammingProject/
```

The Christmas Wishlist application should now be running locally


