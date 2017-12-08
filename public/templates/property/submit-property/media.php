<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 18/11/16
 * Time: 5:44 PM
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}
global $hide_property_fields;
?>
<div class="property-fields-wrap">
    <div class="ere-heading-style2 mg-bottom-20 text-left property-fields-title">
        <h2><?php esc_html_e( 'Property Images and Video', 'essential-real-estate' ); ?></h2>
    </div>
    <div class="property-fields property-media">
        <div class="media-gallery">
            <div class="row">
                <div id="property-thumbs-container">
                </div>
            </div>
        </div>
        <div id="ere-gallery-plupload-container" class="media-drag-drop mg-bottom-20">
            <h4>
                <i class="fa fa-cloud-upload"></i> <?php esc_html_e('Drag and drop images here', 'essential-real-estate'); ?>
            </h4>
            <h4><?php esc_html_e('or', 'essential-real-estate'); ?></h4>
            <button type="button" id="ere_select_gallery_images"
               class="btn btn-primary"><?php esc_html_e('Select Images', 'essential-real-estate'); ?></button>
        </div>
        <div id="ere-gallery-errors-log"></div>
        <div class="row">
            <?php if (!in_array("property_video_url", $hide_property_fields)): ?>
            <div class="property-video-url mg-bottom-20 col-sm-6">
                <label for="property_video_url"><?php esc_html_e('Video URL', 'essential-real-estate'); ?></label>
                <input type="text" class="form-control" name="property_video_url" id="property_video_url"
                       placeholder="<?php esc_html_e('YouTube, Vimeo, SWF File, MOV File', 'essential-real-estate'); ?>">
            </div>
            <?php endif; ?>
            <?php if (!in_array("property_image_360", $hide_property_fields)) : ?>
            <div class="property-image-360 mg-bottom-20 col-sm-6">
                <label for="image_360_url"><?php esc_html_e('Image 360', 'essential-real-estate'); ?></label>
                <div id="ere-image-360-plupload-container" class="file-upload-block">
                    <input
                        name="property_image_360_url"
                        type="text"
                        id="image_360_url"
                        class="ere_image_360_url form-control" value="">
                    <button type="button" id="ere_select_images_360" style="position: absolute" title="<?php esc_html_e('Choose image','essential-real-estate') ?>" class="ere_image360"><i class="fa fa-file-image-o"></i></button>
                    <input type="hidden" class="ere_image_360_id"
                           name="property_image_360_id"
                           value="" id="ere_image_360_id"/>
                </div>
                <div id="ere-image-360-errors-log"></div>
                <div id="ere-property-image-360-view" data-plugin-url="<?php echo ERE_PLUGIN_URL; ?>">
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
