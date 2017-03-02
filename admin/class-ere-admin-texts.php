<?php

/**
 * Class ERE_Admin_Texts
 */
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly
}
if (!class_exists('ERE_Admin_Texts')) {
	class ERE_Admin_Texts
	{
		public function __construct()
		{
			$this->plugin_file = plugin_basename(ERE_PLUGIN_FILE);
		}
		/**
		 * Add hooks
		 */
		public function add_hooks()
		{
			global $pagenow;

			add_filter('admin_footer_text', array($this, 'footer_text'));
			// Hooks for Plugins overview page
			if ($pagenow === 'plugins.php') {
				add_filter('plugin_action_links_' . $this->plugin_file, array($this, 'add_plugin_settings_link'), 10, 2);
				add_filter('plugin_row_meta', array($this, 'add_plugin_meta_links'), 10, 2);
			}
		}

		/**
		 * Ask for a plugin review in the WP Admin footer, if this is one of the plugin pages.
		 *
		 * @param $text
		 *
		 * @return string
		 */
		public function footer_text($text)
		{
			if (!empty($_GET['page']) && strpos($_GET['page'], 'essential-real-estate') === 0) {
				$text = sprintf('If you enjoy using <strong>Essential Real Estate</strong>, please <a href="%s" target="_blank">leave us a ★★★★★ rating</a>. A <strong style="text-decoration: underline;">huge</strong> thank you in advance!', 'https://wordpress.org/plugins/essential-real-estate/');
			}
			return $text;
		}
		/**
		 * Add the settings link to the Plugins overview
		 *
		 * @param array $links
		 * @param       $file
		 *
		 * @return array
		 */
		public function add_plugin_settings_link($links, $file)
		{
			if ($file !== $this->plugin_file) {
				return $links;
			}
			$settings_link = '<a href="' . admin_url('themes.php?page=ere_options') . '">' . __('Settings', 'essential-real-estate') . '</a>';
			array_unshift($links, $settings_link);
			return $links;
		}

		/**
		 * Adds meta links to the plugin in the WP Admin > Plugins screen
		 *
		 * @param array $links
		 * @param string $file
		 *
		 * @return array
		 */
		public function add_plugin_meta_links($links, $file)
		{
			if ($file !== $this->plugin_file) {
				return $links;
			}
			$links[] = '<a href="http://document.g5plus.net/essential-real-estate">' . __('Documentation', 'essential-real-estate') . '</a>';
			$links = (array)apply_filters('ere_admin_plugin_meta_links', $links);
			return $links;
		}
	}
}