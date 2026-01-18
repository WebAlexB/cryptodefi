<?php get_header(); ?>
<section class="page-hero">
  <div class="wrap">
    <h1 class="page-hero__title"><?php echo esc_html(get_bloginfo('name')); ?></h1>
    <p class="page-hero__text"><?php echo esc_html__('Latest posts and updates', 'cryptodefi'); ?></p>
  </div>
</section>

<section class="posts">
  <div class="wrap">
    <div class="posts-grid">
      <?php if (have_posts()): while (have_posts()): the_post(); ?>
        <article class="post-card">
          <a class="post-card__thumb" href="<?php the_permalink(); ?>">
            <?php if (has_post_thumbnail()): the_post_thumbnail('large'); else: ?>
              <img src="<?php echo esc_url(cryptodefi_asset('img/grid-1.webp')); ?>" alt="" loading="lazy">
            <?php endif; ?>
          </a>
          <div class="post-card__body">
            <div class="post-card__meta"><?php echo esc_html(get_the_date()); ?></div>
            <h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div class="post-card__excerpt"><?php the_excerpt(); ?></div>
          </div>
        </article>
      <?php endwhile; endif; ?>
    </div>

    <div class="pagination"><?php the_posts_pagination(); ?></div>
  </div>
</section>

<?php get_footer(); ?>
