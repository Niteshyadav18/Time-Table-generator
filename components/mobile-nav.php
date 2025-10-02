<!-- Mobile Bottom Navigation -->
<div class="mobile-nav d-lg-none">
    <div class="mobile-nav-container">
        <a href="#home" class="mobile-nav-item active">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="#timetable" class="mobile-nav-item">
            <i class="fas fa-calendar-alt"></i>
            <span>Timetable</span>
        </a>
        <a href="teacher/login.php" class="mobile-nav-item">
            <i class="fas fa-user-graduate"></i>
            <span>Teacher</span>
        </a>
        <a href="admin/login.php" class="mobile-nav-item">
            <i class="fas fa-cog"></i>
            <span>Admin</span>
        </a>
    </div>
</div>

<style>
.mobile-nav {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: white;
    border-top: 1px solid #e2e8f0;
    box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
    z-index: 1000;
    padding: 0.5rem 0;
}

.mobile-nav-container {
    display: flex;
    justify-content: space-around;
    align-items: center;
    max-width: 100%;
    margin: 0 auto;
}

.mobile-nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: #718096;
    padding: 0.5rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    min-width: 60px;
}

.mobile-nav-item:hover,
.mobile-nav-item.active {
    color: #667eea;
    background: rgba(102, 126, 234, 0.1);
    text-decoration: none;
}

.mobile-nav-item i {
    font-size: 1.2rem;
    margin-bottom: 0.25rem;
}

.mobile-nav-item span {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Add bottom padding to body on mobile to account for fixed nav */
@media (max-width: 991.98px) {
    body {
        padding-bottom: 80px;
    }
}
</style>

<script>
// Mobile navigation active state
document.addEventListener('DOMContentLoaded', function() {
    const mobileNavItems = document.querySelectorAll('.mobile-nav-item');
    
    // Update active state based on scroll position
    window.addEventListener('scroll', function() {
        const sections = ['home', 'features', 'timetable'];
        const scrollPos = window.scrollY + 100;
        
        sections.forEach(sectionId => {
            const section = document.getElementById(sectionId);
            if (section) {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;
                
                if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                    mobileNavItems.forEach(item => item.classList.remove('active'));
                    const activeItem = document.querySelector(`.mobile-nav-item[href="#${sectionId}"]`);
                    if (activeItem) activeItem.classList.add('active');
                }
            }
        });
    });
});
</script>
