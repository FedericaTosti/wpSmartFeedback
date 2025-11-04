<?php
defined( 'ABSPATH' ) || exit;

class wpSmartFeedback_List {

    private static $per_page = 10;

    /**
     * Inizializza gli hook per la lista.
     *
     * @return void
     */
    public static function init() {
        add_shortcode( 'wpsmartfeedback_list', array( __CLASS__, 'render_shortcode' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
        add_action( 'wp_ajax_wpsmartfeedback_fetch', array( __CLASS__, 'ajax_fetch' ) );
        add_action( 'wp_ajax_wpsmartfeedback_detail', array( __CLASS__, 'ajax_detail' ) );
    }

    /**
     * Carica gli asset per la lista.
     *
     * @return void
     */
    public static function enqueue_assets() {
        wp_register_script( 'wpsmartfeedback-list-js', WPSMARTFEEDBACK_PLUGIN_URL . 'assets/js/wpsmartfeedback-list.js', array( 'jquery' ), '1.0.1', true );
        wp_register_style( 'wpsmartfeedback-css', WPSMARTFEEDBACK_PLUGIN_URL . 'assets/css/wpsmartfeedback.css', array(), '1.0.1' );

        wp_localize_script( 'wpsmartfeedback-list-js', 'wpSmartFeedbackList', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'wpsmartfeedback_nonce' ),
        ) );
    }

    /**
     * Renderizza lo shortcode della lista, visibile solo agli amministratori.
     *
     * @return string
     */
    public static function render_shortcode() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return '<div class="wpsmartfeedback-not-authorized">You are not authorized to view the content of this page.</div>';
        }

        wp_enqueue_script( 'wpsmartfeedback-list-js' );
        wp_enqueue_style( 'wpsmartfeedback-css' );

        ob_start();
        ?>
        <div class="wpsmartfeedback-admin" id="wpsmartfeedback-admin">
            <h2>Feedback entries</h2>
            <button id="wpsmartfeedback-load">Load entries</button>
            <div id="wpsmartfeedback-list"></div>
            <div id="wpsmartfeedback-pagination"></div>
            <div id="wpsmartfeedback-detail"></div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Gestore AJAX per recuperare i messaggi paginati.
     *
     * @return void
     */
    public static function ajax_fetch() {
        check_ajax_referer( 'wpsmartfeedback_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => 'Unauthorized' ), 403 );
        }

        $page = isset( $_GET['page'] ) ? absint( $_GET['page'] ) : 1;
        $res = wpSmartFeedback_DB::get_messages( $page, self::$per_page );

        wp_send_json_success( $res );
    }

    /**
     * Gestore AJAX per recuperare i dettagli di un messaggio.
     *
     * @return void
     */
    public static function ajax_detail() {
        check_ajax_referer( 'wpsmartfeedback_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => 'Unauthorized' ), 403 );
        }

        $id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
        if ( ! $id ) {
            wp_send_json_error( array( 'message' => 'Missing id' ), 400 );
        }

        $row = wpSmartFeedback_DB::get_message( $id );
        if ( ! $row ) {
            wp_send_json_error( array( 'message' => 'Not found' ), 404 );
        }

        wp_send_json_success( array( 'row' => $row ) );
    }
}
