<footer class="main-footer">

<div class="container">
    <p>
        <?php echo
        get_theme_mod('footer_text'); ?>
    </p>

    <?php
    wp_nav_menu(
        array(
            'theme_location'=>'footer_menu'
        )
    );
    ?>

</div>

</footer>

<?php wp_footer(); ?>

</body>
</html>