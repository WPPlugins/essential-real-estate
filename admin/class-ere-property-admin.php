<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
if (!class_exists('ERE_Property_Admin')) {
    /**
     * Class ERE_Property_Admin
     */
    class ERE_Property_Admin
    {
        /**
         * Register custom columns
         * @param $columns
         * @return array
         */
        public function register_custom_column_titles($columns)
        {
            $columns['cb'] = "<input type=\"checkbox\" />";
            $columns['title'] = esc_html__('Property Title', 'essential-real-estate');
            $columns['thumb'] = esc_html__('Thumbnail', 'essential-real-estate');
            $columns['address'] =esc_html__('Address', 'essential-real-estate');
            $columns['type'] =  esc_html__('Type', 'essential-real-estate');
            $columns['status'] =esc_html__('Status', 'essential-real-estate');
            $columns['price'] = esc_html__('Price', 'essential-real-estate');
            $columns['featured'] ='<span class="tips icon-star" data-tip="' . esc_html__("Featured?", 'essential-real-estate') . '"></span>';
            $columns['author'] = esc_html__('Author', 'essential-real-estate');
            $columns['post_date'] = esc_html__('Date', 'essential-real-estate');
            $columns['ere_actions'] = esc_html__('Action', 'essential-real-estate');

            return $columns;
        }

        /**
         * Display custom column for properties
         * @param $column
         */
        public function display_custom_column($column)
        {
            global $post;
            switch ($column) {
                case 'thumb':
                    if (has_post_thumbnail()) {
                        the_post_thumbnail('thumbnail', array(
                            'class' => 'attachment-thumbnail attachment-thumbnail-small',
                        ));
                    } else {
                        echo '&ndash;';
                    }
                    break;
                case 'address':
                    $address = get_post_meta($post->ID, ERE_METABOX_PREFIX . 'property_address', true);
                    if (!empty($address)) {
                        echo esc_html($address);
                    } else {
                        esc_html_e('No Address Provided!', 'essential-real-estate');
                    }
                    break;
                case 'type':
                    echo ere_admin_taxonomy_terms($post->ID, 'property-type', 'property');
                    break;
                case 'status':
                    echo ere_admin_taxonomy_terms($post->ID, 'property-status', 'property');
                    break;
                case 'price':
                    $price = get_post_meta($post->ID, ERE_METABOX_PREFIX . 'property_price', true);
                    if (!empty($price)) {
                        echo esc_html($price);
                    } else {
                        echo '&ndash;';
                    }
                    break;
                case 'featured':
                    $featured = get_post_meta($post->ID, ERE_METABOX_PREFIX . 'property_featured', true);
                    if ($featured == 1) {
                        echo '&#10004;';
                    } else {
                        echo '&ndash;';
                    }
                    break;
                case "author" :
                    echo '<a href="' . esc_url(add_query_arg('author', $post->post_author)) . '">' . get_the_author() . '</a>';
                    break;
                case "post_date" :
                    $post_date = date_i18n(__('M j, Y', 'essential-real-estate'), strtotime($post->post_date));
                    echo($post_date);
                    break;
                case 'ere_actions':
                    echo '<div class="actions">';
                    $admin_actions = array();
                    if (in_array($post->post_status, array('pending','expired')) && current_user_can('publish_properties', $post->ID)) {
                        $admin_actions['approve'] = array(
                            'action' => 'approve',
                            'name' => esc_html__('Approve', 'essential-real-estate'),
                            'url' => wp_nonce_url(add_query_arg('approve_listing', $post->ID), 'approve_listing')
                        );
                    }
                    if (in_array($post->post_status, array('publish', 'pending')) && current_user_can('publish_properties', $post->ID)) {
                        $admin_actions['expired'] = array(
                            'action' => 'expired',
                            'name' => esc_html__('Expire', 'essential-real-estate'),
                            'url' => wp_nonce_url(add_query_arg('expire_listing', $post->ID), 'expire_listing')
                        );
                    }
                    if ($post->post_status !== 'trash') {
                        if (current_user_can('read_property', $post->ID)) {
                            $admin_actions['view'] = array(
                                'action' => 'view',
                                'name' => esc_html__('View', 'essential-real-estate'),
                                'url' => get_permalink($post->ID)
                            );
                        }
                        if (current_user_can('edit_property', $post->ID)) {
                            $admin_actions['edit'] = array(
                                'action' => 'edit',
                                'name' => esc_html__('Edit', 'essential-real-estate'),
                                'url' => get_edit_post_link($post->ID)
                            );
                        }
                        if (current_user_can('delete_property', $post->ID)) {
                            $admin_actions['delete'] = array(
                                'action' => 'delete',
                                'name' => esc_html__('Delete', 'essential-real-estate'),
                                'url' => get_delete_post_link($post->ID)
                            );
                        }
                    }

                    $admin_actions = apply_filters('ere_admin_property_actions', $admin_actions, $post);

                    foreach ($admin_actions as $action) {
                        if (is_array($action)) {
                            printf('<a class="button button-icon tips icon-%1$s" href="%2$s" data-tip="%3$s">%4$s</a>', $action['action'], esc_url($action['url']), esc_attr($action['name']), esc_html($action['name']));
                        } else {
                            echo str_replace('class="', 'class="button ', $action);
                        }
                    }

                    echo '</div>';

                    break;
            }
        }

        /**
         * sortable_columns
         * @param $columns
         * @return mixed
         */
        public function sortable_columns($columns)
        {
            $columns['type'] = 'type';
            $columns['status'] = 'status';
            $columns['price'] = 'price';
            $columns['featured'] = 'featured';
            $columns['author'] = 'author';
            $columns['post_date'] = 'post_date';
            return $columns;
        }

        /**
         * Modify property slug
         * @param $existing_slug
         * @return string
         */
        public function modify_property_slug($existing_slug)
        {
            $property_url_slug = ere_get_option('property_url_slug');
            if ($property_url_slug) {
                return $property_url_slug;
            }
            return $existing_slug;
        }

        /**
         * Modify property type slug
         * @param $existing_slug
         * @return string
         */
        public function modify_property_type_slug($existing_slug)
        {
            $property_type_url_slug = ere_get_option('property_type_url_slug');
            if ($property_type_url_slug) {
                return $property_type_url_slug;
            }
            return $existing_slug;
        }

        /**
         * Modify property status slug
         * @param $existing_slug
         * @return string
         */
        public function modify_property_status_slug($existing_slug)
        {
            $property_status_url_slug = ere_get_option('property_status_url_slug');
            if ($property_status_url_slug) {
                return $property_status_url_slug;
            }
            return $existing_slug;
        }

        /**
         * Modify property feature slug
         * @param $existing_slug
         * @return string
         */
        public function modify_property_feature_slug($existing_slug)
        {
            $property_feature_url_slug = ere_get_option('property_feature_url_slug');
            if ($property_feature_url_slug) {
                return $property_feature_url_slug;
            }
            return $existing_slug;
        }

        /**
         * Modify property city slug
         * @param $existing_slug
         * @return string
         */
        public function modify_property_city_slug($existing_slug)
        {
            $property_city_url_slug = ere_get_option('property_city_url_slug');
            if ($property_city_url_slug) {
                return $property_city_url_slug;
            }
            return $existing_slug;
        }

        /**
         * Modify property neighborhood slug
         * @param $existing_slug
         * @return string
         */
        public function modify_property_neighborhood_slug($existing_slug)
        {
            $property_neighborhood_url_slug = ere_get_option('property_neighborhood_url_slug');
            if ($property_neighborhood_url_slug) {
                return $property_neighborhood_url_slug;
            }
            return $existing_slug;
        }

        /**
         * Modify property state slug
         * @param $existing_slug
         * @return string
         */
        public function modify_property_state_slug($existing_slug)
        {
            $property_state_url_slug = ere_get_option('property_state_url_slug');
            if ($property_state_url_slug) {
                return $property_state_url_slug;
            }
            return $existing_slug;
        }

        /**
         * Modify property lable slug
         * @param $existing_slug
         * @return string
         */
        public function modify_property_lable_slug($existing_slug)
        {
            $property_label_slug = ere_get_option('ere_property_label_slug');
            if ($property_label_slug) {
                return $property_label_slug;
            }
            return $existing_slug;
        }

        /**
         * Approve_property
         */
        public function approve_property()
        {
            if (!empty($_GET['approve_listing']) && wp_verify_nonce($_REQUEST['_wpnonce'], 'approve_listing') && current_user_can('publish_post', $_GET['approve_listing'])) {
                $post_id = absint($_GET['approve_listing']);
                $listing_data = array(
                    'ID' => $post_id,
                    'post_status' => 'publish'
                );
                wp_update_post($listing_data);

                $author_id = get_post_field('post_author', $post_id);
                $user = get_user_by('id', $author_id);
                $user_email = $user->user_email;

                $args = array(
                    'listing_title' => get_the_title($post_id),
                    'listing_url' => get_permalink($post_id)
                );
                ere_send_email($user_email, 'mail_approved_listing', $args);
                wp_redirect(remove_query_arg('approve_listing', add_query_arg('approve_listing', $post_id, admin_url('edit.php?post_type=property'))));
                exit;
            }
        }

        /**
         * Expire property
         */
        public function expire_property()
        {
            if (!empty($_GET['expire_listing']) && wp_verify_nonce($_REQUEST['_wpnonce'], 'expire_listing') && current_user_can('publish_post', $_GET['expire_listing'])) {
                $post_id = absint($_GET['expire_listing']);
                $listing_data = array(
                    'ID' => $post_id,
                    'post_status' => 'expired'
                );
                wp_update_post($listing_data);

                $author_id = get_post_field('post_author', $post_id);
                $user = get_user_by('id', $author_id);
                $user_email = $user->user_email;

                $args = array(
                    'listing_title' => get_the_title($post_id),
                    'listing_url' => get_permalink($post_id)
                );
                ere_send_email($user_email, 'mail_expired_listing', $args);

                wp_redirect(remove_query_arg('expire_listing', add_query_arg('expire_listing', $post_id, admin_url('edit.php?post_type=property'))));
                exit;
            }
        }
    }
}