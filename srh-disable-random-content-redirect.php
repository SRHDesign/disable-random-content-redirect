<?php
/**
 * Plugin Name: Disable Random Content Redirect
 * Plugin URI:  https://github.com/SRHDesign/disable-random-content-redirect
 * Description: Disables the random content redirect introduced in WordPress 7.2.
 * Version:     1.0.0
 * Author:      SRH Design
 * Author URI:  https://www.srhdesign.co.uk/
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 *
 * @package SRHDisableRandomContentRedirect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'wp_enable_random_content_redirect', '__return_false' );
