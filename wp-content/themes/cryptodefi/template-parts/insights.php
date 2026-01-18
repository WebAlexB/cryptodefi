<section class="section section--alt">
	<div class="wrap">
		<div class="insights">
			<div class="insights__left">
				<h2 class="h2"><?php
                    echo esc_html__(
                        'Crypto & DeFi Insights — Blockchain News, Analytics & Market Trends',
                        'cryptodefi'
                    ); ?></h2>

				<p class="muted">
                    <?php
                    echo esc_html__(
                        'Stay updated with the latest cryptocurrency news, DeFi analytics, and blockchain market insights. We publish expert articles, price overviews, and deep-dive research to help traders, investors, and Web3 founders make informed decisions in the fast-moving crypto ecosystem.',
                        'cryptodefi'
                    ); ?>
				</p>

				<ul class="list">
					<li><?php
                        echo esc_html__(
                            'Daily updates on Bitcoin, Ethereum, Altcoins & DeFi protocols',
                            'cryptodefi'
                        ); ?></li>
					<li><?php
                        echo esc_html__('In-depth guides on yield farming, staking, NFTs & Web3', 'cryptodefi'); ?></li>
					<li><?php
                        echo esc_html__('Clean dark UI optimized for mobile and desktop readers', 'cryptodefi'); ?></li>
					<li><?php
                        echo esc_html__(
                            'Featured articles, editorial sliders, and categorized post grids',
                            'cryptodefi'
                        ); ?></li>
					<li><?php
                        echo esc_html__(
                            'Dedicated contact page for partnerships and collaborations',
                            'cryptodefi'
                        ); ?></li>
				</ul>

				<a class="btn btn--primary" href="<?php
                echo esc_url(home_url('/contact/')); ?>">
                    <?php
                    echo esc_html__('Get in touch with our Crypto Editorial Team', 'cryptodefi'); ?>
				</a>
			</div>

			<div class="insights__right">
				<div class="grid4">
					<div class="grid4__item" style="background-image:url('<?php
                    echo esc_url(cryptodefi_asset('img/block-1.png')); ?>')"></div>
					<div class="grid4__item" style="background-image:url('<?php
                    echo esc_url(cryptodefi_asset('img/block-2.png')); ?>')"></div>
					<div class="grid4__item" style="background-image:url('<?php
                    echo esc_url(cryptodefi_asset('img/block-3.png')); ?>')"></div>
					<div class="grid4__item" style="background-image:url('<?php
                    echo esc_url(cryptodefi_asset('img/block-4.png')); ?>')"></div>
				</div>
			</div>
		</div>
	</div>
</section>
