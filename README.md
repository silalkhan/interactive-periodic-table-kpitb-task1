# Interactive Periodic Table – KPITB Task 1

A dynamic and responsive Periodic Table web application featuring all **118 chemical elements**, developed using PHP, MySQL, HTML, CSS, and Bootstrap 5.

## Features

- Displays all 118 chemical elements.
- Responsive Periodic Table layout.
- Dynamic element data retrieval from MySQL database.
- PHP-based element property calculations.
- Bootstrap 5 modals for displaying element details.
- Displays atomic number, atomic mass, category, period, and group.
- Calculates protons, electrons, neutrons, electron configuration, occupied shells, and valence electrons.

## Screenshots

### 1. Periodic Table – Main Interface

![Periodic Table](screenshots/Screenshot%202026-12-05%20185437.png)

### 2. Element Details – Bootstrap Modal

![Element Details](screenshots/Screenshot%202026-12-05%20185447.png)

### 3. Calculated Element Properties

![Element Properties](screenshots/Screenshot%202026-12-05%20185447.png)

## Technologies Used

- HTML5
- CSS3
- JavaScript (initial implementation)
- PHP
- MySQL
- Bootstrap 5
- WAMP Server

## Project Structure

```text
interactive-periodic-table/
│
├── css/
│   └── style.css
│
├── screenshots/
│   ├── periodic-table.png
│   ├── element-modal.png
│   └── element-properties.png
│
├── db.php
├── electron-configuration.php
├── element-calculations.php
├── index.php
└── README.md
```

## Installation and Setup

1. Install WAMP Server.
2. Clone or download this repository.
3. Place the project folder inside the WAMP `www` directory.
4. Start Apache and MySQL services.
5. Create a MySQL database named `periodic_table`.
6. Create and populate the `elements` table with all 118 chemical elements.
7. Configure database credentials in `db.php`.
8. Open the project in your browser:

```text
http://localhost/interactive-periodic-table/
```

## Database

**Database Name:** `periodic_table`

**Table Name:** `elements`

The database stores element information, including atomic number, name, symbol, atomic mass, category, period, and group.

## Project Overview

This project was initially developed using HTML, CSS, and JavaScript. It was later converted into a PHP-based application with MySQL database integration, server-side calculations, and Bootstrap modals according to supervisor requirements.
