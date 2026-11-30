# WordPress Performance & Custom Gutenberg Block

A lightweight, production-ready WordPress plugin built for agency maintenance and Core Web Vitals optimization.

## Features
1. **Zero-Frontend-JS Dynamic Gutenberg CTA Block (`jcf/performance-cta`)**: Uses `register_block_type` with a PHP `render_callback` so the editor provides a visual UI while the live site serves pure semantic HTML + minimal CSS.
2. **Scroll-Triggered HTML5 Video Lazy Loader (`IntersectionObserver`)**: Defers loading heavy `<video>` MP4 sources until the element approaches the viewport (`rootMargin: 200px`), reducing initial page weight and CDN bandwidth consumption.
