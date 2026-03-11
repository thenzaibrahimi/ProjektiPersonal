<?php

function explorer_customizer($wp_customize){

$wp_customize->add_section(
'hero_section',
array(
'title'=>'Hero Section'
)
);

$wp_customize->add_setting(
'hero_title',
array(
'default'=>'Explore The World',
'sanitize_callback'=>'sanitize_text_field'
)
);

$wp_customize->add_control(
'hero_title',
array(
'label'=>'Hero Title',
'section'=>'hero_section',
'type'=>'text'
)
);


$wp_customize->add_setting(
'footer_text',
array(
'default'=>'© Explorer Travel Blog',
'sanitize_callback'=>'sanitize_text_field'
)
);

$wp_customize->add_control(
'footer_text',
array(
'label'=>'Footer Text',
'section'=>'title_tagline',
'type'=>'text'
)
);

}

add_action('customize_register','explorer_customizer');

?>