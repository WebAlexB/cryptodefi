<section class="section">
	<div class="wrap">
		<div class="section-head section-head--row">
			<div>
				<h2 class="h2">
                    <?php
                    echo esc_html__('Latest Crypto & DeFi News, Guides and Market Insights', 'cryptodefi'); ?>
				</h2>

				<p class="muted">
                    <?php
                    echo esc_html__(
                        'Read our newest AI-powered articles about cryptocurrency markets, Bitcoin and Ethereum updates, DeFi protocols, staking and yield strategies, blockchain security, and Web3 adoption. Each post is structured for SEO and updated automatically from the WordPress admin.',
                        'cryptodefi'
                    );
                    ?>
				</p>
			</div>
		</div>

		<div class="posts-grid">
            <?php
            $q = new WP_Query([
                'post_type'      => 'ai_post',
                'posts_per_page' => 6,
            ]);

            if ($q->have_posts()):
                while ($q->have_posts()):
                    $q->the_post(); ?>
					<article class="post-card">
						<a class="post-card__thumb" href="<?php
                        the_permalink(); ?>">
                            <?php
                            if (has_post_thumbnail()): ?>
                                <?php
                                the_post_thumbnail('large'); ?>
                            <?php
                            else: ?>
								<img
										src="<?php
                                        echo esc_url(cryptodefi_asset('img/grid-1.webp')); ?>"
										alt="<?php
                                        echo esc_attr(get_the_title()); ?>"
										loading="lazy"
								>
                            <?php
                            endif; ?>
						</a>

						<div class="post-card__body">
							<div class="post-card__meta">
                                <?php
                                echo esc_html(get_the_date()); ?>
							</div>

							<h3 class="post-card__title">
								<a href="<?php
                                the_permalink(); ?>">
                                    <?php
                                    the_title(); ?>
								</a>
							</h3>

							<div class="post-card__excerpt">
                                <?php
                                the_excerpt(); ?>
							</div>
						</div>
					</article>
                <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
		</div>
	</div>
</section>
