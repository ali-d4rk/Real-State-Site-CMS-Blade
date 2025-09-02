![Laravel](https://img.shields.io/badge/Laravel-11-red?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?style=for-the-badge)
![Jetstream](https://img.shields.io/badge/Jetstream-Installed-purple?style=for-the-badge)
![Fortify](https://img.shields.io/badge/Fortify-Auth-green?style=for-the-badge)
![Mazer](https://img.shields.io/badge/Mazer-Dashboard-orange?style=for-the-badge)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)

````markdown
# 🏡 Real Estate CMS

## 📖 Overview

A property agency website with an integrated **Admin Dashboard (CMS)** built with **Laravel 11**, **Jetstream**, **Fortify**, and **Mazer Dashboard**.

It provides:

-   Home page slider management
-   Property listings with details
-   Site configuration controls
-   Contact us page
-   Secure authentication system

---

## 🚀 Features

### Public Site

-   Browse available properties
-   View detailed property pages
-   Contact form for inquiries

### Admin Dashboard (Mazer)

-   **Authentication** (Laravel Fortify + Jetstream)
    -   Login, Logout, Password reset, 2FA, Profile management
-   **Contacts Management** – view, reply, change status
-   **FAQs Management** – add, edit, delete FAQs
-   **Homepage Management**
    -   Sliders (CRUD)
    -   Featured properties section
    -   Intro video section
-   **Property Management**
    -   Categories (CRUD)
    -   Properties (CRUD)
    -   Property Images (CRUD)
-   **Site Configuration** – manage general site settings

---

## 🛠️ Tech Stack

-   [Laravel 11](https://laravel.com/)
-   [Laravel Jetstream](https://jetstream.laravel.com/)
-   [Laravel Fortify](https://laravel.com/docs/fortify)
-   [Laravel Sanctum](https://laravel.com/docs/sanctum)
-   [Mazer Dashboard](https://github.com/zuramai/mazer)
-   MySQL / MariaDB
-   Tailwind CSS

---

## 📦 Installation

1. Clone the repository
    ```bash
    git clone https://github.com/your-username/your-repo.git
    cd your-repo
    ```
````

2. Install dependencies

    ```bash
    composer install
    npm install && npm run dev
    ```

3. Set up environment variables

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. Link storage

    ```bash
    php artisan storage:link
    ```

5. Run migrations & seeders

    ```bash
    php artisan migrate --seed
    ```

6. Serve the project

    ```bash
    php artisan serve
    ```

---

## 📍 Routes Overview

### Public Routes

-   `GET /properties` – Property listings
-   `GET /property-details/{id}` – Single property details
-   `GET /contact` – Contact page
-   `POST /send-contact` – Submit contact form

### Admin Dashboard Routes

-   `GET /dashboard` – Dashboard home
-   **Contacts** – `/dashboard/contacts` (CRUD + change status)
-   **FAQs** – `/dashboard/faqs` (CRUD)
-   **Homepage**

    -   Featured – `/dashboard/homepage/featured`
    -   Slider – `/dashboard/homepage/slider` (CRUD)
    -   Video – `/dashboard/homepage/video`

-   **Properties**

    -   Categories – `/dashboard/properties/categories` (CRUD)
    -   Properties – `/dashboard/properties/properties` (CRUD)
    -   Property Images – `/dashboard/properties/properties_images` (CRUD)

-   **Site Config** – `/dashboard/site-config`

### Authentication & User

-   Login, Logout, Password Reset, Two-Factor Auth, Profile management (Fortify & Jetstream)

---

## 🔐 Authentication

-   Laravel Fortify handles login, registration, password reset, 2FA.
-   Sanctum provides API token authentication (if API endpoints are exposed).

---

## 📸 Screenshots

### Public Site

![Home Page](public/screenshots/home-page.jpeg)
![Contact Us](public/screenshots/contactus-page.jpeg)
![Properties Page](public/screenshots/properties-page.jpeg)
![Property Details](public/screenshots/property_details-page.jpeg)

### Admin Dashboard

![Dashboard](public/screenshots/dashboard.jpeg)
![Homepage Slider](public/screenshots/admin-homepage-slider.jpeg)
![Properties Management](public/screenshots/admin-properties.jpeg)
![Site Config](public/screenshots/admin-siteconfig.jpeg)

---

## 🤝 Contributing

Pull requests are welcome! For major changes, please open an issue first to discuss what you’d like to change.

---

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).

```
Copyright (c) 2025 ali-d4rk
```
