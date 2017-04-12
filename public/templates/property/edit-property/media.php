<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 18/11/16
 * Time: 5:44 PM
 */
global $property_data;
?>
<div class="property-fields-wrap">
    <h3 class="property-fields-title"><?php esc_html_e('Property media', 'essential-real-estate'); ?></h3>
    <div class="property-fields property-media">
        <div class="media-gallery">
            <div class="row">
                <div id="property-thumbs-container">
                    <?php
                    $property_img_arg = get_post_meta( $property_data->ID,ERE_METABOX_PREFIX. 'property_images', false );
                    $property_img=(isset($property_img_arg) && is_array($property_img_arg) && count( $property_img_arg ) > 0)? $property_img_arg[0]: '';
                    $property_images = explode('|', $property_img);
                    $featured_image_id = get_post_thumbnail_id( $property_data->ID );
                    if($featured_image_id) {
                        $property_images[] = $featured_image_id;
                    }
                    $property_images = array_unique($property_images);
                    if( !empty($property_images[0])) {
                        foreach ($property_images as $prop_image_id) {

                            $is_featured_image = ($featured_image_id == $prop_image_id);
                            $featured_icon = ($is_featured_image) ? 'fa-star' : 'fa-star-o';
                            echo '<div class="col-sm-2 property-thumb">';
                            echo '<figure class="gallery-thumb">';
                            echo wp_get_attachment_image($prop_image_id, 'thumbnail');
                            echo '<div class="gallery-item-actions">';
                            echo '<a class="icon icon-delete" data-property-id="' . intval($property_data->ID) . '" data-attachment-id="' . intval($prop_image_id) . '" href="javascript:;">';
                            echo '<i class="fa fa-trash-o"></i>';
                            echo '</a>';
                            echo '<a class="icon icon-fav icon-featured" data-property-id="' . intval($property_data->ID) . '" data-attachment-id="' . intval($prop_image_id) . '" href="javascript:;">';
                            echo '<i class="fa ' . esc_attr($featured_icon) . '"></i>';
                            echo '</a>';
                            echo '<input type="hidden" class="property_image_ids" name="property_image_ids[]" value="' . intval($prop_image_id) . '">';
                            echo '<span style="display: none;" class="icon icon-loader">';
                            echo '<i class="fa fa-spinner fa-spin"></i>';
                            echo '</span>';
                            echo '</div>';
                            if ($is_featured_image) {
                                echo '<input type="hidden" class="featured_image_id" name="featured_image_id" value="' . intval($prop_image_id) . '">';
                            }
                            echo '</figure>';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
        <div id="drag-and-drop" class="media-drag-drop">
            <h4>
                <i class="fa fa-cloud-upload"></i> <?php esc_html_e('Drag and drop images here', 'essential-real-estate'); ?>
            </h4>
            <h4><?php esc_html_e('or', 'essential-real-estate'); ?></h4>
            <a id="select-images" href="javascript:;"
               class="btn btn-primary"><?php esc_html_e('Select Images', 'essential-real-estate'); ?></a>
        </div>
        <div id="plupload-container"></div>
        <div id="errors-log"></div>
    </div>
</div>