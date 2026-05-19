# ⚖️ Case Scheduling Management System

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Security](https://img.shields.io/badge/Security-Threat%20Modeled-red?style=for-the-badge)

*A secure, full-stack web application for managing court case scheduling with integrated threat modeling and security analysis*

</div>

---

## 📌 Project Overview

The **Case Scheduling Management System (CSMS)** is a web-based judicial case management platform built with **Laravel (PHP)**. It enables court administrators to schedule hearings, manage courtrooms, and track legal cases — with a full security analysis cycle including ER diagrams, threat modeling, and security requirements.

---

## ✨ Features

| Feature | Description |
|---------|-------------|
| 📅 **Case Scheduling** | Schedule, edit, and manage court hearing dates |
| 🏛️ **Courtroom Management** | Assign cases to specific courtrooms |
| 👤 **User Management** | Role-based access for admins and staff |
| 🔍 **Search & Filter** | Find cases by date, status, or courtroom |
| 🔐 **Security Hardened** | Built with threat modeling and security requirements |
| 📊 **Dashboard Views** | Organized case listing with status tracking |

---

## 📁 Project Structure

```
Case Scheduling Management System/
├── Case Scheduling Management System/   # Laravel web app source
│   └── CaseScheduling_System main/      # Main Laravel project
├── ER Diagrams/                          # Entity-Relationship diagrams
├── Final Document/                       # Project documentation
├── Interfaces/                           # UI wireframes & screenshots
├── Security Requirements Gathering/      # Security requirements docs
├── Threat Modeling/                      # STRIDE threat model analysis
├── Road Map.pdf                          # Project roadmap
└── ER Diagrams.rar                       # Compressed ER diagrams
```

---

## 🔐 Security Analysis

This project includes a full **Security Development Lifecycle (SDL)**:

- 📋 **Security Requirements Gathering** — Identified functional & non-functional security requirements
- 🗺️ **Threat Modeling** — STRIDE analysis on data flows and system components
- 🔒 **ER Diagram Review** — Database design reviewed for data exposure risks
- 🛡️ **Secure Implementation** — Laravel CSRF protection, input validation, auth guards

---

## 🚀 How to Run

```bash
# Clone and install dependencies
git clone https://github.com/HishamAl-Hamdi/Case-Scheduling-Management-System.git
cd "CaseScheduling_System main"
composer install
cp .env.example .env
php artisan key:generate

# Configure your database in .env, then:
php artisan migrate
php artisan serve
```

Visit `http://localhost:8000` in your browser.

---

## 📋 Requirements

- PHP 8.x
- Laravel 9+
- MySQL / MariaDB
- Composer

---

## 👨‍💻 Author

**Hisham Al-Hamdi**  
[![GitHub](https://img.shields.io/badge/GitHub-HishamAl--Hamdi-black?style=flat-square&logo=github)](https://github.com/HishamAl-Hamdi)
