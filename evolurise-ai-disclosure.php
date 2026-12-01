<?php
/**
 * Plugin Name:       Evolurise AI Disclosure
 * Plugin URI:        https://github.com/walidsadfi-evolurise/wp-ai-disclosure
 * Description:       Tells visitors when they are interacting with an AI system (EU AI Act, art. 50). Auto-detects chat widgets, adds a block and a shortcode, counts impressions for your audit trail.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            Evolurise
 * Author URI:        https://evolurise.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       evolurise-ai-disclosure
 * Domain Path:       /languages
 *
 * @package EvoluriseAiDisclosure
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EVOLURISE_AI_DISCLOSURE_VERSION', '1.0.0' );
define( 'EVOLURISE_AI_DISCLOSURE_FILE', __FILE__ );
define( 'EVOLURISE_AI_DISCLOSURE_DIR', plugin_dir_path( __FILE__ ) );
define( 'EVOLURISE_AI_DISCLOSURE_URL', plugin_dir_url( __FILE__ ) );

require_once EVOLURISE_AI_DISCLOSURE_DIR . 'includes/class-detector.php';
require_once EVOLURISE_AI_DISCLOSURE_DIR . 'includes/class-notice.php';
require_once EVOLURISE_AI_DISCLOSURE_DIR . 'includes/class-settings.php';
require_once EVOLURISE_AI_DISCLOSURE_DIR . 'includes/class-log.php';
require_once EVOLURISE_AI_DISCLOSURE_DIR . 'includes/class-frontend.php';

add_action(
	'plugins_loaded',
	static function (): void {
		load_plugin_textdomain( 'evolurise-ai-disclosure', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
		EvoluriseAiDisclosure\Settings::init();
		EvoluriseAiDisclosure\Log::init();
		EvoluriseAiDisclosure\Frontend::init();
	}
);

register_activation_hook(
	__FILE__,
	static function (): void {
		EvoluriseAiDisclosure\Settings::ensure_defaults();
	}
);
