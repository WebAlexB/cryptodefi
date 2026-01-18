<?php
/* Template Name: Contact */
get_header(); ?>

<section class="page-hero">
  <div class="wrap">
    <h1 class="page-hero__title"><?php the_title(); ?></h1>
    <p class="page-hero__text"><?php echo esc_html__('Send a message — we reply to the email you provide.', 'cryptodefi'); ?></p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <?php echo do_shortcode('[cryptodefi_contact]'); ?>
  </div>
</section>

<?php get_footer(); ?>
