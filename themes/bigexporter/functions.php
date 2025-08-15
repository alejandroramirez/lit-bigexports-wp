<?php

/**
 * Big Exporter Theme functions and definitions
 * 
 * Child theme of Frost for Big Exporter Inc.
 * B2B Wholesale Liquidation & Auctions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue parent theme styles
 */
function bigexporter_enqueue_styles()
{
    // Enqueue parent theme stylesheet
    wp_enqueue_style(
        'frost-parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->parent()->get('Version')
    );

    // Enqueue child theme stylesheet
    wp_enqueue_style(
        'bigexporter-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('frost-parent-style'),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'bigexporter_enqueue_styles');

/**
 * Enqueue editor styles
 */
function bigexporter_enqueue_editor_styles()
{
    // Enqueue child theme stylesheet for editor
    wp_enqueue_style(
        'bigexporter-editor-style',
        get_stylesheet_directory_uri() . '/style.css',
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('enqueue_block_editor_assets', 'bigexporter_enqueue_editor_styles');

// Add custom functions below this line

/**
 * Disable automatic pattern discovery
 */
function bigexporter_disable_pattern_discovery()
{
    remove_theme_support('block-patterns');
}
add_action('after_setup_theme', 'bigexporter_disable_pattern_discovery');

/**
 * Register custom block patterns
 */
function bigexporter_register_patterns()
{
    // Register the patterns directory
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category(
            'bigexporter',
            array('label' => __('Big Exporter', 'bigexporter'))
        );
    }

    // Manually register the pattern if auto-discovery isn't working
    if (function_exists('register_block_pattern')) {
        $pattern_file = get_stylesheet_directory() . '/patterns/featured-products-4-col.php';
        if (file_exists($pattern_file)) {
            ob_start();
            include $pattern_file;
            $pattern_content = ob_get_clean();

            // Extract the pattern from the PHP file
            if (preg_match('/<!-- wp:group.*?<!-- \/wp:group -->/s', $pattern_content, $matches)) {
                register_block_pattern(
                    'bigexporter/featured-products-4-col',
                    array(
                        'title'         => __('Featured Products 4 Column', 'bigexporter'),
                        'description'   => __('A 4-column grid displaying featured products with Big Exporter styling', 'bigexporter'),
                        'content'       => $matches[0],
                        'categories'    => array('woocommerce', 'featured'),
                        'keywords'      => array('products', 'featured', 'grid', 'woocommerce'),
                        'blockTypes'    => array('woocommerce/product-collection'),
                    )
                );
            }
        }
    }

    // Register 5-column pattern the same way
    if (function_exists('register_block_pattern')) {
        $pattern_file_5col = get_stylesheet_directory() . '/patterns/featured-products-5-col.php';
        if (file_exists($pattern_file_5col)) {
            ob_start();
            include $pattern_file_5col;
            $pattern_content_5col = ob_get_clean();

            if (preg_match('/<!-- wp:group.*?<!-- \/wp:group -->/s', $pattern_content_5col, $matches)) {
                register_block_pattern(
                    'bigexporter/featured-products-5-col',
                    array(
                        'title'         => __('Featured Products 5 Column', 'bigexporter'),
                        'description'   => __('A 5-column grid displaying featured products with Big Exporter styling', 'bigexporter'),
                        'content'       => $matches[0],
                        'categories'    => array('woocommerce', 'featured'),
                        'keywords'      => array('products', 'featured', 'grid', 'woocommerce'),
                        'blockTypes'    => array('woocommerce/product-collection'),
                    )
                );
            }
        }

        // Header pattern is auto-discovered from patterns directory
    }

    // Register grid featured product pattern
    if (function_exists('register_block_pattern')) {
        $pattern_file_grid = get_stylesheet_directory() . '/patterns/featured-products-grid.php';
        if (file_exists($pattern_file_grid)) {
            ob_start();
            include $pattern_file_grid;
            $pattern_content_grid = ob_get_clean();

            if (preg_match('/<!-- wp:group.*?<!-- \/wp:group -->/s', $pattern_content_grid, $matches)) {
                register_block_pattern(
                    'bigexporter/featured-products-grid',
                    array(
                        'title'         => __('Featured Products Grid', 'bigexporter'),
                        'description'   => __('A 3-column grid displaying featured products with Big Exporter styling', 'bigexporter'),
                        'content'       => $matches[0],
                        'categories'    => array('woocommerce', 'featured'),
                        'keywords'      => array('products', 'featured', 'grid', 'woocommerce'),
                        'blockTypes'    => array('woocommerce/product-collection'),
                    )
                );
            }
        }
    }

    // Register header patterns
    if (function_exists('register_block_pattern')) {
        // Register header default pattern
        $pattern_file_header = get_stylesheet_directory() . '/patterns/bigexporter-header-default.php';
        if (file_exists($pattern_file_header)) {
            ob_start();
            include $pattern_file_header;
            $pattern_content_header = ob_get_clean();

            if (preg_match('/<!-- wp:group.*?<!-- \/wp:group -->/s', $pattern_content_header, $matches)) {
                register_block_pattern(
                    'bigexporter/header-default',
                    array(
                        'title'         => __('Big Exporter v2', 'bigexporter'),
                        'description'   => __('Default header with logo, navigation, and WooCommerce account/cart', 'bigexporter'),
                        'content'       => $matches[0],
                        'categories'    => array('header'),
                        'keywords'      => array('header', 'navigation', 'logo'),
                        'blockTypes'    => array('core/template-part/header'),
                    )
                );
            }
        }

        // Register header intro pattern
        $pattern_file_intro = get_stylesheet_directory() . '/patterns/bigexporter-header-intro.php';
        if (file_exists($pattern_file_intro)) {
            ob_start();
            include $pattern_file_intro;
            $pattern_content_intro = ob_get_clean();

            if (preg_match('/<!-- wp:group.*?<!-- \/wp:group -->/s', $pattern_content_intro, $matches)) {
                register_block_pattern(
                    'bigexporter/intro-default',
                    array(
                        'title'         => __('Big Exporter Intro', 'bigexporter'),
                        'description'   => __('Hero section with Big Exporter branding and call-to-action buttons', 'bigexporter'),
                        'content'       => $matches[0],
                        'categories'    => array('content'),
                        'keywords'      => array('hero', 'intro', 'call-to-action'),
                    )
                );
            }
        }
    }
}
add_action('init', 'bigexporter_register_patterns');

/**
 * Shortcode to render a pattern for development testing
 */
function bigexporter_render_pattern_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'pattern' => '',
    ), $atts);

    if (empty($atts['pattern'])) {
        return '<p>Error: Please specify a pattern name. Usage: [render_pattern pattern="pattern-name"]</p>';
    }

    $pattern_file = get_stylesheet_directory() . '/patterns/' . $atts['pattern'] . '.php';

    if (!file_exists($pattern_file)) {
        return '<p>Error: Pattern file "' . esc_html($atts['pattern']) . '.php" not found in patterns directory.</p>';
    }

    ob_start();
    include $pattern_file;
    $content = ob_get_clean();

    // Extract only the block content (remove PHP header)
    if (preg_match('/<!-- wp:.*?$/s', $content, $matches)) {
        return $matches[0];
    }

    return $content;
}
add_shortcode('render_pattern', 'bigexporter_render_pattern_shortcode');
