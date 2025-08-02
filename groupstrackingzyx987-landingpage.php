<?php
/**
 * Description: landing page for the groups tracking
 * PHP version: 5.5 or higher
 *
 * @category Groups_Tracking
 * @package  Groups_Tracking
 * @author   Mingtao Li <mingtl2010@gmail.com>
 * @license  All rights reserved.
 * @link     https://www.mingsitservices.com
 *
 * @ini_set( 'display_errors','On' );
 * ini_set( 'display_startup_errors', 1 );
 * error_reporting( E_ALL );
 */

$current_user2 = wp_get_current_user();
if ( null === $current_user2 || null === $current_user2->data->ID || intval( $current_user2->data->ID ) <= 0 ) {
	$protocol = is_ssl() ? 'https://' : 'http://';
	$admin_login_url = site_url() . '/wp-login.php';
	wp_safe_redirect( $admin_login_url, 302 );
	exit();
}
global $wpdb;
$is_secure = is_ssl() ? true : false;
if ( ! $is_secure ) {
	?>
	<div class="nohttps" style="color:#ff0000;background-color:#000000;"><p style="font-size:24px;"><strong>
	<?php
		esc_html_e( 'Bad news. Your website is not using HTTPS. So this plugin can NOT be used for your website.' );
	?>
	</strong></p></div>
	<?php
	exit;
}

if ( isset( $_GET['id'] ) ) {
	// make sure the user id and the group id is in the _group_user_seeuser table.
	$usergroups = groupstrackingzyx987_get_groups_for_current_user( true );
	$id_temp = isset( $_GET['id'] ) ? sanitize_text_field( wp_strip_all_tags( wp_unslash( $_GET['id'] ) ) ) : '-99';
	$the_id = intval( $id_temp );
	$allowed = false;
	foreach ( $usergroups as $group ) {
		if ( intval( $group['id'] ) == $the_id && 1 === intval( $group['status'] ) ) {
			$allowed = true;
			break;
		}
	}

	if ( $the_id <= 0 || ( ! $allowed ) ) {
		?>
		<div class="wronggroupid" style="color:#ff0000;background-color:#000000;"><p style="font-size:24px;"><strong>
		<?php
			esc_html_e( 'You are not authorized to access this group. Please contact admin to access this group.' );
		?>
		</strong></p></div>
		<?php
		exit;
	}
}

if ( function_exists( 'mysqli_connect' ) && ! $wpdb->use_mysqli ) {
	?>
	<div class="nomysqli" style="color:#ff0000;background-color:#000000;"><p style="font-size:24px;"><strong>
	<?php
		esc_html_e( 'Bad news. Mysqli is NOT used in your WordPress. So this plugin can NOT be used for your website.' );
	?>
	</strong></p></div>
	<?php
	exit;
} else if ( ! function_exists( 'mysqli_connect' ) && ! $wpdb->use_mysqli ) {
	?>
	<div class="nomysqli" style="color:#ff0000;background-color:#000000;"><p style="font-size:24px;"><strong>
	<?php
		esc_html_e( 'Bad news. Mysqli does NOT exist in your WordPress. So this plugin can NOT be used for your website.' );
	?>
	</strong></p></div>
	<?php
	exit;
}

session_start();
if ( session_id() == '' || ! isset( $_SESSION ) ) {
	setcookie( session_name(), session_id(), 0, '/', '', true, true );
	$_COOKIE[ session_name() ] = session_id();
	$_SESSION = array();
} else {
	setcookie( session_name(), session_id(), 0, '/', '', true, true );
	$_COOKIE[ session_name() ] = session_id();
}

$table_name_prefix = 'wp_groupstrackingzyx987';
$table_name = $table_name_prefix . '_users';
if ( null === $current_user2 || null === $current_user2->data->ID || intval( $current_user2->data->ID ) <= 0 ) {
	?>
	<div class="nouser" style="color:#ff0000;background-color:#000000;"><p style="font-size:24px;"><strong>
	<?php
		esc_html_e( 'Please log in to use this page.' );
	?>
	</strong></p></div>
	<?php
	exit;
}

$mysql  = "SELECT * from $table_name WHERE status = 1 AND userid = ?";
$stmt   = $wpdb->dbh->prepare( $mysql );
$userid = intval( $current_user2->data->ID );
$stmt->bind_param( 'i', $userid );
$stmt->execute();
$myresult   = $stmt->get_result();
$visit_user = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
$stmt->close();

