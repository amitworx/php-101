<?php

/**
 * Plugin Name:       Open Today
 * Description:       Shows whether the shop is open today.
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      8.4
 * Author:            Modern PHP
 * License:           GPL-2.0-or-later
 * Text Domain:       open-today
 */

declare(strict_types=1);

namespace OpenToday;

defined('ABSPATH') || exit;

require __DIR__ . '/src/Hours.php';
require __DIR__ . '/src/Plugin.php';
require __DIR__ . '/src/SettingsPage.php';

new Plugin(__FILE__)->register();

if (is_admin()) {
    new SettingsPage()->register();
}
