            </div>
        </main>
    </div>

    <!-- Script for mobile sidebar toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarClose = document.getElementById('sidebarClose');
            const backdrop = document.querySelector('[x-show="isSidebarOpen"]');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                if (backdrop) backdrop.style.display = 'block';
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                if (backdrop) backdrop.style.display = 'none';
            }

            function toggleSidebar() {
                if (sidebar.classList.contains('-translate-x-full')) {
                    openSidebar();
                } else {
                    closeSidebar();
                }
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }

            // New: close button inside sidebar
            if (sidebarClose) {
                sidebarClose.addEventListener('click', closeSidebar);
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
                backdrop.style.display = 'none';
            }
        });
    </script>
</body>
</html>

