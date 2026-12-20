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

final class DCX_Settings
{
    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'enabled' => '1',
            'scope' => 'all',
            'frequency' => 'once',
            'delay' => 500,
            'cta_action' => 'close',
            'content' => self::default_content(),
            'appearance' => self::default_appearance(),
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function default_content(): array
    {
        $languages = DCX_Languages::available();

        $content = [
            'kicker' => [],
            'title' => [],
            'text' => [],
            'cta_text' => [],
            'cta_url' => [],
        ];

        foreach (array_keys($languages) as $code) {
            $content['kicker'][$code] = DCX_Languages::default_text(
                (string) $code,
                'Z CAŁEGO SERCA',
                'FROM THE BOTTOM OF OUR HEARTS'
            );
            $content['title'][$code] = DCX_Languages::default_text(
                (string) $code,
                'Wesołych Świąt',
                'Merry Christmas'
            );
            $content['text'][$code] = DCX_Languages::default_text(
                (string) $code,
                'Niech te święta będą pełne ciepła, spokoju i dobrych chwil przy wspólnym stole. Dziękujemy, że byliście z nami w tym roku. Do zobaczenia w Nowym Roku!',
                'May these holidays be filled with warmth, peace and good moments around the table. Thank you for being with us this year. See you in the New Year!'
            );
            $content['cta_text'][$code] = DCX_Languages::default_text(
                (string) $code,
                'Zamknij kartkę',
                'Close the card'
            );
            $content['cta_url'][$code] = '';
        }

        return $content;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function default_appearance(): array
    {
        return [
            'title' => [
                'family' => 'Great Vibes',
                'size' => 150,
                'weight' => 400,
                'color' => '#fff4de',
                'align' => 'center',
                'uppercase' => '0',
            ],
            'body' => [
                'family' => 'Playfair Display',
                'size' => 19,
                'weight' => 500,
                'color' => '#8f1428',
                'align' => 'center',
                'uppercase' => '0',
            ],
            'cta' => [
                'family' => 'Playfair Display',
                'size' => 18,
                'weight' => 600,
                'color' => '#8f1428',
                'align' => 'center',
                'uppercase' => '0',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function get(): array
    {
        $defaults = self::defaults();
        $stored = get_option(DCX_Config::OPTION_KEY, []);
        if (!is_array($stored)) {
            $stored = [];
        }

        $merged = self::merge($defaults, $stored);

        return self::prepare($merged, $defaults);
    }

    /**
     * @param mixed $input
     * @return array<string, mixed>
     */
    public static function sanitize($input): array
    {
        $defaults = self::defaults();
        if (!is_array($input)) {
            return $defaults;
        }

        $merged = self::merge($defaults, $input);

        return self::prepare($merged, $defaults);
    }

    /**
     * @param array<string, mixed> $defaults
     * @param array<string, mixed> $raw
     * @return array<string, mixed>
     */
    private static function merge(array $defaults, array $raw): array
    {
        $out = $defaults;

        foreach ($raw as $key => $value) {
            if (array_key_exists($key, $out) && is_array($out[$key]) && is_array($value)) {
                $out[$key] = self::merge($out[$key], $value);
            } else {
                $out[$key] = $value;
            }
        }

        return $out;
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $defaults
     * @return array<string, mixed>
     */
    private static function prepare(array $data, array $defaults): array
    {
        $out = [];

        $out['enabled'] = (!empty($data['enabled']) && (string) $data['enabled'] === '1') ? '1' : '0';

        $scope = isset($data['scope']) ? (string) $data['scope'] : 'all';
        $out['scope'] = in_array($scope, DCX_Config::SCOPES, true) ? $scope : 'all';

        $frequency = isset($data['frequency']) ? (string) $data['frequency'] : 'once';
        $out['frequency'] = in_array($frequency, DCX_Config::FREQUENCIES, true) ? $frequency : 'once';

        $out['delay'] = self::clamp_int($data['delay'] ?? 500, 0, 10000, 500);

        $cta_action = isset($data['cta_action']) ? (string) $data['cta_action'] : 'close';
        $out['cta_action'] = in_array($cta_action, DCX_Config::CTA_ACTIONS, true) ? $cta_action : 'close';

        $raw_content = isset($data['content']) && is_array($data['content']) ? $data['content'] : [];
        $default_content = isset($defaults['content']) && is_array($defaults['content']) ? $defaults['content'] : [];
        $content = [];

        $fields = [
            'kicker' => 'text',
            'title' => 'text',
            'text' => 'textarea',
            'cta_text' => 'text',
            'cta_url' => 'url',
        ];

        foreach ($fields as $field => $type) {
            $map = isset($raw_content[$field]) && is_array($raw_content[$field]) ? $raw_content[$field] : [];
            $default_map = isset($default_content[$field]) && is_array($default_content[$field]) ? $default_content[$field] : [];
            $clean = [];

            foreach ($map as $code => $value) {
                if (is_array($value) || is_object($value)) {
                    continue;
                }

                $code = sanitize_key((string) $code);
                if ($code === '') {
                    continue;
                }

                $clean[$code] = self::clean_value((string) $value, $type);
            }

            foreach (array_keys(DCX_Languages::available()) as $code) {
                if (!isset($clean[$code])) {
                    $clean[$code] = isset($default_map[$code]) ? (string) $default_map[$code] : '';
                }
            }

            $content[$field] = $clean;
        }

        $out['content'] = $content;

        $raw_appearance = isset($data['appearance']) && is_array($data['appearance']) ? $data['appearance'] : [];
        $default_appearance = isset($defaults['appearance']) && is_array($defaults['appearance']) ? $defaults['appearance'] : [];

        $out['appearance'] = [
            'title' => self::prepare_typo(
                isset($raw_appearance['title']) && is_array($raw_appearance['title']) ? $raw_appearance['title'] : [],
                isset($default_appearance['title']) && is_array($default_appearance['title']) ? $default_appearance['title'] : [],
                20,
                280
            ),
            'body' => self::prepare_typo(
                isset($raw_appearance['body']) && is_array($raw_appearance['body']) ? $raw_appearance['body'] : [],
                isset($default_appearance['body']) && is_array($default_appearance['body']) ? $default_appearance['body'] : [],
                10,
                48
            ),
            'cta' => self::prepare_typo(
                isset($raw_appearance['cta']) && is_array($raw_appearance['cta']) ? $raw_appearance['cta'] : [],
                isset($default_appearance['cta']) && is_array($default_appearance['cta']) ? $default_appearance['cta'] : [],
                10,
                64
            ),
        ];

        return $out;
    }

    /**
     * @param array<string, mixed> $raw
     * @param array<string, mixed> $defaults
     * @return array<string, mixed>
     */
    private static function prepare_typo(array $raw, array $defaults, int $min_size, int $max_size): array
    {
        $default_family = isset($defaults['family']) ? (string) $defaults['family'] : 'Playfair Display';
        $family = isset($raw['family']) ? (string) $raw['family'] : $default_family;
        if (!array_key_exists($family, DCX_Config::FONT_FAMILIES)) {
            $family = $default_family;
        }

        $default_weight = isset($defaults['weight']) ? (int) $defaults['weight'] : 400;
        $weight = isset($raw['weight']) ? (int) $raw['weight'] : $default_weight;
        if (!in_array($weight, DCX_Config::FONT_WEIGHTS, true)) {
            $weight = $default_weight;
        }

        $default_align = isset($defaults['align']) ? (string) $defaults['align'] : 'center';
        $align = isset($raw['align']) ? (string) $raw['align'] : $default_align;
        if (!in_array($align, DCX_Config::ALIGNMENTS, true)) {
            $align = $default_align;
        }

        return [
            'family' => $family,
            'size' => self::clamp_int($raw['size'] ?? ($defaults['size'] ?? 18), $min_size, $max_size, (int) ($defaults['size'] ?? 18)),
            'weight' => $weight,
            'color' => self::sanitize_color($raw['color'] ?? '', isset($defaults['color']) ? (string) $defaults['color'] : '#ffffff'),
            'align' => $align,
            'uppercase' => !empty($raw['uppercase']) ? '1' : '0',
        ];
    }

    private static function clean_value(string $value, string $type): string
    {
        $value = trim($value);

        if ($type === 'textarea') {
            return sanitize_textarea_field($value);
        }

        if ($type === 'url') {
            if ($value === '') {
                return '';
            }

            $value = preg_replace('/[\x00-\x1F\x7F]+/', '', $value);
            if (!is_string($value)) {
                return '';
            }

            if (preg_match('/^\s*(javascript|data|vbscript):/i', $value)) {
                return '';
            }

            if (strpos($value, '/') === 0 || strpos($value, '#') === 0 || strpos($value, '?') === 0) {
                return esc_url_raw($value);
            }

            if (!preg_match('/^(https?:\/\/|mailto:|tel:)/i', $value) && preg_match('/^[a-z0-9][a-z0-9.-]*\.[a-z]{2,}(\/.*)?$/i', $value)) {
                $value = 'https://' . $value;
            }

            return esc_url_raw($value);
        }

        return sanitize_text_field($value);
    }

    private static function sanitize_color($value, string $fallback): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return $fallback;
        }

        if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value)) {
            return $value;
        }

        if (preg_match('/^rgba?\([\d\s.,%]+\)$/', $value)) {
            return $value;
        }

        return $fallback;
    }

    private static function clamp_int($value, int $min, int $max, int $fallback): int
    {
        if ($value === '' || $value === null) {
            return $fallback;
        }

        $n = (int) $value;

        return max($min, min($max, $n));
    }

    /**
     * Payload przekazywany do frontu.
     *
     * @param array<string, mixed>|null $settings
     * @return array<string, mixed>
     */
    public static function frontend_payload(?array $settings = null): array
    {
        if ($settings === null) {
            $settings = self::get();
        }

        $lang = DCX_Languages::current();
        $texts = [];

        foreach (['kicker', 'title', 'text', 'cta_text', 'cta_url'] as $field) {
            $map = isset($settings['content'][$field]) && is_array($settings['content'][$field])
                ? $settings['content'][$field]
                : [];
            $texts[$field] = DCX_Languages::pick($map, $lang);
        }

        return [
            'general' => [
                'frequency' => (string) $settings['frequency'],
                'delay' => (int) $settings['delay'],
            ],
            'texts' => $texts,
            'cta_action' => (string) $settings['cta_action'],
            'appearance' => $settings['appearance'],
            'seen_key' => DCX_Config::seen_key(),
        ];
    }
}
