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

final class DCX_Admin_Dashboard
{
    public static function render(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $settings = DCX_Settings::get();
        $enabled = ($settings['enabled'] ?? '1') === '1';

        DCX_Admin_Helpers::page_start(__('Design Cart Xmas — Kokpit', 'design-cart-xmas'));
        DCX_Admin_Helpers::render_hero(
            __('Xmas', 'design-cart-xmas'),
            [
                [
                    'href' => DCX_Admin::page_url(DCX_Admin::PAGE_SETTINGS),
                    'label' => __('Ustawienia', 'design-cart-xmas'),
                    'icon' => 'fa fa-cog',
                    'class' => 'dc-btn dc-btn--light',
                ],
                [
                    'href' => home_url('/'),
                    'label' => __('Podgląd sklepu', 'design-cart-xmas'),
                    'icon' => 'fa fa-external-link',
                    'class' => 'dc-btn dc-btn--ghost',
                    'title' => __('Otwórz stronę w nowej karcie', 'design-cart-xmas'),
                ],
            ],
            [
                ['href' => admin_url('plugins.php'), 'label' => __('Wtyczki', 'design-cart-xmas')],
                ['label' => __('Design Cart Xmas', 'design-cart-xmas')],
                ['label' => __('Kokpit', 'design-cart-xmas')],
            ],
            'fa fa-snowflake-o'
        );

        echo '<div class="dc-page__wrap"><div class="dc-form-card"><div class="dc-interface">';
        echo '<div class="dc-form-card__body">';

        echo '<div class="dcx-intro">';
        echo '<p class="dcx-intro__eyebrow">' . esc_html__('Design Cart · Moduł świąteczny', 'design-cart-xmas') . '</p>';
        echo '<h2 class="dcx-intro__title">' . esc_html__('Panel szablonu świątecznego', 'design-cart-xmas') . '</h2>';
        echo '<p class="dcx-intro__text">' . esc_html__('Wybierz sekcję, którą chcesz ustawić. Kartka świąteczna to pełna sceneria origami z animacją, śniegiem i parallaksą — możesz ją włączyć, wyłączyć oraz dopasować treść i typografię.', 'design-cart-xmas') . '</p>';
        echo '</div>';

        DCX_Admin_Helpers::section_start(
            'fa fa-power-off',
            __('Status modułu', 'design-cart-xmas'),
            __('Włącz lub wyłącz kartkę na stronie. Zmiana działa od razu, bez zapisywania formularza.', 'design-cart-xmas')
        );

        echo '<div class="dcx-status-row">';
        echo '<label class="dc-toggle">';
        echo '<input class="dc-toggle__input" type="checkbox" id="dcx-status-toggle" value="1"' . checked($enabled, true, false) . '>';
        echo '<span class="dc-toggle__track"></span>';
        echo '<span>' . esc_html__('Kartka świąteczna na stronie', 'design-cart-xmas') . '</span>';
        echo '</label>';
        echo '<span class="dcx-status-badge' . ($enabled ? ' is-on' : '') . '" id="dcx-status-badge">' . ($enabled ? esc_html__('Włączony', 'design-cart-xmas') : esc_html__('Wyłączony', 'design-cart-xmas')) . '</span>';
        echo '<span class="dcx-status-version">' . esc_html__('Wersja', 'design-cart-xmas') . ': ' . esc_html(DCX_VERSION) . '</span>';
        echo '</div>';

        DCX_Admin_Helpers::section_end();

        $tiles = [
            [
                'href' => DCX_Admin::page_url(DCX_Admin::PAGE_SETTINGS, ['tab' => 'general']),
                'icon' => 'fa-cog',
                'name' => __('Ustawienia ogólne', 'design-cart-xmas'),
                'desc' => __('Włącznik, wyświetlanie na wszystkich stronach lub tylko na startowej, częstotliwość otwierania i opóźnienie.', 'design-cart-xmas'),
            ],
            [
                'href' => DCX_Admin::page_url(DCX_Admin::PAGE_SETTINGS, ['tab' => 'content']),
                'icon' => 'fa-font',
                'name' => __('Treści', 'design-cart-xmas'),
                'desc' => __('Tytuł, życzenia i przycisk CTA dla każdego języka. CTA może zamykać popup albo prowadzić do adresu URL.', 'design-cart-xmas'),
            ],
            [
                'href' => DCX_Admin::page_url(DCX_Admin::PAGE_SETTINGS, ['tab' => 'appearance']),
                'icon' => 'fa-paint-brush',
                'name' => __('Wygląd', 'design-cart-xmas'),
                'desc' => __('Typografia tytułu, treści życzeń oraz przycisku CTA — krój pisma, rozmiar, kolor i wyrównanie.', 'design-cart-xmas'),
            ],
            [
                'href' => home_url('/'),
                'icon' => 'fa-external-link',
                'name' => __('Podgląd na stronie', 'design-cart-xmas'),
                'desc' => __('Otwórz stronę w nowej karcie i zobacz kartkę na żywo.', 'design-cart-xmas'),
                'external' => true,
            ],
        ];

        echo '<div class="dcx-tiles">';
        foreach ($tiles as $tile) {
            echo '<a class="dcx-tile" href="' . esc_url($tile['href']) . '"' . (!empty($tile['external']) ? ' target="_blank" rel="noopener"' : '') . '>';
            echo '<span class="dcx-tile__icon"><i class="fa ' . esc_attr($tile['icon']) . '"></i></span>';
            echo '<span class="dcx-tile__body">';
            echo '<span class="dcx-tile__name">' . esc_html($tile['name']) . '</span>';
            echo '<span class="dcx-tile__desc">' . esc_html($tile['desc']) . '</span>';
            echo '</span>';
            echo '<span class="dcx-tile__more">' . esc_html__('Otwórz', 'design-cart-xmas') . ' <i class="fa fa-chevron-right"></i></span>';
            echo '</a>';
        }
        echo '</div>';

        echo '</div></div></div></div>';
        DCX_Admin_Helpers::page_end();
    }
}
