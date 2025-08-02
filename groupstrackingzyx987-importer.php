<?php
/**
 * Plugin Name: Groups Tracking
 * Plugin URI: https://www.mingsitservices.com/
 * Description: A WordPress plugin to real time track groups on the global map.
 * It will real time show each memeber's location and name on the global map. You
 * need to travel in groups and real time track each other's location on the map?
 * You need to real time monitor your city buses or company trucks' location on the
 * map? You need to real time monitor your company's mobile devices' location? This
 * website can do it for you. No need to install any software on your computer or
 * cell phone. Just use a computer or cell phone's browser to go to this website
 * and choose a group. It's that simple! It can be a one-time use. It can
 * also be used as a backup when your truck or car's GPS device is broken. You can
 * also mirror your iPhone & Android onto Apple CarPlay for group tracking. After
 * plugin activation, go to the "Settings" menu to find the plugin admin page.
 * By default, when you activate this plugin, it will automatically create a
 * landing page for you. For some themes, if it does not automatically create a
 * landing page for you, add this plugin root folder template-groupstracking.php
 * file to your template folder. For example, if you are using theme twentytwenty,
 * then add the template-groupstracking.php file to this folder:
 * WordPress\wp-content\themes\twentytwenty\templates. Then you can create a new
 * page ( not a new post ) using this template. When you use the template method to
 * create a new landing page, do not set the page title to "groupstracking". If you
 * set the page title to "groupstracking", it could conflict with the page
 * automatically created when you activate this plugin. Please read the documents
 * in the admin plugin setting page before using this software.
 *
 * You also need to download the redis server and install to your web hosting
 * server, go to
 * https://redis.io/docs/latest/operate/oss_and_stack/install/install-redis/

 * If your web server is Windows, you can also download the redis from
 * https://github.com/MicrosoftArchive/redis/releases
 * Note that it officially support the 64-bit version only.

 * in Windows, the command to start the redis server is the redis-server.exe
 * file path. C:\Program Files\Redis\redis-server.exe
 * in Linux:
 * sudo systemctl enable redis-server && sudo systemctl start redis-server

 * in macOS:
 * redis-server

 * Author: Ming's IT Services Ltd.
 * Year: 2024-10-15
 * Version: 1.0
 * All rights reserved.
 * Author URI: https://www.mingsitservices.com/
 * Disclaimer: While Ming's IT Services Ltd. makes every effort to deliver high
 * quality products, we do not guarantee that our products are free from defects.
 * Our software is provided “as is," and you use the software at your own risk.
 * We make no warranties as to performance, merchantability, fitness for a
 * particular purpose, or any other warranties whether expressed or implied.
 * No oral or written communication from or information provided by
 * Ming's IT Services Ltd. shall create a warranty. Under no circumstances shall
 * Ming's IT Services Ltd. be liable for direct, indirect, special, incidental, or
 * consequential damages resulting from the use, misuse, or inability to use this
 * software, even if Ming's IT Services Ltd. has been advised of the possibility
 * of such damages.
 * File: define some functions
 * PHP version: 5.5 or higher
 *
 * @category Groups_Tracking
 * @package  Groups_Tracking
 * @author   Mingtao Li <mingtl2010@gmail.com>
 * @license  All rights reserved.
 * @link     https://www.mingsitservices.com
 */

/**
 * Need the autoload file to load vendor files.
 */
require_once __DIR__ . '/vendor/autoload.php';

global $wpdb;
global $groupstracking_db_result;
$groupstracking_db_result = '';
$wp_groupstrackingzyx987_table_name = 'wp_groupstrackingzyx987';

/**
 * Returns the user array for the specific user id.
 *
 * @param int $userid The user id.
 *
 * @since 1.0
 *
 * @return array of user from the wp_groupstrackingzyx987_users table
 */
function groupstrackingzyx987_get_one_user( $userid = 0 ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	global $wp_groupstrackingzyx987_table_name;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name = 'wp_groupstrackingzyx987_users';
	$results    = array();
	if ( intval( $userid ) > 0 ) {
		$mysql  = 'SELECT * FROM wp_groupstrackingzyx987_users WHERE '
				. ' status = 1 and userid = ?';
		$stmt   = $wpdb->dbh->prepare( $mysql );
		$myuserid = intval( $userid );
		$stmt->bind_param( 'i', $myuserid );
		$stmt->execute();
		$myresult = $stmt->get_result();
		$results   = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
		$stmt->close();
		foreach ( $results as $result ) {
			foreach ( $result as $key => $value ) {
				$result[ $key ] = deslash( $value );
			}
		}
	}
	return $results;
}

/**
 * Returns whether or not the wp_groupstrackingzyx987_users table already
 * has a user having the administrator role.
 *
 * @since  1.0
 * @return bool
 */
function groupstrackingzyx987_users_already_has_admin_user() {
	global $wpdb;
	global $wp_groupstrackingzyx987_table_name;
	$table_name = 'wp_groupstrackingzyx987_users';
	$results    = $wpdb->get_results( 'SELECT userid FROM wp_groupstrackingzyx987_users WHERE status=1' );
	if ( count( $results ) > 0 ) {
		$has_admin_user = false;
		foreach ( $results as $result ) {
			if ( intval( $result->userid ) > 0 ) {
				$myuserid = intval( $result->userid );
				$myrole   = 'administrator';
				if ( groupstrackingzyx987_user_has_role( $myuserid, $myrole ) ) {
					$has_admin_user = true;
					break;
				}
			}
		}
		return $has_admin_user;
	} else {
		return false;
	}
}

/**
 * Use the current admin user to create the first admin user in the
 * wp_groupstrackingzyx987_users table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_first_admin_user() {
	global $wpdb;
	global $wp_groupstrackingzyx987_table_name;
	$current_user = wp_get_current_user();
	$myuserid     = intval( $current_user->data->ID );
	if ( null === $current_user || null === $current_user->data->ID
		|| $myuserid <= 0
	) {
		echo 'Invalid User.';
		exit;
	}
	$userdetails = groupstrackingzyx987_get_one_user( intval( $current_user->data->ID ) );
	if ( count( $userdetails ) !== 1 ) {
		if ( $myuserid > 0
			&& in_array( 'administrator', (array) $current_user->roles )
		) {
			// if wp_groupstrackingzyx987_users table does not have an admin user.
			// add this user to wp_groupstrackingzyx987_users table automatically.
			if ( ! groupstrackingzyx987_users_already_has_admin_user() ) {
				include_once ABSPATH . 'wp-admin/includes/upgrade.php';
				$table_name               = 'wp_groupstrackingzyx987_users';
				$firstname                = 'admin';
				$lastname                 = 'admin';
				$userid                   = intval( $current_user->data->ID );
				$canreadinadminpage       = 1;
				$cancreateinadminpage     = 1;
				$caneditinadminpage       = 1;
				$canactivateinadminpage   = 1;
				$candeactivateinadminpage = 1;
				$reportto                 = intval( $current_user->data->ID );

				$role_table_name = 'wp_groupstrackingzyx987_role';
				$stmt = $wpdb->dbh->prepare(
					'SELECT id FROM wp_groupstrackingzyx987_role '
					. " WHERE name = 'admin' LIMIT 1"
				);
				$stmt->execute();
				$myresult = $stmt->get_result();
				$result   = false === $myresult ? array()
				: $myresult->fetch_all( MYSQLI_ASSOC );
				$stmt->close();
				$admin_role_id = 0;
				if ( empty( $result ) ) {
					$admin_role_id = 0;
				} else {
					$admin_role_id = $result[0]['id'];
				}
				$role = intval( $admin_role_id );
				if ( $role <= 0 ) {
					$role = null;
				}

				$department  = null;
				$status      = 1;
				$email       = null;
				$phone       = null;
				$address     = null;
				$address2    = null;
				$city        = null;
				$province    = null;
				$country     = null;
				$zip         = null;
				$description = null;

				if ( $userid <= 0 || $reportto <= 0 ) {
					echo 'Create a new user: User id, '
						. 'and report to id are required.';
					exit;
				}

				if ( $wpdb->use_mysqli ) {
					if ( $wpdb->dbh->connect_error ) {
						echo 'Connection failed: '
							. esc_html( $wpdb->dbh->connect_error );
						exit;
					}
					$mysql = 'SELECT COUNT( * ) countresult FROM wp_groupstrackingzyx987_users '
							. ' WHERE userid = ?';
					$stmt  = $wpdb->dbh->prepare( $mysql );
					$stmt->bind_param( 'i', $userid );
					$stmt->execute();
					$myresult = $stmt->get_result();
					$result   = false === $myresult ? array()
							: $myresult->fetch_all( MYSQLI_ASSOC );
					$stmt->close();

					if ( count( $result ) === 1 ) {
						$temp_row    = $result[0];
						$temp_result = $temp_row['countresult'];
						$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
						if ( 0 !== $dbcount ) {
							echo 'Create a new user: your user id ' . intval( $userid )
								. ' already exists in the table.';
							exit;
						}
					} else {
						echo 'Create a new user: user id ' . intval( $userid )
							. ' query has error. Not saved.';
						exit;
					}

					$query           = 'INSERT INTO wp_groupstrackingzyx987_users'
					. ' ( `userid`,`firstname`,'
					. '`lastname`,`phone`,`address`,`address2`,`city`,`province`,'
					. '`country`,`zip`,`reportto`,`email`,`description`,'
					. ' `departmentid`,`roleid`,`canreadinadminpage`,'
					. '`cancreateinadminpage`,`caneditinadminpage`,'
					. ' `canactivateinadminpage`,`candeactivateinadminpage`,'
					. '`status`,`createtimeutc` ) VALUES '
					. ' ( ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,'
					. 'UTC_TIMESTAMP() )';
					$stmt            = $wpdb->dbh->prepare( $query );
					$types           = '';
					$parameter_array = array( '' );

					$types            .= 'i';
					$parameter_array[] = &$userid;

					$types            .= 's';
					$parameter_array[] = &$firstname;

					$types            .= 's';
					$parameter_array[] = &$lastname;

					$types            .= 's';
					$parameter_array[] = &$phone;

					$types            .= 's';
					$parameter_array[] = &$address;

					$types            .= 's';
					$parameter_array[] = &$address2;

					$types            .= 's';
					$parameter_array[] = &$city;

					$types            .= 's';
					$parameter_array[] = &$province;

					$types            .= 's';
					$parameter_array[] = &$country;

					$types            .= 's';
					$parameter_array[] = &$zip;

					$types            .= 'i';
					$parameter_array[] = &$reportto;

					$types            .= 's';
					$parameter_array[] = &$email;

					$types            .= 's';
					$parameter_array[] = &$description;

					$types            .= 'i';
					$parameter_array[] = &$departmentid;

					$types            .= 'i';
					$parameter_array[] = &$role;

					$types            .= 'i';
					$parameter_array[] = &$canreadinadminpage;

					$types            .= 'i';
					$parameter_array[] = &$cancreateinadminpage;

					$types            .= 'i';
					$parameter_array[] = &$caneditinadminpage;

					$types            .= 'i';
					$parameter_array[] = &$canactivateinadminpage;

					$types            .= 'i';
					$parameter_array[] = &$candeactivateinadminpage;

					$parameter_array[0] = $types;
					call_user_func_array(
						array( $stmt, 'bind_param' ),
						$parameter_array
					);
					$stmt->execute();
					$myresult = $stmt->insert_id;
					$stmt->close();

					if ( $myresult <= 0 ) {
						echo 'Error adding a user into table '
							. 'wp_groupstrackingzyx987_users. ';
						exit;
					}
					$myuserid    = intval( $current_user->data->ID );
					$userdetails = groupstrackingzyx987_get_one_user( $myuserid );
				} else {
					echo 'Mysqli is not supported by your system. ';
					exit;
				}
			}
		} else {
			echo 'Invalid User. Please contact web admin to add you to this '
				. "plugin's user list: wp_groupstrackingzyx987_users table. "
				. 'You need to enter your first name, last name, and '
				. 'createtimeutc ( e.g. ‘2022-01-01’ ). You also need to set '
				. 'canreadinadminpage, cancreateinadminpage, caneditinadminpage, '
				. 'canactivateinadminpage, candeactivateinadminpage to 1. '
				. 'You can also set reportto to your supervisor’s ID '
				. 'in the wp_users table. Then add this record to '
				. 'wp_groupstrackingzyx987_users table. See the root folder,'
				. ' documentation_groupstracking.pdf file for details.';
			exit;
		}
	}
}

/**
 * Create something if necessary.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_additional_creation() {
}

/**
 * Create stored procedures.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_stored_procedure() {
	include_once __DIR__ . '/groupstrackingzyx987-storedprocedures.php';
}

/**
 * Create constant table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_table_constant() {
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	global $wpdb;
	$sql = 'CREATE TABLE IF NOT EXISTS '
		. "wp_groupstrackingzyx987_constant (
		  `id` BIGINT unsigned NOT NULL AUTO_INCREMENT,
		  `name` varchar( 255 ) NOT NULL,
		  `value` text NOT NULL,
		  `status` tinyint( 1 ) NOT NULL DEFAULT 1,
		  `createtimeutc` DATETIME,
		  `updatetimeutc` DATETIME,
		  PRIMARY KEY ( `id` )
	 ) $charset_collate;";
	dbDelta( $sql );

	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'LANDING_PAGE_WELCOME_TEXT' as name,'' as value,"
		. '1 as status,UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant '
		. " WHERE `name`= 'LANDING_PAGE_WELCOME_TEXT' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'REFRESH_MAP_FREQUENCY_MILLISECONDS' as name,'10000' as value,"
		. '1 as status,UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant '
		. " WHERE `name`= 'REFRESH_MAP_FREQUENCY_MILLISECONDS' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'WEB_SERVER_OPERATING_SYSTEM' as name,'' as value,1 as status,"
		. 'UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant '
		. " WHERE `name`= 'WEB_SERVER_OPERATING_SYSTEM' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'REDIS_SERVER_START_COMMAND' as name,'' as value,1 as status,"
		. 'UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant '
		. " WHERE `name`= 'REDIS_SERVER_START_COMMAND' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'CLUSTER_MAX_ZOOM' as name,'17' as value,1 as status,"
		. 'UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant '
		. " WHERE `name`= 'CLUSTER_MAX_ZOOM' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'MAPTILER_API_KEY' as name,'FfF7uHtK81tulkAoNJXn' as value,"
		. '1 as status,UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant '
		. " WHERE `name`= 'MAPTILER_API_KEY' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'SHOW_FUZZY_LOCATION_ON_MAP' as name,'1' as value,1 as status,"
		. 'UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant '
		. " WHERE `name`= 'SHOW_FUZZY_LOCATION_ON_MAP' ) LIMIT 1;";
	dbDelta( $sql );

	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE' as name,'8' as value,"
		. '1 as status,UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant '
		. " WHERE `name`= 'FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE' )"
		. ' LIMIT 1;';
	dbDelta( $sql );

	$sql = 'INSERT INTO wp_groupstrackingzyx987_constant '
		. '( `name`,`value`,`status`,`createtimeutc` ) SELECT * FROM '
		. "( SELECT 'FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE' as name,'8' as value,"
		. '1 as status,UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. '( SELECT * FROM '
		. ' wp_groupstrackingzyx987_constant WHERE '
		. " `name`= 'FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE' )"
		. ' LIMIT 1;';
	dbDelta( $sql );
}

/**
 * Create department table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_table_department() {
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	global $wpdb;
	$sql = 'CREATE TABLE IF NOT EXISTS '
		. "wp_groupstrackingzyx987_department (
		  `id` BIGINT unsigned NOT NULL AUTO_INCREMENT,
		  `name` varchar( 255 ) NOT NULL,
		  `description` varchar( 255 ) NOT NULL,
		  `status` tinyint( 1 ) NOT NULL DEFAULT 1,
		  `createtimeutc` DATETIME,
		  `updatetimeutc` DATETIME,
		  PRIMARY KEY ( `id` )
	 ) $charset_collate;";
	dbDelta( $sql );
	$department_name        = 'admin';
	$department_description = 'admin';
	$dbmyid                 = $wpdb->get_var(
		'SELECT id FROM '
		. "wp_groupstrackingzyx987_department WHERE name = 'admin'"
	);
	if ( intval( $dbmyid ) <= 0 ) {
		$mytemp = $wpdb->query(
			$wpdb->prepare(
				'INSERT INTO '
				. 'wp_groupstrackingzyx987_department '
				. '( `id`,`name`,`description`,`status`,`createtimeutc` )'
				. " SELECT * FROM ( SELECT 1 as 'id', %s as 'name',"
				. " %s as 'description', 1 as 'status', UTC_TIMESTAMP() ) AS tmp "
				. 'WHERE NOT EXISTS ( SELECT * FROM '
				. " wp_groupstrackingzyx987_department WHERE `name`= 'admin' ) LIMIT 1",
				array( $department_name, $department_description )
			)
		);
	}
}

/**
 * Create log table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_table_log() {
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	$sql = 'CREATE TABLE IF NOT EXISTS '
		. "wp_groupstrackingzyx987_log (
		id INTEGER NOT NULL AUTO_INCREMENT,
		processname TEXT CHARSET utf8,
		type TEXT CHARSET utf8,
		userid INTEGER,
		description TEXT CHARSET utf8,
		createtimeutc DATETIME NOT NULL,
		status TINYINT NOT NULL DEFAULT 1,
		PRIMARY KEY ( id )
	 ) $charset_collate;";
	dbDelta( $sql );
}

/**
 * Create role table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_table_role() {
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	global $wpdb;
	$sql = 'CREATE TABLE IF NOT EXISTS '
		. "wp_groupstrackingzyx987_role (
		  `id` BIGINT unsigned NOT NULL AUTO_INCREMENT,
		  `name` varchar( 255 ) NOT NULL,
		  `description` varchar( 255 ) NOT NULL,
		  `status` tinyint( 1 ) NOT NULL DEFAULT 1,
		  `createtimeutc` DATETIME,
		  `updatetimeutc` DATETIME,
		  PRIMARY KEY ( `id` )
	 ) $charset_collate;";
	dbDelta( $sql );
	$role_name        = 'admin';
	$role_description = 'admin';
	$dbmyid           = $wpdb->get_var(
		'SELECT id FROM '
		. "wp_groupstrackingzyx987_role WHERE name = 'admin'"
	);
	if ( intval( $dbmyid ) <= 0 ) {
		$mytemp = $wpdb->query(
			$wpdb->prepare(
				'INSERT INTO '
				. ' wp_groupstrackingzyx987_role '
				. '( `id`,`name`,`description`,`status`,`createtimeutc` ) '
				. "SELECT * FROM ( SELECT 1 as 'id', %s as 'name',"
				. " %s as 'description', 1 as 'status', UTC_TIMESTAMP() ) AS tmp"
				. ' WHERE NOT EXISTS ( SELECT * FROM '
				. "wp_groupstrackingzyx987_role WHERE `name`= 'admin' ) LIMIT 1",
				array( $role_name, $role_description )
			)
		);
	}

	$role_name        = 'superuser';
	$role_description = 'superuser';
	$dbmyid           = $wpdb->get_var(
		'SELECT id FROM '
		. "wp_groupstrackingzyx987_role WHERE name = 'superuser'"
	);
	if ( intval( $dbmyid ) <= 0 ) {
		$mytemp = $wpdb->query(
			$wpdb->prepare(
				'INSERT INTO '
				. ' wp_groupstrackingzyx987_role '
				. '( `id`,`name`,`description`,`status`,`createtimeutc` )'
				. " SELECT * FROM ( SELECT 2 as 'id', %s as 'name',"
				. " %s as 'description', 1 as 'status', UTC_TIMESTAMP() ) AS tmp"
				. ' WHERE NOT EXISTS ( SELECT * FROM '
				. "wp_groupstrackingzyx987_role WHERE `name`= 'superuser' ) LIMIT 1",
				array( $role_name, $role_description )
			)
		);
	}

	$role_name        = 'manager';
	$role_description = 'manager';
	$dbmyid           = $wpdb->get_var(
		'SELECT id FROM '
		. "wp_groupstrackingzyx987_role WHERE name = 'manager'"
	);
	if ( intval( $dbmyid ) <= 0 ) {
		$mytemp = $wpdb->query(
			$wpdb->prepare(
				'INSERT INTO '
				. ' wp_groupstrackingzyx987_role '
				. '( `id`,`name`,`description`,`status`,`createtimeutc` )'
				. " SELECT * FROM ( SELECT 3 as 'id', %s as 'name',"
				. " %s as 'description', 1 as 'status', UTC_TIMESTAMP() ) AS tmp"
				. ' WHERE NOT EXISTS ( SELECT * FROM '
				. "wp_groupstrackingzyx987_role WHERE `name`= 'manager' ) LIMIT 1",
				array( $role_name, $role_description )
			)
		);
	}

	$role_name        = 'user';
	$role_description = 'user';
	$dbmyid           = $wpdb->get_var(
		'SELECT id FROM '
		. "wp_groupstrackingzyx987_role WHERE name = 'user'"
	);
	if ( intval( $dbmyid ) <= 0 ) {
		$mytemp = $wpdb->query(
			$wpdb->prepare(
				'INSERT INTO '
				. ' wp_groupstrackingzyx987_role '
				. '( `id`,`name`,`description`,`status`,`createtimeutc` ) '
				. "SELECT * FROM ( SELECT 4 as 'id', %s as 'name',"
				. " %s as 'description', 1 as 'status', UTC_TIMESTAMP() ) AS tmp "
				. ' WHERE NOT EXISTS ( SELECT * FROM '
				. "wp_groupstrackingzyx987_role WHERE `name`= 'user' ) LIMIT 1",
				array( $role_name, $role_description )
			)
		);
	}
}

/**
 * Create groupcategory table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_table_groupcategory() {
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	global $wpdb;
	$sql = 'CREATE TABLE IF NOT EXISTS ' . $wp_groupstrackingzyx987_table_name
		. "_groupcategory (
		   `id` BIGINT unsigned NOT NULL AUTO_INCREMENT,
		   `name` varchar( 250 ) NOT NULL,
		   `description` varchar( 250 ),
		   `status` tinyint( 1 ) NOT NULL DEFAULT 1,
		   `createtimeutc` DATETIME,
		   `updatetimeutc` DATETIME,
		   PRIMARY KEY ( `id` )
	 ) $charset_collate;";
	dbDelta( $sql );

	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name
		. '_groupcategory ( `id`,`name`,`description`,`status`,`createtimeutc` ) '
		. " SELECT * FROM ( SELECT 1 as id, 'Shipping' as name, "
		. " 'Shipping' as description,1 as status,UTC_TIMESTAMP() ) AS tmp "
		. 'WHERE NOT EXISTS ( SELECT * FROM ' . $wp_groupstrackingzyx987_table_name
		. "_groupcategory WHERE `name`= 'Shipping' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name
		. '_groupcategory ( `id`,`name`,`description`,`status`,`createtimeutc` ) '
		. "SELECT * FROM ( SELECT 2 as id, 'Logistics' as name, 'Logistics' as "
		. ' description,1 as status, UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS '
		. ' ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_groupcategory '
		. " WHERE `name`= 'Logistics' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_groupcategory '
		. ' ( `id`,`name`,`description`,`status`,`createtimeutc` ) SELECT * FROM '
		. " ( SELECT 3 as id, 'Public Transportation' as name, "
		. " 'Public Transportation' as description,1 as status,UTC_TIMESTAMP() ) "
		. 'AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_groupcategory '
		. " WHERE `name`= 'Public Transportation' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_groupcategory '
		. ' ( `id`,`name`,`description`,`status`,`createtimeutc` ) SELECT * FROM '
		. " ( SELECT 4 as id, 'Private Transportation' as name, "
		. " 'Private Transportation' as description,1 as status,UTC_TIMESTAMP() ) "
		. ' AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_groupcategory '
		. " WHERE `name`= 'Private Transportation' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_groupcategory '
		. ' ( `id`,`name`,`description`,`status`,`createtimeutc` ) SELECT * FROM '
		. " ( SELECT 5 as id, 'Other' as name, 'Other' as description,1 as status,"
		. ' UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_groupcategory '
		. " WHERE `name`= 'Other' ) LIMIT 1;";
	dbDelta( $sql );
}

/**
 * Create group table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_table_group() {
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	global $wpdb;
	$sql = 'CREATE TABLE IF NOT EXISTS '
		. $wp_groupstrackingzyx987_table_name . "_group (
		  `id` BIGINT unsigned NOT NULL AUTO_INCREMENT,
		  `groupcategoryid` BIGINT unsigned NOT NULL,
		  `name` varchar( 250 ) NOT NULL,
		  `description` varchar( 250 ),
		  `status` tinyint( 1 ) NOT NULL DEFAULT 1,
		  `createtimeutc` DATETIME,
		  `updatetimeutc` DATETIME,
		  PRIMARY KEY ( `id` )
	 ) $charset_collate;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. '( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 1 as id, 1 as groupcategoryid, '
		. " 'Express Shipping' as name, 'Express Shipping' as description,"
		. ' 1 as status,UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Express Shipping' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. ' ( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 2 as id, 1 as groupcategoryid, '
		. " 'Food Delivery' as name, 'Food Delivery' as description,"
		. ' 1 as status,UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Food Delivery' ) LIMIT 1;";
	dbDelta( $sql );

	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. '( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 3 as id, 2 as groupcategoryid, '
		. " 'Trucks Travel' as name, 'Trucks Travel' as description,"
		. ' 1 as status,UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Trucks Travel' ) LIMIT 1;";
	dbDelta( $sql );

	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. ' ( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 4 as id, 3 as groupcategoryid, '
		. " 'Bus' as name,'Bus' as description,1 as status,UTC_TIMESTAMP() ) AS tmp"
		. ' WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Bus' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. ' ( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 5 as id, 3 as groupcategoryid, '
		. " 'Shuttle Bus' as name, 'Shuttle Bus' as description,1 as status,"
		. ' UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Shuttle Bus' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. ' ( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 6 as id, 3 as groupcategoryid, '
		. " 'Express Bus' as name, 'Express Bus' as description,1 as status,"
		. ' UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Express Bus' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. ' ( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 7 as id, 3 as groupcategoryid, '
		. " 'Subway' as name, 'Subway' as description,1 as status,"
		. ' UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Subway' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. ' ( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. " SELECT * FROM ( SELECT 8 as id, 3 as groupcategoryid, 'Train' as name,"
		. " 'Train' as description,1 as status,UTC_TIMESTAMP() ) AS tmp "
		. ' WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Train' ) LIMIT 1;";
	dbDelta( $sql );

	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. ' ( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 9 as id, 4 as groupcategoryid, '
		. " 'Cars Travel' as name, 'Cars Travel' as description,1 as status,"
		. ' UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Cars Travel' ) LIMIT 1;";
	dbDelta( $sql );
	$sql = 'INSERT INTO ' . $wp_groupstrackingzyx987_table_name . '_group '
		. ' ( `id`,`groupcategoryid`,`name`,`description`,`status`,`createtimeutc` )'
		. ' SELECT * FROM ( SELECT 10 as id, 4 as groupcategoryid, '
		. " 'Carpool' as name, 'Carpool' as description,1 as status,"
		. ' UTC_TIMESTAMP() ) AS tmp WHERE NOT EXISTS ( SELECT * FROM '
		. $wp_groupstrackingzyx987_table_name . '_group '
		. " WHERE `name`= 'Carpool' ) LIMIT 1;";
	dbDelta( $sql );
}

/**
 * Create users table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_table_users() {
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	global $wpdb;
	$sql = 'CREATE TABLE IF NOT EXISTS '
		. $wp_groupstrackingzyx987_table_name . "_users (
		  `id` BIGINT unsigned NOT NULL AUTO_INCREMENT,
		  `userid` BIGINT unsigned NOT NULL,
		  `firstname` varchar( 45 ) NOT NULL,
		  `lastname` varchar( 45 ) NOT NULL,
		  `phone` varchar( 45 ),
		  `address` varchar( 45 ),
		  `address2` varchar( 45 ),
		  `city` varchar( 45 ),
		  `province` varchar( 45 ),
		  `country` varchar( 250 ),
		  `zip` varchar( 45 ),
		  `reportto` BIGINT unsigned,
		  `picture` varchar( 45 ),
		  `email` varchar( 250 ),
		  `description` varchar( 250 ),
		  `departmentid` BIGINT unsigned,
		  `roleid` BIGINT unsigned,
		  `canreadinadminpage` tinyint( 1 ) NOT NULL DEFAULT 0,
		  `cancreateinadminpage` tinyint( 1 ) NOT NULL DEFAULT 0,
		  `caneditinadminpage` tinyint( 1 ) NOT NULL DEFAULT 0,
		  `canactivateinadminpage` tinyint( 1 ) NOT NULL DEFAULT 0,
		  `candeactivateinadminpage` tinyint( 1 ) NOT NULL DEFAULT 0,
		  `hourlyrate` DECIMAL( 19,2 ),
		  `yearlyrate` DECIMAL( 19,2 ),
		  `createtimeutc` DATETIME NOT NULL,
		  `updatetimeutc` DATETIME,
		  `endedat` DATETIME,
		  `token` varchar( 250 ),
		  `tokenvalidto` DATETIME,
		  `remembertoken` varchar( 100 ),
		  `remembertokenvalidto` DATETIME,
		  `status` tinyint( 1 ) NOT NULL DEFAULT 1,
		  PRIMARY KEY ( `id` )
	 ) $charset_collate;";
	dbDelta( $sql );
}

/**
 * Create group_user_seeuser bridge table.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_table_group_user_seeuser() {
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	global $wpdb;
	$sql = 'CREATE TABLE IF NOT EXISTS '
		. $wp_groupstrackingzyx987_table_name . "_group_user_seeuser (
		  `groupid` BIGINT unsigned NOT NULL,
		  `userid` BIGINT unsigned NOT NULL,
		  `seeuserid` BIGINT unsigned,
		  `createtimeutc` DATETIME NOT NULL,
		  `status` TINYINT NOT NULL DEFAULT 1
	 ) $charset_collate;";
	dbDelta( $sql );
}

/**
 * Create views.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_view() {
}

/**
 * Returns the created page id.
 *
 * @return int
 * @since  1.0
 */
