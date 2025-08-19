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
/* Read More button on product archives */
// add_filter('woocommerce_loop_add_to_cart_link', 'custom_read_more_button_archive', 10, 2);

// function custom_read_more_button_archive($button, $product)
// {
//     if (is_product()) return $button; // Don't affect single product pages

//     $url = get_permalink($product->get_id());
//     return '<a href="' . esc_url($url) . '" class="button read-more-button">Read More</a>';
// }

/* buy now button */
// add_action('woocommerce_after_add_to_cart_button', 'custom_buy_now_single_button');
// function custom_buy_now_single_button()
// {
//     global $product;

//     if (! $product->is_purchasable() || ! $product->is_in_stock() || ! $product->is_type('simple')) {
//         return;
//     }

//     $checkout_url = wc_get_checkout_url();
//     $product_id = $product->get_id();

//     $url = add_query_arg(array(
//         'add-to-cart' => $product_id,
//         'quantity'    => 1
//     ), $checkout_url);

//     echo '<a href="' . esc_url($url) . '" class="button buy-now-button" style="margin-left:10px;">Buy Now</a>';
// }

/* Add product summary after title on shop page */
add_action('woocommerce_after_shop_loop_item_title', 'bigexporter_add_product_summary_after_title', 1);
function bigexporter_add_product_summary_after_title()
{
    global $product;

    // Only show on shop/archive pages, not single product pages
    if (is_product()) {
        return;
    }

    // Get product short description
    $short_description = $product->get_short_description();

    if (!empty($short_description)) {
        echo '<div class="woocommerce-product-summary-archive">';
        echo '<p>' . wp_kses_post($short_description) . '</p>';
        echo '</div>';
    }
}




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

    // Auto-register all patterns from the patterns directory
    $patterns_dir = get_stylesheet_directory() . '/patterns/';

    if (is_dir($patterns_dir)) {
        $pattern_files = array_merge(
            glob($patterns_dir . '*.html'),
            glob($patterns_dir . '*.php')
        );

        foreach ($pattern_files as $pattern_file) {
            $pattern_content = file_get_contents($pattern_file);

            // Parse pattern headers (support both PHP and HTML comment styles)
            $headers = array();

            // Try PHP-style comments first
            if (preg_match('#/\*\*(.*?)\*/#s', $pattern_content, $matches)) {
                $header_lines = explode("\n", trim($matches[1]));
                foreach ($header_lines as $line) {
                    $line = trim(str_replace('*', '', $line));
                    if (strpos($line, ':') !== false) {
                        list($key, $value) = explode(':', $line, 2);
                        $headers[trim($key)] = trim($value);
                    }
                }
                // Remove PHP header and get content after closing tag
                $pattern_html = preg_replace('#^<\?php.*?\?>\s*#s', '', $pattern_content);
            }
            // Try HTML-style comments
            elseif (preg_match('/<!--\s*(.*?)\s*-->/s', $pattern_content, $matches)) {
                $header_lines = explode("\n", trim($matches[1]));
                foreach ($header_lines as $line) {
                    if (strpos($line, ':') !== false) {
                        list($key, $value) = explode(':', $line, 2);
                        $headers[trim($key)] = trim($value);
                    }
                }
                // Remove HTML header comment
                $pattern_html = preg_replace('/<!--\s*.*?\s*-->\s*/s', '', $pattern_content);
            } else {
                $pattern_html = $pattern_content;
            }

            // Register the pattern
            if (isset($headers['Slug']) && function_exists('register_block_pattern')) {
                register_block_pattern(
                    $headers['Slug'],
                    array(
                        'title'       => isset($headers['Title']) ? $headers['Title'] : pathinfo($pattern_file, PATHINFO_FILENAME),
                        'content'     => trim($pattern_html),
                        'categories'  => isset($headers['Categories']) ? array_map('trim', explode(',', $headers['Categories'])) : array('bigexporter'),
                        'description' => isset($headers['Description']) ? $headers['Description'] : '',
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
