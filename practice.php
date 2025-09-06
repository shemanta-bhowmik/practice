<?php

    /*
    * Plugin Name:       Practice Plugin
    * Requires at least: 5.2
    * Requires PHP:      7.2
    * Text Domain:       practice
    * Domain Path:       /languages
    */

    if ( ! defined( 'ABSPATH' ) ) {
        exit;
    }

    define( 'PRA_PATH', plugin_dir_path( __FILE__ ) );

    include_once PRA_PATH . 'practice.html';