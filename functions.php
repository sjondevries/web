<?php
/**
 * Nourished Landscapes — functions.php
 * Theme setup, asset enqueueing, WooCommerce support, menus, helpers.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'NL_VERSION', '1.0.2' );
define( 'NL_DIR', get_template_directory() );
define( 'NL_URI', get_template_directory_uri() );

/* ============================================================
   THEME SETUP
   ============================================================ */
function nl_setup() {
    load_theme_textdomain( 'nourished-landscapes', NL_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );   // Gutenberg: responsive iframes/embeds
    add_theme_support( 'align-wide' );           // Gutenberg: enable wide + full-width blocks
    add_theme_support( 'editor-styles' );        // Gutenberg: load editor-style.css in block editor
    add_editor_style( 'assets/css/editor-style.css' );

    // WooCommerce
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Custom logo
    add_theme_support( 'custom-logo', [
        'height'      => 120,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // Menus
    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'nourished-landscapes' ),
        'footer-1' => __( 'Footer — Services', 'nourished-landscapes' ),
        'footer-2' => __( 'Footer — Learn', 'nourished-landscapes' ),
        'footer-3' => __( 'Footer — Contact', 'nourished-landscapes' ),
    ] );

    // Image sizes
    add_image_size( 'nl-hero',    1600, 900,  true );
    add_image_size( 'nl-card',     800, 600,  true );
    add_image_size( 'nl-portrait', 600, 800,  true );
    add_image_size( 'nl-wide',    1200, 450,  true );
    add_image_size( 'nl-square',   600, 600,  true );
}
add_action( 'after_setup_theme', 'nl_setup' );

/* ============================================================
   ENQUEUE ASSETS
   ============================================================ */
function nl_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'nl-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=Jost:wght@300;400;500&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'nl-style',
        get_stylesheet_uri(),
        [ 'nl-fonts' ],
        NL_VERSION
    );

    // Main JS — loaded in footer
    wp_enqueue_script(
        'nl-main',
        NL_URI . '/assets/js/main.js',
        [],
        NL_VERSION,
        true
    );

    // Comment reply
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'nl_enqueue_assets' );

/* ============================================================
   BLOCK EDITOR — COLOR PALETTE & FONT SIZES
   Registers theme colours so Gutenberg colour pickers show brand colours.
   ============================================================ */
function nl_block_editor_settings() {
    add_theme_support( 'editor-color-palette', [
        [ 'name' => 'Forest',        'slug' => 'forest',      'color' => '#1A2E18' ],
        [ 'name' => 'Sage Deep',     'slug' => 'sage-deep',   'color' => '#4A5E3A' ],
        [ 'name' => 'Sage',          'slug' => 'sage',        'color' => '#7A8C6A' ],
        [ 'name' => 'Sage Light',    'slug' => 'sage-light',  'color' => '#A8B89A' ],
        [ 'name' => 'Green Accent',  'slug' => 'accent',      'color' => '#4A7C3F' ],
        [ 'name' => 'Cream',         'slug' => 'cream',       'color' => '#f5faf3' ],
        [ 'name' => 'White',         'slug' => 'white',       'color' => '#FFFFFF' ],
    ] );
    add_theme_support( 'editor-font-sizes', [
        [ 'name' => 'Small',    'slug' => 'small',    'size' => 14 ],
        [ 'name' => 'Normal',   'slug' => 'normal',   'size' => 17 ],
        [ 'name' => 'Large',    'slug' => 'large',    'size' => 22 ],
        [ 'name' => 'Huge',     'slug' => 'huge',     'size' => 30 ],
    ] );
    // Disable custom colour pickers to enforce brand palette
    // add_theme_support( 'disable-custom-colors' );
}
add_action( 'after_setup_theme', 'nl_block_editor_settings' );

/* ============================================================
   CONTENT WIDTH
   ============================================================ */
if ( ! isset( $content_width ) ) {
    $content_width = 1116;
}

