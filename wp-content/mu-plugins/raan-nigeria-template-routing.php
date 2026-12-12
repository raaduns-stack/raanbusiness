<?php
/**
 * Plugin Name: Raan Nigeria Template Routing
 * Description: Selects isolated ElementsKit header/footer templates on /nigeria/ routes only.
 */

defined( 'ABSPATH' ) || exit;

/** Keep WordPress-generated media URLs secure on the isolated Nigeria market routes. */
add_filter( 'upload_dir', function ( $uploads ) {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';

    if ( '/nigeria' !== $request_path && 0 !== strpos( $request_path, '/nigeria/' ) ) {
        return $uploads;
    }

    foreach ( array( 'baseurl', 'url' ) as $key ) {
        if ( ! empty( $uploads[ $key ] ) ) {
            $uploads[ $key ] = set_url_scheme( $uploads[ $key ], 'https' );
        }
    }

    return $uploads;
}, 20 );

/** Keep responsive image candidates HTTPS on Nigeria routes as well as the primary image URL. */
add_filter( 'wp_calculate_image_srcset', function ( $sources ) {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    if ( '/nigeria' !== $request_path && 0 !== strpos( $request_path, '/nigeria/' ) ) {
        return $sources;
    }
    foreach ( $sources as &$source ) {
        if ( ! empty( $source['url'] ) ) {
            $source['url'] = set_url_scheme( $source['url'], 'https' );
        }
    }
    unset( $source );
    return $sources;
}, 20 );

add_filter( 'wp_get_attachment_image_attributes', function ( $attr ) {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    if ( '/nigeria' !== $request_path && 0 !== strpos( $request_path, '/nigeria/' ) ) {
        return $attr;
    }
    foreach ( array( 'src', 'srcset' ) as $key ) {
        if ( ! empty( $attr[ $key ] ) ) {
            $attr[ $key ] = preg_replace( '#http://raanbusiness\.com/#i', 'https://raanbusiness.com/', $attr[ $key ] );
        }
    }
    return $attr;
}, 20 );

/** Final guard: rewrite legacy HTTP media references in rendered Nigeria HTML only. */
add_action( 'template_redirect', function () {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    if ( '/nigeria' !== $request_path && 0 !== strpos( $request_path, '/nigeria/' ) ) {
        return;
    }
    ob_start( function ( $html ) {
        return str_replace( 'http://raanbusiness.com/wp-content/uploads/', 'https://raanbusiness.com/wp-content/uploads/', $html );
    } );
}, 0 );

add_filter( 'redirect_canonical', function ( $redirect_url, $requested_url ) {
    $path = wp_parse_url( $requested_url, PHP_URL_PATH );
    if ( '/nigeria' === untrailingslashit( (string) $path ) ) {
        return false;
    }
    return $redirect_url;
}, 10, 2 );

add_action( 'wp', function () {
    if ( is_admin() || is_preview() ) {
        return;
    }

    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';

    if ( '/nigeria' !== $request_path && 0 !== strpos( $request_path, '/nigeria/' ) ) {
        return;
    }

    $activator = \ElementsKit_Lite\Modules\Header_Footer\Activator::class;
    if ( ! class_exists( $activator ) ) {
        return;
    }

    $header_id = 1687;
    $footer_id = 1688;

    if ( 'publish' !== get_post_status( $header_id ) || 'publish' !== get_post_status( $footer_id ) ) {
        return;
    }

    if ( 'yes' !== get_post_meta( $header_id, 'elementskit_template_activation', true ) || 'yes' !== get_post_meta( $footer_id, 'elementskit_template_activation', true ) ) {
        return;
    }

    wp_cache_set( 'elementskit_template_ids', array( $header_id, $footer_id ) );
    call_user_func( array( \ElementsKit_Lite\Utils::class, 'render_elementor_content_css' ), $header_id );
    call_user_func( array( \ElementsKit_Lite\Utils::class, 'render_elementor_content_css' ), $footer_id );
}, 0 );

