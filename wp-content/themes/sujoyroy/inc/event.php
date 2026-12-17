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



add_action('rest_api_init', function () {

    register_rest_route('custom/v1', '/customer/register', [
        'methods' => 'POST',
        'callback' => 'sjr_customer_register',
        'permission_callback' => '__return_true',
    ]);

});

function sjr_customer_register(WP_REST_Request $request) {

    global $wpdb;

    $table = $wpdb->prefix . 'sjr_customer';

    $name = sanitize_text_field($request->get_param('name'));
    $email = sanitize_email($request->get_param('email'));
    $phone = sanitize_text_field($request->get_param('phone'));
    $password = $request->get_param('password');

    if (!$name || !$email || !$password) {
        return new WP_Error(
            'missing_fields',
            'Name, email and password are required.',
            ['status' => 400]
        );
    }

    if (!is_email($email)) {
        return new WP_Error(
            'invalid_email',
            'Please provide a valid email address.',
            ['status' => 400]
        );
    }

    if (!is_string($password) || strlen($password) < 12) {
        return new WP_Error(
            'weak_password',
            'Password must contain at least 12 characters.',
            ['status' => 400]
        );
    }

    $exists = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT id FROM $table WHERE email = %s LIMIT 1",
            $email
        )
    );

    if ($exists) {
        return new WP_Error(
            'email_exists',
            'This email is already registered.',
            ['status' => 409]
        );
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $inserted = $wpdb->insert(
        $table,
        [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password_hash,
            'status' => 1,
            'created_at' => current_time('mysql'),
            'updated_at' => current_time('mysql'),
        ],
        ['%s', '%s', '%s', '%s', '%d', '%s', '%s']
    );

    if (!$inserted) {
        return new WP_Error(
            'registration_failed',
            'Unable to register customer.',
            ['status' => 500]
        );
    }

    return rest_ensure_response([
        'success' => true,
        'message' => 'Customer registered successfully.',
        'data' => [
            'id' => $wpdb->insert_id,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
        ],
    ]);
}



add_action('rest_api_init', function () {

    register_rest_route('custom/v1', '/customer/login', [
        'methods' => 'POST',
        'callback' => 'sjr_customer_login',
        'permission_callback' => '__return_true',
    ]);

});

function sjr_customer_login(WP_REST_Request $request) {

    global $wpdb;

    $table = $wpdb->prefix . 'sjr_customer';

    // Require HTTPS
    if (!is_ssl()) {
        return new WP_Error(
            'https_required',
            'HTTPS is required for login.',
            ['status' => 403]
        );
    }

    // Basic authentication header
    $auth_header = $request->get_header('authorization');

    if (!$auth_header && isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $auth_header = $_SERVER['HTTP_AUTHORIZATION'];
    }

    if (!$auth_header && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $auth_header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    }

    if (!$auth_header || stripos($auth_header, 'Basic ') !== 0) {
        return new WP_Error(
            'missing_credentials',
            'Basic authentication credentials required.',
            ['status' => 401]
        );
    }

    $encoded = trim(substr($auth_header, 6));

    $decoded = base64_decode($encoded, true);

    if ($decoded === false || strpos($decoded, ':') === false) {
        return new WP_Error(
            'invalid_credentials',
            'Invalid authentication credentials.',
            ['status' => 401]
        );
    }

    list($email, $password) = explode(':', $decoded, 2);

    $email = sanitize_email($email);

    if (!is_email($email) || $password === '') {
        return new WP_Error(
            'invalid_credentials',
            'Invalid email or password.',
            ['status' => 401]
        );
    }

    // Find customer
    $customer = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM $table WHERE email = %s LIMIT 1",
            $email
        )
    );

    // Verify credentials
    if (
        !$customer ||
        !password_verify($password, $customer->password)
    ) {
        return new WP_Error(
            'login_failed',
            'Invalid email or password.',
            ['status' => 401]
        );
    }

    if ((int) $customer->status !== 1) {
        return new WP_Error(
            'account_inactive',
            'Your account is inactive.',
            ['status' => 403]
        );
    }

    // Generate secure access token
    $token = bin2hex(random_bytes(32));

    // Store only token hash
    $token_hash = hash('sha256', $token);

    // Token expires in 7 days
    $expires_at = gmdate('Y-m-d H:i:s', time() + (7 * DAY_IN_SECONDS));

    $updated = $wpdb->update(
        $table,
        [
            'token_hash' => $token_hash,
            'token_expires_at' => $expires_at,
            'last_login' => current_time('mysql'),
            'updated_at' => current_time('mysql'),
        ],
        ['id' => $customer->id],
        ['%s', '%s', '%s', '%s'],
        ['%d']
    );

    if ($updated === false) {
        return new WP_Error(
            'login_error',
            'Unable to complete login.',
            ['status' => 500]
        );
    }

    return rest_ensure_response([
        'success' => true,
        'message' => 'Login successful.',
        'data' => [
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expires_at,
            'customer' => [
                'id' => (int) $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
            ],
        ],
    ]);
}



