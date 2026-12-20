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

final class DCX_Frontend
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

    public function boot(): void
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_markup'], 5);
    }

    public function enqueue_assets(): void
    {
        $settings = DCX_Settings::get();

        if (!$this->should_show($settings)) {
            return;
        }

        wp_enqueue_style(
            'dcx-fonts',
            DCX_Config::FONTS_URL,
            [],
            DCX_VERSION
        );

        wp_enqueue_style(
            'dcx-frontend',
            DCX_URL . 'assets/frontend/css/front.css',
            ['dcx-fonts'],
            DCX_VERSION
        );

        wp_enqueue_script(
            'dcx-frontend',
            DCX_URL . 'assets/frontend/js/front.js',
            [],
            DCX_VERSION,
            true
        );

        wp_localize_script('dcx-frontend', 'dcXmasConfig', $this->payload($settings));
    }

    public function render_markup(): void
    {
        $settings = DCX_Settings::get();

        if (!$this->should_show($settings)) {
            return;
        }

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside DCX_Renderer.
        echo DCX_Renderer::render($this->payload($settings));
    }

    /**
     * @param array<string, mixed> $settings
     */
    private function should_show(array $settings): bool
    {
        if (($settings['enabled'] ?? '1') !== '1') {
            return false;
        }

        if (($settings['scope'] ?? 'all') === 'home' && !is_front_page()) {
            return false;
        }

        return true;
    }

    /**
     * @param array<string, mixed> $settings
     * @return array<string, mixed>
     */
    private function payload(array $settings): array
    {
        $payload = DCX_Settings::frontend_payload($settings);
        $payload['close_label'] = __('Zamknij kartkę świąteczną', 'design-cart-xmas');
        $payload['css_vars'] = DCX_Renderer::css_vars($payload['appearance']);

        return $payload;
    }
}
