<?php
/**
 * Plugin Name: Raa Header Social Icon Consistency
 * Description: Matches desktop header social icon treatment to the approved footer style across all site headers.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_head', static function () {
    if ( is_admin() ) {
        return;
    }
    ?>
    <style id="raan-header-social-consistency-20261212">
      /* Desktop header social links: use the same 42px white circles and navy SVG marks as the footer. */
      @media (min-width: 768px) {
        .ekit-template-content-header .elementor-widget-social-icons,
        .elementor-location-header .elementor-widget-social-icons,
        header .elementor-widget-social-icons {
          --icon-size: 16px !important;
          --icon-padding: 0px !important;
          --grid-column-gap: 8px !important;
          --grid-row-gap: 0px !important;
          text-align: center !important;
        }

        .ekit-template-content-header .elementor-widget-social-icons .elementor-social-icons-wrapper,
        .elementor-location-header .elementor-widget-social-icons .elementor-social-icons-wrapper,
        header .elementor-widget-social-icons .elementor-social-icons-wrapper {
          display: flex !important;
          flex-direction: row !important;
          flex-wrap: nowrap !important;
          align-items: center !important;
          justify-content: center !important;
          gap: 8px !important;
        }

        .ekit-template-content-header .elementor-widget-social-icons .elementor-grid-item,
        .elementor-location-header .elementor-widget-social-icons .elementor-grid-item,
        header .elementor-widget-social-icons .elementor-grid-item {
          display: inline-flex !important;
          flex: 0 0 42px !important;
          width: 42px !important;
          min-width: 42px !important;
          max-width: 42px !important;
          margin: 0 !important;
          padding: 0 !important;
        }

        .ekit-template-content-header .elementor-widget-social-icons a.elementor-social-icon,
        .elementor-location-header .elementor-widget-social-icons a.elementor-social-icon,
        header .elementor-widget-social-icons a.elementor-social-icon {
          display: inline-flex !important;
          align-items: center !important;
          justify-content: center !important;
          box-sizing: border-box !important;
          flex: 0 0 42px !important;
          width: 42px !important;
          min-width: 42px !important;
          max-width: 42px !important;
          height: 42px !important;
          min-height: 42px !important;
          max-height: 42px !important;
          margin: 0 !important;
          padding: 0 !important;
          border: 1px solid rgba(21, 54, 90, .08) !important;
          border-radius: 50% !important;
          background: #ffffff !important;
          color: #17395f !important;
          box-shadow: 0 5px 14px rgba(21, 54, 90, .08) !important;
          font-size: 16px !important;
          line-height: 1 !important;
          transition: background .18s ease, color .18s ease, transform .18s ease !important;
        }

        .ekit-template-content-header .elementor-widget-social-icons a.elementor-social-icon i,
        .elementor-location-header .elementor-widget-social-icons a.elementor-social-icon i,
        header .elementor-widget-social-icons a.elementor-social-icon i {
          color: currentColor !important;
          font-size: 16px !important;
          line-height: 1 !important;
        }

        .ekit-template-content-header .elementor-widget-social-icons a.elementor-social-icon svg,
        .elementor-location-header .elementor-widget-social-icons a.elementor-social-icon svg,
        header .elementor-widget-social-icons a.elementor-social-icon svg {
          display: block !important;
          width: 16px !important;
          height: 16px !important;
          fill: currentColor !important;
        }

        .ekit-template-content-header .elementor-widget-social-icons a.elementor-social-icon:hover,
        .elementor-location-header .elementor-widget-social-icons a.elementor-social-icon:hover,
        header .elementor-widget-social-icons a.elementor-social-icon:hover {
          background: #ed922b !important;
          color: #ffffff !important;
          transform: translateY(-3px);
        }
      }
    </style>
    <?php
}, 120 );
