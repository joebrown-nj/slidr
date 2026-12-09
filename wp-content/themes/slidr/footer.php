<footer class="footer">
    <div class="wrap">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">SLIDR<small>SANDWICH CO.</small></a>
        <div>
            <strong>Explore</strong><br>
            <a href="<?php echo esc_url(slidr_shop()); ?>">Menu</a><br>
            <a href="<?php echo esc_url(home_url('/#story')); ?>">Our story</a>
        </div>
        <div>
            Old Bridge, NJ<br>
            © <?php echo esc_html(wp_date('Y')); ?> SLIDR Sandwich Co.
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
