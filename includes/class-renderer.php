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

final class DCX_Renderer
{
    /**
     * @param array<string, mixed> $payload
     */
    public static function render(array $payload): string
    {
        $texts = isset($payload['texts']) && is_array($payload['texts']) ? $payload['texts'] : [];
        $appearance = isset($payload['appearance']) && is_array($payload['appearance']) ? $payload['appearance'] : DCX_Settings::default_appearance();

        $title = isset($texts['title']) ? (string) $texts['title'] : '';
        $body = isset($texts['text']) ? (string) $texts['text'] : '';
        $kicker = isset($texts['kicker']) ? (string) $texts['kicker'] : '';
        $cta_text = isset($texts['cta_text']) ? (string) $texts['cta_text'] : '';
        $cta_url = isset($texts['cta_url']) ? (string) $texts['cta_url'] : '';
        $cta_action = isset($payload['cta_action']) ? (string) $payload['cta_action'] : 'close';
        $close_label = isset($payload['close_label']) && trim((string) $payload['close_label']) !== ''
            ? (string) $payload['close_label']
            : __('Zamknij kartkę świąteczną', 'design-cart-xmas');

        $html = '<div class="dc-xmas" id="dc-xmas" data-dc-xmas style="' . self::esc(self::css_vars($appearance)) . '">';
        $html .= '<div class="dc-xmas__ov" data-dc-xmas-overlay role="dialog" aria-modal="true" aria-labelledby="dc-xmas-title" aria-hidden="true">';
        $html .= '<div class="dc-xmas__card">';
        $html .= '<div class="dc-xmas__scene" data-dc-xmas-scene></div>';
        $html .= '<canvas class="dc-xmas__snow" data-dc-xmas-snow></canvas>';
        $html .= '<div class="dc-xmas__content">';

        if (trim($kicker) !== '') {
            $html .= '<p class="dc-xmas__kicker">' . self::esc($kicker) . '</p>';
        }

        $html .= '<h1 class="dc-xmas__title" id="dc-xmas-title">' . self::esc($title) . '</h1>';

        if (trim($body) !== '') {
            $html .= '<div class="dc-xmas__wrap" data-dc-xmas-wrap>';
            $html .= '<div class="dc-xmas__plate"><p>' . nl2br(self::esc($body)) . '</p></div>';
            $html .= '</div>';
        }

        if (trim($cta_text) !== '') {
            $cta_align = isset($appearance['cta']['align']) ? (string) $appearance['cta']['align'] : 'center';
            $cta_class = 'dc-xmas__cta dc-xmas__cta--' . self::esc($cta_align);

            if ($cta_action === 'url' && trim($cta_url) !== '') {
                $html .= '<a class="' . $cta_class . '" href="' . self::esc($cta_url) . '">' . self::esc($cta_text) . '</a>';
            } else {
                $html .= '<button type="button" class="' . $cta_class . '" data-dc-xmas-cta-close>' . self::esc($cta_text) . '</button>';
            }
        }

        $html .= '</div>';
        $html .= '<button type="button" class="dc-xmas__close" data-dc-xmas-close aria-label="' . self::esc($close_label) . '"></button>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    /**
     * @param array<string, mixed> $appearance
     */
    public static function css_vars(array $appearance): string
    {
        $vars = [];

        foreach (['title', 'body', 'cta'] as $key) {
            $typo = isset($appearance[$key]) && is_array($appearance[$key]) ? $appearance[$key] : [];
            $family = isset($typo['family']) ? (string) $typo['family'] : 'Playfair Display';
            $size = isset($typo['size']) ? (int) $typo['size'] : 18;
            $weight = isset($typo['weight']) ? (int) $typo['weight'] : 400;
            $color = isset($typo['color']) ? (string) $typo['color'] : '#ffffff';
            $align = isset($typo['align']) ? (string) $typo['align'] : 'center';
            $uppercase = isset($typo['uppercase']) && (string) $typo['uppercase'] === '1';

            $vars[] = '--dcx-' . $key . '-font:' . self::font_stack($family);
            $vars[] = '--dcx-' . $key . '-size:' . $size . 'px';
            $vars[] = '--dcx-' . $key . '-weight:' . $weight;
            $vars[] = '--dcx-' . $key . '-color:' . $color;
            $vars[] = '--dcx-' . $key . '-align:' . $align;
            $vars[] = '--dcx-' . $key . '-transform:' . ($uppercase ? 'uppercase' : 'none');
        }

        return implode(';', $vars) . ';';
    }

    private static function font_stack(string $family): string
    {
        $stacks = [
            'Great Vibes' => "'Great Vibes', 'Playfair Display', cursive",
            'Playfair Display' => "'Playfair Display', Georgia, serif",
            'Cormorant Garamond' => "'Cormorant Garamond', Georgia, serif",
            'Marcellus' => "'Marcellus', Georgia, serif",
            'Lora' => "'Lora', Georgia, serif",
            'Outfit' => "'Outfit', 'Segoe UI', sans-serif",
            'Montserrat' => "'Montserrat', 'Segoe UI', sans-serif",
            'Georgia' => "Georgia, 'Times New Roman', serif",
            'Arial' => "Arial, Helvetica, sans-serif",
        ];

        if (isset($stacks[$family])) {
            return $stacks[$family];
        }

        return "'" . str_replace("'", '', $family) . "', serif";
    }

    private static function esc($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
