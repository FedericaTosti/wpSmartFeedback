<?php
/**
 * Classe DB per wpSmartFeedback.
 *
 * Responsabile della creazione della tabella e delle operazioni CRUD.
 */

defined( 'ABSPATH' ) || exit;

class wpSmartFeedback_DB {

    /**
     * Nome della tabella.
     *
     * @var string
     */
    private static $table;

    /**
     * Inizializza il nome della tabella.
     *
     * @return void
     */
    private static function init() {
        global $wpdb;
        self::$table = $wpdb->prefix . 'wpsmartfeedback_messages';
    }

    /**
     * Attivazione: crea la tabella del database.
     *
     * @return void
     */
    public static function activate() {
        self::init();
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS " . esc_sql( self::$table ) . " (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            user_id bigint(20) unsigned DEFAULT NULL,
            first_name varchar(100) NOT NULL,
            last_name varchar(100) NOT NULL,
            email varchar(191) NOT NULL,
            subject varchar(200) NOT NULL,
            message text NOT NULL,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) " . $charset_collate . ";";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    /**
     * Inserisce un messaggio.
     *
     * @param array $data Array associativo dei dati.
     * @return int|false ID dell'inserimento o false.
     */
    public static function insert( $data ) {
        self::init();
        global $wpdb;

        $defaults = array(
            'user_id'    => null,
            'first_name' => '',
            'last_name'  => '',
            'email'      => '',
            'subject'    => '',
            'message'    => '',
            'created_at' => current_time( 'mysql' ),
        );
        $data = wp_parse_args( $data, $defaults );

        $inserted = $wpdb->insert(
            self::$table,
            array(
                'user_id'    => $data['user_id'],
                'first_name' => sanitize_text_field( $data['first_name'] ),
                'last_name'  => sanitize_text_field( $data['last_name'] ),
                'email'      => sanitize_email( $data['email'] ),
                'subject'    => sanitize_text_field( $data['subject'] ),
                'message'    => sanitize_textarea_field( $data['message'] ),
                'created_at' => $data['created_at'],
            ),
            array( '%d', '%s', '%s', '%s', '%s', '%s', '%s' )
        );

        if ( false === $inserted ) {
            return false;
        }

        return (int) $wpdb->insert_id;
    }

    /**
     * Ottiene i messaggi paginati.
     *
     * @param int $page
     * @param int $per_page
     * @return array
     */
    public static function get_messages( $page = 1, $per_page = 10 ) {
        self::init();
        global $wpdb;

        $offset = ( max( 1, (int) $page ) - 1 ) * (int) $per_page;
        $total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::$table );

        $rows = $wpdb->get_results( $wpdb->prepare(
            "SELECT id, first_name, last_name, email, subject, created_at FROM " . self::$table . " ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $per_page,
            $offset
        ), ARRAY_A );

        return array(
            'rows'        => $rows,
            'total'       => $total,
            'total_pages' => (int) ceil( $total / $per_page ),
        );
    }

    /**
     * Ottiene un singolo messaggio per ID.
     *
     * @param int $id
     * @return array|null
     */
    public static function get_message( $id ) {
        self::init();
        global $wpdb;
        $row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM " . self::$table . " WHERE id = %d", (int) $id ), ARRAY_A );
        return $row ? $row : null;
    }
}
