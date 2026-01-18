<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <div class="wrap header__inner">
      <?php the_custom_logo(); ?>

    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
      <span class="nav-toggle__line"></span>
      <span class="nav-toggle__line"></span>
      <span class="nav-toggle__line"></span>
      <span class="sr-only"><?php echo esc_html__('Menu', 'cryptodefi'); ?></span>
    </button>

    <nav id="site-nav" class="site-nav" aria-label="Main navigation">
      <?php
      wp_nav_menu([
        'theme_location' => 'main_menu',
        'container' => false,
        'fallback_cb' => '__return_empty_string',
        'menu_class' => 'menu',
      ]);
      ?>
      <a class="btn btn--ghost nav__cta" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php echo esc_html__('Contact', 'cryptodefi'); ?></a>
    </nav>
  </div>
</header>

<main class="site-main">
