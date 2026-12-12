<?php
/**
 * Plugin Name: Raa Cloudflare Market Routing
 * Description: Routes the root homepage by Cloudflare country metadata while respecting the visitor's saved market choice.
 * Version: 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Convert a Cloudflare ISO country code to one of the site's existing markets.
 */
function raan_cloudflare_market_for_country( $country_code ) {
    $country_code = strtoupper( preg_replace( '/[^A-Z]/i', '', (string) $country_code ) );
    if ( 'US' === $country_code ) return 'us';

    // African countries and commonly separately geolocated African territories.
    $africa_country_codes = array(
        'DZ', 'AO', 'BJ', 'BW', 'BF', 'BI', 'CV', 'CM', 'CF', 'TD',
        'KM', 'CG', 'CD', 'CI', 'DJ', 'EG', 'GQ', 'ER', 'SZ', 'ET',
        'GA', 'GM', 'GH', 'GN', 'GW', 'KE', 'LS', 'LR', 'LY', 'MG',
        'MW', 'ML', 'MR', 'MU', 'MA', 'MZ', 'NA', 'NE', 'NG', 'RW',
        'ST', 'SN', 'SC', 'SL', 'SO', 'ZA', 'SS', 'SD', 'TZ', 'TG',
        'TN', 'UG', 'ZM', 'ZW', 'EH', 'RE', 'SH', 'YT',
    );
    return in_array( $country_code, $africa_country_codes, true ) ? 'africa' : 'international';
}

/**
 * Resolve market preference. Only values written by the existing selector are accepted.
 */
function raan_cloudflare_resolve_market() {
    $valid_markets = array( 'africa', 'us', 'international' );

    if ( isset( $_COOKIE['raan_market'] ) ) {
        $cookie_market = sanitize_key( wp_unslash( $_COOKIE['raan_market'] ) );
        if ( in_array( $cookie_market, $valid_markets, true ) ) {
            return $cookie_market;
        }
    }

    $country_code = isset( $_SERVER['HTTP_CF_IPCOUNTRY'] )
        ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_IPCOUNTRY'] ) )
        : '';

    return raan_cloudflare_market_for_country( $country_code );
}

/**
 * Redirect only the public root homepage. Market pages and all other WordPress
 * endpoints remain under their existing routing and template logic.
 */
function raan_cloudflare_route_root_homepage() {
    if (
        is_admin()
        || wp_doing_ajax()
        || wp_doing_cron()
        || ( defined( 'REST_REQUEST' ) && REST_REQUEST )
        || ( defined( 'WP_CLI' ) && WP_CLI )
        || is_preview()
    ) {
        return;
    }

    $method = strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : 'GET' );
    if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) ) {
        return;
    }

    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
    $request_path = wp_parse_url( $request_uri, PHP_URL_PATH );

    if ( ! is_string( $request_path ) || '/' !== $request_path ) {
        return;
    }

    $market_paths = array(
        'africa'        => '/africa/',
        'us'            => '/us/',
        'international' => '/international/',
    );

    $market = raan_cloudflare_resolve_market();
    if ( ! isset( $market_paths[ $market ] ) ) {
        $market = 'international';
    }

    // WordPress is currently configured with an HTTP home URL; force HTTPS here.
    $destination = set_url_scheme( home_url( $market_paths[ $market ] ), 'https' );

    // Preserve campaign and attribution query parameters on the market homepage.
    $query_string = wp_parse_url( $request_uri, PHP_URL_QUERY );
    if ( is_string( $query_string ) && '' !== $query_string ) {
        $query_args = array();
        parse_str( $query_string, $query_args );
        if ( is_array( $query_args ) && ! empty( $query_args ) ) {
            $destination = add_query_arg( $query_args, $destination );
        }
    }

    // Root redirects vary by cookie and country; do not let shared caches reuse them.
    nocache_headers();
    header( 'Vary: Cookie, CF-IPCountry', false );

    wp_safe_redirect( $destination, 302, 'RaaDuns Cloudflare Market Router' );
    exit;
}
add_action( 'template_redirect', 'raan_cloudflare_route_root_homepage', 0 );

/**
 * Permanently redirect the former Africa market path to its new canonical path.
 * The remainder of the path and query string are preserved.
 */
function raan_redirect_legacy_nigeria_market_path() {
    if ( is_admin() || wp_doing_ajax() || wp_doing_cron()
        || ( defined( 'REST_REQUEST' ) && REST_REQUEST )
        || ( defined( 'WP_CLI' ) && WP_CLI ) ) return;

    $method = strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' );
    if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) ) return;

    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
    $request_path = wp_parse_url( $request_uri, PHP_URL_PATH );
    if ( ! is_string( $request_path ) || ! preg_match( '#^/nigeria(?:/|$)#', $request_path ) ) return;

    $new_path = preg_replace( '#^/nigeria(?=/|$)#', '/africa', $request_path );
    if ( '/africa' === $new_path ) $new_path = '/africa/';

    $destination = set_url_scheme( home_url( $new_path ), 'https' );
    $query_string = wp_parse_url( $request_uri, PHP_URL_QUERY );
    if ( is_string( $query_string ) && '' !== $query_string ) {
        $query_args = array();
        parse_str( $query_string, $query_args );
        if ( is_array( $query_args ) && ! empty( $query_args ) ) $destination = add_query_arg( $query_args, $destination );
    }
    wp_safe_redirect( $destination, 301, 'RaaDuns Africa URL Migration' );
    exit;
}
add_action( 'template_redirect', 'raan_redirect_legacy_nigeria_market_path', 1 );