if ( count( $visit_user ) === 0 ) {
	?>
	<div class="nouser" style="color:#ff0000;background-color:#000000;"><p style="font-size:24px;"><strong>
	<?php
		esc_html_e( 'Please ask admin to give you access to this page.' );
	?>
	</strong></p></div>
	<?php
	exit;
}

$settings = array();
$settings_temp = groupstrackingzyx987_get_all_settings( true );
$settings_temp_length = count( $settings_temp );
for ( $i = 0; $i < $settings_temp_length; $i++ ) {
	if ( ( $settings_temp[ $i ] )->name === 'MAPTILER_API_KEY' ) {
		$settings['MAPTILER_API_KEY'] = ( $settings_temp[ $i ] )->value;
	} elseif ( ( $settings_temp[ $i ] )->name === 'CLUSTER_MAX_ZOOM' ) {
		$settings['CLUSTER_MAX_ZOOM'] = ( $settings_temp[ $i ] )->value;
	} elseif ( ( $settings_temp[ $i ] )->name === 'REFRESH_MAP_FREQUENCY_MILLISECONDS' ) {
		$settings['REFRESH_MAP_FREQUENCY_MILLISECONDS'] = ( $settings_temp[ $i ] )->value;
	} elseif ( ( $settings_temp[ $i ] )->name === 'FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE' ) {
		$settings['FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE'] = ( $settings_temp[ $i ] )->value;
	} elseif ( ( $settings_temp[ $i ] )->name === 'FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE' ) {
		$settings['FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE'] = ( $settings_temp[ $i ] )->value;
	} elseif ( ( $settings_temp[ $i ] )->name === 'LANDING_PAGE_WELCOME_TEXT' ) {
		$settings['LANDING_PAGE_WELCOME_TEXT'] = ( $settings_temp[ $i ] )->value;
	}
}

wp_enqueue_script( 'jquery' );
wp_enqueue_script( 'jquery-ui-dialog' );
wp_enqueue_style( 'wp-jquery-ui-dialog' );

wp_enqueue_script( 'jquery-ui-core2', includes_url() . 'js/jquery/ui/core.min.js' );
wp_enqueue_script( 'jquery-ui-widget2', includes_url() . 'js/jquery/ui/widget.min.js' );
wp_enqueue_script( 'jquery-ui-mouse2', includes_url() . 'js/jquery/ui/mouse.min.js' );

wp_enqueue_script( 'custom-script-groupstracking', plugins_url( 'js/groupstracking.js', __FILE__ ) );
wp_enqueue_script( 'maplibre-gl-js', 'https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js' );


/**
 * Add jQuery UI, fontawesome and groupstracking CSS files
 *
 * @param array $mysettings Settings.
 *
 * @return void
 * @since  1.0
 */
function high_priority_style( $mysettings ) {
	wp_enqueue_style( 'jquery-ui2', plugins_url( 'css/jquery-ui.css', __FILE__ ) );
	wp_enqueue_style( 'groupstracking', plugins_url( 'css/groupstracking.css?v=' . gmdate( 'Ymd' ), __FILE__ ) );
	wp_enqueue_style( 'fontawesome', plugins_url( 'fontawesome/css/all.min.css?v=' . gmdate( 'Ymd' ), __FILE__ ) );
	wp_enqueue_style( 'maplibre-gl-css', 'https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css' );
}
add_action(
	'wp_enqueue_scripts',
	function () use ( $settings ) {
		high_priority_style( $settings );
	},
	999
);

