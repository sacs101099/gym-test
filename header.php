<?php ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="wrap header-inner">
    <div class="site-branding"><a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a></div>
    <nav class="main-navigation" aria-label="Primary Navigation">
      <?php wp_nav_menu(array('theme_location' => 'primary','container' => false,'fallback_cb' => 'gymfit_assignment_menu_fallback')); ?>
    </nav>
  </div>
</header>
