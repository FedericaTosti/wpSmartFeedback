<?php
/**
 * Plugin Name: wpSmartFeedback
 * Version: 1.0.0
 * Description: A form that allows users to submit feedback, with a list of messages visible only to administrators. Designed to be embedded via shortcode or Gutenberg block.
 * Author: Federica Tosti
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'wpSmartFeedback' ) ) {

    final class wpSmartFeedback {

        /**
         * Versione del plugin.
         *
         * @var string
         */
        public $version = '1.0.0';

        /**
         * Istanza singleton.
         *
         * @var wpSmartFeedback|null
         */
        private static $instance = null;

        /**
         * Restituisce l'istanza singleton.
         *
         * @return wpSmartFeedback
         */
        public static function instance() {
            if ( null === self::$instance ) {
                self::$instance = new self();
                self::$instance->init_constants();
                self::$instance->includes();
                self::$instance->hooks();
            }

            return self::$instance;
        }

        /**
         * Definisce le costanti del plugin.
         *
         * @return void
         */
        private function init_constants() {
            if ( ! defined( 'WPSMARTFEEDBACK_PLUGIN_DIR' ) ) {
                define( 'WPSMARTFEEDBACK_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
            }

            if ( ! defined( 'WPSMARTFEEDBACK_PLUGIN_URL' ) ) {
                define( 'WPSMARTFEEDBACK_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
            }
        }

        /**
         * Include i file richiesti.
         *
         * @return void
         */
        private function includes() {
            require_once WPSMARTFEEDBACK_PLUGIN_DIR . 'includes/class-wpsmartfeedback-db.php';
            require_once WPSMARTFEEDBACK_PLUGIN_DIR . 'includes/class-wpsmartfeedback-form.php';
            require_once WPSMARTFEEDBACK_PLUGIN_DIR . 'includes/class-wpsmartfeedback-list.php';
            require_once WPSMARTFEEDBACK_PLUGIN_DIR . 'includes/class-wpsmartfeedback-blocks.php';
        }

        /**
         * Registra gli hook.
         *
         * @return void
         */
        private function hooks() {
            register_activation_hook( __FILE__, array( 'wpSmartFeedback_DB', 'activate' ) );
            add_action( 'init', array( 'wpSmartFeedback_Form', 'init' ) );
            add_action( 'init', array( 'wpSmartFeedback_List', 'init' ) );
            add_action( 'init', array( 'wpSmartFeedback_Blocks', 'init' ) );
        }
    }

    // Inizializza il plugin.
    wpSmartFeedback::instance();
}