get_header();
?>
	<title>Group Track In Real Time</title>
	<meta property="og:description" content="Groups tracking In Real Time. You need to travel in groups and track each other's location on the map? You need to track your city buses or company trucks, cars, ships or airplanes' location on the map? You need to track your company's mobile devices' location? Do you need to track your family members on the road or in a big shopping mall? This website can do it for you. No need to install any software, hardware or equipment on your truck, car, computer or cell phone. It can be a one-time use. It can also be used as a backup when your truck or car's GPS device is broken. If you do not open this website, you will not be tracked. When you want to do groups tracking, just use a computer or cell phone's browser to go to this website and choose a group. It's that simple! You can also mirror your iPhone & Android onto Apple CarPlay for group tracking. Groups tracking using a browser has some advantages over other GPS equipment tracking systems. User can close the browser to finish the tracking. This is very important because sometimes it is prohibited to track employees outside of work hours. Some other GPS equipment tracking systems need to install some GPS tracking equipment on the vehicle. So employees are tracked outside of work hours, which is prohibited in some country. Privacy notice: By using this website, you allow this website to use your approximate or exact location, and you agree that your current approximate or exact location can be shown on the global map on this page and seen by others. We use third party free map services provider MapLibre's map services. If you have any questions about the map services, please contact MapLibre. Here is MapLibre's website: https://maplibre.org/." />
	<meta charset='utf-8'>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<style>
		body { margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif;}
		html, body { height: 100% !important; }
		#map { height: 100% !important; width: 100% !important; max-width: 100% !important; padding: 0 !important;}
	</style>
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="theme-color" content="#000000" />
	<meta
		name="description"
		content="Groups tracking In Real Time. You need to travel in groups and track each other's location on the map? You need to track your city buses or company trucks, cars, ships or airplanes' location on the map? You need to track your company's mobile devices' location? Do you need to track your family members on the road or in a big shopping mall? This website can do it for you. No need to install any software, hardware or equipment on your truck, car, computer or cell phone. It can be a one-time use. It can also be used as a backup when your truck or car's GPS device is broken. If you do not open this website, you will not be tracked. When you want to do groups tracking, just use a computer or cell phone's browser to go to this website and choose a group. It's that simple! You can also mirror your iPhone & Android onto Apple CarPlay for group tracking. Groups tracking using a browser has some advantages over other GPS equipment tracking systems. User can close the browser to finish the tracking. This is very important because sometimes it is prohibited to track employees outside of work hours. Some other GPS equipment tracking systems need to install some GPS tracking equipment on the vehicle. So employees are tracked outside of work hours, which is prohibited in some country. Privacy notice: By using this website, you allow this website to use your approximate or exact location, and you agree that your current approximate or exact location can be shown on the global map on this page and seen by others. We use third party free map services provider MapLibre's map services. If you have any questions about the map services, please contact MapLibre. Here is MapLibre's website: https://maplibre.org/."
	/>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta http-equiv="Cache-control" content="no-cache">
<meta http-equiv="Content-Type" content="<?php bloginfo( 'html_group' ); ?>; charset=<?php bloginfo( 'charset' ); ?>" />
<noscript>Your browser does not support JavaScript! Please enable Javascript in your browser and refresh the page!</noscript>
<script>
var ajaxurl = "<?php echo esc_html( admin_url( 'admin-ajax.php' ) ); ?>";
<?php
if ( isset( $_SERVER['REQUEST_URI'] ) ) {
	$urlparts = wp_parse_url( home_url() );
	$protocol = esc_html( $urlparts['scheme'] );
	$mydomain = esc_html( $urlparts['host'] );
	$myurl = $protocol . '://' . $mydomain . esc_html( sanitize_text_field( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) );
	$myurl = str_replace( '&amp;', '&', esc_html( $myurl ) );
	$myurl = remove_query_arg( array( 'id', 'zoom', 'refreshmapfrequency' ), $myurl );
	if ( substr( $myurl, -1 ) === '/' ) {
		$myurl = substr( $myurl, 0, -1 );
	}
	echo 'var mypluginurl = "' . esc_html( $myurl ) . '";';
} else {
	echo 'var mypluginurl = "' . esc_html( home_url() ) . '";';
}
?>

mypluginurl = mypluginurl.replace(/&amp;/g, '&');
<?php
if ( isset( $settings['MAPTILER_API_KEY'] ) ) {
	echo 'var freeMaptilerAPIKey = "' . esc_html( $settings['MAPTILER_API_KEY'] ) . '";';
} else {
	echo '';
}
?>

<?php
if ( isset( $settings['MAPTILER_API_KEY'] ) ) {
	$url = 'https://api.maptiler.com/maps/streets/style.json?key=' . trim( esc_html( $settings['MAPTILER_API_KEY'] ) );
	$response = wp_remote_get( $url );
	if ( is_wp_error( $response ) ) {
		echo 'var maptilerAPIResponse = "ERROR_GETTING_DATA";';
	} else {
		echo 'var maptilerAPIResponse = "' . ( null === $response['body'] ? '' : esc_html( substr( $response['body'], 0, 100 ) ) ) . '";';
	}
} else {
	echo 'var maptilerAPIResponse = "Invalid key - Please set the correct MAPTILER_API_KEY value in the constant table in the admin dashboard.";';
}
?>

if(maptilerAPIResponse === 'ERROR_GETTING_DATA') {
	alert("Error getting data from maptiler.com. Please check your internet connection. Please check the MAPTILER_API_KEY value in the constant table in the admin dashboard.");
}

