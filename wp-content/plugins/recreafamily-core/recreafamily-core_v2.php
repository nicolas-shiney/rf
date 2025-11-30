<?php
/**
Plugin Name: Récréa Family Core
Description: Core booking API for Récréa Family (sessions, bookings, etc.)
Version: 0.1
Author: Mei
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Register REST route
add_action( 'rest_api_init', function() {
    register_rest_route(
        'recreafamily/v1',
        '/sessions',
        [
            'methods'  => 'GET',
            'callback' => 'rf_get_sessions',
            'permission_callback' => '__return_true', // for now: public. Later: restrict if needed.
        ]
    );
});

/**
 * Return sessions for FullCalendar.
 * FullCalendar will send ?start=YYYY-MM-DD&end=YYYY-MM-DD.
 */
function rf_get_sessions( WP_REST_Request $request ) {
    global $wpdb;

    $start = $request->get_param( 'start' );
    $end   = $request->get_param( 'end' );

    // basic sanity check
    if ( empty( $start ) || empty( $end ) ) {
        return [];
    }

    $table_sessions   = $wpdb->prefix . 'rf_sessions';
    $table_activities = $wpdb->prefix . 'rf_activity_types';
    $table_bookings   = $wpdb->prefix . 'rf_bookings';

    // Get sessions in range, with confirmed bookings count
    $sql = "
        SELECT 
            s.id,
            s.activity_type_id,
            s.start_datetime,
            s.end_datetime,
            s.capacity,
            s.price_type,
            s.status,
            at.name AS activity_name,
            COALESCE(b.nb_bookings, 0) AS nb_bookings
        FROM {$table_sessions} s
        INNER JOIN {$table_activities} at
            ON at.id = s.activity_type_id
        LEFT JOIN (
            SELECT session_id, COUNT(*) AS nb_bookings
            FROM {$table_bookings}
            WHERE status = 'confirmed'
            GROUP BY session_id
        ) b ON b.session_id = s.id
        WHERE s.start_datetime >= %s
          AND s.start_datetime < %s
          AND s.status = 'scheduled'
        ORDER BY s.start_datetime ASC
    ";

    $rows = $wpdb->get_results(
        $wpdb->prepare( $sql, $start, $end )
    );

    $events = [];

    foreach ( $rows as $row ) {
        $spots_left = max( 0, (int)$row->capacity - (int)$row->nb_bookings );

        $title = $row->activity_name;
        if ( $spots_left <= 0 ) {
            $title .= ' (complet)';
        } else {
            $title .= ' (' . $spots_left . ' places restantes)';
        }

        $events[] = [
            'id'    => (int)$row->id,
            'title' => $title,
            'start' => $row->start_datetime,
            'end'   => $row->end_datetime,
            'extendedProps' => [
                'activity_type_id' => (int)$row->activity_type_id,
                'spots_left'       => $spots_left,
                'capacity'         => (int)$row->capacity,
                'price_type'       => $row->price_type,
            ],
        ];
    }

    return $events;
}
