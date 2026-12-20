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

final class DCX_Admin_Helpers
{
    public static function page_start(string $title): void
    {
        echo '<div class="wrap dcx-wrap"><h1>' . esc_html($title) . '</h1>';
        echo '<div class="dc-page dcx-page">';
    }

    public static function page_end(): void
    {
        echo '</div></div>';
    }

    /**
     * @param array<int, array<string, string>> $actions
     * @param array<int, array<string, string>> $crumbs
     */
    public static function render_hero(string $title, array $actions, array $crumbs, string $icon = 'fa fa-snowflake-o'): void
    {
        $logo = DCX_URL . 'assets/admin/images/dc-logo-white.png';

        echo '<div class="dc-hero">';
        echo '<div class="dc-hero__mesh"></div>';
        echo '<img class="dc-hero__logo" src="' . esc_url($logo) . '" alt="" aria-hidden="true" width="384" height="384">';
        echo '<div class="dc-hero__orb dc-hero__orb--1"></div>';
        echo '<div class="dc-hero__orb dc-hero__orb--2"></div>';
        echo '<div class="dc-hero__inner"><div class="dc-hero__row">';
        echo '<div class="dc-hero__brand">';
        echo '<span class="dc-hero__icon"><i class="' . esc_attr($icon) . '"></i></span>';
        echo '<div><p class="dc-hero__eyebrow">Design Cart</p>';
        echo '<h1 class="dc-hero__title">' . esc_html($title) . '</h1></div></div>';
        echo '<div class="dc-hero__actions">';

        foreach ($actions as $action) {
            $class = $action['class'] ?? 'dc-btn dc-btn--light';
            $icon_cls = $action['icon'] ?? '';
            $label = $action['label'] ?? '';
            $title_attr = $action['title'] ?? '';

            if (!empty($action['form'])) {
                echo '<button type="submit" form="' . esc_attr($action['form']) . '" class="' . esc_attr($class) . '"';
                if ($title_attr !== '') {
                    echo ' title="' . esc_attr($title_attr) . '"';
                }
                echo '>';
                if ($icon_cls !== '') {
                    echo '<i class="' . esc_attr($icon_cls) . '"></i> ';
                }
                echo esc_html($label) . '</button>';
            } else {
                echo '<a class="' . esc_attr($class) . '" href="' . esc_url($action['href'] ?? '') . '"';
                if ($title_attr !== '') {
                    echo ' title="' . esc_attr($title_attr) . '"';
                }
                echo '>';
                if ($icon_cls !== '') {
                    echo '<i class="' . esc_attr($icon_cls) . '"></i> ';
                }
                echo esc_html($label) . '</a>';
            }
        }

        echo '</div></div><ul class="dc-hero__bc">';

        foreach ($crumbs as $crumb) {
            if (!empty($crumb['href'])) {
                echo '<li><a href="' . esc_url($crumb['href']) . '">' . esc_html($crumb['label']) . '</a></li>';
            } else {
                echo '<li>' . esc_html($crumb['label']) . '</li>';
            }
        }

        echo '</ul></div></div>';
    }

    public static function section_start(string $icon, string $title, string $sub = ''): void
    {
        echo '<div class="dc-section-card dc-section">';
        echo '<div class="dc-section-card__head">';
        echo '<span class="dc-section-card__icon"><i class="' . esc_attr($icon) . '"></i></span>';
        echo '<div><h3 class="dc-section-card__title">' . esc_html($title) . '</h3>';
        if ($sub !== '') {
            echo '<p class="dc-section-card__sub">' . esc_html($sub) . '</p>';
        }
        echo '</div></div>';
    }

    public static function section_end(): void
    {
        echo '</div>';
    }

    public static function text(string $name, string $id, string $label, string $value, string $placeholder = '', string $hint = ''): void
    {
        echo '<div class="dc-field">';
        echo '<label class="dc-label" for="' . esc_attr($id) . '">' . esc_html($label) . '</label>';
        if ($hint !== '') {
            echo '<p class="dc-hint">' . esc_html($hint) . '</p>';
        }
        echo '<input class="dc-input" type="text" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '"';
        if ($placeholder !== '') {
            echo ' placeholder="' . esc_attr($placeholder) . '"';
        }
        echo '></div>';
    }

