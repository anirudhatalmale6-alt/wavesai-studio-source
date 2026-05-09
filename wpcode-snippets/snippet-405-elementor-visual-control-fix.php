// Remove the 46KB CSS override that blocks Elementor visual controls
add_action('after_setup_theme', function() {
    remove_action('wp_head', 'wavesai_global_header_styles', 5);
}, 99);

// Re-add just the Google Fonts and essential global styles (no !important overrides)
add_action('wp_head', function() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Cormorant+Garamond:ital,wght@1,400;1,500&display=swap" rel="stylesheet">';
    echo '<style id="wavesai-global-fonts">';
    echo 'body{font-family:"Plus Jakarta Sans",-apple-system,BlinkMacSystemFont,sans-serif;background-color:#0a0a0a!important}';
    echo 'h1,h2,h3,h4,h5,h6,.entry-title,.page-title{font-family:"Plus Jakarta Sans",sans-serif;font-weight:700;letter-spacing:-0.02em}';
    echo '.entry-title,.page-title{color:#FAF5EF}';
    echo '.site-footer{display:none!important}.elementor-default,.elementor-page{background-color:#0a0a0a!important}.elementor-element-price01n,.e-con[data-id=price01n]{background-color:#0a0a0a!important}';
    echo '.site-content,.site-primary-header-wrap{background-color:#0a0a0a!important}</style>';
}, 4);