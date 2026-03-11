<?php get_header(); ?>

<div class="conatiner">
<?php
while(have_posts()):
the_post();

get_template_part('template-parts/page', 'content');
endwhile;
?>

</div>

<?php get_footer(); ?>