function groupstrackingzyx987_create_webpage() {
	global $wpdb;
	$title = 'Groups Tracking';
	$slug  = 'groupstracking';

	// Search for an existing page with the specified page slug.
	$valid_page_found = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM $wpdb->posts "
			. "WHERE post_type='page' AND post_status NOT IN "
			. "( 'pending', 'trash', 'future', 'auto-draft' ) "
			. ' AND post_name = %s LIMIT 1;',
			$slug
		)
	);
	if ( $valid_page_found ) {
		return $valid_page_found;
	}

	// Search for a matching valid trashed page with the specified page slug.
	$trashed_page_found = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM $wpdb->posts "
			. " WHERE post_type='page' AND post_status = 'trash' "
			. ' AND post_name = %s LIMIT 1;',
			$slug
		)
	);

	if ( $trashed_page_found ) {
		$page_id   = $trashed_page_found;
		$page_data = array(
			'ID'          => $page_id,
			'post_status' => 'publish',
		);
		wp_update_post( $page_data );
		return $page_id;
	} else {
		$post_data = array(
			'post_title'    => $title,
			'post_name'     => $slug,
			'post_status'   => 'publish',
			'post_content'  => '',
			'post_author'   => $current_user->data->ID,
			'post_type'     => 'page',
			'post_category' => array(),
		);
		$page_id  = wp_insert_post( $post_data );
		return $page_id;
	}
}

/**
 * Create tables, views, stored procedures. Create the first admin user in the
 * groups tracking users table. Create something else if necessary. Then create
 * a landing page for this plugin.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_create_db() {
	global $wpdb;
	global $wp_groupstrackingzyx987_table_name;
	global $charset_collate;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$wp_groupstrackingzyx987_table_name = 'wp_groupstrackingzyx987';
	groupstrackingzyx987_create_table_constant();
	groupstrackingzyx987_create_table_department();
	groupstrackingzyx987_create_table_log();
	groupstrackingzyx987_create_table_role();
	groupstrackingzyx987_create_table_groupcategory();
	groupstrackingzyx987_create_table_group();
	groupstrackingzyx987_create_table_users();
	groupstrackingzyx987_create_table_group_user_seeuser();

	groupstrackingzyx987_create_view();
	groupstrackingzyx987_create_stored_procedure();
	groupstrackingzyx987_create_first_admin_user();
	groupstrackingzyx987_additional_creation();

	// Create a new web page for this plugin.
	groupstrackingzyx987_create_webpage();
}

// Register an activation hook.
register_activation_hook( __FILE__, 'groupstrackingzyx987_create_db' );

/**
 * Include groupstrackingzyx987-admin.php file once
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_admin() {
	include_once 'groupstrackingzyx987-admin.php';
}

/**
 * Add plugin setting page into the WordPress dashboard
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_admin_actions() {
	add_options_page(
		'Groups Tracking',
		'Groups Tracking',
		1,
		'Groups Tracking',
		'groupstrackingzyx987_admin'
	);
}

// Use a function to add this plugin name into the WordPress dashboard menu.
add_action( 'admin_menu', 'groupstrackingzyx987_admin_actions' );

/**
 * Load the plugin landing page
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_load_landing_page() {
	global $wp;
	$actual_url = '';
	$urlparts   = wp_parse_url( home_url() );
	$protocol   = esc_html( $urlparts['scheme'] );
	$domain     = esc_html( $urlparts['host'] );
	if ( isset( $_SERVER['REQUEST_URI'] ) ) {
		$actual_url = $protocol . '://' . $domain
			. esc_html(
				wp_strip_all_tags(
					wp_unslash( $_SERVER['REQUEST_URI'] )
				)
			);
		$actual_url = str_replace( '&amp;', '&', $actual_url );
		$post_id    = url_to_postid( $actual_url );
		if ( $post_id <= 0 ) {
			return;
		}
		$currentpost = get_post( $post_id );
		if ( 'groupstracking' !== $currentpost->post_name ) {
			return;
		}

		groupstrackingzyx987_show_landing_page();
	} else {
		return;
	}
}
// When the WordPress initiates, call groupstrackingzyx987_load_landing_page.
add_action( 'init', 'groupstrackingzyx987_load_landing_page' );

// if function array_is_list does not exist, create a new one.
if ( ! function_exists( 'array_is_list' ) ) {
	/**
	 * Check if array is a list or an associate array
	 *
	 * @param array $arr an array.
	 *
	 * @return bool
	 * @since  1.0
	 */
	function array_is_list( array $arr ) {
		if ( array() === $arr ) {
			return true;
		}
		return array_keys( $arr ) === range( 0, count( $arr ) - 1 );
	}
}

// Add action to save the user info into the redis server cache.
add_action(
	'wp_ajax_groupstrackingzyx987_userinfo',
	'groupstrackingzyx987_userinfo'
);

