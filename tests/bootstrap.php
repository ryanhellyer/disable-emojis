<?php

/**
 * WordPress function stubs for unit tests.
 */

declare(strict_types=1);

if (! function_exists('add_action')) {
    function add_action(
        string $hook,
        string|callable $callback,
        int $priority = 10,
        int $acceptedArgs = 1
    ): void {
        $GLOBALS['testActions'][$hook][$priority][] = $callback;
    }
}

if (! function_exists('add_filter')) {
    function add_filter(
        string $hook,
        string|callable $callback,
        int $priority = 10,
        int $acceptedArgs = 1
    ): void {
    }
}

if (! function_exists('remove_action')) {
    function remove_action(
        string $hook,
        string|callable $callback,
        int $priority = 10
    ): void {
        $callbacks = $GLOBALS['testActions'][$hook][$priority] ?? [];
        $key = array_search($callback, $callbacks, true);
        if ($key !== false) {
            unset($GLOBALS['testActions'][$hook][$priority][$key]);
        }
    }
}

if (! function_exists('remove_filter')) {
    function remove_filter(
        string $hook,
        string|callable $callback,
        int $priority = 10
    ): void {
    }
}

if (! function_exists('apply_filters')) {
    function apply_filters(string $hook, mixed ...$args): mixed
    {
        return $args[0] ?? null;
    }
}

$vendorAutoloader = __DIR__ . '/../vendor/autoload.php';
if (file_exists($vendorAutoloader)) {
    require_once $vendorAutoloader;
}
