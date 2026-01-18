<?php
declare(strict_types=1);

namespace WTPG\Admin;

if (!defined('ABSPATH')) exit;

final class Assets
{
    public function hooks(): void
    {
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
    }

    public function enqueue(string $hook): void
    {
        if ($hook !== 'tools_page_wtpg') return;

        wp_enqueue_media();

        wp_enqueue_script(
            'wtpg-admin',
            WTPG_URL . 'assets/admin.js',
            ['jquery'],
            WTPG_VER,
            true
        );
    }
}
