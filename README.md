
<<<<<<< HEAD
A modern, comprehensive timetable management system for educational institutions built with PHP, MySQL, and modern web technologies.

![TTG System](https://img.shields.io/badge/Version-2.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1.svg)
![PWA](https://img.shields.io/badge/PWA-Enabled-green.svg)

## ✨ Features

### 🎨 Modern UI/UX
- **Beautiful modern interface** with gradient-based design system
- **Responsive design** - works perfectly on desktop, tablet, and mobile
- **Progressive Web App (PWA)** - installable on any device
- **Dark/Light theme support** with user preference persistence
- **Interactive animations** and smooth transitions
- **Real-time search and filtering** across all data tables

### 👥 Role-Based Access
- **Admin Portal** - Complete system management
- **Teacher Portal** - Personal timetable view and management
- **Public Interface** - View published timetables

### 🔧 Core Functionality
- **Intelligent timetable generation** with clash-free scheduling
- **Manual timetable editing** with real-time conflict validation
- **CRUD operations** for all entities (classes, subjects, teachers, classrooms, timeslots)
- **Subject allocation** to classes and teachers
- **Export functionality** (CSV/PDF) for schedules
- **Audit logging** for all timetable changes

### 🚀 Technical Features
- **Modern CSS framework** with design tokens and custom properties
- **JavaScript framework** for interactive components
- **RESTful API** for frontend-backend communication
- **Secure authentication** with bcrypt password hashing
- **SQL injection protection** with PDO prepared statements
- **Session management** with role-based access control

## 🛠️ Technology Stack

- **Backend:** PHP 8.0+, MySQL 5.7+
- **Frontend:** HTML5, CSS3 (Modern CSS Grid/Flexbox), JavaScript ES6+
- **UI Framework:** Custom modern CSS framework
- **Icons:** Font Awesome 6.5
- **Fonts:** Google Fonts (Inter)
- **PWA:** Service Worker, Web App Manifest
- **Server:** Apache (XAMPP compatible)

## 📦 Installation

### Prerequisites
- XAMPP/WAMP/LAMP with PHP 8.0+ and MySQL 5.7+
- Web browser with modern JavaScript support

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/niteshyadav18/ttg-system.git
   cd ttg-system
   ```

2. **Database Setup**
   ```bash
   # Import the main database
   mysql -u root -p < timetable_db.sql
   
   # Apply enhancements
   mysql -u root -p < database_updates.sql
   ```

3. **Configure Database Connection**
   ```php
   // Update admin/includes/dbconnection.php
   define('DB_HOST','localhost');
   define('DB_USER','root');
   define('DB_PASS','your_password');
   define('DB_NAME','timetable_db');
   ```

4. **Set Permissions** (Linux/Mac)
   ```bash
   chmod 755 -R ttg/
   chmod 644 ttg/admin/includes/dbconnection.php
   ```

5. **Access the Application**
   - Public Interface: `http://localhost/ttg/`
   - Admin Panel: `http://localhost/ttg/admin/`
   - Teacher Portal: `http://localhost/ttg/teacher/`

## 🔐 Default Login Credentials

### Admin Access
- **Username:** admin
- **Password:** admin

### Teacher Access
- **Username:** [firstname.lastname] (e.g., nitesh.yadav)
- **Password:** teacher123

## 📱 Progressive Web App

The TTG system is a fully functional PWA that can be installed on any device:

- **Desktop:** Click the install button in your browser
- **Mobile:** Add to home screen from browser menu
- **Offline Support:** Core functionality works without internet
- **Background Sync:** Data syncs when connection is restored

## 🎯 Usage Guide

### For Administrators
1. **Setup Entities:** Create classes, subjects, teachers, classrooms, and timeslots
2. **Allocate Subjects:** Assign subjects to classes and teachers
3. **Generate Timetables:** Use the intelligent generation system
4. **Manual Editing:** Fine-tune schedules with drag-and-drop interface
5. **Export & Share:** Download schedules in multiple formats

### For Teachers
1. **Login:** Access your personal portal
2. **View Schedule:** See your weekly timetable with statistics
3. **Export:** Download your personal schedule
4. **Mobile Access:** Use the PWA for on-the-go access

## 🏗️ Project Structure

```
ttg/
├── admin/                  # Admin interface
│   ├── includes/          # Common includes
│   ├── *-modern.php       # Modern UI components
│   └── *.php             # Legacy redirects
├── teacher/               # Teacher portal
├── api/                   # REST API endpoints
├── assets/               # Static assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript files
│   ├── fonts/            # Custom fonts
│   └── icons/            # PWA icons
├── components/           # Reusable components
├── manifest.json         # PWA manifest
├── sw.js                # Service worker
└── index-enhanced.php    # Main entry point
```

## 🔧 Development

### Design System
The project uses a comprehensive design system with:
- **CSS Custom Properties** for theming
- **Semantic color palette** with gradients
- **Typography scale** and spacing system
- **Component library** for consistency
- **Responsive breakpoints** for all devices

### API Endpoints
- `GET /api/get_timetable_data.php` - Fetch timetable data
- More endpoints documented in individual files

### Database Schema
- **8 main tables** with proper relationships
- **Foreign key constraints** for data integrity
- **Indexes** for optimal performance
- **Audit logging** for change tracking

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- **Font Awesome** for the beautiful icons
- **Google Fonts** for the Inter typeface
- **Bootstrap** for initial inspiration
- **Modern CSS** community for design patterns

## 📞 Support

For support, email your-email@example.com or create an issue on GitHub.

---

**Made with ❤️ for educational institutions worldwide**

*TTG System v2.0 - Modern Timetable Management*
=======
>>>>>>> fe055f250cea03c1134ff3844288d9b6fef58a49
