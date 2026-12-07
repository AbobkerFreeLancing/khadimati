<?php
// admin/includes/footer.php
?>
        </main>
    </div> <!-- End Main Layout Wrapper -->
</div> <!-- End #admin-app -->

<style>
    /* Styling for sidebar collapse/expand transitions */
    @media (min-width: 1024px) {
        #main-sidebar.is-collapsed {
            transform: translateX(100%);
            margin-right: -16rem !important;
            width: 0 !important;
            min-width: 0 !important;
            padding: 0 !important;
            opacity: 0;
            pointer-events: none;
        }
    }
    @media (max-width: 1023px) {
        #main-sidebar {
            transform: translateX(100%);
        }
        #main-sidebar.mobile-open {
            transform: translateX(0) !important;
        }
    }
</style>

<script>
    const STORAGE_KEY = 'khadimati_admin_sidebar_collapsed';

    function isCollapsed() {
        return localStorage.getItem(STORAGE_KEY) === 'true';
    }

    function applySidebarState(collapsed) {
        const sidebar = document.getElementById('main-sidebar');
        const toggleIcon = document.getElementById('toggle-icon');
        const backdrop = document.getElementById('sidebar-backdrop');
        const isMobile = window.innerWidth < 1024;

        if (!sidebar) return;

        if (isMobile) {
            // Remove desktop collapse class
            sidebar.classList.remove('is-collapsed');
            
            if (collapsed) {
                sidebar.classList.remove('mobile-open');
                if (backdrop) backdrop.classList.add('hidden');
            } else {
                sidebar.classList.add('mobile-open');
                if (backdrop) backdrop.classList.remove('hidden');
            }
            if (toggleIcon) toggleIcon.className = 'fas fa-bars text-lg';
        } else {
            // Desktop logic
            if (backdrop) backdrop.classList.add('hidden');
            sidebar.classList.remove('mobile-open');

            if (collapsed) {
                sidebar.classList.add('is-collapsed');
                if (toggleIcon) toggleIcon.className = 'fas fa-bars text-lg text-secondary';
            } else {
                sidebar.classList.remove('is-collapsed');
                if (toggleIcon) toggleIcon.className = 'fas fa-bars text-lg';
            }
        }
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('main-sidebar');
        if (!sidebar) return; // حماية إذا لم يوجد العنصر في الصفحة

        const isMobile = window.innerWidth < 1024;
        
        if (isMobile) {
            const isOpen = sidebar.classList.contains('mobile-open');
            applySidebarState(isOpen); // toggle
        } else {
            const newState = !isCollapsed();
            localStorage.setItem(STORAGE_KEY, newState);
            applySidebarState(newState);
        }
    }

    // Apply saved state immediately when DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        const isMobile = window.innerWidth < 1024;
        if (isMobile) {
            applySidebarState(true); // default closed on mobile
        } else {
            applySidebarState(isCollapsed());
        }

        window.addEventListener('resize', function() {
            const isMobileResized = window.innerWidth < 1024;
            if (isMobileResized) {
                applySidebarState(true);
            } else {
                applySidebarState(isCollapsed());
            }
        });
    });
</script>
</body>
</html>
