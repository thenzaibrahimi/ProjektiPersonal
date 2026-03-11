<?php

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/custom-post-types.php';
require get_template_directory() . '/inc/widgets.php';

function explorer_scripts(){

wp_enqueue_style(
'main-style',
get_template_directory_uri().'/css/main.css'
);

wp_enqueue_script(
'slider',
get_template_directory_uri().'/js/slider.js',
array(),
1.0,
true
);

wp_enqueue_script(
'menu',
get_template_directory_uri().'/js/menu.js',
array(),
1.0,
true
);

}

add_action('wp_enqueue_scripts','explorer_scripts');


function explorer_setup(){

add_theme_support('title-tag');

add_theme_support('post-thumbnails');

add_theme_support('custom-logo');

register_nav_menus(
array(
'main_menu'=>'Main Menu',
'footer_menu'=>'Footer Menu'
)
);

}

add_action('after_setup_theme','explorer_setup');

?>