/* ============================================================
   WIDGET AREAS
   ============================================================ */
function nl_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Blog Sidebar', 'nourished-landscapes' ),
        'id'            => 'blog-sidebar',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget__title">',
        'after_title'   => '</h3>',
    ] );
}
add_action( 'widgets_init', 'nl_widgets_init' );

/* ============================================================
   WOOCOMMERCE — REMOVE DEFAULT WRAPPERS
   ============================================================ */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );

function nl_woo_wrapper_start() {
    // woocommerce-main has its own max-width/padding in CSS — do NOT also add .container
    echo '<main id="main" class="woocommerce-main">';
}
function nl_woo_wrapper_end() {
    echo '</main>';
}
add_action( 'woocommerce_before_main_content', 'nl_woo_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content',  'nl_woo_wrapper_end',   10 );

/* ============================================================
   EXCERPT
   ============================================================ */
function nl_excerpt_length( $length ) { return is_admin() ? $length : 24; }
add_filter( 'excerpt_length', 'nl_excerpt_length' );
function nl_excerpt_more( $more ) { return '...'; }
add_filter( 'excerpt_more', 'nl_excerpt_more' );

/* ============================================================
   BODY CLASSES
   ============================================================ */
function nl_body_classes( $classes ) {
    if ( is_front_page() )                                             $classes[] = 'page-home';
    if ( is_page( 'about' ) || is_page_template( 'page-about.php' ) ) $classes[] = 'page-about';
    if ( is_singular( 'post' ) )                                       $classes[] = 'single-blog-post';
    return $classes;
}
add_filter( 'body_class', 'nl_body_classes' );

/* ============================================================
   CUSTOM WALKER NAV
   ============================================================ */
class NL_Nav_Walker extends Walker_Nav_Menu {
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes   = empty( $item->classes ) ? [] : (array) $item->classes;
        $is_active = in_array( 'current-menu-item', $classes ) || in_array( 'current_page_item', $classes );
        $output   .= '<li' . ( $is_active ? ' class="current-menu-item"' : '' ) . '>';
        $output   .= '<a href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
    }
    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }
}

/* ============================================================
   HELPER — NAV LINKS HTML
   wp_nav_menu() returns '' (empty string) when no menu is assigned.
   We use empty() to catch both '' and false/null, and always render
   a hardcoded fallback so the nav is never invisible.
   ============================================================ */
function nl_get_nav_links( $wrapper_class = 'nav__links' ) {
    $html = wp_nav_menu( [
        'theme_location' => 'primary',
        'container'      => false,
        'items_wrap'     => '<ul class="' . esc_attr( $wrapper_class ) . '">%3$s</ul>',
        'walker'         => new NL_Nav_Walker(),
        'echo'           => false,
        'fallback_cb'    => false,
    ] );

    if ( empty( $html ) ) {
        $links = [
            '/'           => 'Home',
            '/about'      => 'About',
            '/#services'  => 'Services',
            '/#workshops' => 'Workshops',
            '/blog'       => 'Blog',
            '/contact'    => 'Contact',
        ];
        $html  = '<ul class="' . esc_attr( $wrapper_class ) . '">';
        foreach ( $links as $path => $label ) {
            $html .= '<li><a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . '</a></li>';
        }
        $html .= '</ul>';
    }
    return $html;
}

/* ============================================================
   HELPER — LOGO
   Returns <img> when custom logo is uploaded, otherwise a styled
   <span> that is visible in both transparent and white nav states.
   ============================================================ */
function nl_get_logo( $class = 'nav__logo', $alt = '' ) {
    $alt = $alt ?: get_bloginfo( 'name' );

    if ( has_custom_logo() ) {
        $logo_id  = get_theme_mod( 'custom_logo' );
        $logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
        if ( $logo_url ) {
            return '<img src="' . esc_url( $logo_url ) . '"'
                 . ' alt="' . esc_attr( $alt ) . '"'
                 . ' class="' . esc_attr( $class ) . '"'
                 . ' loading="eager">';
        }
    }

    // Text fallback — CSS handles colour per nav state
    return '<span class="nav__logo-text">' . esc_html( $alt ) . '</span>';
}

