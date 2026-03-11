<?php get_header(); ?>
<div class="container">
    <h1>Blog Posts</h1>
<?php
    if(have_posts()) :
    while(have_posts()) :
    the_post();

    get_template_part('template-parts/content');
    endwhile;

else:
    echo "<p>Mo posts found</p>";
endif;
?>
</div>
<?php get_sidebar(); ?>
<?php get_footer(); ?>