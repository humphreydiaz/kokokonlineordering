</main>
    
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-2">&copy; <?php echo date('Y'); ?> <?php echo RESTAURANT_NAME; ?>. All rights reserved.</p>
            <p class="mb-0">
                <i class="fas fa-map-marker-alt"></i> <?php echo RESTAURANT_ADDRESS; ?>
                <br>
                <i class="fas fa-phone"></i> <?php echo RESTAURANT_PHONE; ?>
            </p>
        </div>
    </footer>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Global JS Variables -->
    <script>
        if (typeof SITE_URL === 'undefined') {
            var SITE_URL = '<?php echo SITE_URL; ?>';
        }
        if (typeof DEFAULT_IMG === 'undefined') {
            var DEFAULT_IMG = SITE_URL + '/assets/images/default_menu_image.jpg';
        }
    </script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js?v=<?php echo time(); ?>"></script>
    
    <?php if (isset($extra_js)): ?>
        <?php echo $extra_js; ?>
    <?php endif; ?>
</body>
</html>
