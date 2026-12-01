# 🐄 MyLembu — Cattle Market Access & Sales Management System (Melaka)

**MyLembu** is a web-based cattle marketplace and farm sales management system built specifically for local livestock farms and buyers in **Melaka** (Alor Gajah, Jasin, and Melaka Tengah). It streamlines cattle catalog browsing, Qurban/Aqiqah/Meat reservations, manual bank transfer receipt verification, in-house farm delivery tracking, and automated PDF reporting.

🌐 **Live Demo:** [http://mylembu-melaka.infinityfreeapp.com](http://mylembu-melaka.infinityfreeapp.com)

---

## 👥 Project Team & Roles
| Student ID | Name | Role |
| :--- | :--- | :--- |
| **D032510274** | Muhammad Hail Amirullah Bin Hail Maizie | Project Manager |
| **D032510106** | Nureen Qhaleeda Binti Hammidi | Lead Systems Analyst |
| **D032510221** | Nur Erina Syasya Binti Muhammad Amin | Lead Full-Stack & DB Engineer |
| **D032510603** | Nurin Sakinah Binti Norrizan | UI/UX Designer |
| **D032510060** | Muhammad Adam Ammar Bin Zaidi | QA & DevOps Engineer |

---

## 🛠️ Tech Stack
* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5.3, Chart.js (with Dark/Light Mode toggle & responsive layout)
* **Backend:** PHP 8.x (PDO prepared statements & Role-Based Access Control)
* **Database:** MySQL (Normalized 3NF relational schema)
* **Reporting:** FPDF (Dynamic sales & booking PDF export)

---

## 🚀 Local Setup Instructions (XAMPP)
1. Clone this repository into `C:\xampp\htdocs\mylembu`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, create a database named `mylembu_db`, and import `database/mylembu_db.sql`.
4. Duplicate `config/db.example.php`, rename it to `config/db.php`, and configure your database credentials (`localhost`, `mylembu_db`, `root`, `""`).
5. Access the system at `http://localhost/mylembu`.
