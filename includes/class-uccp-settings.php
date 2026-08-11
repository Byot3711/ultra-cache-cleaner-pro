<?php
/**
 * Author: Byot36
 */

if (!defined('ABSPATH')) {
    exit;
}

class UCCP_Settings
{
    const OPTION_SETTINGS = 'uccp_settings';
    const OPTION_VERSION  = 'uccp_asset_version';
    const CRON_HOOK       = 'uccp_daily_auto_clean';

    public static function get(): array
    {
        return wp_parse_args(get_option(self::OPTION_SETTINGS, []), [
            'auto_clean' => false,
            'auto_time'  => '03:00',
        ]);
    }

    public static function save(array $data): array
    {
        $opts = get_option(self::OPTION_SETTINGS, []);
        $opts['auto_clean'] = !empty($data['auto_clean']);

        $time = isset($data['auto_time']) ? sanitize_text_field($data['auto_time']) : '03:00';
        $opts['auto_time'] = preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $time) ? $time : '03:00';

        update_option(self::OPTION_SETTINGS, $opts);
        self::schedule($opts['auto_clean'], $opts['auto_time']);

        return $opts;
    }

    public static function schedule(bool $enabled, string $time): void
    {
        wp_clear_scheduled_hook(self::CRON_HOOK);

        if ($enabled) {
            $timestamp = strtotime('today ' . $time);
            if ($timestamp < time()) {
                $timestamp += DAY_IN_SECONDS;
            }
            wp_schedule_event($timestamp, 'daily', self::CRON_HOOK);
        }
    }

    public static function bump_asset_version(): void
    {
        update_option(self::OPTION_VERSION, time());
    }

    public static function asset_version()
    {
        return get_option(self::OPTION_VERSION, time());
    }
}
