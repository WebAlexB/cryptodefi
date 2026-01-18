<?php
declare(strict_types=1);

namespace WTPG;

if (!defined('ABSPATH')) exit;

final class Plugin
{
    private static ?Plugin $instance = null;

    public static function instance(): Plugin
    {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function init(): void
    {
        require_once WTPG_PATH . 'includes/Admin/Menu.php';
        require_once WTPG_PATH . 'includes/Admin/Assets.php';

        require_once WTPG_PATH . 'includes/Services/PostGenerator.php';
        require_once WTPG_PATH . 'includes/Services/WpmlService.php';

        (new Admin\Menu())->hooks();
        (new Admin\Assets())->hooks();
    }
}
