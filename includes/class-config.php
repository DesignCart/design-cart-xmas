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

final class DCX_Config
{
    public const OPTION_KEY = 'dcx_settings';
    public const SEEN_KEY = 'dc_xmas_wp_seen';

    public const FONTS_URL = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Great+Vibes&family=Lora:wght@400;500;600;700&family=Marcellus&family=Montserrat:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap';

    /** @var int[] */
    public const FONT_WEIGHTS = [300, 400, 500, 600, 700, 800];

    /** @var array<string, string> */
    public const FONT_FAMILIES = [
        'Great Vibes' => 'Great Vibes — pismo ozdobne',
        'Playfair Display' => 'Playfair Display — szeryfowa',
        'Cormorant Garamond' => 'Cormorant Garamond — szeryfowa',
        'Marcellus' => 'Marcellus — szeryfowa',
        'Lora' => 'Lora — szeryfowa',
        'Outfit' => 'Outfit — bezszeryfowa',
        'Montserrat' => 'Montserrat — bezszeryfowa',
        'Georgia' => 'Georgia — systemowa',
        'Arial' => 'Arial — systemowa',
    ];

    /** @var string[] */
    public const SCOPES = ['all', 'home'];

    /** @var string[] */
    public const FREQUENCIES = ['once', 'always'];

    /** @var string[] */
    public const CTA_ACTIONS = ['close', 'url'];

    /** @var string[] */
    public const ALIGNMENTS = ['left', 'center', 'right'];

    /**
     * Klucz localStorage/cookie unikalny dla tej witryny (nie koliduje z modułem OpenCart na tym samym localhost).
     */
    public static function seen_key(): string
    {
        return 'dc_xmas_wp_' . substr(md5(home_url('/')), 0, 8) . '_seen';
    }
}
