<?php
/**
 * Design Cart Xmas
 * Code: design-cart-xmas
 * Autor: Paweł Nosko — https://www.designcart.pl/pawel-nosko.html
 * Firma: Design Cart — https://www.designcart.pl/
 *
 * Plugin Name:       Design Cart Xmas
 * Plugin URI:        https://www.designcart.pl/
 * Description:       Świąteczna kartka origami z animowaną scenerią, śniegiem i parallaksą. Włącz/wyłącz, ustaw zakres stron, częstotliwość otwierania, treści dla każdego języka i typografię.
 * Version:           1.0.2
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Paweł Nosko
 * Author URI:        https://www.designcart.pl/pawel-nosko.html
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       design-cart-xmas
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('DCX_VERSION', '1.0.2');
define('DCX_FILE', __FILE__);
define('DCX_DIR', plugin_dir_path(__FILE__));
define('DCX_URL', plugin_dir_url(__FILE__));
define('DCX_BASENAME', plugin_basename(__FILE__));

require_once DCX_DIR . 'includes/class-config.php';
require_once DCX_DIR . 'includes/class-languages.php';
require_once DCX_DIR . 'includes/class-settings.php';
require_once DCX_DIR . 'includes/class-renderer.php';
require_once DCX_DIR . 'includes/frontend/class-frontend.php';
require_once DCX_DIR . 'includes/admin/class-admin-helpers.php';
require_once DCX_DIR . 'includes/admin/class-admin-dashboard.php';
require_once DCX_DIR . 'includes/admin/class-admin-settings.php';
require_once DCX_DIR . 'includes/admin/class-admin.php';
require_once DCX_DIR . 'includes/class-plugin.php';

register_activation_hook(__FILE__, ['DCX_Plugin', 'activate']);

DCX_Plugin::instance()->boot();