function sjr_get_authenticated_customer(WP_REST_Request $request) {

    global $wpdb;

    $table = $wpdb->prefix . 'sjr_customer';

    $auth_header = $request->get_header('authorization');

    if (!$auth_header && isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $auth_header = $_SERVER['HTTP_AUTHORIZATION'];
    }

    if (!$auth_header && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $auth_header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    }

    if (
        !$auth_header ||
        !preg_match('/^Bearer\s+([a-f0-9]{64})$/i', trim($auth_header), $matches)
    ) {
        return new WP_Error(
            'unauthorized',
            'Valid Bearer token required.',
            ['status' => 401]
        );
    }

    $token_hash = hash('sha256', $matches[1]);

    $customer = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id, name, email, phone, status
             FROM $table
             WHERE token_hash = %s
             AND token_expires_at > UTC_TIMESTAMP()
             AND status = 1
             LIMIT 1",
            $token_hash
        )
    );

    if (!$customer) {
        return new WP_Error(
            'invalid_token',
            'Invalid or expired access token.',
            ['status' => 401]
        );
    }

    return $customer;
}


add_action('rest_api_init', function () {

    register_rest_route('custom/v1', '/customer/profile', [
        'methods' => 'GET',
        'callback' => 'sjr_get_customer_profile',
        'permission_callback' => '__return_true',
    ]);

});

function sjr_get_customer_profile(WP_REST_Request $request) {

    $customer = sjr_get_authenticated_customer($request);

    if (is_wp_error($customer)) {
        return $customer;
    }

    return rest_ensure_response([
        'success' => true,
        'data' => [
            'id' => (int) $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
        ],
    ]);
}


add_action('rest_api_init', function () {

    register_rest_route('custom/v1', '/customer/profile', [
        'methods' => 'PUT',
        'callback' => 'sjr_update_customer_profile',
        'permission_callback' => '__return_true',
    ]);

});

function sjr_update_customer_profile(WP_REST_Request $request) {

    global $wpdb;

    $customer = sjr_get_authenticated_customer($request);

    if (is_wp_error($customer)) {
        return $customer;
    }

    $table = $wpdb->prefix . 'sjr_customer';

    $name = sanitize_text_field($request->get_param('name'));
    $phone = sanitize_text_field($request->get_param('phone'));

    if (!$name) {
        return new WP_Error(
            'invalid_name',
            'Customer name is required.',
            ['status' => 400]
        );
    }

    $updated = $wpdb->update(
        $table,
        [
            'name' => $name,
            'phone' => $phone,
            'updated_at' => current_time('mysql'),
        ],
        ['id' => $customer->id],
        ['%s', '%s', '%s'],
        ['%d']
    );

    if ($updated === false) {
        return new WP_Error(
            'update_failed',
            'Unable to update profile.',
            ['status' => 500]
        );
    }

    return rest_ensure_response([
        'success' => true,
        'message' => 'Profile updated successfully.',
        'data' => [
            'id' => (int) $customer->id,
            'name' => $name,
            'email' => $customer->email,
            'phone' => $phone,
        ],
    ]);
}



add_action('rest_api_init', function () {

    register_rest_route('custom/v1', '/customer/logout', [
        'methods' => 'POST',
        'callback' => 'sjr_customer_logout',
        'permission_callback' => '__return_true',
    ]);

});

function sjr_customer_logout(WP_REST_Request $request) {

    global $wpdb;

    $customer = sjr_get_authenticated_customer($request);

    if (is_wp_error($customer)) {
        return $customer;
    }

    $table = $wpdb->prefix . 'sjr_customer';

    $result = $wpdb->update(
        $table,
        [
            'token_hash' => null,
            'token_expires_at' => null,
        ],
        ['id' => $customer->id],
        ['%s', '%s'],
        ['%d']
    );

    if ($result === false) {
        return new WP_Error(
            'logout_failed',
            'Unable to logout.',
            ['status' => 500]
        );
    }

    return rest_ensure_response([
        'success' => true,
        'message' => 'Logged out successfully.',
    ]);
}

