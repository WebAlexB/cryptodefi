</main>

<footer class="site-footer">
	<div class="wrap footer__grid">
		<div>
			<div class="footer__title"><?php
                echo esc_html(get_bloginfo('name')); ?></div>
			<div class="footer__text"><?php
                echo esc_html__(
                    'Crypto/DeFi content theme. Customize accent and hero text in the Customizer.',
                    'cryptodefi'
                ); ?></div>
		</div>

		<div>
			<div class="footer__title"><?php
                echo esc_html__('Links', 'cryptodefi'); ?></div>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer_menu',
                'container'      => false,
                'fallback_cb'    => '__return_empty_string',
                'menu_class'     => 'menu menu--footer',
            ]);
            ?>
		</div>

		<div>
			<div class="footer__title"><?php
                echo esc_html__('Newsletter', 'cryptodefi'); ?></div>
			<form class="nl" onsubmit="return false;">
				<input class="nl__input" type="email" placeholder="Email">
				<button class="btn btn--primary nl__btn" type="button"><?php
                    echo esc_html__('Join', 'cryptodefi'); ?></button>
			</form>
		</div>
	</div>

	<div class="wrap footer__bottom">
		<div>© <?php
            echo esc_html(date('Y')); ?> CryptoDeFi
		</div>
	</div>
</footer>

<?php
wp_footer(); ?>
</body>
</html>
