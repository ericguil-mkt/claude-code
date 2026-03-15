<?php
/**
 * Plugin Name: Elementor Expand Containers
 * Description: Widget para Elementor que crea contenedores tipo accordion: al hacer clic en uno se expande y los demás se contraen.
 * Version: 1.0.0
 * Author: Claude Code
 * Text Domain: elementor-expand-containers
 * Requires Plugins: elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'EEC_VERSION', '1.0.0' );
define( 'EEC_PATH', plugin_dir_path( __FILE__ ) );
define( 'EEC_URL', plugin_dir_url( __FILE__ ) );

/**
 * Comprueba que Elementor esté activo antes de inicializar el plugin.
 */
function eec_check_elementor() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', function() {
            echo '<div class="notice notice-warning is-dismissible"><p>';
            echo '<strong>Elementor Expand Containers</strong> requiere que el plugin <strong>Elementor</strong> esté instalado y activo.';
            echo '</p></div>';
        } );
        return;
    }

    add_action( 'elementor/widgets/register', 'eec_register_widget' );
    add_action( 'elementor/frontend/after_enqueue_styles', 'eec_enqueue_styles' );
    add_action( 'elementor/frontend/after_register_scripts', 'eec_register_scripts' );
}
add_action( 'plugins_loaded', 'eec_check_elementor' );

function eec_register_widget( $widgets_manager ) {
    require_once EEC_PATH . 'widgets/expand-containers-widget.php';
    $widgets_manager->register( new \EEC\Widget\Expand_Containers() );
}

function eec_enqueue_styles() {
    wp_enqueue_style(
        'eec-expand-containers',
        EEC_URL . 'assets/css/expand-containers.css',
        [],
        EEC_VERSION
    );
}

function eec_register_scripts() {
    wp_register_script(
        'eec-expand-containers',
        EEC_URL . 'assets/js/expand-containers.js',
        [ 'jquery', 'elementor-frontend' ],
        EEC_VERSION,
        true
    );
}
