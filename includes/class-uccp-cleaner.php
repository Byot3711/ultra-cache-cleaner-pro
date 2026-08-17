<?php
/**
 * Author: Byot36
 */

if (!defined('ABSPATH')) {
    exit;
}

class UCCP_Cleaner
{
    public static function object_cache(): void
    {
        wp_cache_flush();
    }

    public static function transients(): void
    {
        global $wpdb;

        $time = time();

        $wpdb->query($wpdb->prepare(
            "DELETE a, b FROM {$wpdb->options} a, {$wpdb->options} b
             WHERE a.option_name LIKE %s
             AND a.option_name NOT LIKE %s
             AND b.option_name = CONCAT( '_transient_timeout_', SUBSTRING( a.option_name, 12 ) )
             AND b.option_value < %d",
            $wpdb->esc_like('_transient_') . '%',
            $wpdb->esc_like('_transient_timeout_') . '%',
            $time
        ));

        $wpdb->query($wpdb->prepare(
            "DELETE a, b FROM {$wpdb->options} a, {$wpdb->options} b
             WHERE a.option_name LIKE %s
             AND a.option_name NOT LIKE %s
             AND b.option_name = CONCAT( '_site_transient_timeout_', SUBSTRING( a.option_name, 17 ) )
             AND b.option_value < %d",
            $wpdb->esc_like('_site_transient_') . '%',
            $wpdb->esc_like('_site_transient_timeout_') . '%',
            $time
        ));

        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s AND option_value < %d",
            $wpdb->esc_like('_transient_timeout_') . '%',
            $time
        ));

        $wpdb->query($wpdb->prepare(
            "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s AND option_value < %d",
            $wpdb->esc_like('_site_transient_timeout_') . '%',
            $time
        ));
    }

    public static function database(): void
    {
        global $wpdb;

        $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_type = 'revision'");
        $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_status = 'auto-draft'");
        $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_status = 'trash'");
        $wpdb->query("DELETE FROM {$wpdb->comments} WHERE comment_approved = 'spam'");
        $wpdb->query("DELETE FROM {$wpdb->comments} WHERE comment_approved = 'trash'");
        $wpdb->query("DELETE pm FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE p.ID IS NULL");
        $wpdb->query("DELETE cm FROM {$wpdb->commentmeta} cm LEFT JOIN {$wpdb->comments} c ON c.comment_ID = cm.comment_id WHERE c.comment_ID IS NULL");
        $wpdb->query("DELETE tr FROM {$wpdb->term_relationships} tr LEFT JOIN {$wpdb->posts} p ON p.ID = tr.object_id WHERE p.ID IS NULL");

        $tables = $wpdb->get_results($wpdb->prepare("SHOW TABLES LIKE %s", $wpdb->esc_like($wpdb->prefix) . '%'), ARRAY_N);
        foreach ($tables as $table) {
            $wpdb->query("OPTIMIZE TABLE `{$table[0]}`");
        }
    }

    public static function filesystem_cache(): void
    {
        $paths = [
            WP_CONTENT_DIR . '/cache/',
            wp_upload_dir()['basedir'] . '/cache/',
            WP_CONTENT_DIR . '/et-cache/',
            WP_CONTENT_DIR . '/wfcache/',
            WP_CONTENT_DIR . '/wp-rocket-config/',
        ];

        foreach ($paths as $path) {
            if (is_dir($path)) {
                self::recursive_delete($path);
            }
        }

        $debug_log = WP_CONTENT_DIR . '/debug.log';
        if (is_file($debug_log) && filesize($debug_log) > 5 * MB_IN_BYTES) {
            @unlink($debug_log);
        }
    }

    private static function recursive_delete(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($files as $fileinfo) {
            if ($fileinfo->isDir()) {
                @rmdir($fileinfo->getRealPath());
            } else {
                @unlink($fileinfo->getRealPath());
            }
        }
    }

    public static function opcache(): void
    {
        if (function_exists('opcache_reset') && !ini_get('opcache.restrict_api')) {
            @opcache_reset();
        }
    }

    public static function apcu(): void
    {
        if (function_exists('apcu_clear_cache')) {
            @apcu_clear_cache();
        }
    }

    public static function realpath_cache(): void
    {
        @clearstatcache(true);
        if (function_exists('clear_realpath_cache')) {
            @clear_realpath_cache();
        }
    }

    public static function sessions(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            @session_write_close();
        }

        $session_path = session_save_path() ?: sys_get_temp_dir();
        if (!is_dir($session_path)) {
            return;
        }

        $files = glob($session_path . '/sess_*');
        if (!is_array($files)) {
            return;
        }

        $cutoff = strtotime('-24 hours');
        foreach ($files as $file) {
            if (is_file($file) && filemtime($file) < $cutoff) {
                @unlink($file);
            }
        }
    }

    public static function rewrite_rules(): void
    {
        flush_rewrite_rules(false);
    }

    public static function bust_browser_cache(): void
    {
        UCCP_Settings::bump_asset_version();
    }

    public static function super_clean(): void
    {
        self::object_cache();
        self::transients();
        self::database();
        self::filesystem_cache();
        self::opcache();
        self::apcu();
        self::realpath_cache();
        self::sessions();
        self::rewrite_rules();
        self::bust_browser_cache();
    }
}
