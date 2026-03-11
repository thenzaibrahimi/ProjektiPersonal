<?php

function explorer_destinations(){

register_post_type('destination',

array(
'labels'=>array(
'name'=>'Destinations',
'singular_name'=>'Destination'
),

'public'=>true,

'has_archive'=>true,

'menu_icon'=>'dashicons-location',

'supports'=>array(
'title',
'editor',
'thumbnail',
'excerpt'
)

));

}

add_action('init','explorer_destinations');

?>