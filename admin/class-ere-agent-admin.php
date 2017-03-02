<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
if (!class_exists('ERE_Agent_Admin')) {
    /**
     * Class ERE_Agent_Admin
     */
    class ERE_Agent_Admin
    {
        /**
         * Register custom columns
         * @param $columns
         * @return array
         */
        public function register_custom_column_titles($columns)
        {
            $columns['cb'] = "<input type=\"checkbox\" />";
            $columns['title'] = esc_html__('Name', 'essential-real-estate');
            $columns['thumb'] = esc_html__('Picture', 'essential-real-estate');
            $columns['email'] =esc_html__('Email', 'essential-real-estate');
            $columns['mobile'] =  esc_html__('Mobile', 'essential-real-estate');
            $columns['agencies'] =esc_html__('Agencies', 'essential-real-estate');
            $columns['ere_actions'] = esc_html__('Action', 'essential-real-estate');
            return $columns;
        }

        /**
         * Display custom column for agents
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
                case 'email':
                    $email = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'agent_email', true);

                    if (!empty($email)) {
                        echo esc_attr($email);
                    } else {
                        echo '&ndash;';
                    }
                    break;
                case 'mobile':
                    $phone = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'agent_mobile_number', true);

                    if (!empty($phone)) {
                        echo esc_attr($phone);
                    } else {
                        echo '&ndash;';
                    }
                    break;
                case 'agencies':
                    $cate = ere_admin_taxonomy_terms($post->ID, 'agencies', 'agent');
                    $allowed_html = array(
                        'a' => array(
                            'href' => array(),
                            'title' => array(),
                            'target' => array()
                        )
                    );
                    if (!empty($cate)) {
                        echo wp_kses($cate, $allowed_html);
                    } else {
                        echo '&ndash;';
                    }
                    break;
                case 'ere_actions':
                    echo '<div class="actions">';
                    $admin_actions = array();

                    if (in_array($post->post_status, array('pending')) && current_user_can('publish_agents', $post->ID)) {
                        $admin_actions['approve'] = array(
                            'action' => 'approve',
                            'name' => esc_html__('Approve', 'essential-real-estate'),
                            'url' => wp_nonce_url(add_query_arg('approve_agent', $post->ID), 'approve_agent')
                        );
                    }
                    if ($post->post_status !== 'trash') {
                        if (current_user_can('read_agent', $post->ID)) {
                            $admin_actions['view'] = array(
                                'action' => 'view',
                                'name' => esc_html__('View', 'essential-real-estate'),
                                'url' => get_permalink($post->ID)
                            );
                        }
                        if (current_user_can('edit_agent', $post->ID)) {
                            $admin_actions['edit'] = array(
                                'action' => 'edit',
                                'name' => esc_html__('Edit', 'essential-real-estate'),
                                'url' => get_edit_post_link($post->ID)
                            );
                        }
                        if (current_user_can('delete_agent', $post->ID)) {
                            $admin_actions['delete'] = array(
                                'action' => 'delete',
                                'name' => esc_html__('Delete', 'essential-real-estate'),
                                'url' => get_delete_post_link($post->ID)
                            );
                        }
                    }

                    $admin_actions = apply_filters('ere_admin_agent_actions', $admin_actions, $post);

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
         * Modify agent slug
         * @param $existing_slug
         * @return string
         */
        public function modify_agent_slug($existing_slug)
        {
            $agent_url_slug = ere_get_option('agent_url_slug');
            if ($agent_url_slug) {
                return $agent_url_slug;
            }
            return $existing_slug;
        }

        /**
         * @param $existing_slug
         * @return string
         */
        public function modify_agencies_slug($existing_slug)
        {
            $agencies_url_slug = ere_get_option('agencies_url_slug');
            if ($agencies_url_slug) {
                return $agencies_url_slug;
            }
            return $existing_slug;
        }
        /**
         * Save agent meta
         * @param $post_id
         * @param $post
         */
        public function save_agent_meta($post_id, $post)
        {
            if (!is_object($post) || !isset($post->post_type)) {
                return;
            }
            if ('agent' != $post->post_type) {
                return;
            }
            if (!isset($_POST[ERE_METABOX_PREFIX . 'agent_email'])) {
                return;
            }
            $user_as_agent = ere_get_option('user_as_agent', 1);
            if ($user_as_agent) {
                $allowed_html = array();
                $user_id = get_post_meta($post_id, ERE_METABOX_PREFIX . 'agent_user_id', true);
                $agent_description = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_description'], $allowed_html);
                $agent_position = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_position'], $allowed_html);
                $agent_email = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_email'], $allowed_html);
                $agent_mobile_number = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_mobile_number'], $allowed_html);
                $agent_fax_number = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_fax_number'], $allowed_html);
                $agent_company = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_company'], $allowed_html);
                $agent_office_number = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_office_number'], $allowed_html);
                $agent_office_address = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_office_address'], $allowed_html);
                $agent_facebook_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_facebook_url'], $allowed_html);
                $agent_twitter_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_twitter_url'], $allowed_html);
                $agent_googleplus_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_googleplus_url'], $allowed_html);
                $agent_linkedin_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_linkedin_url'], $allowed_html);
                $agent_pinterest_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_pinterest_url'], $allowed_html);
                $agent_instagram_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_instagram_url'], $allowed_html);
                $agent_skype = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_skype'], $allowed_html);
                $agent_youtube_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_youtube_url'], $allowed_html);
                $agent_vimeo_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_vimeo_url'], $allowed_html);
                $agent_website_url = wp_kses($_POST[ERE_METABOX_PREFIX . 'agent_website_url'], $allowed_html);

                $image_id = get_post_thumbnail_id($post_id);
                $full_img = wp_get_attachment_image_src($image_id, 'full');

                update_user_meta($user_id, 'aim', '/' . $full_img[0] . '/');
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_position', $agent_position);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_company', $agent_company);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_office_number', $agent_office_number);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_fax_number', $agent_fax_number);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_mobile_number', $agent_mobile_number);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_skype', $agent_skype);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_office_address', $agent_office_address);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_custom_picture', $full_img[0]);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_facebook_url', $agent_facebook_url);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_twitter_url', $agent_twitter_url);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_linkedin_url', $agent_linkedin_url);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_vimeo_url', $agent_vimeo_url);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_googleplus_url', $agent_googleplus_url);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_youtube_url', $agent_youtube_url);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_pinterest_url', $agent_pinterest_url);
                update_user_meta($user_id, ERE_METABOX_PREFIX . 'author_instagram_url', $agent_instagram_url);
                if (!empty($agent_description)) {
                    $args = array(
                        'ID' => $user_id,
                        'description' => $agent_description
                    );
                    wp_update_user($args);
                }
                if (!empty($agent_website_url)) {
                    $args = array(
                        'ID' => $user_id,
                        'user_url' => $agent_website_url
                    );
                    wp_update_user($args);
                }
                if (!email_exists($agent_email)) {
                    $args = array(
                        'ID' => $user_id,
                        'user_email' => $agent_email
                    );
                    wp_update_user($args);
                }
            }
        }

        /**
         * Approve Agent
         */
        public function approve_agent()
        {
            if (!empty($_GET['approve_agent']) && wp_verify_nonce($_REQUEST['_wpnonce'], 'approve_agent') && current_user_can('publish_post', $_GET['approve_agent'])) {
                $post_id = absint($_GET['approve_agent']);
                $listing_data = array(
                    'ID' => $post_id,
                    'post_status' => 'publish'
                );
                wp_update_post($listing_data);

                $author_id = get_post_field('post_author', $post_id);
                $user = get_user_by('id', $author_id);
                $user_email = $user->user_email;

                $args = array(
                    'agent_name' => get_the_title($post_id),
                    'agent_url' => get_permalink($post_id)
                );
                ere_send_email($user_email, 'mail_approved_agent', $args);
                wp_redirect(remove_query_arg('approve_agent', add_query_arg('approve_agent', $post_id, admin_url('edit.php?post_type=agent'))));
                exit;
            }
        }
    }
}