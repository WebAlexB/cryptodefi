<?php

$title = get_theme_mod(
    'cryptodefi_hero_title',
    'Crypto & DeFi Insights: News, Guides & Market Analysis'
);

$subtitle = get_theme_mod(
    'cryptodefi_hero_subtitle',
    'Actionable crypto research and DeFi tutorials — Bitcoin, Ethereum, altcoins, staking, security and Web3 trends. Clear, structured, and updated regularly.'
);

$slides = [
    [
        'img' => cryptodefi_asset('img/banner-1.png'),
        'tag' => 'DeFi',
        'h'   => 'DeFi explained: DEX, lending, staking & yield',
        'p'   => 'Understand how decentralized finance works with clear guides, protocol breakdowns, and practical examples — without hype or noise.',
    ],
    [
        'img' => cryptodefi_asset('img/banner-2.png'),
        'tag' => 'Security',
        'h'   => 'Crypto security: scams, audits & safe wallets',
        'p'   => 'Learn risk management basics: approvals, phishing patterns, smart-contract audit signals, and safer habits for DeFi users.',
    ],
    [
        'img' => cryptodefi_asset('img/banner-3.png'),
        'tag' => 'Web3',
        'h'   => 'Web3 use cases: wallets, NFTs & on-chain communities',
        'p'   => 'Explore real-world Web3 adoption: identity, creator tools, token-gated access, and practical blockchain products beyond hype.',
    ],
];
?>
<section class="hero">
	<div class="wrap hero__top">
		<h1 class="hero__title"><?php
            echo esc_html($title); ?></h1>
		<p class="hero__subtitle"><?php
            echo esc_html($subtitle); ?></p>

		<div class="hero__actions">
			<a class="btn btn--primary" href="<?php
            echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/')); ?>">
                <?php
                echo esc_html__('Explore crypto articles', 'cryptodefi'); ?>
			</a>

			<a class="btn btn--ghost" href="#contact">
                <?php
                echo esc_html__('Contact us', 'cryptodefi'); ?>
			</a>
		</div>
	</div>

	<div class="wrap">
		<div class="slider" data-slider>
			<div class="slider__track" data-slider-track>
                <?php
                foreach ($slides as $i => $s): ?>
					<div class="slider__slide" data-slide="<?php
                    echo esc_attr((string)$i); ?>">
						<div class="slider__media" style="background-image:url('<?php
                        echo esc_url($s['img']); ?>')"></div>

						<div class="slider__content">
							<div class="chip"><?php
                                echo esc_html($s['tag']); ?></div>
							<div class="slider__h"><?php
                                echo esc_html($s['h']); ?></div>
							<div class="slider__p"><?php
                                echo esc_html($s['p']); ?></div>
						</div>
					</div>
                <?php
                endforeach; ?>
			</div>

			<button class="slider__btn slider__btn--prev" type="button" aria-label="<?php
            echo esc_attr__('Previous', 'cryptodefi'); ?>" data-slider-prev>‹
			</button>
			<button class="slider__btn slider__btn--next" type="button" aria-label="<?php
            echo esc_attr__('Next', 'cryptodefi'); ?>" data-slider-next>›
			</button>

			<div class="slider__dots" data-slider-dots aria-label="<?php
            echo esc_attr__('Slider pagination', 'cryptodefi'); ?>"></div>
		</div>
	</div>
</section>
