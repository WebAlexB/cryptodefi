<?php get_header(); ?>
<?php while (have_posts()): the_post(); ?>
<section class="post-hero">
  <div class="wrap">
    <div class="post-hero__meta"><?php echo esc_html(get_the_date()); ?></div>
    <h1 class="post-hero__title"><?php the_title(); ?></h1>
  </div>
</section>

<section class="post-single">
  <div class="wrap post-single__grid">
    <div class="post-single__content">
      <?php if (has_post_thumbnail()): ?>
        <div class="post-single__thumb"><?php the_post_thumbnail('large'); ?></div>
      <?php endif; ?>
      <div class="prose"><?php the_content(); ?></div>
    </div>

    <aside class="post-single__aside">
      <div class="side-card">
        <div class="side-card__title"><?php echo esc_html__('Quick links', 'cryptodefi'); ?></div>
        <a class="side-link" href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <a class="side-link" href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>">Blog</a>
        <a class="side-link" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>
      </div>

      <div class="side-card">
        <div class="side-card__title"><?php echo esc_html__('Latest posts', 'cryptodefi'); ?></div>
        <?php
        $q = new WP_Query(['post_type'=>'post','posts_per_page'=>4,'post__not_in'=>[get_the_ID()]]);
        while ($q->have_posts()): $q->the_post(); ?>
          <a class="mini-post" href="<?php the_permalink(); ?>">
            <span class="mini-post__t"><?php the_title(); ?></span>
            <span class="mini-post__d"><?php echo esc_html(get_the_date()); ?></span>
          </a>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </aside>
  </div>
</section>
<?php endwhile; ?>
<?php get_footer(); ?>
