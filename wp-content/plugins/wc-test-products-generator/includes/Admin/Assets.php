<?php
declare(strict_types=1);

namespace WCTPG\Admin;

if (!defined('ABSPATH')) exit;

final class Assets
{
    public function hooks(): void
    {
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
    }

    public function enqueue(string $hook): void
    {
        if ($hook !== 'woocommerce_page_wctpg') return;

        wp_enqueue_media();

        wp_enqueue_script(
            'wctpg-admin',
            WCTPG_URL . 'assets/admin.js',
            ['jquery'],
            WCTPG_VER,
            true
        );
    }
}
