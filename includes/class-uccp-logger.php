<?php
/**
 * Author: Byot36
 */

if (!defined('ABSPATH')) {
    exit;
}

class UCCP_Logger
{
    const OPTION_LOGS = 'uccp_activity_logs';
    const MAX_ENTRIES = 100;

    public static function add(string $message): void
    {
        $logs   = get_option(self::OPTION_LOGS, []);
        $logs[] = [
            'time' => current_time('mysql'),
            'msg'  => sanitize_text_field($message),
        ];

        if (count($logs) > self::MAX_ENTRIES) {
            array_shift($logs);
        }

        update_option(self::OPTION_LOGS, $logs);
    }

    public static function all(): array
    {
        return get_option(self::OPTION_LOGS, []);
    }

    public static function clear(): void
    {
        delete_option(self::OPTION_LOGS);
    }
}
