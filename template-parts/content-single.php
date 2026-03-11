<article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>

<header class="entry-header">

<h1 class="entry-title">
<?php the_title(); ?>
</h1>

</header>

<?php if(has_post_thumbnail()) : ?>

<div class="post-thumbnail">
<?php the_post_thumbnail('large'); ?>
</div>

<?php endif; ?>

<div class="entry-content">

<?php the_content(); ?>

</div>

<footer class="entry-footer">

<p class="post-meta">

Posted on <?php echo get_the_date(); ?>

</p>

</footer>

</article>