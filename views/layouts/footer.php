    </div> <!-- end .app-main -->

    <!-- Alertify JS -->
    <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>

    <script>
        $(document).ready(function() {
            // Theme Toggle
            const savedTheme = localStorage.getItem('theme') || 'dark';
            setTheme(savedTheme);
            
            $('#themeToggle').click(function() {
                const currentTheme = $('body').hasClass('light-mode') ? 'light' : 'dark';
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                setTheme(newTheme);
                localStorage.setItem('theme', newTheme);
            });
            
            function setTheme(theme) {
                if (theme === 'light') {
                    $('body').addClass('light-mode');
                    $('#themeToggle i').removeClass('bi-moon-fill').addClass('bi-sun-fill');
                    $('#themeToggle .theme-text').text('Light Mode');
                } else {
                    $('body').removeClass('light-mode');
                    $('#themeToggle i').removeClass('bi-sun-fill').addClass('bi-moon-fill');
                    $('#themeToggle .theme-text').text('Dark Mode');
                }
            }
            
            // Logout handler
            $('#logoutBtn').click(function(e) {
                e.preventDefault();
                alertify.confirm("Confirm Logout", "Are you sure you want to log out?",
                    function() {
                        window.location.href = "<?php echo BASE_URL; ?>index.php?controller=auth&action=logout";
                    },
                    function() {
                        alertify.message("Logout cancelled");
                    }
                ).set({labels: {ok: 'Yes', cancel: 'No'}});
            });

            // Hamburger menu toggle
            $('#hamburgerBtn').click(function() {
                $('#sidebar').toggleClass('show');
            });

            // Close sidebar when clicking on a nav link (optional, for better UX on mobile)
            $('.nav-link').click(function() {
                if ($(window).width() <= 768) {
                    $('#sidebar').removeClass('show');
                }
            });
        });
    </script>
    
    <!-- Flash Messages -->
    <?php if (isset($_SESSION['message'])): ?>
    <script>
        alertify.set('notifier', 'position', 'bottom-right');
        var type = '<?php echo $_SESSION['message_type'] ?? "info"; ?>';
        var msg = '<?php echo addslashes($_SESSION['message']); ?>';
        
        if (type === 'success') {
            alertify.success(msg);
        } else if (type === 'error') {
            alertify.error(msg);
        } else {
            alertify.message(msg);
        }
    </script>
    <?php 
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['errors'])): ?>
    <script>
        <?php foreach ($_SESSION['errors'] as $error): ?>
            alertify.error('<?php echo addslashes($error); ?>');
        <?php endforeach; ?>
    </script>
    <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>
    
</body>
</html>