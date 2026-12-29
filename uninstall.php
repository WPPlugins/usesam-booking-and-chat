<?php
// Removes the plugin's one setting when it is deleted from WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'usesambc_settings' );
