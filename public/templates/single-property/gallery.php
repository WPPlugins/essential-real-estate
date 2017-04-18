<?php
global $post;
$property_gallery = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'property_images', true);
wp_enqueue_style('owl.carousel');
wp_enqueue_script('owl.carousel');
if ($property_gallery):
$property_gallery = explode( '|', $property_gallery ); ?>
<div class="property-gallery-wrap mg-bottom-60 sm-mg-bottom-40">
	<div class="single-property-image-main owl-carousel manual ere-carousel-manual">
		<?php
		$gallery_id='ere_gallery-'.rand();
		foreach ( $property_gallery as $image ):
			$image_src = ere_image_resize( $image, null, 870, 420, true );
			if ( sizeof( $image_src ) > 0 && ! empty( $image_src ) ) {
				$image_src = $image_src['url'];
				?>
				<div class="property-gallery-item ere-light-gallery">
					<img width="870" height="420"
					     src="<?php echo esc_url( $image_src ) ?>" alt="<?php the_title(); ?>"
					     title="<?php the_title(); ?>">
					<a data-thumb-src="<?php echo esc_url($image_src); ?>" data-gallery-id="<?php echo esc_attr($gallery_id); ?>"
					   data-rel="ere_light_gallery" href="<?php echo esc_url($image_src); ?>" class="zoomGallery"><i
							class="fa fa-expand"></i></a>
				</div>
			<?php } ?>
		<?php endforeach; ?>
	</div>
	<div class="single-property-image-thumb owl-carousel manual ere-carousel-manual">
		<?php
		foreach ( $property_gallery as $image ):
			$image_src = ere_image_resize( $image, null, 250, 130, true );
			$width = '250';
			$height = '130';
			if ( sizeof( $image_src ) > 0 && ! empty( $image_src ) ) {
				$image_src = $image_src['url'];?>
				<div class="property-gallery-item">
					<img width="<?php echo esc_attr( $width ) ?>"
					     height="<?php echo esc_attr( $height ) ?>"
					     src="<?php echo esc_url( $image_src ) ?>" alt="<?php the_title(); ?>"
					     title="<?php the_title(); ?>">
				</div>
			<?php } ?>
		<?php endforeach; ?>
	</div>
</div>
<?php endif; ?>