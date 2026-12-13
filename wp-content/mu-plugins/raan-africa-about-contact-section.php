<?php
/**
 * Plugin Name: Raa Africa About Contact Section
 * Description: Page-scoped responsive contact and quote section for the Africa About page.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_head', static function () {
    if ( ! is_page( 1691 ) ) {
        return;
    }
    ?>
    <style id="raan-africa-about-contact-section">
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa {
        box-sizing: border-box !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: clamp(42px, 6.2vw, 86px) 22px !important;
        overflow: hidden !important;
        background: #f3f5fa !important;
        background-image: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa > .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa > .elementor-container {
        box-sizing: border-box !important;
        display: block !important;
        width: 100% !important;
        max-width: 1280px !important;
        margin: 0 auto !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-6e31f1f,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-6e31f1f > .elementor-widget-wrap {
        box-sizing: border-box !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2c666fc {
        box-sizing: border-box !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: transparent !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2c666fc > .elementor-container {
        display: grid !important;
        grid-template-columns: minmax(0, .96fr) minmax(0, 1.04fr) !important;
        align-items: stretch !important;
        gap: clamp(18px, 2.2vw, 30px) !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 {
        box-sizing: border-box !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
        border-radius: 26px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 {
        position: relative !important;
        isolation: isolate !important;
        display: flex !important;
        min-height: 650px !important;
        align-items: stretch !important;
        border: 1px solid rgba(255, 255, 255, .12) !important;
        background-color: #102b4c !important;
        background-image:
          linear-gradient(180deg, rgba(7, 25, 48, .96) 0%, rgba(7, 25, 48, .88) 48%, rgba(7, 25, 48, .48) 100%),
          url("https://raanbusiness.com/wp-content/uploads/2026/09/Hero-Skyline-1024x768.jpg") !important;
        background-position: center, center 64% !important;
        background-repeat: no-repeat, no-repeat !important;
        background-size: cover, cover !important;
        box-shadow: 0 18px 48px rgba(11, 35, 66, .18) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3::after {
        position: absolute;
        z-index: 0;
        top: 0;
        right: 0;
        width: 170px;
        height: 145px;
        background: #f39a1e;
        clip-path: polygon(38% 0, 100% 0, 100% 100%);
        content: "";
        pointer-events: none;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap {
        position: relative !important;
        z-index: 1 !important;
        display: flex !important;
        width: 100% !important;
        flex-direction: column !important;
        justify-content: center !important;
        padding: clamp(32px, 4.1vw, 62px) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 {
        margin: 0 0 20px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 .elementor-heading-title {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        color: #f39a1e !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        letter-spacing: .14em !important;
        line-height: 1.4 !important;
        text-transform: uppercase;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 .elementor-heading-title::after {
        display: inline-block;
        width: 54px;
        height: 3px;
        border-radius: 3px;
        background: #f39a1e;
        content: "";
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 {
        margin: 0 0 18px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 .elementor-heading-title {
        max-width: 540px;
        color: #ffffff !important;
        font-size: clamp(35px, 3.4vw, 52px) !important;
        font-weight: 800 !important;
        letter-spacing: -.045em !important;
        line-height: 1.06 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 .elementor-heading-title span {
        color: #f39a1e !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2b1d45c {
        max-width: 560px;
        margin: 0 0 20px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2b1d45c .elementor-heading-title {
        color: rgba(255, 255, 255, .86) !important;
        font-size: 16px !important;
        font-weight: 400 !important;
        line-height: 1.72 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-76e49fa {
        width: 74px;
        margin: 0 0 20px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-76e49fa .elementor-divider-separator {
        width: 68px !important;
        border-top: 3px solid #f39a1e !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab {
        position: relative;
        margin: 0 0 14px !important;
        padding-left: 52px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd .elementor-heading-title,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab .elementor-heading-title {
        display: flex;
        min-height: 40px;
        align-items: center;
        color: #ffffff !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        line-height: 1.45 !important;
        overflow-wrap: anywhere;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd .elementor-heading-title::before,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab .elementor-heading-title::before {
        position: absolute;
        top: 50%;
        left: 0;
        display: inline-flex;
        width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #f39a1e;
        color: #102b4c;
        font-family: Arial, sans-serif;
        font-size: 18px;
        font-weight: 700;
        line-height: 1;
        transform: translateY(-50%);
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd .elementor-heading-title::before {
        content: "✉";
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab .elementor-heading-title::before {
        content: "☎";
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd a {
        color: #ffffff !important;
        text-decoration: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd a:hover {
        color: #f39a1e !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 {
        margin: 18px 0 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button {
        display: inline-flex;
        min-height: 54px;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 14px 22px !important;
        border: 2px solid #f39a1e !important;
        border-radius: 14px !important;
        background: rgba(4, 18, 36, .22) !important;
        color: #ffffff !important;
        font-size: 15px !important;
        font-weight: 800 !important;
        line-height: 1.3 !important;
        text-decoration: none !important;
        transition: background .18s ease, color .18s ease, transform .18s ease;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button:hover {
        background: #f39a1e !important;
        color: #102b4c !important;
        transform: translateY(-2px);
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 {
        display: flex !important;
        min-height: 650px !important;
        align-items: stretch !important;
        border: 1px solid #e7eaf1 !important;
        background: #ffffff !important;
        box-shadow: 0 18px 55px rgba(18, 39, 67, .10) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 > .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 > .elementor-widget-wrap {
        display: flex !important;
        width: 100% !important;
        flex-direction: column !important;
        justify-content: center !important;
        padding: clamp(30px, 3.7vw, 56px) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 {
        margin: 0 0 12px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title {
        color: #102b4c !important;
        font-size: clamp(28px, 2.7vw, 38px) !important;
        font-weight: 800 !important;
        letter-spacing: -.035em !important;
        line-height: 1.15 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5 {
        margin: 0 0 24px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5 p {
        color: #58677b !important;
        font-size: 15px !important;
        line-height: 1.7 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-form-fields-wrapper {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 0 14px;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field-group {
        box-sizing: border-box !important;
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        margin: 0 0 15px !important;
        padding: 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field-label {
        display: block !important;
        margin: 0 0 7px !important;
        color: #142b49 !important;
        font-size: 14px !important;
        font-weight: 750 !important;
        line-height: 1.4 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field {
        box-sizing: border-box !important;
        width: 100% !important;
        min-height: 51px;
        padding: 13px 15px !important;
        border: 1px solid #d4dbe6 !important;
        border-radius: 12px !important;
        outline: none !important;
        background: #ffffff !important;
        box-shadow: none !important;
        color: #102b4c !important;
        font-size: 15px !important;
        line-height: 1.45 !important;
        transition: border-color .18s ease, box-shadow .18s ease;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa textarea.elementor-field {
        min-height: 124px;
        resize: vertical;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field:focus {
        border-color: #f39a1e !important;
        box-shadow: 0 0 0 3px rgba(243, 154, 30, .16) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field::placeholder {
        color: #8792a3 !important;
        opacity: 1;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .e-form__buttons {
        margin: 6px 0 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button {
        display: flex !important;
        width: 100% !important;
        min-height: 59px;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 15px 20px !important;
        border: 0 !important;
        border-radius: 13px !important;
        background: linear-gradient(95deg, #f39a1e 0%, #f47716 100%) !important;
        box-shadow: 0 10px 22px rgba(220, 120, 22, .18) !important;
        color: #ffffff !important;
        font-size: 16px !important;
        font-weight: 800 !important;
        line-height: 1.3 !important;
        transition: filter .18s ease, transform .18s ease;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button:hover {
        filter: brightness(.96);
        transform: translateY(-1px);
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button-icon {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button-text::after {
        display: inline-block;
        margin-left: 13px;
        content: "→";
        font-size: 22px;
        font-weight: 500;
        line-height: .8;
        vertical-align: -1px;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-message {
        margin-top: 13px;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.5;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-message-success {
        color: #17623c !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-message-danger {
        color: #a42b2b !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 {
        visibility: visible !important;
        opacity: 1 !important;
        transform: none !important;
        animation: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title {
        display: flex;
        align-items: center;
        gap: 14px;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title::before {
        display: inline-flex;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: rgba(243, 154, 30, .16);
        color: #f39a1e;
        content: "▤";
        font-size: 24px;
        line-height: 1;
      }
      body.raan-africa-contact-visible #ht-ctc-chat {
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
      }
      @media (max-width: 900px) {
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2c666fc > .elementor-container {
          grid-template-columns: minmax(0, 1fr) !important;
          gap: 18px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3,
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 {
          min-height: 0 !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap {
          padding: 38px 30px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 > .elementor-widget-wrap {
          padding: 34px 30px !important;
        }
      }
      @media (max-width: 767px) {
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa {
          padding: 34px 14px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3,
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 {
          border-radius: 20px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap {
          padding: 32px 24px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 .elementor-heading-title {
          font-size: clamp(35px, 9vw, 43px) !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 > .elementor-widget-wrap {
          padding: 30px 23px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title {
          font-size: 29px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button {
          width: 100% !important;
        }
      }
      @media (max-width: 380px) {
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap {
          padding: 28px 20px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 > .elementor-widget-wrap {
          padding: 26px 18px !important;
        }
      }
      @media (prefers-reduced-motion: reduce) {
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa * {
          transition-duration: .01ms !important;
          animation-duration: .01ms !important;
        }
      }
    </style>
    <?php
}, 90 );

add_action( 'wp_footer', static function () {
    if ( ! is_page( 1691 ) ) {
        return;
    }
    ?>
    <script id="raan-africa-about-contact-chat-guard">
      (function () {
        var section = document.querySelector('.elementor-element-511a5fa');
        if (!section || !('IntersectionObserver' in window)) {
          return;
        }
        var observer = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            document.body.classList.toggle(
              'raan-africa-contact-visible',
              entry.isIntersecting && entry.intersectionRatio > 0.08
            );
          });
        }, { threshold: [0, 0.08, 0.2] });
        observer.observe(section);
      }());
    </script>
    <?php
}, 90 );
