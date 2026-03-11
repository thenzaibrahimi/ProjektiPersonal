<?php
/*
Template Name: Destination Page
*/
?>

<?php get_header(); ?>

<div class="container">
    <h1>All Destinations</h1>

<?php
$args=array(
    'post_type' => 'destination',
    'posts_per_page' =>-1
);

$query = new WP_Query($args);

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

<?php get_footer(); ?>