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

final class DCX_Admin
{
    public const PAGE_DASH = 'design-cart-xmas';
    public const PAGE_SETTINGS = 'design-cart-xmas-settings';

    /** @var self|null */
    private static $instance = null;

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function boot(): void
    {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        add_filter('admin_body_class', [$this, 'admin_body_class']);
        add_filter('plugin_action_links_' . DCX_BASENAME, [$this, 'action_links']);
        add_action('wp_ajax_dcx_toggle_status', [$this, 'ajax_toggle_status']);
    }

    /**
     * @param string[] $links
     * @return string[]
     */
    public function action_links(array $links): array
    {
        $url = self::page_url(self::PAGE_SETTINGS);

        array_unshift(
            $links,
            '<a href="' . esc_url($url) . '">' . esc_html__('Ustawienia', 'design-cart-xmas') . '</a>'
        );

        return $links;
    }

    public function admin_body_class(string $classes): string
    {
        if ($this->is_plugin_page()) {
            $classes .= ' dcx-admin';
        }

        return $classes;
    }

    public function register_menu(): void
    {
        add_menu_page(
            __('Design Cart Xmas', 'design-cart-xmas'),
            __('Design Cart Xmas', 'design-cart-xmas'),
            'manage_options',
            self::PAGE_DASH,
            ['DCX_Admin_Dashboard', 'render'],
            'dashicons-star-filled',
            59
        );

        add_submenu_page(
            self::PAGE_DASH,
            __('Kokpit', 'design-cart-xmas'),
            __('Kokpit', 'design-cart-xmas'),
            'manage_options',
            self::PAGE_DASH,
            ['DCX_Admin_Dashboard', 'render']
        );

        add_submenu_page(
            self::PAGE_DASH,
            __('Ustawienia', 'design-cart-xmas'),
            __('Ustawienia', 'design-cart-xmas'),
            'manage_options',
            self::PAGE_SETTINGS,
            ['DCX_Admin_Settings', 'render']
        );
    }

    public function register_settings(): void
    {
        register_setting(
            'dcx_settings_group',
            DCX_Config::OPTION_KEY,
            [
                'type' => 'array',
                'sanitize_callback' => [DCX_Settings::class, 'sanitize'],
                'default' => DCX_Settings::defaults(),
            ]
        );
    }

    public static function page_url(string $page, array $args = []): string
    {
        return add_query_arg(array_merge(['page' => $page], $args), admin_url('admin.php'));
    }

    private function is_plugin_page(string $hook = ''): bool
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $page = isset($_GET['page']) ? sanitize_key((string) $_GET['page']) : '';

        return in_array($page, [self::PAGE_DASH, self::PAGE_SETTINGS], true);
    }

    public function enqueue_assets(string $hook): void
    {
        if (!$this->is_plugin_page($hook)) {
            return;
        }

        $base = DCX_URL . 'assets/admin/';
        $css = $base . 'css/';
        $js = $base . 'js/';
        $ver = DCX_VERSION;

        wp_enqueue_style(
            'dcx-font-awesome',
            $base . 'vendor/font-awesome/font-awesome.min.css',
            [],
            '4.7.0'
        );

        $fa_woff2 = esc_url($base . 'vendor/font-awesome/fonts/fontawesome-webfont.woff2');
        $fa_woff = esc_url($base . 'vendor/font-awesome/fonts/fontawesome-webfont.woff');
        $fa_ttf = esc_url($base . 'vendor/font-awesome/fonts/fontawesome-webfont.ttf');
        wp_add_inline_style(
            'dcx-font-awesome',
            "@font-face{font-family:'FontAwesome';src:url('{$fa_woff2}') format('woff2')," .
            "url('{$fa_woff}') format('woff'),url('{$fa_ttf}') format('truetype');" .
            "font-weight:normal;font-style:normal;font-display:block;}"
        );

        $sheets = [
            'dc-tokens',
            'dc-hero',
            'dc-layout',
            'dc-tabs',
            'dc-accordion',
            'dc-switch',
            'dc-dimension',
            'dc-forms',
            'dc-colorpicker',
        ];
        $prev = 'dcx-font-awesome';

        foreach ($sheets as $sheet) {
            $handle = 'dcx-' . $sheet;
            wp_enqueue_style($handle, $css . $sheet . '.css', [$prev], $ver);
            $prev = $handle;
        }

        wp_enqueue_style('dcx-admin-overrides', $css . 'admin-overrides.css', [$prev], $ver);
        wp_enqueue_style('dcx-admin', $css . 'admin.css', ['dcx-admin-overrides'], $ver);

        wp_enqueue_script('dcx-colorpicker', $js . 'dc-colorpicker.js', [], $ver, true);
        wp_enqueue_script('dcx-dimension', $js . 'dc-dimension.js', [], $ver, true);
        wp_enqueue_script('dcx-interface', $js . 'dc-interface.js', ['dcx-colorpicker', 'dcx-dimension'], $ver, true);
        wp_enqueue_script('dcx-admin', $js . 'admin.js', ['dcx-interface'], $ver, true);

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $active_tab = isset($_GET['tab']) ? sanitize_key((string) $_GET['tab']) : '';
        if (!in_array($active_tab, ['general', 'content', 'appearance'], true)) {
            $active_tab = '';
        }

        wp_localize_script('dcx-admin', 'dcxAdmin', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('dcx_admin_nonce'),
            'activeTab' => $active_tab,
            'i18n' => [
                'on' => __('Włączony', 'design-cart-xmas'),
                'off' => __('Wyłączony', 'design-cart-xmas'),
                'saved' => __('Zapisano zmiany.', 'design-cart-xmas'),
                'error' => __('Nie udało się zapisać zmian.', 'design-cart-xmas'),
            ],
        ]);
    }

    public function ajax_toggle_status(): void
    {
        check_ajax_referer('dcx_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Brak uprawnień.', 'design-cart-xmas')]);
        }

        $enabled = !empty($_POST['enabled']) ? '1' : '0';
        $raw = get_option(DCX_Config::OPTION_KEY, []);
        if (!is_array($raw)) {
            $raw = [];
        }
        $raw['enabled'] = $enabled;
        update_option(DCX_Config::OPTION_KEY, $raw);

        wp_send_json_success([
            'enabled' => $enabled,
            'on' => __('Włączony', 'design-cart-xmas'),
            'off' => __('Wyłączony', 'design-cart-xmas'),
        ]);
    }
}
