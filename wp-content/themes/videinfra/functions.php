<?php
/**
 * Vide Infra theme bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'VIDEINFRA_THEME_VERSION', '1.0.1' );
define( 'VIDEINFRA_THEME_DIR', get_template_directory() );
define( 'VIDEINFRA_THEME_URI', get_template_directory_uri() );

require VIDEINFRA_THEME_DIR . '/inc/enqueue.php';

add_action( 'after_setup_theme', 'videinfra_setup' );
function videinfra_setup() {
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'script', 'style', 'navigation-widgets' ) );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'videinfra' ),
            'footer'  => __( 'Footer Menu', 'videinfra' ),
        )
    );
}
