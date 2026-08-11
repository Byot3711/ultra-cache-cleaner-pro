<?php
/**
 * Author: Byot36
 */

if (!defined('ABSPATH')) {
    exit;
}

class UCCP_Admin
{
    public static function render_page(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $tab   = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'dashboard';
        $logs  = UCCP_Logger::all();
        $opts  = UCCP_Settings::get();
        $nonce = wp_create_nonce('uccp_nonce');
        $slug  = UCCP_Plugin::SLUG;
        ?>
        <div class="wrap uccp-wrap">
            <div class="uccp-header">
                <div class="uccp-brand">
                    <span class="uccp-icon">⚡</span>
                    <h1><?php echo esc_html__('Ultra Cache Cleaner', 'ultra-cache-cleaner'); ?> <span>v<?php echo esc_html(UCCP_VERSION); ?></span></h1>
                </div>
                <p><?php echo esc_html__('Professional multi-level cache cleanup. Everything others haven\'t cleaned yet.', 'ultra-cache-cleaner'); ?></p>
            </div>

            <?php self::render_notice(); ?>

            <nav class="uccp-tabs">
                <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&tab=dashboard')); ?>" class="<?php echo $tab === 'dashboard' ? 'active' : ''; ?>">
                    <?php esc_html_e('Dashboard', 'ultra-cache-cleaner'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&tab=advanced')); ?>" class="<?php echo $tab === 'advanced' ? 'active' : ''; ?>">
                    <?php esc_html_e('Advanced Clean', 'ultra-cache-cleaner'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&tab=scheduler')); ?>" class="<?php echo $tab === 'scheduler' ? 'active' : ''; ?>">
                    <?php esc_html_e('Auto Schedule', 'ultra-cache-cleaner'); ?>
                </a>
                <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&tab=logs')); ?>" class="<?php echo $tab === 'logs' ? 'active' : ''; ?>">
                    <?php esc_html_e('Activity Logs', 'ultra-cache-cleaner'); ?>
                </a>
            </nav>

            <div class="uccp-tab-content">
                <?php
                switch ($tab) {
                    case 'advanced':
                        self::render_tab_advanced($nonce, $slug);
                        break;
                    case 'scheduler':
                        self::render_tab_scheduler($nonce, $opts, $slug);
                        break;
                    case 'logs':
                        self::render_tab_logs($nonce, $logs, $slug);
                        break;
                    default:
                        self::render_tab_dashboard($nonce, $slug);
                }
                ?>
            </div>
        </div>
        <?php
    }

    private static function render_notice(): void
    {
        $notice = UCCP_Plugin::consume_notice();
        if (!$notice) {
            return;
        }

        $type = $notice['type'] === 'error' ? 'error' : 'success';
        $icon = $type === 'error' ? '⚠️' : '✅';
        ?>
        <div class="uccp-alert uccp-alert-<?php echo esc_attr($type); ?>">
            <span class="uccp-alert-icon"><?php echo esc_html($icon); ?></span>
            <span class="uccp-alert-text"><?php echo esc_html($notice['message']); ?></span>
        </div>
        <?php
    }

    private static function render_tab_dashboard(string $nonce, string $slug): void
    {
        $obj       = wp_using_ext_object_cache() ? __('External', 'ultra-cache-cleaner') : __('Internal', 'ultra-cache-cleaner');
        $opcache   = function_exists('opcache_get_status') ? opcache_get_status(false) : false;
        $opstate   = is_array($opcache) && !empty($opcache['opcache_enabled']) ? __('Active', 'ultra-cache-cleaner') : __('Inactive', 'ultra-cache-cleaner');
        $apcu      = function_exists('apcu_enabled') && apcu_enabled() ? __('Active', 'ultra-cache-cleaner') : __('Inactive', 'ultra-cache-cleaner');
        $asset_ver = UCCP_Settings::asset_version();
        ?>
        <div class="uccp-hero-clean">
            <div class="pulse"></div>
            <h2><?php esc_html_e('SUPER CLEAN ENGINE', 'ultra-cache-cleaner'); ?></h2>
            <p><?php esc_html_e('Runs a complete cleanup across every cache layer: object cache, database, files, OPcache, APCu, sessions and rewrite rules.', 'ultra-cache-cleaner'); ?></p>
            <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&action=superclean&uccp_nonce=' . $nonce)); ?>" class="uccp-btn uccp-btn-danger">
                🚀 <?php esc_html_e('RUN SUPER CLEAN NOW', 'ultra-cache-cleaner'); ?>
            </a>
        </div>

        <div class="uccp-grid">
            <div class="uccp-card">
                <h3>🗂️ <?php esc_html_e('Object Cache', 'ultra-cache-cleaner'); ?></h3>
                <p><?php esc_html_e('Clears the internal or external object cache (Memcached/Redis).', 'ultra-cache-cleaner'); ?></p>
                <span class="uccp-badge <?php echo wp_using_ext_object_cache() ? 'uccp-badge-ok' : 'uccp-badge-warn'; ?>"><?php echo esc_html($obj); ?></span>
            </div>
            <div class="uccp-card">
                <h3>🧹 <?php esc_html_e('OPcache', 'ultra-cache-cleaner'); ?></h3>
                <p><?php esc_html_e('Resets PHP OPcache to refresh the compiled bytecode.', 'ultra-cache-cleaner'); ?></p>
                <span class="uccp-badge <?php echo $opstate === __('Active', 'ultra-cache-cleaner') ? 'uccp-badge-ok' : 'uccp-badge-warn'; ?>"><?php echo esc_html($opstate); ?></span>
            </div>
            <div class="uccp-card">
                <h3>⚡ <?php esc_html_e('APCu', 'ultra-cache-cleaner'); ?></h3>
                <p><?php esc_html_e('Clears the APCu cache (Alternative PHP Cache user data).', 'ultra-cache-cleaner'); ?></p>
                <span class="uccp-badge <?php echo $apcu === __('Active', 'ultra-cache-cleaner') ? 'uccp-badge-ok' : 'uccp-badge-warn'; ?>"><?php echo esc_html($apcu); ?></span>
            </div>
            <div class="uccp-card">
                <h3>🎨 <?php esc_html_e('Browser Buster', 'ultra-cache-cleaner'); ?></h3>
                <p><?php esc_html_e('Current asset cache version:', 'ultra-cache-cleaner'); ?> <code><?php echo esc_html($asset_ver); ?></code></p>
                <span class="uccp-badge uccp-badge-ok"><?php esc_html_e('Ready', 'ultra-cache-cleaner'); ?></span>
            </div>
        </div>
        <?php
    }

    private static function render_tab_advanced(string $nonce, string $slug): void
    {
        $actions = [
            ['clean_object',     __('Flush Object Cache', 'ultra-cache-cleaner'), __('Clears objects stored in memory.', 'ultra-cache-cleaner'), '🧠'],
            ['clean_transients', __('Delete Expired Transients', 'ultra-cache-cleaner'), __('Removes expired and orphaned transients.', 'ultra-cache-cleaner'), '📦'],
            ['clean_database',   __('Optimize Database', 'ultra-cache-cleaner'), __('Deletes revisions, drafts, spam and optimizes tables.', 'ultra-cache-cleaner'), '🗃️'],
            ['clean_files',      __('Clean Filesystem Cache', 'ultra-cache-cleaner'), __('Removes files from cache folders.', 'ultra-cache-cleaner'), '📁'],
            ['clean_opcache',    __('Reset OPcache', 'ultra-cache-cleaner'), __('Full reset of PHP OPcache.', 'ultra-cache-cleaner'), '⚙️'],
            ['clean_apcu',       __('Clear APCu', 'ultra-cache-cleaner'), __('Clears the APCu user cache.', 'ultra-cache-cleaner'), '💨'],
            ['clean_sessions',   __('Purge Old Sessions', 'ultra-cache-cleaner'), __('Removes old session files.', 'ultra-cache-cleaner'), '🔒'],
            ['clean_realpath',   __('Clear Realpath Cache', 'ultra-cache-cleaner'), __('Clears statcache and realpath cache.', 'ultra-cache-cleaner'), '🛤️'],
            ['clean_rewrite',    __('Flush Rewrite Rules', 'ultra-cache-cleaner'), __('Rebuilds rewrite rules.', 'ultra-cache-cleaner'), '🔗'],
            ['bust_browser',     __('Bust Browser Cache', 'ultra-cache-cleaner'), __('Increments the asset version.', 'ultra-cache-cleaner'), '🎨'],
        ];
        ?>
        <div class="uccp-grid">
            <?php foreach ($actions as $act): ?>
            <div class="uccp-card">
                <h3><?php echo esc_html($act[3] . ' ' . $act[1]); ?></h3>
                <p><?php echo esc_html($act[2]); ?></p>
                <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&action=' . $act[0] . '&uccp_nonce=' . $nonce)); ?>" class="uccp-btn uccp-btn-ghost">
                    <?php esc_html_e('Execute', 'ultra-cache-cleaner'); ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php
    }

    private static function render_tab_scheduler(string $nonce, array $opts, string $slug): void
    {
        ?>
        <div class="uccp-card uccp-card-wide">
            <h3>⏰ <?php esc_html_e('Auto Schedule Settings', 'ultra-cache-cleaner'); ?></h3>
            <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&action=save_settings&uccp_nonce=' . $nonce)); ?>">
                <div class="uccp-form-group">
                    <label>
                        <input type="checkbox" name="uccp_auto_clean" value="1" <?php checked($opts['auto_clean']); ?>>
                        <?php esc_html_e('Enable Daily Auto Clean', 'ultra-cache-cleaner'); ?>
                    </label>
                </div>
                <div class="uccp-form-group">
                    <label for="uccp_auto_time"><?php esc_html_e('Run Time (server timezone)', 'ultra-cache-cleaner'); ?></label>
                    <input type="time" id="uccp_auto_time" name="uccp_auto_time" value="<?php echo esc_attr($opts['auto_time']); ?>" required>
                </div>
                <button type="submit" class="uccp-btn uccp-btn-primary">💾 <?php esc_html_e('Save Schedule', 'ultra-cache-cleaner'); ?></button>
            </form>
            <?php if ($opts['auto_clean'] && ($next = wp_next_scheduled(UCCP_Settings::CRON_HOOK))): ?>
                <p class="uccp-next-run">
                    <?php
                    /* translators: %s: Date/time string */
                    echo esc_html(sprintf(__('Next scheduled run: %s', 'ultra-cache-cleaner'), wp_date(get_option('date_format') . ' ' . get_option('time_format'), $next)));
                    ?>
                </p>
            <?php endif; ?>
        </div>
        <?php
    }

    private static function render_tab_logs(string $nonce, array $logs, string $slug): void
    {
        ?>
        <div class="uccp-table-wrap">
            <div class="uccp-table-header">
                <h3>📋 <?php esc_html_e('Activity Log', 'ultra-cache-cleaner'); ?></h3>
                <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&action=clear_logs&uccp_nonce=' . $nonce)); ?>" class="uccp-btn uccp-btn-ghost">
                    <?php esc_html_e('Clear Logs', 'ultra-cache-cleaner'); ?>
                </a>
            </div>
            <?php if (empty($logs)): ?>
                <p><?php esc_html_e('No activity logged yet.', 'ultra-cache-cleaner'); ?></p>
            <?php else: ?>
            <table class="uccp-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Date & Time', 'ultra-cache-cleaner'); ?></th>
                        <th><?php esc_html_e('Action', 'ultra-cache-cleaner'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($logs) as $entry): ?>
                    <tr>
                        <td><?php echo esc_html($entry['time']); ?></td>
                        <td><?php echo esc_html($entry['msg']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
        <?php
    }

    public static function render_dashboard_widget(): void
    {
        $logs = UCCP_Logger::all();
        $last = !empty($logs) ? end($logs)['time'] : __('Never', 'ultra-cache-cleaner');
        $obj  = wp_using_ext_object_cache() ? __('Yes', 'ultra-cache-cleaner') : __('No', 'ultra-cache-cleaner');
        ?>
        <div class="uccp-widget-grid">
            <div class="uccp-widget-item">
                <strong><?php echo esc_html($obj); ?></strong>
                <span><?php esc_html_e('Object Cache', 'ultra-cache-cleaner'); ?></span>
            </div>
            <div class="uccp-widget-item">
                <strong><?php echo esc_html(count($logs)); ?></strong>
                <span><?php esc_html_e('Total Runs', 'ultra-cache-cleaner'); ?></span>
            </div>
            <div class="uccp-widget-item">
                <strong><?php echo esc_html($last); ?></strong>
                <span><?php esc_html_e('Last Clean', 'ultra-cache-cleaner'); ?></span>
            </div>
            <div class="uccp-widget-item">
                <strong><?php echo esc_html(UCCP_Settings::asset_version()); ?></strong>
                <span><?php esc_html_e('Asset Ver', 'ultra-cache-cleaner'); ?></span>
            </div>
        </div>
        <p class="uccp-widget-footer">
            <a href="<?php echo esc_url(admin_url('admin.php?page=' . UCCP_Plugin::SLUG)); ?>" class="button button-primary">
                <?php esc_html_e('Open Ultra Cache Cleaner', 'ultra-cache-cleaner'); ?>
            </a>
        </p>
        <?php
    }
}
