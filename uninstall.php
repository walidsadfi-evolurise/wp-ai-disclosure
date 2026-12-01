<?php
/**
 * Remove options on uninstall.
 *
 * @package EvoluriseAiDisclosure
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'evolurise_ai_disclosure' );
delete_option( 'evolurise_ai_disclosure_log' );