/* ============================================================
   HELPER — ACF FIELD (safe wrapper, no fatal if ACF absent)
   ============================================================ */
if ( ! function_exists( 'nl_field' ) ) {
    function nl_field( $key, $default = '' ) {
        if ( function_exists( 'get_field' ) ) {
            $val = get_field( $key );
            return ( $val !== false && $val !== null && $val !== '' ) ? $val : $default;
        }
        return $default;
    }
}

/* ============================================================
   HELPER — SVG PLACEHOLDER IMAGE
   Returns a branded inline SVG <img> so broken-image icons never show.
   ============================================================ */
if ( ! function_exists( 'nl_placeholder' ) ) {
    function nl_placeholder( $alt = '', $extra_attr = '' ) {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500">'
             . '<rect width="800" height="500" fill="#c8d9c0"/>'
             . '<rect x="340" y="210" width="120" height="80" rx="4" fill="#a8b89a"/>'
             . '<circle cx="400" cy="198" r="26" fill="#a8b89a"/>'
             . '<line x1="350" y1="310" x2="450" y2="310" stroke="#a8b89a" stroke-width="2"/>'
             . '</svg>';
        $src = 'data:image/svg+xml;base64,' . base64_encode( $svg );
        return '<img src="' . $src . '" alt="' . esc_attr( $alt ) . '" loading="lazy"' . ( $extra_attr ? ' ' . $extra_attr : '' ) . '>';
    }
}

/* ============================================================
   HELPER — RENDER IMAGE from ACF key → WP attachment → placeholder
   ============================================================ */
if ( ! function_exists( 'nl_img' ) ) {
    function nl_img( $acf_key, $size = 'full', $alt = '', $extra_attr = '', $loading = 'lazy' ) {
        if ( function_exists( 'get_field' ) ) {
            $img = get_field( $acf_key );
            if ( ! empty( $img ) ) {
                $id   = is_array( $img ) ? intval( $img['ID'] ) : intval( $img );
                $attr = [ 'loading' => $loading ];
                if ( $alt ) $attr['alt'] = $alt;
                // Parse extra_attr string into array (e.g. 'style="..." class="..."')
                if ( $extra_attr ) {
                    preg_match_all( '/(\w+)=["\']([^"\']*)["\']/', $extra_attr, $m );
                    if ( ! empty( $m[1] ) ) {
                        foreach ( $m[1] as $i => $k ) {
                            $attr[ $k ] = $m[2][ $i ];
                        }
                    }
                }
                $html = wp_get_attachment_image( $id, $size, false, $attr );
                if ( $html ) return $html;
            }
        }
        return nl_placeholder( $alt, $extra_attr );
    }
}

/* ============================================================
   PAGE TEMPLATE REGISTRATION
   ============================================================ */
function nl_add_page_templates( $templates ) {
    $templates['page-about.php'] = __( 'About Page', 'nourished-landscapes' );
    return $templates;
}
add_filter( 'theme_page_templates', 'nl_add_page_templates' );

/* ============================================================
   DISABLE EMOJI (performance)
   ============================================================ */
remove_action( 'wp_head',             'print_emoji_detection_script', 7 );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'wp_print_styles',     'print_emoji_styles' );
remove_action( 'admin_print_styles',  'print_emoji_styles' );
remove_filter( 'the_content_feed',    'wp_staticize_emoji' );
remove_filter( 'comment_text_rss',    'wp_staticize_emoji' );
remove_filter( 'wp_mail',             'wp_staticize_emoji_for_email' );

/* ============================================================
   CLEAN WP_HEAD (performance)
   ============================================================ */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
