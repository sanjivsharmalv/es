<?php
/**
 * Plugin Name: Blocksy Shortcodes in Header HTML
 * Plugin URI: https://sanjiv.tickgdpr.eu
 * Description: Enables WordPress shortcodes inside Blocksy HTML header elements. Required to use Polylang [pll_language_switcher] in the top bar.
 * Version: 1.0
 * Author: Sanjiv Sharma
 */

add_filter('blocksy:html:content', function($content) {
    return do_shortcode($content);
});