    public static function textarea(string $name, string $id, string $label, string $value, int $rows = 4, string $hint = ''): void
    {
        echo '<div class="dc-field">';
        echo '<label class="dc-label" for="' . esc_attr($id) . '">' . esc_html($label) . '</label>';
        if ($hint !== '') {
            echo '<p class="dc-hint">' . esc_html($hint) . '</p>';
        }
        echo '<textarea class="dc-textarea" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" rows="' . absint($rows) . '">' . esc_textarea($value) . '</textarea>';
        echo '</div>';
    }

    public static function number(string $name, string $label, $value, int $min = 0, int $max = 10000, string $step = '1', string $hint = ''): void
    {
        $id = 'dcx_' . sanitize_key(str_replace(['[', ']'], '_', $name));
        echo '<div class="dc-field">';
        echo '<label class="dc-label" for="' . esc_attr($id) . '">' . esc_html($label) . '</label>';
        if ($hint !== '') {
            echo '<p class="dc-hint">' . esc_html($hint) . '</p>';
        }
        echo '<input class="dc-input" type="number" id="' . esc_attr($id) . '" min="' . esc_attr((string) $min) . '" max="' . esc_attr((string) $max) . '" step="' . esc_attr($step) . '" name="' . esc_attr($name) . '" value="' . esc_attr((string) $value) . '">';
        echo '</div>';
    }

    public static function toggle(string $name, string $label, bool $checked, string $hint = '', string $id = ''): void
    {
        echo '<input type="hidden" name="' . esc_attr($name) . '" value="0">';
        echo '<label class="dc-toggle" style="margin-top:0.35rem;">';
        echo '<input class="dc-toggle__input" type="checkbox"';
        if ($id !== '') {
            echo ' id="' . esc_attr($id) . '"';
        }
        echo ' name="' . esc_attr($name) . '" value="1"' . checked($checked, true, false) . '>';
        echo '<span class="dc-toggle__track"></span><span>' . esc_html($label);
        if ($hint !== '') {
            echo '<span class="dc-hint" style="display:block;margin-top:0.15rem;">' . esc_html($hint) . '</span>';
        }
        echo '</span></label>';
    }

    /**
     * @param array<string, string> $options
     */
    public static function radio(string $name, string $label, array $options, string $current, string $hint = '', bool $cta_toggle = false): void
    {
        echo '<div class="dc-field"><span class="dc-label">' . esc_html($label) . '</span>';
        echo '<div class="dc-switch-group dc-switch-group--solid" role="radiogroup">';

        foreach ($options as $value => $text) {
            echo '<label class="dc-switch-btn">';
            echo '<input class="dc-switch-btn__input" type="radio" name="' . esc_attr($name) . '" value="' . esc_attr((string) $value) . '"' . checked($current, (string) $value, false);
            if ($cta_toggle) {
                echo ' data-dcx-cta-action';
            }
            echo '>';
            echo '<span class="dc-switch-btn__label">' . esc_html($text) . '</span></label>';
        }

        echo '</div>';
        if ($hint !== '') {
            echo '<p class="dc-hint">' . esc_html($hint) . '</p>';
        }
        echo '</div>';
    }

    /**
     * @param array<string, string> $options
     */
    public static function select(string $name, string $label, array $options, string $current): void
    {
        $id = 'dcx_' . sanitize_key(str_replace(['[', ']'], '_', $name));
        echo '<div class="dc-field">';
        echo '<label class="dc-label" for="' . esc_attr($id) . '">' . esc_html($label) . '</label>';
        echo '<select class="dc-input" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">';

        foreach ($options as $value => $text) {
            echo '<option value="' . esc_attr((string) $value) . '"' . selected($current, (string) $value, false) . '>' . esc_html($text) . '</option>';
        }

        echo '</select></div>';
    }

    public static function color(string $name, string $label, string $value): void
    {
        echo '<div class="dc-field">';
        echo '<label class="dc-label">' . esc_html($label) . '</label>';
        echo '<div class="dc-colorpicker" data-dc-colorpicker data-name="' . esc_attr($name) . '" data-value="' . esc_attr($value) . '" data-label="' . esc_attr($label) . '"></div>';
        echo '</div>';
    }

    /**
     * Pasek przełączania języka w zakładce Treści.
     *
     * @param array<string, string> $languages
     */
    public static function lang_bar(array $languages): void
    {
        echo '<div class="dcx-langbar">';
        echo '<span class="dc-label">' . esc_html__('Język treści', 'design-cart-xmas') . '</span>';
        echo '<div class="dc-lang-pills" role="tablist">';

        $first = true;
        foreach ($languages as $code => $label) {
            echo '<button type="button" class="dc-lang-pill' . ($first ? ' dc-active' : '') . '" data-dcx-lang="' . esc_attr((string) $code) . '">' . esc_html($label) . '</button>';
            $first = false;
        }

        echo '</div></div>';
    }