/**
 * Save the user info into the redis server cache, then return the updated info
 * to the front end AJAX call. This is for the user landing page, not dashboard
 * admin page.
 *
 * @throws Exception If something is wrong.
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_userinfo() {
	check_ajax_referer(
		'groupstrackingzyx987_userinfo',
		'groupstrackingzyx987_hidden_security_userinfo'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		echo 'Invalid user info.';
		exit();
	}

	$groupid_temp = empty( $_POST['id'] )
		? 0 : wp_strip_all_tags( wp_unslash( $_POST['id'] ) );
	$groupid_temp = sanitize_text_field( $groupid_temp );
	$groupid      = intval( $groupid_temp );
	if ( $groupid <= 0 ) {
		$result           = array();
		$result['status'] = 'Invalid group id.';
		$result['data']   = array();
		echo esc_html( $result );
		exit();
	}

	// make sure the user id and the group id is in the _group_user_seeuser table.
	$usergroups = groupstrackingzyx987_get_groups_for_current_user( true );
	$allowed = false;
	foreach ( $usergroups as $group ) {
		if ( intval( $group['id'] ) == $groupid && 1 === intval( $group['status'] ) ) {
			$allowed = true;
			break;
		}
	}

	if ( ! $allowed ) {
		$result           = array();
		$result['status'] = 'User is not allowed to access this group';
		$result['data']   = array();
		header( 'Content-Type: application/json' );
		echo json_encode( $result );
		exit();
	}

	if ( ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$first_name  = get_user_meta(
			intval( $current_user->data->ID ),
			$key    = 'first_name',
			$single = true
		);
		$first_name  = str_replace( '|', '', $first_name );
		$last_name   = get_user_meta(
			intval( $current_user->data->ID ),
			$key    = 'last_name',
			$single = true
		);
		$last_name  = str_replace( '|', '', $last_name );
		$display_name = str_replace( '|', '', $current_user->display_name );
		$myname  = '';
		$pattern = '/[^0-9|[] a-zA-Z_]/';
		if ( empty( $first_name ) ) {
			if ( empty( $last_name ) ) {
				$myname = preg_replace( $pattern, '', $display_name . '|' . $current_user->data->ID );
			} else {
				$myname = preg_replace(
					$pattern,
					'',
					( $last_name . ' [' . $display_name . ']|' . $current_user->data->ID )
				);
			}
		} elseif ( empty( $last_name ) ) {
				$myname = preg_replace(
					$pattern,
					'',
					( $first_name . ' [' . $display_name . ']|' . $current_user->data->ID )
				);
		} else {
			$myname = preg_replace(
				$pattern,
				'',
				( $first_name . ' ' . $last_name . ' ['
				. $display_name . ']|' . $current_user->data->ID )
			);
		}
		$mylat_temp = empty( $_POST['lat'] )
			? 0 : wp_strip_all_tags( wp_unslash( $_POST['lat'] ) );
		$mylat_temp = sanitize_text_field( $mylat_temp );
		$mylat      = floatval( $mylat_temp );

		$mylong_temp = empty( $_POST['long'] )
			? 0 : wp_strip_all_tags( wp_unslash( $_POST['long'] ) );
		$mylong_temp = sanitize_text_field( $mylong_temp );
		$mylong      = floatval( $mylong_temp );

		try {
			$my_cache    = new Predis\Client();
			$groupid_str = strval( $groupid );
			$key_exists  = $my_cache->exists( $groupid_str );
			if ( 0 === $key_exists ) {
				$newvalue            = array();
				$newvalue[ $myname ] = strval( $mylong ) . '_' . strval( $mylat );
				$my_cache->set( $groupid_str, json_encode( $newvalue ) );
			} else {
				$value_str = $my_cache->get( $groupid_str );
				$value = json_decode( $value_str, true );
				if ( is_array( $value ) ) {
					// redis e.g. "333":["john|21"=>"12.005974_38.712776".
					// "tom|33"=>"16.802539,_39.315278"].
					$value[ $myname ] = strval( $mylong ) . '_' . strval( $mylat );
					$my_cache->set( $groupid_str, json_encode( $value ) );
				}
			}
			// get see userid from wp_groupstrackingzyx987_group_user_seeuser.
			global $wpdb;
			include_once ABSPATH . 'wp-admin/includes/upgrade.php';
			$table_name  = 'wp_groupstrackingzyx987_group_user_seeuser';
			$result2 = array();
			if ( $wpdb->use_mysqli ) {
				if ( $wpdb->dbh->connect_error ) {
					throw new Exception( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
				}
				$query = "SELECT seeuserid from $table_name "
					. ' WHERE groupid = ? and userid = ? ';
				$types           = '';
				$parameter_array = array( '' );
				$types             .= 'i';
				$parameter_array[]  = &$groupid;
				$types             .= 'i';
				$userid = intval( $current_user->data->ID );
				$parameter_array[]  = &$userid;
				$parameter_array[0] = $types;
				$stmt = $wpdb->dbh->prepare( $query );
				if ( $stmt ) {
					call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
					$stmt->execute();
					$myresult = $stmt->get_result();
					$result2   = false === $myresult ? array() :
							$myresult->fetch_all( MYSQLI_ASSOC );
					$stmt->close();
				} else {
					throw new Exception( "Error saving a group's users to database. query: " . $query );
				}
			} else {
				throw new Exception( 'This website can not use mysqli.' );
			}

			if ( ! empty( $result2 ) ) {
				$finalresult = array();
				foreach ( $result2 as $seeuser ) {
					$value_str = $my_cache->get( $groupid_str );
					$value = json_decode( $value_str, true );
					// ["john|21"=>"12.005974_38.712776","tom|33"=>"16.802539,_39.315278"].
					if ( is_array( $value ) ) {
						foreach ( $value as $k => $v ) {
							$key_arr = explode( '|', $k );
							if ( count( $key_arr ) === 2 ) {
								if ( intval( $key_arr[1] ) == intval( $current_user->data->ID )
									|| intval( $key_arr[1] ) == intval( $seeuser['seeuserid'] ) ) {
									$finalresult[ $k ] = $v;
								}
							}
						}
					}
				}
				$result           = array();
				$result['status'] = 'success';
				$result['data']   = json_encode( $finalresult );
				header( 'Content-Type: application/json' );
				echo json_encode( $result );
				exit();
			} else {
				$result           = array();
				$result['status'] = 'User is not allowed to access this group.';
				$result['data']   = array();
				header( 'Content-Type: application/json' );
				echo json_encode( $result );
				exit();
			}
		} catch ( Predis\Connection\ConnectionException $e ) {
			try {
				// try to restart the redis server.
				// get server OS type, start redis server command from constant table.
				$settings_temp = groupstrackingzyx987_get_all_settings( true );
				$settings      = array();
				$settings_temp_length = count( $settings_temp );
				for ( $i = 0; $i < $settings_temp_length; $i++ ) {
					$os_name       = 'WEB_SERVER_OPERATING_SYSTEM';
					$redis_command = 'REDIS_SERVER_START_COMMAND';
					if ( ( $settings_temp[ $i ] )->name === $os_name ) {
						$settings['WEB_SERVER_OPERATING_SYSTEM']
							= ( $settings_temp[ $i ] )->value;
					} elseif ( ( $settings_temp[ $i ] )->name === $redis_command ) {
						$settings['REDIS_SERVER_START_COMMAND']
							= ( $settings_temp[ $i ] )->value;
					}
				}
				$settings['WEB_SERVER_OPERATING_SYSTEM'] = null;
				$settings['REDIS_SERVER_START_COMMAND'] = null;
				if ( ( null !== $settings['REDIS_SERVER_START_COMMAND'] )
					&& ( trim( $settings['REDIS_SERVER_START_COMMAND'] ) !== '' )
				) {
					exec( trim( $settings['REDIS_SERVER_START_COMMAND'] ) );
				} else {
					$result           = array();
					$result['status'] = 'Redis server is not on. '
										. 'You can start the redis server '
										. 'manually and reload this page. Please see'
										. ' the documentation to know how to start '
										. 'the redis server manually.';
					$result['data']   = $e->getMessage();
					header( 'Content-Type: application/json' );
					echo json_encode( $result );
					exit();
				}

				$result           = array();
				$result['status'] = 'success';
				$result['data']   = array();
				header( 'Content-Type: application/json' );
				echo json_encode( $result );
				exit();
			} catch ( Exception $ex ) {
				$result           = array();
				$result['status'] = 'Failed trying to create and connect to '
					. 'redis server: ' . $ex->getMessage();
				$result['data']   = $ex->getMessage();
				header( 'Content-Type: application/json' );
				echo json_encode( $result );
				exit();
			}
		} catch ( Exception $e ) {
			$result           = array();
			$result['status'] = 'Fail: ' . get_class( $e ) . '-' . $e->getMessage();
			$result['data']   = $e->getMessage();
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	$msg = 'Invalid data.';
	groupstrackingzyx987_save_to_log_table(
		$msg,
		'Ajax post userinfo',
		'error',
		intval( $current_user->data->ID )
	);
	$result           = array();
	$result['status'] = 'Invalid data.';
	$result['data']   = array();
	echo esc_html( $result );
	exit();
}

// Add action for getting the seeusers for a group's user.
add_action(
	'wp_ajax_groupstrackingzyx987_updategroupusersseewhichusers_getseewhichusersforgroup',
	'groupstrackingzyx987_updategroupusersseewhichusers_getseewhichusersforgroup'
);

/**
 * Get the seeusers for a group's user, then return the users and group info to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_updategroupusersseewhichusers_getseewhichusersforgroup() {
	check_ajax_referer(
		'groupstrackingzyx987_updategroupusersseewhichusers_getseewhichusersforgroup',
		'groupstrackingzyx987_hidden_security_updategroupusersseewhichusers_getseewhichusersforgroup'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( null !== $current_user
		&& ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$groupid_temp = empty( $_POST['groupid'] )
			? '' : wp_strip_all_tags( wp_unslash( $_POST['groupid'] ) );
		$groupid_temp = sanitize_text_field( $groupid_temp );
		$groupid      = intval( $groupid_temp );

		$userid_temp = empty( $_POST['userid'] )
			? '' : wp_strip_all_tags( wp_unslash( $_POST['userid'] ) );
		$userid_temp = sanitize_text_field( $userid_temp );
		$userid      = intval( $userid_temp );

		if ( $groupid_temp == $_POST['groupid'] && $groupid > 0
			&& ( (string) (int) $groupid_temp == $groupid_temp )
			&& $userid_temp == $_POST['userid'] && $userid > 0
			&& ( (string) (int) $userid_temp == $userid_temp )
		) {
			global $wpdb;
			include_once ABSPATH . 'wp-admin/includes/upgrade.php';
			$table_name  = 'wp_groupstrackingzyx987_group_user_seeuser';
			if ( $wpdb->use_mysqli ) {
				if ( $wpdb->dbh->connect_error ) {
					die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
				}
				$query = "SELECT seeuserid from $table_name "
					. ' WHERE groupid = ? and userid = ? ';
				$types           = '';
				$parameter_array = array( '' );
				$types             .= 'i';
				$parameter_array[]  = &$groupid;
				$types             .= 'i';
				$parameter_array[]  = &$userid;
				$parameter_array[0] = $types;
				$stmt = $wpdb->dbh->prepare( $query );
				if ( $stmt ) {
					call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
					$stmt->execute();
					$myresult = $stmt->get_result();
					$result   = false === $myresult ? array() :
							$myresult->fetch_all( MYSQLI_ASSOC );
					$stmt->close();
					header( 'Content-Type: application/json' );
					echo json_encode( $result );
					exit();
				} else {
					$groupstracking_db_result .=
						"Error saving a group's users to database. query: " . $query;
					$result = array();
					header( 'Content-Type: application/json' );
					echo json_encode( $result );
					exit();
				}
			} else {
				$result = array();
				header( 'Content-Type: application/json' );
				echo json_encode( $result );
				exit();
			}
		}
	}
	$result = array();
	header( 'Content-Type: application/json' );
	echo json_encode( $result );
	exit();
}

/**
 * Update the users for a group, then show the success or error message.
 * This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_update_group_users_see_whichusers() {
	global $groupstracking_db_result;
	$mynonce = empty( $_POST['groupstrackingzyx987_hidden_security'] ) ? ''
		: wp_strip_all_tags(
			sanitize_text_field(
				wp_unslash( $_POST['groupstrackingzyx987_hidden_security'] )
			)
		);
	if ( wp_verify_nonce( $mynonce, 'groupstrackingzyx987_updateGroupUsersSeeWhichUsers' ) !== 1 ) {
		$groupstracking_db_result .= 'Invalid data. ';
		return;
	}
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		$groupstracking_db_result .= 'Invalid user info.';
		return;
	}
	if ( in_array( 'administrator', (array) $current_user->roles )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		$fail_counter = 0;
		$fail_counter2 = 0;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$table_name   = 'wp_groupstrackingzyx987_group_user_seeuser';

			$groupid_temp
				= empty( $_POST['groupstrackingzyx987_updategroupusersseewhichusersgroup'] ) ?
				'' :
			wp_strip_all_tags(
				wp_unslash(
					$_POST['groupstrackingzyx987_updategroupusersseewhichusersgroup']
				)
			);
			$groupid_temp = sanitize_text_field( $groupid_temp );
			$groupid      = intval( $groupid_temp );
			if ( $groupid <= 0 ) {
				$groupstracking_db_result .= 'Invalid group id. Not saved.';
				return;
			}

			$userid_temp
				= empty( $_POST['groupstrackingzyx987_updategroupusersseewhichusersuser'] ) ?
				'' :
			wp_strip_all_tags(
				wp_unslash(
					$_POST['groupstrackingzyx987_updategroupusersseewhichusersuser']
				)
			);
			$userid_temp = sanitize_text_field( $userid_temp );
			$userid      = intval( $userid_temp );

			$belongtogroup_temp
				= empty( $_POST['groupstrackingzyx987_belongtogroup'] ) ?
				'' :
			wp_strip_all_tags(
				wp_unslash(
					$_POST['groupstrackingzyx987_belongtogroup']
				)
			);
			$belongtogroup_temp = sanitize_text_field( $belongtogroup_temp );
			$belongtogroup = 'yes' === $belongtogroup_temp ? true : false;

			$query           = "DELETE FROM $table_name WHERE groupid = ? and userid = ?;";
			$types           = '';
			$parameter_array = array( '' );

			$types             .= 'i';
			$parameter_array[]  = &$groupid;

			$types             .= 'i';
			$parameter_array[]  = &$userid;

			$parameter_array[0] = $types;
			$stmt = $wpdb->dbh->prepare( $query );
			if ( $stmt ) {
				call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
				$stmt->execute();
			} else {
				$groupstracking_db_result .=
					"Error saving a group's users to database. query: " . $query;
			}
			if ( $belongtogroup ) {
				$seeuser_arr = array();
				if ( isset( $_POST['groupstrackingzyx987_updategroupusersseewhichusers_seeuser'] )
					&& is_array( $_POST['groupstrackingzyx987_updategroupusersseewhichusers_seeuser'] )
				) {
					$seeuser_arr = map_deep(
						wp_unslash(
							$_POST['groupstrackingzyx987_updategroupusersseewhichusers_seeuser']
						),
						'sanitize_text_field'
					);
					$seeuser_arr = array_map( 'wp_unslash', $seeuser_arr );
					$seeuser_arr = array_map( 'sanitize_text_field', $seeuser_arr );
					$seeuser_arr = array_map( 'wp_strip_all_tags', $seeuser_arr );
				}
				if ( is_array( $seeuser_arr ) && count( $seeuser_arr ) > 0
				) {
					foreach ( $seeuser_arr as $temp ) {
						$types              = '';
						$parameter_array    = array( '' );
						$seeuserid          = intval( $temp );
						$query              = "INSERT INTO $table_name "
								. '( groupid,userid,seeuserid,createtimeutc,status ) '
								. ' VALUES ( ?,?,?,UTC_TIMESTAMP(),1 );';
						$types             .= 'i';
						$parameter_array[]  = &$groupid;
						$types             .= 'i';
						$parameter_array[]  = &$userid;
						$types             .= 'i';
						$parameter_array[]  = &$seeuserid;
						$parameter_array[0] = $types;
						$stmt = $wpdb->dbh->prepare( $query );
						if ( $stmt ) {
							call_user_func_array(
								array( $stmt, 'bind_param' ),
								$parameter_array
							);
							$stmt->execute();
							if ( intval( $stmt->affected_rows ) !== 1 ) {
								$fail_counter++;
							}
						} else {
							$groupstracking_db_result .= "Error saving a group's users "
														. 'to database. query: ' . $query;
						}
					}
				} elseif ( ! isset(
					$_POST['groupstrackingzyx987_updategroupusersseewhichusers_seeuser']
				) ) {
						$types              = '';
						$parameter_array    = array( '' );
						$seeuserid          = intval( $temp );
						// If the user belongs to the group but there is no seeuser chosen.
						$query              = "INSERT INTO $table_name "
								. '( groupid,userid,seeuserid,createtimeutc,status ) '
								. ' VALUES ( ?,?,NULL,UTC_TIMESTAMP(),1 );';
						$types             .= 'i';
						$parameter_array[]  = &$groupid;
						$types             .= 'i';
						$parameter_array[]  = &$userid;
						$parameter_array[0] = $types;
						$stmt = $wpdb->dbh->prepare( $query );
					if ( $stmt ) {
							call_user_func_array(
								array( $stmt, 'bind_param' ),
								$parameter_array
							);
							$stmt->execute();
						if ( intval( $stmt->affected_rows ) !== 1 ) {
								$fail_counter2++;
						}
					} else {
							$groupstracking_db_result .= 'Error saving no seeuser '
														. 'to database. query: ' . $query;
					}
				}
			}
			$stmt->close();
		} else {
			$groupstracking_db_result = 'This website can not use mysqli.';
		}
		$groupstracking_db_result .= 'Success.';
		if ( $fail_counter > 0 ) {
			$groupstracking_db_result .= ' Insert into database table failed '
									  . $fail_counter . ' time(s).';
		}
		if ( $fail_counter2 > 0 ) {
			$groupstracking_db_result .= ' Insert into database table for'
									  . ' no seeuser failed '
									  . $fail_counter2 . ' time(s).';
		}
	} else {
		$groupstracking_db_result .= 'Invalid data.';
	}
}

/**
 * Strip all the back slashes from a string, then return the new string.
 *
 * @param string $str A string to be stripped all the back slashes.
 *
 * @return string
 * @since  1.0
 */
function groupstrackingzyx987_strip_all_back_slashes( $str ) {
	if ( null === $str ) {
		return '';
	}
	return str_replace( '\\', '', $str );
}

/**
 * Check if the current user can read items in the admin page, then return true
 * or false.
 * This is for the dashboard admin page.
 *
 * @return bool
 * @since  1.0
 */
function groupstrackingzyx987_user_can_read_in_admin_page() {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name   = 'wp_groupstrackingzyx987_users';
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		return false;
	}
	$userid  = intval( $current_user->data->ID );
	$results = array();
	if ( intval( $userid ) > 0 ) {
		$results = $wpdb->get_results(
			'SELECT * FROM wp_groupstrackingzyx987_users '
			. 'WHERE status = 1 and userid = ' . intval( $userid )
		);
		foreach ( $results as $result ) {
			foreach ( $result as $key => $value ) {
				$result->$key = deslash( $value );
			}
		}
	}
	if ( count( $results ) !== 1 ) {
		return false;
	}
	if ( '1' === $results[0]->canreadinadminpage ) {
		return true;
	}
	return false;
}

/**
 * Check if the current user can create items in the admin page, then return true
 * or false.
 * This is for the dashboard admin page.
 *
 * @return bool
 * @since  1.0
 */
function groupstrackingzyx987_user_can_create_in_admin_page() {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name   = 'wp_groupstrackingzyx987_users';
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		return false;
	}
	$userid  = intval( $current_user->data->ID );
	$results = array();
	if ( intval( $userid ) > 0 ) {
		$results = $wpdb->get_results(
			'SELECT * FROM wp_groupstrackingzyx987_users '
			. 'WHERE status = 1 and userid = ' . intval( $userid )
		);
		foreach ( $results as $result ) {
			foreach ( $result as $key => $value ) {
				$result->$key = deslash( $value );
			}
		}
	}
	if ( count( $results ) !== 1 ) {
		return false;
	}
	if ( '1' === $results[0]->cancreateinadminpage ) {
		return true;
	}
	return false;
}

/**
 * Check if the current user can edit items in the admin page, then return true
 * or false.
 * This is for the dashboard admin page.
 *
 * @return bool
 * @since  1.0
 */
function groupstrackingzyx987_user_can_edit_in_admin_page() {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name   = 'wp_groupstrackingzyx987_users';
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		return false;
	}
	$userid  = intval( $current_user->data->ID );
	$results = array();
	if ( intval( $userid ) > 0 ) {
		$results = $wpdb->get_results(
			'SELECT * FROM wp_groupstrackingzyx987_users '
			. 'WHERE status = 1 and userid = ' . intval( $userid )
		);
		foreach ( $results as $result ) {
			foreach ( $result as $key => $value ) {
				$result->$key = deslash( $value );
			}
		}
	}
	if ( count( $results ) !== 1 ) {
		return false;
	}
	if ( '1' === $results[0]->caneditinadminpage ) {
		return true;
	}
	return false;
}

