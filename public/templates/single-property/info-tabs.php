<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 17/01/2017
 * Time: 09:50 AM
 */
global $post;
$property_meta_data = get_post_custom(get_the_ID());
$property_types = get_the_terms(get_the_ID(), 'property-type');
$property_type_arr = array();
if ($property_types) {
    foreach ($property_types as $property_type) {
        $property_type_arr[] = $property_type->name;
    }
}

$property_status = get_the_terms(get_the_ID(), 'property-status');
$property_status_arr = array();
if ($property_status) {
    foreach ($property_status as $property_stt) {
        $property_status_arr[] = $property_stt->name;
    }
}

$property_features = get_the_terms(get_the_ID(), 'property-feature');

$property_label = get_the_terms(get_the_ID(), 'property-labels');
$property_label_arr = array();
if ($property_label) {
    foreach ($property_label as $label) {
        $property_label_arr[] = $label->name;
    }
}
$property_identity = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_identity']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_identity'][0] : '';
$property_video = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_video_url']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_video_url'][0] : '';
$property_video_image = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_video_image']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_video_image'][0] : '';
$property_image_360 = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'property_image_360', true);
$property_image_360 = (isset($property_image_360) && is_array($property_image_360)) ? $property_image_360['url'] : '';
$property_virtual_tour = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'property_virtual_tour', true);
$property_virtual_tour_type = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'property_virtual_tour_type', true);
if (empty($property_virtual_tour_type)) {
    $property_virtual_tour_type = '0';
}
$price = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_price']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_price'][0] : '';
$price_postfix = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_price_postfix']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_price_postfix'][0] : '';
$property_year = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_year']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_year'][0] : '';
$property_bathrooms = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_bathrooms']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_bathrooms'][0] : '0';
$property_bedrooms = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_bedrooms']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_bedrooms'][0] : '0';
$property_garage_size = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_garage_size']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_garage_size'][0] : '';
$property_size = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_size']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_size'][0] : '';
$additional_features = isset($property_meta_data[ERE_METABOX_PREFIX . 'additional_features']) ? $property_meta_data[ERE_METABOX_PREFIX . 'additional_features'][0] : '';
$measurement_units = ere_get_measurement_units();

$half_additional_features = 0;
$additional_feature_title = $additional_feature_value = null;
if ($additional_features > 0) {
    $additional_feature_title = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'additional_feature_title', true);
    $additional_feature_value = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'additional_feature_value', true);
    $half_additional_features = floor($additional_features / 2);
}
$property_garage = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_garage']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_garage'][0] : '0';
$property_land = isset($property_meta_data[ERE_METABOX_PREFIX . 'property_land']) ? $property_meta_data[ERE_METABOX_PREFIX . 'property_land'][0] : '';
?>

