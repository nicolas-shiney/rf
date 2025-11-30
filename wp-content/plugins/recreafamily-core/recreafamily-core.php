<?php
/*
Plugin Name: Récréa Family Core
Description: Core API for the Récréa Family planning.
Version: 0.1
Author: Mei
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


// 1. REGISTER CUSTOM POST TYPE (rf_session)
add_action('init', function () {

    $labels = [
        'name'               => 'Sessions',
        'singular_name'      => 'Session',
        'menu_name'          => 'Sessions',
        'name_admin_bar'     => 'Session',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter une session',
        'edit_item'          => 'Modifier la session',
        'new_item'           => 'Nouvelle session',
        'view_item'          => 'Voir la session',
        'search_items'       => 'Rechercher des sessions',
        'not_found'          => 'Aucune session trouvée',
        'not_found_in_trash' => 'Aucune session dans la corbeille',
        'all_items'          => 'Toutes les sessions',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => false,          // not accessible in the frontend
        'show_ui'            => true,           // accessible back-end
        'show_in_menu'       => true,
        'menu_position'      => 22,
        'menu_icon'          => 'dashicons-calendar-alt',
        'supports'           => ['title'],
        'has_archive'        => false,
        'rewrite'            => false,
        'show_in_rest'       => false,          // we will make our own endpoint
    ];

    register_post_type('rf_session', $args);
});

// 2. META BOX + SAVE HOOKS (admin UI for rf_session)
add_action('add_meta_boxes', function () {
    add_meta_box(
        'rf_session_details',
        'Détails de la session',
        'rf_session_details_metabox_cb',
        'rf_session',
        'normal',
        'high'
    );
});

// Meta box callback
function rf_session_details_metabox_cb($post) {
    // Nonce
    wp_nonce_field('rf_save_session_details', 'rf_session_nonce');

    // Get existing meta
    $date     = get_post_meta($post->ID, 'rf_session_date', true);
    $start    = get_post_meta($post->ID, 'rf_session_start_time', true);
    $end      = get_post_meta($post->ID, 'rf_session_end_time', true);
    $type     = get_post_meta($post->ID, 'rf_session_type', true);
    $status   = get_post_meta($post->ID, 'rf_session_status', true);
    $capacity = get_post_meta($post->ID, 'rf_session_capacity', true);

    // Defaults
    if (empty($status)) {
        $status = 'open';
    }

    ?>
    <div style="display:flex; flex-wrap:wrap; gap:1.5rem;">
        <div>
            <p>
                <label for="rf_session_date"><strong>Date</strong></label><br>
                <input type="date" id="rf_session_date" name="rf_session_date"
                       value="<?php echo esc_attr($date); ?>">
            </p>
            <p>
                <label for="rf_session_start_time"><strong>Heure de début</strong></label><br>
                <input type="time" id="rf_session_start_time" name="rf_session_start_time"
                       value="<?php echo esc_attr($start); ?>">
            </p>
            <p>
                <label for="rf_session_end_time"><strong>Heure de fin</strong></label><br>
                <input type="time" id="rf_session_end_time" name="rf_session_end_time"
                       value="<?php echo esc_attr($end); ?>">
            </p>
        </div>

        <div>
            <p>
                <label for="rf_session_type"><strong>Type d’activité</strong></label><br>
                <select id="rf_session_type" name="rf_session_type">
                    <option value="">— Choisir —</option>
                    <option value="Piscine" <?php selected($type, 'Piscine'); ?>>Piscine</option>
                    <option value="Mercredis Fantastiques" <?php selected($type, 'Mercredis Fantastiques'); ?>>
                        Mercredis Fantastiques
                    </option>
                    <option value="Stages Vacances" <?php selected($type, 'Stages Vacances'); ?>>
                        Stages Vacances
                    </option>
                    <option value="Anniversaire à thème" <?php selected($type, 'Anniversaire à thème'); ?>>
                        Anniversaire à thème
                    </option>
                </select>
            </p>
            <p>
                <label for="rf_session_status"><strong>Statut</strong></label><br>
                <select id="rf_session_status" name="rf_session_status">
                    <option value="open" <?php selected($status, 'open'); ?>>Ouvert</option>
                    <option value="full" <?php selected($status, 'full'); ?>>Complet</option>
                </select>
            </p>
            <p>
                <label for="rf_session_capacity"><strong>Nombre de places</strong></label><br>
                <input type="number" min="0" step="1" style="max-width:100px;"
                       id="rf_session_capacity" name="rf_session_capacity"
                       value="<?php echo esc_attr($capacity); ?>">
                <span class="description">Laisser vide si non applicable.</span>
            </p>
        </div>
    </div>
    <?php
}

// Save handler for session
add_action('save_post_rf_session', function ($post_id) {
    // Check nonce
    if (!isset($_POST['rf_session_nonce']) ||
        !wp_verify_nonce($_POST['rf_session_nonce'], 'rf_save_session_details')) {
        return;
    }

    // Avoid autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Sanitize and save
    $date     = isset($_POST['rf_session_date'])        ? sanitize_text_field($_POST['rf_session_date'])        : '';
    $start    = isset($_POST['rf_session_start_time'])  ? sanitize_text_field($_POST['rf_session_start_time'])  : '';
    $end      = isset($_POST['rf_session_end_time'])    ? sanitize_text_field($_POST['rf_session_end_time'])    : '';
    $type     = isset($_POST['rf_session_type'])        ? sanitize_text_field($_POST['rf_session_type'])        : '';
    $status   = isset($_POST['rf_session_status'])      ? sanitize_text_field($_POST['rf_session_status'])      : 'open';
    $capacity = isset($_POST['rf_session_capacity'])    ? intval($_POST['rf_session_capacity'])                 : 0;


    update_post_meta($post_id, 'rf_session_date', $date);
    update_post_meta($post_id, 'rf_session_start_time', $start);
    update_post_meta($post_id, 'rf_session_end_time', $end);
    update_post_meta($post_id, 'rf_session_type', $type);
    update_post_meta($post_id, 'rf_session_status', $status);
    update_post_meta($post_id, 'rf_session_capacity', $capacity);
});


// 3. REST ROUTE REGISTRATION
add_action( 'rest_api_init', function() {
    register_rest_route(
        'recreafamily/v1',
        '/sessions',
        [
            'methods'  => 'GET',
            'callback' => 'rf_rest_get_sessions',
            'permission_callback' => '__return_true', // public for now
        ]
    );
});

// 4. REST CALLBACK
function rf_rest_get_sessions(WP_REST_Request $request) {
    $start_param = $request->get_param('start'); // e.g. 2025-11-30
    $end_param   = $request->get_param('end');   // e.g. 2025-12-07

    // Basic safety
    $start_date = $start_param ? substr($start_param, 0, 10) : null;
    $end_date   = $end_param   ? substr($end_param, 0, 10)   : null;

    $meta_query = [];

    if ($start_date && $end_date) {
        $meta_query[] = [
            'key'     => 'rf_session_date',
            'value'   => [$start_date, $end_date],
            'compare' => 'BETWEEN',
            'type'    => 'DATE',
        ];
    }

    $args = [
        'post_type'      => 'rf_session',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'meta_query'     => $meta_query,
        'orderby'        => [
            'meta_value' => 'ASC',
        ],
        'meta_key'       => 'rf_session_date',
    ];

    $query  = new WP_Query($args);
    $events = [];

    while ($query->have_posts()) {
        $query->the_post();
        $id       = get_the_ID();
        $title    = get_the_title();
        $date     = get_post_meta($id, 'rf_session_date', true);
        $start    = get_post_meta($id, 'rf_session_start_time', true);
        $end      = get_post_meta($id, 'rf_session_end_time', true);
        $type     = get_post_meta($id, 'rf_session_type', true);
        $status   = get_post_meta($id, 'rf_session_status', true);
        $capacity = get_post_meta($id, 'rf_session_capacity', true);


        if (!$date || !$start) {
            continue; // skip incomplete
        }

        $start_iso = $date . 'T' . $start . ':00';
        $end_iso   = $end ? $date . 'T' . $end . ':00' : $start_iso;

        if ($status === 'full') {
            $display_title = $title . ' (complet)';
        } elseif (!empty($capacity)) {
            $display_title = $title . ' (' . intval($capacity) . ' places)';
        } else {
            $display_title = $title;
        }


        $events[] = [
            'id'    => $id,
            'title' => $display_title,
            'start' => $start_iso,
            'end'   => $end_iso,
            'extendedProps' => [
                'type'   => $type,
                'status' => $status,
                'capacity' => $capacity,
            ],
        ];
    }
    wp_reset_postdata();

    return rest_ensure_response($events);
}


// Custom columns for rf_session list
add_filter('manage_rf_session_posts_columns', function ($columns) {
    $new = [];
    $new['cb']      = $columns['cb'];
    $new['title']   = 'Titre';
    $new['date']    = 'Date'; // we’ll repurpose or override
    $new['session_date']   = 'Jour';
    $new['session_time']   = 'Horaires';
    $new['session_type']   = 'Type';
    $new['session_status'] = 'Statut';
    $new['session_capacity'] = 'Places';

    return $new;
});

add_action('manage_rf_session_posts_custom_column', function ($column, $post_id) {
    switch ($column) {
        case 'session_date':
            echo esc_html( get_post_meta($post_id, 'rf_session_date', true) );
            break;
        case 'session_time':
            $start = get_post_meta($post_id, 'rf_session_start_time', true);
            $end   = get_post_meta($post_id, 'rf_session_end_time', true);
            if ($start && $end) {
                echo esc_html($start . ' – ' . $end);
            } elseif ($start) {
                echo esc_html($start);
            }
            break;
        case 'session_type':
            echo esc_html( get_post_meta($post_id, 'rf_session_type', true) );
            break;
        case 'session_status':
            $status = get_post_meta($post_id, 'rf_session_status', true);
            echo $status === 'full' ? 'Complet' : 'Ouvert';
            break;
        case 'session_capacity':
            $capacity = get_post_meta($post_id, 'rf_session_capacity', true);
            echo $capacity !== '' ? intval($capacity) : '—';
            break;
    }
}, 10, 2);

// Custom columns for rf_session list
add_filter('manage_rf_session_posts_columns', function ($columns) {
    $new = [];
    $new['cb']      = $columns['cb'];
    $new['title']   = 'Titre';
    $new['date']    = 'Date'; // we’ll repurpose or override
    $new['session_date']   = 'Jour';
    $new['session_time']   = 'Horaires';
    $new['session_type']   = 'Type';
    $new['session_status'] = 'Statut';
    $new['session_capacity'] = 'Places';

    return $new;
});

add_action('manage_rf_session_posts_custom_column', function ($column, $post_id) {
    switch ($column) {
        case 'session_date':
            echo esc_html( get_post_meta($post_id, 'rf_session_date', true) );
            break;
        case 'session_time':
            $start = get_post_meta($post_id, 'rf_session_start_time', true);
            $end   = get_post_meta($post_id, 'rf_session_end_time', true);
            if ($start && $end) {
                echo esc_html($start . ' – ' . $end);
            } elseif ($start) {
                echo esc_html($start);
            }
            break;
        case 'session_type':
            echo esc_html( get_post_meta($post_id, 'rf_session_type', true) );
            break;
        case 'session_status':
            $status = get_post_meta($post_id, 'rf_session_status', true);
            echo $status === 'full' ? 'Complet' : 'Ouvert';
            break;
        case 'session_capacity':
            $capacity = get_post_meta($post_id, 'rf_session_capacity', true);
            echo $capacity !== '' ? intval($capacity) : '—';
            break;
    }
}, 10, 2);

// 1. Register Booking CPT
add_action('init', 'recreafamily_register_booking_cpt');

function recreafamily_register_booking_cpt() {
    $labels = [
        'name'               => 'Réservations',
        'singular_name'      => 'Réservation',
        'menu_name'          => 'Réservations',
        'name_admin_bar'     => 'Réservation',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter une réservation',
        'edit_item'          => 'Modifier la réservation',
        'new_item'           => 'Nouvelle réservation',
        'view_item'          => 'Voir la réservation',
        'search_items'       => 'Rechercher des réservations',
        'not_found'          => 'Aucune réservation trouvée',
        'not_found_in_trash' => 'Aucune réservation dans la corbeille',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_position'      => 23,
        'menu_icon'          => 'dashicons-tickets-alt',
        'supports'           => ['title'],
        'has_archive'        => false,
        'publicly_queryable' => false,
        'show_in_rest'       => false,
        'capability_type'    => 'post',
    ];

    register_post_type('rf_booking', $args);
}

// 2. Meta box for booking details
add_action('add_meta_boxes', 'recreafamily_add_booking_metabox');

function recreafamily_add_booking_metabox() {
    add_meta_box(
        'rf_booking_details',
        'Détails de la réservation',
        'recreafamily_render_booking_metabox',
        'rf_booking',
        'normal',
        'default'
    );
}

function recreafamily_render_booking_metabox($post) {
    wp_nonce_field('rf_save_booking_meta', 'rf_booking_meta_nonce');

    $session_id   = get_post_meta($post->ID, 'rf_booking_session_id', true);
    $parent_name  = get_post_meta($post->ID, 'rf_booking_parent_name', true);
    $parent_email = get_post_meta($post->ID, 'rf_booking_parent_email', true);
    $parent_phone = get_post_meta($post->ID, 'rf_booking_parent_phone', true);
    $child_name   = get_post_meta($post->ID, 'rf_booking_child_name', true);
    $child_age    = get_post_meta($post->ID, 'rf_booking_child_age', true);
    $message      = get_post_meta($post->ID, 'rf_booking_message', true);
    $status       = get_post_meta($post->ID, 'rf_booking_status', true) ?: 'pending';
    ?>

    <p>
        <label for="rf_booking_session_id"><strong>ID séance (rf_session)</strong></label><br>
        <input type="number" id="rf_booking_session_id" name="rf_booking_session_id" value="<?php echo esc_attr($session_id); ?>" style="width: 100%;">
    </p>

    <p>
        <label for="rf_booking_parent_name"><strong>Nom du parent</strong></label><br>
        <input type="text" id="rf_booking_parent_name" name="rf_booking_parent_name" value="<?php echo esc_attr($parent_name); ?>" style="width: 100%;">
    </p>

    <p>
        <label for="rf_booking_parent_email"><strong>Email du parent</strong></label><br>
        <input type="email" id="rf_booking_parent_email" name="rf_booking_parent_email" value="<?php echo esc_attr($parent_email); ?>" style="width: 100%;">
    </p>

    <p>
        <label for="rf_booking_parent_phone"><strong>Téléphone</strong></label><br>
        <input type="text" id="rf_booking_parent_phone" name="rf_booking_parent_phone" value="<?php echo esc_attr($parent_phone); ?>" style="width: 100%;">
    </p>

    <p>
        <label for="rf_booking_child_name"><strong>Prénom de l’enfant</strong></label><br>
        <input type="text" id="rf_booking_child_name" name="rf_booking_child_name" value="<?php echo esc_attr($child_name); ?>" style="width: 100%;">
    </p>

    <p>
        <label for="rf_booking_child_age"><strong>Âge de l’enfant</strong></label><br>
        <input type="number" id="rf_booking_child_age" name="rf_booking_child_age" value="<?php echo esc_attr($child_age); ?>" style="width: 100px;">
    </p>

    <p>
        <label for="rf_booking_message"><strong>Message du parent</strong></label><br>
        <textarea id="rf_booking_message" name="rf_booking_message" rows="4" style="width: 100%;"><?php echo esc_textarea($message); ?></textarea>
    </p>

    <p>
        <label for="rf_booking_status"><strong>Statut</strong></label><br>
        <select id="rf_booking_status" name="rf_booking_status">
            <option value="pending"   <?php selected($status, 'pending'); ?>>En attente</option>
            <option value="confirmed" <?php selected($status, 'confirmed'); ?>>Confirmée</option>
            <option value="cancelled" <?php selected($status, 'cancelled'); ?>>Annulée</option>
        </select>
    </p>

    <?php
}

// Save handler for booking details
add_action('save_post_rf_booking', 'recreafamily_save_booking_meta');

function recreafamily_save_booking_meta($post_id) {
    if (!isset($_POST['rf_booking_meta_nonce']) ||
        !wp_verify_nonce($_POST['rf_booking_meta_nonce'], 'rf_save_booking_meta')
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = [
        'rf_booking_session_id'   => 'intval',
        'rf_booking_parent_name'  => 'sanitize_text_field',
        'rf_booking_parent_email' => 'sanitize_email',
        'rf_booking_parent_phone' => 'sanitize_text_field',
        'rf_booking_child_name'   => 'sanitize_text_field',
        'rf_booking_child_age'    => 'intval',
        'rf_booking_message'      => 'wp_kses_post',
        'rf_booking_status'       => 'sanitize_text_field',
    ];

    foreach ($fields as $key => $sanitizer) {
        if (isset($_POST[$key])) {
            $value = $_POST[$key];
            if ($sanitizer === 'intval') {
                $value = intval($value);
            } elseif (is_callable($sanitizer)) {
                $value = call_user_func($sanitizer, $value);
            }
            update_post_meta($post_id, $key, $value);
        }
    }
}

// 3. Booking form shortcode
add_shortcode('recreafamily_booking_form', 'recreafamily_booking_form_shortcode');

function recreafamily_booking_form_shortcode() {
    // Handle form submit
    $output = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rf_booking_form_submitted'])) {
        $output .= recreafamily_handle_booking_form_submission();
    }

    // Determine session ID from GET (or POST after error)
    $session_id = 0;

    if (isset($_POST['rf_booking_session_id'])) {
        $session_id = intval($_POST['rf_booking_session_id']);
    } elseif (isset($_GET['session_id'])) {
        $session_id = intval($_GET['session_id']);
    }

    $session_label = '';
    if ($session_id) {
        $session_post = get_post($session_id);
        if ($session_post && $session_post->post_type === 'rf_session') {
            $date  = get_post_meta($session_id, 'rf_session_date', true);
            $start = get_post_meta($session_id, 'rf_session_start_time', true);
            $type  = get_post_meta($session_id, 'rf_session_type', true);

            $session_label = sprintf(
                '%s – %s à %s (ID %d)',
                esc_html($type),
                esc_html($date),
                esc_html($start),
                $session_id
            );
        }
    }

    ob_start();
    ?>

    <div class="rf-booking-form">
        <?php if ($session_label): ?>
            <div class="alert alert-info">
                Vous pré-réservez le créneau : <strong><?php echo $session_label; ?></strong>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                Aucun créneau n’a été sélectionné. Merci de choisir un créneau dans le planning avant de réserver.
            </div>
        <?php endif; ?>

        <form method="post" class="rf-booking-form-inner">
            <?php wp_nonce_field('rf_booking_form', 'rf_booking_form_nonce'); ?>
            <input type="hidden" name="rf_booking_form_submitted" value="1">
            <input type="hidden" name="rf_booking_session_id" value="<?php echo esc_attr($session_id); ?>">

            <div class="mb-3">
                <label for="rf_parent_name" class="form-label">Nom et prénom du parent *</label>
                <input type="text" class="form-control" id="rf_parent_name" name="rf_parent_name" required>
            </div>

            <div class="mb-3">
                <label for="rf_parent_email" class="form-label">Email *</label>
                <input type="email" class="form-control" id="rf_parent_email" name="rf_parent_email" required>
            </div>

            <div class="mb-3">
                <label for="rf_parent_phone" class="form-label">Téléphone *</label>
                <input type="text" class="form-control" id="rf_parent_phone" name="rf_parent_phone" required>
            </div>

            <div class="mb-3">
                <label for="rf_child_name" class="form-label">Prénom de l’enfant *</label>
                <input type="text" class="form-control" id="rf_child_name" name="rf_child_name" required>
            </div>

            <div class="mb-3">
                <label for="rf_child_age" class="form-label">Âge de l’enfant *</label>
                <input type="number" class="form-control" id="rf_child_age" name="rf_child_age" required min="0" max="18">
            </div>

            <div class="mb-3">
                <label for="rf_message" class="form-label">Message (facultatif)</label>
                <textarea class="form-control" id="rf_message" name="rf_message" rows="4"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Envoyer ma demande de pré-réservation
            </button>
        </form>
    </div>

    <?php
    return $output . ob_get_clean();
}

// Form submission handler
function recreafamily_handle_booking_form_submission() {
    if (
        !isset($_POST['rf_booking_form_nonce']) ||
        !wp_verify_nonce($_POST['rf_booking_form_nonce'], 'rf_booking_form')
    ) {
        return '<div class="alert alert-danger">Erreur de sécurité. Merci de réessayer.</div>';
    }

    $session_id   = isset($_POST['rf_booking_session_id']) ? intval($_POST['rf_booking_session_id']) : 0;
    $parent_name  = isset($_POST['rf_parent_name']) ? sanitize_text_field($_POST['rf_parent_name']) : '';
    $parent_email = isset($_POST['rf_parent_email']) ? sanitize_email($_POST['rf_parent_email']) : '';
    $parent_phone = isset($_POST['rf_parent_phone']) ? sanitize_text_field($_POST['rf_parent_phone']) : '';
    $child_name   = isset($_POST['rf_child_name']) ? sanitize_text_field($_POST['rf_child_name']) : '';
    $child_age    = isset($_POST['rf_child_age']) ? intval($_POST['rf_child_age']) : 0;
    $message      = isset($_POST['rf_message']) ? wp_kses_post($_POST['rf_message']) : '';

    if (!$parent_name || !$parent_phone || !$child_name || !$child_age || !$session_id) {

//if (!$parent_name || !$parent_email || !$parent_phone || !$child_name || !$child_age || !$session_id) {
        return '<div class="alert alert-danger">Merci de remplir tous les champs obligatoires.</div>';
    }

    // 🔹 NEW: verify the session exists and check capacity/status
    $session_post = get_post($session_id);
    if (!$session_post || $session_post->post_type !== 'rf_session') {
        return '<div class="alert alert-danger">Ce créneau n’existe plus. Merci de choisir un autre créneau.</div>';
    }

    $status_raw   = get_post_meta($session_id, 'rf_session_status', true);
    $capacity_raw = get_post_meta($session_id, 'rf_session_capacity', true);

    $status   = $status_raw ? $status_raw : 'open';
    $capacity = ($capacity_raw === '' || $capacity_raw === null) ? null : intval($capacity_raw);

    // If capacity is defined and empty, or status is already "full" → block
    if ($status === 'full' || ($capacity !== null && $capacity <= 0)) {
        return '<div class="alert alert-warning">Ce créneau est complet. Merci de choisir un autre créneau ou de nous contacter.</div>';
    }

    // Create booking post
    $booking_title = sprintf(
        'Réservation %s – %s (séance %d)',
        $parent_name,
        $child_name,
        $session_id
    );

    $booking_id = wp_insert_post([
        'post_type'   => 'rf_booking',
        'post_status' => 'publish',
        'post_title'  => $booking_title,
    ]);

    if (is_wp_error($booking_id) || !$booking_id) {
        return '<div class="alert alert-danger">Une erreur est survenue. Merci de réessayer plus tard.</div>';
    }

    // Save meta
    update_post_meta($booking_id, 'rf_booking_session_id', $session_id);
    update_post_meta($booking_id, 'rf_booking_parent_name', $parent_name);
    update_post_meta($booking_id, 'rf_booking_parent_email', $parent_email);
    update_post_meta($booking_id, 'rf_booking_parent_phone', $parent_phone);
    update_post_meta($booking_id, 'rf_booking_child_name', $child_name);
    update_post_meta($booking_id, 'rf_booking_child_age', $child_age);
    update_post_meta($booking_id, 'rf_booking_message', $message);
    update_post_meta($booking_id, 'rf_booking_status', 'pending');

    // 🔹 NEW: decrease session capacity and update status if needed
    recreafamily_adjust_session_capacity($session_id, -1);

    // (Optional later: email admin & parent)

    return '<div class="alert alert-success">Merci ! Votre demande de pré-réservation a été envoyée. Nous vous contacterons pour confirmer.</div>';
}


// Columns for rf_booking list
add_filter('manage_rf_booking_posts_columns', function($columns) {
    $columns['rf_booking_session'] = 'Séance';
    $columns['rf_booking_parent']  = 'Parent';
    $columns['rf_booking_status']  = 'Statut';
    return $columns;
});

add_action('manage_rf_booking_posts_custom_column', function($column, $post_id) {
    if ($column === 'rf_booking_session') {
        $session_id = get_post_meta($post_id, 'rf_booking_session_id', true);
        if ($session_id) {
            echo 'ID ' . intval($session_id);
        } else {
            echo '—';
        }
    }

    if ($column === 'rf_booking_parent') {
        $parent = get_post_meta($post_id, 'rf_booking_parent_name', true);
        echo $parent ? esc_html($parent) : '—';
    }

    if ($column === 'rf_booking_status') {
        $status = get_post_meta($post_id, 'rf_booking_status', true) ?: 'pending';
        if ($status === 'pending')   echo 'En attente';
        if ($status === 'confirmed') echo 'Confirmée';
        if ($status === 'cancelled') echo 'Annulée';
    }
}, 10, 2);

/**
 * Adjust session capacity and update status if needed.
 *
 * @param int $session_id
 * @param int $delta (negative to decrease capacity, positive to increase)
 */
function recreafamily_adjust_session_capacity($session_id, $delta = -1) {
    $session_id = intval($session_id);
    if (!$session_id) {
        return;
    }

    // Make sure this is really a session
    $session_post = get_post($session_id);
    if (!$session_post || $session_post->post_type !== 'rf_session') {
        return;
    }

    $raw_capacity = get_post_meta($session_id, 'rf_session_capacity', true);

    // If no capacity is defined, we treat it as "unlimited" for now.
    if ($raw_capacity === '' || $raw_capacity === null) {
        return;
    }

    $capacity     = intval($raw_capacity);
    $delta        = intval($delta);
    $new_capacity = $capacity + $delta;

    if ($new_capacity < 0) {
        $new_capacity = 0;
    }

    update_post_meta($session_id, 'rf_session_capacity', $new_capacity);

    // Update status based on remaining capacity
    if ($new_capacity <= 0) {
        update_post_meta($session_id, 'rf_session_status', 'full');
    } else {
        // If capacity is > 0 and status was "full", reopen it
        $status = get_post_meta($session_id, 'rf_session_status', true);
        if ($status !== 'open') {
            update_post_meta($session_id, 'rf_session_status', 'open');
        }
    }
}