/**
 * Add a group category, then show the success or error message.
 * This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_addgroupcategory() {
	global $groupstracking_db_result;
	$mynonce = empty( $_POST['groupstrackingzyx987_hidden_security'] ) ? ''
		: wp_strip_all_tags(
			sanitize_text_field(
				wp_unslash( $_POST['groupstrackingzyx987_hidden_security'] )
			)
		);
	if ( wp_verify_nonce( $mynonce, 'groupstrackingzyx987_addgroupcategory' ) !== 1 ) {
		$groupstracking_db_result .= 'Invalid data. ';
		return;
	}
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		$groupstracking_db_result .= 'Invalid user info.';
		return;
	}
	if ( ! groupstrackingzyx987_user_can_create_in_admin_page() ) {
		$groupstracking_db_result .= 'You are not authorized to create data in '
									. 'admin page. Please contact web admin. ';
		return;
	}
	if ( in_array( 'administrator', (array) $current_user->roles )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_groupcategory';
		$name        = isset( $_POST['groupstrackingzyx987_addgroupcategoryname'] )
			? trim(
				sanitize_text_field(
					wp_unslash( $_POST['groupstrackingzyx987_addgroupcategoryname'] )
				)
			) : '';
		$description = isset( $_POST['groupstrackingzyx987_addgroupcategorydescription'] )
			? trim(
				sanitize_text_field(
					wp_unslash( $_POST['groupstrackingzyx987_addgroupcategorydescription'] )
				)
			) : '';
		if ( '' === $name ) {
			$groupstracking_db_result .= 'Create a new group category: '
										. 'group category name is required.'
										. ' Not saved. ';
			return;
		}

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				'SELECT COUNT( * ) countresult FROM '
				. "$table_name WHERE name = ?"
			);
			$stmt->bind_param( 's', $name );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array() :
					$myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					$groupstracking_db_result .= 'Create a new group category: '
												. 'group category name "' . $name
												. '" already exists in the table. '
												. 'Not saved. ';
					return;
				}
			} else {
				$groupstracking_db_result .= 'Create a new group category:'
											. ' group category name "' . $name
											. '" query has error. Not saved. ';
				return;
			}

			$query           = 'INSERT INTO ' . $table_name
					. ' ( `name`,`description`,`createtimeutc` ) '
					. 'VALUES ( ?,?,UTC_TIMESTAMP() )';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 's';
			$parameter_array[] = &$name;

			$types            .= 's';
			$parameter_array[] = &$description;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->insert_id;
			$stmt->close();

			if ( $myresult <= 0 ) {
				$groupstracking_db_result .= 'Error adding a group category'
											. ' into table ' . $table_name . '. ';
				return;
			}
		} else {
			$groupstracking_db_result .= 'Mysqli is not supported by your system. ';
			return;
		}
		$groupstracking_db_result .= 'Success.';
	} else {
		$groupstracking_db_result .= 'Invalid data.';
	}
}

/**
 * Get all the group categories, then return the group categories details.
 *
 * @param bool $only_active Only get the active group categories or all the group
 *                       categories.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_all_groupcategories( $only_active = false ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name = 'wp_groupstrackingzyx987_groupcategory';
	if ( $only_active ) {
		$results = $wpdb->get_results(
			'SELECT * from wp_groupstrackingzyx987_groupcategory '
			. 'WHERE status = 1 order by name'
		);
	} else {
		$results = $wpdb->get_results(
			'SELECT * from '
			. 'wp_groupstrackingzyx987_groupcategory order by name'
		);
	}
	foreach ( $results as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}
	return $results;
}

// Add action for AJAX function groupstrackingzyx987_savegroupcategory.
add_action(
	'wp_ajax_groupstrackingzyx987_savegroupcategory',
	'groupstrackingzyx987_savegroupcategory'
);

/**
 * Save a group category, then return success or error message to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_savegroupcategory() {
	check_ajax_referer(
		'groupstrackingzyx987_savegroupcategory',
		'groupstrackingzyx987_hidden_security_savegroupcategory'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		echo 'Invalid user info.';
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_edit_in_admin_page() ) {
		echo 'You are not authorized to edit data in admin page.'
			. ' Please contact web admin.';
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$groupcategoryid_temp = empty( $_POST['id'] )
			? 0 : wp_strip_all_tags( wp_unslash( $_POST['id'] ) );
		$groupcategoryid_temp = sanitize_text_field( $groupcategoryid_temp );
		$groupcategoryid      = intval( $groupcategoryid_temp );

		if ( $groupcategoryid <= 0 || ( ! isset( $_POST['status'] ) )
			|| '' === $_POST['status']
		) {
			echo 'Invalid id.';
			exit();
		}

		$groupcategoryname_temp
			= isset( $_POST['name'] )
				? wp_strip_all_tags( wp_unslash( $_POST['name'] ) ) : '';
		$groupcategoryname_temp = sanitize_text_field( $groupcategoryname_temp );
		$groupcategoryname
		= groupstrackingzyx987_strip_all_back_slashes( $groupcategoryname_temp );

		$groupcategorydescription_temp
			= isset( $_POST['description'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['description'] ) ) : '';
		$groupcategorydescription_temp
			= sanitize_text_field( $groupcategorydescription_temp );
		$groupcategorydescription
		= groupstrackingzyx987_strip_all_back_slashes(
			$groupcategorydescription_temp
		);

		$groupcategorystatus_temp
			= isset( $_POST['status'] )
				? wp_strip_all_tags( wp_unslash( $_POST['status'] ) ) : '';
		$groupcategorystatus_temp = sanitize_text_field( $groupcategorystatus_temp );
		$groupcategorystatus      = '' === $groupcategorystatus_temp ? 0
		: intval( $groupcategorystatus_temp );

		if ( '' === $groupcategoryname && '' === $groupcategorydescription
			&& 0 !== $groupcategorystatus && 1 !== $groupcategorystatus
		) {
			echo 'Please enter a value.';
			exit();
		}
		if ( '' === $groupcategoryname || ( 0 !== $groupcategorystatus
			&& 1 !== $groupcategorystatus )
		) {
			echo 'Name and status are required.';
			exit();
		}
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_groupcategory';
		$finalresult = 'Success';
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				"SELECT COUNT( * ) countresult FROM $table_name "
				. ' WHERE name = ? and id != ?'
			);
			$stmt->bind_param( 'si', $groupcategoryname, $groupcategoryid );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					echo 'Edit a group category: group category name "'
					. esc_html( $groupcategoryname )
					. '" already exists in the table. Not saved.';
					exit();
				}
			} else {
				echo 'Edit a group category: group category name "'
				. esc_html( $groupcategoryname )
				. '" query has error. Not saved.';
				exit();
			}

			$stmt            = null;
			$sql_columns_array = array();
			if ( '' !== $rolename ) {
				$sql_columns_array['name|s'] = $groupcategoryname;
			}
			$sql_columns_array['description|s'] = $groupcategorydescription;
			if ( 0 === $groupcategorystatus || 1 === $groupcategorystatus ) {
				$sql_columns_array['status|i'] = $groupcategorystatus;
			}
			if ( count( $sql_columns_array ) > 0 ) {
				$query           = "UPDATE $table_name SET ";
				$types           = '';
				$parameter_array = array( '' );
				foreach ( $sql_columns_array as $key => $value ) {
					$temp = explode( '|', $key, 2 );

					$types .= $temp[1];
					$query .= ' ' . $temp[0] . ' = ?, ';
					if ( 'name' === $temp[0] ) {
						$parameter_array[] = &$groupcategoryname;
					} elseif ( 'description' === $temp[0] ) {
						$parameter_array[] = &$groupcategorydescription;
					} elseif ( 'status' === $temp[0] ) {
						$parameter_array[] = &$groupcategorystatus;
					}
				}
				$query             .= ' updatetimeutc = UTC_TIMESTAMP() WHERE id = ? ';
				$types             .= 'i';
				$parameter_array[]  = &$groupcategoryid;
				$parameter_array[0] = $types;
				$stmt               = $wpdb->dbh->prepare( $query );
				call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
				$stmt->execute();
				if ( $wpdb->dbh->errno > 0 || $stmt->errno > 0 ) {
					$finalresult = 'Edit group category failed';
				}
				$stmt->close();
			} else {
				$finalresult = 'Nothing is updated';
			}
			echo esc_html( $finalresult );
			exit();
		}
	}
	echo 'Invalid data.';
	exit();
}

/**
 * Add a group, then show the success or error message.
 * This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_add_group() {
	global $groupstracking_db_result;
	$mynonce = empty( $_POST['groupstrackingzyx987_hidden_security'] ) ? ''
		: wp_strip_all_tags(
			sanitize_text_field(
				wp_unslash( $_POST['groupstrackingzyx987_hidden_security'] )
			)
		);
	if ( wp_verify_nonce( $mynonce, 'groupstrackingzyx987_addGroup' ) !== 1 ) {
		$groupstracking_db_result .= 'Invalid data. ';
		return;
	}
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		$groupstracking_db_result .= 'Invalid user info.';
		return;
	}
	if ( ! groupstrackingzyx987_user_can_create_in_admin_page() ) {
		$groupstracking_db_result .= 'You are not authorized to create data'
			. ' in admin page. Please contact web admin.';
		return;
	}
	if ( in_array( 'administrator', (array) $current_user->roles )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name      = 'wp_groupstrackingzyx987_group';
		$name            = isset( $_POST['groupstrackingzyx987_addgroupname'] )
			? sanitize_text_field(
				wp_unslash(
					$_POST['groupstrackingzyx987_addgroupname']
				)
			) : '';
		$name            = groupstrackingzyx987_strip_all_back_slashes( $name );
		$description     = isset( $_POST['groupstrackingzyx987_addgroupdescription'] )
			? sanitize_text_field(
				wp_unslash( $_POST['groupstrackingzyx987_addgroupdescription'] )
			) : '';
		$description     = groupstrackingzyx987_strip_all_back_slashes( $description );
		$groupcategoryid = isset( $_POST['groupstrackingzyx987_addgroupcategory'] )
			? intval(
				sanitize_text_field(
					wp_unslash( $_POST['groupstrackingzyx987_addgroupcategory'] )
				)
			) : 0;

		if ( '' === $name || $groupcategoryid < 1 ) {
			$groupstracking_db_result .= 'Create a new group: group category '
			. 'and group name are required. Not saved. ';
			return;
		}
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				"SELECT COUNT( * ) countresult FROM $table_name "
				. 'WHERE name = ? and groupcategoryid = ?'
			);
			$stmt->bind_param( 'si', $name, $groupcategoryid );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
				: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					$groupstracking_db_result .= 'Create a new group: group name "'
					. $name
					. '" already exists for that group category in the table.'
					. ' Not saved. ';
					return;
				}
			} else {
				$groupstracking_db_result .= 'Create a new group: group name "'
				. $name . '" query has error. Not saved. ';
				return;
			}
			$query           = 'INSERT INTO '
			. $table_name
			. ' ( `groupcategoryid`,`name`,`description`,`createtimeutc` ) '
			. 'VALUES ( ?,?,?,UTC_TIMESTAMP() )';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 'i';
			$parameter_array[] = &$groupcategoryid;

			$types            .= 's';
			$parameter_array[] = &$name;

			$types            .= 's';
			$parameter_array[] = &$description;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->insert_id;
			$stmt->close();

			if ( $myresult <= 0 ) {
				$groupstracking_db_result .= 'Error adding a group into table '
				. $table_name . '. ';
				return;
			}
		} else {
			$groupstracking_db_result .= 'Mysqli is not supported by your system. ';
			return;
		}
		$groupstracking_db_result .= 'Success.';
	} else {
		$groupstracking_db_result .= 'Invalid data.';
	}
}

/**
 * Get all the groups, then return the groups details.
 *
 * @param bool $only_active Only get the active groups or all the groups.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_all_groups( $only_active = false ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name = 'wp_groupstrackingzyx987_group';
	if ( $only_active ) {
		$results = $wpdb->get_results(
			'SELECT * from wp_groupstrackingzyx987_group WHERE status = 1'
			. ' order by name'
		);
	} else {
		$results = $wpdb->get_results( 'SELECT * from wp_groupstrackingzyx987_group order by name' );
	}
	foreach ( $results as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}
	return $results;
}

/**
 * Get all the groups for the current user, then return the groups details.
 *
 * @param bool $only_active Only get the active groups or all the groups.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_groups_for_current_user( $only_active = false ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		return array();
		exit();
	}
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name  = 'wp_groupstrackingzyx987_group';
	$table_name2 = 'wp_groupstrackingzyx987_group_user_seeuser';
	$query = '';
	if ( $only_active ) {
		$query =
			'SELECT distinct a.id, a.name, a.status from '
			. "$table_name a JOIN $table_name2 b ON a.id = b.groupid"
			. ' WHERE a.status = 1 and b.status = 1 and b.userid = '
			. intval( $current_user->data->ID ) . ' order by a.name';
	} else {
		$query =
			'SELECT distinct a.id, a.name, a.status from '
			. "$table_name a JOIN $table_name2 b ON a.id = b.groupid"
			. ' WHERE b.userid = ' . intval( $current_user->data->ID )
			. ' order by a.name';
	}
	$stmt = $wpdb->dbh->prepare( $query );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$results   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	foreach ( $results as $result ) {
		foreach ( $result as $key => $value ) {
			$result[ $key ] = deslash( $value );
		}
	}
	return $results;
}

// Add action for saving a group.
add_action(
	'wp_ajax_groupstrackingzyx987_saveGroup',
	'groupstrackingzyx987_save_group'
);

/**
 * Save a group, then return success or error message to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_save_group() {
	check_ajax_referer(
		'groupstrackingzyx987_saveGroup',
		'groupstrackingzyx987_hidden_security_savegroup'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		echo 'Invalid user info.';
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_edit_in_admin_page() ) {
		echo 'You are not authorized to edit data in admin page.'
		. ' Please contact web admin.';
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$groupid_temp = empty( $_POST['id'] )
			? 0 : wp_strip_all_tags( wp_unslash( $_POST['id'] ) );
		$groupid_temp = sanitize_text_field( $groupid_temp );
		$groupid      = intval( $groupid_temp );

		if ( $groupid <= 0 || ( ! isset( $_POST['status'] ) ) || '' === $_POST['status'] ) {
			echo 'Invalid id.';
			exit();
		}

		$groupname_temp = isset( $_POST['name'] )
			? wp_strip_all_tags( wp_unslash( $_POST['name'] ) ) : '';
		$groupname_temp = sanitize_text_field( $groupname_temp );
		$groupname      = groupstrackingzyx987_strip_all_back_slashes( $groupname_temp );

		$groupdescription_temp
			= isset( $_POST['description'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['description'] ) ) : '';
		$groupdescription_temp = sanitize_text_field( $groupdescription_temp );
		$groupdescription
		= groupstrackingzyx987_strip_all_back_slashes( $groupdescription_temp );

		$groupcategoryid_temp = isset( $_POST['groupcategoryid'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['groupcategoryid'] ) ) : '';
		$groupcategoryid_temp = sanitize_text_field( $groupcategoryid_temp );
		$groupcategoryid      = '' === $groupcategoryid_temp ? 0
			: intval( $groupcategoryid_temp );

		$groupstatus_temp = isset( $_POST['status'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['status'] ) ) : '';
		$groupstatus_temp = sanitize_text_field( $groupstatus_temp );
		$groupstatus      = '' === $groupstatus_temp ? 0 : intval( $groupstatus_temp );

		if ( '' === $groupname && '' === $groupdescription && $groupcategoryid <= 0
			&& ( 0 !== $groupstatus && 1 !== $groupstatus )
		) {
			echo 'Please enter a value.';
			exit();
		}
		if ( '' === $groupname || ( 0 !== $groupstatus && 1 !== $groupstatus )
			|| $groupcategoryid <= 0
		) {
			echo 'Name, type category, and status are required.';
			exit();
		}

		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_group';
		$finalresult = 'Success';
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				'SELECT COUNT( * ) countresult FROM '
				. "$table_name WHERE name = ? and id != ?"
			);
			$stmt->bind_param( 'si', $groupname, $groupid );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
				: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					echo 'Edit a group: group name "' . esc_html( $groupname )
					. '" already exists in the table. Not saved.';
					exit();
				}
			} else {
				echo 'Edit a group: group name "' . esc_html( $groupname )
				. '" query has error. Not saved.';
				exit();
			}

			$stmt            = null;
			$sql_columns_array = array();
			if ( '' !== $rolename ) {
				$sql_columns_array['name|s'] = $groupname;
			}
			$sql_columns_array['description|s'] = $groupdescription;
			if ( $groupcategoryid > 0 ) {
				$sql_columns_array['groupcategoryid|i'] = $groupcategoryid;
			}
			if ( 0 === $groupstatus || 1 === $groupstatus ) {
				$sql_columns_array['status|i'] = $groupstatus;
			}
			if ( count( $sql_columns_array ) > 0 ) {
				$query           = "UPDATE $table_name SET ";
				$types           = '';
				$parameter_array = array( '' );
				foreach ( $sql_columns_array as $key => $value ) {
					$temp = explode( '|', $key, 2 );

					$types .= $temp[1];
					$query .= ' ' . $temp[0] . ' = ?, ';
					if ( 'name' === $temp[0] ) {
						$parameter_array[] = &$groupname;
					} elseif ( 'description' === $temp[0] ) {
						$parameter_array[] = &$groupdescription;
					} elseif ( 'groupcategoryid' === $temp[0] ) {
						if ( $groupcategoryid > 0 ) {
							$parameter_array[] = &$groupcategoryid;
						}
					} elseif ( 'status' === $temp[0] ) {
						$parameter_array[] = &$groupstatus;
					}
				}
				$query             .= ' updatetimeutc = UTC_TIMESTAMP() WHERE id = ? ';
				$types             .= 'i';
				$parameter_array[]  = &$groupid;
				$parameter_array[0] = $types;
				$stmt               = $wpdb->dbh->prepare( $query );
				call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
				$stmt->execute();
				if ( $wpdb->dbh->errno > 0 || $stmt->errno > 0 ) {
					$finalresult = 'Edit group failed';
				}
				$stmt->close();
			} else {
				$finalresult = 'Nothing is updated';
			}
			echo esc_html( $finalresult );
			exit();
		}
	}
	echo 'Invalid data.';
	exit();
}

/**
 * Add a role, then show the success or error message.
 * This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_add_role() {
	global $groupstracking_db_result;
	$mynonce = empty( $_POST['groupstrackingzyx987_hidden_security'] ) ? ''
		: wp_strip_all_tags(
			sanitize_text_field(
				wp_unslash( $_POST['groupstrackingzyx987_hidden_security'] )
			)
		);
	if ( wp_verify_nonce( $mynonce, 'groupstrackingzyx987_addRole' ) !== 1 ) {
		$groupstracking_db_result .= 'Invalid data. ';
		return;
	}
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		$groupstracking_db_result .= 'Invalid user info.';
		return;
	}
	if ( ! groupstrackingzyx987_user_can_create_in_admin_page() ) {
		$groupstracking_db_result .= 'You are not authorized to create '
		. 'data in admin page. Please contact web admin.';
		return;
	}
	if ( in_array( 'administrator', (array) $current_user->roles )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_role';
		$name        = isset( $_POST['groupstrackingzyx987_addrolename'] )
			? sanitize_text_field(
				wp_unslash(
					$_POST['groupstrackingzyx987_addrolename']
				)
			) : '';
		$name        = groupstrackingzyx987_strip_all_back_slashes( $name );
		$description
			= isset( $_POST['groupstrackingzyx987_addroledescription'] )
			? sanitize_text_field(
				wp_unslash(
					$_POST['groupstrackingzyx987_addroledescription']
				)
			) : '';
		$description = groupstrackingzyx987_strip_all_back_slashes( $description );
		if ( '' === $name ) {
			$groupstracking_db_result .= 'Create a new role: role name are '
			. 'required. Not saved. ';
			return;
		}
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				'SELECT COUNT( * ) countresult FROM '
				. "$table_name WHERE name = ? "
			);
			$stmt->bind_param( 's', $name );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					$groupstracking_db_result .= 'Create a new role: role name "'
					. $name . '" already exists in the table. Not saved. ';
					return;
				}
			} else {
				$groupstracking_db_result .= 'Create a new role: role name "'
				. $name . '" query has error. Not saved. ';
				return;
			}
			$query           = 'INSERT INTO ' . $table_name
			. ' ( `name`,`description`,`createtimeutc` ) '
			. 'VALUES ( ?,?,UTC_TIMESTAMP() )';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 's';
			$parameter_array[] = &$name;

			$types            .= 's';
			$parameter_array[] = &$description;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->insert_id;
			$stmt->close();

			if ( $myresult <= 0 ) {
				$groupstracking_db_result .= 'Error adding a role into table '
				. $table_name . '. ';
				return;
			}
		} else {
			$groupstracking_db_result .= 'Mysqli is not supported by your system. ';
			return;
		}
		$groupstracking_db_result .= 'Success.';
	} else {
		$groupstracking_db_result .= 'Invalid data.';
	}
}

// Add action for AJAX saving a role.
add_action(
	'wp_ajax_groupstrackingzyx987_saveRole',
	'groupstrackingzyx987_save_role'
);

/**
 * Save a role, then return success or error message to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_save_role() {
	check_ajax_referer(
		'groupstrackingzyx987_saveRole',
		'groupstrackingzyx987_hidden_security_saverole'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		echo 'Invalid user info.';
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_edit_in_admin_page() ) {
		echo 'You are not authorized to edit data in admin page.'
		. ' Please contact web admin.';
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$roleid_temp = empty( $_POST['id'] )
			? 0 : wp_strip_all_tags( wp_unslash( $_POST['id'] ) );
		$roleid_temp = sanitize_text_field( $roleid_temp );
		$roleid      = intval( $roleid_temp );

		if ( $roleid <= 0 || ( ! isset( $_POST['status'] ) )
			|| '' === $_POST['status'] ) {
			echo 'Invalid id.';
			exit();
		}

		$rolename_temp = isset( $_POST['name'] )
			? wp_strip_all_tags( wp_unslash( $_POST['name'] ) ) : '';
		$rolename_temp = sanitize_text_field( $rolename_temp );
		$rolename      = groupstrackingzyx987_strip_all_back_slashes( $rolename_temp );

		$roledescription_temp = isset( $_POST['description'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['description'] ) ) : '';
		$roledescription_temp = sanitize_text_field( $roledescription_temp );
		$roledescription
		= groupstrackingzyx987_strip_all_back_slashes( $roledescription_temp );

		$rolestatus_temp = isset( $_POST['status'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['status'] ) ) : '';
		$rolestatus_temp = sanitize_text_field( $rolestatus_temp );
		$rolestatus      = '' === $rolestatus_temp ? 0 : intval( $rolestatus_temp );

		if ( '' === $rolename && '' === $roledescription && 0 !== $rolestatus
			&& 1 !== $rolestatus
		) {
			echo 'Please enter a value.';
			exit();
		}
		if ( '' === $rolename || ( 0 !== $rolestatus && 1 !== $rolestatus ) ) {
			echo 'Name and status are required.';
			exit();
		}
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_role';
		$finalresult = 'Success';
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				'SELECT COUNT( * ) countresult FROM '
				. "$table_name WHERE name = ? and id != ?"
			);
			$stmt->bind_param( 'si', $departmentname, $departmentid );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					echo 'Edit a role: role name "' . esc_html( $rolename )
					. '" already exists in the table. Not saved.';
					exit();
				}
			} else {
				echo 'Edit a role: role name "' . esc_html( $rolename )
				. '" query has error. Not saved.';
				exit();
			}

			$stmt            = null;
			$sql_columns_array = array();
			if ( '' !== $rolename ) {
				$sql_columns_array['name|s'] = $rolename;
			}
			$sql_columns_array['description|s'] = $roledescription;
			if ( 0 === $rolestatus || 1 === $rolestatus ) {
				$sql_columns_array['status|i'] = $rolestatus;
			}
			if ( count( $sql_columns_array ) > 0 ) {
				$query           = "UPDATE $table_name SET ";
				$types           = '';
				$parameter_array = array( '' );
				foreach ( $sql_columns_array as $key => $value ) {
					$temp = explode( '|', $key, 2 );

					$types .= $temp[1];
					$query .= ' ' . $temp[0] . ' = ?, ';
					if ( 'name' === $temp[0] ) {
						$parameter_array[] = &$rolename;
					} elseif ( 'description' === $temp[0] ) {
						$parameter_array[] = &$roledescription;
					} elseif ( 'status' === $temp[0] ) {
						$parameter_array[] = &$rolestatus;
					}
				}
				$query             .= ' updatetimeutc = UTC_TIMESTAMP() WHERE id = ? ';
				$types             .= 'i';
				$parameter_array[]  = &$roleid;
				$parameter_array[0] = $types;
				$stmt               = $wpdb->dbh->prepare( $query );
				call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
				$stmt->execute();
				if ( $wpdb->dbh->errno > 0 || $stmt->errno > 0 ) {
					$finalresult = 'Edit role failed';
				}
				$stmt->close();
			} else {
				$finalresult = 'Nothing is updated';
			}
			echo esc_html( $finalresult );
			exit();
		}
	}
	echo 'Invalid data.';
	exit();
}

/**
 * Get all the roles, then return the roles details.
 *
 * @param bool $only_active Only get the active roles or all the roles.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_all_roles( $only_active = false ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name = 'wp_groupstrackingzyx987_role';
	if ( $only_active ) {
		$results = $wpdb->get_results(
			'SELECT * FROM '
			. ' wp_groupstrackingzyx987_role WHERE status = 1'
		);
	} else {
		$results = $wpdb->get_results(
			'SELECT * FROM '
			. 'wp_groupstrackingzyx987_role'
		);
	}
	foreach ( $results as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}
	return $results;
}

/**
 * Get all the WordPress users, then return the users details.
 *
 * @param bool $only_active Only get the active users or all the users.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_all_wpusers( $only_active = false ) {
	global $wpdb;
	global $groupstracking_db_result;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$prefix      = $wpdb->prefix;
	$table_name  = $prefix . 'users';
	$table_name2 = $prefix . 'usermeta';
	$query       = "SELECT u.*, concat( IFNULL( m.meta_value, '' ), ' ', "
			. "IFNULL( m2.meta_value, '' ) ) 'fullname' FROM $table_name u "
			. " LEFT JOIN $table_name2 m "
			. ' ON u.ID = m.user_id '
			. " AND m.meta_key = 'first_name' "
			. " LEFT JOIN $table_name2 m2 "
			. ' ON u.ID = m2.user_id '
			. " AND m2.meta_key = 'last_name' order by fullname";
	$stmt = $wpdb->dbh->prepare( $query );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$results   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	foreach ( $results as $result ) {
		foreach ( $result as $key => $value ) {
			$result[ $key ] = deslash( $value );
		}
	}
	return $results;
}

/**
 * Get all the users in the table wp_groupstrackingzyx987_users, then return
 * the users details.
 *
 * @param bool $only_active Only get the active users or all the users.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_all_users( $only_active = false ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name = 'wp_groupstrackingzyx987_users';
	if ( $only_active ) {
		$results = $wpdb->get_results(
			'SELECT * FROM '
			. 'wp_groupstrackingzyx987_users WHERE status = 1'
		);
	} else {
		$results = $wpdb->get_results(
			'SELECT * FROM wp_groupstrackingzyx987_users'
		);
	}
	foreach ( $results as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}
	return $results;
}

/**
 * Add a WordPress user into the wp_groupstrackingzyx987_users table, then show the
 * success or error message.
 * This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_add_user() {
	global $groupstracking_db_result;
	$mynonce = empty( $_POST['groupstrackingzyx987_hidden_security'] ) ? ''
		: wp_strip_all_tags(
			sanitize_text_field(
				wp_unslash( $_POST['groupstrackingzyx987_hidden_security'] )
			)
		);
	if ( wp_verify_nonce( $mynonce, 'groupstrackingzyx987_addUser' ) !== 1 ) {
		$groupstracking_db_result .= 'Invalid data. ';
		return;
	}
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		$groupstracking_db_result .= 'Invalid user info.';
		return;
	}
	if ( ! groupstrackingzyx987_user_can_create_in_admin_page() ) {
		$groupstracking_db_result .= 'You are not authorized to create data'
		. ' in admin page. Please contact web admin.';
		return;
	}
	if ( in_array( 'administrator', (array) $current_user->roles )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name = 'wp_groupstrackingzyx987_users';
		$firstname
		= isset( $_POST['groupstrackingzyx987_adduserfirstname'] )
			? trim(
				sanitize_text_field(
					wp_unslash( $_POST['groupstrackingzyx987_adduserfirstname'] )
				)
			) : '';
		$lastname
		= isset( $_POST['groupstrackingzyx987_adduserlastname'] )
			? trim(
				sanitize_text_field(
					wp_unslash( $_POST['groupstrackingzyx987_adduserlastname'] )
				)
			) : '';

		$userid_temp = empty( $_POST['groupstrackingzyx987_adduserid'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['groupstrackingzyx987_adduserid'] ) );
		$userid_temp = sanitize_text_field( $userid_temp );
		$userid      = intval( $userid_temp );

		$canreadinadminpage_temp
			= empty( $_POST['groupstrackingzyx987_addusercanreadinadminpage'] ) ? '0'
			: wp_strip_all_tags( wp_unslash( $_POST['groupstrackingzyx987_addusercanreadinadminpage'] ) );
		$canreadinadminpage_temp = sanitize_text_field( $canreadinadminpage_temp );
		$canreadinadminpage      = intval( $canreadinadminpage_temp );
		if ( -1 === $canreadinadminpage ) {
			$canreadinadminpage = 0;
		}

		$cancreateinadminpage_temp
			= empty( $_POST['groupstrackingzyx987_addusercancreateinadminpage'] ) ? '0'
			: wp_strip_all_tags( wp_unslash( $_POST['groupstrackingzyx987_addusercancreateinadminpage'] ) );
		$cancreateinadminpage_temp
			= sanitize_text_field( $cancreateinadminpage_temp );
		$cancreateinadminpage      = intval( $cancreateinadminpage_temp );
		if ( -1 === $cancreateinadminpage ) {
			$cancreateinadminpage = 0;
		}

		$caneditinadminpage_temp
			= empty( $_POST['groupstrackingzyx987_addusercaneditinadminpage'] ) ? '0'
			: wp_strip_all_tags( wp_unslash( $_POST['groupstrackingzyx987_addusercaneditinadminpage'] ) );
		$caneditinadminpage_temp = sanitize_text_field( $caneditinadminpage_temp );
		$caneditinadminpage      = intval( $caneditinadminpage_temp );
		if ( -1 === $caneditinadminpage ) {
			$caneditinadminpage = 0;
		}

		$canactivateinadminpage_temp
			= empty(
				$_POST['groupstrackingzyx987_addusercanactivateinadminpage']
			) ? '0'
			: wp_strip_all_tags(
				wp_unslash( $_POST['groupstrackingzyx987_addusercanactivateinadminpage'] )
			);
		$canactivateinadminpage_temp
			= sanitize_text_field( $canactivateinadminpage_temp );
		$canactivateinadminpage      = intval( $canactivateinadminpage_temp );
		if ( -1 === $canactivateinadminpage ) {
			$canactivateinadminpage = 0;
		}

		$candeactivateinadminpage_temp
			= empty(
				$_POST['groupstrackingzyx987_addusercandeactivateinadminpage']
			) ? '0'
			: wp_strip_all_tags(
				wp_unslash( $_POST['groupstrackingzyx987_addusercandeactivateinadminpage'] )
			);
		$candeactivateinadminpage_temp
			= sanitize_text_field( $candeactivateinadminpage_temp );
		$candeactivateinadminpage      = intval( $candeactivateinadminpage_temp );
		if ( -1 === $candeactivateinadminpage ) {
			$candeactivateinadminpage = 0;
		}

		$reportto_temp = empty( $_POST['groupstrackingzyx987_adduserreportto'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['groupstrackingzyx987_adduserreportto'] ) );
		$reportto_temp = sanitize_text_field( $reportto_temp );
		$reportto      = intval( $reportto_temp );

		$role_temp = empty( $_POST['groupstrackingzyx987_adduserrole'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['groupstrackingzyx987_adduserrole'] ) );
		$role_temp = sanitize_text_field( $role_temp );
		$role      = intval( $role_temp );
		if ( $role <= 0 ) {
			$role = null;
		}

		$department_temp
			= empty( $_POST['groupstrackingzyx987_adduserdepartment'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['groupstrackingzyx987_adduserdepartment'] ) );
		$department_temp = sanitize_text_field( $department_temp );
		$department      = intval( $department_temp );
		if ( $department <= 0 ) {
			$department = null;
		}

		$status_temp = isset( $_POST['groupstrackingzyx987_adduserstatus'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['groupstrackingzyx987_adduserstatus'] ) ) : '';
		$status_temp = sanitize_text_field( $status_temp );
		$status      = '' === $status_temp ? 0 : intval( $status_temp );
		if ( -1 === $status ) {
			$status = 1;
		}

		$email
			= isset( $_POST['groupstrackingzyx987_adduseremail'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adduseremail']
					)
				)
			) : '';
		if ( '' === $email ) {
			$email = null;
		}
		$phone
			= isset( $_POST['groupstrackingzyx987_adduserphone'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adduserphone']
					)
				)
			) : '';
		if ( '' === $phone ) {
			$phone = null;
		}
		$address
			= isset( $_POST['groupstrackingzyx987_adduseraddress'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adduseraddress']
					)
				)
			) : '';
		if ( '' === $address ) {
			$address = null;
		}
		$address2
			= isset( $_POST['groupstrackingzyx987_adduseraddress2'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adduseraddress2']
					)
				)
			) : '';
		if ( '' === $address2 ) {
			$address2 = null;
		}
		$city
			= isset( $_POST['groupstrackingzyx987_addusercity'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_addusercity']
					)
				)
			) : '';
		if ( '' === $city ) {
			$city = null;
		}
		$province
			= isset( $_POST['groupstrackingzyx987_adduserprovince'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adduserprovince']
					)
				)
			) : '';
		if ( '' === $province ) {
			$province = null;
		}
		$country
			= isset( $_POST['groupstrackingzyx987_addusercountry'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_addusercountry']
					)
				)
			) : '';
		if ( '' === $country ) {
			$country = null;
		}
		$zip
			= isset( $_POST['groupstrackingzyx987_adduserzip'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adduserzip']
					)
				)
			) : '';
		if ( '' === $zip ) {
			$zip = null;
		}
		$description
			= isset( $_POST['groupstrackingzyx987_adduserdescription'] )
			? trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adduserdescription']
					)
				)
			) : '';
		if ( '' === $description ) {
			$description = null;
		}

		if ( '' === $firstname || '' === $lastname || $userid <= 0
			|| $reportto <= 0
		) {
			$groupstracking_db_result .= 'Create a new user: User first name, '
			. 'last name, user id, and report to id are required. Not saved. ';
			return;
		}

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				"SELECT COUNT( * ) countresult FROM $table_name"
				. ' WHERE userid = ?'
			);
			$stmt->bind_param( 'i', $userid );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					$groupstracking_db_result .= 'Create a new user: user id '
					. $userid . ' already exists in the table. Not saved. ';
					return;
				}
			} else {
				$groupstracking_db_result .= 'Create a new user: user id '
				. $userid . ' query has error. Not saved. ';
				return;
			}

			$query           = "INSERT INTO $table_name"
			. ' ( `userid`,`firstname`,`lastname`,`phone`,`address`,`address2`,'
			. '`city`,`province`,`country`,`zip`,`reportto`,`email`,`description`,'
			. '`departmentid`,`roleid`,`canreadinadminpage`,`cancreateinadminpage`,'
			. '`caneditinadminpage`,`canactivateinadminpage`,'
			. '`candeactivateinadminpage`,`status`,`createtimeutc` ) '
			. 'VALUES ( ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,UTC_TIMESTAMP() )';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 'i';
			$parameter_array[] = &$userid;

			$types            .= 's';
			$parameter_array[] = &$firstname;

			$types            .= 's';
			$parameter_array[] = &$lastname;

			$types            .= 's';
			$parameter_array[] = &$phone;

			$types            .= 's';
			$parameter_array[] = &$address;

			$types            .= 's';
			$parameter_array[] = &$address2;

			$types            .= 's';
			$parameter_array[] = &$city;

			$types            .= 's';
			$parameter_array[] = &$province;

			$types            .= 's';
			$parameter_array[] = &$country;

			$types            .= 's';
			$parameter_array[] = &$zip;

			$types            .= 'i';
			$parameter_array[] = &$reportto;

			$types            .= 's';
			$parameter_array[] = &$email;

			$types            .= 's';
			$parameter_array[] = &$description;

			$types            .= 'i';
			$parameter_array[] = &$departmentid;

			$types            .= 'i';
			$parameter_array[] = &$roleid;

			$types            .= 'i';
			$parameter_array[] = &$canreadinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$cancreateinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$caneditinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$canactivateinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$candeactivateinadminpage;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->insert_id;
			$stmt->close();

			if ( $myresult <= 0 ) {
				$groupstracking_db_result .= 'Error adding a user into table '
				. $table_name . '. ';
				return;
			}
		} else {
			$groupstracking_db_result .= 'Mysqli is not supported by your system. ';
			return;
		}
		$groupstracking_db_result .= 'Success.';
	} else {
		$groupstracking_db_result .= 'Invalid data.';
	}
}

// Add action for AJAX saving a user.
add_action(
	'wp_ajax_groupstrackingzyx987_saveUser',
	'groupstrackingzyx987_save_user'
);

/**
 * Save a user in the table wp_groupstrackingzyx987_users, then return success
 * or error message to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_save_user() {
	check_ajax_referer(
		'groupstrackingzyx987_saveUser',
		'groupstrackingzyx987_hidden_security_saveuser'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		echo 'Invalid user info.';
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_edit_in_admin_page() ) {
		echo 'You are not authorized to edit data in admin page.'
			. ' Please contact web admin.';
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$firstname_temp = isset( $_POST['firstname'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['firstname'] ) ) : '';
		$firstname_temp = sanitize_text_field( $firstname_temp );
		$firstname      = groupstrackingzyx987_strip_all_back_slashes( $firstname_temp );

		$lastname_temp = isset( $_POST['lastname'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['lastname'] ) ) : '';
		$lastname_temp = sanitize_text_field( $lastname_temp );
		$lastname      = groupstrackingzyx987_strip_all_back_slashes( $lastname_temp );

		// record id.
		$id_temp = empty( $_POST['id'] )
			? 0 : wp_strip_all_tags( wp_unslash( $_POST['id'] ) );
		$id_temp = sanitize_text_field( $id_temp );
		$id      = intval( $id_temp );

		// new user id.
		$userid_temp = empty( $_POST['userid'] )
			? 0 : wp_strip_all_tags( wp_unslash( $_POST['userid'] ) );
		$userid_temp = sanitize_text_field( $userid_temp );
		$userid      = intval( $userid_temp );

		$reportto_temp = empty( $_POST['reportto'] ) ? 0
			: wp_strip_all_tags( wp_unslash( $_POST['reportto'] ) );
		$reportto_temp = sanitize_text_field( $reportto_temp );
		$reportto      = intval( $reportto_temp );

		$status_temp = isset( $_POST['status'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['status'] ) ) : '';
		$status_temp = sanitize_text_field( $status_temp );
		$status      = '' === $status_temp ? 0 : intval( $status_temp );

		if ( '' === $firstname || '' === $lastname || $id <= 0 || $userid <= 0
			|| $reportto <= 0 || ( 0 !== $status && 1 !== $status )
		) {
			echo 'First name, last name, user id, report to id,'
				. ' and status are required.';
			exit();
		}

		$canreadinadminpage_temp = empty( $_POST['canreadinadminpage'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['canreadinadminpage'] ) );
		$canreadinadminpage_temp = sanitize_text_field( $canreadinadminpage_temp );
		$canreadinadminpage      = intval( $canreadinadminpage_temp );
		if ( -1 === $canreadinadminpage ) {
			$canreadinadminpage = 0;
		}

		$cancreateinadminpage_temp = empty( $_POST['cancreateinadminpage'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['cancreateinadminpage'] ) );
		$cancreateinadminpage_temp
			= sanitize_text_field( $cancreateinadminpage_temp );
		$cancreateinadminpage      = intval( $cancreateinadminpage_temp );
		if ( -1 === $cancreateinadminpage ) {
			$cancreateinadminpage = 0;
		}

		$caneditinadminpage_temp = empty( $_POST['caneditinadminpage'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['caneditinadminpage'] ) );
		$caneditinadminpage_temp = sanitize_text_field( $caneditinadminpage_temp );
		$caneditinadminpage      = intval( $caneditinadminpage_temp );
		if ( -1 === $caneditinadminpage ) {
			$caneditinadminpage = 0;
		}

		$canactivateinadminpage_temp
			= empty( $_POST['canactivateinadminpage'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['canactivateinadminpage'] ) );
		$canactivateinadminpage_temp
			= sanitize_text_field( $canactivateinadminpage_temp );
		$canactivateinadminpage      = intval( $canactivateinadminpage_temp );
		if ( -1 === $canactivateinadminpage ) {
			$canactivateinadminpage = 0;
		}

		$candeactivateinadminpage_temp
			= empty( $_POST['candeactivateinadminpage'] ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['candeactivateinadminpage'] ) );
		$candeactivateinadminpage_temp
			= sanitize_text_field( $candeactivateinadminpage_temp );
		$candeactivateinadminpage      = intval( $candeactivateinadminpage_temp );
		if ( -1 === $candeactivateinadminpage ) {
			$candeactivateinadminpage = 0;
		}

		$roleid_temp = empty( $_POST['roleid'] )
			? 0 : wp_strip_all_tags( wp_unslash( $_POST['roleid'] ) );
		$roleid_temp = sanitize_text_field( $roleid_temp );
		$roleid      = intval( $roleid_temp );

		$departmentid_temp = empty( $_POST['departmentid'] ) ? 0
			: wp_strip_all_tags( wp_unslash( $_POST['departmentid'] ) );
		$departmentid_temp = sanitize_text_field( $departmentid_temp );
		$departmentid      = intval( $departmentid_temp );

		$email_temp = isset( $_POST['email'] )
			? wp_strip_all_tags( wp_unslash( $_POST['email'] ) ) : '';
		$email_temp = sanitize_text_field( $email_temp );
		$email      = groupstrackingzyx987_strip_all_back_slashes( $email_temp );

		$phone_temp = isset( $_POST['phone'] )
			? wp_strip_all_tags( wp_unslash( $_POST['phone'] ) ) : '';
		$phone_temp = sanitize_text_field( $phone_temp );
		$phone      = groupstrackingzyx987_strip_all_back_slashes( $phone_temp );

		$address_temp = isset( $_POST['address'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['address'] ) ) : '';
		$address_temp = sanitize_text_field( $address_temp );
		$address      = groupstrackingzyx987_strip_all_back_slashes( $address_temp );

		$address2_temp = isset( $_POST['address2'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['address2'] ) ) : '';
		$address2_temp = sanitize_text_field( $address2_temp );
		$address2      = groupstrackingzyx987_strip_all_back_slashes( $address2_temp );

		$city_temp = isset( $_POST['city'] )
			? wp_strip_all_tags( wp_unslash( $_POST['city'] ) ) : '';
		$city_temp = sanitize_text_field( $city_temp );
		$city      = groupstrackingzyx987_strip_all_back_slashes( $city_temp );

		$province_temp = isset( $_POST['province'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['province'] ) ) : '';
		$province_temp = sanitize_text_field( $province_temp );
		$province      = groupstrackingzyx987_strip_all_back_slashes( $province_temp );

		$country_temp = isset( $_POST['country'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['country'] ) ) : '';
		$country_temp = sanitize_text_field( $country_temp );
		$country      = groupstrackingzyx987_strip_all_back_slashes( $country_temp );

		$zip_temp = isset( $_POST['zip'] ) ? wp_strip_all_tags( wp_unslash( $_POST['zip'] ) ) : '';
		$zip_temp = sanitize_text_field( $zip_temp );
		$zip      = groupstrackingzyx987_strip_all_back_slashes( $zip_temp );

		$description_temp = isset( $_POST['description'] ) ?
			wp_strip_all_tags( wp_unslash( $_POST['description'] ) ) : '';
		$description_temp = sanitize_text_field( $description_temp );
		$description      = groupstrackingzyx987_strip_all_back_slashes( $description_temp );

		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_users';
		$finalresult = 'Success';
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				'SELECT COUNT( * ) countresult FROM '
				. "$table_name WHERE id = ? OR userid = ?"
			);
			$stmt->bind_param( 'ii', $id, $userid );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
				: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();
			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 1 !== $dbcount ) {
					echo esc_html( "Edit a user: id $id or user id $userid " )
					. esc_html( "record(s) exist( s ) $dbcount time( s ) in the " )
					. esc_html( "$table_name table. Not saved." );
					exit();
				}
			} else {
				echo esc_html( "Edit a user: id $id, user id $userid " )
					. 'query has error. Not saved.';
				exit();
			}

			$stmt            = null;
			$sql_columns_array = array();
			if ( '' !== $firstname ) {
				$sql_columns_array['firstname|s'] = $firstname;
			}
			if ( '' !== $lastname ) {
				$sql_columns_array['lastname|s'] = $lastname;
			}
			if ( $userid > 0 ) {
				$sql_columns_array['userid|i'] = $userid;
			}
			if ( $reportto > 0 ) {
				$sql_columns_array['reportto|i'] = $reportto;
			}
			if ( 0 === $canreadinadminpage || 1 === $canreadinadminpage ) {
				$sql_columns_array['canreadinadminpage|i'] = $canreadinadminpage;
			}
			if ( 0 === $cancreateinadminpage || 1 === $cancreateinadminpage ) {
				$sql_columns_array['cancreateinadminpage|i'] = $cancreateinadminpage;
			}
			if ( 0 === $caneditinadminpage || 1 === $caneditinadminpage ) {
				$sql_columns_array['caneditinadminpage|i'] = $caneditinadminpage;
			}
			if ( 0 === $canactivateinadminpage || 1 === $canactivateinadminpage ) {
				$sql_columns_array['canactivateinadminpage|i']
					= $canactivateinadminpage;
			}
			if ( 0 === $candeactivateinadminpage || 1 === $candeactivateinadminpage ) {
				$sql_columns_array['candeactivateinadminpage|i']
					= $candeactivateinadminpage;
			}
			$sql_columns_array['roleid|i']       = $roleid;
			$sql_columns_array['departmentid|i'] = $departmentid;
			$sql_columns_array['email|s']        = $email;
			$sql_columns_array['phone|s']        = $phone;
			$sql_columns_array['address|s']      = $address;
			$sql_columns_array['address2|s']     = $address2;
			$sql_columns_array['city|s']         = $city;
			$sql_columns_array['province|s']     = $province;
			$sql_columns_array['country|s']      = $country;
			$sql_columns_array['zip|s']          = $zip;
			$sql_columns_array['description|s']  = $description;
			if ( 0 === $status || 1 === $status ) {
				$sql_columns_array['status|i'] = $status;
			}

			if ( count( $sql_columns_array ) > 0 ) {
				$query           = "UPDATE $table_name SET ";
				$types           = '';
				$parameter_array = array( '' );
				foreach ( $sql_columns_array as $key => $value ) {
					$temp = explode( '|', $key, 2 );
					if ( 'roleid' === $temp[0]
						&& $sql_columns_array['roleid|i'] <= 0
					) {
						$query .= ' ' . $temp[0] . ' = null, ';
					} elseif ( 'departmentid' === $temp[0]
						&& $sql_columns_array['departmentid|i'] <= 0
					) {
						$query .= ' ' . $temp[0] . ' = null, ';
					} else {
						$types .= $temp[1];
						$query .= ' ' . $temp[0] . ' = ?, ';
					}

					if ( 'roleid' === $temp[0] ) {
						if ( $sql_columns_array['roleid|i'] > 0 ) {
							$parameter_array[] = &$sql_columns_array['roleid|i'];
						}
					} elseif ( 'departmentid' === $temp[0] ) {
						if ( $sql_columns_array['departmentid|i'] > 0 ) {
							$parameter_array[] = &$sql_columns_array['departmentid|i'];
						}
					} else {
						$parameter_array[] = &$sql_columns_array[ $key ];
					}
				}
				$query             .= ' updatetimeutc = UTC_TIMESTAMP() WHERE userid = ? ';
				$types             .= 'i';
				$parameter_array[]  = &$userid;
				$parameter_array[0] = $types;
				$stmt               = $wpdb->dbh->prepare( $query );
				call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
				$stmt->execute();
				if ( $wpdb->dbh->errno > 0 || $stmt->errno > 0 ) {
					$finalresult = 'Edit user failed';
				}
				$stmt->close();
			} else {
				$finalresult = 'Nothing is updated';
			}
			echo esc_html( $finalresult );
			exit();
		}
	}
	echo 'Invalid data.';
	exit();
}

// Add action for AJAX getting users.
add_action(
	'wp_ajax_groupstrackingzyx987_getUsers',
	'groupstrackingzyx987_get_users'
);

/**
 * Get the users list, then return the users info to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_get_users() {
	check_ajax_referer(
		'groupstrackingzyx987_getUsers',
		'groupstrackingzyx987_hidden_security_getusers'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_read_in_admin_page() ) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$temp = '';
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$storedprocedure_name = 'wp_groupstrackingzyx987_getUserList';

		$userid = ( ! isset( $_POST['userid'] ) ) ? '-1' : wp_strip_all_tags( wp_unslash( $_POST['userid'] ) );
		$userid = sanitize_text_field( $userid );
		$userid = intval( $userid );

		$userstatus = ( ! isset( $_POST['userstatus'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['userstatus'] ) );
		$userstatus = sanitize_text_field( $userstatus );
		$userstatus = intval( $userstatus );

		$amountperpage = empty( $_POST['amountperpage'] ) ? '10'
			: wp_strip_all_tags( wp_unslash( $_POST['amountperpage'] ) );
		$amountperpage = sanitize_text_field( $amountperpage );
		$amountperpage = intval( $amountperpage );
		if ( -1 === $amountperpage ) {
			$amountperpage = 10;
		}

		$pagenumber = empty( $_POST['pagenumber'] ) ? '1'
			: wp_strip_all_tags( wp_unslash( $_POST['pagenumber'] ) );
		$pagenumber = sanitize_text_field( $pagenumber );
		$pagenumber = intval( $pagenumber );

		$myoffset = ( $pagenumber - 1 ) * $amountperpage;

		$mysortby = empty( $_POST['sortby'] )
			? '' : wp_strip_all_tags( wp_unslash( $_POST['sortby'] ) );
		$mysortby = sanitize_text_field( $mysortby );
		$mysortby = '' === $mysortby ? 'id' : $mysortby;

		// This is order the SQL result asc or desc, not the order table.
		$myorder = empty( $_POST['order'] )
			? '' : wp_strip_all_tags( wp_unslash( $_POST['order'] ) );
		$myorder = sanitize_text_field( $myorder );
		$myorder = '' === $myorder ? 'asc' : $myorder;

		$userfullname = empty( $_POST['userfullname'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['userfullname'] ) );
		$userfullname = sanitize_text_field( $userfullname );
		$email        = empty( $_POST['email'] )
			? '' : wp_strip_all_tags( wp_unslash( $_POST['email'] ) );
		$email        = sanitize_text_field( $email );

		$reportto = ( ! isset( $_POST['reportto'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['reportto'] ) );
		$reportto = sanitize_text_field( $reportto );
		$reportto = intval( $reportto );

		$canreadinadminpage = ( ! isset( $_POST['canreadinadminpage'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['canreadinadminpage'] ) );
		$canreadinadminpage = sanitize_text_field( $canreadinadminpage );
		$canreadinadminpage = intval( $canreadinadminpage );
		if ( 0 !== $canreadinadminpage && 1 !== $canreadinadminpage
			&& -1 !== $canreadinadminpage
		) {
			$canreadinadminpage = -1;
		}

		$cancreateinadminpage = ( ! isset( $_POST['cancreateinadminpage'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['cancreateinadminpage'] ) );
		$cancreateinadminpage = sanitize_text_field( $cancreateinadminpage );
		$cancreateinadminpage = intval( $cancreateinadminpage );
		if ( 0 !== $cancreateinadminpage && 1 !== $cancreateinadminpage
			&& -1 !== $cancreateinadminpage
		) {
			$cancreateinadminpage = 0;
		}

		$caneditinadminpage = ( ! isset( $_POST['caneditinadminpage'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['caneditinadminpage'] ) );
		$caneditinadminpage = sanitize_text_field( $caneditinadminpage );
		$caneditinadminpage = intval( $caneditinadminpage );
		if ( 0 !== $caneditinadminpage && 1 !== $caneditinadminpage
			&& -1 !== $caneditinadminpage
		) {
			$caneditinadminpage = 0;
		}

		$canactivateinadminpage = ( ! isset( $_POST['canactivateinadminpage'] ) )
			? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['canactivateinadminpage'] ) );
		$canactivateinadminpage = sanitize_text_field( $canactivateinadminpage );
		$canactivateinadminpage = intval( $canactivateinadminpage );
		if ( 0 !== $canactivateinadminpage && 1 !== $canactivateinadminpage
			&& -1 !== $canactivateinadminpage
		) {
			$canactivateinadminpage = 0;
		}

		$candeactivateinadminpage
			= ( ! isset( $_POST['candeactivateinadminpage'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['candeactivateinadminpage'] ) );
		$candeactivateinadminpage = sanitize_text_field( $candeactivateinadminpage );
		$candeactivateinadminpage = intval( $candeactivateinadminpage );
		if ( 0 !== $candeactivateinadminpage && 1 !== $candeactivateinadminpage
			&& -1 !== $candeactivateinadminpage
		) {
			$candeactivateinadminpage = 0;
		}

		$roleid = ( ! isset( $_POST['roleid'] ) )
			? '-1' : wp_strip_all_tags( wp_unslash( $_POST['roleid'] ) );
		$roleid = sanitize_text_field( $roleid );
		$roleid = intval( $roleid );

		$departmentid = ( ! isset( $_POST['departmentid'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['departmentid'] ) );
		$departmentid = sanitize_text_field( $departmentid );
		$departmentid = intval( $departmentid );

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query           = 'CALL ' . $storedprocedure_name
			. '( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, @outvalue  );';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 'i';
			$parameter_array[] = &$pagenumber;

			$types            .= 'i';
			$parameter_array[] = &$amountperpage;

			$types            .= 'i';
			$parameter_array[] = &$myoffset;

			$types            .= 's';
			$parameter_array[] = &$mysortby;

			$types            .= 's';
			$parameter_array[] = &$myorder;

			$types            .= 'i';
			$parameter_array[] = &$userid;

			$types            .= 's';
			$parameter_array[] = &$userfullname;

			$types            .= 's';
			$parameter_array[] = &$email;

			$types            .= 'i';
			$parameter_array[] = &$reportto;

			$types            .= 'i';
			$parameter_array[] = &$canreadinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$cancreateinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$caneditinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$canactivateinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$candeactivateinadminpage;

			$types            .= 'i';
			$parameter_array[] = &$roleid;

			$types            .= 'i';
			$parameter_array[] = &$departmentid;

			$types            .= 'i'; // 0: inactive, 1: active, -1: both
			$parameter_array[] = &$userstatus;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$users    = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			$stmt2 = $wpdb->dbh->prepare( 'SELECT @outvalue' );
			$stmt2->execute();
			$myresult2   = $stmt2->get_result();
			$total_obj_arr = false === $myresult2 ? array()
			: $myresult2->fetch_all( MYSQLI_ASSOC );
			$stmt2->close();

			$total = '0';
			foreach ( $total_obj_arr[0] as $key => $value ) {
				if ( '@outvalue' === $key ) {
					$total = null === $value ? '0' : $value;
				}
			}
			foreach ( $users as $user ) {
				foreach ( $user as $key => $value ) {
					$user[ $key ] = null === $value ? '' : deslash( $value );
				}
			}
			$result          = array();
			$result['user']  = $users;
			$result['total'] = $total;
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	header( 'Content-Type: application/json' );
	echo json_encode( '{}' );
	exit();
}

// Add action for AJAX getting the group user seeuser list.
add_action(
	'wp_ajax_groupstrackingzyx987_get_group_users_seeusers',
	'groupstrackingzyx987_get_group_users_seeusers'
);

/**
 * Get the group user seeuser list, then return to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_get_group_users_seeusers() {
	check_ajax_referer(
		'groupstrackingzyx987_getgroupusersseeusers',
		'groupstrackingzyx987_hidden_security_getgroupusersseeusers'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_read_in_admin_page() ) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$temp = '';
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$storedprocedure_name = 'wp_groupstrackingzyx987_getGroupUserSeeuserList';

		$groupcategoryid = ( ! isset( $_POST['groupcategoryid'] ) )
			? '-1' : wp_strip_all_tags( wp_unslash( $_POST['groupcategoryid'] ) );
		$groupcategoryid = sanitize_text_field( $groupcategoryid );
		$groupcategoryid = intval( $groupcategoryid );

		$groupcategoryname = empty( $_POST['groupcategoryname'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['groupcategoryname'] ) );
		$groupcategoryname = sanitize_text_field( $groupcategoryname );

		$groupid = ( ! isset( $_POST['groupid'] ) )
			? '-1' : wp_strip_all_tags( wp_unslash( $_POST['groupid'] ) );
		$groupid = sanitize_text_field( $groupid );
		$groupid = intval( $groupid );

		$groupname = empty( $_POST['groupname'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['groupname'] ) );
		$groupname = sanitize_text_field( $groupname );

		$userid = ( ! isset( $_POST['userid'] ) )
			? '-1' : wp_strip_all_tags( wp_unslash( $_POST['userid'] ) );
		$userid = sanitize_text_field( $userid );
		$userid = intval( $userid );

		$userfullname = empty( $_POST['userfullname'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['userfullname'] ) );
		$userfullname = sanitize_text_field( $userfullname );

		$seeuserid = ( ! isset( $_POST['seeuserid'] ) )
			? '-1' : wp_strip_all_tags( wp_unslash( $_POST['seeuserid'] ) );
		$seeuserid = sanitize_text_field( $seeuserid );
		$seeuserid = intval( $seeuserid );

		$seeuserfullname = empty( $_POST['seeuserfullname'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['seeuserfullname'] ) );
		$seeuserfullname = sanitize_text_field( $seeuserfullname );

		$amountperpage = empty( $_POST['amountperpage'] ) ? '10'
			: wp_strip_all_tags( wp_unslash( $_POST['amountperpage'] ) );
		$amountperpage = sanitize_text_field( $amountperpage );
		$amountperpage = intval( $amountperpage );
		if ( -1 === $amountperpage ) {
			$amountperpage = 10;
		}

		$pagenumber = empty( $_POST['pagenumber'] ) ? '1'
			: wp_strip_all_tags( wp_unslash( $_POST['pagenumber'] ) );
		$pagenumber = sanitize_text_field( $pagenumber );
		$pagenumber = intval( $pagenumber );

		$myoffset = ( $pagenumber - 1 ) * $amountperpage;

		$mysortby = empty( $_POST['sortby'] ) ?
			'' : wp_strip_all_tags( wp_unslash( $_POST['sortby'] ) );
		$mysortby = sanitize_text_field( $mysortby );
		$mysortby = '' === $mysortby ? 'groupid' : $mysortby;

		// This is order the SQL result asc or desc, not the order table.
		$myorder = empty( $_POST['order'] ) ?
			'' : wp_strip_all_tags( wp_unslash( $_POST['order'] ) );
		$myorder = sanitize_text_field( $myorder );
		$myorder = '' === $myorder ? 'asc' : $myorder;

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query           = 'CALL ' . $storedprocedure_name
			. '( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, @outvalue  );';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 's';
			$prefix      = $wpdb->prefix;
			$parameter_array[] = &$prefix;

			$types            .= 'i';
			$parameter_array[] = &$pagenumber;

			$types            .= 'i';
			$parameter_array[] = &$amountperpage;

			$types            .= 'i';
			$parameter_array[] = &$myoffset;

			$types            .= 's';
			$parameter_array[] = &$mysortby;

			$types            .= 's';
			$parameter_array[] = &$myorder;

			$types            .= 'i';
			$parameter_array[] = &$groupcategoryid;

			$types            .= 's';
			$parameter_array[] = &$groupcategoryname;
			$types            .= 'i';

			$parameter_array[] = &$groupid;

			$types            .= 's';
			$parameter_array[] = &$groupname;

			$types            .= 'i';
			$parameter_array[] = &$userid;

			$types            .= 's';
			$parameter_array[] = &$userfullname;

			$types            .= 'i';
			$parameter_array[] = &$seeuserid;

			$types            .= 's';
			$parameter_array[] = &$seeuserfullname;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$users    = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			$stmt2 = $wpdb->dbh->prepare( 'SELECT @outvalue' );
			$stmt2->execute();
			$myresult2   = $stmt2->get_result();
			$total_obj_arr = false === $myresult2 ? array()
			: $myresult2->fetch_all( MYSQLI_ASSOC );
			$stmt2->close();

			$total = '0';
			foreach ( $total_obj_arr[0] as $key => $value ) {
				if ( '@outvalue' === $key ) {
					$total = null === $value ? '0' : $value;
				}
			}
			foreach ( $users as $user ) {
				foreach ( $user as $key => $value ) {
					$user[ $key ] = null === $value ? '' : deslash( $value );
				}
			}
			$result          = array();
			$result['user']  = $users;
			$result['total'] = $total;
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	header( 'Content-Type: application/json' );
	echo json_encode( '{}' );
	exit();
}

/**
 * Add a department, then show the success or error message.
 * This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_add_department() {
	global $groupstracking_db_result;
	$mynonce = empty( $_POST['groupstrackingzyx987_hidden_security'] ) ? ''
		: wp_strip_all_tags(
			sanitize_text_field(
				wp_unslash( $_POST['groupstrackingzyx987_hidden_security'] )
			)
		);
	if ( wp_verify_nonce( $mynonce, 'groupstrackingzyx987_addDepartment' ) !== 1 ) {
		$groupstracking_db_result .= 'Invalid data. ';
		return;
	}
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		$groupstracking_db_result .= 'Invalid user info.';
		return;
	}
	if ( ! groupstrackingzyx987_user_can_create_in_admin_page() ) {
		$groupstracking_db_result .= 'You are not authorized to create '
			. 'data in admin page. Please contact web admin.';
		return;
	}
	if ( in_array( 'administrator', (array) $current_user->roles )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_department';
		$name
			= empty( $_POST['groupstrackingzyx987_adddepartmentname'] ) ?
			'' : trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adddepartmentname']
					)
				)
			);
		$description
			= empty( $_POST['groupstrackingzyx987_adddepartmentdescription'] ) ?
			'' : trim(
				sanitize_text_field(
					wp_unslash(
						$_POST['groupstrackingzyx987_adddepartmentdescription']
					)
				)
			);

		if ( '' === $name ) {
			$groupstracking_db_result .= 'Create a new department: Department '
			. 'name is required. Not saved. ';
			return;
		}

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				'SELECT COUNT( * ) countresult FROM '
				. "$table_name WHERE name = ?"
			);
			$stmt->bind_param( 's', $name );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
				: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					$groupstracking_db_result .= 'Create a new department: '
					. 'department name "' . $name
					. '" already exists in the table. Not saved. ';
					return;
				}
			} else {
				$groupstracking_db_result .= 'Create a new department: '
				. 'department name "' . $name
				. '" query has error. Not saved. ';
				return;
			}

			$query           = 'INSERT INTO ' . $table_name
			. ' ( `name`,`description`,`createtimeutc` ) '
			. 'VALUES ( ?,?,UTC_TIMESTAMP() )';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 's';
			$parameter_array[] = &$name;

			$types            .= 's';
			$parameter_array[] = &$description;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->insert_id;
			$stmt->close();

			if ( $myresult <= 0 ) {
				$groupstracking_db_result .= 'Error adding a department into table '
				. $table_name . '. ';
				return;
			}
		} else {
			$groupstracking_db_result .= 'Mysqli is not supported by your system. ';
			return;
		}
		$groupstracking_db_result .= 'Success.';
	} else {
		$groupstracking_db_result .= 'Invalid data.';
	}
}

/**
 * Get all the settings, then return the settings details.
 *
 * @param bool $only_active Only get the active settings or all the settings.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_all_settings( $only_active = false ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name = 'wp_groupstrackingzyx987_constant';
	if ( $only_active ) {
		$results = $wpdb->get_results(
			'SELECT * from wp_groupstrackingzyx987_constant '
			. 'WHERE status = 1 order by name'
		);
	} else {
		$results = $wpdb->get_results(
			'SELECT * from wp_groupstrackingzyx987_constant '
			. ' order by name'
		);
	}
	foreach ( $results as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}
	return $results;
}

/**
 * Get all the departments, then return the departments details.
 *
 * @param bool $only_active Only get the active departments or all the
 *                       departments.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_all_departments( $only_active = false ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table_name = 'wp_groupstrackingzyx987_department';
	if ( $only_active ) {
		$results = $wpdb->get_results(
			'SELECT * from wp_groupstrackingzyx987_department '
			. ' WHERE status = 1 order by name'
		);
	} else {
		$results = $wpdb->get_results(
			'SELECT * from wp_groupstrackingzyx987_department '
			. ' order by name'
		);
	}
	foreach ( $results as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}
	return $results;
}

// add action for AJAX saving a department.
add_action(
	'wp_ajax_groupstrackingzyx987_saveDepartment',
	'groupstrackingzyx987_save_department'
);

/**
 * Save a department, then return success or error message to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_save_department() {
	check_ajax_referer(
		'groupstrackingzyx987_saveDepartment',
		'groupstrackingzyx987_hidden_security_savedepartment'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		echo 'Invalid user info.';
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_edit_in_admin_page() ) {
		echo 'You are not authorized to edit data in admin page.'
		. ' Please contact web admin.';
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$departmentid_temp = empty( $_POST['id'] ) ? 0 : wp_strip_all_tags( wp_unslash( $_POST['id'] ) );
		$departmentid_temp = sanitize_text_field( $departmentid_temp );
		$departmentid      = intval( $departmentid_temp );

		if ( $departmentid <= 0 || empty( $_POST['status'] )
			|| '' === $_POST['status']
		) {
			echo 'Invalid id.';
			exit();
		}

		$departmentname_temp = empty( $_POST['name'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['name'] ) );
		$departmentname_temp = sanitize_text_field( $departmentname_temp );
		$departmentname
		= groupstrackingzyx987_strip_all_back_slashes( $departmentname_temp );

		$departmentdescription_temp = empty( $_POST['description'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['description'] ) );
		$departmentdescription_temp
			= sanitize_text_field( $departmentdescription_temp );
		$departmentdescription
		= groupstrackingzyx987_strip_all_back_slashes( $departmentdescription_temp );

		$departmentstatus_temp = null === empty( $_POST['status'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['status'] ) );
		$departmentstatus_temp = sanitize_text_field( $departmentstatus_temp );
		$departmentstatus      = '' === $departmentstatus_temp ? 0
		: intval( $departmentstatus_temp );

		if ( '' === $departmentname && '' === $departmentdescription
			&& 0 !== $departmentstatus && 1 !== $departmentstatus
		) {
			echo 'Please enter a value.';
			exit();
		}
		if ( '' === $departmentname || ( 0 !== $departmentstatus
			&& 1 !== $departmentstatus )
		) {
			echo 'Name and status are required.';
			exit();
		}
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_department';
		$finalresult = 'Success';
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$stmt = $wpdb->dbh->prepare(
				'SELECT COUNT( * ) countresult FROM '
				. "$table_name WHERE name = ? and id != ?"
			);
			$stmt->bind_param( 'si', $departmentname, $departmentid );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$result   = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			if ( count( $result ) === 1 ) {
				$temp_row    = $result[0];
				$temp_result = $temp_row['countresult'];
				$dbcount     = null === $temp_result ? 0 : intval( $temp_result );
				if ( 0 !== $dbcount ) {
					echo 'Edit a department: department name "'
					. esc_html( $departmentnamename )
					. '" already exists in the table. Not saved.';
					exit();
				}
			} else {
				echo 'Edit a department: department name "'
				. esc_html( $departmentnamename )
				. '" query has error. Not saved.';
				exit();
			}

			$stmt            = null;
			$sql_columns_array = array();
			if ( '' !== $departmentname ) {
				$sql_columns_array['name|s'] = $departmentname;
			}
			$sql_columns_array['description|s'] = $departmentdescription;
			if ( 0 === $departmentstatus || 1 === $departmentstatus ) {
				$sql_columns_array['status|i'] = $departmentstatus;
			}
			if ( count( $sql_columns_array ) > 0 ) {
				$query           = "UPDATE $table_name SET ";
				$types           = '';
				$parameter_array = array( '' );
				foreach ( $sql_columns_array as $key => $value ) {
					$temp = explode( '|', $key, 2 );

					$types .= $temp[1];
					$query .= ' ' . $temp[0] . ' = ?, ';
					if ( 'name' === $temp[0] ) {
						$parameter_array[] = &$departmentname;
					} elseif ( 'description' === $temp[0] ) {
						$parameter_array[] = &$departmentdescription;
					} elseif ( 'status' === $temp[0] ) {
						$parameter_array[] = &$departmentstatus;
					}
				}
				$query             .= ' updatetimeutc = UTC_TIMESTAMP() WHERE id = ? ';
				$types             .= 'i';
				$parameter_array[]  = &$departmentid;
				$parameter_array[0] = $types;
				$stmt               = $wpdb->dbh->prepare( $query );
				call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
				$stmt->execute();
				if ( $wpdb->dbh->errno > 0 || $stmt->errno > 0 ) {
					$finalresult = 'Edit department failed';
				}
				$stmt->close();
			} else {
				$finalresult = 'Nothing is updated';
			}
			echo esc_html( $finalresult );
			exit();
		}
	}
	echo 'Invalid data.';
	exit();
}

// Add action for AJAX editing a constant value.
add_action(
	'wp_ajax_groupstrackingzyx987_edit_constantvalue',
	'groupstrackingzyx987_edit_constantvalue'
);

/**
 * Save a constant value into the constant table, then return success or error
 * message to the front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_edit_constantvalue() {
	check_ajax_referer(
		'groupstrackingzyx987_edit_constantvalue',
		'groupstrackingzyx987_hidden_security_editconstantvalue'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		echo 'Invalid user info.';
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_edit_in_admin_page() ) {
		echo 'You are not authorized to edit data in admin page.'
		. ' Please contact web admin.';
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$constantid_temp = empty( $_POST['id'] ) ? 0 : wp_strip_all_tags( wp_unslash( $_POST['id'] ) );
		$constantid_temp = sanitize_text_field( $constantid_temp );
		$constantid      = intval( $constantid_temp );

		if ( $constantid <= 0 || ( ! isset( $_POST['value'] ) ) ) {
			echo 'Invalid id.';
			exit();
		}

		$constantname_temp = empty( $_POST['name'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['name'] ) );
		$constantname_temp = sanitize_text_field( $constantname_temp );
		$constantname      = $constantname_temp;

		$constantvalue_temp = empty( $_POST['value'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['value'] ) );
		$constantvalue_temp = sanitize_text_field( $constantvalue_temp );
		$constantvalue      = $constantvalue_temp;

		$constantvalue2 = '';
		if ( '' === $constantvalue2 || null === $constantvalue2 ) {
			$constantvalue2 = '+00:00';
		}
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name  = 'wp_groupstrackingzyx987_constant';
		$finalresult = '';
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query           = "UPDATE $table_name SET value = ?, "
			. 'updatetimeutc = UTC_TIMESTAMP() WHERE id = ? ';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 's';
			$parameter_array[] = &$constantvalue;

			$types            .= 'i';
			$parameter_array[] = &$constantid;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			if ( $wpdb->dbh->errno > 0 || $stmt->errno > 0 ) {
				$finalresult .= 'Edit constant id: ' . $constantid . ' failed. ';
			}
			$stmt->close();

			if ( '' === $finalresult ) {
				$finalresult = 'Success';
			}
			echo esc_html( $finalresult );
			exit();
		} else {
			echo 'This website can not use mysqli. Please contact website admin.';
			exit();
		}
	}
	echo 'Invalid data.';
	exit();
}

// Add action for AJAX getting group categories.
add_action(
	'wp_ajax_groupstrackingzyx987_getGroupcategories',
	'groupstrackingzyx987_get_groupcategories_by_ajax'
);

/**
 * Get group categories, then return the group categories details to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_get_groupcategories_by_ajax() {
	check_ajax_referer(
		'groupstrackingzyx987_getGroupcategories',
		'groupstrackingzyx987_hidden_security_getgroupcategories'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_read_in_admin_page() ) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$temp = '';
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$storedprocedure_name = 'wp_groupstrackingzyx987_getgroupcategoryList';

		$groupcategorystatus = ( ! isset( $_POST['groupcategorystatus'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['groupcategorystatus'] ) );
		$groupcategorystatus = sanitize_text_field( $groupcategorystatus );
		$groupcategorystatus = intval( $groupcategorystatus );

		$amountperpage = empty( $_POST['amountperpage'] ) ? '10'
			: wp_strip_all_tags( wp_unslash( $_POST['amountperpage'] ) );
		$amountperpage = sanitize_text_field( $amountperpage );
		$amountperpage = intval( $amountperpage );
		if ( -1 === $amountperpage ) {
			$amountperpage = 10;
		}

		$pagenumber = empty( $_POST['pagenumber'] ) ? '1'
			: wp_strip_all_tags( wp_unslash( $_POST['pagenumber'] ) );
		$pagenumber = sanitize_text_field( $pagenumber );
		$pagenumber = intval( $pagenumber );

		$myoffset = ( $pagenumber - 1 ) * $amountperpage;

		$mysortby = empty( $_POST['sortby'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['sortby'] ) );
		$mysortby = sanitize_text_field( $mysortby );
		$mysortby = '' === $mysortby ? 'id' : $mysortby;

		// This is order the SQL result asc or desc, not the order table.
		$myorder = empty( $_POST['order'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['order'] ) );
		$myorder = sanitize_text_field( $myorder );
		$myorder = '' === $myorder ? 'asc' : $myorder;

		$searchwords = empty( $_POST['searchwords'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['searchwords'] ) );
		$searchwords = sanitize_text_field( $searchwords );

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query           = 'CALL ' . $storedprocedure_name
			. '( ?, ?, ?, ?, ?, ?, ?, @outvalue  );';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 'i';
			$parameter_array[] = &$pagenumber;

			$types            .= 'i';
			$parameter_array[] = &$amountperpage;

			$types            .= 'i';
			$parameter_array[] = &$myoffset;

			$types            .= 's';
			$parameter_array[] = &$mysortby;

			$types            .= 's';
			$parameter_array[] = &$myorder;

			$types            .= 's';
			$parameter_array[] = &$searchwords;

			$types            .= 'i'; // 0: inactive, 1: active, -1: both
			$parameter_array[] = &$groupcategorystatus;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult        = $stmt->get_result();
			$groupcategories = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			$stmt2 = $wpdb->dbh->prepare( 'SELECT @outvalue' );
			$stmt2->execute();
			$myresult2   = $stmt2->get_result();
			$total_obj_arr = false === $myresult2 ? array()
			: $myresult2->fetch_all( MYSQLI_ASSOC );
			$stmt2->close();

			$total = '0';
			foreach ( $total_obj_arr[0] as $key => $value ) {
				if ( '@outvalue' === $key ) {
					$total = null === $value ? '0' : $value;
				}
			}
			foreach ( $groupcategories as $groupcategory ) {
				foreach ( $groupcategory as $key => $value ) {
					$groupcategory[ $key ] = null === $value ? '' : deslash( $value );
				}
			}
			$result                  = array();
			$result['groupcategory'] = $groupcategories;
			$result['total']         = $total;
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	header( 'Content-Type: application/json' );
	echo json_encode( '{}' );
	exit();
}

// Add action for AJAX getting groups.
add_action(
	'wp_ajax_groupstrackingzyx987_getGroups',
	'groupstrackingzyx987_get_groups_by_ajax'
);

/**
 * Get groups, then return the groups details to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_get_groups_by_ajax() {
	check_ajax_referer(
		'groupstrackingzyx987_getGroups',
		'groupstrackingzyx987_hidden_security_getgroups'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_read_in_admin_page() ) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$temp = '';
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$storedprocedure_name = 'wp_groupstrackingzyx987_getGroupList';

		$groupstatus = ( ! isset( $_POST['groupstatus'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['groupstatus'] ) );
		$groupstatus = sanitize_text_field( $groupstatus );
		$groupstatus = intval( $groupstatus );

		$amountperpage = empty( $_POST['amountperpage'] ) ? '10'
			: wp_strip_all_tags( wp_unslash( $_POST['amountperpage'] ) );
		$amountperpage = sanitize_text_field( $amountperpage );
		$amountperpage = intval( $amountperpage );
		if ( -1 === $amountperpage ) {
			$amountperpage = 10;
		}

		$pagenumber = empty( $_POST['pagenumber'] ) ? '1'
			: wp_strip_all_tags( wp_unslash( $_POST['pagenumber'] ) );

		$pagenumber = sanitize_text_field( $pagenumber );
		$pagenumber = intval( $pagenumber );

		$myoffset = ( $pagenumber - 1 ) * $amountperpage;

		$mysortby = empty( $_POST['sortby'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['sortby'] ) );
		$mysortby = sanitize_text_field( $mysortby );
		$mysortby = '' === $mysortby ? 'id' : $mysortby;

		// This is order the SQL result asc or desc, not the order table.
		$myorder = empty( $_POST['order'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['order'] ) );
		$myorder = sanitize_text_field( $myorder );
		$myorder = '' === $myorder ? 'asc' : $myorder;

		$searchwords = empty( $_POST['searchwords'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['searchwords'] ) );
		$searchwords = sanitize_text_field( $searchwords );

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query           = 'CALL ' . $storedprocedure_name
				. '( ?, ?, ?, ?, ?, ?, ?, @outvalue  );';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 'i';
			$parameter_array[] = &$pagenumber;

			$types            .= 'i';
			$parameter_array[] = &$amountperpage;

			$types            .= 'i';
			$parameter_array[] = &$myoffset;

			$types            .= 's';
			$parameter_array[] = &$mysortby;

			$types            .= 's';
			$parameter_array[] = &$myorder;

			$types            .= 's';
			$parameter_array[] = &$searchwords;

			$types            .= 'i'; // 0: inactive, 1: active, -1: both
			$parameter_array[] = &$groupstatus;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$groups   = false === $myresult ? array()
				: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			$stmt2 = $wpdb->dbh->prepare( 'SELECT @outvalue' );
			$stmt2->execute();
			$myresult2   = $stmt2->get_result();
			$total_obj_arr = false === $myresult2 ? array()
				: $myresult2->fetch_all( MYSQLI_ASSOC );
			$stmt2->close();

			$total = '0';
			foreach ( $total_obj_arr[0] as $key => $value ) {
				if ( '@outvalue' === $key ) {
					$total = null === $value ? '0' : $value;
				}
			}
			foreach ( $groups as $group ) {
				foreach ( $group as $key => $value ) {
					$group[ $key ] = null === $value ? '' : deslash( $value );
				}
			}
			$result          = array();
			$result['group'] = $groups;
			$result['total'] = $total;
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	header( 'Content-Type: application/json' );
	echo json_encode( '{}' );
	exit();
}

// Add action for AJAX getting roles.
add_action(
	'wp_ajax_groupstrackingzyx987_getRoles',
	'groupstrackingzyx987_get_roles_by_ajax'
);

/**
 * Get roles, then return the roles details to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_get_roles_by_ajax() {
	check_ajax_referer(
		'groupstrackingzyx987_getRoles',
		'groupstrackingzyx987_hidden_security_getroles'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_read_in_admin_page() ) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$temp = '';
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$storedprocedure_name = 'wp_groupstrackingzyx987_getRoleList';

		$rolestatus = ( ! isset( $_POST['rolestatus'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['rolestatus'] ) );
		$rolestatus = sanitize_text_field( $rolestatus );
		$rolestatus = intval( $rolestatus );

		$amountperpage = empty( $_POST['amountperpage'] ) ? '10'
			: wp_strip_all_tags( wp_unslash( $_POST['amountperpage'] ) );
		$amountperpage = sanitize_text_field( $amountperpage );
		$amountperpage = intval( $amountperpage );
		if ( -1 === $amountperpage ) {
			$amountperpage = 10;
		}

		$pagenumber = empty( $_POST['pagenumber'] ) ? '1'
			: wp_strip_all_tags( wp_unslash( $_POST['pagenumber'] ) );

		$pagenumber = sanitize_text_field( $pagenumber );
		$pagenumber = intval( $pagenumber );

		$myoffset = ( $pagenumber - 1 ) * $amountperpage;

		$mysortby = empty( $_POST['sortby'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['sortby'] ) );
		$mysortby = sanitize_text_field( $mysortby );
		$mysortby = '' === $mysortby ? 'id' : $mysortby;

		// This is order the SQL result asc or desc, not the order table..
		$myorder = empty( $_POST['order'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['order'] ) );
		$myorder = sanitize_text_field( $myorder );
		$myorder = '' === $myorder ? 'asc' : $myorder;

		$searchwords = empty( $_POST['searchwords'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['searchwords'] ) );
		$searchwords = sanitize_text_field( $searchwords );

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query           = 'CALL ' . $storedprocedure_name
			. '( ?, ?, ?, ?, ?, ?, ?, @outvalue  );';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 'i';
			$parameter_array[] = &$pagenumber;

			$types            .= 'i';
			$parameter_array[] = &$amountperpage;

			$types            .= 'i';
			$parameter_array[] = &$myoffset;

			$types            .= 's';
			$parameter_array[] = &$mysortby;

			$types            .= 's';
			$parameter_array[] = &$myorder;

			$types            .= 's';
			$parameter_array[] = &$searchwords;

			$types            .= 'i'; // 0: inactive, 1: active, -1: both.
			$parameter_array[] = &$rolestatus;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$roles    = false === $myresult ? array()
				: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			$stmt2 = $wpdb->dbh->prepare( 'SELECT @outvalue' );
			$stmt2->execute();
			$myresult2   = $stmt2->get_result();
			$total_obj_arr = false === $myresult2 ? array()
			: $myresult2->fetch_all( MYSQLI_ASSOC );
			$stmt2->close();

			$total = '0';
			foreach ( $total_obj_arr[0] as $key => $value ) {
				if ( '@outvalue' === $key ) {
					$total = null === $value ? '0' : $value;
				}
			}
			foreach ( $roles as $role ) {
				foreach ( $role as $key => $value ) {
					$role[ $key ] = null === $value ? '' : deslash( $value );
				}
			}
			$result          = array();
			$result['role']  = $roles;
			$result['total'] = $total;
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	header( 'Content-Type: application/json' );
	echo json_encode( '{}' );
	exit();
}

// Add action for AJAX getting departments.
add_action(
	'wp_ajax_groupstrackingzyx987_getDepartments',
	'groupstrackingzyx987_get_departments_by_ajax'
);

/**
 * Get departments, then return the departments details to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_get_departments_by_ajax() {
	check_ajax_referer(
		'groupstrackingzyx987_getDepartments',
		'groupstrackingzyx987_hidden_security_getdepartments'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_read_in_admin_page() ) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$storedprocedure_name = 'wp_groupstrackingzyx987_getDepartmentList';

		$departmentstatus = ( ! isset( $_POST['departmentstatus'] ) ) ? '-1'
			: wp_strip_all_tags( wp_unslash( $_POST['departmentstatus'] ) );
		$departmentstatus = sanitize_text_field( $departmentstatus );
		$departmentstatus = intval( $departmentstatus );

		$amountperpage = empty( $_POST['amountperpage'] ) ? '10'
			: wp_strip_all_tags( wp_unslash( $_POST['amountperpage'] ) );
		$amountperpage = sanitize_text_field( $amountperpage );
		$amountperpage = intval( $amountperpage );
		if ( -1 === $amountperpage ) {
			$amountperpage = 10;
		}

		$pagenumber = empty( $_POST['pagenumber'] ) ? '1'
			: wp_strip_all_tags( wp_unslash( $_POST['pagenumber'] ) );

		$pagenumber = sanitize_text_field( $pagenumber );
		$pagenumber = intval( $pagenumber );

		$myoffset = ( $pagenumber - 1 ) * $amountperpage;

		$mysortby = empty( $_POST['sortby'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['sortby'] ) );
		$mysortby = sanitize_text_field( $mysortby );
		$mysortby = '' === $mysortby ? 'id' : $mysortby;

		// This is order the SQL result asc or desc, not the order table.
		$myorder = empty( $_POST['order'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['order'] ) );
		$myorder = sanitize_text_field( $myorder );
		$myorder = '' === $myorder ? 'asc' : $myorder;

		$searchwords = empty( $_POST['searchwords'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['searchwords'] ) );
		$searchwords = sanitize_text_field( $searchwords );

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query           = 'CALL ' . $storedprocedure_name
			. '( ?, ?, ?, ?, ?, ?, ?, @outvalue );';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 'i';
			$parameter_array[] = &$pagenumber;

			$types            .= 'i';
			$parameter_array[] = &$amountperpage;

			$types            .= 'i';
			$parameter_array[] = &$myoffset;

			$types            .= 's';
			$parameter_array[] = &$mysortby;

			$types            .= 's';
			$parameter_array[] = &$myorder;

			$types            .= 's';
			$parameter_array[] = &$searchwords;

			$types            .= 'i'; // 0: inactive, 1: active, -1: both.
			$parameter_array[] = &$departmentstatus;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult    = $stmt->get_result();
			$departments = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			$stmt2 = $wpdb->dbh->prepare( 'SELECT @outvalue' );
			$stmt2->execute();
			$myresult2   = $stmt2->get_result();
			$total_obj_arr = false === $myresult2 ? array()
			: $myresult2->fetch_all( MYSQLI_ASSOC );
			$stmt2->close();

			$total = '0';
			foreach ( $total_obj_arr[0] as $key => $value ) {
				if ( '@outvalue' === $key ) {
					$total = null === $value ? '0' : $value;
				}
			}
			foreach ( $departments as $department ) {
				foreach ( $department as $key => $value ) {
					$department[ $key ] = null === $value ? '' : deslash( $value );
				}
			}
			$result               = array();
			$result['department'] = $departments;
			$result['total']      = $total;
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	header( 'Content-Type: application/json' );
	echo json_encode( '{}' );
	exit();
}

// Add action for AJAX getting constants.
add_action(
	'wp_ajax_groupstrackingzyx987_get_constants',
	'groupstrackingzyx987_get_constants_by_ajax'
);

/**
 * Get constants, then return the constants details to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_get_constants_by_ajax() {
	check_ajax_referer(
		'groupstrackingzyx987_get_constants',
		'groupstrackingzyx987_hidden_security_getconstants'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table_name = 'wp_groupstrackingzyx987_constant';
		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query = "SELECT * FROM $table_name;";
			$stmt  = $wpdb->dbh->prepare( $query );
			$stmt->execute();
			$myresult  = $stmt->get_result();
			$constants = false === $myresult ? array()
				: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();
			$result             = array();
			$result['total']    = count( $constants );
			$result['constant'] = $constants;
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	header( 'Content-Type: application/json' );
	echo json_encode( '{}' );
	exit();
}

// Add action for AJAX getting logs.
add_action(
	'wp_ajax_groupstrackingzyx987_getLogs',
	'groupstrackingzyx987_get_logs_by_ajax'
);

/**
 * Get logs, then return the logs details to the
 * front end AJAX call. This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_get_logs_by_ajax() {
	check_ajax_referer(
		'groupstrackingzyx987_getLogs',
		'groupstrackingzyx987_hidden_security_getlogs'
	);
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ! groupstrackingzyx987_user_can_read_in_admin_page() ) {
		header( 'Content-Type: application/json' );
		echo json_encode( '{}' );
		exit();
	}
	if ( ( in_array( 'administrator', (array) $current_user->roles ) )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		$temp = '';
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table_name           = 'wp_groupstrackingzyx987_log';
		$storedprocedure_name = 'wp_groupstrackingzyx987_getLogList';

		$logstatus = ( ! isset( $_POST['logstatus'] ) ) ? '1'
			: wp_strip_all_tags( wp_unslash( $_POST['logstatus'] ) );
		$logstatus = sanitize_text_field( $logstatus );
		$logstatus = intval( $logstatus );

		$amountperpage = empty( $_POST['amountperpage'] ) ? '10'
			: wp_strip_all_tags( wp_unslash( $_POST['amountperpage'] ) );
		$amountperpage = sanitize_text_field( $amountperpage );
		$amountperpage = intval( $amountperpage );
		if ( -1 === $amountperpage ) {
			$amountperpage = 10;
		}

		$pagenumber = empty( $_POST['pagenumber'] ) ? '1'
			: wp_strip_all_tags( wp_unslash( $_POST['pagenumber'] ) );

		$pagenumber = sanitize_text_field( $pagenumber );
		$pagenumber = intval( $pagenumber );

		$myoffset = ( $pagenumber - 1 ) * $amountperpage;

		$mysortby = empty( $_POST['sortby'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['sortby'] ) );
		$mysortby = sanitize_text_field( $mysortby );
		$mysortby = '' === $mysortby ? 'id' : $mysortby;

		// This is order the SQL result asc or desc, not the order table..
		$myorder = empty( $_POST['order'] ) ? '' : wp_strip_all_tags( wp_unslash( $_POST['order'] ) );
		$myorder = sanitize_text_field( $myorder );
		$myorder = '' === $myorder ? 'desc' : $myorder;

		$searchwords = empty( $_POST['searchwords'] ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['searchwords'] ) );
		$searchwords = sanitize_text_field( $searchwords );

		$searchtype_temp = ( ! isset( $_POST['searchtype'] ) ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['searchtype'] ) );
		$searchtype      = sanitize_text_field( $searchtype_temp );
		if ( '-1' === $searchtype ) {
			$searchtype = '';
		}

		$processname_temp = ( ! isset( $_POST['processname'] ) ) ? ''
			: wp_strip_all_tags( wp_unslash( $_POST['processname'] ) );
		$processname      = sanitize_text_field( $processname_temp );
		if ( '-1' === $processname ) {
			$processname = '';
		}

		$userid_temp = ( ! isset( $_POST['userid'] ) ) ? '0'
			: wp_strip_all_tags( wp_unslash( $_POST['userid'] ) );
		$userid_temp = sanitize_text_field( $userid_temp );
		$userid      = intval( $userid_temp );
		if ( -1 === $userid ) {
			$userid = 0;
		}

		if ( $wpdb->use_mysqli ) {
			if ( $wpdb->dbh->connect_error ) {
				die( 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error ) );
			}
			$query           = 'CALL ' . $storedprocedure_name
			. '( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, @outvalue  );';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 'i';
			$parameter_array[] = &$pagenumber;

			$types            .= 'i';
			$parameter_array[] = &$amountperpage;

			$types            .= 'i';
			$parameter_array[] = &$myoffset;

			$types            .= 's';
			$parameter_array[] = &$mysortby;

			$types            .= 's';
			$parameter_array[] = &$myorder;

			$types            .= 's';
			$parameter_array[] = &$searchwords;

			$types            .= 's';
			$parameter_array[] = &$searchtype;

			$types            .= 's';
			$parameter_array[] = &$processname;

			$types            .= 'i';
			$parameter_array[] = &$userid;

			$types            .= 'i'; // 0: inactive, 1: active, -1: both
			$parameter_array[] = &$logstatus;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->get_result();
			$logs     = false === $myresult ? array()
			: $myresult->fetch_all( MYSQLI_ASSOC );
			$stmt->close();

			$stmt2 = $wpdb->dbh->prepare( 'SELECT @outvalue' );
			$stmt2->execute();
			$myresult2   = $stmt2->get_result();
			$total_obj_orr = false === $myresult2 ? array()
			: $myresult2->fetch_all( MYSQLI_ASSOC );
			$stmt2->close();
			$total = '0';
			foreach ( $total_obj_orr[0] as $key => $value ) {
				if ( '@outvalue' === $key ) {
					$total = null === $value ? '0' : $value;
				}
			}
			foreach ( $logs as $log ) {
				foreach ( $log as $key => $value ) {
					$log[ $key ] = null === $value ? '' : deslash( $value );
				}
			}
			$result          = array();
			$result['log']   = $logs;
			$result['total'] = $total;
			header( 'Content-Type: application/json' );
			echo json_encode( $result );
			exit();
		}
	}
	header( 'Content-Type: application/json' );
	echo json_encode( '{}' );
	exit();
}

/**
 * Drop and create all stored procedures, then show the success or error message.
 * This is for the dashboard admin page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_drop_all_storedprocedures() {
	global $groupstracking_db_result;
	$mynonce = empty( $_POST['groupstrackingzyx987_hidden_security'] ) ? ''
		: wp_strip_all_tags(
			sanitize_text_field(
				wp_unslash( $_POST['groupstrackingzyx987_hidden_security'] )
			)
		);
	if ( wp_verify_nonce(
		$mynonce,
		'groupstrackingzyx987_drop_all_storedprocedures'
	) !== 1
	) {
		$groupstracking_db_result .= 'Invalid data. ';
		return;
	}
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		$groupstracking_db_result .= 'Invalid user info.';
		return;
	}
	if ( ! groupstrackingzyx987_user_can_edit_in_admin_page() ) {
		$groupstracking_db_result .= 'You are not authorized to edit '
		. 'data in admin page. Please contact web admin.';
		return;
	}
	if ( in_array( 'administrator', (array) $current_user->roles )
		&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
		&& 'Y' === $_POST['groupstrackingzyx987_hidden']
	) {
		global $wpdb;
		include_once ABSPATH . 'wp-admin/includes/upgrade.php';
		groupstrackingzyx987_create_stored_procedure();
		$groupstracking_db_result .= 'Success.';
	} else {
		$groupstracking_db_result .= 'Invalid data.';
	}
}

/**
 * Show landing page.
 *
 * @return void
 * @since  1.0
 */
