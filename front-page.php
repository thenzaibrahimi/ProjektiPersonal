<?php get_header(); ?>

<section class="hero">

<h1>
<?php echo get_theme_mod('hero_title'); ?>
</h1>

</section>


<section class="featured-destinations">

<h2>Featured Destinations</h2>

<div class="container">

<?php

$args=array(
'post_type'=>'destination',
'posts_per_page'=>3
);

$query=new WP_Query($args);

while($query->have_posts()):
$query->the_post();

get_template_part(
'template-parts/content',
'destination'
);

endwhile;

wp_reset_postdata();

?>

</div>

</section>


<section class="latest-blog">

<h2>Latest Travel Stories</h2>

<div class="container">

<?php

$args=array(
'post_type'=>'post',
'posts_per_page'=>3
);

$query=new WP_Query($args);

while($query->have_posts()):
$query->the_post();

get_template_part('template-parts/content');

endwhile;

?>

</div>

</section>

<?php get_footer(); ?>