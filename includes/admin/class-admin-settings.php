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

final class DCX_Admin_Settings
{
    public static function render(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $s = DCX_Settings::get();
        $opt = DCX_Config::OPTION_KEY;
        $languages = DCX_Languages::available();

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $tab = isset($_GET['tab']) ? sanitize_key((string) $_GET['tab']) : 'general';
        if (!in_array($tab, ['general', 'content', 'appearance'], true)) {
            $tab = 'general';
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $saved = isset($_GET['settings-updated']) && $_GET['settings-updated'] === 'true';

        DCX_Admin_Helpers::page_start(__('Design Cart Xmas — Ustawienia', 'design-cart-xmas'));
        DCX_Admin_Helpers::render_hero(
            __('Xmas', 'design-cart-xmas'),
            [
                [
                    'form' => 'dcx-settings-form',
                    'label' => __('Zapisz ustawienia', 'design-cart-xmas'),
                    'icon' => 'fa fa-save',
                    'class' => 'dc-btn dc-btn--light',
                ],
                [
                    'href' => DCX_Admin::page_url(DCX_Admin::PAGE_DASH),
                    'label' => '',
                    'icon' => 'fa fa-arrow-left',
                    'class' => 'dc-btn dc-btn--ghost',
                    'title' => __('Wróć do panelu', 'design-cart-xmas'),
                ],
            ],
            [
                ['href' => admin_url('plugins.php'), 'label' => __('Wtyczki', 'design-cart-xmas')],
                ['href' => DCX_Admin::page_url(DCX_Admin::PAGE_DASH), 'label' => __('Design Cart Xmas', 'design-cart-xmas')],
                ['label' => __('Ustawienia', 'design-cart-xmas')],
            ],
            'fa fa-snowflake-o'
        );

        echo '<div class="dc-page__wrap">';

        if ($saved) {
            echo '<div class="dcx-alert dcx-alert--ok"><i class="fa fa-check-circle"></i>';
            echo '<span>' . esc_html__('Zapisano ustawienia Design Cart Xmas.', 'design-cart-xmas') . '</span></div>';
        }

        echo '<div class="dc-form-card"><div class="dc-interface">';
        echo '<form id="dcx-settings-form" class="dc-form dc-form--full" method="post" action="options.php" novalidate>';
        settings_fields('dcx_settings_group');

        echo '<nav class="dc-nav dc-tabs" role="tablist">';
        $tabs = [
            'general' => ['icon' => 'fa-cog', 'label' => __('Ogólne', 'design-cart-xmas')],
            'content' => ['icon' => 'fa-font', 'label' => __('Treści', 'design-cart-xmas')],
            'appearance' => ['icon' => 'fa-paint-brush', 'label' => __('Wygląd', 'design-cart-xmas')],
        ];

        foreach ($tabs as $key => $info) {
            $on = $tab === $key;
            echo '<button type="button" class="dc-nav__btn dc-tabs__btn' . ($on ? ' dc-active' : '') . '" data-dc-tab="tab-' . esc_attr($key) . '" role="tab" aria-selected="' . ($on ? 'true' : 'false') . '">';
            echo '<i class="fa ' . esc_attr($info['icon']) . '"></i> ' . esc_html($info['label']) . '</button>';
        }
        echo '</nav>';

        echo '<div class="dc-form-card__body">';
        echo '<div id="dcx-tab-panels" class="dc-tab-panels">';

        echo '<div id="tab-general" class="dc-tab-panel' . ($tab === 'general' ? ' dc-active' : '') . '" role="tabpanel"' . ($tab === 'general' ? '' : ' hidden') . '>';
        self::tab_general($s, $opt);
        echo '</div>';

        echo '<div id="tab-content" class="dc-tab-panel' . ($tab === 'content' ? ' dc-active' : '') . '" role="tabpanel"' . ($tab === 'content' ? '' : ' hidden') . '>';
        self::tab_content($s, $opt, $languages);
        echo '</div>';

        echo '<div id="tab-appearance" class="dc-tab-panel' . ($tab === 'appearance' ? ' dc-active' : '') . '" role="tabpanel"' . ($tab === 'appearance' ? '' : ' hidden') . '>';
        self::tab_appearance($s);
        echo '</div>';

        echo '</div>';

        echo '<div class="dc-actions">';
        echo '<button type="submit" class="dc-btn dc-btn--primary"><i class="fa fa-save"></i> ' . esc_html__('Zapisz ustawienia', 'design-cart-xmas') . '</button>';
        echo '</div>';

        echo '</div>';
        echo '</form></div></div>';
        echo '</div>';
        DCX_Admin_Helpers::page_end();
    }

    /**
     * @param array<string, mixed> $s
     */
    private static function tab_general(array $s, string $opt): void
    {
        DCX_Admin_Helpers::section_start(
            'fa fa-power-off',
            __('Włączenie i wyświetlanie', 'design-cart-xmas'),
            __('Określ, gdzie i jak często kartka ma się otwierać.', 'design-cart-xmas')
        );

        DCX_Admin_Helpers::toggle(
            $opt . '[enabled]',
            __('Włącz moduł', 'design-cart-xmas'),
            ($s['enabled'] ?? '1') === '1',
            __('Po wyłączeniu kartka nie pojawi się na stronie. Ustawienia zostaną zapamiętane.', 'design-cart-xmas')
        );

        DCX_Admin_Helpers::section_end();

        DCX_Admin_Helpers::section_start(
            'fa fa-snowflake-o',
            __('Wyświetlanie kartki', 'design-cart-xmas'),
            __('Zdecyduj, na których stronach kartka może się pojawić.', 'design-cart-xmas')
        );

        DCX_Admin_Helpers::radio(
            $opt . '[scope]',
            __('Gdzie wyświetlać', 'design-cart-xmas'),
            [
                'all' => __('Na wszystkich stronach', 'design-cart-xmas'),
                'home' => __('Tylko na stronie startowej', 'design-cart-xmas'),
            ],
            (string) ($s['scope'] ?? 'all'),
            __('„Tylko na stronie startowej” oznacza, że kartka pojawi się wyłącznie na stronie głównej witryny.', 'design-cart-xmas')
        );

        DCX_Admin_Helpers::radio(
            $opt . '[frequency]',
            __('Jak często otwierać', 'design-cart-xmas'),
            [
                'once' => __('Tylko raz', 'design-cart-xmas'),
                'always' => __('Zawsze', 'design-cart-xmas'),
            ],
            (string) ($s['frequency'] ?? 'once'),
            __('„Tylko raz” zapamiętuje w przeglądarce, że odwiedzający widział już kartkę (domyślne). „Zawsze” otwiera kartkę przy każdym wejściu.', 'design-cart-xmas')
        );

        DCX_Admin_Helpers::number(
            $opt . '[delay]',
            __('Opóźnienie otwarcia (ms)', 'design-cart-xmas'),
            $s['delay'] ?? 500,
            0,
            10000,
            '50',
            __('Ile milisekund poczekać po wczytaniu strony, zanim kartka się otworzy. Domyślnie 500 ms.', 'design-cart-xmas')
        );

        DCX_Admin_Helpers::section_end();
    }

    /**
     * @param array<string, mixed> $s
     * @param array<string, string> $languages
     */
    private static function tab_content(array $s, string $opt, array $languages): void
    {
        DCX_Admin_Helpers::section_start(
            'fa fa-font',
            __('Treści kartki', 'design-cart-xmas'),
            __('Uzupełnij treści dla każdego języka. Przełącznik języka zmienia widoczne pola.', 'design-cart-xmas')
        );

        DCX_Admin_Helpers::lang_bar($languages);

        echo '<div class="dc-field">';
        echo '<label class="dc-label">' . esc_html__('Nadtytuł', 'design-cart-xmas') . '</label>';
        echo '<p class="dc-hint">' . esc_html__('Mały tekst nad tytułem. Zostaw puste, aby go ukryć.', 'design-cart-xmas') . '</p>';
        DCX_Admin_Helpers::lang_field('content[kicker]', $s['content']['kicker'] ?? [], 'text', 'dcx_kicker');
        echo '</div>';

        echo '<div class="dc-field">';
        echo '<label class="dc-label">' . esc_html__('Tytuł', 'design-cart-xmas') . '</label>';
        echo '<p class="dc-hint">' . esc_html__('Główny napis na kartce, np. „Wesołych Świąt”.', 'design-cart-xmas') . '</p>';
        DCX_Admin_Helpers::lang_field('content[title]', $s['content']['title'] ?? [], 'text', 'dcx_title');
        echo '</div>';

        echo '<div class="dc-field">';
        echo '<label class="dc-label">' . esc_html__('Treść życzeń', 'design-cart-xmas') . '</label>';
        echo '<p class="dc-hint">' . esc_html__('Główna treść na papierowej plakietce. Możesz używać wielu linii.', 'design-cart-xmas') . '</p>';
        DCX_Admin_Helpers::lang_field('content[text]', $s['content']['text'] ?? [], 'textarea', 'dcx_text', 5);
        echo '</div>';

        echo '<h4 class="dcx-subtitle">' . esc_html__('Przycisk CTA', 'design-cart-xmas') . '</h4>';
        echo '<p class="dc-hint dcx-subtitle-help">' . esc_html__('Przycisk pod życzeniami. Może zamykać kartkę lub przenosić do wybranego adresu.', 'design-cart-xmas') . '</p>';

        echo '<div class="dc-field">';
        echo '<label class="dc-label">' . esc_html__('Tekst przycisku', 'design-cart-xmas') . '</label>';
        echo '<p class="dc-hint">' . esc_html__('Np. „Zamknij kartkę” albo „Zobacz ofertę świąteczną”. Zostaw puste, aby ukryć przycisk.', 'design-cart-xmas') . '</p>';
        DCX_Admin_Helpers::lang_field('content[cta_text]', $s['content']['cta_text'] ?? [], 'text', 'dcx_cta_text');
        echo '</div>';

        DCX_Admin_Helpers::radio(
            $opt . '[cta_action]',
            __('Działanie przycisku', 'design-cart-xmas'),
            [
                'close' => __('Zamknij popup', 'design-cart-xmas'),
                'url' => __('Przekieruj do adresu URL', 'design-cart-xmas'),
            ],
            (string) ($s['cta_action'] ?? 'close'),
            __('Wybierz, co ma się stać po kliknięciu przycisku CTA.', 'design-cart-xmas'),
            true
        );

        $cta_active = ((string) ($s['cta_action'] ?? 'close')) === 'url';
        echo '<div class="dc-field dc-field--last" data-dcx-cta-url-field' . ($cta_active ? '' : ' hidden') . '>';
        echo '<label class="dc-label">' . esc_html__('Adres URL przycisku', 'design-cart-xmas') . '</label>';
        echo '<p class="dc-hint">' . esc_html__('Pełny adres (https://...) albo ścieżka względna zaczynająca się od „/”. Pole dotyczy każdego języka osobno.', 'design-cart-xmas') . '</p>';
        DCX_Admin_Helpers::lang_field('content[cta_url]', $s['content']['cta_url'] ?? [], 'text', 'dcx_cta_url', 1, 'https://... lub /sciezka');
        echo '</div>';

        DCX_Admin_Helpers::section_end();
    }

    /**
     * @param array<string, mixed> $s
     */
    private static function tab_appearance(array $s): void
    {
        $appearance = isset($s['appearance']) && is_array($s['appearance']) ? $s['appearance'] : DCX_Settings::default_appearance();

        DCX_Admin_Helpers::section_start(
            'fa fa-paint-brush',
            __('Typografia', 'design-cart-xmas'),
            __('Ustaw krój pisma, rozmiar, grubość, kolor i wyrównanie dla trzech elementów kartki.', 'design-cart-xmas')
        );
        echo '<p class="dc-hint" style="margin:0;">' . esc_html__('Kolorystyka tła i scenerii pozostaje zgodna z projektem świątecznym.', 'design-cart-xmas') . '</p>';
        DCX_Admin_Helpers::section_end();

        DCX_Admin_Helpers::typo_section('title', __('Typografia tytułu', 'design-cart-xmas'), $appearance['title'] ?? [], 20, 280);
        DCX_Admin_Helpers::typo_section('body', __('Typografia treści życzeń', 'design-cart-xmas'), $appearance['body'] ?? [], 10, 48);
        DCX_Admin_Helpers::typo_section('cta', __('Typografia przycisku CTA', 'design-cart-xmas'), $appearance['cta'] ?? [], 10, 64);
    }
}