function groupstrackingzyx987_show_landing_page() {
	include_once __DIR__ . '/groupstrackingzyx987-landingpage.php';
}

/**
 * Save to the log table, then return the success or error message.
 * This is for the dashboard admin page.
 *
 * @param string $message     Message.
 * @param string $processname Process name.
 * @param string $type        Log type.
 * @param int    $userid      User id.
 *
 * @return string
 * @since  1.0
 */
function groupstrackingzyx987_save_to_log_table(
	$message,
	$processname = '',
	$type = 'info',
	$userid = null
) {
	global $wpdb;
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	if ( ! groupstrackingzyx987_user_can_edit_in_admin_page() ) {
		return 'You are not authorized to edit data in admin page. '
		. 'Please contact web admin.';
	}
	if ( $wpdb->use_mysqli ) {
		if ( $wpdb->dbh->connect_error ) {
			return 'Connection failed: ' . esc_html( $wpdb->dbh->connect_error );
		}
		$table_name = 'wp_groupstrackingzyx987_log';
		if ( null === $userid ) {
			$query           = 'INSERT INTO ' . $table_name
				. ' ( `processname`,`type`,`description`,`createtimeutc` ) '
				. 'VALUES ( ?,?,?,UTC_TIMESTAMP() )';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 's';
			$parameter_array[] = &$processname;

			$types            .= 's';
			$parameter_array[] = &$type;

			$types            .= 's';
			$parameter_array[] = &$message;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->insert_id;
			$stmt->close();
			if ( $myresult <= 0 ) {
				return 'Error adding a message into table ' . $table_name . '. ';
			}
			return 'Success';
		} else {
			$query           = 'INSERT INTO ' . $table_name
			. ' ( `processname`,`userid`,`type`,`description`,`createtimeutc` ) '
			. 'VALUES ( ?,?,?,?,UTC_TIMESTAMP() )';
			$stmt            = $wpdb->dbh->prepare( $query );
			$types           = '';
			$parameter_array = array( '' );

			$types            .= 's';
			$parameter_array[] = &$processname;

			$types            .= 'i';
			$userid2           = intval( $userid );
			$parameter_array[] = &$userid2;

			$types            .= 's';
			$parameter_array[] = &$type;

			$types            .= 's';
			$parameter_array[] = &$message;

			$parameter_array[0] = $types;
			call_user_func_array( array( $stmt, 'bind_param' ), $parameter_array );
			$stmt->execute();
			$myresult = $stmt->insert_id;
			$stmt->close();
			if ( $myresult <= 0 ) {
				return 'Error adding a message into table ' . $table_name . '. ';
			}
			return 'Success';
		}
	}
	return 'Mysqli is not supported.';
}

