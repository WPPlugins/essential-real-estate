<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if (!class_exists('ERE_Shortcode_Property_Search_Map')) {
	/**
	 * Class ERE_Shortcode_Package
	 */
	class ERE_Shortcode_Property_Search_Map
	{
		/**
		 * Package shortcode
		 */
		public static function output( $atts )
		{
			$price_is_slider = $item_amount = $marker_image_size = '';

			extract(shortcode_atts(array(
				'price_is_slider' => '',
				'item_amount' => '18',
				'marker_image_size'=>'100x100',
			), $atts));

			$min_suffix_js = ere_get_option('enable_min_js', 0) == 1 ? '.min' : '';

			wp_enqueue_script('google-map');
			wp_enqueue_script('markerclusterer');

			$enable_filter_location = ere_get_option('enable_filter_location', 0);
			if($enable_filter_location==1)
			{
				wp_enqueue_style( 'select2_css');
				wp_enqueue_script('select2_js');
			}

			$googlemap_zoom_level = ere_get_option('googlemap_zoom_level', '12');
			$pin_cluster_enable = ere_get_option('googlemap_pin_cluster', '1');
			$google_map_style = ere_get_option('googlemap_style', '');

			$google_map_needed = 'true';
			$map_cluster_icon_url = ERE_PLUGIN_URL . 'public/assets/images/map-cluster-icon.png';
			$default_cluster = ere_get_option('cluster_icon', '');
			if ($default_cluster != '') {
				if (is_array($default_cluster) && $default_cluster['url'] != '') {
					$map_cluster_icon_url = $default_cluster['url'];
				}
			}

			wp_enqueue_script(ERE_PLUGIN_PREFIX . 'search_map', ERE_PLUGIN_URL . 'public/templates/shortcodes/property-search-map/assets/js/property-search-map' . $min_suffix_js . '.js', array('jquery'), ERE_PLUGIN_VER, true);
			wp_localize_script(ERE_PLUGIN_PREFIX . 'search_map', 'ere_search_map_vars',
				array(
					'ajax_url' => ERE_AJAX_URL,
					'not_found' => esc_html__("We didn't find any results, you can retry with other keyword.", 'essential-real-estate'),
					'googlemap_default_zoom' => $googlemap_zoom_level,
					'clusterIcon' => $map_cluster_icon_url,
					'google_map_needed' => $google_map_needed,
					'google_map_style' => $google_map_style,
					'pin_cluster_enable' => $pin_cluster_enable,
					'price_is_slider' => $price_is_slider,
					'item_amount' => $item_amount,
					'marker_image_size' => $marker_image_size,
					'enable_filter_location'=>$enable_filter_location
				)
			);
			wp_enqueue_style(ERE_PLUGIN_PREFIX . 'property-search-map');
			wp_enqueue_style(ERE_PLUGIN_PREFIX . 'property');

			return ere_get_template_html('shortcodes/property-search-map/property-search-map.php', array('atts' => $atts));
		}
	}
}