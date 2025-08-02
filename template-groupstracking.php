<?php
/**
 * Template Name: Groups Tracking Template
 * Template Post Type: post, page
 * PHP version: 5.5 or higher
 *
 * @category   Groups_Tracking
 * @package    WordPress
 * @subpackage Twenty_Twenty
 * @author     Mingtao Li <mingtl2010@gmail.com>
 * @license    All rights reserved.
 * @link       https://www.mingsitservices.com
 * @since      Twenty Twenty 1.0
 */

/**
 * Get plugins folder directory path.
 *
 * @return string
 * @since  1.0
 */
function my_get_plugin_dir() {
	if ( defined( 'WP_SITEURL' ) ) {
		$base_url = WP_SITEURL;
	} else {
		$base_url = get_option( 'siteurl' );
	}

	return str_replace( $base_url, ABSPATH, plugins_url() );
}

// find the folder with the file groupstrackingzyx987-landingpage.php.
$directories = glob( my_get_plugin_dir() . '/*', GLOB_ONLYDIR );
$mypath = '';
foreach ( $directories as $directory ) {
	if ( file_exists( $directory . '/groupstrackingzyx987-landingpage.php' ) ) {
		$mypath = $directory . '/groupstrackingzyx987-landingpage.php';
		break;
	}
}
$my_plugin = my_get_plugin_dir() . '/groupstracking';
if ( '' !== $mypath ) {
	include_once $mypath;
}