<div class="property-info-tabs property-tab mg-bottom-45 sm-mg-bottom-25">
    <?php $content = get_the_content(); ?>
    <ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab"
                              href="#overview"><?php esc_html_e('Overview', 'essential-real-estate'); ?></a>
        </li>
        <?php if ($property_features): ?>
            <li><a data-toggle="tab" href="#features"><?php esc_html_e('Features', 'essential-real-estate'); ?></a></li>
        <?php endif; ?>
        <?php if (!empty($property_video)) : ?>
            <li><a data-toggle="tab" href="#video"><?php esc_html_e('Video', 'essential-real-estate'); ?></a></li>
        <?php endif; ?>
        <?php
        if ((!empty($property_image_360) || !empty($property_virtual_tour)) && ($property_virtual_tour_type == '0' || $property_virtual_tour_type == '1')): ?>
            <li><a data-toggle="tab"
                   href="#virtual_tour_360"><?php esc_html_e('Virtual Tour', 'essential-real-estate'); ?></a></li>
        <?php endif; ?>
    </ul>
    <div class="tab-content">
        <div id="overview" class="tab-pane fade in active row">
            <div class="col-md-6">
                <table class="overview-table">
                    <tbody>
                    <?php if (!empty($price)): ?>
                        <tr>
                            <th><?php esc_html_e('Price', 'essential-real-estate'); ?></th>
                            <td><span><?php echo ere_get_format_money($price) ?><?php if (!empty($price_postfix)) {
                                        echo '<span>/' . $price_postfix . '</span>';
                                    } ?></span></td>
                        </tr>
                    <?php elseif (ere_get_option('empty_price_text', '') != ''): ?>
                        <tr>
                            <th><?php esc_html_e('Price', 'essential-real-estate'); ?></th>
                            <td><span><?php echo ere_get_option('empty_price_text', '') ?></span></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (count($property_type_arr) > 0): ?>
                        <tr>
                            <th><?php esc_html_e('Property Type', 'essential-real-estate'); ?></th>
                            <td><span><?php echo join(', ', $property_type_arr) ?></span></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($property_year)): ?>
                        <tr>
                            <th><?php esc_html_e('Year Built', 'essential-real-estate'); ?></th>
                            <td><span><?php echo esc_attr($property_year) ?></span></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($property_bathrooms)): ?>
                        <tr>
                            <th><?php esc_html_e('Bathrooms', 'essential-real-estate'); ?></th>
                            <td><span><?php echo esc_attr($property_bathrooms) ?></span></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($property_garage_size)): ?>
                        <tr>
                            <th><?php esc_html_e('Garage Size', 'essential-real-estate'); ?></th>
                            <td>
                                <span><?php echo sprintf("%s %s", $property_garage_size, $measurement_units); ?></span>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($property_size)): ?>
                        <tr>
                            <th><?php esc_html_e('Size', 'essential-real-estate'); ?></th>
                            <td>
                                <span><?php echo sprintf("%s %s", $property_size, $measurement_units); ?></span>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php for ($i = 0; $i < $half_additional_features; $i++) { ?>
                        <?php if (!empty($additional_feature_title[$i]) && !empty($additional_feature_value[$i])): ?>
                            <tr>
                                <th><?php echo esc_attr($additional_feature_title[$i]); ?></th>
                                <td><span><?php echo esc_attr($additional_feature_value[$i]) ?></span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6 sm-mg-top-30">
                <table class="overview-table">
                    <tbody>
                    <tr>
                        <th><?php esc_html_e('Property ID', 'essential-real-estate'); ?></th>
                        <td><span><?php
                                if (!empty($property_identity)) {
                                    echo esc_html($property_identity);
                                } else {
                                    echo get_the_ID();
                                }
                                ?></span></td>
                    </tr>
                    <?php if (count($property_status_arr) > 0): ?>
                        <tr>
                            <th><?php esc_html_e('Property status', 'essential-real-estate'); ?></th>
                            <td><span><?php echo join(', ', $property_status_arr) ?></span></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (count($property_label_arr) > 0): ?>
                        <tr>
                            <th><?php esc_html_e('Labels', 'essential-real-estate'); ?></th>
                            <td><?php if ($property_label_arr): ?>
                                    <span><?php echo join(', ', $property_label_arr) ?></span><?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($property_bedrooms)): ?>
                        <tr>
                            <th><?php esc_html_e('Bedrooms', 'essential-real-estate'); ?></th>
                            <td><span><?php echo esc_attr($property_bedrooms) ?></span></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($property_garage)): ?>
                        <tr>
                            <th><?php esc_html_e('Garages', 'essential-real-estate'); ?></th>
                            <td><span><?php echo esc_attr($property_garage) ?></span></td>
                        </tr>
                    <?php endif; ?>
                    <?php if (!empty($property_land)): ?>
                        <tr>
                            <th><?php esc_html_e('Land area', 'essential-real-estate'); ?></th>
                            <td>
							<span><?php $measurement_units = ere_get_measurement_units();
                                echo sprintf("%s %s", $property_land, $measurement_units); ?></span>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php for ($i = $half_additional_features; $i < $additional_features; $i++) { ?>
                        <?php if (!empty($additional_feature_title[$i]) && !empty($additional_feature_value[$i])): ?>
                            <tr>
                                <th><?php echo esc_attr($additional_feature_title[$i]); ?></th>
                                <td><span><?php echo esc_attr($additional_feature_value[$i]) ?></span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if ($property_features): ?>
            <div id="features" class="tab-pane fade in row">
                <?php foreach ($property_features as $features_item) {
                    echo '<div class="col-md-3 col-xs-6 col-mb-12 mg-bottom-10"><span><i class="fa fa-check-square-o"></i> ' . $features_item->name . '</span></div>';
                } ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($property_video)) :?>
            <div id="video" class="tab-pane fade">
                <div class="video<?php if (!empty($property_video_image)): ?> video-has-thumb<?php endif; ?>">
                    <div class="entry-thumb-wrap">
                        <?php if (wp_oembed_get($property_video)) : ?>
                            <?php
                            $image_src = ere_image_resize_id($property_video_image, 870, 420, true);
                            $width = '870';
                            $height = '420';
                            if (!empty($image_src)):?>
                                <div class="entry-thumbnail property-video ere-light-gallery">
                                    <img class="img-responsive" src="<?php echo esc_url($image_src); ?>"
                                         width="<?php echo esc_attr($width) ?>"
                                         height="<?php echo esc_attr($height) ?>"
                                         alt="<?php the_title_attribute(); ?>"/>
                                    <a class="ere-view-video"
                                       data-src="<?php echo esc_url($property_video); ?>"><i
                                            class="fa fa-play-circle-o"></i></a>
                                </div>
                            <?php else: ?>
                                <div class="embed-responsive embed-responsive-16by9 embed-responsive-full">
                                    <?php echo wp_oembed_get($property_video, array('wmode' => 'transparent')); ?>
                                </div>
                            <?php endif; ?>
                        <?php else : ?>
                            <div class="embed-responsive embed-responsive-16by9 embed-responsive-full">
                                <?php echo wp_kses_post($property_video); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php
        if (!empty($property_image_360) && $property_virtual_tour_type == '0') :?>
            <div id="virtual_tour_360" class="tab-pane fade">
                <iframe width="100%" height="600" scrolling="no" allowfullscreen
                        src="<?php echo ERE_PLUGIN_URL . "public/assets/packages/vr-view/index.html?image=" . esc_url($property_image_360); ?>"></iframe>
            </div>
        <?php elseif (!empty($property_virtual_tour) && $property_virtual_tour_type == '1'): ?>
            <div id="virtual_tour_360" class="tab-pane fade">
                <?php echo(!empty($property_virtual_tour) ? do_shortcode($property_virtual_tour) : '') ?>
            </div>
        <?php endif; ?>
    </div>
</div>