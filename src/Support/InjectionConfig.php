<?php

namespace Contensio\Plugins\CodeInjection\Support;

use Contensio\Models\Setting;

class InjectionConfig
{
    protected static array $defaults = [
        'head'        => '',   // inside <head>, before </head>
        'body_start'  => '',   // first thing inside <body>
        'body_end'    => '',   // just before </body>
    ];

    public static function all(): array
    {
        try {
            $raw = Setting::where('module', 'plugin_code_injection')
                ->where('setting_key', 'config')
                ->value('value');

            if ($raw) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    return array_merge(static::$defaults, $decoded);
                }
            }
        } catch (\Throwable) {}

        return static::$defaults;
    }

    public static function get(string $key): string
    {
        return static::all()[$key] ?? '';
    }

    public static function save(array $values): void
    {
        $stored = [
            'head'       => trim($values['head']       ?? ''),
            'body_start' => trim($values['body_start'] ?? ''),
            'body_end'   => trim($values['body_end']   ?? ''),
        ];

        Setting::updateOrCreate(
            ['module' => 'plugin_code_injection', 'setting_key' => 'config'],
            ['value'  => json_encode($stored, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]
        );
    }

    /**
     * True if at least one injection slot has content.
     */
    public static function hasAny(): bool
    {
        $all = static::all();
        return $all['head'] !== '' || $all['body_start'] !== '' || $all['body_end'] !== '';
    }
}
