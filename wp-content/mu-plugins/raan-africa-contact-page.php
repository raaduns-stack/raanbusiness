<?php
/**
 * Plugin Name: Raa Africa Contact Page
 * Description: Page-scoped navy and orange Contact Us presentation for the Africa market.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_head', static function () {
    if ( ! is_page( 1692 ) ) {
        return;
    }
    ?>
    <style id="raan-africa-contact-page">
      /* Contact hero: retain the existing image and content, align it to the approved palette. */
      body.page-id-1692 .elementor-1692 .elementor-element-169c775 {
        position: relative !important;
        overflow: hidden !important;
        background-color: #11142f !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-169c775 .elementor-background-overlay {
        background: linear-gradient(118deg, rgba(13, 19, 47, .88) 0%, rgba(16, 37, 69, .70) 54%, rgba(10, 31, 59, .52) 100%) !important;
        opacity: 1 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-169c775 > .elementor-container {
        position: relative !important;
        z-index: 2 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-169c775 .elementor-heading-title {
        text-shadow: 0 2px 16px rgba(0, 0, 0, .22);
      }
      body.page-id-1692 .elementor-1692 .elementor-element-169c775 .elementor-element-9bc9220 .elementor-heading-title {
        color: #ffffff !important;
        font-size: clamp(42px, 4vw, 58px) !important;
        font-weight: 800 !important;
        letter-spacing: -.045em !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-169c775 .elementor-element-40d2ca46 .elementor-heading-title {
        color: rgba(255, 255, 255, .94) !important;
        font-size: 18px !important;
        font-weight: 500 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-169c775 .elementor-element-40d2ca46::after {
        display: block;
        width: 68px;
        height: 3px;
        margin: 20px auto 0;
        border-radius: 4px;
        background: #ff8613;
        content: "";
      }

      /* Main contact section: information panel beside the message card. */
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 {
        box-sizing: border-box !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: clamp(40px, 5.4vw, 76px) 24px !important;
        overflow: hidden !important;
        background:
          radial-gradient(ellipse at 7% 8%, rgba(223, 221, 255, .52) 0, rgba(223, 221, 255, 0) 34%),
          radial-gradient(ellipse at 92% 92%, rgba(229, 226, 255, .44) 0, rgba(229, 226, 255, 0) 35%),
          linear-gradient(125deg, #f5f5fc 0%, #fbfbff 52%, #f4f3fb 100%) !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 > .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 > .elementor-container {
        box-sizing: border-box !important;
        display: grid !important;
        grid-template-columns: minmax(0, .94fr) minmax(0, 1.06fr) !important;
        align-items: stretch !important;
        gap: clamp(22px, 2.4vw, 34px) !important;
        width: 100% !important;
        max-width: 1280px !important;
        margin: 0 auto !important;
        padding: 0 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2,
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-1ab2ea3d {
        position: relative !important;
        box-sizing: border-box !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
        border-radius: 25px !important;
        animation: none !important;
        transform: none !important;
        opacity: 1 !important;
        visibility: visible !important;
      }

      /* Left information panel. */
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 {
        isolation: isolate !important;
        min-height: 690px !important;
        border: 1px solid rgba(255, 255, 255, .13) !important;
        background: #11142f !important;
        box-shadow: 0 24px 64px rgba(13, 19, 51, .20) !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 > .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2::before {
        position: absolute;
        z-index: 1;
        top: -1px;
        right: -1px;
        width: 220px;
        height: 190px;
        background: #ff6900;
        clip-path: ellipse(83% 78% at 100% 0%);
        content: "";
        pointer-events: none;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2::after {
        position: absolute;
        z-index: 1;
        right: -1px;
        bottom: -1px;
        width: 190px;
        height: 78px;
        background: #ff6900;
        clip-path: polygon(100% 0, 100% 100%, 0 100%);
        content: "";
        pointer-events: none;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 > .elementor-widget-wrap {
        position: relative !important;
        z-index: 2 !important;
        display: flex !important;
        width: 100% !important;
        min-height: 690px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        padding: clamp(30px, 3.2vw, 48px) !important;
        background: transparent !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-element-4fa91d52 {
        margin: 0 0 16px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-element-4fa91d52 .elementor-heading-title {
        color: #ffffff !important;
        font-size: clamp(34px, 3vw, 42px) !important;
        font-weight: 800 !important;
        letter-spacing: -.04em !important;
        line-height: 1.1 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-element-4f742518 {
        margin: 0 0 23px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-element-4f742518 .elementor-heading-title {
        color: rgba(255, 255, 255, .90) !important;
        font-size: 16px !important;
        font-weight: 400 !important;
        line-height: 1.62 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-widget-divider {
        margin: 0 0 21px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-divider-separator {
        border-top: 2px solid rgba(255, 139, 23, .95) !important;
      }

      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-widget-icon-box {
        margin: 0 0 17px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon-box-wrapper {
        display: flex !important;
        align-items: flex-start !important;
        gap: 14px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon-box-icon {
        flex: 0 0 46px !important;
        margin: 0 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon {
        display: inline-flex !important;
        width: 46px !important;
        height: 46px !important;
        align-items: center !important;
        justify-content: center !important;
        border: 0 !important;
        border-radius: 10px !important;
        background: #ff8613 !important;
        color: #ffffff !important;
        font-size: 22px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon-box-title {
        margin: 0 0 6px !important;
        color: #ffffff !important;
        font-size: 17px !important;
        font-weight: 750 !important;
        line-height: 1.35 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon-box-title span {
        color: #ffffff !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon-box-description {
        color: rgba(255, 255, 255, .83) !important;
        font-size: 13px !important;
        line-height: 1.55 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon-box-description strong {
        color: #ffffff !important;
        font-weight: 750 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-element-3945aa3f {
        margin: 8px 0 17px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-element-0c41e60 {
        margin-top: auto !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-social-icon {
        width: 38px !important;
        height: 38px !important;
        border: 1px solid rgba(255, 138, 19, .8) !important;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, .08) !important;
        color: #ffffff !important;
        transition: background .18s ease, transform .18s ease;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-social-icon:hover {
        background: #ff8613 !important;
        transform: translateY(-2px);
      }

      /* White message form card. */
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-1ab2ea3d {
        min-height: 690px !important;
        border: 1px solid rgba(255, 255, 255, .98) !important;
        background: linear-gradient(135deg, #ffffff 0%, #fbfaff 62%, #f5f3fc 100%) !important;
        box-shadow: 0 24px 70px rgba(30, 33, 72, .12) !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-1ab2ea3d > .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-1ab2ea3d > .elementor-widget-wrap {
        display: flex !important;
        width: 100% !important;
        min-height: 690px !important;
        flex-direction: column !important;
        justify-content: center !important;
        padding: clamp(30px, 3.2vw, 48px) !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-6dfdf966 {
        margin: 0 0 14px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-6dfdf966 .elementor-heading-title {
        display: flex;
        align-items: center;
        gap: 23px;
        color: #11142f !important;
        font-size: clamp(32px, 2.6vw, 40px) !important;
        font-weight: 800 !important;
        letter-spacing: -.04em !important;
        line-height: 1.15 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-6dfdf966 .elementor-heading-title::before {
        display: inline-flex;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background-color: #ff8613;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='34' height='34' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='1.9' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpath d='M14 2v6h6M8 13h8M8 17h8'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 32px 32px;
        content: "";
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-6dfdf966 .elementor-heading-title::after {
        position: absolute;
        top: 50%;
        left: 77px;
        width: 2px;
        height: 54px;
        background: rgba(17, 20, 47, .18);
        content: "";
        transform: translateY(-50%);
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-18a1803f {
        margin: 0 0 23px !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-18a1803f .elementor-heading-title {
        color: #535b70 !important;
        font-size: 15px !important;
        font-weight: 400 !important;
        line-height: 1.58 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-form-fields-wrapper {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 0 16px;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field-group {
        box-sizing: border-box !important;
        margin: 0 0 15px !important;
        padding: 0 !important;
        min-width: 0 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field-group-name,
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field-group-field_d89773c,
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field-group-email,
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field-group-field_3fd6d9a {
        width: calc(50% - 8px) !important;
        max-width: calc(50% - 8px) !important;
        flex: 0 0 calc(50% - 8px) !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field-label {
        display: block !important;
        margin: 0 0 7px !important;
        color: #14213c !important;
        font-size: 14px !important;
        font-weight: 750 !important;
        line-height: 1.35 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field {
        box-sizing: border-box !important;
        width: 100% !important;
        min-height: 50px;
        padding: 13px 15px !important;
        border: 1px solid #d8dce5 !important;
        border-radius: 12px !important;
        outline: none !important;
        background: rgba(255, 255, 255, .97) !important;
        box-shadow: inset 0 1px 2px rgba(15, 28, 48, .025) !important;
        color: #102b4c !important;
        font-size: 15px !important;
        line-height: 1.45 !important;
        transition: border-color .18s ease, box-shadow .18s ease;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 textarea.elementor-field {
        min-height: 132px;
        resize: vertical;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field:focus {
        border-color: #ff8613 !important;
        box-shadow: 0 0 0 3px rgba(255, 134, 19, .14) !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field::placeholder {
        color: #8991a1 !important;
        opacity: 1;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .e-form__buttons {
        margin: 5px 0 0 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-button {
        display: flex !important;
        width: 100% !important;
        min-height: 62px;
        align-items: center;
        justify-content: center;
        padding: 15px 20px !important;
        border: 0 !important;
        border-radius: 13px !important;
        background: linear-gradient(100deg, #ff9b17 0%, #ff6b0a 100%) !important;
        box-shadow: 0 12px 27px rgba(233, 111, 12, .17) !important;
        color: #ffffff !important;
        font-size: 17px !important;
        font-weight: 800 !important;
        line-height: 1.3 !important;
        transition: filter .18s ease, transform .18s ease;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-button:hover {
        filter: brightness(.97);
        transform: translateY(-1px);
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-button-icon {
        color: #ffffff !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-message {
        margin-top: 12px;
        border-radius: 10px;
        font-size: 14px;
        line-height: 1.5;
      }

      /* Keep the existing Abuja map, but give it a proportionate desktop height. */
      body.page-id-1692 .elementor-1692 .elementor-element-44eeca07 {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        background: #f3f4f8 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-44eeca07 .elementor-widget-google_maps,
      body.page-id-1692 .elementor-1692 .elementor-element-44eeca07 .elementor-widget-container {
        width: 100% !important;
        margin: 0 !important;
      }
      body.page-id-1692 .elementor-1692 .elementor-element-44eeca07 iframe {
        display: block !important;
        width: 100% !important;
        height: 460px !important;
        border: 0 !important;
        filter: saturate(.72) contrast(1.02);
      }

      @media (max-width: 900px) {
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 {
          padding: 28px 16px 34px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 > .elementor-container {
          grid-template-columns: minmax(0, 1fr) !important;
          gap: 18px !important;
          max-width: 560px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2,
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-1ab2ea3d {
          min-height: 0 !important;
          border-radius: 20px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 > .elementor-widget-wrap {
          min-height: 0 !important;
          padding: 28px 23px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2::before {
          width: 140px;
          height: 112px;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2::after {
          display: none !important;
          content: none !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-element-4fa91d52 .elementor-heading-title {
          font-size: 30px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-element-4f742518 .elementor-heading-title {
          font-size: 14px !important;
          line-height: 1.48 !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-widget-icon-box {
          margin-bottom: 14px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon-box-title {
          font-size: 15px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 .elementor-icon-box-description {
          font-size: 12px !important;
          line-height: 1.45 !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-1ab2ea3d > .elementor-widget-wrap {
          min-height: 0 !important;
          padding: 26px 21px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-6dfdf966 .elementor-heading-title {
          gap: 16px;
          font-size: 26px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-6dfdf966 .elementor-heading-title::before {
          width: 40px;
          height: 40px;
          flex-basis: 40px;
          border-radius: 10px;
          background-size: 26px 26px;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-6dfdf966 .elementor-heading-title::after {
          left: 56px;
          height: 40px;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-18a1803f {
          margin-bottom: 16px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-18a1803f .elementor-heading-title {
          font-size: 13px !important;
          line-height: 1.45 !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field-group {
          width: 100% !important;
          max-width: 100% !important;
          flex: 0 0 100% !important;
          margin-bottom: 11px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field-label {
          margin-bottom: 5px !important;
          font-size: 12px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-field {
          min-height: 43px;
          padding: 10px 12px !important;
          border-radius: 10px !important;
          font-size: 13px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 textarea.elementor-field {
          min-height: 100px;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-fcf8ab4 .elementor-button {
          min-height: 50px;
          padding: 12px 16px !important;
          border-radius: 11px !important;
          font-size: 15px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-44eeca07 iframe {
          height: 300px !important;
        }
      }
      @media (max-width: 380px) {
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 {
          padding-right: 10px !important;
          padding-left: 10px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-60bc03e2 > .elementor-widget-wrap {
          padding-right: 19px !important;
          padding-left: 19px !important;
        }
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 .elementor-element-1ab2ea3d > .elementor-widget-wrap {
          padding-right: 17px !important;
          padding-left: 17px !important;
        }
      }
      @media (prefers-reduced-motion: reduce) {
        body.page-id-1692 .elementor-1692 .elementor-element-4fc2e9a7 * {
          transition-duration: .01ms !important;
          animation-duration: .01ms !important;
        }
      }
    </style>
    <?php
}, 90 );
