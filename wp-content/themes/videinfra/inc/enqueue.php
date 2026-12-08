<?php
/**
 * Asset loading for the Vide Infra theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_enqueue_scripts', 'videinfra_enqueue_assets' );
function videinfra_enqueue_assets() {
    wp_enqueue_style(
        'videinfra-main',
        VIDEINFRA_THEME_URI . '/assets/css/DGo2m4TpqSki.css',
        array(),
        VIDEINFRA_THEME_VERSION
    );

    wp_enqueue_style(
        'videinfra-extra',
        VIDEINFRA_THEME_URI . '/assets/css/Yy0Nf934qqLh.css',
        array( 'videinfra-main' ),
        VIDEINFRA_THEME_VERSION
    );

    wp_enqueue_style(
        'videinfra-fallbacks',
        VIDEINFRA_THEME_URI . '/assets/css/fallbacks.css',
        array( 'videinfra-extra' ),
        VIDEINFRA_THEME_VERSION
    );

    wp_enqueue_script(
        'videinfra-head-runtime',
        VIDEINFRA_THEME_URI . '/assets/js/PM5HSbzp3B2t.js',
        array(),
        VIDEINFRA_THEME_VERSION,
        false
    );
    wp_script_add_data( 'videinfra-head-runtime', 'async', true );

    wp_enqueue_script(
        'videinfra-low-priority',
        VIDEINFRA_THEME_URI . '/assets/js/OvI3rbNve0Rs.js',
        array(),
        VIDEINFRA_THEME_VERSION,
        true
    );
    wp_script_add_data( 'videinfra-low-priority', 'async', true );
    wp_script_add_data( 'videinfra-low-priority', 'fetchpriority', 'low' );

    wp_enqueue_script(
        'videinfra-vendor',
        VIDEINFRA_THEME_URI . '/assets/js/rcHyYVMpp9kQ.js',
        array(),
        VIDEINFRA_THEME_VERSION,
        true
    );

    wp_enqueue_script(
        'videinfra-app',
        VIDEINFRA_THEME_URI . '/assets/js/D3aDglCxZsQq.js',
        array( 'videinfra-vendor' ),
        VIDEINFRA_THEME_VERSION,
        true
    );

    wp_enqueue_script(
        'videinfra-accordion-fallback',
        VIDEINFRA_THEME_URI . '/assets/js/accordion-fallback.js',
        array( 'videinfra-app' ),
        VIDEINFRA_THEME_VERSION,
        true
    );

    wp_enqueue_script(
        'videinfra-carousel-fallback',
        VIDEINFRA_THEME_URI . '/assets/js/carousel-fallback.js',
        array( 'videinfra-app' ),
        VIDEINFRA_THEME_VERSION,
        true
    );

    wp_enqueue_script(
        'videinfra-cloudflare-insights',
        'https://static.cloudflareinsights.com/beacon.min.js/v833ccba57c9e4d2798f2e76cebdd09a11778172276447',
        array(),
        null,
        true
    );
    wp_script_add_data( 'videinfra-cloudflare-insights', 'defer', true );
}

add_filter( 'wp_resource_hints', 'videinfra_resource_hints', 10, 2 );
function videinfra_resource_hints( $urls, $relation_type ) {
    if ( 'dns-prefetch' === $relation_type ) {
        $urls[] = 'https://storage.googleapis.com';
        $urls[] = 'https://www.googletagmanager.com';
        $urls[] = 'https://mc.yandex.ru';
    }

    if ( 'preconnect' === $relation_type ) {
        $urls[] = array( 'href' => 'https://storage.googleapis.com', 'crossorigin' => 'anonymous' );
        $urls[] = array( 'href' => 'https://www.googletagmanager.com', 'crossorigin' => 'anonymous' );
        $urls[] = array( 'href' => 'https://mc.yandex.ru', 'crossorigin' => 'anonymous' );
    }

    return $urls;
}

add_filter( 'script_loader_tag', 'videinfra_script_loader_tag', 10, 3 );
function videinfra_script_loader_tag( $tag, $handle, $src ) {
    if ( 'videinfra-head-runtime' === $handle ) {
        return sprintf(
            '<script async src="%s" id="%s-js"></script>' . "\n",
            esc_url( $src ),
            esc_attr( $handle )
        );
    }

    if ( 'videinfra-low-priority' === $handle ) {
        return sprintf(
            '<script fetchpriority="low" async src="%s" id="%s-js"></script>' . "\n",
            esc_url( $src ),
            esc_attr( $handle )
        );
    }

    if ( 'videinfra-cloudflare-insights' === $handle ) {
        $beacon = array(
            'token' => 'bb2832b1f43d4e8a9eee4ab183e8c1a0',
        );

        return sprintf(
            '<script defer src="%s" data-cf-beacon="%s" crossorigin="anonymous" id="%s-js"></script>' . "\n",
            esc_url( $src ),
            esc_attr( wp_json_encode( $beacon ) ),
            esc_attr( $handle )
        );
    }

    return $tag;
}
