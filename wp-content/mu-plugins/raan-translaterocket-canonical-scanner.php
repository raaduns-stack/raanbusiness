<?php
/**
 * Plugin Name: RaaDuns TranslateRocket Canonical Scanner
 * Description: Scans only approved Africa and International discovery URLs for TranslateRocket source strings.
 * Version: 1.0.0
 * Author: RaaDuns Software Solutions
 */

defined( 'ABSPATH' ) || exit;

final class Raan_TranslateRocket_Canonical_Scanner {
	const QUEUE_OPTION = 'raan_trrocket_scan_queue';
	const LOG_OPTION   = 'raan_trrocket_scan_log';
	const CRON_HOOK    = 'raan_trrocket_process_scan_queue';
	const MARKETS      = array( 'africa', 'international' );
	const GLOBAL_TYPES = array( 'elementor_library', 'wp_template', 'wp_template_part', 'wp_block' );

	public static function boot() {
		add_action( 'save_post', array( __CLASS__, 'on_save_post' ), 99, 3 );
		add_action( 'set_object_terms', array( __CLASS__, 'on_set_terms' ), 99, 6 );
		add_action( 'wp_update_nav_menu', array( __CLASS__, 'on_menu_updated' ), 99, 1 );
		add_action( self::CRON_HOOK, array( __CLASS__, 'process_queue' ) );

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			WP_CLI::add_command( 'raan-translations scan', array( __CLASS__, 'cli_scan' ) );
		}
	}

	public static function on_save_post( $post_id, $post, $update ) {
		if ( ! $post instanceof WP_Post || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( in_array( $post->post_type, self::GLOBAL_TYPES, true ) ) {
			self::enqueue_all();
			return;
		}
		if ( in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
			self::enqueue_id( (int) $post_id );
		}
	}

	public static function on_set_terms( $object_id, $terms, $tt_ids, $taxonomy, $append, $old_tt_ids ) {
		if ( 'raan_market' !== $taxonomy ) {
			return;
		}
		$post = get_post( (int) $object_id );
		if ( $post instanceof WP_Post && in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
			self::enqueue_id( (int) $object_id );
		}
	}

	public static function on_menu_updated( $menu_id ) {
		self::enqueue_all();
	}

	private static function canonical_ids( $market = 'all' ) {
		if ( ! function_exists( 'raan_discovery_get_ids' ) ) {
			return new WP_Error( 'raan_discovery_missing', 'Raa Discovery Platform is not loaded.' );
		}
		$markets = ( 'all' === $market ) ? self::MARKETS : array( $market );
		if ( ! in_array( $market, array_merge( array( 'all' ), self::MARKETS ), true ) ) {
			return new WP_Error( 'invalid_market', 'Only Africa and International are in the approved translation scope.' );
		}
		$ids = array();
		foreach ( $markets as $one_market ) {
			foreach ( array( 'pages', 'articles' ) as $kind ) {
				$ids = array_merge( $ids, raan_discovery_get_ids( $one_market, $kind ) );
			}
		}
		return array_values( array_unique( array_map( 'intval', $ids ) ) );
	}

	private static function enqueue_id( $post_id ) {
		if ( ! function_exists( 'raan_discovery_is_indexable' ) || ! raan_discovery_is_indexable( $post_id ) ) {
			return;
		}
		if ( ! in_array( raan_discovery_post_market( $post_id ), self::MARKETS, true ) ) {
			return;
		}
		$queue = get_option( self::QUEUE_OPTION, array() );
		$queue = is_array( $queue ) ? array_values( array_unique( array_map( 'intval', $queue ) ) ) : array();
		$post_id = (int) $post_id;
		if ( ! in_array( $post_id, $queue, true ) ) {
			$queue[] = $post_id;
			update_option( self::QUEUE_OPTION, $queue, false );
		}
		self::schedule_queue();
	}

	private static function enqueue_all() {
		$ids = self::canonical_ids( 'all' );
		if ( is_wp_error( $ids ) || empty( $ids ) ) {
			return;
		}
		$queue = get_option( self::QUEUE_OPTION, array() );
		$queue = is_array( $queue ) ? array_values( array_unique( array_map( 'intval', $queue ) ) ) : array();
		$queue = array_values( array_unique( array_merge( $queue, $ids ) ) );
		update_option( self::QUEUE_OPTION, $queue, false );
		self::schedule_queue();
	}

	private static function schedule_queue() {
		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_single_event( time() + 20, self::CRON_HOOK );
		}
	}

	public static function process_queue() {
		$queue = get_option( self::QUEUE_OPTION, array() );
		$queue = is_array( $queue ) ? array_values( array_unique( array_map( 'intval', $queue ) ) ) : array();
		if ( empty( $queue ) ) {
			return;
		}
		$post_id = (int) array_shift( $queue );
		update_option( self::QUEUE_OPTION, $queue, false );
		$result = self::scan_id( $post_id );
		self::append_log( array(
			'time'    => gmdate( 'c' ),
			'post_id' => $post_id,
			'status'  => isset( $result['status'] ) ? (int) $result['status'] : 0,
			'ok'      => ! empty( $result['ok'] ),
			'reason'  => isset( $result['reason'] ) ? sanitize_text_field( $result['reason'] ) : '',
		) );
		if ( ! empty( $queue ) ) {
			wp_schedule_single_event( time() + 15, self::CRON_HOOK );
		}
	}

	private static function scan_id( $post_id ) {
		if ( ! class_exists( 'TranslateRocket\\Frontend\\GuestScan' ) ) {
			return array( 'ok' => false, 'reason' => 'TranslateRocket GuestScan is unavailable.' );
		}
		if ( ! function_exists( 'raan_discovery_is_indexable' ) || ! raan_discovery_is_indexable( $post_id ) ) {
			return array( 'ok' => false, 'reason' => 'Page is no longer in the canonical public inventory.' );
		}
		$market = raan_discovery_post_market( $post_id );
		if ( ! in_array( $market, self::MARKETS, true ) ) {
			return array( 'ok' => false, 'reason' => 'Market is outside the approved scan scope.' );
		}
		$url = function_exists( 'raan_discovery_canonical_url' ) ? raan_discovery_canonical_url( $post_id ) : get_permalink( $post_id );
		if ( ! is_string( $url ) || '' === $url ) {
			return array( 'ok' => false, 'reason' => 'Canonical URL is unavailable.' );
		}
		$signed_urls = self::signed_guest_urls( array( $url ) );
		if ( empty( $signed_urls[0] ) ) {
			return array( 'ok' => false, 'reason' => 'Could not create the scoped guest-scan URL.' );
		}
		$response = wp_remote_get(
			$signed_urls[0],
			array(
				'timeout'            => 25,
				'redirection'        => 3,
				'sslverify'          => true,
				'reject_unsafe_urls' => true,
				'headers'            => array( 'Cache-Control' => 'no-cache, no-store' ),
				'user-agent'         => 'RaaDuns-Canonical-Translation-Scanner/1.0',
			)
		);
		if ( is_wp_error( $response ) ) {
			return array( 'ok' => false, 'reason' => $response->get_error_message() );
		}
		$status = (int) wp_remote_retrieve_response_code( $response );
		return array(
			'ok'     => 200 === $status,
			'status' => $status,
			'reason' => 200 === $status ? 'Scanned canonical page.' : 'Unexpected HTTP response.',
			'url'    => $url,
		);
	}

	private static function signed_guest_urls( $urls ) {
		$had_host  = array_key_exists( 'HTTP_HOST', $_SERVER );
		$old_host  = $had_host ? $_SERVER['HTTP_HOST'] : null;
		$had_https = array_key_exists( 'HTTPS', $_SERVER );
		$old_https = $had_https ? $_SERVER['HTTPS'] : null;
		$_SERVER['HTTP_HOST'] = 'raan-translation-scan.invalid';
		$_SERVER['HTTPS']     = 'on';
		try {
			$signed = \\TranslateRocket\\Frontend\\GuestScan::for_reader( $urls );
		} finally {
			if ( $had_host ) {
				$_SERVER['HTTP_HOST'] = $old_host;
			} else {
				unset( $_SERVER['HTTP_HOST'] );
			}
			if ( $had_https ) {
				$_SERVER['HTTPS'] = $old_https;
			} else {
				unset( $_SERVER['HTTPS'] );
			}
		}
		return is_array( $signed ) ? $signed : array();
	}

	private static function append_log( $entry ) {
		$log = get_option( self::LOG_OPTION, array() );
		$log = is_array( $log ) ? $log : array();
		$log[] = $entry;
		update_option( self::LOG_OPTION, array_slice( $log, -100 ), false );
	}

	public static function cli_scan( $args, $assoc_args ) {
		if ( ! class_exists( 'TranslateRocket\\Frontend\\GuestScan' ) ) {
			WP_CLI::error( 'TranslateRocket is not active.' );
		}
		$market = isset( $assoc_args['market'] ) ? strtolower( $assoc_args['market'] ) : 'all';
		$ids = self::canonical_ids( $market );
		if ( is_wp_error( $ids ) ) {
			WP_CLI::error( $ids->get_error_message() );
		}
		$limit = isset( $assoc_args['limit'] ) ? max( 1, (int) $assoc_args['limit'] ) : 0;
		if ( $limit > 0 ) {
			$ids = array_slice( $ids, 0, $limit );
		}
		$dry_run = isset( $assoc_args['dry-run'] ) && ( false !== $assoc_args['dry-run'] );
		$success = 0;
		$failed  = 0;
		foreach ( $ids as $post_id ) {
			$url = function_exists( 'raan_discovery_canonical_url' ) ? raan_discovery_canonical_url( $post_id ) : get_permalink( $post_id );
			if ( $dry_run ) {
				WP_CLI::log( 'DRY-RUN | ' . (int) $post_id . ' | ' . wp_parse_url( $url, PHP_URL_PATH ) );
				continue;
			}
			$result = self::scan_id( $post_id );
			if ( ! empty( $result['ok'] ) ) {
				$success++;
				WP_CLI::log( 'OK | ' . (int) $post_id . ' | ' . (int) $result['status'] . ' | ' . wp_parse_url( $url, PHP_URL_PATH ) );
			} else {
				$failed++;
				WP_CLI::warning( 'FAILED | ' . (int) $post_id . ' | ' . ( isset( $result['status'] ) ? (int) $result['status'] : 0 ) . ' | ' . ( isset( $result['reason'] ) ? $result['reason'] : 'Unknown error' ) );
			}
			usleep( 250000 );
		}
		WP_CLI::log( 'Summary: selected=' . count( $ids ) . ', scanned=' . $success . ', failed=' . $failed . ', dry_run=' . ( $dry_run ? 'yes' : 'no' ) );
		if ( ! $dry_run && $failed > 0 ) {
			WP_CLI::error( 'One or more canonical pages could not be scanned.' );
		}
		if ( $dry_run ) {
			WP_CLI::success( 'Canonical URL scope validated; no requests were made.' );
		} else {
			WP_CLI::success( 'Canonical page scan finished.' );
		}
	}
}

Raan_TranslateRocket_Canonical_Scanner::boot();