/**
 * Get all the log types, process names, and user ids, then return the details.
 *
 * @param bool $only_active Only get the active logs or all the logs.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_all_logtypes_processnames_userids( $only_active = true ) {
	global $wpdb;
	global $groupstracking_db_result;
	$results = array();
	include_once ABSPATH . 'wp-admin/includes/upgrade.php';
	if ( ! groupstrackingzyx987_user_can_read_in_admin_page() ) {
		return array();
	}
	$table_name = 'wp_groupstrackingzyx987_log';
	if ( $only_active ) {
		$results['type'] = $wpdb->get_results(
			'SELECT distinct type from '
			. 'wp_groupstrackingzyx987_log WHERE type is not null '
			. ' and status = 1 order by type'
		);
	} else {
		$results['type'] = $wpdb->get_results(
			'SELECT distinct type from '
			. 'wp_groupstrackingzyx987_log WHERE type is not null '
			. ' order by type'
		);
	}
	foreach ( $results['type'] as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}

	if ( $only_active ) {
		$results['processname'] = $wpdb->get_results(
			'SELECT distinct processname '
			. 'from wp_groupstrackingzyx987_log WHERE '
			. ' processname is not null and status = 1 '
			. 'order by processname'
		);
	} else {
		$results['processname'] = $wpdb->get_results(
			'SELECT distinct processname'
			. ' from wp_groupstrackingzyx987_log WHERE '
			. ' processname is not null order by processname'
		);
	}
	foreach ( $results['processname'] as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}

	if ( $only_active ) {
		$results['userid'] = $wpdb->get_results(
			'SELECT distinct userid from '
			. 'wp_groupstrackingzyx987_log WHERE '
			. ' userid is not null and status = 1 order by userid'
		);
	} else {
		$results['userid'] = $wpdb->get_results(
			'SELECT distinct userid from '
			. 'wp_groupstrackingzyx987_log WHERE '
			. ' userid is not null order by userid'
		);
	}
	foreach ( $results['userid'] as $result ) {
		foreach ( $result as $key => $value ) {
			$result->$key = deslash( $value );
		}
	}
	return $results;
}

/**
 * Get constant value by the name, then return the value.
 *
 * @param string $key The name of the constant.
 *
 * @return string
 * @since  1.0
 */
