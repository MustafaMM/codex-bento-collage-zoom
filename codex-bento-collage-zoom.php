<?php
/**
 * Plugin Name: Codex Bento Collage Zoom for Elementor
 * Description: A full-width scroll-scrubbed bento collage that zooms continuously into its center image and reveals a headline.
 * Version: 1.0.6
 * Author: Codex
 * Text Domain: codex-bento-collage-zoom
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CBCZ_VERSION', '1.0.6' );
define( 'CBCZ_PATH', plugin_dir_path( __FILE__ ) );
define( 'CBCZ_URL', plugin_dir_url( __FILE__ ) );

final class Codex_Bento_Collage_Zoom_Plugin {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ), 20 );
	}

	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/before_register_scripts', array( $this, 'register_assets' ), 30 );
		add_action( 'elementor/frontend/before_register_styles', array( $this, 'register_assets' ), 30 );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'register_assets' ), 30 );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 30 );
	}

	public function register_assets() {
		if ( ! wp_script_is( 'cbcz-gsap', 'registered' ) ) {
			wp_register_script( 'cbcz-gsap', CBCZ_URL . 'assets/vendor/gsap.min.js', array(), '3.13.0', true );
			wp_register_script( 'cbcz-scrolltrigger', CBCZ_URL . 'assets/vendor/ScrollTrigger.min.js', array( 'cbcz-gsap' ), '3.13.0', true );
			wp_register_script(
				'cbcz-widget',
				CBCZ_URL . 'assets/js/widget.js',
				array( 'jquery', 'elementor-frontend', 'cbcz-gsap', 'cbcz-scrolltrigger' ),
				CBCZ_VERSION,
				true
			);
		}

		if ( ! wp_style_is( 'cbcz-widget', 'registered' ) ) {
			wp_register_style( 'cbcz-widget', CBCZ_URL . 'assets/css/widget.css', array(), CBCZ_VERSION );
		}
	}

	public function register_widgets( $widgets_manager ) {
		require_once CBCZ_PATH . 'includes/class-cbcz-widget.php';
		$widgets_manager->register( new \Codex_Bento_Collage_Zoom_Widget() );
	}

	public function elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'Codex Bento Collage Zoom requires Elementor to be installed and active.', 'codex-bento-collage-zoom' );
		echo '</p></div>';
	}
}

Codex_Bento_Collage_Zoom_Plugin::instance();
