<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
if (!class_exists('ERE_Trans_Log_Admin')) {
    /**
     * Class ERE_Trans_Log_Admin
     */
    class ERE_Trans_Log_Admin
    {
        /**
         * Register custom columns
         * @param $columns
         * @return array
         */
        public function register_custom_column_titles($columns)
        {
            $columns['cb'] = "<input type=\"checkbox\" />";
            $columns['title'] = esc_html__('Log', 'essential-real-estate');
            $columns['trans_log_payment_method'] = esc_html__('Payment Method', 'essential-real-estate');
            $columns['trans_log_payment_type'] =esc_html__('Payment Type', 'essential-real-estate');
            $columns['trans_log_price'] =  esc_html__('Money', 'essential-real-estate');
            $columns['trans_log_user_id'] =esc_html__('Buyer', 'essential-real-estate');
            $columns['trans_log_status'] = esc_html__('Status', 'essential-real-estate');
            $columns['date'] = esc_html__('Date', 'essential-real-estate');
            return $columns;
        }

        /**
         * sortable_columns
         * @param $columns
         * @return mixed
         */
        public function sortable_columns($columns)
        {
            $columns['title'] = 'title';
            $columns['trans_log_payment_method'] = 'trans_log_payment_method';
            $columns['trans_log_payment_type'] = 'trans_log_payment_type';
            $columns['trans_log_price'] = 'trans_log_price';
            $columns['trans_log_user_id'] = 'trans_log_user_id';
            $columns['trans_log_status'] = 'trans_log_status';
            $columns['date'] = 'date';
            return $columns;
        }

        /**
         * Display custom column for trans_log
         * @param $column
         */
        public function display_custom_column($column)
        {
            global $post;
            $trans_log_meta = get_post_meta($post->ID, ERE_METABOX_PREFIX . 'trans_log_meta', true);
            switch ($column) {
                case 'trans_log_payment_method':
                    echo ERE_Invoice::get_invoice_payment_method($trans_log_meta['trans_log_payment_method']);
                    break;
                case 'trans_log_payment_type':
                    echo ERE_Invoice::get_invoice_payment_type($trans_log_meta['trans_log_payment_type']);
                    break;
                case 'trans_log_price':
                    echo esc_attr($trans_log_meta['trans_log_item_price']);
                    break;
                case 'trans_log_user_id':
                    $user_info = get_userdata($trans_log_meta['trans_log_user_id']);
                    echo esc_attr($user_info->display_name);
                    break;
                case 'trans_log_status':
                    $trans_log_status = get_post_meta($post->ID, ERE_METABOX_PREFIX . 'trans_log_status', true);
                    if ($trans_log_status == 1) {
                        echo '<span class="ere-label-red">' . __('Succeeded', 'essential-real-estate') . '</span>';
                    } else {
                        echo '<span class="ere-label-blue">' . __('Failed', 'essential-real-estate') . '</span>';
                    }
                    break;
            }
        }
        /**
         * Modify trans_log slug
         * @param $existing_slug
         * @return string
         */
        public function modify_trans_log_slug($existing_slug)
        {
            $trans_log_url_slug = ere_get_option('trans_log_url_slug');
            if ($trans_log_url_slug) {
                return $trans_log_url_slug;
            }
            return $existing_slug;
        }
    }
}