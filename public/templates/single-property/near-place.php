
<?php
/**
 * @var $property_id
 */
$map_icons_path_marker = ERE_PLUGIN_URL . 'public/assets/images/map-marker-icon.png';
$location = get_post_meta($property_id, ERE_METABOX_PREFIX . 'property_location', true);
$lat = $lng = $near_place_field = $PlaceArray = $near_place_field_type = $near_place_field_label = $near_place_field_icon = '';
if (!empty($location)) {
    list($lat, $lng) = explode(',', $location['location']);
} else {
    return;
}
$near_place_radius = ere_get_option('near_place_radius');
$near_place_rank_by = ere_get_option('near_place_rank_by');
$set_map_height = ere_get_option('set_map_height');
$near_place_distance_in = ere_get_option('near_place_distance_in');
$near_place_field = ere_get_option('near_place_field');
if ($near_place_field != "") {
    foreach ($near_place_field as $data) {
        $PlaceArray .= "'" . (isset($data['near_place_select_field_type']) ? $data['near_place_select_field_type'] : '') . "',";
        $near_place_field_type .= (isset($data['near_place_select_field_type']) ? $data['near_place_select_field_type'] : '') . ",";
        $near_place_field_label .= (isset($data['near_place_field_label']) ? $data['near_place_field_label'] : '') . ",";
        $near_place_field_icon .= (isset($data['near_place_field_icon']['url']) ? $data['near_place_field_icon']['url'] : '') . ",";
    }
}
if (empty($near_place_radius)) {
    $near_place_radius = '5000';
}
if (empty($set_map_height)) {
    $set_map_height = '475';
}
wp_enqueue_script('google-map');
?>
<div class="row">
    <div class="col-md-5 col-sm-12 col-xs-12 near-location-map" style="height:<?php echo $set_map_height?>px;">
        <div class="near-location-map" style="width:100%;height:100%;">
            <div id="googleMapNearestPlaces"
                 style="width:100%;height:100%;"></div>
        </div>
    </div>
    <div class="col-md-7 col-sm-12 col-xs-12 near-by-place-detail" id="near-by-place-detail"></div>