/** Nigeria market editorial card presentation (About + Insights copies only). */
add_action( 'wp_head', function () {
    if ( ! is_page( array( 1691, 1753 ) ) ) {
        return;
    }
    ?>
    <style id="raan-nigeria-editorial-cards">
      body.page-id-1691 .tf-posts-wrap,
      body.page-id-1753 .tf-posts-wrap { width:100%; }
      body.page-id-1691 .tf-posts-wrap .tf-posts.grid,
      body.page-id-1753 .tf-posts-wrap .tf-posts.grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:26px; align-items:stretch; }
      body.page-id-1691 .tf-posts-wrap .tf-posts.grid > .column,
      body.page-id-1753 .tf-posts-wrap .tf-posts.grid > .column { display:flex; width:auto; max-width:none; min-width:0; padding:0; margin:0; }
      body.page-id-1691 .tf-posts-wrap .blog-post,
      body.page-id-1753 .tf-posts-wrap .blog-post { display:flex; flex-direction:column; width:100%; height:100%; overflow:hidden; background:#fff; border:1px solid #e8edf3; border-radius:14px; box-shadow:0 5px 22px rgba(18,42,68,.07); transition:transform .2s ease,box-shadow .2s ease; }
      body.page-id-1691 .tf-posts-wrap .blog-post:hover,
      body.page-id-1753 .tf-posts-wrap .blog-post:hover { transform:translateY(-4px); box-shadow:0 12px 30px rgba(18,42,68,.12); }
      body.page-id-1691 .tf-posts-wrap .wrap-featured-post,
      body.page-id-1753 .tf-posts-wrap .wrap-featured-post { position:relative; flex:0 0 auto; min-height:205px; overflow:hidden; background:linear-gradient(135deg,#102d4d 0%,#1e527b 58%,#e99a2c 160%); }
      body.page-id-1691 .tf-posts-wrap .featured-post,
      body.page-id-1753 .tf-posts-wrap .featured-post { min-height:205px; height:205px; background:linear-gradient(135deg,#102d4d 0%,#1e527b 58%,#e99a2c 160%); }
      body.page-id-1691 .tf-posts-wrap .featured-post .overlay,
      body.page-id-1753 .tf-posts-wrap .featured-post .overlay { opacity:0; }
      body.page-id-1691 .tf-posts-wrap .box-time,
      body.page-id-1753 .tf-posts-wrap .box-time { position:absolute; z-index:3; top:16px; left:16px; right:auto; bottom:auto; margin:0; }
      body.page-id-1691 .tf-posts-wrap .box-time a,
      body.page-id-1753 .tf-posts-wrap .box-time a { display:flex; flex-direction:column; align-items:center; justify-content:center; min-width:54px; min-height:58px; padding:7px 9px; border-radius:8px; background:#d92335; color:#fff!important; text-decoration:none!important; box-shadow:0 3px 10px rgba(0,0,0,.16); }
      body.page-id-1691 .tf-posts-wrap .box-time .day,
      body.page-id-1753 .tf-posts-wrap .box-time .day { display:block; color:#fff!important; font-size:22px; line-height:1.05; font-weight:750; }
      body.page-id-1691 .tf-posts-wrap .box-time .month,
      body.page-id-1753 .tf-posts-wrap .box-time .month { display:block; margin-top:3px; color:#fff!important; font-size:11px; line-height:1.1; font-weight:700; text-transform:uppercase; }
      body.page-id-1691 .tf-posts-wrap .content,
      body.page-id-1753 .tf-posts-wrap .content { display:flex; flex:1 1 auto; flex-direction:column; align-items:flex-start; padding:22px 22px 24px; }
      body.page-id-1691 .tf-posts-wrap .post-meta,
      body.page-id-1753 .tf-posts-wrap .post-meta { display:none!important; }
      body.page-id-1691 .tf-posts-wrap .blog-post .title,
      body.page-id-1753 .tf-posts-wrap .blog-post .title { margin:0 0 12px!important; font-family:inherit; font-size:19px!important; line-height:1.38!important; font-weight:700!important; letter-spacing:-.02em; }
      body.page-id-1691 .tf-posts-wrap .blog-post .title a,
      body.page-id-1753 .tf-posts-wrap .blog-post .title a { color:#172b43!important; text-decoration:none!important; border:0!important; }
      body.page-id-1691 .tf-posts-wrap .blog-post .title a:hover,
      body.page-id-1753 .tf-posts-wrap .blog-post .title a:hover { color:#d88920!important; }
      body.page-id-1691 .tf-posts-wrap .content-post,
      body.page-id-1753 .tf-posts-wrap .content-post { margin:0 0 20px!important; color:#657386!important; font-size:14px!important; line-height:1.75!important; }
      body.page-id-1691 .tf-posts-wrap .tf-button-container,
      body.page-id-1753 .tf-posts-wrap .tf-button-container { margin-top:auto; }
      body.page-id-1691 .tf-posts-wrap .tf-button-container a,
      body.page-id-1753 .tf-posts-wrap .tf-button-container a { display:inline-flex; align-items:center; gap:9px; padding:0; color:#c77a16!important; font-size:14px!important; font-weight:700; text-decoration:none!important; border:0!important; background:none!important; }
      body.page-id-1691 .tf-posts-wrap .tf-button-container a:hover,
      body.page-id-1753 .tf-posts-wrap .tf-button-container a:hover { color:#172b43!important; }
      @media(max-width:1024px) { body.page-id-1691 .tf-posts-wrap .tf-posts.grid, body.page-id-1753 .tf-posts-wrap .tf-posts.grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; } }
      @media(max-width:640px) { body.page-id-1691 .tf-posts-wrap .tf-posts.grid, body.page-id-1753 .tf-posts-wrap .tf-posts.grid { grid-template-columns:minmax(0,1fr); gap:18px; } body.page-id-1691 .tf-posts-wrap .wrap-featured-post, body.page-id-1753 .tf-posts-wrap .wrap-featured-post, body.page-id-1691 .tf-posts-wrap .featured-post, body.page-id-1753 .tf-posts-wrap .featured-post { min-height:190px; height:190px; } body.page-id-1691 .tf-posts-wrap .content, body.page-id-1753 .tf-posts-wrap .content { padding:19px; } }
    </style>
    <?php
}, 30 );

/** On Nigeria Insights only, send post cards to their published Nigeria page copies. */
add_filter( 'post_link', function ( $permalink, $post ) {
    if ( ! $post instanceof WP_Post || 'post' !== $post->post_type ) {
        return $permalink;
    }
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    if ( '/nigeria/insights' !== $request_path ) {
        return $permalink;
    }
    $nigeria_copy = get_page_by_path( 'nigeria/' . $post->post_name, OBJECT, 'page' );
    if ( ! $nigeria_copy || 1689 !== (int) $nigeria_copy->post_parent || 'publish' !== $nigeria_copy->post_status ) {
        return $permalink;
    }
    return get_permalink( $nigeria_copy );
}, 20, 2 );

/** Keep Nigeria article-copy headers legible and correctly spaced; detect article templates dynamically so future copies inherit the fix. */
add_action( 'wp_head', function () {
    if ( ! is_page() ) {
        return;
    }
    $page_id = get_queried_object_id();
    if ( 1689 !== (int) wp_get_post_parent_id( $page_id ) ) {
        return;
    }
    $elementor_data = (string) get_post_meta( $page_id, '_elementor_data', true );
    // Article copies use Elementor's dynamic post-title and post-info widgets.
    if ( false === strpos( $elementor_data, 'post-title' ) || false === strpos( $elementor_data, 'post-info' ) ) {
        return;
    }
    ?>
    <style id="raan-nigeria-article-header">
      /* Article pages need the same solid navy navigation band as the market homepage. */
      body.page-id-<?php echo (int) $page_id; ?> .elementor-1687 .elementor-element.elementor-element-c076a11 {
        margin-bottom: 0 !important;
        background-color: #102a47 !important;
        background-image: none !important;
      }
      body.page-id-<?php echo (int) $page_id; ?> .elementor-1687 .elementor-element.elementor-element-c076a11 .elementor-widget-image img {
        opacity: 1 !important;
        visibility: visible !important;
      }
      body.page-id-<?php echo (int) $page_id; ?> .elementor-1687 .elementor-element.elementor-element-c076a11 .elementor-nav-menu--main a.elementor-item {
        color: #ffffff !important;
        opacity: 1 !important;
      }
      body.page-id-<?php echo (int) $page_id; ?> .elementor-1687 .elementor-element.elementor-element-c076a11 .elementor-nav-menu--main a.elementor-item:hover,
      body.page-id-<?php echo (int) $page_id; ?> .elementor-1687 .elementor-element.elementor-element-c076a11 .elementor-nav-menu--main .current-menu-item > a {
        color: #f0a02b !important;
      }
      body.page-id-<?php echo (int) $page_id; ?> .elementor-1687 .elementor-element.elementor-element-c076a11 .elementor-nav-menu--dropdown a.elementor-sub-item {
        color: #172b43 !important;
      }
    </style>
    <?php
}, 40 );

/** Nigeria homepage hero refinement. The Elementor background slideshow settings remain untouched. */
add_action( 'wp_head', function () {
    if ( ! is_page( 1689 ) ) {
        return;
    }
    ?>
    <style id="raan-nigeria-home-hero">
      /* Keep the redesigned hero contact card; remove only the old contact column. */
      body.page-id-1689 .elementor-1689 .raan-hero-highlights{
        display:none!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3a43eb52{
        display:none!important;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-card{
        display:flex!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3fe76f1f{
        position:relative;
        min-height:690px;
        padding:3.5rem 0 4rem!important;
        overflow:hidden;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3fe76f1f > .elementor-background-overlay{
        background-image:linear-gradient(90deg,rgba(7,29,55,.94) 0%,rgba(7,29,55,.84) 39%,rgba(7,29,55,.34) 69%,rgba(7,29,55,.12) 100%)!important;
        opacity:1!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1de12f54{
        position:relative;
        z-index:2;
        padding:8.5rem 0 4.5rem!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-4af95677 > .elementor-element-populated{
        margin:0 38% 0 0!important;
        padding:0 1rem!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-220d19fb .elementor-heading-title{
        color:#ffffff!important;
        font-size:14px;
        font-weight:750;
        letter-spacing:.14em;
        line-height:1.5;
        text-transform:uppercase;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-6c788fb1 .elementor-heading-title{
        max-width:760px;
        color:#ffffff!important;
        font-size:clamp(44px,5.1vw,70px);
        font-weight:800;
        letter-spacing:-.045em;
        line-height:1.04;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-accent{color:#f59a18;}
      body.page-id-1689 .elementor-1689 .elementor-element-61520bc9{
        max-width:740px;
        padding:18px 0 12px!important;
        text-align:left!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-61520bc9 .elementor-heading-title{
        color:rgba(255,255,255,.94)!important;
        font-size:clamp(17px,1.45vw,21px);
        font-weight:450;
        line-height:1.62;
        text-align:left!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-38a790b3{
        width:100%!important;
        max-width:none!important;
        text-align:left!important;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-actions{
        display:flex;
        flex-wrap:wrap;
        align-items:center;
        gap:14px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-38a790b3 .elementor-button{
        min-height:54px;
        padding:15px 27px!important;
        border:1px solid #f59a18!important;
        border-radius:10px!important;
        background:#f59a18!important;
        color:#102b4c!important;
        font-size:16px;
        font-weight:750;
        line-height:1.2;
        box-shadow:0 10px 24px rgba(0,0,0,.18)!important;
        transition:transform .2s ease,background-color .2s ease,box-shadow .2s ease;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-38a790b3 .elementor-button:hover{
        transform:translateY(-2px);
        background:#ffad32!important;
        box-shadow:0 14px 28px rgba(0,0,0,.22)!important;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-call-link{
        display:inline-flex;
        min-height:54px;
        align-items:center;
        justify-content:center;
        gap:10px;
        padding:14px 22px;
        border:1px solid rgba(255,255,255,.78);
        border-radius:10px;
        background:rgba(16,43,76,.28);
        color:#ffffff!important;
        font-size:15px;
        font-weight:700;
        line-height:1.2;
        text-decoration:none!important;
        transition:background-color .2s ease,border-color .2s ease,transform .2s ease;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-call-link:hover{
        transform:translateY(-2px);
        border-color:#ffffff;
        background:rgba(255,255,255,.14);
        color:#ffffff!important;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-highlights{
        display:flex;
        flex-wrap:wrap;
        align-items:stretch;
        gap:0;
        max-width:760px;
        margin-top:30px;
        color:#ffffff;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-highlight{
        display:flex;
        align-items:center;
        gap:12px;
        min-height:48px;
        padding:4px 22px;
        border-right:1px solid rgba(255,255,255,.32);
        color:#ffffff;
        font-size:14px;
        font-weight:650;
        line-height:1.4;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-highlight:first-child{padding-left:0;}
      body.page-id-1689 .elementor-1689 .raan-hero-highlight:last-child{border-right:0;}
      body.page-id-1689 .elementor-1689 .raan-hero-highlight-icon{
        color:#f59a18;
        font-size:27px;
        line-height:1;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-card{
        position:absolute;
        z-index:4;
        top:30%;
        right:5.2%;
        display:flex;
        flex-direction:column;
        width:350px;
        max-width:calc(100% - 48px);
        box-sizing:border-box;
        padding:24px 25px;
        border-left:5px solid #f59a18;
        border-radius:16px;
        background:rgba(16,43,76,.91);
        box-shadow:0 18px 48px rgba(4,18,36,.28);
        color:#ffffff;
        -webkit-backdrop-filter:blur(12px);
        backdrop-filter:blur(12px);
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-row{
        display:flex;
        align-items:flex-start;
        gap:16px;
        color:#ffffff;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-row + .raan-hero-contact-row{
        margin-top:20px;
        padding-top:20px;
        border-top:1px solid rgba(255,255,255,.2);
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-icon{
        flex:0 0 30px;
        color:#f59a18;
        font-size:27px;
        line-height:1.2;
        text-align:center;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-row strong{
        display:block;
        margin:0 0 5px;
        color:#ffffff;
        font-size:20px;
        font-weight:800;
        line-height:1.3;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-row small{
        display:block;
        color:rgba(255,255,255,.82);
        font-size:13px;
        line-height:1.5;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-row a{
        color:#ffffff!important;
        text-decoration:none!important;
      }
      body.page-id-1689 .elementor-1689 .raan-hero-contact-row a:hover{color:#ffc064!important;}
      @media(max-width:1200px){
        body.page-id-1689 .elementor-1689 .elementor-element-4af95677 > .elementor-element-populated{margin-right:30%!important;}
        body.page-id-1689 .elementor-1689 .raan-hero-contact-card{right:24px;width:310px;padding:20px;}
      }
      @media(max-width:1024px){
        body.page-id-1689 .elementor-1689 .elementor-element-3fe76f1f{min-height:0;padding:2.5rem 0 2rem!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-1de12f54{padding:4rem 0 1.5rem!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-4af95677 > .elementor-element-populated{margin:0!important;padding:0 24px!important;}
        body.page-id-1689 .elementor-1689 .raan-hero-contact-card{
          position:relative;top:auto;right:auto;width:340px;max-width:calc(100% - 48px);
          margin:12px 24px 28px auto;
        }
      }
      @media(max-width:767px){
        body.page-id-1689 .elementor-1689 .elementor-element-3fe76f1f{padding:1.5rem 0 1rem!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-1de12f54{padding:3rem 0 1rem!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-4af95677 > .elementor-element-populated{padding:0 20px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-6c788fb1 .elementor-heading-title{font-size:clamp(38px,10vw,50px);line-height:1.06;}
        body.page-id-1689 .elementor-1689 .elementor-element-61520bc9 .elementor-heading-title{font-size:17px;line-height:1.55;}
        body.page-id-1689 .elementor-1689 .raan-hero-actions{align-items:stretch;flex-direction:column;}
        body.page-id-1689 .elementor-1689 .raan-hero-actions .elementor-button,
        body.page-id-1689 .elementor-1689 .raan-hero-call-link{width:100%;box-sizing:border-box;}
        body.page-id-1689 .elementor-1689 .raan-hero-highlights{display:grid;grid-template-columns:1fr;gap:12px;margin-top:24px;}
        body.page-id-1689 .elementor-1689 .raan-hero-highlight{padding:4px 0;border-right:0;font-size:14px;}
        body.page-id-1689 .elementor-1689 .raan-hero-contact-card{width:auto;max-width:none;margin:12px 20px 24px;padding:20px;}
        body.page-id-1689 .elementor-1689 .raan-hero-contact-row strong{font-size:18px;}
      }
      @media(prefers-reduced-motion:reduce){
        body.page-id-1689 .elementor-1689 .raan-hero-call-link,
        body.page-id-1689 .elementor-1689 .elementor-element-38a790b3 .elementor-button{transition:none;}
      }
      /* Animated Nigeria service experience: replaces the old three-item strip only. */
      body.page-id-1689 .elementor-1689 .elementor-element-134d4a1f{display:none!important;}
      body.page-id-1689 .elementor-1689 #raan-nigeria-service-experience{
        position:relative;isolation:isolate;overflow:hidden;padding:88px 24px 96px;
        background:radial-gradient(ellipse at 84% 18%,rgba(34,91,135,.38),transparent 34%),linear-gradient(125deg,#081d34 0%,#102f50 58%,#0b2541 100%);
        color:#fff;
      }
      body.page-id-1689 #raan-nigeria-service-experience:before{
        content:"";position:absolute;z-index:-1;width:520px;height:520px;right:-190px;top:-220px;
        border:1px solid rgba(255,255,255,.09);border-radius:50%;
        box-shadow:0 0 0 48px rgba(255,255,255,.025),0 0 0 96px rgba(255,255,255,.018);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-inner{width:100%;max-width:1280px;margin:0 auto;}
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-heading{
        display:flex;align-items:flex-end;justify-content:space-between;gap:30px;margin-bottom:38px;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-eyebrow{
        display:inline-flex;align-items:center;gap:10px;margin:0 0 14px;color:#f4a126;
        font-size:12px;font-weight:800;letter-spacing:.2em;text-transform:uppercase;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-eyebrow:before{
        content:"";width:28px;height:2px;background:#f4a126;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-title{
        max-width:760px;margin:0;color:#fff;font-size:clamp(34px,4.2vw,58px);
        font-weight:800;letter-spacing:-.045em;line-height:1.04;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-title span{color:#f4a126;}
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-intro{
        max-width:340px;margin:0 0 5px;color:rgba(236,244,251,.72);font-size:15px;line-height:1.7;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-layout{
        display:grid;grid-template-columns:minmax(300px,.78fr) minmax(0,1.22fr);
        gap:42px;align-items:stretch;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-selector{
        display:flex;flex-direction:column;justify-content:center;min-width:0;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab{
        position:relative;display:grid;grid-template-columns:54px 1fr 24px;align-items:center;gap:16px;
        width:100%;padding:23px 18px;border:0;border-bottom:1px solid rgba(255,255,255,.15);
        border-radius:0;background:transparent;color:#fff;text-align:left;cursor:pointer;
        transition:background .3s ease,padding .3s ease;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab:before{
        content:"";position:absolute;left:0;top:14px;bottom:14px;width:3px;
        background:#f4a126;transform:scaleY(0);transform-origin:center;transition:transform .35s ease;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab:hover,
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab[aria-pressed="true"]{
        padding-left:25px;background:linear-gradient(90deg,rgba(255,255,255,.11),rgba(255,255,255,0));
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab[aria-pressed="true"]:before{transform:scaleY(1);}
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-number{
        color:rgba(255,255,255,.43);font-size:15px;font-weight:800;letter-spacing:.06em;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab[aria-pressed="true"] .raan-sx-number{color:#f4a126;}
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab-title{
        display:block;color:#fff;font-size:clamp(17px,1.6vw,22px);font-weight:750;line-height:1.25;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab-sub{
        display:block;margin-top:6px;color:rgba(233,241,249,.62);font-size:12px;font-weight:450;line-height:1.45;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-arrow{
        color:#f4a126;font-size:22px;transition:transform .3s ease;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab[aria-pressed="true"] .raan-sx-arrow,
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab:hover .raan-sx-arrow{transform:translate(4px,-4px);}
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail{
        margin-top:30px;padding:0 18px 0 4px;animation:raanSxTextIn .55s both;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail h3{
        margin:0 0 12px;color:#fff;font-size:23px;font-weight:750;line-height:1.25;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail p{
        margin:0 0 22px;color:rgba(235,243,250,.72);font-size:14px;line-height:1.8;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-link{
        display:inline-flex;align-items:center;gap:12px;padding:13px 18px;border:1px solid #f4a126;
        border-radius:5px;background:#f4a126;color:#102b4c!important;font-size:13px;font-weight:800;
        text-decoration:none!important;transition:transform .25s ease,background .25s ease,box-shadow .25s ease;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-link:hover{
        transform:translateY(-3px);background:#ffb33e;box-shadow:0 12px 26px rgba(0,0,0,.22);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual{
        position:relative;min-height:500px;overflow:hidden;border-radius:8px;
        background:#183957;box-shadow:0 28px 70px rgba(0,0,0,.28);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-image{
        position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center;
        opacity:1;transform:scale(1.015);transition:opacity .55s ease,transform 1.2s cubic-bezier(.2,.7,.2,1);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual.is-changing .raan-sx-image{
        opacity:.18;transform:scale(1.07);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual:after{
        content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(5,20,36,.02) 28%,rgba(5,20,36,.84) 100%);
        pointer-events:none;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual.is-embedded-art:after{display:none;}
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual.is-embedded-art .raan-sx-visual-top,
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual.is-embedded-art .raan-sx-visual-copy,
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual.is-embedded-art .raan-sx-progress{display:none!important;}
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-top{
        position:absolute;z-index:2;top:24px;left:25px;right:25px;display:flex;justify-content:space-between;align-items:center;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-chip{
        display:inline-flex;align-items:center;gap:8px;padding:9px 12px;border:1px solid rgba(255,255,255,.35);
        border-radius:3px;background:rgba(7,26,46,.34);color:#fff;font-size:10px;font-weight:800;
        letter-spacing:.13em;text-transform:uppercase;backdrop-filter:blur(8px);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-chip:before{
        content:"";width:6px;height:6px;border-radius:50%;background:#f4a126;box-shadow:0 0 0 4px rgba(244,161,38,.18);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy{
        position:absolute;z-index:2;left:30px;right:30px;bottom:30px;color:#fff;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy small{
        display:block;margin-bottom:10px;color:#f4a126;font-size:11px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy strong{
        display:block;max-width:540px;color:#fff;font-size:clamp(27px,3.1vw,42px);font-weight:800;
        letter-spacing:-.035em;line-height:1.08;text-shadow:0 3px 16px rgba(0,0,0,.18);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-progress{
        position:absolute;z-index:3;left:30px;right:30px;bottom:18px;height:2px;background:rgba(255,255,255,.3);
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-progress span{
        display:block;width:0;height:100%;background:#f4a126;
      }
      body.page-id-1689 #raan-nigeria-service-experience .raan-sx-progress span.is-running{
        animation:raanSxProgress 6.5s linear forwards;
      }
      @keyframes raanSxProgress{from{width:0}to{width:100%}}
      @keyframes raanSxTextIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
      body.page-id-1689 #raan-nigeria-service-experience.is-visible .raan-sx-heading,
      body.page-id-1689 #raan-nigeria-service-experience.is-visible .raan-sx-selector,
      body.page-id-1689 #raan-nigeria-service-experience.is-visible .raan-sx-visual{
        animation:raanSxTextIn .75s both;
      }
      @media(max-width:1024px){
        body.page-id-1689 .elementor-1689 #raan-nigeria-service-experience{padding:68px 24px 76px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-layout{grid-template-columns:minmax(0,1fr);gap:28px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-selector{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab{grid-template-columns:1fr 20px;gap:8px;padding:18px 12px;align-content:start;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-number{grid-column:1/-1;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab-title{font-size:16px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab-sub{font-size:11px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail{margin-top:22px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual{min-height:430px;}
      }
      @media(max-width:767px){
        body.page-id-1689 .elementor-1689 #raan-nigeria-service-experience{padding:54px 20px 60px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-heading{display:block;margin-bottom:25px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-title{font-size:36px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-intro{margin-top:14px;font-size:14px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-layout{gap:20px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-selector{display:flex;flex-direction:row;overflow-x:auto;gap:8px;padding:0 0 7px;scroll-snap-type:x mandatory;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab{
          flex:0 0 78%;grid-template-columns:30px 1fr 18px;gap:9px;min-height:100px;padding:14px 12px;
          border:1px solid rgba(255,255,255,.15);border-radius:5px;scroll-snap-align:start;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab:before{top:auto;left:12px;right:12px;bottom:0;width:auto;height:3px;transform:scaleX(0);transform-origin:left;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab[aria-pressed="true"]{padding-left:12px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab[aria-pressed="true"]:before{transform:scaleX(1);}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-number{grid-column:auto;font-size:12px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab-title{font-size:14px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab-sub{font-size:10px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail{margin-top:0;padding:0 2px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail h3{font-size:21px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual{min-height:340px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy{left:20px;right:20px;bottom:26px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy strong{font-size:28px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-top{top:16px;left:16px;right:16px;}
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-progress{left:20px;right:20px;bottom:14px;}
      }
      @media(prefers-reduced-motion:reduce){
        body.page-id-1689 #raan-nigeria-service-experience *,
        body.page-id-1689 #raan-nigeria-service-experience *:before,
        body.page-id-1689 #raan-nigeria-service-experience *:after{animation:none!important;transition:none!important;scroll-behavior:auto!important;}
      }
    </style>
    <?php
}, 50 );

/** Add accessible contact actions to the existing Nigeria hero without changing its Elementor slideshow. */
add_action( 'wp_footer', function () {
    if ( ! is_page( 1689 ) ) {
        return;
    }
    ?>
    <script id="raan-nigeria-home-hero-enhancements">
      (function () {
        function enhanceNigeriaHero() {
          var hero = document.querySelector('.elementor-1689 .elementor-element-3fe76f1f');
          var title = document.querySelector('.elementor-1689 .elementor-element-6c788fb1 .elementor-heading-title');
          var ctaWidget = document.querySelector('.elementor-1689 .elementor-element-38a790b3');
          var button = ctaWidget ? ctaWidget.querySelector('a.elementor-button') : null;
          var widgetWrap = document.querySelector('.elementor-1689 .elementor-element-4af95677 .elementor-widget-wrap');

          if (!hero || !title || !ctaWidget || !button || !widgetWrap) {
            return;
          }

          if (!title.querySelector('.raan-hero-accent')) {
            var headingText = title.textContent.trim();
            if (headingText.endsWith('Business.')) {
              title.textContent = headingText.slice(0, -9);
              var accent = document.createElement('span');
              accent.className = 'raan-hero-accent';
              accent.textContent = 'Business.';
              title.appendChild(accent);
            }
          }

          if (!ctaWidget.querySelector('.raan-hero-actions')) {
            var actionRow = document.createElement('div');
            actionRow.className = 'raan-hero-actions';
            button.parentNode.insertBefore(actionRow, button);
            actionRow.appendChild(button);

            var callLink = document.createElement('a');
            callLink.className = 'raan-hero-call-link';
            callLink.href = 'tel:+2349025874439';
            callLink.setAttribute('aria-label', 'Call Raa Business Solutions on +234 902 587 4439');
            callLink.innerHTML = '<span aria-hidden="true">☎</span><span>Call Our Team</span>';
            actionRow.appendChild(callLink);
          }

          if (!widgetWrap.querySelector('.raan-hero-highlights')) {
            var highlights = document.createElement('div');
            highlights.className = 'raan-hero-highlights';
            highlights.innerHTML =
              '<div class="raan-hero-highlight"><span class="raan-hero-highlight-icon" aria-hidden="true">◇</span><span>Business Formation<br>&amp; Corporate Setup</span></div>' +
              '<div class="raan-hero-highlight"><span class="raan-hero-highlight-icon" aria-hidden="true">✓</span><span>Regulatory &amp;<br>Compliance</span></div>' +
              '<div class="raan-hero-highlight"><span class="raan-hero-highlight-icon" aria-hidden="true">▥</span><span>Tax Audit &amp;<br>Advisory</span></div>';
            ctaWidget.insertAdjacentElement('afterend', highlights);
          }

          if (!hero.querySelector('.raan-hero-contact-card')) {
            var card = document.createElement('aside');
            card.className = 'raan-hero-contact-card';
            card.setAttribute('aria-label', 'Contact and office hours');
            card.innerHTML =
              '<div class="raan-hero-contact-row">' +
                '<span class="raan-hero-contact-icon" aria-hidden="true">☎</span>' +
                '<div><strong><a href="tel:+2349025874439">+234 902 587 4439</a></strong><small>Talk to our business team</small></div>' +
              '</div>' +
              '<div class="raan-hero-contact-row">' +
                '<span class="raan-hero-contact-icon" aria-hidden="true">◷</span>' +
                '<div><strong>Mon – Fri<br>9:00 AM – 5:00 PM</strong><small>Our working hours</small></div>' +
              '</div>';
            hero.appendChild(card);
          }

          /* Replace only the legacy three-item service strip with the animated service experience. */
          var oldStrip = document.querySelector('.elementor-1689 .elementor-element-134d4a1f');
          if (oldStrip) {
            oldStrip.style.display = 'none';
          }

          if (!document.getElementById('raan-nigeria-service-experience')) {
            var showcase = document.createElement('section');
            showcase.id = 'raan-nigeria-service-experience';
            showcase.className = 'raan-sx-section';
            showcase.setAttribute('aria-label', 'Explore our professional services');
            showcase.innerHTML =
              '<div class="raan-sx-inner">' +
                '<header class="raan-sx-heading">' +
                  '<div><p class="raan-sx-eyebrow">Our expertise</p><h2 class="raan-sx-title">The right expertise.<br><span>The right next move.</span></h2></div>' +
                  '<p class="raan-sx-intro">From setting up your business to navigating complex obligations, we bring the right professional support to every stage.</p>' +
                '</header>' +
                '<div class="raan-sx-layout">' +
                  '<div class="raan-sx-selector" role="group" aria-label="Choose a service">' +
                    '<button type="button" class="raan-sx-tab" data-service-index="0" aria-pressed="true"><span class="raan-sx-number">01</span><span><span class="raan-sx-tab-title">Business Formation</span><span class="raan-sx-tab-sub">Build on the right foundation</span></span><span class="raan-sx-arrow" aria-hidden="true">↗</span></button>' +
                    '<button type="button" class="raan-sx-tab" data-service-index="1" aria-pressed="false"><span class="raan-sx-number">02</span><span><span class="raan-sx-tab-title">Regulatory &amp; Compliance</span><span class="raan-sx-tab-sub">Operate with confidence</span></span><span class="raan-sx-arrow" aria-hidden="true">↗</span></button>' +
                    '<button type="button" class="raan-sx-tab" data-service-index="2" aria-pressed="false"><span class="raan-sx-number">03</span><span><span class="raan-sx-tab-title">Tax Audit &amp; Advisory</span><span class="raan-sx-tab-sub">Make informed tax decisions</span></span><span class="raan-sx-arrow" aria-hidden="true">↗</span></button>' +
                    '<div class="raan-sx-detail" aria-live="polite"><h3 id="raan-sx-detail-title">Build your business on the right foundation.</h3><p id="raan-sx-detail-copy">We help entrepreneurs and companies register and structure their businesses properly, ensuring legal compliance and setting a strong foundation for growth.</p><a class="raan-sx-link" id="raan-sx-detail-link" href="https://raanbusiness.com/nigeria/business-formation/">Explore this service <span aria-hidden="true">↗</span></a></div>' +
                  '</div>' +
                  '<div class="raan-sx-visual is-embedded-art" aria-live="polite">' +
                    '<img class="raan-sx-image" src="https://raanbusiness.com/wp-content/uploads/2026/12/nigeria-service-business-formation.webp" alt="Business professionals working together on business formation" loading="lazy" decoding="async">' +
                    '<div class="raan-sx-visual-top"><span class="raan-sx-chip">Raa Business Solutions</span><span class="raan-sx-chip" id="raan-sx-count">01 / 03</span></div>' +
                    '<div class="raan-sx-visual-copy"><small>Featured expertise</small><strong id="raan-sx-visual-title">Start with a structure built to last.</strong></div>' +
                    '<div class="raan-sx-progress"><span id="raan-sx-progress-fill" class="is-running"></span></div>' +
                  '</div>' +
                '</div>' +
              '</div>';

            hero.insertAdjacentElement('afterend', showcase);

            var services = [
              {
                title: 'Build your business on the right foundation.',
                description: 'We help entrepreneurs and companies register and structure their businesses properly, ensuring legal compliance and setting a strong foundation for growth.',
                image: 'https://raanbusiness.com/wp-content/uploads/2026/12/nigeria-service-business-formation.webp',
                alt: 'Business professionals working together on business formation',
                url: 'https://raanbusiness.com/nigeria/business-formation/'
              },
              {
                title: 'Navigate regulation with confidence.',
                description: 'We guide businesses through industry-specific regulations, helping them obtain required approvals, licenses, and documentation to operate legally and avoid penalties.',
                image: 'https://raanbusiness.com/wp-content/uploads/2026/09/2.png',
                alt: 'Professional business team discussing regulatory compliance',
                url: 'https://raanbusiness.com/nigeria/ncc-licensing-regulatory-support/'
              },
              {
                title: 'Make better decisions with clear tax guidance.',
                description: 'We provide expert tax planning, advisory, and compliance services, helping businesses reduce liabilities, meet obligations, and maximize financial efficiency legally.',
                image: 'https://raanbusiness.com/wp-content/uploads/2026/09/19.png',
                alt: 'Business professionals reviewing tax and advisory information',
                url: 'https://raanbusiness.com/nigeria/tax-advisory/'
              }
            ];

            var tabs = Array.prototype.slice.call(showcase.querySelectorAll('.raan-sx-tab'));
            var visual = showcase.querySelector('.raan-sx-visual');
            var image = showcase.querySelector('.raan-sx-image');
            var detail = showcase.querySelector('.raan-sx-detail');
            var detailTitle = showcase.querySelector('#raan-sx-detail-title');
            var detailCopy = showcase.querySelector('#raan-sx-detail-copy');
            var detailLink = showcase.querySelector('#raan-sx-detail-link');
            var visualTitle = showcase.querySelector('#raan-sx-visual-title');
            var count = showcase.querySelector('#raan-sx-count');
            var progress = showcase.querySelector('#raan-sx-progress-fill');
            var activeIndex = 0;
            var timer = null;
            var paused = false;
            var pointerInside = false;
            var keyboardInside = false;
            var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            function setService(index, userInitiated) {
              activeIndex = (index + services.length) % services.length;
              var service = services[activeIndex];
              visual.classList.toggle('is-embedded-art', activeIndex === 0);
              tabs.forEach(function (tab, tabIndex) {
                tab.setAttribute('aria-pressed', tabIndex === activeIndex ? 'true' : 'false');
              });
              visual.classList.add('is-changing');
              image.src = service.image;
              image.alt = service.alt;
              detailTitle.textContent = service.title;
              detailCopy.textContent = service.description;
              detailLink.href = service.url;
              visualTitle.textContent = service.title;
              count.textContent = '0' + (activeIndex + 1) + ' / 03';
              detail.style.animation = 'none';
              void detail.offsetWidth;
              detail.style.animation = '';
              window.setTimeout(function () { visual.classList.remove('is-changing'); }, 180);
              progress.classList.remove('is-running');
              void progress.offsetWidth;
              progress.classList.add('is-running');
              if (userInitiated) {
                paused = true;
                restartTimer();
              }
            }

            function restartTimer() {
              if (timer) window.clearInterval(timer);
              timer = null;
              if (!paused && !reducedMotion && document.visibilityState !== 'hidden') {
                timer = window.setInterval(function () { setService(activeIndex + 1, false); }, 6500);
              }
            }

            function syncPauseState() {
              paused = pointerInside || keyboardInside;
              restartTimer();
            }
            tabs.forEach(function (tab, index) {
              tab.addEventListener('click', function () { setService(index, true); });
            });
            showcase.addEventListener('mouseenter', function () { pointerInside = true; syncPauseState(); });
            showcase.addEventListener('mouseleave', function () { pointerInside = false; syncPauseState(); });
            showcase.addEventListener('focusin', function () { keyboardInside = true; syncPauseState(); });
            showcase.addEventListener('focusout', function (event) {
              if (!showcase.contains(event.relatedTarget)) {
                keyboardInside = false;
                syncPauseState();
              }
            });
            document.addEventListener('visibilitychange', restartTimer);

            if ('IntersectionObserver' in window) {
              var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                  if (entry.isIntersecting) {
                    showcase.classList.add('is-visible');
                    paused = pointerInside || keyboardInside;
                    restartTimer();
                  } else {
                    paused = true;
                    restartTimer();
                  }
                });
              }, { threshold: 0.18 });
              observer.observe(showcase);
            } else {
              showcase.classList.add('is-visible');
              restartTimer();
            }
          }
        }

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', enhanceNigeriaHero);
        } else {
          enhanceNigeriaHero();
        }
      })();
    </script>
    <?php
}, 50 );

/** Nigeria homepage: modernise the existing Why Choose section while retaining its Media Library image and original content. */
add_action( 'wp_head', function () {
    if ( ! is_page( 1689 ) ) {
        return;
    }
    ?>
    <style id="raan-nigeria-why-choose-refresh">
      body.page-id-1689 .elementor-1689 .elementor-element-353843a3{
        position:relative;isolation:isolate;overflow:hidden;
        padding:104px 0 112px!important;background:#f6f8fb!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-353843a3:before{
        content:"";position:absolute;z-index:-1;top:-210px;right:-170px;width:540px;height:540px;
        border:1px solid rgba(16,43,76,.07);border-radius:50%;
        box-shadow:0 0 0 44px rgba(16,43,76,.025),0 0 0 88px rgba(16,43,76,.018);
        pointer-events:none;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-background-overlay{
        opacity:0!important;background:none!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{
        width:calc(100% - 64px);max-width:1260px;gap:64px;align-items:center;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-96dc369{width:54%!important;}
      body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd{width:46%!important;}
      body.page-id-1689 .elementor-1689 .elementor-element-96dc369 > .elementor-element-populated{
        padding:0!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1ce49f20 .elementor-heading-title{
        display:inline-flex;align-items:center;gap:12px;margin:0 0 18px;
        color:#e99519!important;font-size:12px;font-weight:850;letter-spacing:.19em;
        line-height:1.5;text-transform:uppercase;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1ce49f20 .elementor-heading-title:before{
        content:"";display:inline-block;width:30px;height:2px;background:#e99519;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-d915512 .elementor-heading-title{
        max-width:650px;margin:0 0 22px;color:#102b4c!important;
        font-size:clamp(36px,4.1vw,54px);font-weight:820;letter-spacing:-.047em;line-height:1.08;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-fab8cec,
      body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2{
        max-width:680px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p,
      body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p{
        margin:0 0 13px;color:#5b6878;font-size:15px;font-weight:400;line-height:1.82;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p strong,
      body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p strong{
        color:#102b4c;font-weight:750;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9{
        margin-top:28px!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 > .elementor-container{
        display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;width:100%;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column{
        width:auto!important;min-width:0;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated{
        height:100%;padding:19px 20px!important;border:1px solid #e7edf3;border-radius:13px;
        background:#fff;box-shadow:0 10px 28px rgba(16,43,76,.055);
        transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated:hover{
        transform:translateY(-4px);border-color:rgba(233,149,25,.45);
        box-shadow:0 18px 36px rgba(16,43,76,.10);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-36de4c06 .elementor-heading-title,
      body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc .elementor-heading-title{
        color:#102b4c!important;font-size:34px;font-weight:850;letter-spacing:-.045em;line-height:1.05;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-71e973c5 .elementor-star-rating,
      body.page-id-1689 .elementor-1689 .elementor-element-354d5437 .elementor-star-rating{
        color:#e99519!important;font-size:13px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-15c0a59e .elementor-heading-title,
      body.page-id-1689 .elementor-1689 .elementor-element-47c4e760 .elementor-heading-title{
        color:#102b4c!important;font-size:14px;font-weight:800;line-height:1.4;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-66b57599 .elementor-heading-title,
      body.page-id-1689 .elementor-1689 .elementor-element-7a2b14d5 .elementor-heading-title{
        color:#718096!important;font-size:12px;font-weight:450;line-height:1.6;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd > .elementor-element-populated{
        position:relative;padding:0 14px 14px 0!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd > .elementor-element-populated:before{
        content:"";position:absolute;z-index:-1;right:0;top:34px;bottom:0;width:76%;
        border-radius:24px;background:linear-gradient(145deg,#f5a126,#e88b13);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-5c79974e{
        overflow:hidden;border-radius:22px;background:#dce4ec;
        box-shadow:0 26px 60px rgba(16,43,76,.17);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{
        display:block;width:100%;height:570px;max-height:64vw;object-fit:cover;object-position:center 42%;
        border-radius:22px;transition:transform .8s cubic-bezier(.2,.7,.2,1);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-5c79974e:hover img{transform:scale(1.035);}
      body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{
        position:absolute!important;top:auto!important;left:auto!important;right:-12px!important;bottom:38px!important;
        z-index:4;width:190px!important;padding:20px 22px!important;
        border-left:4px solid #f4a126;border-radius:14px;background:#102b4c;
        box-shadow:0 18px 42px rgba(8,29,52,.28);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e .elementor-counter-title{
        margin:0 0 8px;color:rgba(255,255,255,.82)!important;font-size:12px;font-weight:650;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e .elementor-counter-number-wrapper{
        color:#f4a126!important;font-size:44px;font-weight:850;line-height:1;
      }
      @media(max-width:1024px){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3{padding:78px 0 86px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{gap:36px;width:calc(100% - 48px);}
        body.page-id-1689 .elementor-1689 .elementor-element-96dc369{width:52%!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd{width:48%!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{height:480px;}
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{right:-8px!important;width:160px!important;padding:16px!important;}
      }
      @media(max-width:767px){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3{padding:62px 0 68px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{
          display:flex;flex-direction:column;gap:34px;width:calc(100% - 40px);
        }
        body.page-id-1689 .elementor-1689 .elementor-element-96dc369,
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd{width:100%!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-d915512 .elementor-heading-title{font-size:36px;}
        body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p,
        body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p{font-size:14px;line-height:1.75;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9{margin-top:22px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 > .elementor-container{gap:10px;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated{padding:15px 13px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06 .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc .elementor-heading-title{font-size:29px;}
        body.page-id-1689 .elementor-1689 .elementor-element-15c0a59e .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-47c4e760 .elementor-heading-title{font-size:12px;}
        body.page-id-1689 .elementor-1689 .elementor-element-66b57599 .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-7a2b14d5 .elementor-heading-title{font-size:11px;}
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd > .elementor-element-populated{padding:0 10px 10px 0!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{height:420px;max-height:none;object-position:center 42%;}
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{
          right:-6px!important;bottom:24px!important;width:145px!important;padding:14px!important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e .elementor-counter-number-wrapper{font-size:36px;}
      }
      @media(prefers-reduced-motion:reduce){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 *,
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 *:before,
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 *:after{transition:none!important;animation:none!important;}
      }
    </style>
    <?php
}, 60 );

/** Nigeria homepage: approved Why Choose section visual refinement. Keep Elementor content and assets intact. */
add_action( 'wp_head', function () {
    if ( ! is_page( 1689 ) ) {
        return;
    }
    ?>
    <style id="raan-nigeria-why-choose-approved">
      body.page-id-1689 .elementor-1689 .elementor-element-353843a3{
        position:relative;isolation:isolate;overflow:hidden;
        padding:88px 0 96px!important;background:#fff!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-353843a3:before{
        content:"";position:absolute;z-index:-1;top:-240px;right:-180px;width:560px;height:560px;
        border:1px solid rgba(16,43,76,.045);border-radius:50%;
        box-shadow:0 0 0 46px rgba(16,43,76,.018),0 0 0 92px rgba(16,43,76,.012);
        pointer-events:none;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-background-overlay{
        opacity:0!important;background:none!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{
        display:flex;align-items:center;gap:clamp(30px,4vw,60px);
        width:calc(100% - 64px);max-width:1380px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-96dc369{
        flex:0 0 53%;width:53%!important;min-width:0;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd{
        flex:1 1 47%;width:47%!important;min-width:0;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-96dc369 > .elementor-element-populated{
        padding:0!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1ce49f20 .elementor-heading-title{
        display:inline-flex;align-items:center;gap:13px;margin:0 0 20px;
        color:#dc891d!important;font-size:13px;font-weight:800;letter-spacing:.13em;
        line-height:1.5;text-transform:uppercase;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1ce49f20 .elementor-heading-title:before{
        content:"";display:inline-block;width:34px;height:3px;background:#e99a24;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-d915512 .elementor-heading-title{
        max-width:720px;margin:0 0 24px;color:#102b4c!important;
        font-size:clamp(39px,4.15vw,62px);font-weight:800;letter-spacing:-.052em;line-height:1.055;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-d915512 .raan-goals-accent{
        color:#e99018;text-decoration:underline;text-decoration-color:#e99018;
        text-decoration-thickness:3px;text-underline-offset:9px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-fab8cec,
      body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2{
        max-width:740px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p,
      body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p{
        margin:0 0 14px;color:#5e6876;font-size:15.5px;font-weight:400;line-height:1.78;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p strong,
      body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p strong{
        color:#102b4c;font-weight:750;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9{
        margin-top:30px!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 > .elementor-container{
        display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;width:100%;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column{
        width:auto!important;min-width:0;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated{
        display:flex;flex-direction:column;justify-content:center;min-height:118px;height:100%;
        padding:19px 22px!important;border:1px solid #edf0f3;border-radius:18px;
        background:#fff;box-shadow:0 12px 30px rgba(16,43,76,.085);
        transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated:hover{
        transform:translateY(-3px);border-color:rgba(233,154,36,.45);
        box-shadow:0 17px 34px rgba(16,43,76,.12);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-36de4c06 .elementor-heading-title,
      body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc .elementor-heading-title{
        color:#102b4c!important;font-size:clamp(31px,2.8vw,42px);font-weight:850;
        letter-spacing:-.045em;line-height:1.05;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-71e973c5,
      body.page-id-1689 .elementor-1689 .elementor-element-354d5437{
        display:none!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-15c0a59e .elementor-heading-title,
      body.page-id-1689 .elementor-1689 .elementor-element-47c4e760 .elementor-heading-title{
        margin-top:5px;color:#263b55!important;font-size:14px;font-weight:750;line-height:1.4;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-66b57599 .elementor-heading-title,
      body.page-id-1689 .elementor-1689 .elementor-element-7a2b14d5 .elementor-heading-title{
        margin-top:4px;color:#788494!important;font-size:11px;font-weight:450;line-height:1.5;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd > .elementor-element-populated{
        position:relative;padding:0 14px 14px 0!important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd > .elementor-element-populated:before{
        content:"";position:absolute;z-index:-1;right:0;top:-22px;bottom:0;width:94%;
        border-radius:24px;background:#e9951f;transform:translate(0,0);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-5c79974e{
        position:relative;overflow:hidden;border:5px solid #fff;border-radius:22px;
        background:#e9edf2;box-shadow:0 22px 52px rgba(16,43,76,.16);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{
        display:block;width:100%;height:570px;max-height:64vw;object-fit:cover;object-position:center 42%;
        border-radius:17px;transition:transform .65s cubic-bezier(.2,.7,.2,1);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-5c79974e:hover img{transform:scale(1.025);}
      body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{
        position:absolute!important;top:auto!important;left:auto!important;right:-12px!important;bottom:34px!important;
        z-index:4;width:198px!important;box-sizing:border-box;padding:17px 21px!important;
        border:1px solid rgba(255,255,255,.8);border-left:4px solid #e99a24;border-radius:17px;
        background:#102b4c;box-shadow:0 16px 38px rgba(8,29,52,.25);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e .elementor-counter-title{
        margin:0 0 7px;color:rgba(255,255,255,.88)!important;font-size:12px;font-weight:650;line-height:1.35;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e .elementor-counter-number-wrapper{
        color:#f3a126!important;font-size:43px;font-weight:850;line-height:1;
      }
      @media(max-width:1100px){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3{padding:72px 0 80px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{gap:30px;width:calc(100% - 48px);}
        body.page-id-1689 .elementor-1689 .elementor-element-96dc369{flex-basis:51%;width:51%!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd{flex-basis:49%;width:49%!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{height:490px;}
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{right:-8px!important;width:170px!important;padding:15px 17px!important;}
      }
      @media(max-width:767px){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3{padding:58px 0 66px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{
          display:flex;flex-direction:column;align-items:stretch;gap:32px;width:calc(100% - 36px);
        }
        body.page-id-1689 .elementor-1689 .elementor-element-96dc369,
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd{flex:0 0 100%;width:100%!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-d915512 .elementor-heading-title{font-size:clamp(34px,8.5vw,43px);line-height:1.08;}
        body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p,
        body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p{font-size:14px;line-height:1.72;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9{margin-top:23px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 > .elementor-container{gap:10px;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated{
          min-height:104px;padding:15px 13px!important;border-radius:14px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06 .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc .elementor-heading-title{font-size:29px;}
        body.page-id-1689 .elementor-1689 .elementor-element-15c0a59e .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-47c4e760 .elementor-heading-title{font-size:12px;}
        body.page-id-1689 .elementor-1689 .elementor-element-66b57599 .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-7a2b14d5 .elementor-heading-title{font-size:10px;}
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd > .elementor-element-populated{padding:0 9px 9px 0!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{height:420px;max-height:none;object-position:center 42%;}
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{
          right:-5px!important;bottom:22px!important;width:148px!important;padding:13px 14px!important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e .elementor-counter-number-wrapper{font-size:35px;}
      }
      @media(max-width:420px){
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 > .elementor-container{grid-template-columns:1fr;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated{min-height:90px;}
      }
      @media(prefers-reduced-motion:reduce){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 *,
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 *:before,
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 *:after{transition:none!important;animation:none!important;}
      }
    </style>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var heading = document.querySelector('body.page-id-1689 .elementor-element-d915512 .elementor-heading-title');
        if (!heading || heading.querySelector('.raan-goals-accent')) return;
        var text = heading.textContent || '';
        var suffix = 'your goals.';
        if (text.slice(-suffix.length).toLowerCase() !== suffix) return;
        heading.textContent = '';
        heading.appendChild(document.createTextNode(text.slice(0, -suffix.length)));
        var accent = document.createElement('span');
        accent.className = 'raan-goals-accent';
        accent.textContent = suffix;
        heading.appendChild(accent);
      });
    </script>
    <?php
}, 61 );

/** Fine-tune pass from CTO visual review: restore reference proportions and card hierarchy. */
add_action( 'wp_head', function () {
    if ( ! is_page( 1689 ) ) return;
    ?>
    <style id="raan-nigeria-why-choose-proportion-fix">
      @media(min-width:1101px){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{
          display:grid;grid-template-columns:minmax(0,1.16fr) minmax(0,.94fr);
          align-items:center;column-gap:clamp(42px,4vw,68px);
          width:calc(100% - 80px);max-width:1544px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-96dc369,
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd{
          width:auto!important;min-width:0;flex:none;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-d915512 .elementor-heading-title{
          max-width:none;font-size:clamp(58px,3.75vw,68px);line-height:1.04;
          letter-spacing:-.055em;margin-bottom:24px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p,
        body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p{
          font-size:17px;line-height:1.72;margin-bottom:15px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-1ce49f20 .elementor-heading-title{
          font-size:15px;letter-spacing:.1em;margin-bottom:24px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9{margin-top:18px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 > .elementor-container{gap:16px;}
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated{
          min-height:126px;padding:18px 20px 18px 22px!important;
          display:grid;grid-template-columns:72px minmax(0,1fr);
          grid-template-rows:auto auto;column-gap:18px;align-content:center;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06,
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc{
          grid-column:2;grid-row:1;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06 .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc .elementor-heading-title{
          font-size:42px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-15c0a59e,
        body.page-id-1689 .elementor-1689 .elementor-element-47c4e760{
          grid-column:2;grid-row:2;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-66b57599,
        body.page-id-1689 .elementor-1689 .elementor-element-7a2b14d5{grid-column:2;grid-row:3;}
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06:before,
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc:before{
          content:"";grid-column:1;grid-row:1 / span 3;align-self:center;
          width:68px;height:68px;border-radius:15px;background:#fff5e8;
          box-shadow:inset 0 0 0 1px rgba(233,154,36,.08);
        }
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06:after,
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc:after{
          position:absolute;left:43px;top:50%;transform:translate(-50%,-50%);
          color:#e99a24;font-size:31px;font-weight:700;line-height:1;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06,
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc{position:relative;}
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06:after{content:"♧";}
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc:after{content:"◷";}
        body.page-id-1689 .elementor-1689 .elementor-element-15c0a59e .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-47c4e760 .elementor-heading-title{font-size:15px;}
        body.page-id-1689 .elementor-1689 .elementor-element-66b57599 .elementor-heading-title,
        body.page-id-1689 .elementor-1689 .elementor-element-7a2b14d5 .elementor-heading-title{font-size:11px;}
        body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{
          height:620px;max-height:68vw;object-position:center 42%;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{
          right:-12px!important;bottom:34px!important;width:330px!important;min-height:140px;
          display:flex;flex-direction:column;justify-content:center;padding:20px 24px 20px 104px!important;
          border-left:1px solid rgba(255,255,255,.8);border-radius:18px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e:before{
          content:"✧";position:absolute;left:22px;top:50%;transform:translateY(-50%);
          width:62px;height:62px;display:grid;place-items:center;
          color:#f2a126;font-size:38px;border-right:2px solid rgba(255,255,255,.75);
          padding-right:16px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e .elementor-counter-number-wrapper{font-size:52px;}
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e .elementor-counter-title{font-size:14px;}
      }
      @media(min-width:768px) and (max-width:1100px){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{
          width:calc(100% - 48px);gap:28px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-d915512 .elementor-heading-title{font-size:clamp(42px,5.2vw,56px);}
        body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p,
        body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p{font-size:15px;}
        body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{height:500px;}
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{width:190px!important;}
      }
      @media(max-width:767px){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{width:calc(100% - 36px);}
        body.page-id-1689 .elementor-1689 .elementor-element-d915512 .elementor-heading-title{font-size:clamp(34px,8.5vw,43px);}
        body.page-id-1689 .elementor-1689 .elementor-element-fab8cec p,
        body.page-id-1689 .elementor-1689 .elementor-element-cfd5bd2 p{font-size:14px;}
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{width:155px!important;min-height:0;padding:13px 14px!important;}
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e:before{display:none;}
      }
      @media(min-width:1101px){
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 .elementor-column > .elementor-element-populated{
          display:block!important;position:relative;min-height:126px;padding:20px 18px 18px 108px!important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-35ddaa78:before,
        body.page-id-1689 .elementor-1689 .elementor-element-109da6cc:before{
          content:"";position:absolute;z-index:1;left:20px;top:50%;transform:translateY(-50%);
          width:68px;height:68px;border-radius:15px;background:#fff5e8;
          box-shadow:inset 0 0 0 1px rgba(233,154,36,.08);
        }
        body.page-id-1689 .elementor-1689 .elementor-element-35ddaa78:after,
        body.page-id-1689 .elementor-1689 .elementor-element-109da6cc:after{
          position:absolute;z-index:2;left:54px;top:50%;transform:translate(-50%,-50%);
          color:#e99a24;font-size:31px;font-weight:700;line-height:1;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-35ddaa78:after{content:"♧";}
        body.page-id-1689 .elementor-1689 .elementor-element-109da6cc:after{content:"◷";}
        body.page-id-1689 .elementor-1689 .elementor-element-36de4c06,
        body.page-id-1689 .elementor-1689 .elementor-element-43d9ecbc,
        body.page-id-1689 .elementor-1689 .elementor-element-15c0a59e,
        body.page-id-1689 .elementor-1689 .elementor-element-47c4e760,
        body.page-id-1689 .elementor-1689 .elementor-element-66b57599,
        body.page-id-1689 .elementor-1689 .elementor-element-7a2b14d5{position:static;display:block;}
      }
      /* Tablet correction: keep the existing photo column visible beside the text. */
      @media(min-width:768px) and (max-width:1024px){
        body.page-id-1689 .elementor-1689 .elementor-element-353843a3 > .elementor-container{
          display:grid!important;grid-template-columns:minmax(0,1.08fr) minmax(0,.92fr)!important;
          align-items:center;gap:24px!important;width:calc(100% - 40px)!important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-96dc369,
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd{
          display:block!important;width:auto!important;max-width:none!important;min-width:0!important;
          flex:none!important;visibility:visible!important;opacity:1!important;transform:none!important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-7567c6fd.elementor-invisible{
          visibility:visible!important;opacity:1!important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-5c79974e img{
          display:block;width:100%;height:440px!important;max-height:none!important;object-fit:cover;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3bdafc1e{
          right:-5px!important;bottom:24px!important;width:164px!important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-d915512 .elementor-heading-title{
          font-size:clamp(36px,4.6vw,46px)!important;
        }
      }
      @media(min-width:768px) and (max-width:860px){
        body.page-id-1689 .elementor-1689 .elementor-element-1acc29b9 > .elementor-container{
          grid-template-columns:1fr!important;
        }
      }
    </style>
    <?php
}, 62 );

/* RAAN_MOBILE_REPAIR_20261212 */
/** Mobile layout repair for the isolated Nigeria market. */
add_action( 'wp_head', function () {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    $is_nigeria_route = '/nigeria' === $request_path || 0 === strpos( $request_path, '/nigeria/' );
    if ( is_admin() || ! $is_nigeria_route ) {
        return;
    }
    ?>
    <style id="raan-nigeria-mobile-repair-20261212">
      /* The original Elementor tablet negative margin pulled the hero under the mobile logo. */
      @media (max-width: 767px) {
        .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 {
          margin-top: 0 !important;
          margin-bottom: 0 !important;
          padding-top: 8px !important;
          padding-bottom: 8px !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 > .elementor-container {
          width: calc(100% - 28px) !important;
          max-width: none !important;
          min-height: 68px;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-8a49921 {
          width: 100% !important;
          max-width: none !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-5733b9e > .elementor-container {
          display: flex !important;
          flex-direction: row !important;
          flex-wrap: nowrap !important;
          align-items: center !important;
          width: 100% !important;
          max-width: none !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-b525ae2 {
          flex: 1 1 auto !important;
          width: calc(100% - 60px) !important;
          min-width: 0 !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-c7026c3 {
          flex: 0 0 60px !important;
          width: 60px !important;
          min-width: 60px !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-7115715 img {
          display: block;
          width: min(100%, 190px) !important;
          max-width: 190px !important;
          max-height: 58px !important;
          height: auto !important;
          object-fit: contain;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-menu-toggle {
          min-width: 44px;
          min-height: 44px;
          margin: 0 !important;
        }

        /* Header social links are moved into the opened mobile navigation by the script below. */
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials {
          display: block !important;
          box-sizing: border-box;
          width: 100% !important;
          margin: 14px 0 0 !important;
          padding: 14px 12px 4px !important;
          border-top: 1px solid rgba(255,255,255,.16);
        }
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials .elementor-social-icons-wrapper {
          display: flex !important;
          flex-wrap: wrap;
          align-items: center;
          justify-content: center;
          gap: 14px !important;
          width: 100%;
        }
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials .elementor-social-icon {
          display: inline-flex !important;
          align-items: center;
          justify-content: center;
          width: 40px !important;
          height: 40px !important;
          margin: 0 !important;
          padding: 0 !important;
          border: 1px solid rgba(16,43,76,.12);
          border-radius: 50%;
          background: #ffffff !important;
          color: #102b4c !important;
        }
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials .elementor-social-icon svg {
          display: block !important;
          width: 18px !important;
          height: 18px !important;
          fill: currentColor !important;
        }
      }

      /* The selector includes its detail panel. Keep both in a vertical flow on narrow phones. */
      #raan-nigeria-service-experience {
        container-name: raan-nigeria-services;
        container-type: inline-size;
      }
      @media (max-width: 767px) {
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-layout {
          grid-template-columns: minmax(0, 1fr) !important;
          gap: 22px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-selector {
          display: flex !important;
          flex-direction: column !important;
          align-items: stretch !important;
          gap: 0 !important;
          width: 100% !important;
          min-width: 0 !important;
          overflow: visible !important;
          padding: 0 !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab,
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab[aria-pressed="true"] {
          flex: 0 0 auto !important;
          width: 100% !important;
          min-width: 0 !important;
          min-height: 76px;
          grid-template-columns: 36px minmax(0, 1fr) 20px !important;
          align-items: center;
          gap: 10px !important;
          padding: 15px 12px !important;
          border: 0;
          border-bottom: 1px solid rgba(255,255,255,.15);
          border-radius: 0;
          scroll-snap-align: none;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-number {
          grid-column: auto !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab-title {
          font-size: 15px !important;
          overflow-wrap: anywhere;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab-sub {
          font-size: 11px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail {
          width: 100%;
          box-sizing: border-box;
          margin: 20px 0 0 !important;
          padding: 0 2px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail h3 {
          font-size: 22px !important;
          line-height: 1.25 !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail p {
          font-size: 14px !important;
          line-height: 1.7 !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual {
          display: block;
          width: 100%;
          min-width: 0;
          min-height: 300px !important;
          height: 320px;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy {
          left: 18px !important;
          right: 18px !important;
          bottom: 24px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy strong {
          max-width: 100%;
          font-size: 27px !important;
          line-height: 1.12 !important;
          overflow-wrap: anywhere;
        }
      }

      /* Container query also covers narrow mobile previews whose outer CSS viewport is wider. */
      @container raan-nigeria-services (max-width: 760px) {
        body.page-id-1689 #raan-nigeria-service-experience {
          padding: 46px 18px 52px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-heading {
          display: block !important;
          margin-bottom: 22px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-title {
          font-size: clamp(30px, 7cqi, 38px) !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-intro {
          max-width: none !important;
          margin: 14px 0 0 !important;
          font-size: 14px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-layout {
          grid-template-columns: minmax(0, 1fr) !important;
          gap: 20px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-selector {
          display: flex !important;
          flex-direction: column !important;
          align-items: stretch !important;
          gap: 0 !important;
          width: 100% !important;
          min-width: 0 !important;
          overflow: visible !important;
          padding: 0 !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab,
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-tab[aria-pressed="true"] {
          flex: 0 0 auto !important;
          width: 100% !important;
          min-width: 0 !important;
          min-height: 76px;
          grid-template-columns: 36px minmax(0, 1fr) 20px !important;
          gap: 10px !important;
          padding: 15px 12px !important;
          border: 0;
          border-bottom: 1px solid rgba(255,255,255,.15);
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-number { grid-column: auto !important; }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail {
          width: 100%;
          box-sizing: border-box;
          margin: 20px 0 0 !important;
          padding: 0 2px !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-detail h3 { font-size: 22px !important; }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual {
          display: block;
          width: 100%;
          min-width: 0;
          min-height: 300px !important;
          height: 320px;
        }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy { left: 18px !important; right: 18px !important; bottom: 24px !important; }
        body.page-id-1689 #raan-nigeria-service-experience .raan-sx-visual-copy strong { max-width: 100%; font-size: 27px !important; overflow-wrap: anywhere; }
      }

      /* Keep the existing footer social links visible, with legible SVG marks on touch screens. */
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-b084795 {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-b084795 .elementor-social-icons-wrapper {
        display: flex !important;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-b084795 .elementor-grid-item {
        display: inline-flex !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-b084795 .elementor-social-icon {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        flex: 0 0 42px;
        margin: 0 !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-b084795 .elementor-social-icon svg {
        display: block !important;
        width: 18px !important;
        height: 18px !important;
        fill: currentColor !important;
      }
    

      /* RAAN_MOBILE_HEADER_SOCIALS_V2_20261212: visible, usable mobile header. */
      @media (max-width: 767px) {
        html,
        body.raan-nigeria-market-page {
          width: 100% !important;
          min-width: 0 !important;
          max-width: 100vw !important;
          overflow-x: hidden !important;
        }
        body.raan-nigeria-market-page #content,
        body.raan-nigeria-market-page .page-content,
        body.raan-nigeria-market-page .elementor-1689,
        body.raan-nigeria-market-page .ekit-template-content-header,
        body.raan-nigeria-market-page .elementor-1687 {
          box-sizing: border-box !important;
          width: 100% !important;
          min-width: 0 !important;
          max-width: 100vw !important;
        }
        .ekit-template-content-header,
        .ekit-template-content-header .elementor-1687,
        .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 {
          box-sizing: border-box !important;
          width: 100% !important;
          max-width: 100vw !important;
          background-color: #102b4c !important;
        }
        .ekit-template-content-header {
          position: relative !important;
          z-index: 99990 !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 {
          margin: 0 !important;
          padding: 8px 0 !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 > .elementor-container {
          box-sizing: border-box !important;
          width: calc(100% - 28px) !important;
          min-width: 0 !important;
          max-width: 100% !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-8a49921,
        .ekit-template-content-header .elementor-1687 .elementor-element-8a49921 > .elementor-element-populated,
        .ekit-template-content-header .elementor-1687 .elementor-element-5733b9e,
        .ekit-template-content-header .elementor-1687 .elementor-element-5733b9e > .elementor-container {
          box-sizing: border-box !important;
          width: 100% !important;
          min-width: 0 !important;
          max-width: 100% !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-5733b9e > .elementor-container {
          display: flex !important;
          flex-direction: row !important;
          flex-wrap: nowrap !important;
          align-items: center !important;
          justify-content: space-between !important;
          column-gap: 8px !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-c7026c3 {
          order: 1 !important;
          flex: 0 0 44px !important;
          width: 44px !important;
          min-width: 44px !important;
          max-width: 44px !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-b525ae2 {
          order: 2 !important;
          flex: 1 1 auto !important;
          width: auto !important;
          min-width: 0 !important;
          max-width: none !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-7115715,
        .ekit-template-content-header .elementor-1687 .elementor-element-7115715 > .elementor-widget-container {
          box-sizing: border-box !important;
          width: 100% !important;
          min-width: 0 !important;
          max-width: 100% !important;
          text-align: center !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-7115715 img {
          display: block !important;
          width: min(100%, 190px) !important;
          max-width: 190px !important;
          max-height: 58px !important;
          height: auto !important;
          margin: 0 auto !important;
          object-fit: contain;
          filter: brightness(0) invert(1);
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 {
          width: 44px !important;
          min-width: 44px !important;
          max-width: 44px !important;
          margin: 0 !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-menu-toggle {
          display: flex !important;
          align-items: center !important;
          justify-content: center !important;
          box-sizing: border-box !important;
          width: 44px !important;
          min-width: 44px !important;
          max-width: 44px !important;
          height: 44px !important;
          min-height: 44px !important;
          margin: 0 !important;
          padding: 0 !important;
          border: 0 !important;
          border-radius: 10px !important;
          background: #e99a22 !important;
          color: #102b4c !important;
          cursor: pointer;
          box-shadow: 0 2px 7px rgba(0,0,0,.18);
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-menu-toggle i {
          display: none !important;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-menu-toggle::before {
          content: "";
          display: block;
          width: 21px;
          height: 16px;
          background: linear-gradient(#102b4c,#102b4c) 0 0/100% 2px no-repeat,
                      linear-gradient(#102b4c,#102b4c) 0 7px/100% 2px no-repeat,
                      linear-gradient(#102b4c,#102b4c) 0 14px/100% 2px no-repeat;
        }
        .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-menu-toggle[aria-expanded="true"]::before {
          content: "×";
          width: auto;
          height: auto;
          background: none;
          color: #102b4c;
          font: 30px/1 Arial, sans-serif;
        }
        /* Keep the existing social accounts visible beside the logo, not inside a closed menu. */
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials {
          display: block !important;
          order: 3 !important;
          flex: 0 0 104px !important;
          width: 104px !important;
          min-width: 104px !important;
          max-width: 104px !important;
          margin: 0 !important;
          padding: 0 !important;
          border: 0 !important;
          visibility: visible !important;
          opacity: 1 !important;
        }
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials .elementor-social-icons-wrapper {
          display: flex !important;
          flex-direction: row !important;
          flex-wrap: nowrap !important;
          align-items: center !important;
          justify-content: flex-end !important;
          gap: 6px !important;
          width: 100% !important;
          margin: 0 !important;
          padding: 0 !important;
        }
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials .elementor-grid-item {
          display: inline-flex !important;
          flex: 0 0 30px !important;
          width: 30px !important;
          min-width: 30px !important;
          max-width: 30px !important;
          margin: 0 !important;
          padding: 0 !important;
        }
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials a.elementor-social-icon {
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          box-sizing: border-box !important;
          flex: 0 0 30px !important;
          width: 30px !important;
          min-width: 30px !important;
          max-width: 30px !important;
          height: 30px !important;
          min-height: 30px !important;
          max-height: 30px !important;
          margin: 0 !important;
          padding: 0 !important;
          border: 1px solid rgba(255,255,255,.45) !important;
          border-radius: 50% !important;
          background: #ffffff !important;
          color: #102b4c !important;
        }
        .ekit-template-content-header .elementor-1687 .raan-mobile-header-socials a.elementor-social-icon svg {
          display: block !important;
          width: 15px !important;
          height: 15px !important;
          fill: currentColor !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-section,
        body.page-id-1689 .elementor-1689 .elementor-section > .elementor-container {
          box-sizing: border-box !important;
          width: 100% !important;
          min-width: 0 !important;
          max-width: 100% !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-column,
        body.page-id-1689 .elementor-1689 .elementor-widget-wrap {
          box-sizing: border-box !important;
          min-width: 0 !important;
          max-width: 100% !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3fe76f1f {
          width: 100% !important;
          max-width: 100% !important;
          overflow: hidden !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3fe76f1f .elementor-background-slideshow,
        body.page-id-1689 .elementor-1689 .elementor-element-3fe76f1f .elementor-background-slideshow__slide,
        body.page-id-1689 .elementor-1689 .elementor-element-3fe76f1f .elementor-background-slideshow__slide__image {
          width: 100% !important;
          max-width: 100% !important;
        }
        body.page-id-1689 #raan-nigeria-service-experience {
          box-sizing: border-box !important;
          width: 100% !important;
          min-width: 0 !important;
          max-width: 100% !important;
        }
      }
</style>
    <?php
}, 110 );

/** Keep the existing Facebook, Instagram and LinkedIn links directly in the mobile header row. */
add_action( 'wp_footer', function () {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    $is_nigeria_route = '/nigeria' === $request_path || 0 === strpos( $request_path, '/nigeria/' );
    if ( is_admin() || ! $is_nigeria_route ) {
        return;
    }
    ?>
    <script id="raan-nigeria-mobile-social-links-20261212">
    (function () {
      var header = document.querySelector('.ekit-template-content-header .elementor-1687');
      if (!header) return;
      var widget = header.querySelector('.elementor-element-55b685a');
      var row = header.querySelector('.elementor-element-5733b9e > .elementor-container');
      if (!widget || !row || !widget.parentNode) return;
      var originalParent = widget.parentNode;
      var marker = document.createComment('Raa Nigeria social-icons original position');
      originalParent.insertBefore(marker, widget);
      var mobileQuery = window.matchMedia('(max-width: 767px)');
      function syncSocialLinks() {
        if (mobileQuery.matches) {
          widget.classList.add('raan-mobile-header-socials');
          if (widget.parentNode !== row) row.appendChild(widget);
        } else if (marker.parentNode) {
          widget.classList.remove('raan-mobile-header-socials');
          if (widget.parentNode !== originalParent) {
            marker.parentNode.insertBefore(widget, marker.nextSibling);
          }
        }
      }
      syncSocialLinks();
      if (mobileQuery.addEventListener) {
        mobileQuery.addEventListener('change', syncSocialLinks);
      } else if (mobileQuery.addListener) {
        mobileQuery.addListener(syncSocialLinks);
      }
    })();
    </script>
    <?php
}, 110 );

