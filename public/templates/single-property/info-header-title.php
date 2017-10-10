<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
global $post;
$property_meta_data = get_post_custom( get_the_ID() );
$property_title = get_the_title();
$property_price              = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price' ][0] : '';
$property_price_short              = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_short' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_short' ][0] : '';
$property_price_unit             = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_unit' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_unit' ][0] : '';

$property_price_prefix      = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_prefix' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_prefix' ][0] : '';
$property_price_postfix      = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_postfix' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_price_postfix' ][0] : '';
$property_address   = isset( $property_meta_data[ ERE_METABOX_PREFIX . 'property_address' ] ) ? $property_meta_data[ ERE_METABOX_PREFIX . 'property_address' ][0] : '';
$property_status    = get_the_terms( get_the_ID(), 'property-status' );
?>

<div class="property-main-info">
	<div class="property-heading">
		<?php if ( ! empty( $property_title ) ): ?>
			<h4><?php the_title(); ?></h4>
		<?php endif; ?>
		<div class="property-info-block-inline">
			<div>
				<?php if (!empty( $property_price ) ): ?>
					<span class="property-price">
						<?php if(!empty( $property_price_prefix )) {echo '<span class="property-price-prefix fs-14 accent-color">'.$property_price_prefix.' </span>';} ?>
						<?php
							echo ere_get_format_money( $property_price_short,$property_price_unit );
						?>
						<?php if(!empty( $property_price_postfix )) {echo '<span class="property-price-postfix fs-14 accent-color"> / '.$property_price_postfix.'</span>';} ?>
					</span>
				<?php elseif (ere_get_option( 'empty_price_text', '' )!='' ): ?>
					<span class="property-price"><?php echo ere_get_option( 'empty_price_text', '' ) ?></span>
				<?php endif; ?>
				<?php
				$property_status = get_the_terms( get_the_ID(), 'property-status' );
				if ( $property_status ) : ?>
					<div class="property-status">
						<?php foreach ( $property_status as $status ) : ?>
							<span><?php echo esc_attr( $status->name ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $property_address ) ):
				$property_location = get_post_meta(get_the_ID(), ERE_METABOX_PREFIX . 'property_location', true);
				if($property_location)
				{
					$google_map_address_url = "http://maps.google.com/?q=" . $property_location['address'];
				}
				else
				{
					$google_map_address_url = "http://maps.google.com/?q=" . $property_address;
				}
				?>
				<div class="property-location" title="<?php echo esc_attr( $property_address ) ?>">
					<i class="fa fa-map-marker accent-color"></i>
					<a target="_blank"
					   href="<?php echo esc_url($google_map_address_url); ?>"><span><?php echo esc_attr($property_address) ?></span></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>