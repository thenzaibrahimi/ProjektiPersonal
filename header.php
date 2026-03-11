<!DOCTYPE html>
<html <?php language_attributes();?>>

<head>

<meta charset="<?php bloginfo('charset');?>">

<meta name="viewport" content="width=device-width, initial-scale=1">

<?php wp_head(); ?>

</head>

<body <?php body_class();?>>

<header class="main-header">

<div class="container">

<div class="logo">
<?php the_custom_logo(); ?>
</div>

<nav class="navigation">

<?php

wp_nav_menu(
array(
'theme_location'=>'main_menu'
)
);

?>

</nav>

<button id="mobile-menu">☰</button>

</div>

</header>