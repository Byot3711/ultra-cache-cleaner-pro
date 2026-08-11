<?php
/**
 * Author: Byot36
 */

if (!defined('ABSPATH')) {
    exit;
}

final class UCCP_Plugin
{
    const SLUG = 'ultra-cache-cleaner';

    private static $instance = null;

    public static function instance(): self
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('admin_init', [$this, 'process_actions']);
        add_action('admin_bar_menu', [$this, 'toolbar_button'], 100);
        add_action('wp_dashboard_setup', [$this, 'register_dashboard_widget']);
        add_action(UCCP_Settings::CRON_HOOK, [UCCP_Cleaner::class, 'super_clean']);
        add_filter('plugin_action_links_' . plugin_basename(UCCP_FILE), [$this, 'action_links']);
    }

    public static function on_activate(): void
    {
        UCCP_Logger::add(__('Plugin activated. Ready to clean.', 'ultra-cache-cleaner'));
        UCCP_Settings::bump_asset_version();
    }

    public static function on_deactivate(): void
    {
        wp_clear_scheduled_hook(UCCP_Settings::CRON_HOOK);
    }

    public function register_menu(): void
    {
        add_menu_page(
            __('Ultra Cache Cleaner', 'ultra-cache-cleaner'),
            __('Ultra Cache', 'ultra-cache-cleaner'),
            'manage_options',
            self::SLUG,
            [UCCP_Admin::class, 'render_page'],
            'dashicons-trash',
            80
        );

        add_submenu_page(
            self::SLUG,
            __('Dashboard', 'ultra-cache-cleaner'),
            __('Dashboard', 'ultra-cache-cleaner'),
            'manage_options',
            self::SLUG,
            [UCCP_Admin::class, 'render_page']
        );
    }

    public function enqueue_assets(string $hook): void
    {
        if (strpos($hook, self::SLUG) === false) {
            return;
        }

        wp_enqueue_style(
            'uccp-admin',
            UCCP_URL . 'assets/css/admin.css',
            [],
            UCCP_VERSION
        );
    }

    public function action_links(array $links): array
    {
        $url = admin_url('admin.php?page=' . self::SLUG);
        $links[] = sprintf('<a href="%s">%s</a>', esc_url($url), esc_html__('Clean Now', 'ultra-cache-cleaner'));
        return $links;
    }

    public function toolbar_button(WP_Admin_Bar $wp_admin_bar): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $wp_admin_bar->add_node([
            'id'    => 'uccp-clean',
            'title' => '<span class="ab-icon dashicons dashicons-trash"></span> ' . __('Clean Cache', 'ultra-cache-cleaner'),
            'href'  => wp_nonce_url(admin_url('admin.php?page=' . self::SLUG . '&action=superclean'), 'uccp_nonce', 'uccp_nonce'),
            'meta'  => ['title' => __('Run Ultra Cache Cleaner', 'ultra-cache-cleaner')],
        ]);
    }

    public function register_dashboard_widget(): void
    {
        wp_add_dashboard_widget(
            'uccp_dashboard_widget',
            __('Ultra Cache Status', 'ultra-cache-cleaner'),
            [UCCP_Admin::class, 'render_dashboard_widget']
        );
    }

    public function process_actions(): void
    {
        if (!isset($_GET['page']) || $_GET['page'] !== self::SLUG) {
            return;
        }

        $action = isset($_GET['action']) ? sanitize_key($_GET['action']) : '';
        if (!$action) {
            return;
        }

        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Insufficient permissions.', 'ultra-cache-cleaner'));
        }

        if (!isset($_GET['uccp_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['uccp_nonce'])), 'uccp_nonce')) {
            wp_die(esc_html__('Security check failed.', 'ultra-cache-cleaner'));
        }

        $actions = [
            'superclean'       => ['label' => __('All Layers', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'super_clean']],
            'clean_object'     => ['label' => __('Object Cache', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'object_cache']],
            'clean_transients' => ['label' => __('Transients', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'transients']],
            'clean_database'   => ['label' => __('Database', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'database']],
            'clean_files'      => ['label' => __('Filesystem Cache', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'filesystem_cache']],
            'clean_opcache'    => ['label' => __('OPcache', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'opcache']],
            'clean_apcu'       => ['label' => __('APCu', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'apcu']],
            'clean_sessions'   => ['label' => __('Sessions', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'sessions']],
            'clean_realpath'   => ['label' => __('Realpath Cache', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'realpath_cache']],
            'clean_rewrite'    => ['label' => __('Rewrite Rules', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'rewrite_rules']],
            'bust_browser'     => ['label' => __('Browser Cache', 'ultra-cache-cleaner'), 'callback' => [UCCP_Cleaner::class, 'bust_browser_cache']],
        ];

        try {
            if (isset($actions[$action])) {
                call_user_func($actions[$action]['callback']);
                UCCP_Settings::bump_asset_version();

                if ($action === 'superclean') {
                    UCCP_Logger::add(__('SUPER CLEAN executed – all layers.', 'ultra-cache-cleaner'));
                    $this->queue_notice(__('Super Clean completed successfully! All cache layers cleared.', 'ultra-cache-cleaner'), 'success');
                } else {
                    UCCP_Logger::add(sprintf(__('Cleaned: %s', 'ultra-cache-cleaner'), $actions[$action]['label']));
                    $this->queue_notice(sprintf(esc_html__('%s cleaned successfully.', 'ultra-cache-cleaner'), $actions[$action]['label']), 'success');
                }
            } elseif ($action === 'save_settings') {
                UCCP_Settings::save([
                    'auto_clean' => isset($_POST['uccp_auto_clean']),
                    'auto_time'  => isset($_POST['uccp_auto_time']) ? sanitize_text_field(wp_unslash($_POST['uccp_auto_time'])) : '03:00',
                ]);
                UCCP_Logger::add(__('Settings updated.', 'ultra-cache-cleaner'));
                $this->queue_notice(__('Settings saved.', 'ultra-cache-cleaner'), 'success');
            } elseif ($action === 'clear_logs') {
                UCCP_Logger::clear();
                $this->queue_notice(__('Logs cleared.', 'ultra-cache-cleaner'), 'success');
            }
        } catch (\Throwable $e) {
            $error = sprintf(
                /* translators: 1: error message, 2: file, 3: line number */
                __('Cleanup step failed: %1$s (in %2$s on line %3$d)', 'ultra-cache-cleaner'),
                $e->getMessage(),
                str_replace(UCCP_PATH, '', $e->getFile()),
                $e->getLine()
            );
            UCCP_Logger::add($error);
            $this->queue_notice($error, 'error');
        }

        wp_safe_redirect(admin_url('admin.php?page=' . self::SLUG));
        exit;
    }

    private function queue_notice(string $message, string $type = 'success'): void
    {
        set_transient('uccp_notice_' . get_current_user_id(), [
            'message' => $message,
            'type'    => $type,
        ], MINUTE_IN_SECONDS);
    }

    public static function consume_notice(): ?array
    {
        $key    = 'uccp_notice_' . get_current_user_id();
        $notice = get_transient($key);
        if (!$notice) {
            return null;
        }

        delete_transient($key);
        return $notice;
    }
}
