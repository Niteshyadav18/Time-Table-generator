<?php include('admin/includes/dbconnection.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TTG - College Timetable System</title>

  <!-- PWA Meta Tags -->
  <meta name="theme-color" content="#667eea">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="TTG College">
  <meta name="msapplication-TileImage" content="assets/icons/icon-144x144.png">
  <meta name="msapplication-TileColor" content="#667eea">
  
  <!-- PWA Manifest -->
  <link rel="manifest" href="manifest.json">
  
  <!-- Favicon and Apple Touch Icons -->
  <link rel="icon" type="image/png" sizes="32x32" href="assets/icons/icon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/icons/icon-16x16.png">
  <link rel="apple-touch-icon" href="assets/icons/icon-192x192.png">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
      --dark-gradient: linear-gradient(135deg, #434343 0%, #000000 100%);
      --light-bg: #f8f9fa;
      --card-shadow: 0 10px 30px rgba(0,0,0,0.1);
      --hover-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--light-bg);
      color: #2d3748;
      line-height: 1.6;
    }

    /* Navigation */
    .navbar {
      background: var(--primary-gradient);
      padding: 1rem 0;
      box-shadow: var(--card-shadow);
      backdrop-filter: blur(10px);
    }

    .navbar-brand {
      font-weight: 800;
      font-size: 1.5rem;
      color: white !important;
      text-decoration: none;
    }

    .navbar-nav .nav-link {
      color: rgba(255,255,255,0.9) !important;
      font-weight: 500;
      margin: 0 0.5rem;
      padding: 0.5rem 1rem !important;
      border-radius: 25px;
      transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      background: rgba(255,255,255,0.2);
      color: white !important;
      transform: translateY(-2px);
    }

    /* Hero Section */
    .hero {
      background: var(--primary-gradient);
      color: white;
      padding: 5rem 0;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="1000,100 1000,0 0,100"/></svg>');
      background-size: cover;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      text-align: center;
    }

    .hero h1 {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 1rem;
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .hero p {
      font-size: 1.25rem;
      margin-bottom: 2rem;
      opacity: 0.9;
    }

    .hero-buttons {
      margin-top: 2rem;
    }

    .btn-hero {
      padding: 1rem 2rem;
      font-weight: 600;
      border-radius: 50px;
      text-decoration: none;
      display: inline-block;
      margin: 0.5rem;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
    }

    .btn-hero-primary {
      background: white;
      color: #667eea;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn-hero-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      color: #667eea;
    }

    .btn-hero-outline {
      background: transparent;
      color: white;
      border: 2px solid white;
    }

    .btn-hero-outline:hover {
      background: white;
      color: #667eea;
      transform: translateY(-3px);
    }

    /* Features Section */
    .features {
      padding: 5rem 0;
      background: white;
    }

    .feature-card {
      background: white;
      border-radius: 20px;
      padding: 2.5rem;
      text-align: center;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
      height: 100%;
      border: none;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: var(--hover-shadow);
    }

    .feature-icon {
      width: 80px;
      height: 80px;
      margin: 0 auto 1.5rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      color: white;
      margin-bottom: 1.5rem;
    }

    .feature-icon.primary { background: var(--primary-gradient); }
    .feature-icon.secondary { background: var(--secondary-gradient); }
    .feature-icon.success { background: var(--success-gradient); }
    .feature-icon.warning { background: var(--warning-gradient); }

    .feature-card h4 {
      font-weight: 700;
      margin-bottom: 1rem;
      color: #2d3748;
    }

    .feature-card p {
      color: #718096;
      line-height: 1.6;
    }

    /* Timetable Section */
    .timetable-section {
      padding: 5rem 0;
      background: var(--light-bg);
    }

    .section-title {
      text-align: center;
      margin-bottom: 3rem;
    }

    .section-title h2 {
      font-size: 2.5rem;
      font-weight: 800;
      color: #2d3748;
      margin-bottom: 1rem;
    }

    .section-title p {
      font-size: 1.1rem;
      color: #718096;
      max-width: 600px;
      margin: 0 auto;
    }

    .filter-card {
      background: white;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: var(--card-shadow);
      margin-bottom: 2rem;
    }

    .timetable-card {
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
    }

    .timetable-header {
      background: var(--primary-gradient);
      color: white;
      padding: 1.5rem;
      text-align: center;
    }

    .table-modern {
      margin: 0;
      border: none;
    }

    .table-modern thead th {
      background: #f8f9fa;
      border: none;
      padding: 1rem;
      font-weight: 600;
      color: #2d3748;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
    }

    .table-modern tbody td {
      padding: 1rem;
      border: none;
      border-bottom: 1px solid #e2e8f0;
      vertical-align: middle;
    }

    .table-modern tbody tr:hover {
      background: #f7fafc;
      transform: scale(1.01);
      transition: all 0.2s ease;
    }

    .day-badge {
      background: var(--primary-gradient);
      color: white;
      padding: 0.5rem 1rem;
      border-radius: 25px;
      font-weight: 600;
      font-size: 0.85rem;
    }

    .time-badge {
      background: var(--success-gradient);
      color: white;
      padding: 0.4rem 0.8rem;
      border-radius: 15px;
      font-weight: 500;
      font-size: 0.8rem;
    }

    .subject-badge {
      background: var(--secondary-gradient);
      color: white;
      padding: 0.4rem 0.8rem;
      border-radius: 15px;
      font-weight: 500;
      font-size: 0.8rem;
    }

    .teacher-badge {
      background: var(--warning-gradient);
      color: #2d3748;
      padding: 0.4rem 0.8rem;
      border-radius: 15px;
      font-weight: 500;
      font-size: 0.8rem;
    }

    .room-badge {
      background: #e2e8f0;
      color: #2d3748;
      padding: 0.4rem 0.8rem;
      border-radius: 15px;
      font-weight: 500;
      font-size: 0.8rem;
    }

    /* Search and Filter */
    .search-box {
      position: relative;
    }

    .search-input {
      border: 2px solid #e2e8f0;
      border-radius: 50px;
      padding: 1rem 1rem 1rem 3rem;
      font-size: 1rem;
      transition: all 0.3s ease;
      width: 100%;
    }

    .search-input:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      outline: none;
    }

    .search-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #718096;
    }

    .filter-select {
      border: 2px solid #e2e8f0;
      border-radius: 15px;
      padding: 0.75rem 1rem;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .filter-select:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      outline: none;
    }

    .btn-filter {
      background: var(--primary-gradient);
      border: none;
      color: white;
      padding: 0.75rem 1.5rem;
      border-radius: 15px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-filter:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
      color: white;
    }

    /* Footer */
    .footer {
      background: var(--dark-gradient);
      color: white;
      padding: 3rem 0 2rem;
      text-align: center;
    }

    .footer-content {
      margin-bottom: 2rem;
    }

    .footer h5 {
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .footer-links {
      list-style: none;
      padding: 0;
    }

    .footer-links li {
      margin-bottom: 0.5rem;
    }

    .footer-links a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .footer-links a:hover {
      color: white;
    }

    .social-links {
      margin-top: 2rem;
    }

    .social-links a {
      display: inline-block;
      width: 40px;
      height: 40px;
      background: rgba(255,255,255,0.1);
      color: white;
      text-align: center;
      line-height: 40px;
      border-radius: 50%;
      margin: 0 0.5rem;
      transition: all 0.3s ease;
    }

    .social-links a:hover {
      background: white;
      color: #667eea;
      transform: translateY(-3px);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2.5rem;
      }
      
      .hero p {
        font-size: 1.1rem;
      }
      
      .btn-hero {
        display: block;
        margin: 0.5rem 0;
      }
      
      .feature-card {
        margin-bottom: 2rem;
      }
    }

    /* Loading Animation */
    .loading {
      display: none;
      text-align: center;
      padding: 2rem;
    }

    .spinner {
      border: 4px solid #f3f3f3;
      border-top: 4px solid #667eea;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 1s linear infinite;
      margin: 0 auto 1rem;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 3rem;
      color: #718096;
    }

    .empty-state i {
      font-size: 4rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index-enhanced.php">
        <i class="fas fa-graduation-cap me-2"></i> TTG College
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
              aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#timetable">Timetable</a></li>
          <li class="nav-item"><a class="nav-link" href="admin/login-modern.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="teacher/login-modern.php">Teacher Portal</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="home" class="hero">
    <div class="container">
      <div class="hero-content">
        <h1>🎓 College Timetable System</h1>
        <p class="lead">Modern, efficient, and user-friendly timetable management for educational institutions</p>
        <div class="hero-buttons">
          <a href="#timetable" class="btn-hero btn-hero-primary">
            <i class="fas fa-calendar-alt me-2"></i> View Timetables
          </a>
          <a href="teacher/login-modern.php" class="btn-hero btn-hero-outline">
            <i class="fas fa-user-graduate me-2"></i> Teacher Login
          </a>
        </div>
      </div>
    </div>
  </section>
  <!-- Features Section -->
  <section id="features" class="features">
    <div class="container">
      <div class="section-title">
        <h2>Why Choose Our System?</h2>
        <p>Comprehensive features designed for modern educational institutions</p>
      </div>
      
      <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="feature-card">
            <div class="feature-icon primary">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h4>Clash-Free Scheduling</h4>
            <p>Advanced algorithm prevents teacher and classroom conflicts automatically</p>
          </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="feature-card">
            <div class="feature-icon secondary">
              <i class="fas fa-users-cog"></i>
            </div>
            <h4>Role-Based Access</h4>
            <p>Separate portals for administrators and teachers with appropriate permissions</p>
          </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="feature-card">
            <div class="feature-icon success">
              <i class="fas fa-edit"></i>
            </div>
            <h4>Manual Editing</h4>
            <p>Easy-to-use interface for making real-time adjustments to generated timetables</p>
          </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
          <div class="feature-card">
            <div class="feature-icon warning">
              <i class="fas fa-download"></i>
            </div>
            <h4>Export Options</h4>
            <p>Download timetables in multiple formats including PDF and CSV</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Timetable Section -->
  <section id="timetable" class="timetable-section">
    <div class="container">
      <div class="section-title">
        <h2>Current Timetables</h2>
        <p>Browse and search through all active class schedules</p>
      </div>

      <!-- Filter Card -->
      <div class="filter-card">
        <div class="row align-items-end">
          <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Filter by Class</label>
            <select id="classFilter" class="filter-select">
              <option value="">All Classes</option>
              <?php 
              $classQuery = $dbh->query("SELECT id, name FROM classes ORDER BY name");
              $classes = $classQuery->fetchAll(PDO::FETCH_ASSOC);
              foreach($classes as $class): 
              ?>
                <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Filter by Day</label>
            <select id="dayFilter" class="filter-select">
              <option value="">All Days</option>
              <option value="Monday">Monday</option>
              <option value="Tuesday">Tuesday</option>
              <option value="Wednesday">Wednesday</option>
              <option value="Thursday">Thursday</option>
              <option value="Friday">Friday</option>
              <option value="Saturday">Saturday</option>
              <option value="Sunday">Sunday</option>
            </select>
          </div>
          
          <div class="col-md-4 mb-3">
            <div class="search-box">
              <input type="text" id="searchInput" class="search-input" placeholder="Search by subject, teacher, or room...">
              <i class="fas fa-search search-icon"></i>
            </div>
          </div>
        </div>
        
        <div class="row">
          <div class="col-12 text-center">
            <button id="clearFilters" class="btn btn-outline-secondary me-2">
              <i class="fas fa-times me-1"></i> Clear Filters
            </button>
            <button id="exportVisible" class="btn-filter">
              <i class="fas fa-download me-1"></i> Export Visible Data
            </button>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div id="loading" class="loading">
        <div class="spinner"></div>
        <p>Loading timetable data...</p>
      </div>

      <!-- Timetable Card -->
      <div class="timetable-card">
        <div class="timetable-header">
          <h4><i class="fas fa-calendar-week me-2"></i> <span id="tableTitle">All Class Timetables</span></h4>
          <small id="resultCount">Loading...</small>
        </div>
        
        <div class="table-responsive">
          <table class="table table-modern" id="timetableTable">
            <thead>
              <tr>
                <th><i class="fas fa-users me-1"></i> Class</th>
                <th><i class="fas fa-calendar-day me-1"></i> Day</th>
                <th><i class="fas fa-clock me-1"></i> Time</th>
                <th><i class="fas fa-book me-1"></i> Subject</th>
                <th><i class="fas fa-chalkboard-teacher me-1"></i> Teacher</th>
                <th><i class="fas fa-door-open me-1"></i> Room</th>
              </tr>
            </thead>
            <tbody id="timetableBody">
              <!-- Data will be loaded here -->
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="empty-state" style="display: none;">
          <i class="fas fa-calendar-times"></i>
          <h5>No Timetable Data Found</h5>
          <p>Try adjusting your filters or check back later when timetables are generated.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row footer-content">
        <div class="col-md-4 mb-4">
          <h5><i class="fas fa-graduation-cap me-2"></i> TTG College</h5>
          <p>Modern timetable management system designed for educational excellence.</p>
        </div>
        
        <div class="col-md-4 mb-4">
          <h5>Quick Links</h5>
          <ul class="footer-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#timetable">Timetables</a></li>
            <li><a href="admin/login.php">Admin Portal</a></li>
            <li><a href="teacher/login.php">Teacher Portal</a></li>
          </ul>
        </div>
        
        <div class="col-md-4 mb-4">
          <h5>Contact Info</h5>
          <ul class="footer-links">
            <li><i class="fas fa-envelope me-2"></i> info@ttgcollege.edu</li>
            <li><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
            <li><i class="fas fa-map-marker-alt me-2"></i> College Campus</li>
          </ul>
        </div>
      </div>
      
      <div class="social-links">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
      </div>
      
      <hr style="margin: 2rem 0; border-color: rgba(255,255,255,0.1);">
      <p>&copy; <?php echo date("Y"); ?> TTG College Timetable System. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Mobile Navigation -->
  <?php include('components/mobile-nav.php'); ?>

  <!-- PWA Install Banner -->
  <div id="installBanner" class="install-banner" style="display: none;">
    <div class="install-content">
      <div class="install-icon">
        <i class="fas fa-download"></i>
      </div>
      <div class="install-text">
        <h6>Install TTG College</h6>
        <p>Get quick access to timetables</p>
      </div>
      <div class="install-actions">
        <button id="installBtn" class="btn-install">Install</button>
        <button id="dismissBtn" class="btn-dismiss">×</button>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/frontend.js"></script>
  
  <!-- PWA Service Worker Registration -->
  <script>
    // Service Worker Registration
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('/ttg/sw.js')
          .then(registration => {
            console.log('TTG: SW registered successfully');
            
            // Check for updates
            registration.addEventListener('updatefound', () => {
              const newWorker = registration.installing;
              newWorker.addEventListener('statechange', () => {
                if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                  showUpdateNotification();
                }
              });
            });
          })
          .catch(error => {
            console.log('TTG: SW registration failed');
          });
      });
    }

    // PWA Install Prompt
    let deferredPrompt;
    const installBanner = document.getElementById('installBanner');
    const installBtn = document.getElementById('installBtn');
    const dismissBtn = document.getElementById('dismissBtn');

    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      deferredPrompt = e;
      
      // Show install banner after 3 seconds
      setTimeout(() => {
        if (!localStorage.getItem('pwa-dismissed')) {
          installBanner.style.display = 'block';
          installBanner.classList.add('show');
        }
      }, 3000);
    });

    installBtn.addEventListener('click', async () => {
      if (deferredPrompt) {
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        
        if (outcome === 'accepted') {
          console.log('TTG: PWA installed');
        }
        
        deferredPrompt = null;
        installBanner.style.display = 'none';
      }
    });

    dismissBtn.addEventListener('click', () => {
      installBanner.style.display = 'none';
      localStorage.setItem('pwa-dismissed', 'true');
    });

    // Update notification
    function showUpdateNotification() {
      if (confirm('A new version of TTG College is available. Update now?')) {
        window.location.reload();
      }
    }

    // Network status indicator
    function updateNetworkStatus() {
      const body = document.body;
      if (navigator.onLine) {
        body.classList.remove('offline');
        body.classList.add('online');
      } else {
        body.classList.remove('online');
        body.classList.add('offline');
      }
    }

    window.addEventListener('online', updateNetworkStatus);
    window.addEventListener('offline', updateNetworkStatus);
    updateNetworkStatus();
  </script>

  <style>
    /* PWA Install Banner */
    .install-banner {
      position: fixed;
      bottom: 20px;
      left: 20px;
      right: 20px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      z-index: 1000;
      transform: translateY(100px);
      opacity: 0;
      transition: all 0.3s ease;
    }

    .install-banner.show {
      transform: translateY(0);
      opacity: 1;
    }

    .install-content {
      display: flex;
      align-items: center;
      padding: 1rem;
      gap: 1rem;
    }

    .install-icon {
      width: 50px;
      height: 50px;
      background: var(--primary-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.2rem;
    }

    .install-text {
      flex: 1;
    }

    .install-text h6 {
      margin: 0;
      font-weight: 600;
      color: #2d3748;
    }

    .install-text p {
      margin: 0;
      font-size: 0.9rem;
      color: #718096;
    }

    .install-actions {
      display: flex;
      gap: 0.5rem;
    }

    .btn-install {
      background: var(--primary-gradient);
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-install:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-dismiss {
      background: #e2e8f0;
      color: #718096;
      border: none;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-dismiss:hover {
      background: #cbd5e0;
    }

    /* Network Status Indicator */
    body.offline::before {
      content: 'Offline Mode';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: #ff6b6b;
      color: white;
      text-align: center;
      padding: 0.5rem;
      font-weight: 600;
      z-index: 9999;
      animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
      from { transform: translateY(-100%); }
      to { transform: translateY(0); }
    }

    /* Mobile optimizations */
    @media (max-width: 991.98px) {
      .install-banner {
        bottom: 90px; /* Account for mobile nav */
      }
    }
  </style>
</body>
</html>
