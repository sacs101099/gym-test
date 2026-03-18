<?php
function gymfit_assignment_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('menus');
    register_nav_menus(array('primary' => __('Primary Menu', 'gymfit-assignment')));
}
add_action('after_setup_theme', 'gymfit_assignment_setup');

function gymfit_assignment_enqueue() {
    wp_enqueue_style('gymfit-assignment-style', get_stylesheet_uri(), array(), '1.0');
}
add_action('wp_enqueue_scripts', 'gymfit_assignment_enqueue');

function gymfit_assignment_menu_fallback() {
    echo '<ul>';
    wp_list_pages(array('title_li' => '', 'sort_column' => 'menu_order,post_title'));
    echo '</ul>';
}
