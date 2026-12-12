<?php
/**
 * Plugin Name: Raa Nigeria Shared Header Styling
 * Description: Scoped visual refinement for the isolated Nigeria header; preserves Elementor's native responsive layout.
 */
if ( ! defined( 'ABSPATH' ) ) exit;


/** Recursively detect a photographic/slide/video background in one Elementor section. */
function raan_nigeria_header_element_has_image_background( $element ) {
    if ( ! is_array( $element ) ) {
        return false;
    }

    $settings = isset( $element['settings'] ) && is_array( $element['settings'] )
        ? $element['settings']
        : array();

    foreach ( array( 'background_image', 'background_overlay_image' ) as $image_key ) {
        if ( ! empty( $settings[ $image_key ]['url'] ) || ! empty( $settings[ $image_key ]['id'] ) ) {
            return true;
        }
    }

    if ( ! empty( $settings['background_slideshow_gallery'] ) && is_array( $settings['background_slideshow_gallery'] ) ) {
        return true;
    }

    if ( ! empty( $settings['background_video_link'] ) || ! empty( $settings['background_video_url'] ) ) {
        return true;
    }

    if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
        foreach ( $element['elements'] as $child ) {
            if ( raan_nigeria_header_element_has_image_background( $child ) ) {
                return true;
            }
        }
    }

    return false;
}

/** Only the opening Elementor section determines whether the shared header overlays a hero. */
function raan_nigeria_page_has_opening_image_hero( $page_id ) {
    $raw = get_post_meta( (int) $page_id, '_elementor_data', true );
    if ( ! is_string( $raw ) || '' === $raw ) {
        return false;
    }

    $elements = json_decode( $raw, true );
    if ( ! is_array( $elements ) ) {
        return false;
    }

    foreach ( $elements as $element ) {
        if ( ! is_array( $element ) ) {
            continue;
        }

        $type = isset( $element['elType'] ) ? $element['elType'] : '';
        if ( '' !== $type && ! in_array( $type, array( 'section', 'container' ), true ) ) {
            continue;
        }

        return raan_nigeria_header_element_has_image_background( $element );
    }

    return false;
}

