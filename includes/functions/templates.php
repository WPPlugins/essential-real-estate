<?php
// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct script access denied.' );
}

function ere_template_loop_property_price( $property_id = '' ) {
	if (empty($property_id)) {
		$property_id = get_the_ID();
	}
	$price            = get_post_meta( $property_id, ERE_METABOX_PREFIX . 'property_price', true );
	$price_short      = get_post_meta( $property_id, ERE_METABOX_PREFIX . 'property_price_short', true );
	$price_unit       = get_post_meta( $property_id, ERE_METABOX_PREFIX . 'property_price_unit', true );
	$price_prefix     = get_post_meta( $property_id, ERE_METABOX_PREFIX . 'property_price_prefix', true );
	$price_postfix    = get_post_meta( $property_id, ERE_METABOX_PREFIX . 'property_price_postfix', true );
	$empty_price_text = ere_get_option( 'empty_price_text' );
	ere_get_template( 'loop/property-price.php', apply_filters('ere_template_loop_property_price_args',array(
		'price'            => $price,
		'price_short'      => $price_short,
		'price_unit'       => $price_unit,
		'price_prefix'     => $price_prefix,
		'price_postfix'    => $price_postfix,
		'empty_price_text' => $empty_price_text
	)));
}

function ere_template_loop_property_title($property_id = '') {
	if (empty($property_id)) {
		$property_id = get_the_ID();
	}
	ere_get_template('loop/property-title.php',array('property_id' => $property_id));
}

function ere_template_loop_property_location($property_id = '') {
	if (empty($property_id)) {
		$property_id = get_the_ID();
	}
	$property_address   = get_post_meta($property_id,ERE_METABOX_PREFIX . 'property_address', TRUE);
	if (empty($property_address)) {
		return;
	}
	$property_location = get_post_meta( $property_id, ERE_METABOX_PREFIX . 'property_location', true );
	if ( is_array($property_location) && isset($property_location['address'])) {
		$google_map_address_url = "http://maps.google.com/?q=" . $property_location['address'];
	} else {
		$google_map_address_url = "http://maps.google.com/?q=" . $property_address;
	}
	ere_get_template( 'loop/property-location.php', array(
		'property_address'       => $property_address,
		'google_map_address_url' => $google_map_address_url,
	));
}

function ere_template_single_property_floor($property_id = '') {
	if (empty($property_id)) {
		$property_id = get_the_ID();
	}
	$property_floor_enable = boolval(get_post_meta($property_id,ERE_METABOX_PREFIX . 'floors_enable', TRUE));
	if ($property_floor_enable === FALSE) {
		return;
	}
	$property_floors       = get_post_meta( $property_id, ERE_METABOX_PREFIX . 'floors', true );
	if (!is_array($property_floors) && count($property_floors) == 0) {
		return;
	}

	ere_get_template( 'single-property/floors.php', array( 'property_floors' => $property_floors ) );
}

function ere_template_single_property_features($property_id = '') {
	if (empty($property_id)) {
		$property_id = get_the_ID();
	}
	ere_get_template( 'single-property/features.php' );
}