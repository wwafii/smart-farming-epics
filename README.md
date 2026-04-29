# 🌿 HydroAssist: Inclusive IoT Smart Farming

[![EPICS IEEE](https://img.shields.io/badge/Project-EPICS%20IEEE-00629B.svg)](https://epics.ieee.org/)
[![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20.svg)](https://laravel.com)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1.svg)](https://www.mysql.com/)
[![TailwindCSS](https://img.shields.io/badge/UI-TailwindCSS-38B2AC.svg)](https://tailwindcss.com/)

**HydroAssist** is a cutting-edge smart farming platform designed to bridge the gap between technology and accessibility. Developed specifically for the **EPICS IEEE** initiative, this project aims to empower individuals with disabilities by providing an intuitive, automated, and inclusive system for monitoring and managing hydroponic agriculture.

---

## 🚀 Key Features

### 📡 Real-time IoT Monitoring
Track the vital signs of your hydroponic system with precision:
*   **pH Level Monitoring:** Ensures optimal acidity for nutrient absorption.
*   **Nutrient tracking (TDS):** Monitors PPM levels to ensure plants get exactly what they need.
*   **Water Temperature:** Maintains ideal thermal conditions for root health.
*   **Water Level Detection:** Real-time capacity tracking with critical alert statuses.

### 📊 Premium Analytics Dashboard
A sophisticated management hub featuring:
*   **Dynamic Status Cards:** Instant visual feedback (Optimal, Warning, Critical) with human-readable guidance.
*   **Financial Reporting:** Automated tracking of product sales and revenue trends.
*   **Export to PDF:** Generate professional monthly sales reports with custom branding and detailed breakdowns.

### ♿ Inclusive Design (Accessibility First)
*   **Sign Language Tutorials:** Integrated video guides with sign language support for hearing-impaired users.
*   **Mobile-First Responsive UI:** A premium, thumb-friendly design that looks great on any device.
*   **High-Contrast Branding:** Accessible color palettes and clean typography (Plus Jakarta Sans).

---

## 🛠 Tech Stack

*   **Framework:** [Laravel 13](https://laravel.com)
*   **Frontend:** [Tailwind CSS](https://tailwindcss.com) & [Alpine.js](https://alpinejs.dev/)
*   **Database:** MySQL
*   **Reporting:** [DomPDF](https://github.com/barryvdh/laravel-dompdf) for automated PDF generation
*   **Icons:** Heroicons & Custom SVG Branding
*   **Fonts:** Plus Jakarta Sans

---

## 📦 Installation Guide

Follow these steps to set up HydroAssist locally:

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/yourusername/HydroAssist.git
    cd HydroAssist
    ```

2.  **Install dependencies:**
    ```bash
    composer install
    npm install
    ```

3.  **Configure environment:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Configure your MySQL database settings in the `.env` file.*

4.  **Run migrations & seeders:**
    ```bash
    php artisan migrate --seed
    ```

5.  **Compile assets:**
    ```bash
    npm run build
    ```

6.  **Start the server:**
    ```bash
    php artisan serve
    ```

---

## 🤝 Project for EPICS IEEE

This project is a proud part of the **EPICS IEEE (Engineering Projects in Community Service)** program. Our mission is to leverage engineering and technology to solve community problems, with a core focus on inclusivity, education, and sustainable agriculture.

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

---

<p align="center">
  Built with ❤️ for Inclusive Excellence.
</p>