            </div> <!-- End admin-content -->
        </div> <!-- End admin-main -->
    </div> <!-- End admin-container -->

    <script>
        const adminMenuToggle = document.getElementById('adminMenuToggle');
        const adminSidebar = document.getElementById('adminSidebar');
        
        if (adminMenuToggle && adminSidebar) {
            adminMenuToggle.addEventListener('click', () => {
                adminSidebar.classList.toggle('active');
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                if (!adminSidebar.contains(e.target) && !adminMenuToggle.contains(e.target)) {
                    adminSidebar.classList.remove('active');
                }
            }
        });
    </script>
</body>
</html>
