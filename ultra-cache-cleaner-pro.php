<?php
/**
 * Plugin Name: Ultra Cache Cleaner Pro
 * Plugin URI:  https://example.com/ultra-cache-cleaner-pro
 * Description: All-in-one professional plugin for complete WordPress cache cleanup: object cache, transients, database, files, OPcache, APCu, sessions and CDN integration. Modern UI, intuitive administration and full activity log.
 * Version:     1.0.0
 * Author:      Byot36
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires PHP: 7.4
 * Requires at least: 5.8
 * Text Domain: uccp
 */

if (!defined('ABSPATH')) {
    exit;
}

define('UCCP_VERSION', '1.0.0');
define('UCCP_FILE', __FILE__);
define('UCCP_PATH', plugin_dir_path(__FILE__));
define('UCCP_URL', plugin_dir_url(__FILE__));

require_once UCCP_PATH . 'includes/class-uccp-logger.php';
require_once UCCP_PATH . 'includes/class-uccp-settings.php';
require_once UCCP_PATH . 'includes/class-uccp-cleaner.php';
require_once UCCP_PATH . 'includes/class-uccp-admin.php';
require_once UCCP_PATH . 'includes/class-uccp-plugin.php';

register_activation_hook(__FILE__, ['UCCP_Plugin', 'on_activate']);
register_deactivation_hook(__FILE__, ['UCCP_Plugin', 'on_deactivate']);

UCCP_Plugin::instance();
