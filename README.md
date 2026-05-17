# Student Exam Result Management System

A modern, full-stack PHP and MySQL web application designed for educational institutions to efficiently manage student records, school information, and academic exam results. The project features a beautifully designed **Glassmorphism UI**, a centralized Admin Dashboard, and a public-facing portal for students to check their results.

## 🚀 Features

### 🛡️ Admin Dashboard
- **Secure Authentication**: Protected admin login portal.
- **Single Page Application (SPA) Feel**: Seamless navigation between dashboard sections without page reloads.
- **Student Management**: Register new students with their details, stream, age, and profile image.
- **School Management**: Register and manage participating schools by code, name, city, and state.
- **Result Management**: Input student exam scores (English, Math, Biology, Chemistry, Physics, SAT).
- **Advanced Data Tables**: View all registered students and schools. Includes **real-time search filtering** and **multi-field sorting** (e.g., sort by Name or Total Result).

### 🎓 Student Portal
- **Result Checker**: Students can securely check their academic status and total scores using their First Name and Admission Number.
- **Modern UI**: Clean, responsive, and accessible interface.

## 🛠️ Technology Stack
- **Frontend**: HTML5, Vanilla CSS (Modern Glassmorphism Design), JavaScript
- **Backend**: PHP 
- **Database**: MySQL
- **Environment**: XAMPP (Apache/MySQL)

## ⚙️ Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/your-repo-name.git
   ```

2. **Move to Server Directory:**
   Place the project folder inside your local server's web directory (e.g., `htdocs` for XAMPP).

3. **Database Configuration:**
   - Create a new MySQL database (e.g., `stud`).
   - Import your SQL schema to create the `admin`, `student`, `school`, and `result` tables.
   - Rename `config.example.php` to `connect.php` and place it inside the `includes/` directory.
   - Update `includes/connect.php` with your local database credentials (host, username, password, database name).

4. **Run the Application:**
   - Start your Apache and MySQL modules in XAMPP.
   - Navigate to `http://localhost/entrance/index.php` for the Student Portal.
   - Navigate to `http://localhost/entrance/admin/login.php` for the Admin Dashboard.

## 👨‍💻 Author

**Yeroman Diriba**  
📧 Email: [yeritti2017@gmail.com](mailto:yeritti2017@gmail.com)

---
*Developed with a focus on clean UI/UX, responsive design, and robust backend data processing.*
