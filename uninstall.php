<?php
/**
 * Removes the cached quotes. The method settings (with the encrypted secret) live in each shipping zone
 * and go away with the method; they are shared with the paid Brasa Lalamove, so nothing else is deleted here.
 *
 * @package Brasa\LalamoveRates
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;
// Transients only (quotes and refused addresses); they expire on their own, this just leaves no trace.
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_%brasa\\_lalamove\\_%' OR option_name LIKE '\\_transient\\_timeout\\_%brasa\\_lalamove\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
