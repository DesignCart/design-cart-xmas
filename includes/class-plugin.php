<?php
/**
 * Design Cart Xmas
 * Code: design-cart-xmas
 * Autor: Paweł Nosko — https://www.designcart.pl/pawel-nosko.html
 * Firma: Design Cart — https://www.designcart.pl/
 */

if (!defined('ABSPATH')) {
    exit;
}

final class DCX_Plugin
{
    /** @var self|null */
    private static $instance = null;

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public static function activate(): void
    {
        if (get_option(DCX_Config::OPTION_KEY, null) === null) {
            add_option(DCX_Config::OPTION_KEY, DCX_Settings::defaults());
        }
    }

    public function boot(): void
    {
        if (is_admin()) {
            DCX_Admin::instance()->boot();
        }

        DCX_Frontend::instance()->boot();
    }
}
