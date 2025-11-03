<span align="center">

# ~~RealEstate~~Property  Manager (Laravel Version)

</span>

<div align="center">

[![PHP](https://img.shields.io/badge/-PHP-777BB4?style=for-the-badge&logo=php)](https://www.php.net/) [![Laravel](https://img.shields.io/badge/-Laravel-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com/) [![MySQL](https://img.shields.io/badge/-MySQL-4479A1?style=for-the-badge&logo=mysql)](https://www.mysql.com/) [![Blade](https://img.shields.io/badge/-Blade-333333?style=for-the-badge)](https://laravel.com/docs/blade) [![Bootstrap](https://img.shields.io/badge/-Bootstrap-563D7C?style=for-the-badge&logo=bootstrap)](https://getbootstrap.com/)

A simple full-stack web application for managing real estate listings using Laravel.

</div>

## 📋 Table of Contents
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-project-structure)
- [Installation](#-installation)
- [Routes](#-routes)
- [Database Schema](#-database-schema)

## ✨ Features

- **Property Management**
  - View all properties
  - Add new property
  - View property details
  - Update existing property
  - Delete property

- **User Interface**
  - Responsive design using Bootstrap
  - Clean and modern layout
  - Blade templates for views
  - Form validation

## 🛠 Tech Stack

- **Backend**
  - PHP 8+
  - Laravel Framework
  - MySQL Database
  - Blade Template Engine

- **Frontend**
  - Bootstrap
  - CSS3
  - Blade Templates

## 📁 Project Structure

```plaintext
realestate-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── PropertyController.php
│   ├── Models/
│   │   └── Property.php
├── database/
│   ├── migrations/
│   │   └── 2025_06_27_151130_create_properties_table.php
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── properties/
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── index.blade.php
│   │   ├── error.blade.php
├── routes/
│   └── web.php
└── composer.json
```

## 🚀 Installation

1. Clone the repository
```bash
git clone https://github.com/MoAjabali/laravelProperty.git
cd laravelProperty
```

2. Install dependencies via Composer
```bash
composer install
```

3. Configure .env file for MySQL

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravelProperty
DB_USERNAME=root
DB_PASSWORD=yourpassword
```
4. Run migrations
```bash
php artisan migrate
Start the development server
```
```bash
php artisan serve
Application will be available at: http://127.0.0.1:8000
```

## 📡 Routes
### Page Routes
`GET`	`/properties`	List all properties
`GET`	`/properties/create`	Show form to add new property
`GET`	`/properties/{id}`	Show property details
`GET`	`/properties/{id}/edit`	Edit property form

### Action Routes
`POST`	`/properties`	Store new property
`PUT`	`/properties/{id}`	Update property
`DELETE`	`/properties/{id}`	Delete property

## 💾 Database Schema
### Properties Table
```php
Schema::create('properties', function (Blueprint $table) {
    $table->id();
    $table->string('name'); //VARCHAR name
    $table->string('location'); //VARCHAR name
    $table->text("details");
    $table->integer("price");
    $table->timestamps();
});
```

## 🔄 Features in Development
- User authentication (Laravel Breeze or Jetstream)
- Property categories
- Contact form for inquiries
- Multiple image uploads

## 📝 License
This project is licensed under the ISC License.

---

<span align="center">Made with ❤️ using Laravel and Blade</span>
