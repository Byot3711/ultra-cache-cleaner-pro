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
                    <h1><?php echo esc_html__('Ultra Cache Cleaner PRO', 'uccp'); ?> <span>v<?php echo esc_html(UCCP_VERSION); ?></span></h1>
                </div>
                <p><?php echo esc_html__('Professional multi-level cache cleanup. Everything others haven\'t cleaned yet.', 'uccp'); ?></p>
            </div>

            <?php self::render_notice(); ?>

            <nav class="uccp-tabs">
                <a href="?page=<?php echo esc_attr($slug); ?>&tab=dashboard" class="<?php echo $tab === 'dashboard' ? 'active' : ''; ?>">
                    <?php esc_html_e('Dashboard', 'uccp'); ?>
                </a>
                <a href="?page=<?php echo esc_attr($slug); ?>&tab=advanced" class="<?php echo $tab === 'advanced' ? 'active' : ''; ?>">
                    <?php esc_html_e('Advanced Clean', 'uccp'); ?>
                </a>
                <a href="?page=<?php echo esc_attr($slug); ?>&tab=scheduler" class="<?php echo $tab === 'scheduler' ? 'active' : ''; ?>">
                    <?php esc_html_e('Auto Schedule', 'uccp'); ?>
                </a>
                <a href="?page=<?php echo esc_attr($slug); ?>&tab=logs" class="<?php echo $tab === 'logs' ? 'active' : ''; ?>">
                    <?php esc_html_e('Activity Logs', 'uccp'); ?>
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
        $obj       = wp_using_ext_object_cache() ? __('External', 'uccp') : __('Internal', 'uccp');
        $opcache   = function_exists('opcache_get_status') ? opcache_get_status(false) : false;
        $opstate   = is_array($opcache) && !empty($opcache['opcache_enabled']) ? __('Active', 'uccp') : __('Inactive', 'uccp');
        $apcu      = function_exists('apcu_enabled') && apcu_enabled() ? __('Active', 'uccp') : __('Inactive', 'uccp');
        $asset_ver = UCCP_Settings::asset_version();
        ?>
        <div class="uccp-hero-clean">
            <div class="pulse"></div>
            <h2><?php esc_html_e('SUPER CLEAN ENGINE', 'uccp'); ?></h2>
            <p><?php esc_html_e('Runs a complete cleanup across every cache layer: object cache, database, files, OPcache, APCu, sessions and rewrite rules.', 'uccp'); ?></p>
            <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&action=superclean&uccp_nonce=' . $nonce)); ?>" class="uccp-btn uccp-btn-danger">
                🚀 <?php esc_html_e('RUN SUPER CLEAN NOW', 'uccp'); ?>
            </a>
        </div>

        <div class="uccp-grid">
            <div class="uccp-card">
                <h3>🗂️ <?php esc_html_e('Object Cache', 'uccp'); ?></h3>
                <p><?php esc_html_e('Clears the internal or external object cache (Memcached/Redis).', 'uccp'); ?></p>
                <span class="uccp-badge <?php echo wp_using_ext_object_cache() ? 'uccp-badge-ok' : 'uccp-badge-warn'; ?>"><?php echo esc_html($obj); ?></span>
            </div>
            <div class="uccp-card">
                <h3>🧹 <?php esc_html_e('OPcache', 'uccp'); ?></h3>
                <p><?php esc_html_e('Resets PHP OPcache to refresh the compiled bytecode.', 'uccp'); ?></p>
                <span class="uccp-badge <?php echo $opstate === __('Active', 'uccp') ? 'uccp-badge-ok' : 'uccp-badge-warn'; ?>"><?php echo esc_html($opstate); ?></span>
            </div>
            <div class="uccp-card">
                <h3>⚡ <?php esc_html_e('APCu', 'uccp'); ?></h3>
                <p><?php esc_html_e('Clears the APCu cache (Alternative PHP Cache user data).', 'uccp'); ?></p>
                <span class="uccp-badge <?php echo $apcu === __('Active', 'uccp') ? 'uccp-badge-ok' : 'uccp-badge-warn'; ?>"><?php echo esc_html($apcu); ?></span>
            </div>
            <div class="uccp-card">
                <h3>🎨 <?php esc_html_e('Browser Buster', 'uccp'); ?></h3>
                <p><?php esc_html_e('Current asset cache version:', 'uccp'); ?> <code><?php echo esc_html($asset_ver); ?></code></p>
                <span class="uccp-badge uccp-badge-ok"><?php esc_html_e('Ready', 'uccp'); ?></span>
            </div>
        </div>
        <?php
    }

    private static function render_tab_advanced(string $nonce, string $slug): void
    {
        $actions = [
            ['clean_object',     __('Flush Object Cache', 'uccp'), __('Clears objects stored in memory.', 'uccp'), '🧠'],
            ['clean_transients', __('Delete Expired Transients', 'uccp'), __('Removes expired and orphaned transients.', 'uccp'), '📦'],
            ['clean_database',   __('Optimize Database', 'uccp'), __('Deletes revisions, drafts, spam and optimizes tables.', 'uccp'), '🗃️'],
            ['clean_files',      __('Clean Filesystem Cache', 'uccp'), __('Removes files from cache folders.', 'uccp'), '📁'],
            ['clean_opcache',    __('Reset OPcache', 'uccp'), __('Full reset of PHP OPcache.', 'uccp'), '⚙️'],
            ['clean_apcu',       __('Clear APCu', 'uccp'), __('Clears the APCu user cache.', 'uccp'), '💨'],
            ['clean_sessions',   __('Purge Old Sessions', 'uccp'), __('Removes old session files.', 'uccp'), '🔒'],
            ['clean_realpath',   __('Clear Realpath Cache', 'uccp'), __('Clears statcache and realpath cache.', 'uccp'), '🛤️'],
            ['clean_rewrite',    __('Flush Rewrite Rules', 'uccp'), __('Rebuilds rewrite rules.', 'uccp'), '🔗'],
            ['bust_browser',     __('Bust Browser Cache', 'uccp'), __('Increments the asset version.', 'uccp'), '🎨'],
        ];
        ?>
        <div class="uccp-grid">
            <?php foreach ($actions as $act): ?>
            <div class="uccp-card">
                <h3><?php echo esc_html($act[3] . ' ' . $act[1]); ?></h3>
                <p><?php echo esc_html($act[2]); ?></p>
                <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&action=' . $act[0] . '&uccp_nonce=' . $nonce)); ?>" class="uccp-btn uccp-btn-ghost">
                    <?php esc_html_e('Execute', 'uccp'); ?>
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
            <h3>⏰ <?php esc_html_e('Auto Schedule Settings', 'uccp'); ?></h3>
            <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&action=save_settings&uccp_nonce=' . $nonce)); ?>">
                <div class="uccp-form-group">
                    <label>
                        <input type="checkbox" name="uccp_auto_clean" value="1" <?php checked($opts['auto_clean']); ?>>
                        <?php esc_html_e('Enable Daily Auto Clean', 'uccp'); ?>
                    </label>
                </div>
                <div class="uccp-form-group">
                    <label for="uccp_auto_time"><?php esc_html_e('Run Time (server timezone)', 'uccp'); ?></label>
                    <input type="time" id="uccp_auto_time" name="uccp_auto_time" value="<?php echo esc_attr($opts['auto_time']); ?>" required>
                </div>
                <button type="submit" class="uccp-btn uccp-btn-primary">💾 <?php esc_html_e('Save Schedule', 'uccp'); ?></button>
            </form>
            <?php if ($opts['auto_clean'] && ($next = wp_next_scheduled(UCCP_Settings::CRON_HOOK))): ?>
                <p class="uccp-next-run">
                    <?php
                    /* translators: %s: Date/time string */
                    echo esc_html(sprintf(__('Next scheduled run: %s', 'uccp'), wp_date(get_option('date_format') . ' ' . get_option('time_format'), $next)));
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
                <h3>📋 <?php esc_html_e('Activity Log', 'uccp'); ?></h3>
                <a href="<?php echo esc_url(admin_url('admin.php?page=' . $slug . '&action=clear_logs&uccp_nonce=' . $nonce)); ?>" class="uccp-btn uccp-btn-ghost">
                    <?php esc_html_e('Clear Logs', 'uccp'); ?>
                </a>
            </div>
            <?php if (empty($logs)): ?>
                <p><?php esc_html_e('No activity logged yet.', 'uccp'); ?></p>
            <?php else: ?>
            <table class="uccp-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Date & Time', 'uccp'); ?></th>
                        <th><?php esc_html_e('Action', 'uccp'); ?></th>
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
        $last = !empty($logs) ? end($logs)['time'] : __('Never', 'uccp');
        $obj  = wp_using_ext_object_cache() ? __('Yes', 'uccp') : __('No', 'uccp');
        ?>
        <div class="uccp-widget-grid">
            <div class="uccp-widget-item">
                <strong><?php echo esc_html($obj); ?></strong>
                <span><?php esc_html_e('Object Cache', 'uccp'); ?></span>
            </div>
            <div class="uccp-widget-item">
                <strong><?php echo esc_html(count($logs)); ?></strong>
                <span><?php esc_html_e('Total Runs', 'uccp'); ?></span>
            </div>
            <div class="uccp-widget-item">
                <strong><?php echo esc_html($last); ?></strong>
                <span><?php esc_html_e('Last Clean', 'uccp'); ?></span>
            </div>
            <div class="uccp-widget-item">
                <strong><?php echo esc_html(UCCP_Settings::asset_version()); ?></strong>
                <span><?php esc_html_e('Asset Ver', 'uccp'); ?></span>
            </div>
        </div>
        <p class="uccp-widget-footer">
            <a href="<?php echo esc_url(admin_url('admin.php?page=' . UCCP_Plugin::SLUG)); ?>" class="button button-primary">
                <?php esc_html_e('Open Ultra Cache Cleaner', 'uccp'); ?>
            </a>
        </p>
        <?php
    }
}
