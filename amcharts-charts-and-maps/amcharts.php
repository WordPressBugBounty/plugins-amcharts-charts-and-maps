<?php
/**
 * @package amcharts
 * @version 1.4.13
 */
/*
Plugin Name: amCharts: Code-based Charts
Description: Write interactive amCharts charts and maps in code, then add them to your posts and pages using a block, a shortcode or PHP.
Author: amCharts
Requires at least: 5.6
Requires PHP: 7.4
Tested up to: 7.2.0
Version: 1.4.13
Stable tag: 1.4.13
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: amcharts
Domain Path: /langs

Copyright 2013-2026 Martynas Majeris (email : martynas@amcharts.com)

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License, version 2, as
published by the Free Software Foundation.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

// defaults
define( 'AMCHARTS_VERSION', '1.4.13' );
define( 'AMCHARTS_BASE', __FILE__ );
define( 'AMCHARTS_DIR', plugin_dir_path( __FILE__ ) );
define( 'AMCHARTS_BASE_URL', plugins_url( '', __FILE__ ) );
define( 'AMCHARTS_NONCE', plugin_basename( __FILE__ ) );

// universal includes
require 'includes/utils.php';
require 'includes/setup.php';
require 'includes/block.php';

// admin-only includes
if ( is_admin() ){
  require 'includes/settings.php';
  require 'includes/editing.php';
}
