<footer role="contentinfo">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> My Store. All rights reserved.</p>
        <nav class="footer-nav" aria-label="Footer Menu">
            <ul>
                <li><a href="<?php echo site_url('/about'); ?>">About Us</a></li>
                <li><a href="<?php echo site_url('/contact'); ?>">Contact</a></li>
                <li><a href="<?php echo site_url('/privacy-policy'); ?>">Privacy Policy</a></li>
            </ul>
        </nav>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>