<?php
if ( isset( $settings['CLUSTER_MAX_ZOOM'] ) ) {
	echo 'var defaultZoomStr = "' . intval( $settings['CLUSTER_MAX_ZOOM'] ) . '";';
} else {
	echo 'var defaultZoomStr = "17";';
}
?>

var defaultZoom = (isNaN(parseInt(defaultZoomStr)) || (parseInt(defaultZoomStr) <= 0)) ? 0 : parseInt(defaultZoomStr);

<?php
if ( isset( $settings['REFRESH_MAP_FREQUENCY_MILLISECONDS'] ) ) {
	echo 'var defaultRefreshMapFrequencyMillisecondsStr = "' . intval( $settings['REFRESH_MAP_FREQUENCY_MILLISECONDS'] ) . '";';
} else {
	echo 'var defaultRefreshMapFrequencyMillisecondsStr = "10000";';
}
?>

var defaultRefreshMapFrequencyMilliseconds = (isNaN(parseInt(defaultRefreshMapFrequencyMillisecondsStr)) || (parseInt(defaultRefreshMapFrequencyMillisecondsStr) <= 10)) ? 10 : parseInt(defaultRefreshMapFrequencyMillisecondsStr);

<?php
if ( isset( $_GET['refreshmapfrequency'] ) ) {
	if ( '0' === $_GET['refreshmapfrequency'] ) {
		echo 'var myrefreshMapFrequencyMillisecondsStr = "0";';
	} else {
		$refreshmapfrequency_temp = sanitize_text_field( wp_strip_all_tags( wp_unslash( $_GET['refreshmapfrequency'] ) ) );
		$refreshmapfrequency = intval( $refreshmapfrequency_temp );
		if ( $refreshmapfrequency <= 0 ) {
			echo 'var myrefreshMapFrequencyMillisecondsStr = "-99";';
		} else {
			echo 'var myrefreshMapFrequencyMillisecondsStr = "' . esc_html( $refreshmapfrequency ) . '";';
		}
	}
} else {
	echo 'var myrefreshMapFrequencyMillisecondsStr = "-99";';
}
?>

var myrefreshMapFrequencyMilliseconds = myrefreshMapFrequencyMillisecondsStr === '-99' ? defaultRefreshMapFrequencyMilliseconds : (
(isNaN(parseInt(myrefreshMapFrequencyMillisecondsStr)) || (parseInt(myrefreshMapFrequencyMillisecondsStr) <= 10)) ? 10 : parseInt(myrefreshMapFrequencyMillisecondsStr));
var groupstrackingzyx987_userinfo_nonce = "<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_userinfo' ) ); ?>";
var ajaxIsDone = true;

function fuzzyLongLat(longitude, latitude) {
	<?php
	if ( isset( $settings['FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE'] ) ) {
		echo 'var kmsLongStr = "' . floatval( $settings['FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE'] ) . '";';
	} else {
		echo 'var kmsLongStr = "8";';
	}
	?>

	var kmsLong = parseFloat(kmsLongStr) >= 0 ? parseFloat(kmsLongStr) : 8;

	<?php
	if ( isset( $settings['FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE'] ) ) {
		echo 'var kmsLatStr = "' . floatval( $settings['FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE'] ) . '";';
	} else {
		echo 'var kmsLatStr = "8";';
	}
	?>

	var kmsLat = parseFloat(kmsLatStr) >= 0 ? parseFloat(kmsLatStr) : 8;
	var kmPerDegreeLat = 111.325;
	var kmPerDegreeLong = kmPerDegreeLat * Math.cos( latitude * Math.PI / 180 );

	var degreesOfLongitudeRandomness = (kmsLong / kmPerDegreeLong);
	var degreesOfLatitudeRandomness  = (kmsLat / kmPerDegreeLat);

	var fuzzyLong = longitude - degreesOfLongitudeRandomness +
	degreesOfLongitudeRandomness * 2 * Math.random();
	var fuzzyLat = latitude - degreesOfLatitudeRandomness +
	degreesOfLatitudeRandomness * 2 * Math.random();

	return [fuzzyLong, fuzzyLat];
}

function getUserLongLat(position) {
	var mylat = position.coords.latitude;
	var mylong = position.coords.longitude;
	var fuzzyGeolocationArr = fuzzyLongLat(mylong, mylat);
	//console.log('at 181, Your latitude is :'+mylat+' and longitude is '+mylong);
	if (map == null) {
		map = new maplibregl.Map({
			container: 'map',
			style:
				'https://api.maptiler.com/maps/streets/style.json?key=' + freeMaptilerAPIKey,
			center: [fuzzyGeolocationArr[0], fuzzyGeolocationArr[1]],
			zoom: 8
		});
	}
	getUserLongLat2(position);
}

