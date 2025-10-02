<div class="sidebar-modern" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header-modern">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                <i class="fas fa-graduation-cap text-white text-xl"></i>
            </div>
            <div class="sidebar-brand-text">
                <h3 class="text-lg font-bold text-white">TTG Admin</h3>
                <p class="text-xs text-white text-opacity-80">Timetable System</p>
            </div>
        </div>
    </div>
    
    <!-- Navigation -->
    <div class="sidebar-nav-modern">
        <!-- Main Section -->
        <div class="nav-section mb-6">
            <div class="nav-section-title">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 block">Main</span>
            </div>
            
            <a href="dashboard-modern.php" class="sidebar-nav-item-modern active">
                <i class="fas fa-home"></i>
                <span class="nav-text">Dashboard</span>
            </a>
            
            <a href="time-table-modern.php" class="sidebar-nav-item-modern">
                <i class="fas fa-calendar-alt"></i>
                <span class="nav-text">Timetable Management</span>
            </a>
        </div>
        
        <!-- Management Section -->
        <div class="nav-section mb-6">
            <div class="nav-section-title">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 block">Management</span>
            </div>
            
            <a href="class-modern.php" class="sidebar-nav-item-modern">
                <i class="fas fa-users"></i>
                <span class="nav-text">Classes</span>
            </a>
            
            <a href="subject-modern.php" class="sidebar-nav-item-modern">
                <i class="fas fa-book"></i>
                <span class="nav-text">Subjects</span>
            </a>
            
            <!-- Teachers Dropdown -->
            <div class="nav-dropdown">
                <a href="#" class="sidebar-nav-item-modern nav-dropdown-toggle" onclick="toggleDropdown(this)">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span class="nav-text">Teachers</span>
                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                </a>
                <div class="nav-dropdown-menu">
                    <a href="teacher-modern.php" class="nav-dropdown-item">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Manage Teachers</span>
                    </a>
                </div>
            </div>
            
            <a href="subjectclass-allocation-modern.php" class="sidebar-nav-item-modern">
                <i class="fas fa-link"></i>
                <span class="nav-text">Subject Allocation</span>
            </a>
        </div>
        
        <!-- Resources Section -->
        <div class="nav-section mb-6">
            <div class="nav-section-title">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 block">Resources</span>
            </div>
            
            <a href="classroom-modern.php" class="sidebar-nav-item-modern">
                <i class="fas fa-door-open"></i>
                <span class="nav-text">Classrooms</span>
            </a>
            
            <a href="timeslot-modern.php" class="sidebar-nav-item-modern">
                <i class="fas fa-clock"></i>
                <span class="nav-text">Time Slots</span>
            </a>
        </div>
        
        <!-- Settings Section -->
        <div class="nav-section">
            <div class="nav-section-title">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 block">Settings</span>
            </div>
            
            <a href="profile-modern.php" class="sidebar-nav-item-modern">
                <i class="fas fa-user"></i>
                <span class="nav-text">Profile</span>
            </a>
            
            <a href="change-password-modern.php" class="sidebar-nav-item-modern">
                <i class="fas fa-key"></i>
                <span class="nav-text">Change Password</span>
            </a>
            
            <a href="logout.php" class="sidebar-nav-item-modern text-red-600 hover:bg-red-50">
                <i class="fas fa-sign-out-alt"></i>
                <span class="nav-text">Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="p-4 border-t border-gray-200">
            <div class="flex items-center gap-3">
                <?php
                $aid=$_SESSION['ttgaid'];
                $sql="SELECT * from tbladmin where ID=:aid";
                $query = $dbh -> prepare($sql);
                $query->bindParam(':aid',$aid,PDO::PARAM_STR);
                $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                if($query->rowCount() > 0) {
                    foreach($results as $row) {
                ?>
                <div class="w-10 h-10 bg-gradient-primary rounded-full flex items-center justify-center text-white font-semibold">
                    <?php echo strtoupper(substr($row->AdminName, 0, 1)); ?>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-medium text-gray-900 truncate"><?php echo $row->AdminName; ?></div>
                    <div class="text-xs text-gray-500 truncate"><?php echo $row->Email; ?></div>
                </div>
                <?php 
                    }
                } 
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

