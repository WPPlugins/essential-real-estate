<?php
/**
 * Created by G5Theme.
 * User: ThangLK
 * Date: 21/12/2016
 * Time: 11:00 AM
 */

$number = (!empty($instance['number'])) ? absint($instance['number']) : 3;
if (!$number)
    $number = 3;

$args = array(
    'post_type' => 'property',
    'ignore_sticky_posts' => true,
    'posts_per_page' => $number,
    'orderby' => 'date',
    'order' => 'DESC',
    'post_status' => 'publish',
);

$data = new WP_Query($args);

$min_suffix = ere_get_option('enable_min_css', 0) == 1 ? '.min' : '';
wp_print_styles( ERE_PLUGIN_PREFIX . 'recent-properties');
wp_print_styles( ERE_PLUGIN_PREFIX . 'property');

?>
    <div class="list-recent-properties">
        <?php if ($data->have_posts()):
            while ($data->have_posts()): $data->the_post();
                $attach_id = get_post_thumbnail_id();
                $image_src = ere_image_resize($attach_id, null, 370, 180, true);
                if (sizeof($image_src) > 0 && !empty($image_src)) {
                    $image_src = $image_src['url'];
                }

                $property_link = get_the_permalink();
                $property_label = get_the_terms(get_the_ID(), 'property-labels');
                $price = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'property_price', true);
                $property_address = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'property_address', true);

                ?>
                <div class="property-item">
                    <div class="property-inner">
                        <?php if (!empty($image_src)): ?>
                        <div class="property-avatar">
                            <a href="<?php echo esc_url($property_link); ?>" title="<?php the_title(); ?>"></a>
                            <img width="370" height="180"
                                 src="<?php echo esc_url($image_src) ?>" alt="<?php the_title(); ?>"
                                 title="<?php the_title(); ?>">

                            <div class="property-action block-center">
                                <div class="block-center-inner">
                                    <?php echo ere_get_template_html('global/social-share.php'); ?>
                                    <?php echo ere_get_template_html('property/favorite.php', array('property_id' => get_the_ID())); ?>
                                    <?php if (ere_get_option('enable_compare_properties', '1') == '1'): ?>
                                        <a class="compare-property" href="javascript:;"
                                           data-property-id="<?php the_ID() ?>" data-toggle="tooltip"
                                           title="<?php esc_html_e('Compare', 'essential-real-estate') ?>">
                                            <i class="fa fa-plus"></i>
                                        </a>
                                    <?php endif;?>
                                </div>
                            </div>
                            <?php if ($property_label): ?>
                                <div class="property-labels">
                                    <?php foreach ($property_label as $label_item): ?>
                                        <p class="label-item"><span><?php echo esc_attr($label_item->name) ?></span></p>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <div class="property-item-content">
                            <?php if (!empty(get_the_title())): ?>
                                <h4 class="property-title fs-18"><a href="<?php echo esc_url($property_link); ?>"
                                                                    title="<?php the_title(); ?>"><?php the_title() ?></a>
                                </h4>
                            <?php endif; ?>
                            <div class="property-element-inline">
                                <?php if (!empty($price)): ?>
                                    <div class="property-price">
                                        <span><?php echo ere_get_format_money($price) ?></span>
                                    </div>
                                <?php elseif (!empty( ere_get_option( 'empty_price_text', '' ) )): ?>
                                    <div class="property-price">
                                        <span><?php echo ere_get_option( 'empty_price_text', '' ) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($property_address)): ?>
                                    <div class="property-position">
                                        <p title="<?php echo esc_attr($property_address) ?>">
                                            <i class="fa fa-map-marker accent-color"></i>
                                            <span><?php echo esc_attr($property_address) ?></span>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            endwhile;
        else: ?>
            <div class="item-not-found"><?php esc_html_e('No item found', 'essential-real-estate'); ?></div>
        <?php endif; ?>
    </div>
<?php
wp_reset_postdata();