<?php

if ( ! defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 64,
        'width'       => 100,
        'flex-width'  => true,
        'flex-height' => true,
    ]);
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'main_menu'   => __('Main Menu', 'cryptodefi'),
        'footer_menu' => __('Footer Menu', 'cryptodefi'),
    ]);
});

add_action('init', function () {
    register_post_type('ai_post', [
        'labels'              => [
            'name'                  => __('AI Posts', 'cryptodefi'),
            'singular_name'         => __('AI Post', 'cryptodefi'),
            'menu_name'             => __('AI Posts', 'cryptodefi'),
            'name_admin_bar'        => __('AI Post', 'cryptodefi'),
            'add_new'               => __('Add New', 'cryptodefi'),
            'add_new_item'          => __('Add New AI Post', 'cryptodefi'),
            'new_item'              => __('New AI Post', 'cryptodefi'),
            'edit_item'             => __('Edit AI Post', 'cryptodefi'),
            'view_item'             => __('View AI Post', 'cryptodefi'),
            'all_items'             => __('All AI Posts', 'cryptodefi'),
            'search_items'          => __('Search AI Posts', 'cryptodefi'),
            'not_found'             => __('No AI posts found.', 'cryptodefi'),
            'not_found_in_trash'    => __('No AI posts found in Trash.', 'cryptodefi'),
            'featured_image'        => __('Featured image', 'cryptodefi'),
            'set_featured_image'    => __('Set featured image', 'cryptodefi'),
            'remove_featured_image' => __('Remove featured image', 'cryptodefi'),
            'use_featured_image'    => __('Use as featured image', 'cryptodefi'),
            'archives'              => __('AI Posts Archives', 'cryptodefi'),
            'insert_into_item'      => __('Insert into AI post', 'cryptodefi'),
            'uploaded_to_this_item' => __('Uploaded to this AI post', 'cryptodefi'),
            'filter_items_list'     => __('Filter AI posts list', 'cryptodefi'),
            'items_list_navigation' => __('AI posts list navigation', 'cryptodefi'),
            'items_list'            => __('AI posts list', 'cryptodefi'),
        ],
        'public'              => true,
        'has_archive'         => true,
        'rewrite'             => ['slug' => 'ai'],
        'menu_position'       => 6,
        'menu_icon'           => 'dashicons-robot',
        'supports'            => ['title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions'],
        'show_in_rest'        => true,
        'taxonomies'          => ['category', 'post_tag'],
        'hierarchical'        => false,
        'exclude_from_search' => false,
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('cryptodefi-style', get_stylesheet_uri(), [], '1.0');
    wp_enqueue_style('cryptodefi-main', get_template_directory_uri() . '/assets/css/style.css', [], '1.0');
    wp_enqueue_script('cryptodefi-main', get_template_directory_uri() . '/assets/js/main.js', [], '1.0', true);

    wp_localize_script('cryptodefi-main', 'CRYPTODEFI', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
});

function cryptodefi_asset(string $path): string
{
    return get_template_directory_uri() . '/assets/' . ltrim($path, '/');
}

function cryptodefi_get_accent(): string
{
    $c = get_theme_mod('cryptodefi_accent', '#22c55e');
    $c = is_string($c) ? trim($c) : '#22c55e';

    return $c ?: '#22c55e';
}

add_action('customize_register', function ($wp_customize) {
    $wp_customize->add_section('cryptodefi_home', [
        'title'    => __('CryptoDeFi: Home', 'cryptodefi'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('cryptodefi_accent', [
        'default'           => '#22c55e',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
    $wp_customize->add_control(
        new WP_Customize_Color_Control($wp_customize, 'cryptodefi_accent', [
            'label'   => __('Accent color', 'cryptodefi'),
            'section' => 'cryptodefi_home',
        ])
    );

    $wp_customize->add_setting('cryptodefi_hero_title', [
        'default'           => 'Crypto & DeFi Insights',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('cryptodefi_hero_title', [
        'label'   => __('Hero title', 'cryptodefi'),
        'type'    => 'text',
        'section' => 'cryptodefi_home',
    ]);

    $wp_customize->add_setting('cryptodefi_hero_subtitle', [
        'default'           => 'Modern research, market basics and Web3 guides — short and useful.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('cryptodefi_hero_subtitle', [
        'label'   => __('Hero subtitle', 'cryptodefi'),
        'type'    => 'textarea',
        'section' => 'cryptodefi_home',
    ]);
});

add_action('wp_head', function () {
    $accent = cryptodefi_get_accent();
    echo '<style>:root{--accent:' . esc_html($accent) . ';}</style>';
}, 20);

function cryptodefi_contact_form_shortcode(): string
{
    $sent = (bool)get_transient('cryptodefi_contact_sent_' . (int)get_current_user_id());

    ob_start(); ?>
	<div class="c-contact">
        <?php
        if ($sent): ?>
			<div class="c-alert c-alert--success"><?php
                echo esc_html__('Thanks! We received your message.', 'cryptodefi'); ?></div>
        <?php
        endif; ?>

		<form class="c-form" method="post" action="<?php
        echo esc_url(get_permalink()); ?>">
			<input type="hidden" name="cryptodefi_contact" value="1">
            <?php
            wp_nonce_field('cryptodefi_contact', 'cryptodefi_nonce'); ?>

			<label class="c-field">
				<span><?php
                    echo esc_html__('Name', 'cryptodefi'); ?></span>
				<input type="text" name="name" required>
			</label>

			<label class="c-field">
				<span><?php
                    echo esc_html__('Email', 'cryptodefi'); ?></span>
				<input type="email" name="email" required>
			</label>

			<label class="c-field">
				<span><?php
                    echo esc_html__('Topic', 'cryptodefi'); ?></span>
				<input type="text" name="topic" placeholder="<?php
                echo esc_attr__('DeFi, security, partnerships…', 'cryptodefi'); ?>">
			</label>

			<label class="c-field">
				<span><?php
                    echo esc_html__('Message', 'cryptodefi'); ?></span>
				<textarea name="message" rows="6" required></textarea>
			</label>

			<button class="btn btn--primary" type="submit"><?php
                echo esc_html__('Send message', 'cryptodefi'); ?></button>
		</form>
	</div>
    <?php
    return (string)ob_get_clean();
}

add_shortcode('cryptodefi_contact', 'cryptodefi_contact_form_shortcode');

add_action('template_redirect', function () {
    if (empty($_POST['cryptodefi_contact'])) {
        return;
    }

    if (empty($_POST['cryptodefi_nonce']) || ! wp_verify_nonce(
            (string)$_POST['cryptodefi_nonce'],
            'cryptodefi_contact'
        )) {
        wp_die('Bad nonce.');
    }

    $name    = sanitize_text_field((string)($_POST['name'] ?? ''));
    $email   = sanitize_email((string)($_POST['email'] ?? ''));
    $topic   = sanitize_text_field((string)($_POST['topic'] ?? ''));
    $message = sanitize_textarea_field((string)($_POST['message'] ?? ''));

    if ( ! $name || ! $email || ! $message) {
        wp_safe_redirect(get_permalink());
        exit;
    }

    $to      = get_option('admin_email');
    $subject = 'CryptoDeFi Contact: ' . ($topic ?: 'Message');
    $body    = "Name: {$name}\nEmail: {$email}\nTopic: {$topic}\n\nMessage:\n{$message}\n";
    $headers = ['Reply-To: ' . $name . ' <' . $email . '>'];

    wp_mail($to, $subject, $body, $headers);

    set_transient('cryptodefi_contact_sent_' . (int)get_current_user_id(), 1, 60);
    wp_safe_redirect(get_permalink() . '#contact');
    exit;
});
