<?php
defined( 'ABSPATH' ) || exit;

class wpSmartFeedback_Blocks {

    /**
     * Inizializza gli hook per i blocchi Gutenberg.
     *
     * @return void
     */
    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_blocks' ) );
    }

    /**
     * Registra i blocchi Gutenberg utilizzando i file JSON.
     *
     * @return void
     */
    public static function register_blocks() {
        $blocks_dir = WPSMARTFEEDBACK_PLUGIN_DIR . 'assets/blocks/';
        if ( function_exists( 'register_block_type_from_metadata' ) ) {
            if ( file_exists( $blocks_dir . 'wpsmartfeedback-form.json' ) ) {
                register_block_type_from_metadata( $blocks_dir . 'wpsmartfeedback-form.json' );
            }
            if ( file_exists( $blocks_dir . 'wpsmartfeedback-list.json' ) ) {
                register_block_type_from_metadata( $blocks_dir . 'wpsmartfeedback-list.json' );
            }
        }
    }
}
