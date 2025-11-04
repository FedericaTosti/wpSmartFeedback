<?php
/**
 * Classe Form.
 *
 * Registra lo shortcode e gestisce l'invio AJAX.
 */

defined( 'ABSPATH' ) || exit;

class wpSmartFeedback_Form {

    /**
     * Inizializza gli hook.
     *
     * @return void
     */
    public static function init() {
        add_shortcode( 'wpsmartfeedback_form', array( __CLASS__, 'render_shortcode' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
        add_action( 'wp_ajax_wpsmartfeedback_submit', array( __CLASS__, 'ajax_submit' ) );
        add_action( 'wp_ajax_nopriv_wpsmartfeedback_submit', array( __CLASS__, 'ajax_submit' ) );
    }

    /**
     * Carica gli asset frontend.
     *
     * @return void
     */
    public static function enqueue_assets() {
        wp_register_script( 'wpsmartfeedback-form-js', WPSMARTFEEDBACK_PLUGIN_URL . 'assets/js/wpsmartfeedback-form.js', array( 'jquery' ), '1.0.1', true );
        wp_register_style( 'wpsmartfeedback-css', WPSMARTFEEDBACK_PLUGIN_URL . 'assets/css/wpsmartfeedback.css', array(), '1.0.1' );

        wp_localize_script( 'wpsmartfeedback-form-js', 'wpSmartFeedback', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'wpsmartfeedback_nonce' ),
        ) );
    }

    /**
     * Renderizza lo shortcode del form.
     *
     * @return string
     */
    public static function render_shortcode() {
        // Carica quando lo shortcode è presente.
        wp_enqueue_script( 'wpsmartfeedback-form-js' );
        wp_enqueue_style( 'wpsmartfeedback-css' );

        $current_user = wp_get_current_user();
        $first = ( $current_user && $current_user->ID ) ? esc_attr( get_user_meta( $current_user->ID, 'first_name', true ) ) : '';
        $last  = ( $current_user && $current_user->ID ) ? esc_attr( get_user_meta( $current_user->ID, 'last_name', true ) ) : '';
        $email = ( $current_user && $current_user->ID ) ? esc_attr( $current_user->user_email ) : '';

        ob_start();
        ?>
        <div class="wpsmartfeedback-wrapper" id="wpsmartfeedback-wrapper">
            <h2 class="wpsmartfeedback-title">Submit your feedback</h2>
            <form id="wpsmartfeedback-form" method="post" novalidate>
                <p>
                    <label for="wpsmart_first_name">First Name *</label><br>
                    <input id="wpsmart_first_name" name="first_name" type="text" value="<?php echo $first; ?>" required>
                </p>
                <p>
                    <label for="wpsmart_last_name">Last Name *</label><br>
                    <input id="wpsmart_last_name" name="last_name" type="text" value="<?php echo $last; ?>" required>
                </p>
                <p>
                    <label for="wpsmart_email">Email *</label><br>
                    <input id="wpsmart_email" name="email" type="email" value="<?php echo $email; ?>" required>
                </p>
                <p>
                    <label for="wpsmart_subject">Subject *</label><br>
                    <input id="wpsmart_subject" name="subject" type="text" required>
                </p>
                <p>
                    <label for="wpsmart_message">Message *</label><br>
                    <textarea id="wpsmart_message" name="message" rows="6" required></textarea>
                </p>
                <p>
                    <button type="submit" id="wpsmart_submit">Submit</button>
                </p>
            </form>
            <div id="wpsmartfeedback-response" style="display:none;">Thank you for sending us your feedback</div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Gestore AJAX per salvare il feedback.
     *
     * @return void
     */
    public static function ajax_submit() {
        check_ajax_referer( 'wpsmartfeedback_nonce', 'nonce' );

        $first = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
        $last  = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
        $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
        $subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
        $message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

        if ( empty( $first ) || empty( $last ) || empty( $email ) || empty( $subject ) || empty( $message ) ) {
            wp_send_json_error( array( 'message' => 'All fields are required.' ), 422 );
        }

        if ( ! is_email( $email ) ) {
            wp_send_json_error( array( 'message' => 'Invalid email.' ), 422 );
        }

        $insert_id = wpSmartFeedback_DB::insert( array(
            'user_id'    => get_current_user_id() ?: null,
            'first_name' => $first,
            'last_name'  => $last,
            'email'      => $email,
            'subject'    => $subject,
            'message'    => $message,
        ) );

        if ( false === $insert_id ) {
            wp_send_json_error( array( 'message' => 'Save error.' ), 500 );
        }

        wp_send_json_success( array( 'message' => 'OK', 'id' => $insert_id ) );
    }
}
