<?php
/**
 * Plugin Name: Kenes Elements
 * Description: Kenes Elements widgets for Elementor, including Speaker Card.
 * Version: 1.2.4
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Update URI: https://github.com/VitalyFiodorov/kenes-elements
 * Author: Vitalie Fiodorov
 * Text Domain: native-speaker-card
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class NSC_Elementor_Plugin {
    const VERSION = '1.2.4';

    public function __construct() {
        if ( did_action( 'elementor/loaded' ) ) {
            $this->init();
        } else {
            add_action( 'elementor/loaded', [ $this, 'init' ] );
        }
        add_action( 'admin_notices', [ $this, 'missing_elementor_notice' ] );
    }

    public function init() {
        add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
        add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'register_assets' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_elementor_icon_styles' ], 20 );
    }

    public function register_assets() {
        wp_register_style( 'nsc-speaker-card', plugins_url( 'assets/css/speaker-card.css', __FILE__ ), [], self::VERSION );
        wp_register_script( 'nsc-speaker-card', plugins_url( 'assets/js/speaker-card.js', __FILE__ ), [], self::VERSION, true );
    }

    public function enqueue_elementor_icon_styles() {
        $handles = [ 'elementor-icons', 'elementor-icons-shared-0', 'elementor-icons-fa-solid', 'elementor-icons-fa-brands' ];
        foreach ( $handles as $handle ) {
            if ( wp_style_is( $handle, 'registered' ) ) { wp_enqueue_style( $handle ); }
        }
    }
    public function register_category( $elements_manager ) {
        $elements_manager->add_category( 'kenes-elements', [
            'title' => esc_html__( 'Kenes Elements', 'native-speaker-card' ),
        ] );
    }

    public function register_widgets( $widgets_manager ) {
        require_once __DIR__ . '/widgets/class-speaker-card-widget.php';
        $widgets_manager->register( new \NSC_Speaker_Card_Widget() );
    }

    public function missing_elementor_notice() {
        if ( did_action( 'elementor/loaded' ) || ! current_user_can( 'activate_plugins' ) ) { return; }
        echo '<div class="notice notice-warning"><p>' . esc_html__( 'Kenes Elements requires Elementor to be active on this site.', 'native-speaker-card' ) . '</p></div>';
    }
}

new NSC_Elementor_Plugin();

require_once __DIR__ . '/github-updates.php';
add_filter( 'update_plugins_github.com', 'nsc_kenes_github_update', 10, 3 );