<style>
/* Navigation Dropdown Styles */
.nav-dropdown {
    position: relative;
}

.nav-dropdown-toggle {
    position: relative;
}

.dropdown-arrow {
    position: absolute;
    right: var(--space-4);
    top: 50%;
    transform: translateY(-50%);
    font-size: var(--text-xs);
    transition: transform var(--transition-fast);
}

.nav-dropdown.open .dropdown-arrow {
    transform: translateY(-50%) rotate(180deg);
}

.nav-dropdown-menu {
    max-height: 0;
    overflow: hidden;
    transition: max-height var(--transition-base);
    margin-left: var(--space-8);
    margin-top: var(--space-1);
}

.nav-dropdown.open .nav-dropdown-menu {
    max-height: 200px;
}

.nav-dropdown-item {
    display: flex;
    align-items: center;
    gap: var(--space-3);
    padding: var(--space-2) var(--space-4);
    color: var(--gray-500);
    text-decoration: none;
    border-radius: var(--radius-md);
    transition: all var(--transition-fast);
    font-size: var(--text-sm);
    margin-bottom: var(--space-1);
}

.nav-dropdown-item:hover {
    background: var(--gray-100);
    color: var(--gray-700);
    transform: translateX(4px);
}

.nav-dropdown-item i {
    width: 16px;
    text-align: center;
    font-size: var(--text-xs);
}

/* Sidebar collapsed state */
.sidebar-modern.collapsed {
    width: 80px;
}

.sidebar-modern.collapsed .sidebar-brand-text,
.sidebar-modern.collapsed .nav-text,
.sidebar-modern.collapsed .nav-section-title,
.sidebar-modern.collapsed .sidebar-footer {
    display: none;
}

.sidebar-modern.collapsed .sidebar-nav-item-modern {
    justify-content: center;
    padding: var(--space-3);
}

.sidebar-modern.collapsed .nav-dropdown-menu {
    display: none;
}

/* Mobile Sidebar */
.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: var(--z-modal-backdrop);
    display: none;
}

@media (max-width: 768px) {
    .sidebar-modern {
        transform: translateX(-100%);
        z-index: var(--z-modal);
    }
    
    .sidebar-modern.show {
        transform: translateX(0);
    }
    
    .sidebar-overlay.show {
        display: block;
    }
}

/* Active state highlighting */
.sidebar-nav-item-modern.active {
    background: var(--gradient-primary);
    color: white;
    box-shadow: var(--shadow-md);
}

.sidebar-nav-item-modern.active:hover {
    background: var(--gradient-primary);
    color: white;
    transform: none;
}

/* Smooth transitions */
.sidebar-modern * {
    transition: all var(--transition-fast);
}

/* Custom scrollbar for sidebar */
.sidebar-modern::-webkit-scrollbar {
    width: 6px;
}

.sidebar-modern::-webkit-scrollbar-track {
    background: var(--gray-100);
}

.sidebar-modern::-webkit-scrollbar-thumb {
    background: var(--gray-300);
    border-radius: var(--radius-full);
}

.sidebar-modern::-webkit-scrollbar-thumb:hover {
    background: var(--gray-400);
}
</style>

<script>
// Dropdown toggle functionality
function toggleDropdown(element) {
    event.preventDefault();
    const dropdown = element.parentElement;
    dropdown.classList.toggle('open');
}

// Mobile sidebar functions
function openMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.add('show');
    overlay.classList.add('show');
}

function closeMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
}

// Set active navigation item based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navItems = document.querySelectorAll('.sidebar-nav-item-modern');
    
    navItems.forEach(item => {
        const href = item.getAttribute('href');
        if (href && href.includes(currentPage)) {
            // Remove active class from all items
            navItems.forEach(nav => nav.classList.remove('active'));
            // Add active class to current item
            item.classList.add('active');
        }
    });
});

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const dropdowns = document.querySelectorAll('.nav-dropdown');
    
    dropdowns.forEach(dropdown => {
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove('open');
        }
    });
});
</script>
