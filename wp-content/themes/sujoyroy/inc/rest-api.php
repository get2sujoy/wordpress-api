<?php

add_action('rest_api_init', function () {

    // Fetch all posts
    register_rest_route('custom/v1', '/posts', [
        'methods'  => 'GET',
        'callback' => 'sj_get_posts',
        'permission_callback' => '__return_true',
        'args' => [
            'page' => [
                'default' => 1,
                'sanitize_callback' => 'absint',
            ],
            'per_page' => [
                'default' => 10,
                'sanitize_callback' => 'absint',
            ],
        ],
    ]);

    // Fetch single post by ID
    register_rest_route('custom/v1', '/post/(?P<id>\d+)', [
        'methods'  => 'GET',
        'callback' => 'sj_get_post_details',
        'permission_callback' => '__return_true',
    ]);

    // Fetch single post by slug
    register_rest_route('custom/v1', '/post/slug/(?P<slug>[a-zA-Z0-9-]+)', [
        'methods'  => 'GET',
        'callback' => 'sj_get_post_by_slug',
        'permission_callback' => '__return_true',
    ]);

});


// Fetch all posts
function sj_get_posts(WP_REST_Request $request) {

    $page = max(1, (int) $request->get_param('page'));
    $per_page = min(50, max(1, (int) $request->get_param('per_page')));

    $query = new WP_Query([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    $posts = [];

    foreach ($query->posts as $post) {
        $posts[] = sj_format_post($post);
    }

    return rest_ensure_response([
        'success' => true,
        'data' => $posts,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $per_page,
            'total_posts' => (int) $query->found_posts,
            'total_pages' => (int) $query->max_num_pages,
        ],
    ]);
}


// Fetch post by ID
function sj_get_post_details(WP_REST_Request $request) {

    $post_id = absint($request->get_param('id'));
    $post = get_post($post_id);

    if (!$post || $post->post_type !== 'post' || $post->post_status !== 'publish') {
        return new WP_Error(
            'post_not_found',
            'Post not found.',
            ['status' => 404]
        );
    }

    return rest_ensure_response([
        'success' => true,
        'data' => sj_format_post($post, true),
    ]);
}


// Fetch post by slug
function sj_get_post_by_slug(WP_REST_Request $request) {

    $slug = sanitize_title($request->get_param('slug'));

    $post = get_page_by_path($slug, OBJECT, 'post');

    if (!$post || $post->post_status !== 'publish') {
        return new WP_Error(
            'post_not_found',
            'Post not found.',
            ['status' => 404]
        );
    }

    return rest_ensure_response([
        'success' => true,
        'data' => sj_format_post($post, true),
    ]);
}


// Common post response formatter
function sj_format_post($post, $details = false) {
    $post_id = $post->ID;
    $data = [
        'id' => $post_id,
        'title' => get_the_title($post_id),
        'slug' => $post->post_name,
        'excerpt' => get_the_excerpt($post_id),
        'date' => get_the_date('Y-m-d H:i:s', $post_id),
        'featured_image' => get_the_post_thumbnail_url($post_id, 'full') ?: null,
        'author' => get_the_author_meta('display_name', $post->post_author),
        'categories' => wp_get_post_categories($post_id, [
            'fields' => 'names',
        ]),
        'link' => get_permalink($post_id),
    ];

    if ($details) {
        $data['content'] = apply_filters('the_content', $post->post_content);
    }

    return $data;
}


