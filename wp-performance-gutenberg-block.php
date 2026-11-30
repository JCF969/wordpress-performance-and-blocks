<?php
/**
 * Plugin Name: Performance Media & Custom Gutenberg Block
 * Description: Registers a lightweight server-rendered Gutenberg CTA block and scroll-triggered MP4 video lazy loading to improve Core Web Vitals and reduce CDN bandwidth.
 * Version: 1.0.0
 * Author: Josue Caro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Register a lightweight dynamic Gutenberg block (zero frontend JS overhead).
 */
function jcf_register_performance_cta_block() {
    wp_register_script(
        'jcf-cta-block-editor',
        plugins_url( 'block-editor.js', __FILE__ ),
        array( 'wp-blocks', 'wp-element', 'wp-block-editor' ),
        '1.0.0',
        true
    );

    register_block_type( 'jcf/performance-cta', array(
        'editor_script'   => 'jcf-cta-block-editor',
        'render_callback' => 'jcf_render_performance_cta_block',
        'attributes'      => array(
            'heading' => array(
                'type'    => 'string',
                'default' => 'Fast, Reliable Storefront Experience',
            ),
            'buttonText' => array(
                'type'    => 'string',
                'default' => 'Explore Catalog',
            ),
            'buttonUrl' => array(
                'type'    => 'string',
                'default' => '/shop',
            ),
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

/**
 * 2. Scroll-triggered lazy loading for HTML5 <video> elements using IntersectionObserver.
 * Prevents heavy MP4 assets from blocking initial page load or draining CDN bandwidth.
 */
function jcf_enqueue_video_lazy_loader() {
    if ( is_admin() ) {
        return;
    }

    $inline_js = <<<JS
document.addEventListener("DOMContentLoaded", function () {
    const lazyVideos = document.querySelectorAll("video[data-lazy-video]");
    if (!lazyVideos.length) return;

    const loadVideo = (video) => {
        video.querySelectorAll("source[data-src]").forEach((source) => {
            source.src = source.dataset.src;
            source.removeAttribute("data-src");
        });
        video.load();
        video.removeAttribute("data-lazy-video");
    };

    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    loadVideo(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, { rootMargin: "200px 0px" });

        lazyVideos.forEach((video) => observer.observe(video));
    } else {
        lazyVideos.forEach(loadVideo);
    }
});
JS;

    wp_register_script( 'jcf-video-lazy-loader', false, array(), '1.0.0', true );
    wp_enqueue_script( 'jcf-video-lazy-loader' );
    wp_add_inline_script( 'jcf-video-lazy-loader', $inline_js );
}
add_action( 'wp_enqueue_scripts', 'jcf_enqueue_video_lazy_loader' );