    /**
     * Pole tekstowe / textarea z zakładkami językowymi.
     *
     * @param array<string, string> $map
     */
    public static function lang_field(string $name_prefix, array $map, string $type = 'text', string $id_prefix = '', int $rows = 4, string $placeholder = ''): void
    {
        $languages = DCX_Languages::available();
        $first = true;

        foreach ($languages as $code => $label) {
            $value = isset($map[$code]) ? (string) $map[$code] : '';
            $id = $id_prefix !== '' ? $id_prefix . '_' . $code : '';
            $path = implode('][', explode('[', rtrim($name_prefix, ']')));
            $name = DCX_Config::OPTION_KEY . '[' . $path . '][' . $code . ']';

            echo '<div class="dcx-lang-field" data-lang-code="' . esc_attr((string) $code) . '"' . ($first ? '' : ' hidden') . '>';

            if ($type === 'textarea') {
                echo '<textarea class="dc-textarea"';
                if ($id !== '') {
                    echo ' id="' . esc_attr($id) . '"';
                }
                echo ' name="' . esc_attr($name) . '" rows="' . absint($rows) . '"';
                if ($placeholder !== '') {
                    echo ' placeholder="' . esc_attr($placeholder) . '"';
                }
                echo '>' . esc_textarea($value) . '</textarea>';
            } else {
                echo '<input class="dc-input" type="text"';
                if ($id !== '') {
                    echo ' id="' . esc_attr($id) . '"';
                }
                echo ' name="' . esc_attr($name) . '" value="' . esc_attr($value) . '"';
                if ($placeholder !== '') {
                    echo ' placeholder="' . esc_attr($placeholder) . '"';
                }
                echo '>';
            }

            echo '</div>';
            $first = false;
        }
    }

    /**
     * Sekcja typografii (krój, rozmiar, grubość, kolor, wyrównanie, wielkie litery).
     *
     * @param array<string, mixed> $typo
     */
    public static function typo_section(string $key, string $title, array $typo, int $min_size, int $max_size): void
    {
        $base = DCX_Config::OPTION_KEY . '[appearance][' . $key . ']';

        self::section_start(
            'fa fa-font',
            $title,
            __('Podaj rozmiar maksymalny — na mniejszych ekranach tekst skaluje się automatycznie.', 'design-cart-xmas')
        );

        echo '<div class="dc-row dc-row--2">';
        self::select(
            $base . '[family]',
            __('Krój pisma', 'design-cart-xmas'),
            DCX_Config::FONT_FAMILIES,
            isset($typo['family']) ? (string) $typo['family'] : 'Playfair Display'
        );
        self::number(
            $base . '[size]',
            __('Rozmiar czcionki (px)', 'design-cart-xmas'),
            $typo['size'] ?? 18,
            $min_size,
            $max_size
        );
        echo '</div>';

        echo '<div class="dc-row dc-row--2">';
        $weights = [];
        foreach (DCX_Config::FONT_WEIGHTS as $w) {
            $weights[(string) $w] = (string) $w;
        }
        self::select(
            $base . '[weight]',
            __('Grubość czcionki', 'design-cart-xmas'),
            $weights,
            isset($typo['weight']) ? (string) $typo['weight'] : '400'
        );
        self::color(
            $base . '[color]',
            __('Kolor tekstu', 'design-cart-xmas'),
            isset($typo['color']) ? (string) $typo['color'] : '#ffffff'
        );
        echo '</div>';

        echo '<div class="dc-row dc-row--2">';
        self::select(
            $base . '[align]',
            __('Wyrównanie', 'design-cart-xmas'),
            [
                'left' => __('Do lewej', 'design-cart-xmas'),
                'center' => __('Do środka', 'design-cart-xmas'),
                'right' => __('Do prawej', 'design-cart-xmas'),
            ],
            isset($typo['align']) ? (string) $typo['align'] : 'center'
        );
        echo '<div class="dc-field"><span class="dc-label">' . esc_html__('Wielkie litery', 'design-cart-xmas') . '</span>';
        self::toggle(
            $base . '[uppercase]',
            __('Wymuś wielkie litery', 'design-cart-xmas'),
            isset($typo['uppercase']) && (string) $typo['uppercase'] === '1'
        );
        echo '</div>';
        echo '</div>';

        self::section_end();
    }
}
