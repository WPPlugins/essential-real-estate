<?php
/**
 * @var $property_id
 */
$title = get_the_title($property_id);
$location = get_post_meta($property_id, ERE_METABOX_PREFIX . 'property_location', true);
$lat = $lng = '';
if (!empty($location)) {
	list($lat, $lng) = explode(',', $location['location']);
} else {
	return;
}
$map_icons_path_marker = ERE_PLUGIN_URL . 'public/assets/images/map-marker-icon.png';
$default_marker=ere_get_option('marker_icon','');
if($default_marker!='')
{
	$map_icons_path_marker=$default_marker['url'];
}
wp_enqueue_script('google-map');
$map_id = 'map-' . uniqid();
?>
<div class="ere-google-map-directions">
	<div id="<?php echo $map_id ?>" class="ere-google-map-direction">
	</div>
	<div class="ere-directions">
		<input id="directions-input" class="controls" type="text"
			   placeholder="Enter a location">
		<button type="button" id="get-direction"><?php esc_html_e('Get Directions', 'essential-real-estate'); ?></button>
		<p id="total"></p>
	</div>

</div>
<script>
	jQuery(document).ready(function () {
		var bounds = new google.maps.LatLngBounds();
		var w = Math.max(document.documentElement.clientWidth, window.innerWidth || 0);
		var isDraggable = w > 1024 ? true : false;
		var mapOptions = {
			mapTypeId: 'roadmap',
			draggable: isDraggable,
			scrollwheel: false,
			zoom: 15
		};
		var map = new google.maps.Map(document.getElementById("<?php echo $map_id ?>"), mapOptions);

		var infoWindow = new google.maps.InfoWindow(), marker, i;
		var property_position = new google.maps.LatLng(<?php echo esc_html($lat) ?>, <?php echo esc_html($lng) ?>);
		bounds.extend(property_position);
		marker = new google.maps.Marker({
			position: property_position,
			map: map,
			title: '<?php echo esc_html($title) ?>',
			animation: google.maps.Animation.DROP,
			icon: '<?php echo esc_html($map_icons_path_marker) ?>'
		});
		google.maps.event.addListener(marker, 'click', (function (marker) {
			return function () {
				infoWindow.setContent('<h6>' + '<?php echo esc_html($title) ?>' + '</h6>');
				infoWindow.open(map, marker);
			}
		})(marker));
		map.fitBounds(bounds);
		var boundsListener = google.maps.event.addListener((map), 'bounds_changed', function (event) {
			this.setZoom(map.getZoom() - 1);
			if (this.getZoom() > 15) {
				this.setZoom(15);
			}
			google.maps.event.removeListener(boundsListener);
		});

		var directionsService = new google.maps.DirectionsService;
		var directionsDisplay = new google.maps.DirectionsRenderer;
		directionsDisplay.setMap(map);

		directionsDisplay.addListener('directions_changed', function () {
			ereGetTotalDistance(directionsDisplay.getDirections());
		});

		var ere_get_directions = function () {
			ereDisplayRoute(directionsService, directionsDisplay, marker);
		};

		document.getElementById('get-direction').addEventListener('click', ere_get_directions);

		var autocomplete = new google.maps.places.Autocomplete(document.getElementById('directions-input'));
		autocomplete.bindTo('bounds', map);

		function ereDisplayRoute(directionsService, directionsDisplay, marker) {
			directionsService.route({
				origin: property_position,
				destination: document.getElementById('directions-input').value,
				travelMode: 'DRIVING'
			}, function (response, status) {
				if (status === google.maps.DirectionsStatus.OK) {
					marker.setVisible(false);
					directionsDisplay.setDirections(response);
				} else {
					//window.alert('Could not display directions due to: ' + status);
				}
			});
		}

		function ereGetTotalDistance(result) {
			var total = 0;
			var myroute = result.routes[0];
			for (var i = 0; i < myroute.legs.length; i++) {
				total += myroute.legs[i].distance.value;
			}
			total = total / 1000;
			total=total.toLocaleString().replace(/[^\d.]/ig, "<?php echo ere_get_option('decimal_separator', '.'); ?>");
			document.getElementById('total').innerHTML = 'Total Distance: ' + total + ' km';
		}
	});
</script>