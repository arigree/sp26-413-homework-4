<?php
/*
Plugin Name: AG Metro Plugin
Description: Custom plugin for Metro Report features
Version: 1.0
Author: Ari Green
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// filter-hook.png
function ag_add_reading_time($content) {

    if (is_single() && in_the_loop() && is_main_query()) {

        $word_count = str_word_count(strip_tags($content));
        $reading_time = ceil($word_count / 200);

        $info = '<div class="reading-time">';
        $info .= '<p>' . esc_html($reading_time) . ' min read • ' . esc_html($word_count) . ' words</p>';
        $info .= '</div>';

        return $info . $content;
    }

    return $content;
}

add_filter('the_content', 'ag_add_reading_time');

function ag_pullquote_shortcode($atts, $content = null) {

    $atts = shortcode_atts(
        array(
            'author' => 'Staff'
        ),
        $atts
    );

    $output = '<blockquote class="pull-quote">';
    $output .= '<p>' . esc_html($content) . '</p>';
    $output .= '<cite>' . esc_html($atts['author']) . '</cite>';
    $output .= '</blockquote>';

    return $output;
}

// shortcode.png
add_shortcode('pullquote', 'ag_pullquote_shortcode');

function ag_footer_message() {
    echo '<p style="text-align:center; font-size:12px;">Metro Report © 2026</p>';
}

// action-hook.png
add_action('wp_footer', 'ag_footer_message');


function ag_plugin_styles() {
    echo '<style>
    .reading-time { 
        font-size: 14px; 
        color: #666; 
        margin-bottom: 20px; 
    }
    .pull-quote {
        border-left: 4px solid #000;
        padding-left: 15px;
        font-style: italic;
        margin: 20px 0;
    }
    </style>';
}

add_action('wp_head', 'ag_plugin_styles');

