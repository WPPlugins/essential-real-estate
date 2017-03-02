<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * This file may be updated more in future version of the Boilerplate; however, this is the
 * general skeleton and outline for how the file should work.
 *
 * For more information, see the following discussion:
 * https://github.com/tommcfarlin/WordPress-Plugin-Boilerplate/pull/123#issuecomment-28541913
 *
 * @link       http://themeforest.net/user/G5Themes
 * @since      1.0.0
 *
 * @package    Essential_Real_Estate
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
$option = get_option('ere_options');
$page_id= (isset($option['ere_submit_property_page_id'])) ? $option['ere_submit_property_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_my_properties_page_id'])) ? $option['ere_my_properties_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_advanced_search_page_id'])) ? $option['ere_advanced_search_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_my_profile_page_id'])) ? $option['ere_my_profile_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_my_invoices_page_id'])) ? $option['ere_my_invoices_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_my_favorites_page_id'])) ? $option['ere_my_favorites_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_packages_page_id'])) ? $option['ere_packages_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_payment_page_id'])) ? $option['ere_payment_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_payment_completed_page_id'])) ? $option['ere_payment_completed_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_compare_page_id'])) ? $option['ere_compare_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_register_page_id'])) ? $option['ere_register_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
$page_id= (isset($option['ere_login_page_id'])) ? $option['ere_login_page_id'] : 0;
if($page_id>0)
{
	wp_trash_post( $page_id);
}
delete_option( 'ere_options' );
delete_option( 'ere_version' );
//Drop table save_search
global $wpdb;
$table_name = $wpdb->prefix . 'ere_save_search';
$sql        = "DROP TABLE ". $table_name;
$wpdb->query( $sql );

// Clear any cached data that has been removed
wp_cache_flush();