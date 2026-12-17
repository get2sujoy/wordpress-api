<?php
add_action('after_switch_theme', 'sj_create_event_tables');

function sj_create_event_tables() {
    global $wpdb;

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $charset_collate = $wpdb->get_charset_collate();
    
    $customer_table = $wpdb->prefix . 'customer';
    $category_table = $wpdb->prefix . 'event_category';
    $event_table = $wpdb->prefix . 'event_post';

    $sql_customer = "CREATE TABLE $customer_table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(30) DEFAULT NULL,
        status TINYINT(1) DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY email (email)
    ) $charset_collate;";

    $sql_category = "CREATE TABLE $category_table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL,
        description TEXT DEFAULT NULL,
        status TINYINT(1) DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY slug (slug)
    ) $charset_collate;";

    $sql_event = "CREATE TABLE $event_table (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        customer_id BIGINT UNSIGNED NOT NULL,
        event_category_id BIGINT UNSIGNED NOT NULL,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL,
        description LONGTEXT DEFAULT NULL,
        featured_image VARCHAR(500) DEFAULT NULL,
        event_date DATETIME DEFAULT NULL,
        status VARCHAR(30) DEFAULT 'published',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY customer_id (customer_id),
        KEY event_category_id (event_category_id),
        UNIQUE KEY slug (slug)
    ) $charset_collate;";

    dbDelta($sql_customer);
    dbDelta($sql_category);
    dbDelta($sql_event);
}



add_action('rest_api_init', function () {

    register_rest_route('custom/v1', '/events', [
        'methods' => 'GET',
        'callback' => 'sj_get_events',
        'permission_callback' => '__return_true',
    ]);

    register_rest_route('custom/v1', '/event/(?P<id>\d+)', [
        'methods' => 'GET',
        'callback' => 'sj_get_event_details',
        'permission_callback' => '__return_true',
    ]);

    register_rest_route('custom/v1', '/categories', [
        'methods' => 'GET',
        'callback' => 'sj_get_event_categories',
        'permission_callback' => '__return_true',
    ]);

    register_rest_route('custom/v1', '/category/(?P<id>\d+)/events', [
        'methods' => 'GET',
        'callback' => 'sj_get_category_events',
        'permission_callback' => '__return_true',
    ]);

});



function sj_get_events(WP_REST_Request $request) {

    global $wpdb;

    $event_table = $wpdb->prefix . 'event_post';
    $category_table = $wpdb->prefix . 'event_category';
    $customer_table = $wpdb->prefix . 'customer';

    $results = $wpdb->get_results(
        "SELECT
            e.*,
            c.name AS category_name,
            cu.name AS customer_name,
            cu.email AS customer_email
        FROM $event_table e
        LEFT JOIN $category_table c
            ON e.event_category_id = c.id
        LEFT JOIN $customer_table cu
            ON e.customer_id = cu.id
        WHERE e.status = 'published'
        ORDER BY e.id DESC",
        ARRAY_A
    );

    return rest_ensure_response([
        'success' => true,
        'data' => $results,
    ]);
}



function sj_get_event_details(WP_REST_Request $request) {

    global $wpdb;

    $event_id = absint($request->get_param('id'));

    $event_table = $wpdb->prefix . 'event_post';
    $category_table = $wpdb->prefix . 'event_category';
    $customer_table = $wpdb->prefix . 'customer';

    $event = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT
                e.*,
                c.name AS category_name,
                c.slug AS category_slug,
                cu.name AS customer_name,
                cu.email AS customer_email,
                cu.phone AS customer_phone
            FROM $event_table e
            LEFT JOIN $category_table c
                ON e.event_category_id = c.id
            LEFT JOIN $customer_table cu
                ON e.customer_id = cu.id
            WHERE e.id = %d
            AND e.status = 'published'",
            $event_id
        ),
        ARRAY_A
    );

    if (!$event) {
        return new WP_Error(
            'event_not_found',
            'Event not found.',
            ['status' => 404]
        );
    }

    return rest_ensure_response([
        'success' => true,
        'data' => $event,
    ]);
}



function sj_get_event_categories() {

    global $wpdb;

    $table = $wpdb->prefix . 'event_category';

    $categories = $wpdb->get_results(
        "SELECT * FROM $table WHERE status = 1 ORDER BY name ASC",
        ARRAY_A
    );

    return rest_ensure_response([
        'success' => true,
        'data' => $categories,
    ]);
}




function sj_get_category_events(WP_REST_Request $request) {

    global $wpdb;

    $category_id = absint($request->get_param('id'));

    $event_table = $wpdb->prefix . 'event_post';
    $category_table = $wpdb->prefix . 'event_category';

    $events = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT
                e.*,
                c.name AS category_name
            FROM $event_table e
            INNER JOIN $category_table c
                ON e.event_category_id = c.id
            WHERE e.event_category_id = %d
            AND e.status = 'published'
            AND c.status = 1
            ORDER BY e.id DESC",
            $category_id
        ),
        ARRAY_A
    );

    return rest_ensure_response([
        'success' => true,
        'data' => $events,
    ]);
}