function groupstrackingzyx987_get_constants( $key ) {
	global $wpdb;
	$table_name_prefix = 'wp_groupstrackingzyx987';
	$table_name        = $table_name_prefix . '_constant';
	$stmt              = $wpdb->dbh->prepare(
		"SELECT value FROM $table_name "
		. ' WHERE name = ? LIMIT 1 '
	);
	$stmt->bind_param( 's', $key );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
	: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	if ( empty( $result ) ) {
		return '';
	} else {
		return $result[0]['value'];
	}
}

/**
 * Get associates for a manager, then return the associates array.
 *
 * @param int $managerid The manager id.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_associates_for_manager( $managerid ) {
	global $wpdb;
	$table_name_prefix = 'wp_groupstrackingzyx987';
	$table_name        = $table_name_prefix . '_users';
	$sql               = "SELECT userid from $table_name WHERE status = 1 and reportto = ? "
		. ' ORDER BY userid';
	$stmt              = $wpdb->dbh->prepare( $sql );
	$mymanagerid = intval( $managerid );
	$stmt->bind_param( 'i', $mymanagerid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	$associates = array();
	foreach ( $result as $temp ) {
		$associates[] = $temp['userid'];
	}
	return $associates;
}

/**
 * Get current user id, then return the id.
 *
 * @return int
 * @since  1.0
 */
