            </div>
        </main>
    </div>

    <!-- Script for mobile sidebar toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const backdrop = document.querySelector('[x-show="isSidebarOpen"]');
            
            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                if (sidebar.classList.contains('-translate-x-full')) {
                    backdrop.style.display = 'none';
                } else {
                    backdrop.style.display = 'block';
                }
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }
            if (backdrop) {
                backdrop.addEventListener('click', toggleSidebar);
                // hide on load for desktop
                backdrop.style.display = 'none'; 
            }
        });
    </script>
</body>
</html>
