<?php
/**
 * Plugin Name: Performance Media & Custom Gutenberg Block
 * Description: Registers a dynamic Gutenberg CTA block and scroll-triggered MP4 video lazy loading to improve Core Web Vitals.
 * Version: 1.0.0
 * Author: Josue Caro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function jcf_register_performance_cta_block() {
    wp_register_script(
        'jcf-cta-block-editor',
        plugins_url( 'assets/js/block-editor.js', __FILE__ ),
        array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
        '1.0.0',
        true
    );

    wp_register_style(
        'jcf-cta-block-style',
        plugins_url( 'assets/css/block-style.css', __FILE__ ),
        array(),
        '1.0.0'
    );

    register_block_type( 'jcf/performance-cta', array(
        'editor_script'   => 'jcf-cta-block-editor',
        'style'           => 'jcf-cta-block-style',
        'render_callback' => 'jcf_render_performance_cta_block',
        'attributes'      => array(
            'heading'    => array( 'type' => 'string', 'default' => 'Fast, Reliable Storefront Experience' ),
            'buttonText' => array( 'type' => 'string', 'default' => 'Explore Catalog' ),
            'buttonUrl'  => array( 'type' => 'string', 'default' => '/shop' ),
        ),
    ) );
}
add_action( 'init', 'jcf_register_performance_cta_block' );

function jcf_render_performance_cta_block( $attributes ) {
    $heading     = esc_html( $attributes['heading'] ?? '' );
    $button_text = esc_html( $attributes['buttonText'] ?? '' );
    $button_url  = esc_url( $attributes['buttonUrl'] ?? '#' );

    return sprintf(
        '<section class="jcf-perf-cta"><h2>%s</h2><a class="jcf-perf-cta__btn" href="%s">%s</a></section>',
        $heading,
        $button_url,
        $button_text
    );
}

function jcf_enqueue_video_lazy_loader() {
    if ( is_admin() ) {
        return;
    }
    wp_enqueue_script(
        'jcf-video-lazy-loader',
        plugins_url( 'assets/js/lazy-video.js', __FILE__ ),
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'jcf_enqueue_video_lazy_loader' );
