<?php
/**
 * Plugin Name: Raa Nigeria Footer Design
 * Description: Light editorial footer styling for the Nigeria market footer only.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'body_class', function ( $classes ) {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    if ( '/nigeria' === $request_path || 0 === strpos( $request_path, '/nigeria/' ) ) {
        $classes[] = 'raan-nigeria-market-page';
    }
    return $classes;
}, 20 );

add_action( 'wp_head', function () {
    $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $request_path = is_string( $request_path ) ? untrailingslashit( $request_path ) : '/';
    $is_nigeria_route = '/nigeria' === $request_path || 0 === strpos( $request_path, '/nigeria/' );
    if ( is_admin() || ! $is_nigeria_route ) { return; }
    ?>
    <style id="raan-nigeria-footer-design">
      /* Keep the newsletter band and its form untouched; modernise the footer beneath it. */
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-77cac9da {
        position: relative;
        overflow: hidden;
        padding: 0 0 22px !important;
        background:
          radial-gradient(ellipse at 0% 0%, rgba(244,164,91,.13), transparent 34%),
          radial-gradient(ellipse at 100% 100%, rgba(244,164,91,.12), transparent 32%),
          linear-gradient(135deg,#fffdf9 0%,#ffffff 52%,#fbf8f4 100%) !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-77cac9da > .elementor-background-overlay { display:none !important; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-77cac9da > .elementor-container {
        width: min(100% - 64px, 1500px) !important;
        max-width: 1500px !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-6c3f1f0d {
        width:100% !important;
        max-width:none !important;
        padding:70px 0 54px !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-6c3f1f0d > .elementor-container {
        display:grid !important;
        grid-template-columns:minmax(0,1.08fr) minmax(0,1.05fr) minmax(0,.82fr) minmax(0,1.18fr);
        gap:34px;
        align-items:stretch;
        width:100% !important;
        max-width:none !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-6c3f1f0d > .elementor-container > .elementor-column {
        width:auto !important;
        max-width:none !important;
        min-width:0 !important;
        margin:0 !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-1d57f331,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-56c0922d,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-49bb2970 {
        padding-left:30px !important;
        border-left:1px solid rgba(20,48,79,.12);
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-7029ca4f > .elementor-widget-wrap,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-1d57f331 > .elementor-widget-wrap,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-56c0922d > .elementor-widget-wrap,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-49bb2970 > .elementor-widget-wrap {
        align-content:start;
      }

      /* Brand column */
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-652568a5 img {
        display:block;
        width:100% !important;
        max-width:300px !important;
        height:auto !important;
        margin:0 0 22px;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-68902d78 p {
        margin:0 0 26px;
        color:#697586;
        font-size:15px;
        line-height:1.75;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-65ff2a46 {
        display:inline-block;
        max-width:100%;
        padding:13px 18px !important;
        border:1px solid rgba(230,139,39,.18);
        border-radius:18px;
        background:linear-gradient(110deg,#fff5e9,#fffaf4);
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-65ff2a46 .elementor-icon { color:#e58a22 !important; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-65ff2a46 .elementor-icon-box-title { color:#657184; font-size:13px; font-weight:500; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-65ff2a46 .elementor-icon-box-description { color:#15365a; font-size:19px; font-weight:750; line-height:1.3; }

      /* Column headings and navigation */
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5fea9da2 .elementor-heading-title,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5b8cf020 .elementor-heading-title,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5e1d924a .elementor-heading-title {
        margin:0 0 20px;
        color:#15365a;
        font-size:21px;
        font-weight:750;
        letter-spacing:-.025em;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5fea9da2 .elementor-heading-title:before,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5b8cf020 .elementor-heading-title:before,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5e1d924a .elementor-heading-title:before {
        display:inline-block;
        width:7px;
        height:7px;
        margin:0 11px 3px 0;
        border-radius:2px;
        background:#ed922b;
        content:"";
        transform:rotate(45deg);
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-fe3271e .elementor-icon-list-items,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-559fea4 .elementor-icon-list-items { margin:0; padding:0; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-fe3271e .elementor-icon-list-item,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-559fea4 .elementor-icon-list-item {
        padding:0 0 9px;
        margin:0 0 9px;
        border-bottom:1px solid rgba(21,54,90,.09);
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-fe3271e .elementor-icon-list-item:last-child,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-559fea4 .elementor-icon-list-item:last-child { border-bottom:0; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-fe3271e a,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-559fea4 a {
        display:flex;
        align-items:center;
        gap:10px;
        color:#687486 !important;
        font-size:14px;
        line-height:1.45;
        transition:color .18s ease, transform .18s ease;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-fe3271e a:hover,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-559fea4 a:hover { color:#d87918 !important; transform:translateX(3px); }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-fe3271e .elementor-icon-list-icon,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-559fea4 .elementor-icon-list-icon { color:#e58a22 !important; }

      /* Offices, email and social channels */
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-3fedfdc1 .elementor-heading-title {
        color:#687486;
        font-size:14px;
        font-weight:450;
        line-height:1.75;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-3fedfdc1 strong { color:#18395d; font-weight:750; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-24dbe02 { margin:22px 0 16px; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-24dbe02 .elementor-icon { color:#e58a22 !important; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-24dbe02 .elementor-icon-box-title { color:#87909c; font-size:12px; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-24dbe02 .elementor-icon-box-description,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-24dbe02 .elementor-icon-box-description a {
        color:#18395d !important;
        font-size:16px;
        font-weight:750;
        overflow-wrap:anywhere;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-b084795 { margin-top:18px; }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-b084795 .elementor-social-icon {
        width:42px;
        height:42px;
        margin-right:8px;
        border:1px solid rgba(21,54,90,.08);
        border-radius:50%;
        background:#fff !important;
        color:#17395f !important;
        box-shadow:0 5px 14px rgba(21,54,90,.08);
        transition:background .18s ease,color .18s ease,transform .18s ease;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-b084795 .elementor-social-icon:hover {
        background:#ed922b !important;
        color:#fff !important;
        transform:translateY(-3px);
      }

      /* Copyright and legal links */
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-397b9875 {
        padding:22px 0 0 !important;
        border-top:1px solid rgba(229,138,34,.55);
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-397b9875 > .elementor-container {
        display:flex !important;
        align-items:center;
        justify-content:space-between;
        gap:22px;
        width:100% !important;
        max-width:none !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-2738e3b3,
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-62d802e3 {
        width:auto !important;
        max-width:none !important;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-101be983 .elementor-heading-title {
        color:#87909c;
        font-size:12px;
        line-height:1.6;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5d299da9 a {
        color:#778292 !important;
        font-size:13px;
        transition:color .18s ease;
      }
      body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5d299da9 a:hover { color:#d87918 !important; }

      @media (max-width:1100px) {
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-6c3f1f0d > .elementor-container {
          grid-template-columns:repeat(2,minmax(0,1fr));
          gap:34px 28px;
        }
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-56c0922d { border-left:0; padding-left:0 !important; }
      }
      @media (max-width:640px) {
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-77cac9da > .elementor-container { width:calc(100% - 36px) !important; }
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-6c3f1f0d { padding:44px 0 30px !important; }
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-6c3f1f0d > .elementor-container { grid-template-columns:minmax(0,1fr); gap:30px; }
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-1d57f331,
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-56c0922d,
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-49bb2970 { padding:24px 0 0 !important; border-left:0; border-top:1px solid rgba(21,54,90,.12); }
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-397b9875 { padding-top:18px !important; }
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-397b9875 > .elementor-container { flex-direction:column; align-items:flex-start; gap:10px; }
        body.raan-nigeria-market-page .ekit-template-content-footer .elementor-1688 .elementor-element-5d299da9 { text-align:left !important; }
      }
    </style>
    <?php
}, 80 );
