<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SecurityLogController extends Controller
{
    private const MAX_BYTES = 2000000;
    private const MAX_LINES = 100;

    public function index(): View
    {
        $events = [];
        $path = storage_path('logs/laravel.log');

        if (is_readable($path)) {
            $handle = fopen($path, 'r');

            if (filesize($path) > self::MAX_BYTES) {
                fseek($handle, -self::MAX_BYTES, SEEK_END);
            }

            $content = stream_get_contents($handle);
            fclose($handle);

            $lines = array_filter(
                explode("\n", $content),
                fn (string $line) => str_contains($line, 'SECURITY:')
            );

            $lines = array_slice(array_values($lines), -self::MAX_LINES);

            foreach (array_reverse($lines) as $line) {
                $events[] = $this->parse($line);
            }
        }

        $counts = [
            'failed login' => 0,
            'login lockout' => 0,
            'access denied' => 0,
            'CSRF token mismatch' => 0,
        ];

        foreach ($events as $event) {
            foreach (array_keys($counts) as $name) {
                if (str_contains($event['event'], $name)) {
                    $counts[$name]++;
                }
            }
        }

        return view('admin.security-log', [
            'events' => $events,
            'counts' => $counts,
        ]);
    }

    private function parse(string $line): array
    {
        $parsed = [
            'time' => '',
            'event' => $line,
            'details' => '',
        ];

        if (preg_match('/^\[(.*?)\] \S+: (SECURITY: [^{]*)(\{.*\})?\s*$/', $line, $matches)) {
            $parsed['time'] = $matches[1];
            $parsed['event'] = trim($matches[2]);
            $parsed['details'] = $matches[3] ?? '';
        }

        return $parsed;
    }
}