/** Add a shared presentation class to every published page in the Nigeria market. */
function raan_nigeria_header_context_body_class( $classes ) {
    if ( ! is_page() ) {
        return $classes;
    }

    $page_id = (int) get_queried_object_id();
    if ( ! $page_id ) {
        return $classes;
    }

    $page_path = get_page_uri( $page_id );
    if ( ! is_string( $page_path ) || ( 'africa' !== $page_path && 0 !== strpos( $page_path, 'africa/' ) ) ) {
        return $classes;
    }

    $presentation_class = raan_nigeria_page_has_opening_image_hero( $page_id )
        ? 'raan-nigeria-header-image-hero'
        : 'raan-nigeria-header-solid';

    $classes[] = $presentation_class;
    return array_values( array_unique( $classes ) );
}
add_filter( 'body_class', 'raan_nigeria_header_context_body_class', 20 );
add_action( 'wp_head', function () {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    $is_nigeria_route = in_array( $request_path, array( '/nigeria', '/africa' ), true ) || 0 === strpos( $request_path, '/nigeria/' ) || 0 === strpos( $request_path, '/africa/' );
    if ( is_admin() || ! $is_nigeria_route ) return;
    ?>
    <style id="raan-nigeria-shared-header-layout">
      /* Cancel the legacy 85% document zoom on Nigeria mobile pages only.
         The inherited scale was shrinking the complete header to 85% of the viewport. */
      @media (max-width: 767px) {
        html:has(body.raan-nigeria-market-page) {
          zoom: 1 !important;
        }

        /* Force the complete Nigeria page canvas to the emulated mobile viewport.
           Keep every wrapper inside the viewport; do not shrink the document to a percentage width. */
        html:has(body.raan-nigeria-market-page),
        body.raan-nigeria-market-page,
        body.raan-nigeria-market-page #content,
        body.raan-nigeria-market-page .page-content,
        body.raan-nigeria-market-page .elementor-1689,
        body.raan-nigeria-market-page .ekit-template-content-header,
        body.raan-nigeria-market-page .ekit-template-content-footer {
          box-sizing: border-box !important;
          width: 100vw !important;
          max-width: 100vw !important;
          min-width: 0 !important;
          margin-left: 0 !important;
          margin-right: 0 !important;
        }
        body.raan-nigeria-market-page .elementor-1689 .elementor-section,
        body.raan-nigeria-market-page .elementor-1689 .elementor-section > .elementor-container,
        body.raan-nigeria-market-page .elementor-1689 .elementor-column,
        body.raan-nigeria-market-page .elementor-1689 .elementor-widget-wrap {
          box-sizing: border-box !important;
          width: 100% !important;
          max-width: 100vw !important;
          min-width: 0 !important;
          margin-left: 0 !important;
          margin-right: 0 !important;
        }
        body.page-id-1689 .elementor-1689 > .elementor-section.elementor-element-3fe76f1f {
          width: 100vw !important;
          max-width: 100vw !important;
          min-width: 100vw !important;
        }
      }
      /* raan-nigeria-mobile-viewport-full-width-20261212 */
      /* Visual refinement only: preserve Elementor's container, columns, flex and grid layout. */
      .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9{
        background-color:#102b4c!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9 .elementor-icon-box-description,
      .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9 .elementor-icon-box-description a{
        color:#ffffff!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9 .elementor-icon-box-icon .elementor-icon{
        color:#e99a22!important;
      }

      /* Refined contact strip: visual polish only; retain Elementor spacing and layout. */
      .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9{
        border-bottom:1px solid rgba(255,255,255,.14);
        padding-top:8px;
        padding-bottom:8px;
      }
      .ekit-template-content-header .elementor-1687 #raan-market-switcher .raan-market-toggle{
        min-height:44px;
        padding:10px 18px;
        border-radius:8px;
        border:1px solid #e99a22;
        background:#e99a22;
        box-shadow:0 3px 10px rgba(0,0,0,.12);
        font-size:14px;
        font-weight:600;
        transition:background-color .2s ease,border-color .2s ease,box-shadow .2s ease;
      }
      .ekit-template-content-header .elementor-1687 #raan-market-switcher .raan-market-toggle:hover,
      .ekit-template-content-header .elementor-1687 #raan-market-switcher .raan-market-toggle:focus{
        background:#ffffff;
        border-color:#ffffff;
        color:#102b4c;
        box-shadow:0 4px 12px rgba(0,0,0,.14);
      }
      .ekit-template-content-header .elementor-1687 #raan-market-switcher .raan-market-chevron{
        color:inherit;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9 .elementor-icon-box-title,
      .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9 .elementor-icon-box-title a{
        color:#ffffff!important;
        font-weight:600;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9 .elementor-icon-box-description{
        font-size:13px;
        line-height:1.45;
      }

      /* Main Nigeria navigation: clearer hierarchy and restrained interaction states. */
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .elementor-item{
        font-weight:600;
        transition:color .2s ease,background-color .2s ease;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .elementor-item:hover,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .elementor-item:focus,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .elementor-item.elementor-item-active{
        color:#e99a22!important;
      }

      /* Primary action: stronger contrast without changing its position or dimensions. */
      .ekit-template-content-header .elementor-1687 .elementor-element-5764720 .elementor-button{
        background:#e99a22;
        color:#102b4c!important;
        border:1px solid #e99a22;
        border-radius:8px;
        font-weight:700;
        box-shadow:0 4px 12px rgba(16,43,76,.16);
        transition:background-color .2s ease,border-color .2s ease,box-shadow .2s ease,transform .2s ease;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-5764720 .elementor-button:hover,
      .ekit-template-content-header .elementor-1687 .elementor-element-5764720 .elementor-button:focus{
        background:#ffffff;
        border-color:#ffffff;
        color:#102b4c!important;
        box-shadow:0 6px 16px rgba(16,43,76,.2);
        transform:translateY(-1px);
      }

      /* Desktop submenu: compact, legible and visually connected to the Nigeria navigation. */
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu{
        min-width:300px;
        padding:8px;
        background:#ffffff;
        border:1px solid rgba(16,43,76,.08);
        border-radius:12px;
        box-shadow:0 16px 36px rgba(16,43,76,.18);
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu a{
        display:flex;
        align-items:center;
        min-height:42px;
        padding:10px 14px;
        border-radius:7px;
        color:#26384d!important;
        font-size:15px;
        font-weight:500;
        line-height:1.4;
        transition:color .18s ease,background-color .18s ease;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu a:hover,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu a:focus,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu a.highlighted{
        color:#102b4c!important;
        background:#fff4e3;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu .sub-arrow{
        margin-left:auto;
        color:#e99a22;
      }

      /* Header stacking context and overflow: nested menus must escape the header row. */
      .ekit-template-content-header,
      .ekit-template-content-header .elementor-1687,
      .ekit-template-content-header .elementor-1687 .elementor-element-c076a11,
      .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 > .elementor-container,
      .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 .elementor-column,
      .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 .elementor-widget-wrap,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-widget-container,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main{
        overflow:visible!important;
      }
      .ekit-template-content-header{
        position:relative!important;
        z-index:99990!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-c076a11{
        position:relative!important;
        z-index:99990!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0{
        position:relative!important;
        z-index:99999!important;
      }

      /* Keep nested desktop submenus above the hero and fully opaque. */
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main > li,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu > li{
        position:relative;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main > li:hover,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu > li:hover,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main > li:focus-within,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu > li:focus-within{
        z-index:100001!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu .sub-menu{
        position:absolute!important;
        top:0!important;
        left:100%!important;
        z-index:100002!important;
        width:360px!important;
        min-width:320px;
        max-width:calc(100vw - 32px);
        max-height:calc(100vh - 150px);
        overflow-x:hidden!important;
        overflow-y:auto!important;
        overscroll-behavior:contain;
        scrollbar-width:thin;
        box-sizing:border-box;
        margin-left:4px!important;
        padding:8px!important;
        background-color:#ffffff!important;
        opacity:1!important;
        border:1px solid rgba(16,43,76,.08)!important;
        border-radius:12px!important;
        box-shadow:0 16px 36px rgba(16,43,76,.2)!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu .sub-menu a{
        display:block;
        width:100%;
        box-sizing:border-box;
        white-space:normal!important;
        overflow-wrap:break-word;
        line-height:1.45;
      }

      /* Compact the primary action; retain Elementor's existing placement and link. */
      .ekit-template-content-header .elementor-1687 .elementor-element-5764720 .elementor-button{
        min-height:44px;
        padding:11px 22px!important;
        border-radius:8px!important;
        font-size:15px;
        line-height:1.2;
      }

      /* Mobile dropdown refinement; Elementor remains responsible for its behaviour. */
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--dropdown{
        border:1px solid rgba(16,43,76,.08);
        border-radius:10px;
        box-shadow:0 14px 32px rgba(16,43,76,.16);
        overflow:visible!important;
      }
      /* Nested submenu must remain visible outside its parent dropdown. */
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main ul.sub-menu{
        overflow:visible!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main ul.sub-menu li.menu-item-has-children{
        position:relative!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main ul.sub-menu li.menu-item-has-children:hover > ul.sub-menu,
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--main ul.sub-menu li.menu-item-has-children:focus-within > ul.sub-menu{
        display:block!important;
        visibility:visible!important;
        opacity:1!important;
        pointer-events:auto!important;
        position:absolute!important;
        top:0!important;
        left:100%!important;
        z-index:100002!important;
        min-width:300px;
        margin:0 0 0 4px!important;
        padding:8px!important;
        overflow:visible!important;
        background:#ffffff!important;
        border:1px solid rgba(16,43,76,.08)!important;
        border-radius:12px!important;
        box-shadow:0 16px 36px rgba(16,43,76,.2)!important;
      }
      .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-nav-menu--dropdown a{
        min-height:44px;
        padding:12px 16px;
        font-size:15px;
        transition:color .2s ease,background-color .2s ease;
      }
      /* raan-nigeria-header-context-aware: solid navigation when the page has no opening photographic hero. */
      body.raan-nigeria-header-solid .ekit-template-content-header .elementor-1687 .elementor-element-4a20b8a9,
      body.raan-nigeria-header-solid .ekit-template-content-header .elementor-1687 .elementor-element-c076a11{
        margin-top:0!important;
        margin-bottom:0!important;
        background-color:#102b4c!important;
        background-image:none!important;
        position:relative!important;
        z-index:99990!important;
      }
      body.raan-nigeria-header-solid .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 > .elementor-container{
        min-height:92px;
      }
      /* The intake form keeps its own deliberate breathing room below the normal-flow header. */
      body.raan-nigeria-header-solid .raan-gs{
        margin-top:48px!important;
      }

      /* Mobile homepage hero CTA: retain the orange button, remove inherited link underline. */
      @media (max-width:767px){
        body.page-id-1689 .elementor-1689 .elementor-element-38a790b3 a.elementor-button,
        body.page-id-1689 .elementor-1689 .elementor-element-38a790b3 a.elementor-button:hover,
        body.page-id-1689 .elementor-1689 .elementor-element-38a790b3 a.elementor-button:focus{
          display:flex!important;align-items:center;justify-content:center;
          text-decoration:none!important;text-decoration-line:none!important;
          color:#102b4c!important;font-weight:750;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-38a790b3 a.elementor-button *{text-decoration:none!important;}
      }

      @media (prefers-reduced-motion:reduce){
        .ekit-template-content-header .elementor-1687 .elementor-element-a65d3a0 .elementor-item,
        .ekit-template-content-header .elementor-1687 .elementor-element-5764720 .elementor-button{
          transition:none;
        }
      }
    </style>
    <?php
}, 99 );