function getUserLongLat2(position) {
	var mylat = position.coords.latitude;
	var mylong = position.coords.longitude;
	var fuzzyGeolocationArr = fuzzyLongLat(mylong, mylat);
	//console.log('at 195, your latitude is :'+mylat+' and longitude is '+mylong);
	//send lat and long to server side
	//e.g. "a8n1h4k6g7":["john"=>"12.005974_38.712776", "tom"=>"16.802539_39.315278"]
	//get url parameters, save to redis, id=a7b2n8m5,name=john
	<?php
	$id_temp = sanitize_text_field( wp_strip_all_tags( wp_unslash( $_GET['id'] ) ) );
	$theid = intval( $id_temp );
	if ( $theid <= 0 ) {
		echo 'var myid = "-99";';
	} else {
		echo 'var myid = "' . intval( $theid ) . '";';
	}
	?>

	<?php
	if ( isset( $_GET['zoom'] ) ) {
		if ( '0' === $_GET['zoom'] ) {
			echo 'var myzoom = "0";';
		} else {
			$zoom_temp = sanitize_text_field( wp_strip_all_tags( wp_unslash( $_GET['zoom'] ) ) );
			$zoom = intval( $zoom_temp );
			if ( $zoom <= 0 ) {
				echo 'var myzoom = "-99";';
			} else {
				echo 'var myzoom = "' . esc_html( $zoom ) . '";';
			}
		}
	} else {
		echo 'var myzoom = "-99";';
	}
	?>

	var mydata = {};
	mydata.id = myid;
	mydata.lat = fuzzyGeolocationArr[1];
	mydata.long = fuzzyGeolocationArr[0];
	mydata['action'] = "groupstrackingzyx987_userinfo"; 
	mydata['groupstrackingzyx987_hidden_security_userinfo'] = groupstrackingzyx987_userinfo_nonce || '';
	mydata['groupstrackingzyx987_hidden'] = "Y";

	if (typeof myid === "undefined" || myid === '-99' || myid === '') {
		return jQuery('#myid').val("-1");ShowTabs();  //return alert("Please enter a group id.");
	}

	//console.log('at 346, your id is :'+myid+' and myzoom is '+myzoom);
	ajaxIsDone = false;
	jQuery.ajax({
	  url: ajaxurl,
	  type: "POST",
	  data: mydata,
	})
	.done(function( msg ) {
	  //console.log( "at 396, get user info response: " + msg );
	  if (msg["status"] === 'success') {
		  if ((msg["data"]).length > 0) {
			  //["john"=>"12.005974_38.712776", "tom"=>"16.802539_39.315278"]
			  //get map center
			  var dataObj = JSON.parse(msg["data"]);
			  var myGeoCenterArr = getMapCenter(dataObj);
			  //console.log( "at 403, myGeoCenterArr: " + myGeoCenterArr );
			map.flyTo({
				center: [myGeoCenterArr[0], myGeoCenterArr[1]]
			});

			for(var j=0; j<currentDotsQuantity; j++) {
				if (map.hasImage('pulsing-dot' + j)) {
					map.removeImage('pulsing-dot' + j);
				}
				if (map.getLayer('points' + j)) {
					map.removeLayer('points' + j);
				}
			}
			if (map.hasImage('pulsing-dot')) {
				map.removeImage('pulsing-dot');
			}
			if (map.getLayer('points')) {
				map.removeLayer('points');
			}

			if (map.getLayer('clusters')) {
				map.removeLayer('clusters');
			}
			if (map.getLayer('cluster-count')) {
				map.removeLayer('cluster-count');
			}
			if (map.getLayer('unclustered-point')) {
				map.removeLayer('unclustered-point');
			}
			if (map.getLayer('pulsing-points')) {
				map.removeLayer('pulsing-points');
			}
			if (map.getSource('points')) {
				map.removeSource('points');
			}

			var featuresArr = [];
			for (let key in dataObj) {
				var valueStr = dataObj[key];
				//console.log( "at 442, key: " + key + ", value: " + valueStr);
				const value = valueStr.split("_");
				var firstLetterUppercaseKey = key.toLowerCase().charAt(0).toUpperCase() + key.toLowerCase().slice(1);
				var obj = {
								'type': 'Feature',
								'geometry': {
									'type': 'Point',
									'coordinates': [value[0], value[1]]
								},
								'properties': {'name': firstLetterUppercaseKey}
							};
				featuresArr.push(obj);
			}
			if (typeof map.getSource('points') !== "undefined"){
				map.removeSource('points');
			}
			map.addSource('points', {
				'type': 'geojson',
				'data': {
					'type': 'FeatureCollection',
					'features': featuresArr
				},
				'cluster': true,
				'clusterMaxZoom': (myzoom === '-99' ? defaultZoom : parseInt(myzoom)), // Max zoom to cluster points on
				'clusterRadius': 50 // Radius of each cluster when clustering points (defaults to 50)
			});
			map.addLayer({
				'id': 'clusters',
				'type': 'symbol',  //'circle',
				'source': 'points',
				'filter': ['has', 'point_count'],
				'layout': {
					'icon-image': 'pulsing-dot',
					'icon-allow-overlap': true,
					'icon-overlap': 'always',
					// get the name from the source's "name" property
					'text-field': ['get', 'name'],
					'text-font': [
						'Open Sans Semibold',
						'Arial Unicode MS Bold'
					],
					'text-offset': [0, 1.25],
					'text-anchor': 'top'
				},
				'paint': {
					'icon-opacity': 1
				}
			});

			map.addLayer({
				'id': 'cluster-count',
				'type': 'symbol',
				'source': 'points',
				'filter': ['has', 'point_count'],
				'layout': {
					'text-field': '{point_count_abbreviated}',
					'text-font': ['DIN Offc Pro Medium', 'Arial Unicode MS Bold'],
					'text-size': 12
				}
			});

			map.addImage('pulsing-dot', createNewPulsingDot(0), {pixelRatio: 2});

			map.addLayer({
				'id': 'pulsing-points',
				'type': 'symbol',
				'source': 'points',
				'filter': ['!', ['has', 'point_count']],
				'layout': {
					'icon-image': 'pulsing-dot',
					'icon-allow-overlap': true,
					'icon-overlap': 'always',
					// get the name from the source's "name" property
					'text-field': ['get', 'name'],
					'text-font': [
						'Open Sans Semibold',
						'Arial Unicode MS Bold'
					],
					'text-offset': [0, 1.25],
					'text-anchor': 'top'
				},
				'paint': {
					'icon-opacity': 1
				}
			});
		}
	} else {
		alert(msg["status"]);
	}
	ajaxIsDone = true;
	}).fail(function( jqXHR, textStatus ) {
		ajaxIsDone = true;
		console.log("at 360, send user info failed: " + textStatus);
	});
	
}