function groupstrackingzyx987_get_uid() {
	$current_user = wp_get_current_user();
	if ( null === $current_user || null === $current_user->data->ID
		|| intval( $current_user->data->ID ) <= 0
	) {
		return 0;
	}
	return intval( $current_user->data->ID );
}

/**
 * Get the current user role name, then return the name.
 *
 * @return string
 * @since  1.0
 */
function groupstrackingzyx987_get_userrole_name() {
	global $wpdb;
	$table_name_prefix = 'wp_groupstrackingzyx987';
	$table_name        = $table_name_prefix . '_users';
	$table_name2       = $table_name_prefix . '_role';
	$sql               = "SELECT r.name as rolename FROM $table_name t LEFT JOIN "
		. "$table_name2 r ON r.id = t.roleid ";
	$sql              .= ' WHERE t.status = 1 AND t.userid = ? '
		. ' LIMIT 1';
	$stmt              = $wpdb->dbh->prepare( $sql );
	$myuid = groupstrackingzyx987_get_uid();
	$stmt->bind_param( 'i', $myuid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	if ( empty( $result ) ) {
		return '';
	} else {
		return $result[0]['rolename'];
	}
}

/**
 * Get associates and manager for the manager, then return the associates array.
 *
 * @param int $managerid The manager id.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_get_associates_and_self_for_manager( $managerid ) {
	global $wpdb;
	$table_name_prefix = 'wp_groupstrackingzyx987';
	$table_name        = $table_name_prefix . '_users';
	if ( intval( $managerid ) <= 0 ) {
		return array();
	}
	$sql  = "SELECT userid from $table_name WHERE status = 1 and reportto = ? "
		. ' ORDER BY userid';
	$stmt = $wpdb->dbh->prepare( $sql );
	$mymanagerid = intval( $managerid );
	$stmt->bind_param( 'i', $mymanagerid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();

	$users   = array();
	$users[] = $managerid;
	foreach ( $result as $temp ) {
		$users[] = $temp['useridid'];
	}
	return $users;
}

/**
 * Check if the user has associates, then return bool true or false.
 *
 * @param int $id The user id.
 *
 * @return bool
 * @since  1.0
 */
function groupstrackingzyx987_has_associates( $id ) {
	global $wpdb;
	$table_name_prefix = 'wp_groupstrackingzyx987';
	$table_name        = $table_name_prefix . '_users';
	if ( intval( $id ) <= 0 ) {
		return false;
	}
	$sql  = "SELECT userid from $table_name WHERE status = 1 AND reportto = ? "
		. ' ORDER BY userid';
	$stmt = $wpdb->dbh->prepare( $sql );
	$myid = intval( $id );
	$stmt->bind_param( 'i', $myid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	if ( count( $result ) ) {
		return true;
	}
	return false;
}

/**
 * Get current user user name, then return the user name.
 *
 * @return string
 * @since  1.0
 */
function groupstrackingzyx987_get_username() {
	global $wpdb;
	$table_name = $wpdb->prefix . 'users';
	$sql        = "SELECT user_login from $table_name WHERE id = ? "
		. ' LIMIT 1 ';
	$stmt       = $wpdb->dbh->prepare( $sql );
	$myuid = groupstrackingzyx987_get_uid();
	$stmt->bind_param( 'i', $myuid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	if ( empty( $result ) ) {
		return '';
	} else {
		return $result[0]['user_login'];
	}
}

/**
 * Get current user user role id, then return the user role id.
 *
 * @return int
 * @since  1.0
 */
function groupstrackingzyx987_get_userrole() {
	global $wpdb;
	$table_name_prefix = 'wp_groupstrackingzyx987';
	$table_name        = $table_name_prefix . '_users';
	$sql               = "SELECT roleid from $table_name WHERE status = 1 AND id = ? "
		. ' LIMIT 1 ';
	$stmt              = $wpdb->dbh->prepare( $sql );
	$myuid = groupstrackingzyx987_get_uid();
	$stmt->bind_param( 'i', $myuid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	if ( ! empty( $result ) && null !== $result[0]['roleid'] ) {
		return intval( $result[0]['roleid'] );
	} else {
		return 0;
	}
}

/**
 * Get current user email address, then return the user email address.
 *
 * @return string
 * @since  1.0
 */
function groupstrackingzyx987_get_user_email_address() {
	global $wpdb;
	$table_name = $wpdb->prefix . 'users';
	$sql        = "SELECT user_email from $table_name WHERE id = ? "
		. ' LIMIT 1 ';
	$stmt       = $wpdb->dbh->prepare( $sql );
	$myuid = groupstrackingzyx987_get_uid();
	$stmt->bind_param( 'i', $myuid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	if ( empty( $result ) ) {
		return '';
	} else {
		return $result[0]['user_email'];
	}
}

/**
 * Get current user manager id, then return the manager id.
 *
 * @return int
 * @since  1.0
 */
function groupstrackingzyx987_get_manager_uid() {
	global $wpdb;
	$table_name_prefix = 'wp_groupstrackingzyx987';
	$table_name        = $table_name_prefix . '_users';
	$sql               = "SELECT reportto from $table_name WHERE status = 1 AND id = ? "
		. ' LIMIT 1 ';
	$stmt              = $wpdb->dbh->prepare( $sql );
	$myuid = groupstrackingzyx987_get_uid();
	$stmt->bind_param( 'i', $myuid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	if ( empty( $result ) ) {
		return 0;
	} else {
		return intval( $result[0]['reportto'] );
	}
}

/**
 * Get current user manager email address, then return the manager email address.
 *
 * @return string
 * @since  1.0
 */
function groupstrackingzyx987_get_manager_email_address() {
	global $wpdb;
	$table_name_prefix = 'wp_groupstrackingzyx987';
	$table_name        = $table_name_prefix . '_users';
	$sql               = "SELECT a.email FROM $table_name t LEFT JOIN "
		. "$table_name a ON t.reportto = a.id ";
	$sql              .= ' WHERE a.status = 1 AND t.status = 1 AND t.userid = ? '
		. ' LIMIT 1 ';
	$stmt              = $wpdb->dbh->prepare( $sql );
	$myuid = groupstrackingzyx987_get_uid();
	$stmt->bind_param( 'i', $myuid );
	$stmt->execute();
	$myresult = $stmt->get_result();
	$result   = false === $myresult ? array()
		: $myresult->fetch_all( MYSQLI_ASSOC );
	$stmt->close();
	if ( empty( $result ) ) {
		return '';
	} else {
		return $result[0]['email'];
	}
}

/**
 * Remove associates from the user array, then return the array.
 *
 * @param int   $userid user id.
 * @param array $users  users array.
 *
 * @return array
 * @since  1.0
 */
function groupstrackingzyx987_remove_associates_from_user_array( $userid, $users ) {
	$associates_arr = groupstrackingzyx987_get_associates_for_manager( intval( $userid ) );
	$users_arr      = explode( ',', $users );
	$temp           = array();
	foreach ( $users_arr as $k ) {
		if ( ! in_array( $k, $associates_arr ) ) {
			$temp[] = $k;
		}
	}
	return implode( ',', $temp );
}

/**
 * Check if user has the role, then return bool true or false.
 *
 * @param int    $user_id   The user id.
 * @param string $role_name The role name.
 *
 * @return bool
 * @since  1.0
 */
function groupstrackingzyx987_user_has_role( $user_id, $role_name ) {
	$user_meta  = get_userdata( $user_id );
	$user_roles = $user_meta->roles;
	return in_array( $role_name, $user_roles );
}
