<?php
/**
 * Plugin Name: DevFixture Numeric Slugs
 * Description: Allow numeric slugs for pages, posts and custom post types while keeping real duplicates unique.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: DevFixture
 * Author URI: https://devfixture.com/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: devfixture-numeric-slugs
 *
 * @package AllowNumericSlug
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-plugin.php';

DevFixture\AllowNumericSlug\Plugin::boot();
