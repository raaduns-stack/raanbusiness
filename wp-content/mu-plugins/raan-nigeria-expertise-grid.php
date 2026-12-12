<?php
/**
 * Plugin Name: Raa Nigeria Expertise Grid
 * Description: Nigeria homepage expertise section presentation; preserves Elementor content, images and links.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', function () {
    if ( is_admin() || ! is_page( 1689 ) ) {
        return;
    }
    ?>
    <style id="raan-nigeria-expertise-grid">
      /* Scope all presentation changes to the existing Nigeria expertise section. */
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db {
        padding: 76px 0 88px !important;
        background: linear-gradient(180deg, #ffffff 0%, #f7f9fc 100%) !important;
        overflow: hidden;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container {
        width: calc(100% - 64px) !important;
        max-width: 1480px !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container > .elementor-column,
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container > .elementor-column > .elementor-widget-wrap {
        width: 100% !important;
        max-width: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container > .elementor-column > .elementor-widget-wrap {
        display: grid !important;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
        align-items: stretch;
        counter-reset: raan-service;
      }

      /* Existing heading row becomes the full-width section introduction. */
      body.page-id-1689 .elementor-1689 .elementor-element-1e1b8309 {
        grid-column: 1 / -1;
        width: 100% !important;
        margin: 0 0 12px !important;
        padding: 0 !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1e1b8309 > .elementor-container {
        display: block !important;
        width: 100% !important;
        max-width: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-7006e3d {
        width: 100% !important;
        max-width: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 {
        display: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3ec85d1d .elementor-heading-title {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        margin: 0 0 14px;
        color: #dc861b !important;
        font-size: 13px !important;
        line-height: 1.4;
        font-weight: 800 !important;
        letter-spacing: .13em;
        text-transform: uppercase;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3ec85d1d .elementor-heading-title:before {
        content: "";
        display: inline-block;
        width: 31px;
        height: 3px;
        background: #e99421;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-4010171b .elementor-heading-title {
        max-width: 850px;
        margin: 0;
        color: #102b4c !important;
        font-size: clamp(40px, 4.1vw, 60px) !important;
        font-weight: 800 !important;
        line-height: 1.04 !important;
        letter-spacing: -.052em;
      }

      /* Flatten the three existing Elementor rows into one eight-card grid.
         The original card columns and all their widgets remain untouched. */
      body.page-id-1689 .elementor-1689 .elementor-element-840c747,
      body.page-id-1689 .elementor-1689 .elementor-element-840c751,
      body.page-id-1689 .elementor-1689 .elementor-element-150e6db,
      body.page-id-1689 .elementor-1689 .elementor-element-840c747 > .elementor-container,
      body.page-id-1689 .elementor-1689 .elementor-element-840c751 > .elementor-container,
      body.page-id-1689 .elementor-1689 .elementor-element-150e6db > .elementor-container {
        display: contents !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6 {
        display: flex !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        align-self: stretch;
        counter-increment: raan-service;
        visibility: visible !important;
        opacity: 1 !important;
        transform: none !important;
        animation: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6 > .elementor-widget-wrap {
        display: flex !important;
        flex: 1 1 auto;
        flex-direction: column;
        min-width: 0;
        height: 100%;
        padding: 0 !important;
        overflow: hidden;
        border: 1px solid #e5eaf0;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 7px 22px rgba(16, 43, 76, .075);
        transition: transform .24s ease, box-shadow .24s ease, border-color .24s ease;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6:hover > .elementor-widget-wrap {
        transform: translateY(-5px);
        border-color: rgba(233, 148, 33, .55);
        box-shadow: 0 15px 34px rgba(16, 43, 76, .13);
      }

      /* Consistent original-photo crop and restrained hover zoom. */
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image {
        flex: 0 0 auto;
        width: 100%;
        margin: 0 !important;
        overflow: hidden;
        background: #edf1f5;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image .elementor-widget-container {
        width: 100%;
        height: 184px;
        overflow: hidden;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image img {
        display: block;
        width: 100% !important;
        height: 184px !important;
        max-width: none !important;
        object-fit: cover;
        object-position: center;
        transition: transform .55s cubic-bezier(.2,.7,.2,1);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c:hover img,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6:hover img,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15:hover img,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a:hover img,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa:hover img,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753:hover img,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34:hover img,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6:hover img {
        transform: scale(1.045);
      }

      /* Numbered service identity, original title and original description. */
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-icon-box {
        flex: 1 1 auto;
        margin: 0 !important;
        padding: 17px 19px 8px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-wrapper,
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-content {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        height: 100%;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        margin: 0 0 10px !important;
        color: #102b4c !important;
        font-size: 19px !important;
        line-height: 1.25 !important;
        font-weight: 750 !important;
        letter-spacing: -.035em;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title:before {
        content: counter(raan-service, decimal-leading-zero);
        flex: 0 0 auto;
        color: #e48719;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.02em;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title:after {
        content: "";
        flex: 0 0 34px;
        height: 1px;
        background: #e9a34b;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-description {
        margin: 0 !important;
        color: #667386 !important;
        font-size: 14px !important;
        line-height: 1.65 !important;
        font-weight: 400;
      }

      /* Convert the existing Elementor buttons into quiet editorial links. */
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button {
        flex: 0 0 auto;
        width: auto !important;
        margin: auto 0 0 !important;
        padding: 0 19px 19px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button .elementor-button {
        display: inline-flex !important;
        align-items: center;
        gap: 10px;
        width: auto !important;
        min-height: 0;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        color: #d97812 !important;
        font-size: 14px !important;
        line-height: 1.4;
        font-weight: 750 !important;
        text-decoration: none !important;
        transition: color .2s ease, gap .2s ease;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button .elementor-button:after {
        content: "→";
        font-size: 20px;
        line-height: 1;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button .elementor-button:hover {
        gap: 15px;
        color: #102b4c !important;
      }

      @media (max-width: 1100px) {
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db {
          padding: 64px 0 72px !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container {
          width: calc(100% - 44px) !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container > .elementor-column > .elementor-widget-wrap {
          grid-template-columns: repeat(2, minmax(0, 1fr));
          gap: 19px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-4010171b .elementor-heading-title {
          font-size: clamp(38px, 5vw, 52px) !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image .elementor-widget-container,
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image img {
          height: 200px !important;
        }
      }
      @media (max-width: 640px) {
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db {
          padding: 52px 0 60px !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container {
          width: calc(100% - 32px) !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container > .elementor-column > .elementor-widget-wrap {
          grid-template-columns: minmax(0, 1fr);
          gap: 17px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-4010171b .elementor-heading-title {
          font-size: clamp(34px, 9vw, 43px) !important;
          line-height: 1.08 !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-3ec85d1d .elementor-heading-title {
          font-size: 12px !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image .elementor-widget-container,
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image img {
          height: 218px !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-icon-box {
          padding: 17px 18px 8px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title {
          font-size: 19px !important;
        }
      }
      @media (prefers-reduced-motion: reduce) {
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db *,
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db *:before,
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db *:after {
          transition: none !important;
          animation: none !important;
        }
      }

      /* Visual refinement pass: retain four columns, improve hierarchy and finish. */
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db {
        background: #f7f8fa !important;
        padding-top: 68px !important;
        padding-bottom: 78px !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container > .elementor-column > .elementor-widget-wrap {
        column-gap: 20px !important;
        row-gap: 24px !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6 > .elementor-widget-wrap {
        border: 1px solid #e9edf2;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(16, 43, 76, .045);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34:hover > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6:hover > .elementor-widget-wrap {
        transform: translateY(-3px);
        border-color: rgba(217, 120, 18, .35);
        box-shadow: 0 12px 26px rgba(16, 43, 76, .085);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image .elementor-widget-container,
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image img {
        height: 196px !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-icon-box {
        padding: 18px 20px 12px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title {
        display: block;
        margin: 0 0 11px !important;
        font-size: 18px !important;
        line-height: 1.3 !important;
        letter-spacing: -.025em;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title:before {
        display: block;
        margin: 0 0 7px;
        color: #d78320;
        font-size: 11px;
        line-height: 1;
        font-weight: 800;
        letter-spacing: .12em;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title:after {
        display: none;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-description {
        color: #687587 !important;
        font-size: 14px !important;
        line-height: 1.7 !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button {
        padding: 12px 20px 18px;
        border-top: 1px solid #f0f2f5;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button .elementor-button {
        color: #c97619 !important;
        font-size: 13px !important;
        font-weight: 700 !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-3ec85d1d .elementor-heading-title {
        margin-bottom: 12px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-4010171b .elementor-heading-title {
        font-size: clamp(38px, 3.8vw, 54px) !important;
        letter-spacing: -.045em;
      }
      @media (max-width: 1100px) {
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db {
          padding-top: 60px !important;
          padding-bottom: 68px !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image .elementor-widget-container,
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image img {
          height: 205px !important;
        }
      }
      @media (max-width: 640px) {
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db {
          padding-top: 48px !important;
          padding-bottom: 54px !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image .elementor-widget-container,
        body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-image img {
          height: 220px !important;
        }
      }

      /* Approved visual direction: warm gradient, editorial intro and image-overlap badges. */
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
          radial-gradient(ellipse at 100% 0%, rgba(242, 166, 91, .15) 0%, rgba(242, 166, 91, 0) 38%),
          radial-gradient(ellipse at 0% 100%, rgba(230, 145, 74, .10) 0%, rgba(230, 145, 74, 0) 34%),
          linear-gradient(135deg, #fffdf9 0%, #fbf8f4 48%, #f7f9fc 100%) !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db:before,
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db:after {
        content: "";
        position: absolute;
        z-index: 0;
        pointer-events: none;
        border: 1px solid rgba(226, 145, 66, .12);
        border-radius: 50%;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db:before {
        width: 620px;
        height: 620px;
        top: -390px;
        right: -160px;
        box-shadow: 0 0 0 42px rgba(226,145,66,.035), 0 0 0 86px rgba(226,145,66,.025);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db:after {
        width: 500px;
        height: 500px;
        bottom: -390px;
        left: -180px;
        box-shadow: 0 0 0 38px rgba(226,145,66,.03), 0 0 0 78px rgba(226,145,66,.02);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db > .elementor-container {
        position: relative;
        z-index: 1;
      }

      /* Use the existing empty second heading column for the approved supporting statement. */
      body.page-id-1689 .elementor-1689 .elementor-element-1e1b8309 {
        display: block !important;
        grid-column: 1 / -1;
        width: 100% !important;
        margin-bottom: 18px !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-1e1b8309 > .elementor-container {
        display: grid !important;
        grid-template-columns: minmax(0, 1.05fr) minmax(300px, .95fr);
        align-items: center;
        gap: 44px;
        width: 100% !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-7006e3d,
      body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 {
        display: block !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0 !important;
        visibility: visible !important;
        opacity: 1 !important;
        transform: none !important;
        animation: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 > .elementor-widget-wrap {
        display: flex !important;
        align-items: center;
        min-height: 82px;
        padding: 0 0 0 28px !important;
        border-left: 2px solid #e88c26;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 > .elementor-widget-wrap:before {
        content: "Practical, compliant and strategic legal and business solutions that help entrepreneurs and organisations launch, grow and operate with confidence.";
        display: block;
        max-width: 540px;
        color: #45536a;
        font-size: clamp(16px, 1.35vw, 20px);
        font-weight: 450;
        line-height: 1.55;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-4010171b .elementor-heading-title {
        max-width: 700px;
        font-size: clamp(38px, 3.6vw, 54px) !important;
        line-height: 1.04 !important;
        letter-spacing: -.05em;
      }

      /* Place numbered pills across the lower image edge, matching the approved reference. */
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6 {
        position: relative !important;
        overflow: visible !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34 > .elementor-widget-wrap,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6 > .elementor-widget-wrap {
        position: relative;
        border-radius: 18px;
        background: rgba(255,255,255,.96);
        box-shadow: 0 10px 28px rgba(24, 42, 67, .085);
      }
      /* The badge is anchored to the service column itself, not the text widget. */
      body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c:before,
      body.page-id-1689 .elementor-1689 .elementor-element-b3094b6:before,
      body.page-id-1689 .elementor-1689 .elementor-element-0d02f15:before,
      body.page-id-1689 .elementor-1689 .elementor-element-f5a480a:before,
      body.page-id-1689 .elementor-1689 .elementor-element-f1509fa:before,
      body.page-id-1689 .elementor-1689 .elementor-element-86b3753:before,
      body.page-id-1689 .elementor-1689 .elementor-element-1244f34:before,
      body.page-id-1689 .elementor-1689 .elementor-element-863d2b6:before {
        content: counter(raan-service, decimal-leading-zero);
        position: absolute;
        top: 174px;
        left: 19px;
        z-index: 5;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 43px;
        border: 3px solid rgba(255,255,255,.98);
        border-radius: 13px;
        background: #fff0df;
        color: #d86f0c;
        font-size: 16px;
        font-weight: 850;
        letter-spacing: -.02em;
        box-shadow: 0 4px 12px rgba(25, 42, 62, .08);
        pointer-events: none;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title:before {
        content: none !important;
        display: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-icon-box {
        padding: 34px 20px 12px !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-icon-box-title {
        position: static;
        margin: 0 0 10px !important;
        font-size: 18px !important;
        line-height: 1.28 !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button {
        padding: 12px 20px 18px !important;
        border-top: 1px solid rgba(223, 227, 233, .9);
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button .elementor-button {
        display: inline-flex !important;
        align-items: center;
        gap: 12px;
        color: #df7410 !important;
        font-size: 14px !important;
        font-weight: 750 !important;
        text-decoration: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button .elementor-button:after {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff0df;
        content: "→";
        font-size: 19px;
        line-height: 1;
        transition: transform .2s ease, background .2s ease;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-446c69db .elementor-widget-button .elementor-button:hover:after {
        transform: translateX(3px);
        background: #ffe3c3;
      }

      @media (max-width: 1100px) {
        body.page-id-1689 .elementor-1689 .elementor-element-1e1b8309 > .elementor-container {
          grid-template-columns: minmax(0, 1fr) minmax(250px, .9fr);
          gap: 26px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 > .elementor-widget-wrap {
          padding-left: 20px !important;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 > .elementor-widget-wrap:before {
          font-size: 16px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c:before,
        body.page-id-1689 .elementor-1689 .elementor-element-b3094b6:before,
        body.page-id-1689 .elementor-1689 .elementor-element-0d02f15:before,
        body.page-id-1689 .elementor-1689 .elementor-element-f5a480a:before,
        body.page-id-1689 .elementor-1689 .elementor-element-f1509fa:before,
        body.page-id-1689 .elementor-1689 .elementor-element-86b3753:before,
        body.page-id-1689 .elementor-1689 .elementor-element-1244f34:before,
        body.page-id-1689 .elementor-1689 .elementor-element-863d2b6:before {
          top: 183px;
        }
      }
      @media (max-width: 640px) {
        body.page-id-1689 .elementor-1689 .elementor-element-1e1b8309 > .elementor-container {
          grid-template-columns: minmax(0, 1fr);
          gap: 18px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-a9f4d0c:before,
        body.page-id-1689 .elementor-1689 .elementor-element-b3094b6:before,
        body.page-id-1689 .elementor-1689 .elementor-element-0d02f15:before,
        body.page-id-1689 .elementor-1689 .elementor-element-f5a480a:before,
        body.page-id-1689 .elementor-1689 .elementor-element-f1509fa:before,
        body.page-id-1689 .elementor-1689 .elementor-element-86b3753:before,
        body.page-id-1689 .elementor-1689 .elementor-element-1244f34:before,
        body.page-id-1689 .elementor-1689 .elementor-element-863d2b6:before {
          top: 198px;
        }
      }

      /* Ensure the empty Elementor heading column is visibly rendered. */
      body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 {
        display: flex !important;
        align-items: center !important;
        visibility: visible !important;
        opacity: 1 !important;
        transform: none !important;
        animation: none !important;
        min-height: 100px;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 > .elementor-widget-wrap {
        display: none !important;
      }
      body.page-id-1689 .elementor-1689 .elementor-element-783d64e3:before {
        content: "Practical, compliant and strategic legal and business solutions that help entrepreneurs and organisations launch, grow and operate with confidence.";
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        width: 100%;
        max-width: 540px;
        padding: 8px 0 8px 28px;
        border-left: 2px solid #e88c26;
        color: #45536a;
        font-size: clamp(16px, 1.35vw, 20px);
        font-weight: 450;
        line-height: 1.55;
      }
      @media (max-width: 1100px) {
        body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 {
          min-height: 84px;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-783d64e3:before {
          padding-left: 20px;
          font-size: 16px;
        }
      }
      @media (max-width: 640px) {
        body.page-id-1689 .elementor-1689 .elementor-element-783d64e3 {
          min-height: 0;
        }
        body.page-id-1689 .elementor-1689 .elementor-element-783d64e3:before {
          padding-left: 16px;
          font-size: 15px;
          line-height: 1.5;
        }
      }
    </style>
    <?php
}, 70 );
