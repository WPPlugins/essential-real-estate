<?php
/**
 * Created by G5Theme.
 * User: trungpq
 * Date: 18/11/16
 * Time: 5:44 PM
 */
?>
<div class="property-fields-wrap">
    <div class="ere-heading-style2 mg-bottom-20 text-left property-fields-title">
        <h2><?php esc_html_e( 'Property Media', 'essential-real-estate' ); ?></h2>
    </div>
    <div class="property-fields property-media">
        <div class="media-gallery">
            <div class="row">
                <div id="property-thumbs-container">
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
