<?php
/**
 * Plugin Name: TickGDPR – Forms & Submissions
 * Description: Handles GDPR audit form submissions and storage.
 * Version: 1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Create DB table for initial audit submissions.
 */
function tickgdpr_create_audit_table() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'tickgdpr_initial_audits';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        created_at DATETIME NOT NULL,
        nombre VARCHAR(255) NOT NULL,
        empresa VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        telefono VARCHAR(100) DEFAULT '' NOT NULL,
        web VARCHAR(255) DEFAULT '' NOT NULL,
        tamano VARCHAR(50) NOT NULL,
        sector VARCHAR(255) NOT NULL,
        situacion VARCHAR(100) NOT NULL,
        mensaje TEXT,
        marketing TINYINT(1) DEFAULT 0 NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}

register_activation_hook( __FILE__, 'tickgdpr_create_audit_table' );
