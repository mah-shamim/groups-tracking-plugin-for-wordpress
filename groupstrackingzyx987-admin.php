<?php
/**
 * Description: admin page for the groups tracking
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

global $wpdb;
if ( function_exists( 'mysqli_connect' ) && ! $wpdb->use_mysqli ) {
	?>
	<div class="nomysqli" style="color:#721c24;background-color:#f8d7da;">
	<p><strong>
	<?php
	esc_html_e(
		'Bad news. Mysqli is NOT used in your WordPress. So this plugin can NOT be used for your website.'
	);

	?>
	</strong></p></div>
	<?php
	exit;
} else if ( ! function_exists( 'mysqli_connect' ) && ! $wpdb->use_mysqli ) {
	?>
	<div class="nomysqli" style="color:#721c24;background-color:#f8d7da;">
	<p><strong>
	<?php
	esc_html_e(
		'Bad news. Mysqli does NOT exist in your WordPress. So this plugin can NOT be used for your website.'
	);
	?>
	</strong></p></div>
	<?php
	exit;
}
global $groupstracking_db_result;
global $user_ID;
$groupstracking_db_result = null;
$timezone = '';
if ( null === wp_get_current_user() || null === ( wp_get_current_user() )->data->ID
	|| intval( ( wp_get_current_user() )->data->ID ) <= 0
) {
	echo 'Invalid User.';
	exit;
}
$userdetails = groupstrackingzyx987_get_one_user( intval( ( wp_get_current_user() )->data->ID ) );
if ( 1 !== intval( $userdetails[0]['canreadinadminpage'] ) ) {
	?>
	<p style="color:red;">You are not authorized to read this page. Please contact web admin.</p>
	<?php
	exit;
}

if ( $user_ID && in_array( 'administrator', (array) ( wp_get_current_user() )->roles )
	&& ( ! empty( $_POST['groupstrackingzyx987_hidden'] ) )
	&& 'Y' === $_POST['groupstrackingzyx987_hidden']
) {
	$groupstracking_db_result = '';

	if ( isset( $_POST['Submit'] ) && 'Create Group Category' === $_POST['Submit'] ) {
		groupstrackingzyx987_addgroupcategory();
	} elseif ( isset( $_POST['Submit'] ) && 'Create Group' === $_POST['Submit'] ) {
		groupstrackingzyx987_add_group();
	} elseif ( isset( $_POST['Submit'] ) && 'Create Role' === $_POST['Submit'] ) {
		groupstrackingzyx987_add_role();
	} elseif ( isset( $_POST['Submit'] ) && 'Create Department' === $_POST['Submit'] ) {
		groupstrackingzyx987_add_department();
	} elseif ( isset( $_POST['Submit'] ) && 'Create User' === $_POST['Submit'] ) {
		groupstrackingzyx987_add_user();
	} elseif ( isset( $_POST['Submit'] ) && 'Recreate all the stored procedures' === $_POST['Submit'] ) {
		groupstrackingzyx987_drop_all_storedprocedures();
	} elseif ( isset( $_POST['Submit'] ) && 'Update A Group User Can See Which Users' === $_POST['Submit'] ) {
		$mynonce = empty( $_POST['groupstrackingzyx987_hidden_security'] ) ? ''
			: wp_strip_all_tags(
				sanitize_text_field(
					wp_unslash( $_POST['groupstrackingzyx987_hidden_security'] )
				)
			);
		if ( wp_verify_nonce( $mynonce, 'groupstrackingzyx987_updateGroupUsersSeeWhichUsers' ) !== 1 ) {
			echo 'Invalid data. ';
			exit;
		}
		groupstrackingzyx987_update_group_users_see_whichusers();
	}
}

$allgroupcategories = groupstrackingzyx987_get_all_groupcategories();
$activegroupcategories = groupstrackingzyx987_get_all_groupcategories( true );
$allgroups = groupstrackingzyx987_get_all_groups();
$activegroups = groupstrackingzyx987_get_all_groups( true );
$all_wp_users = groupstrackingzyx987_get_all_wpusers();
$active_wp_users = groupstrackingzyx987_get_all_wpusers( true );
$allusers = groupstrackingzyx987_get_all_users();
$activeusers = groupstrackingzyx987_get_all_users( true );
$allroles = groupstrackingzyx987_get_all_roles();
$activeroles = groupstrackingzyx987_get_all_roles( true );
$alldepartments = groupstrackingzyx987_get_all_departments();
$activedepartments = groupstrackingzyx987_get_all_departments( true );

$log_arr = groupstrackingzyx987_get_all_logtypes_processnames_userids();
$log_groups = $log_arr['type'];
$log_processnames = $log_arr['processname'];
$log_userids = $log_arr['userid'];

if ( null !== $groupstracking_db_result ) {
	?>
	<div class="updated" style="
	<?php
	echo ( '' === $groupstracking_db_result
	|| strtolower( $groupstracking_db_result ) === 'success. '
	|| strtolower( $groupstracking_db_result ) === 'success.'
	|| strtolower( $groupstracking_db_result ) === 'success' ) ?
	'color:#155724;background-color:#d4edda;'
	: 'color:#721c24;background-color:#f8d7da;';
	?>
">
	<p><strong>
	<?php
	echo ( '' === $groupstracking_db_result ? esc_html_e( 'Saved.' )
	: esc_html( sanitize_text_field( $groupstracking_db_result ) ) );
	?>
</strong></p></div>
	<?php
}

wp_enqueue_script( 'jquery' );
wp_enqueue_script( 'jquery-ui-core' );
wp_enqueue_script( 'jquery-ui-tabs' );
wp_enqueue_script( 'jquery-ui-datepicker' );
wp_enqueue_script( 'jquery-ui-dialog' );
wp_enqueue_style( 'wp-jquery-ui-dialog' );
wp_enqueue_script(
	'custom-script-bootstrap',
	plugins_url( 'bootstrap/js/bootstrap.min.js', __FILE__ )
);
wp_enqueue_style(
	'custom-style-bootstrap',
	plugins_url( 'bootstrap/css/bootstrap.min.css', __FILE__ )
);

wp_enqueue_style( 'custom-style-jqueryui', plugins_url( 'css/jquery-ui.css', __FILE__ ) );
wp_enqueue_style( 'custom-style-groupstracking', plugins_url( 'css/groupstracking.css', __FILE__ ) );
?>
<noscript>Your browser does not support JavaScript! 
Please enable Javascript in your browser and refresh the page!</noscript>
<script>
var isloading = true;
var mediummodalElementContainer = "<div id='mymediummodal' style='display:none;' title=''></div>";
var largemodalElementContainer = "<div id='mylargemodal' data-bs-backdrop='static' " 
+ "data-bs-keyboard='false' class='modal fade' style='z-index: 99999 !important;background-color:white;min-width:100% !important;width:100% !important;height:100% !important;overflow:auto;padding:0px !important;' title='' role='dialog'></div>";
var VISIT_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_visit = 1, pg_onload_admin_visit = 1;
var VISITDETAILS_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_visitdetails = 1, pg_onload_admin_visitdetails = 1;
var GROUPCATEGORY_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_groupcategory = 1, pg_onload_admin_groupcategory = 1;
var GROUP_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_group = 1, pg_onload_admin_group = 1;
var ROLE_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_role = 1, pg_onload_admin_role = 1;
var DEPARTMENT_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_department = 1, pg_onload_admin_department = 1;
var USER_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_user = 1;
var GROUPUSERSEEUSER_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_groupuserseeuser = 1;
var LOG_ITEMS_PER_PAGE_PRESET_VALUE = '10';
var totalpagenumber_onload_admin_log = 1, pg_onload_admin_log = 1;

function groupstrackingzyx987_validString(mystring) {
	if (typeof mystring === 'undefined' || mystring === null) {
		return '';
	}
	return mystring; 
}

function groupstrackingzyx987_isEnterSpaceEvent(event) {
	if (event.type === 'keydown') {
		var code = event.charCode || event.keyCode;
		if (code === 32 || code === 13) {
			event.preventDefault();
			return true;
		}
	}
	return false;
}

function groupstrackingzyx987_isClickEnterSpaceEvent(event) {
	if (event.type === 'click') {
		return true;
	} else if (event.type === 'keydown') {
		var code = event.charCode || event.keyCode;
		if (code === 32 || code === 13) {
			event.preventDefault();
			return true;
		}
	}
	return false;
}

//a - amount per page; o - order (asc, desc); pg - page number; st - sortby; n - search visitor name; r - search visit reason;status - visit status
//f - from date; t - to date;
function groupstrackingzyx987_createPagination(totalpagenumber, topagenumber, itemname) {
	if (totalpagenumber !== parseInt(totalpagenumber, 10) || topagenumber !== parseInt(topagenumber, 10)) {jQuery('div.master_pwrapper > div.master_mypagination').html('');return;}
	var temp = '<ul class="pagination">',i;
	if (topagenumber > totalpagenumber) {topagenumber = 1;totalpagenumber=1;}
	if (totalpagenumber < 7) {
		if (topagenumber===1) {
			temp += '<li class="page-item disabled"><a class="page-link" aria-label="previous page, button is disabled" role="img" ><span aria-hidden="true">&laquo;</span></a></li>';
		} else {
			temp += '<li class="page-item prev"><a class="page-link" tabindex="0" aria-label="previous page" role="img" ><span aria-hidden="true">&laquo;</span></a></li>';
		}
		for(i=1;i<=totalpagenumber;i++) {
			temp += '<li' + (topagenumber===i ? ' class="page-item active" ' : ' class="page-item" ') + '><a class="page-link" role="button" tabindex="0" >' + i + '</a></li>';
		}
		if (topagenumber===totalpagenumber) {
			temp += '<li class="page-item disabled"><a class="page-link" aria-label="next page, button is disabled" role="img" ><span aria-hidden="true">&raquo;</span></a></li>';
		} else {
			temp += '<li class="page-item next"><a class="page-link" tabindex="0" aria-label="next page" role="img" ><span aria-hidden="true">&raquo;</span></a></li>';
		}
	} else if (topagenumber < 4) {
		if (topagenumber===1) {
			temp += '<li class="page-item disabled"><a class="page-link" aria-label="previous page, button is disabled" role="img" ><span aria-hidden="true">&laquo;</span></a></li>';
		} else {
			temp += '<li class="page-item prev"><a class="page-link" tabindex="0" aria-label="previous page" role="img" ><span aria-hidden="true">&laquo;</span></a></li>';
		}
		for(i=1;i<=5;i++) {
			temp += '<li' + (topagenumber===i ? ' class="page-item active" ' : ' class="page-item" ') + '><a class="page-link" role="button" tabindex="0" >' + i + '</a></li>';
		}
		temp += ((totalpagenumber - topagenumber) > 3) ? '<li class="page-item noborder"><a class="page-link" >...</a></li>' : '';
		if (topagenumber===totalpagenumber) {
			temp += '<li class="page-item active" ><a class="page-link" role="button" tabindex="0" >' + totalpagenumber + '</a></li><li class="page-item disabled"><a class="page-link" aria-label="next page, button is disabled" role="img" ><span aria-hidden="true">&raquo;</span></a></li>';
		} else {
			temp += '<li class="page-item"><a class="page-link" role="button" tabindex="0" >' + totalpagenumber + '</a></li><li class="page-item next"><a class="page-link" tabindex="0" aria-label="next page" role="img" ><span aria-hidden="true">&raquo;</span></a></li>';
		}
	} else if (topagenumber < (totalpagenumber - 2)) {
		if (topagenumber===1) {
			temp += '<li class="page-item disabled"><a class="page-link" aria-label="previous page, button is disabled" role="img" ><span aria-hidden="true">&laquo;</span></a></li><li class="page-item active" ><a class="page-link" role="button" tabindex="0" >1</a></li>';
		} else {
			temp += '<li class="page-item prev"><a class="page-link" tabindex="0" aria-label="previous page" role="img" ><span aria-hidden="true">&laquo;</span></a></li><li class="page-item"><a class="page-link" role="button" tabindex="0" >1</a></li>';
		}
		temp += (topagenumber > 4) ? '<li class="page-item noborder"><a class="page-link" >...</a></li>' : '';
		for(i=(topagenumber-2);i<=((topagenumber+2)>(totalpagenumber-1) ? (totalpagenumber-1) : (topagenumber+2));i++) {
			temp += '<li' + (topagenumber===i ? ' class="page-item active" ' : ' class="page-item" ') + '><a class="page-link" role="button" tabindex="0" >' + i + '</a></li>';
		}
		temp += ((totalpagenumber - topagenumber) > 3) ? '<li class="page-item noborder"><a class="page-link" >...</a></li>' : '';
		if (topagenumber===totalpagenumber) {
			temp += '<li class="page-item active"><a class="page-link" role="button" tabindex="0" >' + totalpagenumber + '</a></li><li class="page-item disabled"><a class="page-link" aria-label="next page, button is disabled" role="img" ><span aria-hidden="true">&raquo;</span></a></li>';
		} else {
			temp += '<li class="page-item"><a class="page-link" role="button" tabindex="0" >' + totalpagenumber + '</a></li><li class="page-item next"><a class="page-link" tabindex="0" aria-label="next page" role="img" ><span aria-hidden="true">&raquo;</span></a></li>';
		}
	} else if (topagenumber >= (totalpagenumber - 2)) {
		if (topagenumber===1) {
			temp += '<li class="page-item disabled"><a class="page-link" aria-label="previous page, button is disabled" role="img" ><span aria-hidden="true">&laquo;</span></a></li>';
		} else {
			temp += '<li class="page-item prev"><a class="page-link" tabindex="0" aria-label="previous page" role="img" ><span aria-hidden="true">&laquo;</span></a></li>';
		}
		temp += '<li' + (topagenumber===1 ? ' class="page-item active" ' : ' class="page-item" ') + '><a class="page-link" role="button" tabindex="0" >1</a></li>';
		temp += ((topagenumber - 1) > 3) ? '<li class="page-item noborder"><a class="page-link" >...</a></li>' : '';
		for(i=(totalpagenumber-4);i<=totalpagenumber;i++) {
			temp += '<li' + (topagenumber===i ? ' class="page-item active" ' : ' class="page-item" ') + '><a class="page-link" role="button" tabindex="0" >' + i + '</a></li>';
		}
		if (topagenumber===totalpagenumber) {
			temp += '<li class="page-item disabled"><a class="page-link" aria-label="next page, button is disabled" role="img" ><span aria-hidden="true">&raquo;</span></a></li>';
		} else {
			temp += '<li class="page-item next"><a class="page-link" tabindex="0" aria-label="next page" role="img" ><span aria-hidden="true">&raquo;</span></a></li>';
		}
	}
	temp += '</ul>';
	if (jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_' + itemname).length > 0) {
		jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_' + itemname).html(temp);
	}
}

function groupstrackingzyx987_showResultOnAjaxReloadedPage(pagenumber, itemname) {
	if (itemname === 'groupcategory') {
		groupstrackingzyx987_getGroupcategoriesList(pagenumber);
	} else if (itemname === 'group') {
		groupstrackingzyx987_getGroupsList(pagenumber);
	} else if (itemname === 'role') {
		groupstrackingzyx987_getRolesList(pagenumber);
	} else if (itemname === 'department') {
		groupstrackingzyx987_getDepartmentsList(pagenumber);
	} else if (itemname === 'user') {
		groupstrackingzyx987_getUsersList(pagenumber);
	} else if (itemname === 'groupuserseeuser') {
		groupstrackingzyx987_getGroupUsersSeeusersList(pagenumber);
	}
}

function groupstrackingzyx987_getGroupcategoriesList(pagenumber) {
	var dataObj = {groupstrackingzyx987_hidden_security_getgroupcategories:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_getGroupcategories' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_getGroupcategories"};
	dataObj.searchwords = jQuery('input#groupstracking_groupcategory_name').val();
	dataObj.groupcategorystatus = jQuery('select#groupstracking_groupcategory_status').val();
	dataObj.amountperpage = jQuery('select#groupstracking_groupcategory_itemsperpage').val();
	if (typeof pagenumber === 'undefined') {pagenumber = 1;}
	dataObj.pagenumber = pagenumber;

	var sortby = jQuery('select#groupstracking_groupcategory_sortby').val();
	if (sortby === 'id|asc') {
		dataObj.sortby = 'id';
		dataObj.order = 'asc';
	} else if (sortby === 'id|desc') {
		dataObj.sortby = 'id';
		dataObj.order = 'desc';
	} else if (sortby === 'name|asc') {
		dataObj.sortby = 'name';
		dataObj.order = 'asc';
	} else if (sortby === 'name|desc') {
		dataObj.sortby = 'name';
		dataObj.order = 'desc';
	} else if (sortby === 'createtimeutc|asc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'asc';
	} else if (sortby === 'createtimeutc|desc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'desc';
	}

	jQuery('tbody#groupstracking_groupcategory').html('');
	jQuery('span#totalgroupcategoryquantity').text('');
	jQuery('img#admin_groupcategorylist_loader').show();

	jQuery.ajax({
		type: "POST",
		async: true,
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		var objArr = mydata["groupcategory"];
		var tempRows = '';
		for (var i = 0; i < objArr.length; i++) {
			var temp_button = '';
			<?php if ( 1 === intval( $userdetails[0]['caneditinadminpage'] ) ) { ?>
			temp_button += '<a role="button" tabindex="0" aria-label="edit" href="javascript:void(0);" class="btn btn-primary" onclick="groupstrackingzyx987_editgroupcategory(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_groupcategory_container_\');">Edit</a>';
			temp_button += '<a role="button" tabindex="0" aria-label="save" href="javascript:void(0);" style="display:none;" class="btn btn-primary groupstracking_groupcategory_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_savegroupcategory(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_groupcategory_\');">Save</a>';
			<?php } ?>
			tempRows += '<tr><td>'+ temp_button + '</td><td>' + groupstrackingzyx987_validString(objArr[i].id) + '</td><td>' + groupstrackingzyx987_validString(objArr[i].name);
			tempRows += '<div style="display:none;" class="groupstracking_groupcategory_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_groupcategory_name_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_groupcategory_name_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].name).replace(/"/g, '\\&#34;') + '" /></div>';

			tempRows += '</td><td>' + groupstrackingzyx987_validString(objArr[i].description);
			tempRows += '<div style="display:none;" class="groupstracking_groupcategory_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_groupcategory_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_groupcategory_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].description).replace(/"/g, '\\&#34;') + '" /></div>';

			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].createtimeutc) + '</td><td>' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? '<span style="color:green;">ACTIVE</span>' : '<span style="color:red;">INACTIVE</span>');
			tempRows += '<div style="display:none;" class="groupstracking_groupcategory_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_groupcategory_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_groupcategory_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1" ' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? 'selected' : '') + '>ACTIVE</option>';
			tempRows += '<option value="0" ' + (groupstrackingzyx987_validString(objArr[i].status) === 0 ? 'selected' : '') + '>NOT ACTIVE</option>';
			tempRows += '</select></div>';
			tempRows += '</td></tr>';
		}
		jQuery('tbody#groupstracking_groupcategory').html(tempRows);
		var totalgroupcategoryquantity = mydata["total"] == null ? '0' : mydata["total"];
		jQuery('span#totalgroupcategoryquantity').text(totalgroupcategoryquantity);
		totalgroupcategoryquantity = parseInt(mydata["total"]);
		var amountperpage = parseInt(jQuery('select#groupstracking_groupcategory_itemsperpage').val());
		if (amountperpage === -1) {amountperpage = parseInt(GROUPCATEGORY_ITEMS_PER_PAGE_PRESET_VALUE);}
		if (amountperpage > 0) {
			totalpagenumber_onload_admin_groupcategory = Math.ceil(totalgroupcategoryquantity / amountperpage);
			groupstrackingzyx987_createPagination(totalpagenumber_onload_admin_groupcategory, pagenumber , 'groupcategory');
		}
		jQuery('img#admin_groupcategorylist_loader').hide();
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Request group category list failed: " + textStatus );
	});
}

function groupstrackingzyx987_resetGroupcategoriesSearchParameters() {
	jQuery('input#groupstracking_groupcategory_name').val('');
	jQuery('select#groupstracking_groupcategory_status').val('-1');
	jQuery('select#groupstracking_groupcategory_itemsperpage').val('-1');
	jQuery('select#groupstracking_groupcategory_sortby').val('-1');
}

function groupstrackingzyx987_editgroupcategory(groupcategoryid, containerid) {
	if (jQuery('.' + containerid + groupcategoryid).length > 0) {
		jQuery('.' + containerid + groupcategoryid).toggle();
	}
}

function groupstrackingzyx987_savegroupcategory(groupcategoryid, selectid) {
	var groupcategoryname = '';
	if (jQuery('input#' + selectid + 'name_' + groupcategoryid).length > 0) {
		groupcategoryname = jQuery('input#' + selectid + 'name_' + groupcategoryid).val();
	}
	var groupcategorydescription = '';
	if (jQuery('input#' + selectid + 'description_' + groupcategoryid).length > 0) {
		groupcategorydescription = jQuery('input#' + selectid + 'description_' + groupcategoryid).val();
	}
	var groupcategorystatus = '-1';
	if (jQuery('select#' + selectid + 'status_' + groupcategoryid).length > 0) {
		groupcategorystatus = jQuery('select#' + selectid + 'status_' + groupcategoryid).val();
	}
	if (groupcategoryname === '' && groupcategorydescription === '' && (groupcategorystatus !== '0' && groupcategorystatus !== '1')) {
		return alert("Please enter a value.");
	}
	if (groupcategoryname === '' || (groupcategorystatus !== '0' && groupcategorystatus !== '1')) {
		return alert("Name and status are required.");
	}
	var groupcategorystatusvalue = parseInt(groupcategorystatus);
	var dataObj = {groupstrackingzyx987_hidden_security_savegroupcategory:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_savegroupcategory' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_savegroupcategory",id: groupcategoryid};
	dataObj.name = groupcategoryname;
	dataObj.description = groupcategorydescription;
	dataObj.status = groupcategorystatusvalue;
	jQuery.ajax({
		type: "POST",
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		if (mydata === 'Success') {
			groupstrackingzyx987_getGroupcategoriesList();
		} else {
			alert(mydata);
		}
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Group category update failed: " + textStatus );
	});
}

function groupstrackingzyx987_getGroupsList(pagenumber) {
	var dataObj = {groupstrackingzyx987_hidden_security_getgroups:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_getGroups' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_getGroups"};
	dataObj.searchwords = jQuery('input#groupstracking_group_name').val();
	dataObj.groupstatus = jQuery('select#groupstracking_group_status').val();
	dataObj.amountperpage = jQuery('select#groupstracking_group_itemsperpage').val();
	if (typeof pagenumber === 'undefined') {pagenumber = 1;}
	dataObj.pagenumber = pagenumber;

	var sortby = jQuery('select#groupstracking_group_sortby').val();
	if (sortby === 'id|asc') {
		dataObj.sortby = 'id';
		dataObj.order = 'asc';
	} else if (sortby === 'id|desc') {
		dataObj.sortby = 'id';
		dataObj.order = 'desc';
	} else if (sortby === 'name|asc') {
		dataObj.sortby = 'name';
		dataObj.order = 'asc';
	} else if (sortby === 'name|desc') {
		dataObj.sortby = 'name';
		dataObj.order = 'desc';
	} else if (sortby === 'createtimeutc|asc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'asc';
	} else if (sortby === 'createtimeutc|desc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'desc';
	}

	jQuery('tbody#groupstracking_group').html('');
	jQuery('span#totalgroupquantity').text('');
	jQuery('img#admin_grouplist_loader').show();

	jQuery.ajax({
		type: "POST",
		async: true,
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		var objArr = mydata["group"];
		var tempRows = '';
		for (var i = 0; i < objArr.length; i++) {
			var temp_button = '';
			<?php if ( 1 === intval( $userdetails[0]['caneditinadminpage'] ) ) { ?>
			temp_button += '<a role="button" tabindex="0" aria-label="edit" href="javascript:void(0);" class="btn btn-primary" onclick="groupstrackingzyx987_editGroup(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_group_container_\');">Edit</a>';
			temp_button += '<a role="button" tabindex="0" aria-label="save" href="javascript:void(0);" style="display:none;" class="btn btn-primary groupstracking_group_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_saveGroup(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_group_\');">Save</a>';
			<?php } ?>
			tempRows += '<tr><td>'+ temp_button + '</td><td>' + groupstrackingzyx987_validString(objArr[i].id) + '</td><td>' + groupstrackingzyx987_validString(objArr[i].name);
			tempRows += '<div style="display:none;" class="groupstracking_group_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_group_name_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_group_name_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].name).replace(/"/g, '\\&#34;') + '" /></div>';

			tempRows += '</td><td>' + groupstrackingzyx987_validString(objArr[i].description);
			tempRows += '<div style="display:none;" class="groupstracking_group_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_group_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_group_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].description).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';

			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].groupcategoryname);
			tempRows += '<div style="display:none;" class="groupstracking_group_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_group_groupcategoryid_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_group_groupcategoryid_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Please choose one...</option>';
			<?php foreach ( $activegroupcategories as $groupcategory ) { ?>
				<?php $groupcategory_status_temp = '1' === $groupcategory->status ? '' : 'color:grey;'; ?>
				tempRows += "<option " + ( groupstrackingzyx987_validString( objArr[i].groupcategoryid ) === <?php echo null === $groupcategory->id ? 0 : intval( $groupcategory->id ); ?> ? 'selected' : '' ) + " value='<?php echo intval( $groupcategory->id ); ?>' style='<?php echo esc_html( $groupcategory_status_temp ); ?>'><?php echo esc_html( $groupcategory->name ); ?></option>";
			<?php } ?>
			tempRows += '</select></div>';
			tempRows += '</td>';

			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].createtimeutc) + '</td><td>' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? '<span style="color:green;">ACTIVE</span>' : '<span style="color:red;">INACTIVE</span>');
			tempRows += '<div style="display:none;" class="groupstracking_group_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_group_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_group_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1" ' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? 'selected' : '') + '>ACTIVE</option>';
			tempRows += '<option value="0" ' + (groupstrackingzyx987_validString(objArr[i].status) === 0 ? 'selected' : '') + '>NOT ACTIVE</option>';
			tempRows += '</select></div>';
			tempRows += '</td></tr>';
		}
		jQuery('tbody#groupstracking_group').html(tempRows);
		var totalgroupquantity = mydata["total"] == null ? '0' : mydata["total"];
		jQuery('span#totalgroupquantity').text(totalgroupquantity);
		totalgroupquantity = parseInt(mydata["total"]);
		var amountperpage = parseInt(jQuery('select#groupstracking_group_itemsperpage').val());
		if (amountperpage === -1) {amountperpage = parseInt(GROUP_ITEMS_PER_PAGE_PRESET_VALUE);}
		if (amountperpage > 0) {
			totalpagenumber_onload_admin_group = Math.ceil(totalgroupquantity / amountperpage);
			groupstrackingzyx987_createPagination(totalpagenumber_onload_admin_group, pagenumber , 'group');
		}
		jQuery('img#admin_grouplist_loader').hide();
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Request group list failed: " + textStatus );
	});
}

function groupstrackingzyx987_resetGroupsSearchParameters() {
	jQuery('input#groupstracking_group_name').val('');
	jQuery('select#groupstracking_group_status').val('-1');
	jQuery('select#groupstracking_group_itemsperpage').val('-1');
	jQuery('select#groupstracking_group_sortby').val('-1');
}

function groupstrackingzyx987_editGroup(groupid, containerid) {
	if (jQuery('.' + containerid + groupid).length > 0) {
		jQuery('.' + containerid + groupid).toggle();
	}
}

function groupstrackingzyx987_saveGroup(groupid, selectid) {
	var groupname = '';
	if (jQuery('input#' + selectid + 'name_' + groupid).length > 0) {
		groupname = jQuery('input#' + selectid + 'name_' + groupid).val();
	}
	var groupdescription = '';
	if (jQuery('input#' + selectid + 'description_' + groupid).length > 0) {
		groupdescription = jQuery('input#' + selectid + 'description_' + groupid).val();
	}
	var groupcategoryid = '-1';
	if (jQuery('select#' + selectid + 'groupcategoryid_' + groupid).length > 0) {
		groupcategoryid = jQuery('select#' + selectid + 'groupcategoryid_' + groupid).val();
	}	
	var groupstatus = '-1';
	if (jQuery('select#' + selectid + 'status_' + groupid).length > 0) {
		groupstatus = jQuery('select#' + selectid + 'status_' + groupid).val();
	}		
	if (groupname === '' && groupdescription === '' && groupcategoryid === '-1' && (groupstatus !== '0' && groupstatus !== '1')) {
		return alert("Please enter a value.");
	}
	if (groupname === '' || (groupstatus !== '0' && groupstatus !== '1') || groupcategoryid === '-1') {
		return alert("Name, group category, and status are required.");
	}
	var groupstatusvalue = parseInt(groupstatus);
	var dataObj = {groupstrackingzyx987_hidden_security_savegroup:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_saveGroup' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_saveGroup",id: groupid};
	dataObj.name = groupname;
	dataObj.description = groupdescription;
	dataObj.groupcategoryid = groupcategoryid;
	dataObj.status = groupstatusvalue;
	jQuery.ajax({
		type: "POST",
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		if (mydata === 'Success') {
			groupstrackingzyx987_getGroupsList();
		} else {
			alert(mydata);
		}
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Group update failed: " + textStatus );
	});
}

function groupstrackingzyx987_getRolesList(pagenumber) {
	var dataObj = {groupstrackingzyx987_hidden_security_getroles:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_getRoles' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_getRoles"};
	dataObj.searchwords = jQuery('input#groupstracking_role_name').val();
	dataObj.rolestatus = jQuery('select#groupstracking_role_status').val();
	dataObj.amountperpage = jQuery('select#groupstracking_role_itemsperpage').val();
	if (typeof pagenumber === 'undefined') {pagenumber = 1;}
	dataObj.pagenumber = pagenumber;

	var sortby = jQuery('select#groupstracking_role_sortby').val();
	if (sortby === 'id|asc') {
		dataObj.sortby = 'id';
		dataObj.order = 'asc';
	} else if (sortby === 'id|desc') {
		dataObj.sortby = 'id';
		dataObj.order = 'desc';
	} else if (sortby === 'name|asc') {
		dataObj.sortby = 'name';
		dataObj.order = 'asc';
	} else if (sortby === 'name|desc') {
		dataObj.sortby = 'name';
		dataObj.order = 'desc';
	} else if (sortby === 'createtimeutc|asc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'asc';
	} else if (sortby === 'createtimeutc|desc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'desc';
	}

	jQuery('tbody#groupstracking_role').html('');
	jQuery('span#totalrolequantity').text('');
	jQuery('img#admin_rolelist_loader').show();

	jQuery.ajax({
		type: "POST",
		async: true,
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		var objArr = mydata["role"];
		var tempRows = '';
		for (var i = 0; i < objArr.length; i++) {
			var temp_button = '';
			<?php if ( 1 === intval( $userdetails[0]['caneditinadminpage'] ) ) { ?>
			temp_button += '<a role="button" tabindex="0" aria-label="edit" href="javascript:void(0);" class="btn btn-primary" onclick="groupstrackingzyx987_editRole(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_role_container_\');">Edit</a>';
			temp_button += '<a role="button" tabindex="0" aria-label="save" href="javascript:void(0);" style="display:none;" class="btn btn-primary groupstracking_role_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_saveRole(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_role_\');">Save</a>';
			<?php } ?>
			tempRows += '<tr><td>'+ temp_button + '</td><td>' + groupstrackingzyx987_validString(objArr[i].id) + '</td><td>' + groupstrackingzyx987_validString(objArr[i].name);
			tempRows += '<div style="display:none;" class="groupstracking_role_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_role_name_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_role_name_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].name).replace(/"/g, '\\&#34;') + '" /></div>';

			tempRows += '</td><td>' + groupstrackingzyx987_validString(objArr[i].description);
			tempRows += '<div style="display:none;" class="groupstracking_role_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_role_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_role_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].description).replace(/"/g, '\\&#34;') + '" /></div>';

			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].createtimeutc) + '</td><td>' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? '<span style="color:green;">ACTIVE</span>' : '<span style="color:red;">INACTIVE</span>');
			tempRows += '<div style="display:none;" class="groupstracking_role_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_role_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_role_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1" ' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? 'selected' : '') + '>ACTIVE</option>';
			tempRows += '<option value="0" ' + (groupstrackingzyx987_validString(objArr[i].status) === 0 ? 'selected' : '') + '>NOT ACTIVE</option>';
			tempRows += '</select></div>';
			tempRows += '</td></tr>';
		}
		jQuery('tbody#groupstracking_role').html(tempRows);
		var totalrolequantity = mydata["total"] == null ? '0' : mydata["total"];
		jQuery('span#totalrolequantity').text(totalrolequantity);
		totalrolequantity = parseInt(mydata["total"]);
		var amountperpage = parseInt(jQuery('select#groupstracking_role_itemsperpage').val());
		if (amountperpage === -1) {amountperpage = parseInt(ROLE_ITEMS_PER_PAGE_PRESET_VALUE);}
		if (amountperpage > 0) {
			totalpagenumber_onload_admin_group = Math.ceil(totalrolequantity / amountperpage);
			groupstrackingzyx987_createPagination(totalpagenumber_onload_admin_role, pagenumber , 'role');
		}
		jQuery('img#admin_rolelist_loader').hide();
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Request role list failed: " + textStatus );
	});
}

function groupstrackingzyx987_resetRolesSearchParameters() {
	jQuery('input#groupstracking_role_name').val('');
	jQuery('select#groupstracking_role_status').val('-1');
	jQuery('select#groupstracking_role_itemsperpage').val('-1');
	jQuery('select#groupstracking_role_sortby').val('-1');
}

function groupstrackingzyx987_editRole(roleid, containerid) {
	if (jQuery('.' + containerid + roleid).length > 0) {
		jQuery('.' + containerid + roleid).toggle();
	}
}

function groupstrackingzyx987_saveRole(roleid, selectid) {
	var rolename = '';
	if (jQuery('input#' + selectid + 'name_' + roleid).length > 0) {
		rolename = jQuery('input#' + selectid + 'name_' + roleid).val();
	}
	var roledescription = '';
	if (jQuery('input#' + selectid + 'description_' + roleid).length > 0) {
		roledescription = jQuery('input#' + selectid + 'description_' + roleid).val();
	}
	var rolestatus = '-1';
	if (jQuery('select#' + selectid + 'status_' + roleid).length > 0) {			
		rolestatus = jQuery('select#' + selectid + 'status_' + roleid).val();
	}
	if (rolename === '' && roledescription === '' && (rolestatus !== '0' && rolestatus !== '1')) {
		return alert("Please enter a value.");
	}
	if (rolename === '' || (rolestatus !== '0' && rolestatus !== '1')) {
		return alert("Name and status are required.");
	}
	var rolestatusvalue = parseInt(rolestatus);
	var dataObj = {groupstrackingzyx987_hidden_security_saverole:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_saveRole' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_saveRole",id: roleid};
	dataObj.name = rolename;
	dataObj.description = roledescription;
	dataObj.status = rolestatusvalue;
	jQuery.ajax({
		type: "POST",
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		if (mydata === 'Success') {
			groupstrackingzyx987_getRolesList();
		} else {
			alert(mydata);
		}
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Role update failed: " + textStatus );
	});
}

function groupstrackingzyx987_getDepartmentsList(pagenumber) {
	var dataObj = {groupstrackingzyx987_hidden_security_getdepartments:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_getDepartments' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_getDepartments"};
	dataObj.searchwords = jQuery('input#groupstracking_department_name').val();
	dataObj.departmentstatus = jQuery('select#groupstracking_department_status').val();
	dataObj.amountperpage = jQuery('select#groupstracking_department_itemsperpage').val();
	if (typeof pagenumber === 'undefined') {pagenumber = 1;}
	dataObj.pagenumber = pagenumber;

	var sortby = jQuery('select#groupstracking_department_sortby').val();
	if (sortby === 'id|asc') {
		dataObj.sortby = 'id';
		dataObj.order = 'asc';
	} else if (sortby === 'id|desc') {
		dataObj.sortby = 'id';
		dataObj.order = 'desc';
	} else if (sortby === 'name|asc') {
		dataObj.sortby = 'name';
		dataObj.order = 'asc';
	} else if (sortby === 'name|desc') {
		dataObj.sortby = 'name';
		dataObj.order = 'desc';
	} else if (sortby === 'createtimeutc|asc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'asc';	  
	} else if (sortby === 'createtimeutc|desc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'desc';
	}

	jQuery('tbody#groupstracking_department').html('');
	jQuery('span#totaldepartmentquantity').text('');
	jQuery('img#admin_departmentlist_loader').show();

	jQuery.ajax({
		type: "POST",
		async: true,
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		var objArr = mydata["department"];
		var tempRows = '';
		for (var i = 0; i < objArr.length; i++) {
			var temp_button = '';
			<?php if ( 1 === intval( $userdetails[0]['caneditinadminpage'] ) ) { ?>
			temp_button += '<a role="button" tabindex="0" aria-label="edit" href="javascript:void(0);" class="btn btn-primary" onclick="groupstrackingzyx987_editDepartment(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_department_container_\');">Edit</a>';
			temp_button += '<a role="button" tabindex="0" aria-label="save" href="javascript:void(0);" style="display:none;" class="btn btn-primary groupstracking_department_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_saveDepartment(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_department_\');">Save</a>';
			<?php } ?>
			tempRows += '<tr><td>'+ temp_button + '</td><td>' + groupstrackingzyx987_validString(objArr[i].id) + '</td><td>' + groupstrackingzyx987_validString(objArr[i].name);
			tempRows += '<div style="display:none;" class="groupstracking_department_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_department_name_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_department_name_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].name).replace(/"/g, '\\&#34;') + '" /></div>';

			tempRows += '</td><td>' + groupstrackingzyx987_validString(objArr[i].description);
			tempRows += '<div style="display:none;" class="groupstracking_department_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_department_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_department_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].description).replace(/"/g, '\\&#34;') + '" /></div>';

			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].createtimeutc) + '</td><td>' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? '<span style="color:green;">ACTIVE</span>' : '<span style="color:red;">INACTIVE</span>');
			tempRows += '<div style="display:none;" class="groupstracking_department_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_department_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_department_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1" ' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? 'selected' : '') + '>ACTIVE</option>';
			tempRows += '<option value="0" ' + (groupstrackingzyx987_validString(objArr[i].status) === 0 ? 'selected' : '') + '>NOT ACTIVE</option>';
			tempRows += '</select></div>';
			tempRows += '</td></tr>';
		}
		jQuery('tbody#groupstracking_department').html(tempRows);
		var totaldepartmentquantity = mydata["total"] == null ? '0' : mydata["total"];
		jQuery('span#totaldepartmentquantity').text(totaldepartmentquantity);
		totaldepartmentquantity = parseInt(mydata["total"]);
		var amountperpage = parseInt(jQuery('select#groupstracking_department_itemsperpage').val());
		if (amountperpage === -1) {amountperpage = parseInt(DEPARTMENT_ITEMS_PER_PAGE_PRESET_VALUE);}
		if (amountperpage > 0) {
			totalpagenumber_onload_admin_group = Math.ceil(totaldepartmentquantity / amountperpage);
			groupstrackingzyx987_createPagination(totalpagenumber_onload_admin_department, pagenumber , 'department');
		}
		jQuery('img#admin_departmentlist_loader').hide();
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Request department list failed: " + textStatus );
	});
}

function groupstrackingzyx987_resetDepartmentsSearchParameters() {
	jQuery('input#groupstracking_department_name').val('');
	jQuery('select#groupstracking_department_status').val('-1');
	jQuery('select#groupstracking_department_itemsperpage').val('-1');
	jQuery('select#groupstracking_department_sortby').val('-1');
}

function groupstrackingzyx987_editDepartment(departmentid, containerid) {
	if (jQuery('.' + containerid + departmentid).length > 0) {
		jQuery('.' + containerid + departmentid).toggle();
	}
}

function groupstrackingzyx987_saveDepartment(departmentid, selectid) {
	var departmentname = '';
	if (jQuery('input#' + selectid + 'name_' + departmentid).length > 0) {
		departmentname = jQuery('input#' + selectid + 'name_' + departmentid).val();
	}
	var departmentdescription = '';
	if (jQuery('input#' + selectid + 'description_' + departmentid).length > 0) {
		departmentdescription = jQuery('input#' + selectid + 'description_' + departmentid).val();
	}
	var departmentstatus = '-1';
	if (jQuery('select#' + selectid + 'status_' + departmentid).length > 0) {
		departmentstatus = jQuery('select#' + selectid + 'status_' + departmentid).val();
	}
	if (departmentname === '' && departmentdescription === '' && departmentstatus === '-1') {
		return alert("Please enter a value.");
	}
	if (departmentname === '' || departmentstatus === '-1') {
		return alert("Name and status are required.");
	}
	var departmentstatusvalue = parseInt(departmentstatus);
	var dataObj = {groupstrackingzyx987_hidden_security_savedepartment:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_saveDepartment' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_saveDepartment",id: departmentid};
	dataObj.name = departmentname;
	dataObj.description = departmentdescription;
	dataObj.status = departmentstatusvalue;
	jQuery.ajax({
		type: "POST",
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		if (mydata === 'Success') {
			groupstrackingzyx987_getDepartmentsList();
		} else {
			alert(mydata);
		}
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Department update failed: " + textStatus );
	});
}

function groupstrackingzyx987_getUsersList(pagenumber) {
	var dataObj = {groupstrackingzyx987_hidden_security_getusers:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_getUsers' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_getUsers"};
	dataObj.userid = (jQuery('select#groupstracking_user_userid').length === 0 || jQuery('select#groupstracking_user_userid').val() === '') ? -1 : parseInt(jQuery('select#groupstracking_user_userid').val());
	dataObj.userfullname = jQuery('input#groupstracking_user_userfullname').val();
	dataObj.email = jQuery('input#groupstracking_user_email').val();
	dataObj.reportto = jQuery('select#groupstracking_user_reportto').val();
	dataObj.canreadinadminpage = jQuery('select#groupstracking_user_canreadinadminpage').val();
	dataObj.cancreateinadminpage = jQuery('select#groupstracking_user_cancreateinadminpage').val();
	dataObj.caneditinadminpage = jQuery('select#groupstracking_user_caneditinadminpage').val();
	dataObj.canactivateinadminpage = jQuery('select#groupstracking_user_canactivateinadminpage').val();
	dataObj.candeactivateinadminpage = jQuery('select#groupstracking_user_candeactivateinadminpage').val();
	dataObj.roleid = jQuery('select#groupstracking_user_roleid').val();
	dataObj.departmentid = jQuery('select#groupstracking_user_departmentid').val();
	dataObj.userstatus = jQuery('select#groupstracking_user_status').val();
	dataObj.amountperpage = jQuery('select#groupstracking_user_itemsperpage').val();
	if (typeof pagenumber === 'undefined') {pagenumber = 1;}
	dataObj.pagenumber = pagenumber;

	var sortby = jQuery('select#groupstracking_user_sortby').val();
	if (sortby === 'id|asc') {
		dataObj.sortby = 'id';
		dataObj.order = 'asc';
	} else if (sortby === 'id|desc') {
		dataObj.sortby = 'id';
		dataObj.order = 'desc';
	} else if (sortby === 'userid|asc') {
		dataObj.sortby = 'userid';
		dataObj.order = 'asc';
	} else if (sortby === 'userid|desc') {
		dataObj.sortby = 'userid';
		dataObj.order = 'desc';
	} else if (sortby === 'userfullname|asc') {
		dataObj.sortby = 'userfullname';
		dataObj.order = 'asc';
	} else if (sortby === 'userfullname|desc') {
		dataObj.sortby = 'userfullname';
		dataObj.order = 'desc';
	} else {
		dataObj.sortby = 'id';
		dataObj.order = 'asc';
	}

	jQuery('tbody#groupstracking_user').html('');
	jQuery('span#totaluserquantity').text('');
	jQuery('img#admin_userlist_loader').show();

	jQuery.ajax({
		type: "POST",
		async: true,
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		var objArr = mydata["user"];
		var tempRows = '';
		for (var i = 0; i < objArr.length; i++) {
			var temp_button = '';
			<?php if ( 1 === intval( $userdetails[0]['caneditinadminpage'] ) ) { ?>
			temp_button += '<a role="button" tabindex="0" aria-label="edit" href="javascript:void(0);" class="btn btn-primary" onclick="groupstrackingzyx987_editUser(' + groupstrackingzyx987_validString(objArr[i].id) + ', \'groupstracking_user_container_\');">Edit</a>';
			temp_button += '<a role="button" tabindex="0" aria-label="save" href="javascript:void(0);" style="display:none;" class="btn btn-primary groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_saveUser(' + groupstrackingzyx987_validString(objArr[i].id) + ',' + groupstrackingzyx987_validString(objArr[i].userid) + ', \'groupstracking_user_\');">Save</a>';
			<?php } ?>
			tempRows += '<tr><td>'+ temp_button + '</td><td>' + groupstrackingzyx987_validString(objArr[i].id) + '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].firstname);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_firstname_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_firstname_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].firstname).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].lastname);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_lastname_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_lastname_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].lastname).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].userid); + '</td>';
			tempRows += '<td>' + (groupstrackingzyx987_validString(objArr[i].canreadinadminpage) === 1 ? '<span style="color:green;">YES</span>' : '<span style="color:red;">NO</span>');
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_canreadinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_canreadinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1"' + (groupstrackingzyx987_validString(objArr[i].canreadinadminpage) === 1 ? 'selected' : '') + '>YES</option>';
			tempRows += '<option value="0"' + (groupstrackingzyx987_validString(objArr[i].canreadinadminpage) === 0 ? 'selected' : '') + '>NO</option>';
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + (groupstrackingzyx987_validString(objArr[i].cancreateinadminpage) === 1 ? '<span style="color:green;">YES</span>' : '<span style="color:red;">NO</span>');
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_cancreateinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_cancreateinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1"' + (groupstrackingzyx987_validString(objArr[i].cancreateinadminpage) === 1 ? 'selected' : '') + '>YES</option>';
			tempRows += '<option value="0"' + (groupstrackingzyx987_validString(objArr[i].cancreateinadminpage) === 0 ? 'selected' : '') + '>NO</option>';
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + (groupstrackingzyx987_validString(objArr[i].caneditinadminpage) === 1 ? '<span style="color:green;">YES</span>' : '<span style="color:red;">NO</span>');
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_caneditinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_caneditinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1"' + (groupstrackingzyx987_validString(objArr[i].caneditinadminpage) === 1 ? 'selected' : '') + '>YES</option>';
			tempRows += '<option value="0"' + (groupstrackingzyx987_validString(objArr[i].caneditinadminpage) === 0 ? 'selected' : '') + '>NO</option>';
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + (groupstrackingzyx987_validString(objArr[i].canactivateinadminpage) === 1 ? '<span style="color:green;">YES</span>' : '<span style="color:red;">NO</span>');
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_canactivateinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_canactivateinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1"' + (groupstrackingzyx987_validString(objArr[i].canactivateinadminpage) === 1 ? 'selected' : '') + '>YES</option>';
			tempRows += '<option value="0"' + (groupstrackingzyx987_validString(objArr[i].canactivateinadminpage) === 0 ? 'selected' : '') + '>NO</option>';
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + (groupstrackingzyx987_validString(objArr[i].candeactivateinadminpage) === 1 ? '<span style="color:green;">YES</span>' : '<span style="color:red;">NO</span>');
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_candeactivateinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_candeactivateinadminpage_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1"' + (groupstrackingzyx987_validString(objArr[i].candeactivateinadminpage) === 1 ? 'selected' : '') + '>YES</option>';
			tempRows += '<option value="0"' + (groupstrackingzyx987_validString(objArr[i].candeactivateinadminpage) === 0 ? 'selected' : '') + '>NO</option>';
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].reportto);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_reportto_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_reportto_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Please choose one...</option>';
			<?php foreach ( $active_wp_users as $user ) { ?>
			tempRows += "<option " + (groupstrackingzyx987_validString(objArr[i].reportto) === <?php echo null === $user['ID'] ? 0 : intval( $user['ID'] ); ?> ? 'selected' : '') + " value='<?php echo intval( $user['ID'] ); ?>' ><?php echo esc_html( $user['display_name'] ) . ' (' . esc_html( $user['ID'] ) . ')'; ?></option>";
			<?php } ?>
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].rolename);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_roleid_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_roleid_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Please choose one...</option>';
			<?php foreach ( $activeroles as $role2 ) { ?>
				<?php $role_status_temp = '1' === $role2->status ? '' : 'color:grey;'; ?>
				tempRows += "<option " + ( groupstrackingzyx987_validString(objArr[i].roleid) === <?php echo null === $role2->id ? 0 : intval( $role2->id ); ?> ? 'selected' : '' ) + " value='<?php echo intval( $role2->id ); ?>' style='<?php echo esc_html( $role_status_temp ); ?>'><?php echo esc_html( $role2->name ); ?></option>";
			<?php } ?>
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].departmentname);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_departmentid_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_departmentid_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Please choose one...</option>';
			<?php foreach ( $activedepartments as $department ) { ?>
				<?php $department_status_temp = '1' === $department->status ? '' : 'color:grey;'; ?>
				tempRows += "<option " + (groupstrackingzyx987_validString(objArr[i].departmentid) === <?php echo null === $department->id ? 0 : intval( $department->id ); ?> ? 'selected' : '') + " value='<?php echo intval( $department->id ); ?>' style='<?php echo esc_html( $department_status_temp ); ?>'><?php echo esc_html( $department->name ); ?></option>";
			<?php } ?>
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? '<span style="color:green;">ACTIVE</span>' : '<span style="color:red;">INACTIVE</span>');
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<select name="groupstracking_user_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_status_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
			tempRows += '<option value="-1">Choose one...</option>';
			tempRows += '<option value="1"' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? 'selected' : '') + '>ACTIVE</option>';
			tempRows += '<option value="0"' + (groupstrackingzyx987_validString(objArr[i].status) === 0 ? 'selected' : '') + '>NOT ACTIVE</option>';
			tempRows += '</select></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].email);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_email_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_email_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].email).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].phone);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_phone_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_phone_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].phone).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].address);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_address_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_address_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].address).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].address2);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_address2_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_address2_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].address2).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].city);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_city_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_city_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].city).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].province);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_province_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_province_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].province).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].country);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_country_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_country_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].country).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].zip);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_zip_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_zip_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].zip).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].description);
			tempRows += '<div style="display:none;" class="groupstracking_user_container_' + groupstrackingzyx987_validString(objArr[i].id) + '" ><input type="text" name="groupstracking_user_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="groupstracking_user_description_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].description).replace(/"/g, '\\&#34;') + '" /></div>';
			tempRows += '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].createtimeutc) + '</td></tr>';
		}
		jQuery('tbody#groupstracking_user').html(tempRows);
		var totalUserQuantity = mydata["total"] == null ? '0' : mydata["total"];
		jQuery('span#totaluserquantity').text(totalUserQuantity);
		totalUserQuantity = parseInt(mydata["total"]);
		var amountperpage = parseInt(jQuery('select#groupstracking_user_itemsperpage').val());
		if (amountperpage === -1) {amountperpage = parseInt(USER_ITEMS_PER_PAGE_PRESET_VALUE);}
		if (amountperpage > 0) {
			totalpagenumber_onload_admin_user = Math.ceil(totalUserQuantity / amountperpage);
			groupstrackingzyx987_createPagination(totalpagenumber_onload_admin_user, pagenumber , 'user');
		}
		jQuery('img#admin_userlist_loader').hide();
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Get user list request failed: " + textStatus );
	});
}

function groupstrackingzyx987_resetUsersSearchParameters() {
	jQuery('select#groupstracking_user_userid').val('-1');
	jQuery('input#groupstracking_user_userfullname').val('');
	jQuery('input#groupstracking_user_email').val('');
	jQuery('select#groupstracking_user_reportto').val('-1');
	jQuery('select#groupstracking_user_canreadinadminpage').val('-1');
	jQuery('select#groupstracking_user_cancreateinadminpage').val('-1');
	jQuery('select#groupstracking_user_caneditinadminpage').val('-1');
	jQuery('select#groupstracking_user_canactivateinadminpage').val('-1');
	jQuery('select#groupstracking_user_candeactivateinadminpage').val('-1');
	jQuery('select#groupstracking_user_roleid').val('-1');
	jQuery('select#groupstracking_user_departmentid').val('-1');
	jQuery('select#groupstracking_user_status').val('-1');
	jQuery('select#groupstracking_user_itemsperpage').val('-1');
	jQuery('select#groupstracking_user_sortby').val('-1');
}

function groupstrackingzyx987_editUser(userid, containerid) {
	if (jQuery('.' + containerid + userid).length > 0) {
		jQuery('.' + containerid + userid).toggle();
	}
}

function groupstrackingzyx987_saveUser(id, userid, selectid) {
	var userfirstname = '';
	if (jQuery('input#' + selectid + 'firstname_' + id).length > 0) {
		userfirstname = jQuery('input#' + selectid + 'firstname_' + id).val();
	}
	var userlastname = '';
	if (jQuery('input#' + selectid + 'lastname_' + id).length > 0) {
		userlastname = jQuery('input#' + selectid + 'lastname_' + id).val();
	}
	var usercanreadinadminpage = '-1';
	if (jQuery('select#' + selectid + 'canreadinadminpage_' + id).length > 0) {
		usercanreadinadminpage = jQuery('select#' + selectid + 'canreadinadminpage_' + id).val();
	}
	var usercancreateinadminpage = '-1';
	if (jQuery('select#' + selectid + 'cancreateinadminpage_' + id).length > 0) {
		usercancreateinadminpage = jQuery('select#' + selectid + 'cancreateinadminpage_' + id).val();
	}
	var usercaneditinadminpage = '-1';
	if (jQuery('select#' + selectid + 'caneditinadminpage_' + id).length > 0) {
		usercaneditinadminpage = jQuery('select#' + selectid + 'caneditinadminpage_' + id).val();
	}
	var usercanactivateinadminpage = '-1';
	if (jQuery('select#' + selectid + 'canactivateinadminpage_' + id).length > 0) {
		usercanactivateinadminpage = jQuery('select#' + selectid + 'canactivateinadminpage_' + id).val();
	}
	var usercandeactivateinadminpage = '-1';
	if (jQuery('select#' + selectid + 'candeactivateinadminpage_' + id).length > 0) {
		usercandeactivateinadminpage = jQuery('select#' + selectid + 'candeactivateinadminpage_' + id).val();
	}
	var userreportto = '-1';
	if (jQuery('select#' + selectid + 'reportto_' + id).length > 0) {
		userreportto = jQuery('select#' + selectid + 'reportto_' + id).val();
	}
	var userrole = '-1';
	if (jQuery('select#' + selectid + 'roleid_' + id).length > 0) {
		userrole = jQuery('select#' + selectid + 'roleid_' + id).val();
	}
	var userdepartment = '-1';
	if (jQuery('select#' + selectid + 'departmentid_' + id).length > 0) {
		userdepartment = jQuery('select#' + selectid + 'departmentid_' + id).val();
	}
	var userstatus = '-1';
	if (jQuery('select#' + selectid + 'status_' + id).length > 0) {
		userstatus = jQuery('select#' + selectid + 'status_' + id).val();
	}
	var useremail = '';
	if (jQuery('input#' + selectid + 'email_' + id).length > 0) {
		useremail = jQuery('input#' + selectid + 'email_' + id).val();
	}
	var userphone = '';
	if (jQuery('input#' + selectid + 'phone_' + id).length > 0) {
		userphone = jQuery('input#' + selectid + 'phone_' + id).val();
	}
	var useraddress = '';
	if (jQuery('input#' + selectid + 'address_' + id).length > 0) {
		useraddress = jQuery('input#' + selectid + 'address_' + id).val();
	}
	var useraddress2 = '';
	if (jQuery('input#' + selectid + 'address2_' + id).length > 0) {
		useraddress2 = jQuery('input#' + selectid + 'address2_' + id).val();
	}
	var usercity = '';
	if (jQuery('input#' + selectid + 'city_' + id).length > 0) {
		usercity = jQuery('input#' + selectid + 'city_' + id).val();
	}
	var userprovince = '';
	if (jQuery('input#' + selectid + 'province_' + id).length > 0) {
		userprovince = jQuery('input#' + selectid + 'province_' + id).val();
	}
	var usercountry = '';
	if (jQuery('input#' + selectid + 'country_' + id).length > 0) {
		usercountry = jQuery('input#' + selectid + 'country_' + id).val();
	}
	var userzip = '';
	if (jQuery('input#' + selectid + 'zip_' + id).length > 0) {
		userzip = jQuery('input#' + selectid + 'zip_' + id).val();
	}
	var userdescription = '';
	if (jQuery('input#' + selectid + 'description_' + id).length > 0) {
		userdescription = jQuery.trim(jQuery('input#' + selectid + 'description_' + id).val());
	}
	if (userfirstname === '' && userlastname === '' && id <= 0 && userid <= 0 && userreportto === '-1') {
		return alert("First name, last name, user id and report to user id are required.");
	}
	if (userfirstname === '' || userlastname === '' || id <= 0 || userid <= 0 || userreportto === '-1') {
		return alert("First name, last name, user id and report to user id are required.");
	}
	var dataObj = {groupstrackingzyx987_hidden_security_saveuser:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_saveUser' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_saveUser",id: id};
	dataObj.firstname = userfirstname;
	dataObj.lastname = userlastname;
	dataObj.id = id;
	dataObj.userid = userid;
	dataObj.reportto = userreportto;
	dataObj.canreadinadminpage = usercanreadinadminpage;
	dataObj.cancreateinadminpage = usercancreateinadminpage;
	dataObj.caneditinadminpage = usercaneditinadminpage;
	dataObj.canactivateinadminpage = usercanactivateinadminpage;
	dataObj.candeactivateinadminpage = usercandeactivateinadminpage;
	dataObj.roleid = userrole;
	dataObj.departmentid = userdepartment;
	dataObj.email = useremail;
	dataObj.phone = userphone;
	dataObj.address = useraddress;
	dataObj.address2 = useraddress2;
	dataObj.city = usercity;
	dataObj.province = userprovince;
	dataObj.country = usercountry;
	dataObj.zip = userzip;
	dataObj.description = userdescription;
	dataObj.status = userstatus;
	jQuery.ajax({
		type: "POST",
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		if (mydata === 'Success') {
			groupstrackingzyx987_getUsersList();
		} else {
			alert(mydata);
		}
	}).fail(function( jqXHR, textStatus ) {
		//alert( "User update failed: " + textStatus );
	});
}

function groupstrackingzyx987_getGroupUsersSeeusersList(pagenumber) {
	var dataObj = {groupstrackingzyx987_hidden_security_getgroupusersseeusers:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_getgroupusersseeusers' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_get_group_users_seeusers"};

	dataObj.groupcategoryid = (jQuery('select#groupstracking_groupuserseeuser_groupcategoryid').length === 0 || jQuery('select#groupstracking_groupuserseeuser_groupcategoryid').val() === '') ? -1 : parseInt(jQuery('select#groupstracking_groupuserseeuser_groupcategoryid').val());
	dataObj.groupcategoryname = jQuery('input#groupstracking_groupuserseeuser_groupcategoryname').val();

	dataObj.groupid = (jQuery('select#groupstracking_groupuserseeuser_groupid').length === 0 || jQuery('select#groupstracking_groupuserseeuser_groupid').val() === '') ? -1 : parseInt(jQuery('select#groupstracking_groupuserseeuser_groupid').val());
	dataObj.groupname = jQuery('input#groupstracking_groupuserseeuser_groupname').val();

	dataObj.userid = (jQuery('select#groupstracking_groupuserseeuser_userid').length === 0 || jQuery('select#groupstracking_groupuserseeuser_userid').val() === '') ? -1 : parseInt(jQuery('select#groupstracking_groupuserseeuser_userid').val());
	dataObj.userfullname = jQuery('input#groupstracking_groupuserseeuser_userfullname').val();

	dataObj.seeuserid = (jQuery('select#groupstracking_groupuserseeuser_seeuserid').length === 0 || jQuery('select#groupstracking_groupuserseeuser_seeuserid').val() === '') ? -1 : parseInt(jQuery('select#groupstracking_groupuserseeuser_seeuserid').val());
	dataObj.seeuserfullname = jQuery('input#groupstracking_groupuserseeuser_seeuserfullname').val();

	dataObj.amountperpage = jQuery('select#groupstracking_groupuserseeuser_itemsperpage').val();
	if (typeof pagenumber === 'undefined') {pagenumber = 1;}
	dataObj.pagenumber = pagenumber;

	var sortby = jQuery('select#groupstracking_groupuserseeuser_sortby').val();
	if (sortby === 'groupid|asc') {
		dataObj.sortby = 'groupid';
		dataObj.order = 'asc';
	} else if (sortby === 'groupid|desc') {
		dataObj.sortby = 'groupid';
		dataObj.order = 'desc';
	} else if (sortby === 'userid|asc') {
		dataObj.sortby = 'userid';
		dataObj.order = 'asc';
	} else if (sortby === 'userid|desc') {
		dataObj.sortby = 'userid';
		dataObj.order = 'desc';
	} else if (sortby === 'userfullname|asc') {
		dataObj.sortby = 'userfullname';
		dataObj.order = 'asc';
	} else if (sortby === 'userfullname|desc') {
		dataObj.sortby = 'userfullname';
		dataObj.order = 'desc';
	} else {
		dataObj.sortby = 'groupid';
		dataObj.order = 'asc';
	}

	jQuery('tbody#groupstracking_groupuserseeuser').html('');
	jQuery('span#totalgroupuserseeuserquantity').text('');
	jQuery('img#admin_groupuserseeuserlist_loader').show();

	jQuery.ajax({
		type: "POST",
		async: true,
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		var objArr = mydata["user"];
		var tempRows = '';
		for (var i = 0; i < objArr.length; i++) {
			tempRows += '<tr><td>' + groupstrackingzyx987_validString(objArr[i].groupname) + '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].userid) + '</td>';
			var userfirstname = objArr[i].userfirstname == null ? '' : objArr[i].userfirstname;
			var userlastname = objArr[i].userlastname == null ? '' : objArr[i].userlastname;
			var username = '';
			if(userfirstname === '') {
				if( userlastname === '') {
					username = '';
				} else {
					username = userlastname;
				}
			} else {
				if( userlastname === '') {
					username = userfirstname;
				} else {
					username = userfirstname + ' ' + userlastname;
				}
			}
			tempRows += '<td>' + groupstrackingzyx987_validString(username) + '</td>';

			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].seeuserid) + '</td>';
			var seeuserfirstname = objArr[i].seeuserfirstname == null ? '' : objArr[i].seeuserfirstname;
			var seeuserlastname = objArr[i].seeuserlastname == null ? '' : objArr[i].seeuserlastname;
			var seeusername = '';
			if(seeuserfirstname === '') {
				if( seeuserlastname === '') {
					seeusername = '';
				} else {
					seeusername = seeuserlastname;
				}
			} else {
				if( seeuserlastname === '') {
					seeusername = seeuserfirstname;
				} else {
					seeusername = seeuserfirstname + ' ' + seeuserlastname;
				}
			}
			tempRows += '<td>' + groupstrackingzyx987_validString(seeusername) + '</td>';
			tempRows += '<td>'+ groupstrackingzyx987_validString(objArr[i].groupcategoryname) + '</td>';
			tempRows += '</tr>';
		}
		jQuery('tbody#groupstracking_groupuserseeuser').html(tempRows);
		var totalgroupuserseeuserquantity = mydata["total"] == null ? '0' : mydata["total"];
		jQuery('span#totalgroupuserseeuserquantity').text(totalgroupuserseeuserquantity);
		totalgroupuserseeuserquantity = parseInt(mydata["total"]);
		var amountperpage = parseInt(jQuery('select#groupstracking_groupuserseeuser_itemsperpage').val());
		if (amountperpage === -1) {amountperpage = parseInt(GROUPUSERSEEUSER_ITEMS_PER_PAGE_PRESET_VALUE);}
		if (amountperpage > 0) {
			totalpagenumber_onload_admin_groupuserseeuser = Math.ceil(totalgroupuserseeuserquantity / amountperpage);
			groupstrackingzyx987_createPagination(totalpagenumber_onload_admin_groupuserseeuser, pagenumber , 'groupuserseeuser');
		}
		jQuery('img#admin_groupuserseeuserlist_loader').hide();
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Get group user seeuser list request failed: " + textStatus );
	});
}

function groupstrackingzyx987_resetGroupUsersSeeusersSearchParameters() {
	jQuery('select#groupstracking_groupuserseeuser_groupcategoryid').val('-1');
	jQuery('input#groupstracking_groupuserseeuser_groupcategoryname').val('');
	jQuery('select#groupstracking_groupuserseeuser_groupid').val('-1');
	jQuery('input#groupstracking_groupuserseeuser_groupname').val('');
	jQuery('select#groupstracking_groupuserseeuser_userid').val('-1');
	jQuery('input#groupstracking_groupuserseeuser_userfullname').val('');
	jQuery('select#groupstracking_groupuserseeuser_seeuserid').val('-1');
	jQuery('input#groupstracking_groupuserseeuser_seeuserfullname').val('');
	jQuery('select#groupstracking_groupuserseeuser_itemsperpage').val('-1');
	jQuery('select#groupstracking_groupuserseeuser_sortby').val('-1');
}

function groupstrackingzyx987_getLogsList(pagenumber) {
	var dataObj = {groupstrackingzyx987_hidden_security_getlogs:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_getLogs' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_getLogs"};
	dataObj.searchwords = jQuery('input#groupstracking_log_description').val();
	dataObj.searchtype = jQuery.trim(jQuery('select#groupstracking_log_group').val());
	dataObj.processname = jQuery.trim(jQuery('select#groupstracking_log_processname').val());	
	dataObj.userid = jQuery('select#groupstracking_log_userid').val();
	dataObj.logstatus = jQuery('select#groupstracking_log_status').val();
	dataObj.amountperpage = jQuery('select#groupstracking_log_itemsperpage').val();
	if (typeof pagenumber === 'undefined') {pagenumber = 1;}
	dataObj.pagenumber = pagenumber;

	var sortby = jQuery('select#groupstracking_log_sortby').val();
	if (sortby === 'id|asc') {
		dataObj.sortby = 'id';
		dataObj.order = 'asc';
	} else if (sortby === 'id|desc') {
		dataObj.sortby = 'id';
		dataObj.order = 'desc';
	} else if (sortby === 'type|asc') {
		dataObj.sortby = 'type';
		dataObj.order = 'asc';
	} else if (sortby === 'type|desc') {
		dataObj.sortby = 'type';
		dataObj.order = 'desc';
	} else if (sortby === 'createtimeutc|asc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'asc';
	} else if (sortby === 'createtimeutc|desc') {
		dataObj.sortby = 'createtimeutc';
		dataObj.order = 'desc';
	}

	jQuery('tbody#groupstracking_log').html('');
	jQuery('span#totallogquantity').text('');
	jQuery('img#admin_loglist_loader').show();

	jQuery.ajax({
		type: "POST",
		async: true,
		url: ajaxurl,
		data: dataObj
	}).done(function (mydata) {
		var objArr = mydata["log"];
		var tempRows = '';
		for (var i = 0; i < objArr.length; i++) {
			tempRows += '<tr><td>' + groupstrackingzyx987_validString(objArr[i].id) + '</td><td>' + groupstrackingzyx987_validString(objArr[i].type) + '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].processname) + '</td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].userid) + '</td>';
			tempRows += '<td><span class="logspan" >' + groupstrackingzyx987_validString(objArr[i].description) + '</span><input class="logedittextbox" style="display:none;" name="log_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="log_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].description).replace(/"/g, '&#34;') + '" /><input class="logedittextbox" style="display:none;" type="button" value="Update" name="logeditsubmitbutton_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="logeditsubmitbutton_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_submitLogValue(\'log_' + groupstrackingzyx987_validString(objArr[i].id) + '\', ' + groupstrackingzyx987_validString(objArr[i].id) + ');" /></td>';
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].createtimeutc) + '</td><td>' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? '<span style="color:green;">ACTIVE</span>' : '<span style="color:red;">INACTIVE</span>') + '</td></tr>';
		}
		jQuery('tbody#groupstracking_log').html(tempRows);
		var totallogquantity = mydata["total"] == null ? '0' : mydata["total"];
		jQuery('span#totallogquantity').text(totallogquantity);
		totallogquantity = parseInt(mydata["total"]);
		var amountperpage = parseInt(jQuery('select#groupstracking_log_itemsperpage').val());
		if (amountperpage === -1) {amountperpage = parseInt(LOG_ITEMS_PER_PAGE_PRESET_VALUE);}
		if (amountperpage > 0) {
			totalpagenumber_onload_admin_log = Math.ceil(totallogquantity / amountperpage);
			groupstrackingzyx987_createPagination(totalpagenumber_onload_admin_log, pagenumber , 'log');
		}
		jQuery('img#admin_loglist_loader').hide();
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Request log list failed: " + textStatus );
	});
}

function groupstrackingzyx987_resetLogsSearchParameters() {
	jQuery('select#groupstracking_log_group').val('-1');
	jQuery('select#groupstracking_log_processname').val('-1');
	jQuery('select#groupstracking_log_userid').val('-1');
	jQuery('input#groupstracking_log_description').val('');
	jQuery('select#groupstracking_log_status').val('-1');
	jQuery('select#groupstracking_log_itemsperpage').val('-1');
	jQuery('select#groupstracking_log_sortby').val('-1');
	
}

function groupstrackingzyx987_getConstantsList() {
	jQuery('tbody#groupstracking_constant').html('');
	jQuery('span#totalconstantquantity').text('');
	jQuery('img#admin_constantlist_loader').show();
	jQuery.ajax({
		type: "POST",
		async: true,
		url: ajaxurl,
		data: {groupstrackingzyx987_hidden_security_getconstants:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_get_constants' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_get_constants"}
	}).done(function (mydata) {
		var objArr = mydata["constant"];
		var tempRows = '';
		for (var i = 0; i < objArr.length; i++) {
			var temp_name = groupstrackingzyx987_validString(objArr[i].name);
			if (temp_name === 'COMPANY_TIMEZONE_HOURS') {
				temp_name += '&nbsp;(manually change it for daylight savings time)';
			}
			var temp_button = '';
			<?php if ( 1 === intval( $userdetails[0]['caneditinadminpage'] ) ) { ?>
			temp_button = '<a role="button" tabindex="0" aria-label="edit" href="javascript:void(0);" class="btn btn-primary" onclick="groupstrackingzyx987_editConstant(this, ' + groupstrackingzyx987_validString(objArr[i].id) + ');">Edit</a>';
			if (temp_name === 'DBBACKUP_DETAILS' || temp_name === 'PAYMENT_METHOD') {
				temp_button = '';
			}
			<?php } ?>
			tempRows += '<tr><td>'+ temp_button + '</td><td>' + groupstrackingzyx987_validString(objArr[i].id) + '</td><td>' + temp_name + '</td>';
			if (temp_name === 'WEB_SERVER_OPERATING_SYSTEM') {
				tempRows += '<td><span class="constantspan" >' + groupstrackingzyx987_validString(objArr[i].value) + '</span>';
				tempRows += '<select class="constantedittextbox" style="display:none;" name="constant_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="constant_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
				
				//tempRows += '<option value="-1">Please choose one...</option>';
				tempRows += '<option value="Windows" ' + (groupstrackingzyx987_validString(objArr[i].value) === 'Windows' ? 'selected' : '') + '>Windows</option>';
				tempRows += '<option value="Linux" ' + (groupstrackingzyx987_validString(objArr[i].value) === 'Linux' ? 'selected' : '') + '>Linux</option>';
				tempRows += '<option value="macOS" ' + (groupstrackingzyx987_validString(objArr[i].value) === 'macOS' ? 'selected' : '') + '>macOS</option>';
				tempRows += '<option value="Unix" ' + (groupstrackingzyx987_validString(objArr[i].value) === 'Unix' ? 'selected' : '') + '>Unix</option>';
				tempRows += '<option value="Other" ' + (groupstrackingzyx987_validString(objArr[i].value) === 'Other' ? 'selected' : '') + '>Other</option>';
				tempRows += '</select>';

				tempRows += '<input class="constantedittextbox" style="display:none;" type="button" value="Update" name="constanteditsubmitbutton_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="constanteditsubmitbutton_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_submitConstantValue(\'constant_' + groupstrackingzyx987_validString(objArr[i].id) + '\', ' + groupstrackingzyx987_validString(objArr[i].id) + ',\'WEB_SERVER_OPERATING_SYSTEM\');" /></td>';
			} else if (temp_name === 'SHOW_FUZZY_LOCATION_ON_MAP') {
				tempRows += '<td><span class="constantspan" >' + groupstrackingzyx987_validString(objArr[i].value === '1' ? 'yes' : 'no') + '</span>';
				tempRows += '<select class="constantedittextbox" style="display:none;" name="constant_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="constant_' + groupstrackingzyx987_validString(objArr[i].id) + '" >';
				
				//tempRows += '<option value="-1">Please choose one...</option>';
				tempRows += '<option value="1" ' + (groupstrackingzyx987_validString(objArr[i].value) === '1' ? 'selected' : '') + '>Yes</option>';
				tempRows += '<option value="0" ' + (groupstrackingzyx987_validString(objArr[i].value) === '0' ? 'selected' : '') + '>No</option>';
				tempRows += '</select>';

				tempRows += '<input class="constantedittextbox" style="display:none;" type="button" value="Update" name="constanteditsubmitbutton_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="constanteditsubmitbutton_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_submitConstantValue(\'constant_' + groupstrackingzyx987_validString(objArr[i].id) + '\', ' + groupstrackingzyx987_validString(objArr[i].id) + ',\'SHOW_FUZZY_LOCATION_ON_MAP\');" /></td>';
			} else {
				tempRows += '<td><span class="constantspan" >' + groupstrackingzyx987_validString(objArr[i].value) + '</span><input class="constantedittextbox" style="display:none;" name="constant_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="constant_' + groupstrackingzyx987_validString(objArr[i].id) + '" value="' + groupstrackingzyx987_validString(objArr[i].value) + '" /><input class="constantedittextbox" style="display:none;" type="button" value="Update" name="constanteditsubmitbutton_' + groupstrackingzyx987_validString(objArr[i].id) + '" id="constanteditsubmitbutton_' + groupstrackingzyx987_validString(objArr[i].id) + '" onclick="groupstrackingzyx987_submitConstantValue(\'constant_' + groupstrackingzyx987_validString(objArr[i].id) + '\', ' + groupstrackingzyx987_validString(objArr[i].id) + ');" /></td>';
			}
			tempRows += '<td>' + groupstrackingzyx987_validString(objArr[i].createtimeutc) + '</td><td>' + (groupstrackingzyx987_validString(objArr[i].status) === 1 ? 'ACTIVE' : 'INACTIVE') + '</td></tr>';
		}
		jQuery('tbody#groupstracking_constant').html(tempRows);
		var totalconstantquantity = mydata["total"] == null ? '0' : mydata["total"];
		jQuery('span#totalconstantquantity').text(totalconstantquantity);
		jQuery('img#admin_constantlist_loader').hide();
	}).fail(function( jqXHR, textStatus ) {
		//alert( "Request constant list failed: " + textStatus );
	});
}

function groupstrackingzyx987_capitalizeFirstLetter_lowercaseRestLetters(str) {
	if (typeof str === 'undefined' || str == null) {return "";};
	var tempStr = str.toLowerCase();
	return tempStr.charAt(0).toUpperCase() + tempStr.slice(1);
}

function groupstrackingzyx987_updategroupusersseewhichusers_checkradiobuttonbelong() {
	var checked = false;
	jQuery('input.groupstrackingzyx987_checkboxes_seeusers').each(function(i, obj) {
		if(jQuery(this).prop('checked')) {
			checked = true;
		}
	});
	if(checked) {
		jQuery('input#belongtogroup_no').prop('checked', false);
		jQuery('input#belongtogroup_yes').prop('checked', true);
	} else {
		//jQuery('input#belongtogroup_no').prop('checked', true);
		//jQuery('input#belongtogroup_yes').prop('checked', false);
	}
}

function groupstrackingzyx987_updategroupusersseewhichusers_resetUsersDropdownlist() {
	jQuery('select#groupstrackingzyx987_updategroupusersseewhichusersuser').val('-1');
	jQuery('input#belongtogroup_no').prop('checked', false);
	jQuery('input#belongtogroup_yes').prop('checked', false);
}

function groupstrackingzyx987_updategroupusersseewhichusers_checkallcheckboxes() {
	jQuery('input.groupstrackingzyx987_checkboxes_seeusers').prop('checked', true);
	jQuery('input#belongtogroup_no').prop('checked', false);
	jQuery('input#belongtogroup_yes').prop('checked', true);
}

function groupstrackingzyx987_updategroupusersseewhichusers_uncheckallcheckboxes() {
	jQuery('input.groupstrackingzyx987_checkboxes_seeusers').prop('checked', false);
	//jQuery('input#belongtogroup_no').prop('checked', true);
	//jQuery('input#belongtogroup_yes').prop('checked', false);
}

function groupstrackingzyx987_updategroupusersseewhichusers_getSeeWhichUsersForGroupUser() {
	var groupid = parseInt(jQuery('select#groupstrackingzyx987_updategroupusersseewhichusersgroup').val());
	jQuery('p#groupstrackingzyx987_updategroupusersseewhichuserscheckboxes').hide();
	//jQuery('p#groupstrackingzyx987_updategroupusersseewhichuserscheckboxes').html('');
	if (isNaN(groupid) || groupid <= 0) { return alert('Please choose a group.');}

	var userid = parseInt(jQuery('select#groupstrackingzyx987_updategroupusersseewhichusersuser').val());
	if (isNaN(userid) || userid <= 0) { return alert('Please choose a user.');}
	jQuery('input#groupstrackingzyx987_updategroupusersseewhichuserssubmit').hide();
	jQuery('img#admin_updategroupusersseewhichusers_seewhichusers_loader').show();
	if(jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  userid).length > 0) {
		jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  userid).hide();
		jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  userid).prop('checked', false);
		jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  userid).next().hide();
	}

	jQuery.ajax({
		type: "POST",
		url: ajaxurl,
		data: {groupstrackingzyx987_hidden_security_updategroupusersseewhichusers_getseewhichusersforgroup:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_updategroupusersseewhichusers_getseewhichusersforgroup' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:'groupstrackingzyx987_updategroupusersseewhichusers_getseewhichusersforgroup', groupid:groupid, userid:userid}
	}).done(function (mydata) {
		jQuery('input.groupstrackingzyx987_checkboxes_seeusers').prop('checked', false);
		if (mydata.length > 0) {
			var temp = '', counter = 0;
			for (var i = 0; i < mydata.length; i++) {
				if (mydata[i]["seeuserid"] === null) {
					counter++;
				} else if ((!isNaN(parseInt(mydata[i]["seeuserid"]))) && parseInt(mydata[i]["seeuserid"]) !== userid) {
					if(jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  parseInt(mydata[i]["seeuserid"])).length > 0) {
						jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  parseInt(mydata[i]["seeuserid"])).prop('checked', true);
					}
				}
				//if (mydata[i]["groupid"] === groupid) {
				//	counter++;
				//}
				//temp += '<input class="groupstrackingzyx987_checkboxes_seeusers" type="checkbox" id="groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' + mydata[i]["seeuserid"] + '" name="groupstrackingzyx987_updategroupusersseewhichusers_seeuser[]" onclick="groupstrackingzyx987_updategroupusersseewhichusers_checkradiobuttonbelong();" value="' + mydata[i]["seeuserid"] + '" ' + ((mydata[i]["groupid"] === groupid && mydata[i]["userid"] === userid && mydata[i]["seeuserid"] === userid) ? 'checked' : '') + '><span style="">' + groupstrackingzyx987_capitalizeFirstLetter_lowercaseRestLetters(mydata[i]["firstname"]) + ' ' + groupstrackingzyx987_capitalizeFirstLetter_lowercaseRestLetters(mydata[i]["lastname"]) + '(' + mydata[i]["userid"] + ')' + '</span>&nbsp;&nbsp;&nbsp;&nbsp;';
			}
			jQuery('input#belongtogroup_yes').click();
			//jQuery('p#groupstrackingzyx987_updategroupusersseewhichuserscheckboxes').html(temp);
			/*if (counter == 1 && counter == mydata.length) {
				jQuery('input#belongtogroup_yes').click();
			} else if (counter == 0) {
				
			}*/
		} else {
			jQuery('input#belongtogroup_no').click();
		}
		jQuery('img#admin_updategroupusersseewhichusers_seewhichusers_loader').hide();
		jQuery('p#groupstrackingzyx987_updategroupusersseewhichuserscheckboxes').show();
		jQuery('p#groupstrackingzyx987_updategroupusersseewhichuserscheckboxes *').show();
		if(jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  userid).length > 0) {
			jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  userid).hide();
			jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  userid).prop('checked', false);
			jQuery('input#groupstrackingzyx987_updategroupusersseewhichusers_seeuser_' +  userid).next().hide();
	   }
		//jQuery('input.groupstrackingzyx987_checkboxes_seeusers').show();
		jQuery('input#groupstrackingzyx987_updategroupusersseewhichuserssubmit').show();
	});
}