function getUserGeolocationError(errormsg) {
	return alert('Get user geo location error: ' + errormsg);
}

function groupstrackingzyx987_validString(mystring) {
	if (typeof mystring === 'undefined' || mystring === null) {
		return '';
	}
	if (typeof mystring === 'string') {
		return mystring
			.replace(/&/g, "&amp;")
			.replace(/</g, "&lt;")
			.replace(/>/g, "&gt;")
			.replace(/"/g, "&quot;")
			.replace(/'/g, "&#039;");
	} else {
		return mystring;
	}
}

function groupstrackingzyx987_showMapPage() {
	jQuery('div#welcomepage').hide();
	jQuery('div#tabtogglebutton').show();
	//send user long and lat to server
	if (navigator.geolocation) {
		navigator.geolocation.getCurrentPosition(getUserLongLat, getUserGeolocationError);
		setInterval(function () {
			if (ajaxIsDone) {
				navigator.geolocation.getCurrentPosition(getUserLongLat, getUserGeolocationError);
			}
		}, myrefreshMapFrequencyMilliseconds);
	} else {
		alert('It seems like Geolocation, which is required for this page, is not enabled in your browser. Please use a browser which supports it.');
	}
}

function reloadPageWithGroupZoomRefreshfrequency() {
	var reloadId = jQuery('#myid').val().trim().replace(/\s/g, '').replace(/[^0-9]/g, '');
	var reloadZoom = jQuery('#clustermaxzoom').val().trim().replace(/\s/g, '').replace(/[^0-9]/g, '');
	var reloadRefreshmapfrequency = jQuery('#refreshmapfrequency').val().trim().replace(/\s/g, '').replace(/[^0-9]/g, '');
	var myurlArr = mypluginurl.split("?");

	if(reloadId !== '') {
		if(reloadZoom !== '') {
			if(reloadRefreshmapfrequency !== '') {
				if(myurlArr.length == 2) {
					if(myurlArr[1].trim() === "") { 
						window.location.href = myurlArr[0] + "?id=" + reloadId + "&zoom=" + reloadZoom + "&refreshmapfrequency=" + reloadRefreshmapfrequency;
					} else {
						window.location.href = mypluginurl + '&' + "id=" + reloadId + "&zoom=" + reloadZoom + "&refreshmapfrequency=" + reloadRefreshmapfrequency;
					}
				} else if(myurlArr.length == 1) {
					window.location.href = myurlArr[0] + "?id=" + reloadId + "&zoom=" + reloadZoom + "&refreshmapfrequency=" + reloadRefreshmapfrequency;
				} else {
					window.location.href = mypluginurl;
				}
			} else {
				if(myurlArr.length == 2) {
					if(myurlArr[1].trim() === "") { 
						window.location.href = myurlArr[0] + "?id=" + reloadId + "&zoom=" + reloadZoom;
					} else {
						window.location.href = mypluginurl + '&' + "id=" + reloadId + "&zoom=" + reloadZoom;
					}
				} else if(myurlArr.length == 1) {
					window.location.href = myurlArr[0] + "?id=" + reloadId + "&zoom=" + reloadZoom;
				} else {
					window.location.href = mypluginurl;
				}
			}
		} else {
			if(reloadRefreshmapfrequency !== '') {
				if(myurlArr.length == 2) {
					if(myurlArr[1].trim() === "") { 
						window.location.href = myurlArr[0] + "?id=" + reloadId + "&refreshmapfrequency=" + reloadRefreshmapfrequency;
					} else {
						window.location.href = mypluginurl + '&' + "id=" + reloadId + "&refreshmapfrequency=" + reloadRefreshmapfrequency;
					}
				} else if(myurlArr.length == 1) {
					window.location.href = myurlArr[0] + "?id=" + reloadId + "&refreshmapfrequency=" + reloadRefreshmapfrequency;
				} else {
					window.location.href = mypluginurl;
				}
			} else {
				if(myurlArr.length == 2) {
					if(myurlArr[1].trim() === "") { 
						window.location.href = myurlArr[0] + "?id=" + reloadId;
					} else {
						window.location.href = mypluginurl + '&' + "id=" + reloadId;
					}
				} else if(myurlArr.length == 1) {
					window.location.href = myurlArr[0] + "?id=" + reloadId;
				} else {
					window.location.href = mypluginurl;
				}
			}
		}
	} else {
		alert("Please choose a group.");
	}
}

jQuery(document).ready(function(){
	var myelement = jQuery('div#map').parent();
	while (myelement.length > 0) {
		myelement.css({'height': '100%', 'width': '100%', 'max-width': '100%', 'padding': '0'});
		myelement = myelement.parent();
	}
	jQuery('button#reloadpagewithgroupzoomrefreshfrequency').click(function(){reloadPageWithGroupZoomRefreshfrequency();});
	jQuery('button#entermap').click(function(){groupstrackingzyx987_showMapPage();});
	if (freeMaptilerAPIKey.trim() === '') {
		return alert('Please set the MAPTILER_API_KEY value in the constant table in the admin dashboard.');
	}

	if (maptilerAPIResponse.indexOf("Invalid key") !== -1) {
		return alert(maptilerAPIResponse + " " + "Invalid key - Please set the correct MAPTILER_API_KEY value in the constant table in the admin dashboard.");
	}
});  //end of jQuery(document).ready
</script>
<div id="welcomepage" style="width:100% !important;height: 100% !important;padding: 10px !important;flex: none !important;">
	<p id="welcometitle" style="text-align:center;">Welcome to the groups tracking page.</p>
	<p class="welcome" style="text-align:center;">You are logged in as 
	<?php
		echo esc_html( $current_user2->display_name );
	?>
	.</p>
	<p class="welcome">Groups tracking In Real Time. You need to travel in groups and track each other's location on the map? You need to track your city buses or company trucks, cars, ships or airplanes' location on the map? You need to track your company's mobile devices' location? Do you need to track your family members on the road or in a big shopping mall? This website can do it for you. No need to install any software, hardware or equipment on your truck, car, computer or cell phone. It can be a one-time use. It can also be used as a backup when your truck or car's GPS device is broken. If you do not open this website, you will not be tracked. When you want to do groups tracking, just use a computer or cell phone's browser to go to this website and choose a group. It's that simple! You can also mirror your iPhone & Android onto Apple CarPlay for group tracking.</p>
	<p class="welcome">Groups tracking using a browser has some advantages over other GPS equipment tracking systems. User can close the browser to finish the tracking. This is very important because sometimes it is prohibited to track employees outside of work hours. Some other GPS equipment tracking systems need to install some GPS tracking equipment on the vehicle. So employees are tracked outside of work hours, which is prohibited in some country.</p>
	<p class="welcome">You also need to download the redis server and install to your web hosting server, go to https://redis.io/docs/latest/operate/oss_and_stack/install/install-redis/. If your web server is Windows, you can also download the redis from https://github.com/MicrosoftArchive/redis/releases. Note that it officially support the 64-bit version only. In Windows, the command to start the redis server is the redis-server.exe file path. For example, C:\Program Files\Redis\redis-server.exe. In Linux: sudo systemctl enable redis-server && sudo systemctl start redis-server. In macOS: redis-server</p>
<?php
$welcometext = isset( $settings['LANDING_PAGE_WELCOME_TEXT'] ) ? esc_html( $settings['LANDING_PAGE_WELCOME_TEXT'] ) : '';
if ( '' !== $welcometext ) {
	echo '<p class="welcome">' . esc_html( $welcometext ) . '</p>';
}
?>
	<p class="warning">Privacy notice: By using this website, you allow this website to use your approximate or exact location, and you agree that your current approximate or exact location can be shown on the global map on this page and seen by others. We use third party free map services provider MapLibre's map services. If you have any questions about the map services, please contact MapLibre. Here is MapLibre's website: https://maplibre.org/.</p>
	<br/><br/>
	<div style="text-align:center;">
	<button id="entermap" name="entermap" class="welcomebutton">Agree and Enter</button>&nbsp;&nbsp;&nbsp;&nbsp;
	<button id="leave" name="leave" class="welcomebutton">Disagree and Not Enter</button>
	</div>
</div>
<div id="loading" style="display:none;"></div>
<div class="tab" id="tab">
	<div id="tabcontent">
		<p class="warning" style="display:none;">You are logged in as 
		<?php
			echo esc_html( $current_user2->display_name );
		?>
		.</p>
		<p class="warning" style="display:none;">Privacy notice: By using this website, you allow this website to use your approximate or exact location, and you agree that your current approximate or exact location can be shown on the global map on this page and seen by others. We use third party free map services provider MapLibre's map services. If you have any questions about the map services, please contact MapLibre. Here is MapLibre's website: https://maplibre.org/.</p>
		<p style="display:none;">Please choose a group if it is empty:</p>
		<p style="display:none;"><select id="myid" name="myid" autocomplete="off">
				<option value="-1" selected>Please choose one...</option>
				<?php
				$allgroups = groupstrackingzyx987_get_groups_for_current_user( true );
				foreach ( $allgroups as $group ) {
					?>
				<option value="<?php echo intval( $group['id'] ); ?>" style="<?php echo 1 === intval( $group['status'] ) ? '' : 'color:grey;'; ?>"><?php echo esc_html( $group['name'] ) . ' (' . intval( $group['id'] ) . ')'; ?></option>
				<?php } ?>
			</select></p>

		<p style="display:none;">Max zoom on which to cluster points (Default is 17, block, park and addresses level to show points cluster and count):</p>
		<p style="display:none;"><input type="text" id="clustermaxzoom" name="clustermaxzoom" placeholder="max zoom to cluster points" pattern="[0-9]+" style="display:none;" value="" /></p>

		<p style="display:none;">Refresh map frequency (milliseconds) (Default is 5000. 1 second = 1000 milliseconds):</p>
		<p style="display:none;"><input type="text" id="refreshmapfrequency" name="refreshmapfrequency" placeholder="refresh map frequency" pattern="[0-9]+" style="display:none;" value="" /></p>

		<button id="reloadpagewithgroupzoomrefreshfrequency" name="reloadpagewithgroupzoomrefreshfrequency" class="tablinks" style="display:none;">Reload page with group, zoom, and refresh frequency</button>
		<button id="closetab" name="closetab" class="tablinks" style="display:none;">Close</button>
	</div>
	<div id="tabtogglebutton" class="tab-toggle-button-container" style="display:none;">
		<i class="fas fa-angle-right" style="width: 23px;height: 48px;text-align:center;"></i>
	</div>
</div>
<div id="map" style="width:100% !important;height: 100% !important;flex: none !important;"></div>
</body>
</html>
<?php exit; ?>