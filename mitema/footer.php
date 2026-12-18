</main>

<?php get_sidebar(); ?>

<footer class="site-footer">
    <p><?php bloginfo('name'); ?> · Hecho en WordPress</p>
    <?php
    wp_nav_menu(array(
        'theme_location' => 'pie',
        'container' => 'nav',
        'depth' => 1,
        'fallback_cb' => false,
    ));
    ?>
</footer>
</div>
<?php wp_footer(); ?>
</body>

</html>