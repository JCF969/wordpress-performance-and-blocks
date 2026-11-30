# WordPress Performance & Custom Gutenberg Block

A lightweight, production-ready WordPress plugin built for agency maintenance and Core Web Vitals optimization. It solves two common bottlenecks on high-traffic marketing and e-commerce storefronts without adding heavy third-party page builder overhead.

## 🚀 Features

1. **Zero-Frontend-JS Dynamic Gutenberg CTA Block (`jcf/performance-cta`)**
   - Uses WordPress `register_block_type` with a PHP `render_callback` so the editor provides a clean visual UI while the live site serves pure, sanitized semantic HTML + minimal CSS.
   - Prevents unnecessary React/bundle bloat on the public storefront.

2. **Scroll-Triggered HTML5 Video Lazy Loader (`IntersectionObserver`)**
   - Defers loading heavy `<video>` MP4 sources until the element approaches the viewport (`rootMargin: 200px`).
   - Modeled after real production optimizations on media-heavy homepages to cut initial page weight, improve Largest Contentful Paint (LCP), and reduce CDN bandwidth consumption (e.g., Kinsta CDN / Cloudflare).

## 📂 Repository Structure

```text
wordpress-performance-and-blocks/
├── wp-performance-gutenberg-block.php   # Main plugin bootstrap & PHP render callbacks
├── assets/
│   ├── js/
│   │   ├── block-editor.js              # Gutenberg editor block registration & InspectorControls
│   │   └── lazy-video.js                # Frontend IntersectionObserver MP4 loader
│   └── css/
│       └── block-style.css              # Scoped, responsive frontend & editor block styles
└── README.md