</div>
<script>
    (function ($) {
        "use strict";
        var G5PlusGoogleMap = {
            init: function () {
                G5PlusGoogleMap.settingMap();
            },
            settingMap: function () {
                var map, lat = "<?php echo $lat ?>",lng = "<?php echo $lng ?>",infowindow, i;
                var bounds = new google.maps.LatLngBounds();
                var map_icons_path_marker = '<?php echo $map_icons_path_marker ?>';
                var PlaceArray = [ <?php printf(esc_html__('%s', 'g5-read-estate'), $PlaceArray); ?> ];
                var PlacePlaceArray = '<?php echo esc_js($near_place_field_type); ?>'.split(',');
                var PlaceLabelArray = '<?php echo esc_js($near_place_field_label); ?>'.split(',');
                var PlaceIconArray = '<?php echo esc_js($near_place_field_icon); ?>'.split(',');
                var distance_in = '<?php echo $near_place_distance_in ?>';
                var Place_Counter = 0;
                var rank_by =  '<?php echo $near_place_rank_by ?>';
                var PlaceDetail = [];
                for (var n = 0; n < PlacePlaceArray.length; n++) {
                    PlaceDetail[PlacePlaceArray[n]] = [PlaceLabelArray[n], PlaceIconArray[n]];
                }
                function initialize() {
                    "use strict";
                    var pyrmont = new google.maps.LatLng(lat,lng);
                    infowindow = new google.maps.InfoWindow();
                    map = new google.maps.Map(document.getElementById('googleMapNearestPlaces'), {
                        center: pyrmont,
                        icon: map_icons_path_marker,
                        scrollwheel: false,
                        fullscreenControl: true

                    });
                    var marker = new google.maps.Marker({
                        position: pyrmont,
                        icon: map_icons_path_marker
                    });
                    marker.setMap(map);
                    var request = '';
                    if(rank_by == 'distance') {
                        request = {
                            location: pyrmont,
                            types: PlaceArray,
                            rankBy: google.maps.places.RankBy.DISTANCE
                        };
                    } else {
                        request = {
                            location: pyrmont,
                            radius: '<?php echo $near_place_radius ?>',
                            types: PlaceArray
                        };
                    }

                    var service = new google.maps.places.PlacesService(map);
                    service.nearbySearch(request, callback);
                }
                function callback(results, status) {
                    "use strict";
                    if (status == google.maps.places.PlacesServiceStatus.OK) {
                        for (var i = 0; i < results.length; i++) {
                            createMarker(results[i]);
                        }
                        setScroll();
                    }
                    else {
                        window.alert('No result!');
                        $('.near-by-place-detail').append('<p>No result!</p>');
                    }
                }
                function createMarker(place) {
                    "use strict";

                    var PlaceType = "";
                    jQuery.each(place.types, function (key, value) {
                        if (jQuery.inArray(value, PlaceArray) != -1) {
                            PlaceType = value;
                        }
                    });
                    if (PlaceType == "") {
                        return;
                    }
                    PlaceArray = jQuery.grep(PlaceArray, function (value) {
                        return value != PlaceType;
                    });
                    Place_Counter++;
                    var Distance = distance(place.geometry.location.lat(), place.geometry.location.lng());
                    var place_label = PlaceDetail[PlaceType][0];
                    var place_icon = PlaceDetail[PlaceType][1];

                    jQuery("#near-by-place-detail").append("<div class='near-location-info'><ul><li class='right'>" + place_label + "</li><li class='left'><span>" + Distance + " " + distance_in + "</span></li></ul><span>" + place.name + "</span></div>");
                    var marker = new google.maps.Marker({
                        map: map,
                        position: place.geometry.location,
                        icon: place_icon
                    });
                    google.maps.event.addListener(marker, 'click', function () {
                        infowindow.setContent('<strong>'+place_label+'</strong>' +'</br>'+place.name);
                        infowindow.open(map, this);
                    });
                    bounds.extend(marker.position);
                    //now fit the map to the newly inclusive bounds
                    map.fitBounds(bounds);
                }
                google.maps.event.addDomListener(window, 'load', initialize);
                function distance(latitude, longitude) {
                    var lat1 = lat;
                    var lng1 = lng;
                    var lat2 = latitude;
                    var lng2 = longitude;
                    var radlat1 = Math.PI * lat1 / 180;
                    var radlat2 = Math.PI * lat2 / 180;
                    var theta = lng1 - lng2;
                    var radtheta = Math.PI * theta / 180;
                    var dist = Math.sin(radlat1) * Math.sin(radlat2) + Math.cos(radlat1) * Math.cos(radlat2) * Math.cos(radtheta);
                    dist = Math.acos(dist);
                    dist = dist * 180 / Math.PI;
                    dist = dist * 60 * 1.1515;
                    if (distance_in == "km") {
                        dist = dist * 1.609344;
                    } else {
                        dist = dist * 1.609344 * 1000;
                    }
                    return Math.round(dist * 100) / 100;
                }
                function setScroll() {
                    var $this = $('#near-by-place-detail');
                    var map_height = $('#googleMapNearestPlaces');
                    var height = $this.height();
                    if (height >= map_height.height()) {
                        $this.css('position', 'relative');
                        $this.css('max-height', +map_height.height());
                        $this.css('overflow-y', 'scroll');
                        $this.css('overflow-x', 'hidden');
                        $this.perfectScrollbar({
                            wheelSpeed: 0.5,
                            suppressScrollX: true
                        });
                    }
                }
            }
        };
        $(document).ready(G5PlusGoogleMap.init);
    })
    (jQuery);
</script>
