<div class="sidebar-modern" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header-modern">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                <i class="fas fa-graduation-cap text-white text-xl"></i>
            </div>
            <div class="sidebar-brand-text" style="flex: 1; min-width: 0;">
                <h3 style="font-size: 18px; font-weight: 700; color: white; margin: 0 0 4px 0; line-height: 1.2;">ScheduleEase</h3>
                <p style="font-size: 12px; color: rgba(255, 255, 255, 0.8); margin: 0; line-height: 1.2;">Smart Scheduling</p>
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
            
            <a href="dashboard-modern.php" class="sidebar-nav-item-modern active" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; box-sizing: border-box;">
                <i class="fas fa-home" style="width: 20px; text-align: center; flex-shrink: 0;"></i>
                <span class="nav-text" style="flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Dashboard</span>
            </a>
            
            <a href="time-table-modern.php" class="sidebar-nav-item-modern" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; box-sizing: border-box;">
                <i class="fas fa-calendar-alt" style="width: 20px; text-align: center; flex-shrink: 0;"></i>
                <span class="nav-text" style="flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Schedules</span>
            </a>
        </div>
        
        <!-- Management Section -->
        <div class="nav-section mb-6">
            <div class="nav-section-title">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 block">Management</span>
            </div>
            
            <a href="class-modern.php" class="sidebar-nav-item-modern" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; box-sizing: border-box;">
                <i class="fas fa-users" style="width: 20px; text-align: center; flex-shrink: 0;"></i>
                <span class="nav-text" style="flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Classes</span>
            </a>
            
            <a href="subject-modern.php" class="sidebar-nav-item-modern" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; box-sizing: border-box;">
                <i class="fas fa-book" style="width: 20px; text-align: center; flex-shrink: 0;"></i>
                <span class="nav-text" style="flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Subjects</span>
            </a>
            
            <!-- Teachers Dropdown -->
            <div class="nav-dropdown">
                <a href="#" class="sidebar-nav-item-modern nav-dropdown-toggle" onclick="toggleDropdown(this)" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; box-sizing: border-box; position: relative;">
                    <i class="fas fa-chalkboard-teacher" style="width: 20px; text-align: center; flex-shrink: 0;"></i>
                    <span class="nav-text" style="flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Teachers</span>
                    <i class="fas fa-chevron-down dropdown-arrow" style="position: absolute; right: 16px;"></i>
                </a>
                <div class="nav-dropdown-menu">
                    <a href="teacher-modern.php" class="nav-dropdown-item">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Manage Teachers</span>
                    </a>
                </div>
            </div>
            
            <a href="subjectclass-allocation-modern.php" class="sidebar-nav-item-modern" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; box-sizing: border-box;">
                <i class="fas fa-link" style="width: 20px; text-align: center; flex-shrink: 0;"></i>
                <span class="nav-text" style="flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Subject Allocation</span>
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
            
            <a href="change-password-modern.php" class="sidebar-nav-item-modern" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; width: 100%; box-sizing: border-box;">
                <i class="fas fa-key" style="width: 20px; text-align: center; flex-shrink: 0;"></i>
                <span class="nav-text" style="flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Change Password</span>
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
/* Sidebar Base Styles - Override all other styles */
.sidebar-modern {
    width: 280px !important;
    min-width: 280px !important;
    max-width: 280px !important;
    height: 100vh !important;
    position: fixed !important;
    left: 0 !important;
    top: 0 !important;
    background: white !important;
    border-right: 1px solid #e5e7eb !important;
    z-index: 1000 !important;
    overflow-y: auto !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
    display: block !important;
}

.sidebar-header-modern {
    padding: 24px !important;
    background: linear-gradient(135deg, #6366f1 0%, #d946ef 100%) !important;
    color: white !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

.sidebar-header-modern .flex {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
}

.sidebar-brand-text {
    flex: 1 !important;
}

.sidebar-brand-text h3 {
    font-size: 18px !important;
    font-weight: 700 !important;
    color: white !important;
    margin: 0 0 4px 0 !important;
    line-height: 1.2 !important;
    display: block !important;
}

.sidebar-brand-text p {
    font-size: 12px !important;
    color: rgba(255, 255, 255, 0.8) !important;
    margin: 0 !important;
    line-height: 1.2 !important;
    display: block !important;
}

.w-10.h-10 {
    width: 40px !important;
    height: 40px !important;
    border-radius: 12px !important;
    background: rgba(255, 255, 255, 0.2) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex-shrink: 0 !important;
}

.sidebar-nav-modern {
    padding: 16px !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

.sidebar-nav-item-modern {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    padding: 12px 16px !important;
    color: #6b7280 !important;
    text-decoration: none !important;
    border-radius: 8px !important;
    transition: all 0.2s ease !important;
    margin-bottom: 4px !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    width: 100% !important;
    box-sizing: border-box !important;
}

.sidebar-nav-item-modern:hover {
    background: #f3f4f6;
    color: #374151;
    transform: translateX(4px);
}

.sidebar-nav-item-modern.active {
    background: linear-gradient(135deg, #6366f1 0%, #d946ef 100%);
    color: white;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.sidebar-nav-item-modern i {
    width: 20px;
    text-align: center;
    font-size: 16px;
    flex-shrink: 0;
}

.nav-text {
    flex: 1 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    font-weight: 500 !important;
    display: block !important;
    color: inherit !important;
}

.nav-section {
    margin-bottom: 24px !important;
    width: 100% !important;
}

.nav-section-title {
    margin-bottom: 12px !important;
}

.nav-section-title span {
    font-size: 11px !important;
    font-weight: 600 !important;
    color: #9ca3af !important;
    text-transform: uppercase !important;
    letter-spacing: 0.05em !important;
    margin-bottom: 12px !important;
    display: block !important;
    padding-left: 16px !important;
}

.sidebar-footer {
    margin-top: auto;
    padding: 16px;
    border-top: 1px solid #e5e7eb;
}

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

.nav-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    flex: 1;
}

/* Sidebar collapsed state */
.sidebar-modern.collapsed {
    width: 80px;
}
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
