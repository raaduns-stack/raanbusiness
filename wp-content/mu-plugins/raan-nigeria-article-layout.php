<?php
/**
 * Nigeria editorial article view.
 * Routes only Nigeria child pages that have a matching published WordPress post
 * (same title), keeping service, About, Insights and other market pages untouched.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function raan_is_nigeria_article_copy( $page_id = 0 ) {
    $page_id = $page_id ? (int) $page_id : (int) get_queried_object_id();
    if ( ! $page_id || 'page' !== get_post_type( $page_id ) || 1689 !== (int) wp_get_post_parent_id( $page_id ) ) {
        return false;
    }
    $title = get_the_title( $page_id );
    if ( ! $title ) return false;
    $source = get_posts( [
        'post_type'              => 'post',
        'post_status'            => 'publish',
        'title'                  => $title,
        'posts_per_page'         => 1,
        'fields'                 => 'ids',
        'no_found_rows'          => true,
        'ignore_sticky_posts'    => true,
        'suppress_filters'       => true,
    ] );
    return ! empty( $source );
}

add_filter( 'body_class', function ( $classes ) {
    if ( is_page() && raan_is_nigeria_article_copy() ) $classes[] = 'raan-nigeria-article-page';
    return $classes;
} );

add_filter( 'template_include', function ( $template ) {
    if ( ! is_page() || ! raan_is_nigeria_article_copy() ) return $template;
    $custom = __DIR__ . '/templates/raan-nigeria-article.php';
    return is_readable( $custom ) ? $custom : $template;
}, 99 );
