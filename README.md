# Mini Gestion Produits

A simple product management application built with PHP and MySQL.

## Description

Mini Gestion Produits is a CRUD web application that allows users to manage products through a simple interface.

## Features

- Add new products
- Display the list of products
- Edit existing products
- Delete products
- Store product data in MySQL
- Responsive interface

## Technologies

- PHP
- MySQL
- PDO
- HTML5
- CSS3

## Project Structure

```text
mini-gestion-produits/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
├── config/
│   └── database.php
├── includes/
│   └── functions.php
├── add.php
├── edit.php
├── delete.php
├── index.php
└── README.md
```

## Installation

1. Clone this repository.
2. Place the project in your local web server directory.
3. Create a MySQL database named `mini_gestion_produits`.
4. Import or create the `products` table.
5. Configure your database credentials in `config/database.php`.
6. Open the project in your browser.

## Database

The `products` table contains:

- `id`
- `name`
- `description`
- `price`
- `stock`
- `created_at`

## Purpose

This project was created to practice PHP, PDO, MySQL, and CRUD application development.

## Author

Daez

GitHub: https://github.com/daez-coder


## Screenshots

### Product List
![Product List](assets/images/products-list.png)

### Add Product
![Add Product](assets/images/add-product.png)

### Edit Product
![Edit Product](assets/images/edit-product.png)