jQuery(document).ready(function(){
	jQuery("select.presetto_1").val('-1');
	jQuery('div#groupstracking_tabs').tabs();
	jQuery('div#groupstracking_tabs_1 select').val('14days');
	jQuery("body").append(mediummodalElementContainer);
	jQuery('div#mymediummodal').html('');
	jQuery("body").append(largemodalElementContainer);
	jQuery('div#mylargemodal').html('');
	document.getElementById('mymediummodal').title = '';
	document.getElementById('mylargemodal').title = '';
	jQuery("input:text").val('');
	jQuery('input#belongtogroup_no').prop('checked', false);
	jQuery('input#belongtogroup_yes').prop('checked', false);

	jQuery(window).resize(function() {ng
		jQuery("div#mylargemodal").parent().css("width", jQuery(window).width()).css("height", jQuery(window).height()).css("top", 0);
		jQuery("div#mylargemodal").css("width", jQuery(window).width());
	});

	groupstrackingzyx987_getRolesList();
	groupstrackingzyx987_getConstantsList();
	groupstrackingzyx987_getGroupcategoriesList();
	groupstrackingzyx987_getGroupsList();
	groupstrackingzyx987_getDepartmentsList();
	groupstrackingzyx987_getUsersList();
	groupstrackingzyx987_getGroupUsersSeeusersList();
	groupstrackingzyx987_getLogsList();

	if (jQuery('div.master_pwrapper').length > 0) {
		jQuery('div.master_pwrapper').on( 'click keydown', 'div.master_mypagination.master_mypagination_admin_groupcategory > ul.pagination > li:not(.noborder):not(.disabled)', function (event) {
			if (groupstrackingzyx987_isClickEnterSpaceEvent(event) === true) {
				var topagenumber = isNaN(parseInt(jQuery(this).text())) ? 0 : parseInt(jQuery(this).text());
				var currentpage2;
				if (jQuery(this).hasClass('prev')){
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_groupcategory > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_groupcategory > ul.pagination > li.active > a').first().text());
					topagenumber = Math.max(1, (currentpage2-1));
				} else if (jQuery(this).hasClass('next')){ 
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_groupcategory > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_groupcategory > ul.pagination > li.active > a').first().text());
					topagenumber = Math.min(totalpagenumber_onload_admin_groupcategory, (currentpage2+1));
				}
				var sortby = jQuery("select#groupstracking_groupcategory_sortby").val();
				groupstrackingzyx987_showResultOnAjaxReloadedPage(topagenumber, 'groupcategory');
			}
		});

		jQuery('div.master_pwrapper').on( 'click keydown', 'div.master_mypagination.master_mypagination_admin_group > ul.pagination > li:not(.noborder):not(.disabled)', function (event) {
			if (groupstrackingzyx987_isClickEnterSpaceEvent(event) === true) {
				var topagenumber = isNaN(parseInt(jQuery(this).text())) ? 0 : parseInt(jQuery(this).text());
				var currentpage2;
				if (jQuery(this).hasClass('prev')){
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_group > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_group > ul.pagination > li.active > a').first().text());
					topagenumber = Math.max(1, (currentpage2-1));
				} else if (jQuery(this).hasClass('next')){ 
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_group > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_group > ul.pagination > li.active > a').first().text());
					topagenumber = Math.min(totalpagenumber_onload_admin_group, (currentpage2+1));
				}
				var sortby = jQuery("select#groupstracking_group_sortby").val();
				groupstrackingzyx987_showResultOnAjaxReloadedPage(topagenumber, 'group');
			}
		});

		jQuery('div.master_pwrapper').on( 'click keydown', 'div.master_mypagination.master_mypagination_admin_role > ul.pagination > li:not(.noborder):not(.disabled)', function (event) {
			if (groupstrackingzyx987_isClickEnterSpaceEvent(event) === true) {
				var topagenumber = isNaN(parseInt(jQuery(this).text())) ? 0 : parseInt(jQuery(this).text());
				var currentpage2;
				if (jQuery(this).hasClass('prev')){
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_role > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_role > ul.pagination > li.active > a').first().text());
					topagenumber = Math.max(1, (currentpage2-1));
				} else if (jQuery(this).hasClass('next')){ 
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_role > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_role > ul.pagination > li.active > a').first().text());
					topagenumber = Math.min(totalpagenumber_onload_admin_role, (currentpage2+1));
				}
				var sortby = jQuery("select#groupstracking_role_sortby").val();
				groupstrackingzyx987_showResultOnAjaxReloadedPage(topagenumber, 'role');
			}
		});

		jQuery('div.master_pwrapper').on( 'click keydown', 'div.master_mypagination.master_mypagination_admin_user > ul.pagination > li:not(.noborder):not(.disabled)', function (event) {
			if (groupstrackingzyx987_isClickEnterSpaceEvent(event) === true) {
				var topagenumber = isNaN(parseInt(jQuery(this).text())) ? 0 : parseInt(jQuery(this).text());
				var currentpage2;
				if (jQuery(this).hasClass('prev')){
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_user > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_user > ul.pagination > li.active > a').first().text());
					topagenumber = Math.max(1, (currentpage2-1));
				} else if (jQuery(this).hasClass('next')){ 
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_user > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_user > ul.pagination > li.active > a').first().text());
					topagenumber = Math.min(totalpagenumber_onload_admin_user, (currentpage2+1));
				}
				var sortby = jQuery("select#groupstracking_user_sortby").val();
				groupstrackingzyx987_showResultOnAjaxReloadedPage(topagenumber, 'user');
			}
		});
		
		jQuery('div.master_pwrapper').on( 'click keydown', 'div.master_mypagination.master_mypagination_admin_groupuserseeuser > ul.pagination > li:not(.noborder):not(.disabled)', function (event) {
			if (groupstrackingzyx987_isClickEnterSpaceEvent(event) === true) {
				var topagenumber = isNaN(parseInt(jQuery(this).text())) ? 0 : parseInt(jQuery(this).text());
				var currentpage2;
				if (jQuery(this).hasClass('prev')){
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_groupuserseeuser > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_groupuserseeuser > ul.pagination > li.active > a').first().text());
					topagenumber = Math.max(1, (currentpage2-1));
				} else if (jQuery(this).hasClass('next')){ 
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_groupuserseeuser > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_groupuserseeuser > ul.pagination > li.active > a').first().text());
					topagenumber = Math.min(totalpagenumber_onload_admin_groupuserseeuser, (currentpage2+1));
				}
				var sortby = jQuery("select#groupstracking_groupuserseeuser_sortby").val();
				groupstrackingzyx987_showResultOnAjaxReloadedPage(topagenumber, 'groupuserseeuser');
			}
		});

		jQuery('div.master_pwrapper').on( 'click keydown', 'div.master_mypagination.master_mypagination_admin_department > ul.pagination > li:not(.noborder):not(.disabled)', function (event) {
			if (groupstrackingzyx987_isClickEnterSpaceEvent(event) === true) {
				var topagenumber = isNaN(parseInt(jQuery(this).text())) ? 0 : parseInt(jQuery(this).text());
				var currentpage2;
				if (jQuery(this).hasClass('prev')){
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_department > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_department > ul.pagination > li.active > a').first().text());
					topagenumber = Math.max(1, (currentpage2-1));
				} else if (jQuery(this).hasClass('next')){ 
					currentpage2 = isNaN(parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_department > ul.pagination > li.active > a').first().text())) ? 0 : parseInt(jQuery('div.master_pwrapper > div.master_mypagination.master_mypagination_admin_department > ul.pagination > li.active > a').first().text());
					topagenumber = Math.min(totalpagenumber_onload_admin_department, (currentpage2+1));
				}
				var sortby = jQuery("select#groupstracking_department_sortby").val();
				groupstrackingzyx987_showResultOnAjaxReloadedPage(topagenumber, 'department');
			}
		});
	}
	
	isloading = false;
	var myTimerIntervalId = setInterval(function() {
		if (isloading == false) {
			jQuery('div#loadingpage').hide();
			jQuery('div#contengwrap').show();
			clearInterval(myTimerIntervalId);
		}
	}, 500);
}); //end of jQuery(document).ready

var groupstrackingzyx987_confirm = function () {
	if (jQuery('select#groupstrackingzyx987_updategroupusersseewhichusersgroup').val() === '-1') {
		alert('Please select a group.');
		return false;
	}
	if (jQuery('select#groupstrackingzyx987_updategroupusersseewhichusersuser').val() === '-1') {
		alert('Please select a user.');
		return false;
	}
	if (jQuery('input#belongtogroup_no').is(':checked')) {
		if (confirm('Are you sure this user does NOT belong to this group?')) {
			return true;
		} else {
			return false;
		}
	}
};

function groupstrackingzyx987_validateInput(callback) {
	if (typeof callback !== 'undefined' && typeof callback === 'function') {
		return callback();
	}
	return true;
}

function groupstrackingzyx987_confirmDropSP(dropitemname) {
	if (dropitemname !== 'all') {
		if (confirm("Are you sure you want to recreate the " + dropitemname + "?") == true) {
			return true;
		}
	} else {
		if (confirm("Are you sure you want to recreate all the stored procedures?") == true) {
			return true;
		}
	}
	return false;
}

function groupstrackingzyx987_editConstant(element, constantid) {
	jQuery(element).parent().parent().find('span.constantspan').toggle();
	jQuery(element).parent().parent().find('.constantedittextbox').toggle();
}

function groupstrackingzyx987_submitConstantValue(textboxid, constantid, constantname) {
	if (textboxid === '' || jQuery('#' + textboxid).length === 0) {return "Text box does not exist";}
	var myvalue = jQuery('#' + textboxid).val();
	var myname = ((typeof constantname === 'undefined') ? '' : (constantname === null ? '' : constantname));

	<?php
	if ( isset( $_SERVER['REQUEST_URI'] ) ) {
		$protocol = is_ssl() ? 'https://' : 'http://';
		$urlparts = wp_parse_url( home_url() );
		$protocol = esc_html( $urlparts['scheme'] ) . '://';
		$domain2 = esc_html( $urlparts['host'] );
		$request_uri = esc_html( sanitize_text_field( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) );
		$myurl = strtok( $protocol . $domain2 . $request_uri, '?' );
		if ( substr( $myurl, -1 ) === '/' ) {
			$myurl = substr( $myurl, 0, -1 );
		}
		echo 'var mypluginurl = "' . esc_html( $myurl ) . '";';
	} else {
		echo 'var mypluginurl = "' . esc_html( home_url() ) . '";';
	}
	?>

	jQuery.ajax({
		type: "POST",
		url: ajaxurl,
		data: {groupstrackingzyx987_hidden_security_editconstantvalue:"<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_edit_constantvalue' ) ); ?>",groupstrackingzyx987_hidden:"Y",action:"groupstrackingzyx987_edit_constantvalue", id: constantid, name: myname, value: myvalue, pluginurl: mypluginurl}
	}).done(function (mydata) {
		if (mydata === 'Success') {
			groupstrackingzyx987_getConstantsList();
		} else {
			var myresult = mydata === "" ? 'fail' : mydata;
			alert(myresult);
		}
	}).fail(function( jqXHR, textStatus ) {
		alert( "Request failed: " + textStatus );
	});
}
</script>
<div id="loadingpage" style="text-align:center !important;width:100% !important;height: 100% !important;padding: 10px !important;">Loading...
</div>
<div  id="contengwrap" class="wrap" style="display:none;">
<?php
// Search for an existing page with the specified page slug.
$slug = 'groupstracking';
$valid_pages_found = $wpdb->get_results( $wpdb->prepare( "SELECT guid FROM $wpdb->posts WHERE post_type='page' AND post_status NOT IN ( 'pending', 'trash', 'future', 'auto-draft')  AND post_name = %s;", $slug ) );
if ( count( $valid_pages_found ) > 1 ) {
	echo '<h2 style="text-decoration: none;font-weight: bold;">' . esc_html( __( 'Groups Tracking', 'groupstracking_trdom' ) ) . '</h2>';
	echo "<p style='color:red !important;'>" . esc_html( __( 'More than one groups tracking page were created:', 'groupstracking_trdom' ) ) . '</p>';
	$pagecounter = 1;
	foreach ( $valid_pages_found as $page3 ) {
		$temp_page_text = 'Page ' . $pagecounter . ': ' . $page3->guid;
		echo '<p><a target="_blank" style="text-decoration: none;" href=' . esc_html( $page3->guid ) . '>' . esc_html( $temp_page_text ) . '</a></p>';
		$pagecounter++;
	}
} else if ( count( $valid_pages_found ) == 1 ) {
	foreach ( $valid_pages_found as $page2 ) {
		echo '<h2><a target="_blank" style="text-decoration: none;font-weight: bold;" href=' . esc_html( $page2->guid ) . '>' . esc_html( __( 'Groups Tracking', 'groupstracking_trdom' ) ) . '</a></h2>';
	}
} else {
	echo '<h2 style="text-decoration: none;font-weight: bold;">' . esc_html( __( 'Groups Tracking', 'groupstracking_trdom' ) ) . '</h2>';
}
?>
<p>This plugin can track groups on the global map at real time. It will real time show each memeber's location and name on the global map. You need to travel in groups and real time track each other's location on the map? You need to real time monitor your city buses or company trucks' location on the map? You need to real time monitor your company's mobile devices' location? This website can do it for you. No need to install any software, hardware or equipment on your truck, car, computer or cell phone. If you do not open this website, you will not be tracked. When you want to do groups tracking, just use a computer or cell phone's browser to go to this website and choose a group. It's that simple! It can be a one-time use. It can also be used as a backup when your truck or car's GPS device is broken. You can also mirror your iPhone & Android onto Apple CarPlay for group tracking. After plugin activation, go to the "Settings" menu to find the plugin admin page. By default, when you activate this plugin, it will automatically create a landing page for you. For some themes, if it does not automatically create a landing page for you, add this plugin root folder template-groupstracking.php file to your template folder. For example, if you are using theme twentytwenty, then add the template-groupstracking.php file to this folder: WordPress\wp-content\themes\twentytwenty\templates. Then you can create a new page ( not a new post ) using this template. When you use the template method to create a new landing page, do not set the page title to "groupstracking". If you set the page title to "groupstracking", it could conflict with the page automatically created when you activate this plugin. Please read the documents in the "Documents" tab before using this software.</p>
<p>Groups tracking using a browser has some advantages over other GPS equipment tracking systems. User can close the browser to finish the tracking. This is very important because sometimes it is prohibited to track employees outside of work hours. Some other GPS equipment tracking systems need to install some GPS tracking equipment on the vehicle. So employees are tracked outside of work hours, which is prohibited in some countries.</p>
<p>Privacy notice: By using this website, you allow this website to use your approximate or exact location, and you agree that your current approximate or exact location can be shown on the global map on this page and seen by others. We use third party free map services provider MapLibre's map services. If you have any questions about the map services, please contact MapLibre. Here is MapLibre's website: https://maplibre.org/. This website also uses Google Analytics to collect info.</p>
<p>You also need to download the redis server and install to your web hosting server, go to https://redis.io/docs/latest/operate/oss_and_stack/install/install-redis/. If your web server is Windows, you can also download the redis from https://github.com/MicrosoftArchive/redis/releases. Note that it officially support the 64-bit version only. In Windows, the command to start the redis server is the redis-server.exe file path. For example, C:\Program Files\Redis\redis-server.exe. In Linux: sudo systemctl enable redis-server && sudo systemctl start redis-server. In macOS: redis-server</p>
<?php if ( 1 !== intval( $userdetails[0]['canreadinadminpage'] ) ) { ?>
	<p style="color:red;">You are not authorized to read this page. Please contact web admin.</p>
	<?php
	exit;
}
?>
<div id="groupstracking_tabs">
	<ul>
		<li><a href="#groupstracking_tabs_2"><?php echo '<h3>' . esc_html( __( 'Tables 1', 'groupstracking_trdom' ) ) . '</h3>'; ?></a></li>
		<li><a href="#groupstracking_tabs_3"><?php echo '<h3>' . esc_html( __( 'Tables 2', 'groupstracking_trdom' ) ) . '</h3>'; ?></a></li>
		<li><a href="#groupstracking_tabs_4"><?php echo '<h3>' . esc_html( __( 'Tables 3', 'groupstracking_trdom' ) ) . '</h3>'; ?></a></li>
		<li><a href="#groupstracking_tabs_5"><?php echo '<h3>' . esc_html( __( 'Actions', 'groupstracking_trdom' ) ) . '</h3>'; ?></a></li>
		<li><a href="#groupstracking_tabs_6"><?php echo '<h3>' . esc_html( __( 'Re-create stored procedures', 'groupstracking_trdom' ) ) . '</h3>'; ?></a></li>
		<li><a href="#groupstracking_tabs_7"><?php echo '<h3>' . esc_html( __( 'Documents', 'groupstracking_trdom' ) ) . '</h3>'; ?></a></li>
	</ul>
<div id="groupstracking_tabs_2">
	<?php echo '<h3>' . esc_html( __( '1. Group Category:', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php echo '<h3>' . esc_html( __( '1.1 Create a new group category', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php if ( 1 === intval( $userdetails[0]['cancreateinadminpage'] ) ) { ?>
	<form name="groupstracking_form2_1" method="post" action="<?php echo isset( $_SERVER['REQUEST_URI'] ) ? esc_html( str_replace( '%7E', '~', wp_strip_all_tags( esc_html( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) ) ) ) : esc_html( home_url() ); ?>" enctype="multipart/form-data">
		<input type="hidden" name="groupstrackingzyx987_hidden" value="Y">
		<input type="hidden" name="groupstrackingzyx987_hidden_security" value="<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_addgroupcategory' ) ); ?>">
		<p><?php esc_html_e( 'Group Category Name *: ' ); ?><input type="text" name="groupstrackingzyx987_addgroupcategoryname" value="" size="100"><?php esc_html_e( ' e.g. Cancelled' ); ?></p>
		<p><?php esc_html_e( 'Description: ' ); ?><br/><textarea name="groupstrackingzyx987_addgroupcategorydescription" rows="4" cols="100"></textarea><br/></p>

		<p class="submit">
			<input type="submit" name="Submit" onclick="return groupstrackingzyx987_validateInput();" value="<?php esc_html_e( 'Create Group Category', 'groupstracking_trdom' ); ?>" />
		</p>
	</form>
	<?php } else { ?>
			<p style="color:red;">You are not authorized to create a new group category. Please contact web admin.</p>
	<?php } ?>
		<hr />
	<?php echo '<h3>' . esc_html( __( '1.2 Group Category list', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<div id="groupstracking_groupcategory_container">
		<p>Search Name: <input type="text" id="groupstracking_groupcategory_name" name="groupstracking_groupcategory_name" class="" value="" size="50" /></p>
		<p>Search Group Category Status: 
			<select id="groupstracking_groupcategory_status" name="groupstracking_groupcategory_status" class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="1" >ACTIVE</option>
				<option value="0" >NOT ACTIVE</option>
			</select>
		</p>

		<p>
			<input type="button" id="groupstracking_groupcategory_search" name="groupstracking_groupcategory_search" class="" value="Search" onclick="groupstrackingzyx987_getGroupcategoriesList();" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="button" id="groupstracking_groupcategory_searchreset" name="groupstracking_groupcategory_searchreset" class="" value="Reset" onclick="groupstrackingzyx987_resetGroupcategoriesSearchParameters();" style="background-color:grey;"/>
		</p>

		<p>Items per Page:
			<select id="groupstracking_groupcategory_itemsperpage" name="groupstracking_groupcategory_itemsperpage" onchange="groupstrackingzyx987_getGroupcategoriesList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="10" >10</option>
				<option value="20" >20</option>
				<option value="40" >40</option>
				<option value="60" >60</option>
				<option value="80" >80</option>
				<option value="100" >100</option>
			</select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

			Sort By:
			<select id="groupstracking_groupcategory_sortby" name="groupstracking_groupcategory_sortby" onchange="groupstrackingzyx987_getGroupcategoriesList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="id|asc" >ID low-high</option>
				<option value="id|desc" >ID high-low</option>
				<option value="name|asc" >Name a-z</option>
				<option value="name|desc" >Name z-a</option>
				<option value="createtimeutc|asc" >Created Date old-new</option>
				<option value="createtimeutc|desc" >Created Date new-old</option>
			</select>
		</p>

		Total group categories: <span id="totalgroupcategoryquantity"></span><img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_groupcategorylist_loader" alt="loading" style="display:none;" />

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_groupcategory" style="display: inline-block;"></div>
		</div>

		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th></th>
					<th>ID</th>
					<th>Name</th>
					<th>Description</th>
					<th>Created Date(UTC)</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody id="groupstracking_groupcategory">
			</tbody>
		</table>

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_groupcategory" style="display: inline-block;"></div>
		</div>
	</div><hr/>

	<?php echo '<h3>' . esc_html( __( '2. Group:', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php echo '<h3>' . esc_html( __( '2.1 Create a new group', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php if ( 1 === intval( $userdetails[0]['cancreateinadminpage'] ) ) { ?>
	<form name="groupstracking_form3_1" method="post" action="<?php echo isset( $_SERVER['REQUEST_URI'] ) ? esc_html( str_replace( '%7E', '~', wp_strip_all_tags( esc_html( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) ) ) ) : esc_html( home_url() ); ?>" enctype="multipart/form-data">
		<input type="hidden" name="groupstrackingzyx987_hidden" value="Y">
		<input type="hidden" name="groupstrackingzyx987_hidden_security" value="<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_addGroup' ) ); ?>">
		<p><?php esc_html_e( 'Group category *: ' ); ?>
		<select id="groupstrackingzyx987_addgroupcategory"  name="groupstrackingzyx987_addgroupcategory" class="presetto_1">
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activegroupcategories as $groupcategory ) { ?>
		   <option value="<?php echo intval( $groupcategory->id ); ?>" ><?php echo esc_html( $groupcategory->name ); ?></option>
		   <?php } ?>
		 </select></p>

		<p><?php esc_html_e( 'Group Name *: ' ); ?><input type="text" name="groupstrackingzyx987_addgroupname" value="" size="100"></p>
		<p><?php esc_html_e( 'Description: ' ); ?><br/><textarea name="groupstrackingzyx987_addgroupdescription" rows="4" cols="100"></textarea><br/></p>

		<p class="submit">
			<input type="submit" name="Submit" onclick="return groupstrackingzyx987_validateInput();" value="<?php esc_html_e( 'Create Group', 'groupstracking_trdom' ); ?>" />
		</p>
	</form>
	<?php } else { ?>
			<p style="color:red;">You are not authorized to create a new group. Please contact web admin.</p>
	<?php } ?>
	<hr />

	<?php echo '<h3>' . esc_html( __( '2.2 Group list', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<div id="groupstracking_group_container">
		<p>Search Name: <input type="text" id="groupstracking_group_name" name="groupstracking_group_name" class="" value="" size="50" /></p>
		<p>Search Group Status:
			<select id="groupstracking_group_status" name="groupstracking_group_status" class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="1" >ACTIVE</option>
				<option value="0" >NOT ACTIVE</option>
			</select>
		</p>

		<p>
		<input type="button" id="groupstracking_group_search" name="groupstracking_group_search" class="" value="Search" onclick="groupstrackingzyx987_getGroupsList();" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="button" id="groupstracking_group_searchreset" name="groupstracking_group_searchreset" class="" value="Reset" onclick="groupstrackingzyx987_resetGroupsSearchParameters();" style="background-color:grey;"/>
		</p>

		<p>Items per Page:
			<select id="groupstracking_group_itemsperpage" name="groupstracking_group_itemsperpage" onchange="groupstrackingzyx987_getGroupsList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="10" >10</option>
				<option value="20" >20</option>
				<option value="40" >40</option>
				<option value="60" >60</option>
				<option value="80" >80</option>
				<option value="100" >100</option>
			</select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

			Sort By:
			<select id="groupstracking_group_sortby" name="groupstracking_group_sortby" onchange="groupstrackingzyx987_getGroupsList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="id|asc" >ID low-high</option>
				<option value="id|desc" >ID high-low</option>
				<option value="name|asc" >Name a-z</option>
				<option value="name|desc" >Name z-a</option>
				<option value="createtimeutc|asc" >Created Date old-new</option>
				<option value="createtimeutc|desc" >Created Date new-old</option>
			</select>
		</p>

		Total groups: <span id="totalgroupquantity"></span><img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_grouplist_loader" alt="loading" style="display:none;" />

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_group" style="display: inline-block;"></div>
		</div>

		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th></th>
					<th>ID</th>
					<th>Name</th>
					<th>Description</th>
					<th>Group Category Name</th>
					<th>Created Date(UTC)</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody id="groupstracking_group">
			</tbody>
		</table>

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_group" style="display: inline-block;"></div>
		</div>
	</div>
</div>
<div id="groupstracking_tabs_3">
	<?php echo '<h3>' . esc_html( __( '3. User:', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php echo '<h3>' . esc_html( __( '3.1 Create a new user', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php if ( 1 === intval( $userdetails[0]['cancreateinadminpage'] ) ) { ?>
	<form name="groupstracking_form6_1" method="post" action="<?php echo isset( $_SERVER['REQUEST_URI'] ) ? esc_html( str_replace( '%7E', '~', wp_strip_all_tags( esc_html( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) ) ) ) : esc_html( home_url() ); ?>" enctype="multipart/form-data">
		<input type="hidden" name="groupstrackingzyx987_hidden" value="Y">
		<input type="hidden" name="groupstrackingzyx987_hidden_security" value="<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_addUser' ) ); ?>">

		<p><?php esc_html_e( 'First name *: ' ); ?><input type="text" name="groupstrackingzyx987_adduserfirstname" value="" size="50"><?php esc_html_e( ' e.g. John' ); ?></p>
		<p><?php esc_html_e( 'Last name *: ' ); ?><input type="text" name="groupstrackingzyx987_adduserlastname" value="" size="50"><?php esc_html_e( ' e.g. Jackson' ); ?></p>
		<p><?php esc_html_e( 'WordPress user ID *: ' ); ?>
		<select name="groupstrackingzyx987_adduserid"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $active_wp_users as $user ) { ?>
		   <option value="<?php echo intval( $user['ID'] ); ?>" style=""><?php echo esc_html( $user['display_name'] ) . ' (' . intval( $user['ID'] ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p><?php esc_html_e( 'Report to WordPress user ID *: ' ); ?>
		<select name="groupstrackingzyx987_adduserreportto"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $active_wp_users as $user ) { ?>
		   <option value="<?php echo intval( $user['ID'] ); ?>" style=""><?php echo esc_html( $user['display_name'] ) . ' (' . intval( $user['ID'] ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p><?php esc_html_e( 'User can read data in admin page (default is NO): ' ); ?>
		<select name="groupstrackingzyx987_addusercanreadinadminpage"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>

		<p><?php esc_html_e( 'User can create data in admin page (default is NO): ' ); ?>
		<select name="groupstrackingzyx987_addusercancreateinadminpage"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>
		<p><?php esc_html_e( 'User can edit data in admin page (default is NO): ' ); ?>
		<select name="groupstrackingzyx987_addusercaneditinadminpage"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>
		<p><?php esc_html_e( 'User can activate data in admin page (default is NO): ' ); ?>
		<select name="groupstrackingzyx987_addusercanactivateinadminpage"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>
		<p><?php esc_html_e( 'User can deactivate data in admin page (default is NO): ' ); ?>
		<select name="groupstrackingzyx987_addusercandeactivateinadminpage"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>

		<p><?php esc_html_e( 'Role : ' ); ?>
		<select name="groupstrackingzyx987_adduserrole"  class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activeroles as $role3 ) { ?>
		   <option value="<?php echo intval( $role3->id ); ?>" style="<?php echo '1' === $role3->status ? '' : 'color:grey;'; ?>"><?php echo esc_html( $role3->name ) . ' (' . intval( $role3->id ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p><?php esc_html_e( 'Department : ' ); ?>
		<select name="groupstrackingzyx987_adduserdepartment"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activedepartments as $department ) { ?>
		   <option value="<?php echo intval( $department->id ); ?>" style="<?php echo '1' === $department->status ? '' : 'color:grey;'; ?>"><?php echo esc_html( $department->name ) . ' (' . intval( $department->id ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p><?php esc_html_e( 'Status (default is active): ' ); ?>
		<select name="groupstrackingzyx987_adduserstatus"  class="presetto_1"  >
		   <option value="-1">Please choose one...</option>
		   <option value="1">ACTIVE</option>
		   <option value="0">NOT ACTIVE</option>
		</select></p>

		<p><?php esc_html_e( 'Email : ' ); ?><input type="text" name="groupstrackingzyx987_adduseremail" value="" size="50"><?php esc_html_e( ' e.g. abc@gmail.com' ); ?></p>
		<p><?php esc_html_e( 'Phone : ' ); ?><input type="text" name="groupstrackingzyx987_adduserphone" value="" size="50"><?php esc_html_e( ' e.g. 123-456-7890' ); ?></p>
		<p><?php esc_html_e( 'Address : ' ); ?><input type="text" name="groupstrackingzyx987_adduseraddress" value="" size="50"><?php esc_html_e( ' e.g. 123 main road' ); ?></p>
		<p><?php esc_html_e( 'Address 2 : ' ); ?><input type="text" name="groupstrackingzyx987_adduseraddress2" value="" size="50"><?php esc_html_e( ' e.g. suite 201' ); ?></p>
		<p><?php esc_html_e( 'City : ' ); ?><input type="text" name="groupstrackingzyx987_addusercity" value="" size="50"><?php esc_html_e( ' e.g. London' ); ?></p>
		<p><?php esc_html_e( 'Province/State : ' ); ?><input type="text" name="groupstrackingzyx987_adduserprovince" value="" size="50"><?php esc_html_e( ' e.g. Iowa' ); ?></p>
		<p><?php esc_html_e( 'Country : ' ); ?><input type="text" name="groupstrackingzyx987_addusercountry" value="" size="50"><?php esc_html_e( ' e.g. Canada' ); ?></p>
		<p><?php esc_html_e( 'ZIP : ' ); ?><input type="text" name="groupstrackingzyx987_adduserzip" value="" size="50"><?php esc_html_e( ' e.g. 03897' ); ?></p>
		<p><?php esc_html_e( 'Description: ' ); ?><br/><textarea name="groupstrackingzyx987_adduserdescription" rows="4" cols="100"></textarea><br/></p>

		<p class="submit">
			<input type="submit" name="Submit" onclick="return groupstrackingzyx987_validateInput();" value="<?php esc_html_e( 'Create User', 'groupstracking_trdom' ); ?>" />
		</p>
	</form>
	<?php } else { ?>
			<p style="color:red;">You are not authorized to create a new user. Please contact web admin.</p>
	<?php } ?>
		<hr />
	<?php echo '<h3>' . esc_html( __( '3.2 User list', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<div id="groupstracking_order_container">
		<p>Search User ID:
		<select id="groupstracking_user_userid" name="groupstracking_user_userid" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $active_wp_users as $user ) { ?>
		   <option value="<?php echo intval( $user['ID'] ); ?>" style=""><?php echo esc_html( $user['display_name'] ) . ' (' . intval( $user['ID'] ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p>Search User Full Name: <input type="text" id="groupstracking_user_userfullname" name="groupstracking_user_userfullname" class="" value="" size="50" /></p>

		<p>Search User Email: <input type="text" id="groupstracking_user_email" name="groupstracking_user_email" class="" value="" size="50" /></p>	

		<p><?php esc_html_e( 'Report to user ID *: ' ); ?>
		<select id="groupstracking_user_reportto" name="groupstracking_user_reportto" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $active_wp_users as $user ) { ?>
		   <option value="<?php echo intval( $user['ID'] ); ?>" style=""><?php echo esc_html( $user['display_name'] ) . ' (' . intval( $user['ID'] ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p><?php esc_html_e( 'User can read data in admin page : ' ); ?>
		<select id="groupstracking_user_canreadinadminpage" name="groupstracking_user_canreadinadminpage" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>

		<p><?php esc_html_e( 'User can create data in admin page : ' ); ?>
		<select id="groupstracking_user_cancreateinadminpage" name="groupstracking_user_cancreateinadminpage" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>
		<p><?php esc_html_e( 'User can edit data in admin page : ' ); ?>
		<select id="groupstracking_user_caneditinadminpage" name="groupstracking_user_caneditinadminpage" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>
		<p><?php esc_html_e( 'User can activate data in admin page : ' ); ?>
		<select id="groupstracking_user_canactivateinadminpage" name="groupstracking_user_canactivateinadminpage" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>
		<p><?php esc_html_e( 'User can deactivate data in admin page : ' ); ?>
		<select id="groupstracking_user_candeactivateinadminpage" name="groupstracking_user_candeactivateinadminpage" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <option value="1">YES</option>
		   <option value="0">NO</option>
		</select></p>

		<p><?php esc_html_e( 'Role : ' ); ?>
		<select id="groupstracking_user_roleid" name="groupstracking_user_roleid" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activeroles as $role2 ) { ?>
		   <option value="<?php echo intval( $role2->id ); ?>" style="<?php echo '1' === $role2->status ? '' : 'color:grey;'; ?>"><?php echo esc_html( $role2->name ) . ' (' . intval( $role2->id ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p><?php esc_html_e( 'Department : ' ); ?>
		<select id="groupstracking_user_departmentid" name="groupstracking_user_departmentid" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activedepartments as $department ) { ?>
		   <option value="<?php echo intval( $department->id ); ?>" style="<?php echo '1' === $department->status ? '' : 'color:grey;'; ?>"><?php echo esc_html( $department->name ) . ' (' . intval( $department->id ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p>Search User Status: 
			<select id="groupstracking_user_status" name="groupstracking_user_status" class="presetto_1">
				<option value="-1">Please choose one...</option>
				<option value="1" >ACTIVE</option>
				<option value="0" >NOT ACTIVE</option>
			</select>
		</p>

		<p>
			<input type="button" id="groupstracking_user_search" name="groupstracking_user_search" class="" value="Search" onclick="groupstrackingzyx987_getUsersList();" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="button" id="groupstracking_user_searchreset" name="groupstracking_user_searchreset" class="" value="Reset" onclick="groupstrackingzyx987_resetUsersSearchParameters();" style="background-color:grey;"/>
		</p>

		<p style="color:red;">This is not WordPress' wp_users table. This table name is wp_groupstrackingzyx987_users. All the users in this table can access the plugin's landing page. But only users with WordPress administrator role can access the dashboard settings page for this plugin.</p>

		<p style="color:red;">After adding users to the wp_groupstrackingzyx987_users table, you need to go to tab "Actions" 1 and 2 to add users to a group and edit a group user can see which users on the map. By default, a group user can only see self's location on the map.</p>
		<p>Items per Page: 
			<select id="groupstracking_user_itemsperpage" name="groupstracking_user_itemsperpage" onchange="groupstrackingzyx987_getUsersList();" class="presetto_1">
				<option value="-1">Please choose one...</option>
				<option value="10" >10</option>
				<option value="20" >20</option>
				<option value="40" >40</option>
				<option value="60" >60</option>
				<option value="80" >80</option>
				<option value="100" >100</option>
			</select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

			Sort By:
			<select id="groupstracking_user_sortby" name="groupstracking_user_sortby" onchange="groupstrackingzyx987_getUsersList();" class="presetto_1">
				<option value="-1">Please choose one...</option>
				<option value="id|asc" >ID low-high</option>
				<option value="id|desc" >ID high-low</option>
				<option value="userid|asc" >User ID low-high</option>
				<option value="userid|desc" >User ID high-low</option>
				<option value="userfullname|asc" >User Full Name a-z</option>
				<option value="userfullname|desc" >User Full Name z-a</option>
			</select>
		</p>

		Total users: <span id="totaluserquantity"></span><img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_userlist_loader" alt="loading" style="display:none;" />

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_user" style="display: inline-block;"></div>
		</div>

		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th></th>
					<th>ID</th>
					<th>First name</th>
					<th>Last name</th>
					<th>User ID</th>
					<th>can read in adminpage</th>
					<th>can create in adminpage</th>
					<th>can edit in adminpage</th>
					<th>can activate in adminpage</th>
					<th>can deactivate in adminpage</th>
					<th>Report to user ID</th>
					<th>Role</th>
					<th>Department</th>
					<th>Status</th>
					<th>Email</th>
					<th>Phone</th>
					<th>Address</th>
					<th>Address2</th>
					<th>City</th>
					<th>Province</th>
					<th>Country</th>
					<th>ZIP</th>
					<th>Description</th>
					<th>Created(UTC)</th>
				</tr>
			</thead>
			<tbody id="groupstracking_user">
			</tbody>
		</table>

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_user" style="display: inline-block;"></div>
		</div>
	</div><hr/>

	<?php echo '<h3>' . esc_html( __( '4. Group - User - See User list', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<div id="groupstracking_groupuserseeuser_container">
		<p>Search Group Category ID:
		<select id="groupstracking_groupuserseeuser_groupcategoryid" name="groupstracking_groupuserseeuser_groupcategoryid" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activegroupcategories as $groupcategory ) { ?>
		   <option value="<?php echo intval( $groupcategory->id ); ?>" style=""><?php echo esc_html( $groupcategory->name ) . ' (' . intval( $groupcategory->id ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p>Search Group Category Name: <input type="text" id="groupstracking_groupuserseeuser_groupcategoryname" name="groupstracking_groupuserseeuser_groupcategoryname" class="" value="" size="50" /></p>

		<p>Search Group ID:
		<select id="groupstracking_groupuserseeuser_groupid" name="groupstracking_groupuserseeuser_groupid" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activegroups as $group ) { ?>
		   <option value="<?php echo intval( $group->id ); ?>" style=""><?php echo esc_html( $group->name ) . ' (' . intval( $group->id ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p>Search Group Name: <input type="text" id="groupstracking_groupuserseeuser_groupname" name="groupstracking_groupuserseeuser_groupname" class="" value="" size="50" /></p>

		<p>Search User ID:
		<select id="groupstracking_groupuserseeuser_userid" name="groupstracking_groupuserseeuser_userid" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $active_wp_users as $user ) { ?>
		   <option value="<?php echo intval( $user['ID'] ); ?>" style=""><?php echo esc_html( $user['display_name'] ) . ' (' . intval( $user['ID'] ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p>Search User Full Name: <input type="text" id="groupstracking_groupuserseeuser_userfullname" name="groupstracking_groupuserseeuser_userfullname" class="" value="" size="50" /></p>

		<p>Search See User ID:
		<select id="groupstracking_groupuserseeuser_seeuserid" name="groupstracking_groupuserseeuser_seeuserid" class="presetto_1" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $active_wp_users as $user ) { ?>
		   <option value="<?php echo intval( $user['ID'] ); ?>" style=""><?php echo esc_html( $user['display_name'] ) . ' (' . intval( $user['ID'] ) . ')'; ?></option>
		   <?php } ?>
		</select></p>

		<p>Search See User Full Name: <input type="text" id="groupstracking_groupuserseeuser_seeuserfullname" name="groupstracking_groupuserseeuser_seeuserfullname" class="" value="" size="50" /></p>

		<p>
			<input type="button" id="groupstracking_groupuserseeuser_search" name="groupstracking_groupuserseeuser_search" class="" value="Search" onclick="groupstrackingzyx987_getGroupUsersSeeusersList();" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="button" id="groupstracking_groupuserseeuser_searchreset" name="groupstracking_groupuserseeuser_searchreset" class="" value="Reset" onclick="groupstrackingzyx987_resetGroupUsersSeeusersSearchParameters();" style="background-color:grey;"/>
		</p>

		<p style="color:red;">This table name is wp_groupstrackingzyx987_group_user_seeuser. Each group has some users. Each user can self and some other users' location on the map. To edit this table, go to tab "Actions" -> 1. Edit a group's user can see which users.</p>

		<p style="color:red;">This table is about, in a group (group), a user (user) can see which other users (seeuser). If seeuserid is empty, it means in this group, this user can ONLY see self on the map. For example, in a logistics company, managers need to see each truck driver's location on the map. But a truck driver does not need to see managers and other truck drivers' location on the map.</p>

		<p>Items per Page: 
			<select id="groupstracking_groupuserseeuser_itemsperpage" name="groupstracking_groupuserseeuser_itemsperpage" onchange="groupstrackingzyx987_getGroupUsersSeeusersList();" class="presetto_1">
				<option value="-1">Please choose one...</option>
				<option value="10" >10</option>
				<option value="20" >20</option>
				<option value="40" >40</option>
				<option value="60" >60</option>
				<option value="80" >80</option>
				<option value="100" >100</option>
			</select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

			Sort By:
			<select id="groupstracking_groupuserseeuser_sortby" name="groupstracking_groupuserseeuser_sortby" onchange="groupstrackingzyx987_getGroupUsersSeeusersList();" class="presetto_1">
				<option value="-1">Please choose one...</option>
				<option value="groupid|asc" >Group ID low-high</option>
				<option value="groupid|desc" >Group ID high-low</option>
				<option value="userid|asc" >User ID low-high</option>
				<option value="userid|desc" >User ID high-low</option>
				<option value="userfullname|asc" >User Full Name a-z</option>
				<option value="userfullname|desc" >User Full Name z-a</option>
			</select>
		</p>

		Total records: <span id="totalgroupuserseeuserquantity"></span><img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_groupuserseeuserlist_loader" alt="loading" style="display:none;" />

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_user" style="display: inline-block;"></div>
		</div>

		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th>groupname(id)</th>
					<th>User ID</th>
					<th>User Name</th>
					<th>Seeuser ID</th>
					<th>Seeuser Name</th>
					<th>groupcategoryname(id)</th>
				</tr>
			</thead>
			<tbody id="groupstracking_groupuserseeuser">
			</tbody>
		</table>

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_groupuserseeuser" style="display: inline-block;"></div>
		</div>
	</div><hr/>

	<?php echo '<h3>' . esc_html( __( '5. Role:', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php echo '<h3>' . esc_html( __( '5.1 Create a new role', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php if ( 1 === intval( $userdetails[0]['cancreateinadminpage'] ) ) { ?>
	<form name="groupstracking_form5_1" method="post" action="<?php echo isset( $_SERVER['REQUEST_URI'] ) ? esc_html( str_replace( '%7E', '~', wp_strip_all_tags( esc_html( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) ) ) ) : esc_html( home_url() ); ?>" enctype="multipart/form-data">
		<input type="hidden" name="groupstrackingzyx987_hidden" value="Y">
		<input type="hidden" name="groupstrackingzyx987_hidden_security" value="<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_addRole' ) ); ?>">

		<p><?php esc_html_e( 'Role Name *: ' ); ?><input type="text" name="groupstrackingzyx987_addrolename" value="" size="100"><?php esc_html_e( ' e.g. manager' ); ?></p>
		<p><?php esc_html_e( 'Description: ' ); ?><br/><textarea name="groupstrackingzyx987_addroledescription" rows="4" cols="100"></textarea><br/></p>

		<p class="submit">
			<input type="submit" name="Submit" onclick="return groupstrackingzyx987_validateInput();" value="<?php esc_html_e( 'Create Role', 'groupstracking_trdom' ); ?>" />
		</p>
	</form>
	<?php } else { ?>
			<p style="color:red;">You are not authorized to create a new role. Please contact web admin.</p>
	<?php } ?>	
		<hr />
	<?php echo '<h3>' . esc_html( __( '5.2 Role list', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<div id="groupstracking_role_container">
		<p>Search Name: <input type="text" id="groupstracking_role_name" name="groupstracking_role_name" class="" value="" size="50" /></p>
		<p>Search Role Status:
			<select id="groupstracking_role_status" name="groupstracking_role_status" class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="1" >ACTIVE</option>
				<option value="0" >NOT ACTIVE</option>
			</select>
		</p>

		<p>
			<input type="button" id="groupstracking_role_search" name="groupstracking_role_search" class="" value="Search" onclick="groupstrackingzyx987_getRolesList();" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="button" id="groupstracking_role_searchreset" name="groupstracking_role_searchreset" class="" value="Reset" onclick="groupstrackingzyx987_resetRolesSearchParameters();" style="background-color:grey;"/>
		</p>

		<p>Items per Page:
			<select id="groupstracking_role_itemsperpage" name="groupstracking_role_itemsperpage" onchange="groupstrackingzyx987_getRolesList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="10" >10</option>
				<option value="20" >20</option>
				<option value="40" >40</option>
				<option value="60" >60</option>
				<option value="80" >80</option>
				<option value="100" >100</option>
			</select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

			Sort By:
			<select id="groupstracking_role_sortby" name="groupstracking_role_sortby" onchange="groupstrackingzyx987_getRolesList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="id|asc" >ID low-high</option>
				<option value="id|desc" >ID high-low</option>
				<option value="name|asc" >Name a-z</option>
				<option value="name|desc" >Name z-a</option>
				<option value="createtimeutc|asc" >Created Date old-new</option>
				<option value="createtimeutc|desc" >Created Date new-old</option>
			</select>
		</p>

		Total roles: <span id="totalrolequantity"></span><img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_rolelist_loader" alt="loading" style="display:none;" />

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_role" style="display: inline-block;"></div>
		</div>

		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th></th>
					<th>ID</th>
					<th>Name</th>
					<th>Description</th>
					<th>Created Date(UTC)</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody id="groupstracking_role">
			</tbody>
		</table>

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_role" style="display: inline-block;"></div>
		</div>
	</div><hr/>

	<?php echo '<h3>' . esc_html( __( '6. Department:', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php echo '<h3>' . esc_html( __( '6.1 Create a new department', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<?php if ( 1 === intval( $userdetails[0]['cancreateinadminpage'] ) ) { ?>
	<form name="groupstracking_form6_1" method="post" action="<?php echo isset( $_SERVER['REQUEST_URI'] ) ? esc_html( str_replace( '%7E', '~', wp_strip_all_tags( esc_html( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) ) ) ) : esc_html( home_url() ); ?>" enctype="multipart/form-data">
		<input type="hidden" name="groupstrackingzyx987_hidden" value="Y">
		<input type="hidden" name="groupstrackingzyx987_hidden_security" value="<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_addDepartment' ) ); ?>">

		<p><?php esc_html_e( 'Department Name *: ' ); ?><input type="text" name="groupstrackingzyx987_adddepartmentname" value="" size="100"><?php esc_html_e( ' e.g. Cancelled' ); ?></p>
		<p><?php esc_html_e( 'Description: ' ); ?><br/><textarea name="groupstrackingzyx987_adddepartmentdescription" rows="4" cols="100"></textarea><br/></p>

		<p class="submit">
			<input type="submit" name="Submit" onclick="return groupstrackingzyx987_validateInput();" value="<?php esc_html_e( 'Create Department', 'groupstracking_trdom' ); ?>" />
		</p>
	</form>
	<?php } else { ?>
			<p style="color:red;">You are not authorized to create a new department. Please contact web admin.</p>
	<?php } ?>
		<hr />
	<?php echo '<h3>' . esc_html( __( '6.2 Department list', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<div id="groupstracking_department_container">
		<p>Search Name: <input type="text" id="groupstracking_department_name" name="groupstracking_department_name" class="" value="" size="50" /></p>
		<p>Search Department Status:
			<select id="groupstracking_department_status" name="groupstracking_department_status" class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="1" >ACTIVE</option>
				<option value="0" >NOT ACTIVE</option>
			</select>
		</p>

		<p>
			<input type="button" id="groupstracking_department_search" name="groupstracking_department_search" class="" value="Search" onclick="groupstrackingzyx987_getDepartmentsList();" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="button" id="groupstracking_department_searchreset" name="groupstracking_department_searchreset" class="" value="Reset" onclick="groupstrackingzyx987_resetDepartmentsSearchParameters();" style="background-color:grey;"/>
		</p>

		<p>Items per Page:
			<select id="groupstracking_department_itemsperpage" name="groupstracking_department_itemsperpage" onchange="groupstrackingzyx987_getDepartmentsList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="10" >10</option>
				<option value="20" >20</option>
				<option value="40" >40</option>
				<option value="60" >60</option>
				<option value="80" >80</option>
				<option value="100" >100</option>
			</select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

			Sort By:
			<select id="groupstracking_department_sortby" name="groupstracking_department_sortby" onchange="groupstrackingzyx987_getDepartmentsList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="id|asc" >ID low-high</option>
				<option value="id|desc" >ID high-low</option>
				<option value="name|asc" >Name a-z</option>
				<option value="name|desc" >Name z-a</option>
				<option value="createtimeutc|asc" >Created Date old-new</option>
				<option value="createtimeutc|desc" >Created Date new-old</option>
			</select>
		</p>

		Total departments: <span id="totaldepartmentquantity"></span><img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_departmentlist_loader" alt="loading" style="display:none;" />

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_department" style="display: inline-block;"></div>
		</div>

		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th></th>
					<th>ID</th>
					<th>Name</th>
					<th>Description</th>
					<th>Created Date(UTC)</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody id="groupstracking_department">
			</tbody>
		</table>

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_department" style="display: inline-block;"></div>
		</div>
	</div>

</div>
<div id="groupstracking_tabs_4">
	<?php echo '<h3>' . esc_html( __( '7. Constant:', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<div id="groupstracking_constant_container">
		<p style="color:black;"><span style="font-weight:bold;">LANDING_PAGE_WELCOME_TEXT</span>: the text you want to show on the landing page.</p>
		<p style="color:black;"><span style="font-weight:bold;">REFRESH_MAP_FREQUENCY_MILLISECONDS</span>: refresh map every x milliseconds. default is 10000. 1 second = 1000 milliseconds.</p>
		<p style="color:black;"><span style="font-weight:bold;">WEB_SERVER_OPERATING_SYSTEM</span>: <span style="color:red;font-weight:bold;">for security reason, currently this constant is NOT used in this plugin.</span> Your server's operating system: Windows, Linux, macOS, Unix, etc.</p>
		<p style="color:black;"><span style="font-weight:bold;">REDIS_SERVER_START_COMMAND</span>: <span style="color:red;font-weight:bold;">for security reason, currently this constant is NOT used in this plugin.</span> Your redis exe file's path. e.g. in Windows, download the redis server from https://github.com/MicrosoftArchive/redis/releases. Note that it officially support the 64-bit version only. The command to start the redis server is the redis-server.exe file path. For example: C:\Program Files\Redis\redis-server.exe</p>
		<p style="color:black;">in Linux: sudo systemctl enable redis-server && sudo systemctl start redis-server</p>
		<p style="color:black;">in macOS: redis-server</p>
		<p style="color:black;"><span style="font-weight:bold;">CLUSTER_MAX_ZOOM</span>: max zoom on which to cluster points. Default is 17, block, park and addresses level to show points cluster and count.</p>
		<p style="color:black;"><span style="font-weight:bold;">MAPTILER_API_KEY</span>: When you create the earth map, you need a maptiler API key for the map style. The default API key is FfF7uHtK81tulkAoNJXn. It is registered by the plugin author. If the API key expires for some reason, you need to register a new one for yourself to use. Here is the URL to register and create a free API key: https://cloud.maptiler.com/account/keys/.</p>
		<p style="color:black;"><span style="font-weight:bold;">SHOW_FUZZY_LOCATION_ON_MAP</span>: To protect users' privacy, only show approximate locations on the map. Default is yes. If you need to show accurate locations, change it to no. User can override this setting from the user side. Only when a user chooses to show accurate geolocation, and SHOW_FUZZY_LOCATION_ON_MAP is set to no, the webpage will show the user's accurate location. <span style="color:red;font-weight:bold;">For privacy reason, currently this constant is NOT used in this plugin.</span></p>
		<p style="color:black;"><span style="font-weight:bold;">FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE</span>: The value is used to fuzz a user's location's longitude. Maximum longitude is the real longitude plus the degree of the FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE value. Minimum longitude is the real longitude minus the degree of the FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE value. Default value is 8.0km. If you set both  FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE and FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE to 0, then users' accurate location will show on the map.</p>
		<p style="color:black;"><span style="font-weight:bold;">FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE</span>: The value is used to fuzz a user's location's latitude. Maximum latitude is the real latitude plus the degree of the FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE value. Minimum latitude is the real latitude minus the degree of the FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE value. Default value is 8.0km. If you set both  FUZZ_LOCATION_MAX_LENGTH_KM_LONGITUDE and FUZZ_LOCATION_MAX_LENGTH_KM_LATITUDE to 0, then users' accurate location will show on the map.</p>
		Total constants: <span id="totalconstantquantity"></span><img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_constantlist_loader" alt="loading" style="display:none;" />
		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th></th>
					<th>ID</th>
					<th>Name</th>
					<th>Value</th>
					<th>Created(UTC)</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody id="groupstracking_constant">
			</tbody>
		</table>
	</div><hr/>

	<?php echo '<h3>' . esc_html( __( '8. Log:', 'groupstracking_trdom' ) ) . '</h3>'; ?>
	<div id="groupstracking_log_container">
		<p>Search Type:
		<select id="groupstracking_log_group" name="groupstracking_log_group" class="presetto_1">
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $log_groups as $log_group ) { ?>
		   <option value="<?php echo esc_html( $log_group->type ); ?>" ><?php echo esc_html( $log_group->type ); ?></option>
		   <?php } ?>
		 </select></p>

		<p>Search Process Name:
		<select id="groupstracking_log_processname" name="groupstracking_log_processname" class="presetto_1">
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $log_processnames as $log_processname ) { ?>
		   <option value="<?php echo esc_html( $log_processname->processname ); ?>" ><?php echo esc_html( $log_processname->processname ); ?></option>
		   <?php } ?>
		 </select></p>

		<p>Search User ID:
		<select id="groupstracking_log_userid" name="groupstracking_log_userid" class="presetto_1">
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $log_userids as $log_userid ) { ?>
		   <option value="<?php echo ( null === $log_userid || empty( $log_userid->userid ) ) ? 0 : intval( $log_userid->userid ); ?>" ><?php echo ( null === $log_userid || empty( $log_userid->userid ) ) ? 0 : intval( $log_userid->userid ); ?></option>
		   <?php } ?>
		 </select></p>

		<p>Search Description: <input type="text" id="groupstracking_log_description" name="groupstracking_log_description" class="" value="" size="50" /></p>
		<p>Search Status:
			<select id="groupstracking_log_status" name="groupstracking_log_status" class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="0" >NOT ACTIVE</option>
				   <option value="1" >ACTIVE</option>
			</select>
		</p>
		<p>
		<input type="button" id="groupstracking_log_search" name="groupstracking_log_search" class="" value="Search" onclick="groupstrackingzyx987_getLogsList();" />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="button" id="groupstracking_log_searchreset" name="groupstracking_log_searchreset" class="" value="Reset" onclick="groupstrackingzyx987_resetLogsSearchParameters();" style="background-color:grey;"/>
		</p>
		<p>Items per Page:
			<select id="groupstracking_log_itemsperpage" name="groupstracking_log_itemsperpage" onchange="groupstrackingzyx987_getLogsList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="10" >10</option>
				<option value="20" >20</option>
				<option value="40" >40</option>
				<option value="60" >60</option>
				<option value="80" >80</option>
				<option value="100" >100</option>
			</select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

			Sort By:
			<select id="groupstracking_log_sortby" name="groupstracking_log_sortby" onchange="groupstrackingzyx987_getLogsList();"  class="presetto_1" >
				<option value="-1">Please choose one...</option>
				<option value="id|asc" >ID low-high</option>
				<option value="id|desc" >ID high-low</option>
				<option value="type|asc" >Type a-z</option>
				<option value="type|desc" >Type z-a</option>
				<option value="createtimeutc|asc" >Created Date old-new</option>
				<option value="createtimeutc|desc" >Created Date new-old</option>
			</select>
		</p>

		Total logs: <span id="totallogquantity"></span><img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_loglist_loader" alt="loading" style="display:none;" />

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_log" style="display: inline-block;"></div>
		</div>

		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th>ID</th>
					<th>Type</th>
					<th>Process Name</th>
					<th>User ID</th>
					<th>Description</th>
					<th>Created Date(UTC)</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody id="groupstracking_log">
			</tbody>
		</table>

		<div class="row master_pwrapper">
			<div class="col-xs-12 master_mypagination master_mypagination_admin_log" style="display: inline-block;"></div>
		</div>
	</div><br/>
</div>
<div id="groupstracking_tabs_5">
	<?php echo '<h3>' . esc_html( __( "1. Edit a group's user can see which users", 'dragonecommerce_trdom' ) ) . '</h3>'; ?>
	<form name="groupstracking_form_3_5_1" method="post" action="<?php echo isset( $_SERVER['REQUEST_URI'] ) ? esc_html( str_replace( '%7E', '~', wp_strip_all_tags( esc_html( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) ) ) ) : esc_html( home_url() ); ?>" enctype="multipart/form-data">
		<input type="hidden" name="groupstrackingzyx987_hidden" value="Y">
		<input type="hidden" name="groupstrackingzyx987_hidden_security" value="<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_updateGroupUsersSeeWhichUsers' ) ); ?>">
		<p><?php esc_html_e( 'Group *: ' ); ?>
		<select id="groupstrackingzyx987_updategroupusersseewhichusersgroup" class="presetto_1" name="groupstrackingzyx987_updategroupusersseewhichusersgroup" onchange="groupstrackingzyx987_updategroupusersseewhichusers_resetUsersDropdownlist();">
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activegroups as $group ) { ?>
		   <option value="<?php echo intval( $group->id ); ?>" style="<?php echo '1' === $group->status ? '' : 'color:grey;'; ?>"><?php echo esc_html( $group->name ) . ' (' . intval( $group->id ) . ')'; ?></option>
		   <?php } ?>
		 </select></p>
		<p><?php esc_html_e( 'Users *: ' ); ?>
		<img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_updategroupusersseewhichusers_loader" alt="loading" style="display:none;" />
		<select id="groupstrackingzyx987_updategroupusersseewhichusersuser" class="presetto_1" name="groupstrackingzyx987_updategroupusersseewhichusersuser" onchange="groupstrackingzyx987_updategroupusersseewhichusers_getSeeWhichUsersForGroupUser();" >
		   <option value="-1">Please choose one...</option>
		   <?php foreach ( $activeusers as $user ) { ?>
		   <option value="<?php echo intval( $user->id ); ?>" style="<?php echo '1' === $user->status ? '' : 'color:grey;'; ?>"><?php echo esc_html( $user->firstname . ' ' . $user->lastname ) . ' (' . intval( $user->id ) . ')'; ?></option>
		   <?php } ?>
		</select></p><br/>

		<input type="radio" id="belongtogroup_no" name="groupstrackingzyx987_belongtogroup" value="no" onclick="groupstrackingzyx987_updategroupusersseewhichusers_uncheckallcheckboxes();" >
		<label for="belongtogroup_no"><?php esc_html_e( 'This user does NOT belong to this group.' ); ?></label><br>
		<input type="radio" id="belongtogroup_yes" name="groupstrackingzyx987_belongtogroup" value="yes" >
		<label for="belongtogroup_yes"><?php esc_html_e( "This user belongs to this group and can see these users in the group (This user can always see self's position on the map): " ); ?></label><br>

		<img src="<?php echo esc_html( plugin_dir_url( __FILE__ ) ); ?>images/loading.gif" id="admin_updategroupusersseewhichusers_seewhichusers_loader" alt="loading" style="display:none;" /><br/>
		<p id="groupstrackingzyx987_updategroupusersseewhichuserscheckboxes" style="overflow:auto;max-height:600px;display:none;">
		
		<?php foreach ( $activeusers as $user ) { ?>
			<input class="groupstrackingzyx987_checkboxes_seeusers" type="checkbox" id="groupstrackingzyx987_updategroupusersseewhichusers_seeuser_<?php echo intval( $user->userid ); ?>" name="groupstrackingzyx987_updategroupusersseewhichusers_seeuser[]" onclick="groupstrackingzyx987_updategroupusersseewhichusers_checkradiobuttonbelong();" value="<?php echo intval( $user->userid ); ?>" ><span style=""><?php echo esc_html( $user->firstname . ' ' . $user->lastname ) . ' (' . intval( $user->userid ) . ')'; ?></span>&nbsp;&nbsp;&nbsp;&nbsp;
		<?php } ?>
		</p>
		<input type="button" name="checkall" id="groupstrackingzyx987_updategroupusersseewhichusers_checkall" onclick="groupstrackingzyx987_updategroupusersseewhichusers_checkallcheckboxes();" value="<?php esc_html_e( 'Check all checkboxes', 'dragonecommerce_trdom' ); ?>" />
		<input type="button" name="uncheckall" id="groupstrackingzyx987_updategroupusersseewhichusers_uncheckall" onclick="groupstrackingzyx987_updategroupusersseewhichusers_uncheckallcheckboxes();" value="<?php esc_html_e( 'Uncheck all checkboxes', 'dragonecommerce_trdom' ); ?>" /><br/><br/>
		<p>If you want a user to be in a group, and the user can only see self's position on the map, click the radio button "This user belongs to this group and can see these users in the group" and do NOT select any checkboxes.</p>
		<p class="submit">
			<input type="submit" name="Submit" id="groupstrackingzyx987_updategroupusersseewhichuserssubmit" onclick="return groupstrackingzyx987_validateInput(groupstrackingzyx987_confirm);" value="<?php esc_html_e( 'Update A Group User Can See Which Users', 'dragonecommerce_trdom' ); ?>" />
		</p>
	</form>
</div>
<div id="groupstracking_tabs_6">
	<p>Attention: The old stored procedures will be dropped. Then the new stored procedures will be created.</p>
	<?php if ( 1 === intval( $userdetails[0]['cancreateinadminpage'] ) ) { ?>
	<form name="groupstracking_form_3_7_14" method="post" action="<?php echo isset( $_SERVER['REQUEST_URI'] ) ? esc_html( str_replace( '%7E', '~', wp_strip_all_tags( esc_html( wp_strip_all_tags( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) ) ) ) : esc_html( home_url() ); ?>" enctype="multipart/form-data">
		<input type="hidden" name="groupstrackingzyx987_hidden" value="Y">
		<input type="hidden" name="groupstrackingzyx987_hidden_security" value="<?php echo esc_html( wp_create_nonce( 'groupstrackingzyx987_drop_all_storedprocedures' ) ); ?>">
		<p class="submit">
			<input type="submit" name="Submit" class="delete-danger" onclick="return groupstrackingzyx987_confirmDropSP('all', false);" value="<?php esc_html_e( 'Recreate all the stored procedures', 'groupstracking_trdom' ); ?>" />
		</p>
	</form>
	<?php } else { ?>
			<p style="color:red;">You are not authorized to drop tables. Please contact web admin.</p>
	<?php } ?>
</div>
<div id="groupstracking_tabs_7">
<h3>Here is the manual for this plugin:</h3><br/>
<a style="color:blue;" href="<?php echo esc_html( plugins_url( 'documentation_groupstracking.pdf', __FILE__ ) ); ?>" >Manual pdf</a><br/><br/>
<h3>You must install redis server on your website host server. Redis server is free. Here is how to install it.
Basically, you can visit this URL to know how to install it:
https://redis.io/docs/latest/operate/oss_and_stack/install/install-redis/</h3>
<br/>
<h3>For Linux operating systems:<br/>
sudo apt-get update<br/>
sudo apt-get upgrade<br/>
sudo apt-get install redis-server<br/>
<br/>
/etc/redis/redis.conf:<br/>
add:<br/>
maxmemory 256mb<br/>
maxmemory-policy allkeys-lfu<br/>
<br/>
sudo systemctl restart redis-server<br/>
sudo /opt/bitnami/ctlscript.sh restart php-fpm<br/>
<br/>
redis-server –version</h3>
<br/>
<h3>For Windows operating systems:
 you can also download the redis from https://github.com/MicrosoftArchive/redis/releases
Note that it officially support the 64-bit version only.</h3>
</div>
</div>
</div>