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

final class DCX_Languages
{
    /**
     * Lista dostępnych języków: kod => etykieta.
     * Obsługuje Polylang, WPML, a bez wtyczki wielojęzycznej zwraca język witryny.
     *
     * @return array<string, string>
     */
    public static function available(): array
    {
        static $cache = null;

        if (is_array($cache)) {
            return $cache;
        }

        $out = self::polylang_languages();

        if (!$out) {
            $out = self::wpml_languages();
        }

        if (!$out) {
            $locale = sanitize_key((string) get_locale());
            if ($locale === '') {
                $locale = 'pl_pl';
            }
            $out = [$locale => self::locale_label($locale)];
        }

        $cache = $out;

        return $cache;
    }

    /**
     * Kod aktualnego języka na froncie.
     */
    public static function current(): string
    {
        if (function_exists('pll_current_language')) {
            $slug = pll_current_language('slug');
            if (is_string($slug) && $slug !== '') {
                return sanitize_key($slug);
            }
        }

        $wpml = apply_filters('wpml_current_language', null);
        if (is_string($wpml) && $wpml !== '') {
            return sanitize_key($wpml);
        }

        if (defined('ICL_LANGUAGE_CODE') && ICL_LANGUAGE_CODE) {
            return sanitize_key((string) ICL_LANGUAGE_CODE);
        }

        $locale = function_exists('determine_locale') ? determine_locale() : get_locale();

        return sanitize_key((string) $locale);
    }

    /**
     * Domyślna treść zależnie od języka (PL dla kodów pl*).
     */
    public static function default_text(string $code, string $pl, string $en): string
    {
        return (strpos(strtolower($code), 'pl') === 0) ? $pl : $en;
    }

    /**
     * @param array<string, string> $map
     */
    public static function pick(array $map, string $code): string
    {
        $code = sanitize_key($code);

        if ($code !== '' && isset($map[$code]) && trim((string) $map[$code]) !== '') {
            return (string) $map[$code];
        }

        $short = substr($code, 0, 2);
        if ($short !== '') {
            foreach ($map as $key => $value) {
                if (strpos((string) $key, $short) === 0 && trim((string) $value) !== '') {
                    return (string) $value;
                }
            }
        }

        foreach ($map as $value) {
            if (!is_array($value) && trim((string) $value) !== '') {
                return (string) $value;
            }
        }

        return '';
    }

    /**
     * @return array<string, string>
     */
    private static function polylang_languages(): array
    {
        if (!function_exists('pll_languages_list')) {
            return [];
        }

        $slugs = pll_languages_list();
        if (!is_array($slugs)) {
            return [];
        }

        $out = [];

        foreach ($slugs as $slug) {
            $slug = sanitize_key((string) $slug);
            if ($slug === '') {
                continue;
            }

            $name = '';

            if (function_exists('PLL')) {
                $pll = PLL();
                if (isset($pll->model) && method_exists($pll->model, 'get_language')) {
                    $lang = $pll->model->get_language($slug);
                    if ($lang && isset($lang->name)) {
                        $name = (string) $lang->name;
                    }
                }
            }

            $out[$slug] = strtoupper($slug) . ($name !== '' && strcasecmp($name, $slug) !== 0 ? ' · ' . $name : '');
        }

        return $out;
    }

    /**
     * @return array<string, string>
     */
    private static function wpml_languages(): array
    {
        global $sitepress;

        if (!isset($sitepress) || !is_object($sitepress) || !method_exists($sitepress, 'get_active_languages')) {
            return [];
        }

        $langs = $sitepress->get_active_languages();
        if (!is_array($langs)) {
            return [];
        }

        $out = [];

        foreach ($langs as $code => $info) {
            $code = sanitize_key((string) $code);
            if ($code === '') {
                continue;
            }

            $name = isset($info['display_name']) ? (string) $info['display_name'] : '';
            $out[$code] = strtoupper($code) . ($name !== '' ? ' · ' . $name : '');
        }

        return $out;
    }

    private static function locale_label(string $locale): string
    {
        $lower = strtolower($locale);

        if (strpos($lower, 'pl') === 0) {
            return strtoupper($locale) . ' · Polski';
        }

        if (strpos($lower, 'en') === 0) {
            return strtoupper($locale) . ' · English';
        }

        return strtoupper($locale);
    }
}
