<?php
/**
 * Plugin Name: Raa Africa About Contact Section
 * Description: Reference-matched contact and quote section for the Africa About page.
 * Version: 1.2.0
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
        padding: 0 14px !important;
        overflow: hidden !important;
        background:
          radial-gradient(ellipse at 3% 8%, rgba(222, 220, 255, .58) 0, rgba(222, 220, 255, 0) 31%),
          radial-gradient(ellipse at 92% 92%, rgba(229, 226, 255, .46) 0, rgba(229, 226, 255, 0) 34%),
          linear-gradient(125deg, #f5f5fc 0%, #fbfbff 52%, #f4f3fb 100%) !important;
        background-image:
          radial-gradient(ellipse at 3% 8%, rgba(222, 220, 255, .58) 0, rgba(222, 220, 255, 0) 31%),
          radial-gradient(ellipse at 92% 92%, rgba(229, 226, 255, .46) 0, rgba(229, 226, 255, 0) 34%),
          linear-gradient(125deg, #f5f5fc 0%, #fbfbff 52%, #f4f3fb 100%) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa > .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa > .elementor-container,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa > .elementor-container > .elementor-column,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa > .elementor-container > .elementor-column > .elementor-widget-wrap,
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
        display: block !important;
        width: 100% !important;
        max-width: 1490px !important;
        margin: 0 auto !important;
        padding: 0 !important;
        overflow: hidden !important;
        border: 1px solid rgba(255, 255, 255, .96) !important;
        border-radius: 28px !important;
        background: rgba(255, 255, 255, .24) !important;
        box-shadow: 0 18px 54px rgba(39, 42, 81, .055) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2c666fc > .elementor-container {
        box-sizing: border-box !important;
        display: grid !important;
        grid-template-columns: minmax(0, 1.04fr) minmax(0, 1fr) !important;
        align-items: center !important;
        gap: clamp(24px, 2.45vw, 42px) !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 {
        position: relative !important;
        box-sizing: border-box !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
        border-radius: 26px !important;
        visibility: visible !important;
        opacity: 1 !important;
        transform: none !important;
        animation: none !important;
      }

      /* Dark contact panel, layered skyline and the two orange corner shapes. */
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 {
        isolation: isolate !important;
        display: flex !important;
        min-height: 845px !important;
        align-items: stretch !important;
        border: 1px solid rgba(255, 255, 255, .12) !important;
        background: #11142f !important;
        box-shadow: 0 24px 64px rgba(13, 19, 51, .22) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3::before {
        position: absolute;
        z-index: 1;
        top: -1px;
        right: -1px;
        width: 300px;
        height: 238px;
        background: #ff6900;
        clip-path: ellipse(83% 78% at 100% 0%);
        content: "";
        pointer-events: none;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3::after {
        position: absolute;
        z-index: 4;
        right: -1px;
        bottom: -1px;
        width: 286px;
        height: 112px;
        background: #ff6900;
        clip-path: polygon(100% 0, 100% 100%, 0 100%);
        content: "";
        pointer-events: none;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap {
        position: relative !important;
        z-index: 2 !important;
        display: flex !important;
        width: 100% !important;
        min-height: 845px !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        justify-content: flex-start !important;
        padding: 38px 62px 54px !important;
        background: transparent !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap::before {
        position: relative;
        z-index: 4;
        display: block;
        width: min(300px, 82%);
        height: 80px;
        flex: 0 0 80px;
        margin: 0 0 38px;
        background-image: linear-gradient(90deg, #ff7810 0%, #ff7810 13%, #ffffff 13%, #ffffff 100%);
        -webkit-mask-image: url("https://raanbusiness.com/wp-content/uploads/2026/09/3-1.png");
        mask-image: url("https://raanbusiness.com/wp-content/uploads/2026/09/3-1.png");
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        -webkit-mask-position: left center;
        mask-position: left center;
        -webkit-mask-size: contain;
        mask-size: contain;
        background-repeat: no-repeat;
        background-position: left center;
        background-size: contain;
        content: "";
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap::after {
        position: absolute;
        z-index: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 59%;
        background-image:
          linear-gradient(90deg, #11142f 0%, rgba(17, 20, 47, .88) 16%, rgba(17, 20, 47, .38) 58%, rgba(17, 20, 47, .18) 100%),
          linear-gradient(0deg, rgba(17, 20, 47, .12) 0%, rgba(17, 20, 47, .20) 48%, rgba(17, 20, 47, .72) 100%),
          url("https://raanbusiness.com/wp-content/uploads/2026/12/raan-africa-contact-skyline.webp");
        background-repeat: no-repeat;
        background-position: center, center, 62% 57%;
        background-size: cover, cover, cover;
        clip-path: polygon(15% 0, 100% 0, 100% 100%, 0 100%);
        content: "";
        opacity: .96;
        pointer-events: none;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap > .elementor-element {
        position: relative !important;
        z-index: 3 !important;
      }

      /* Contact-panel typography and details. */
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 {
        margin: 0 0 24px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 .elementor-heading-title {
        display: inline-flex;
        align-items: center;
        gap: 17px;
        color: #ff8a13 !important;
        font-size: 16px !important;
        font-weight: 800 !important;
        letter-spacing: .13em !important;
        line-height: 1.35 !important;
        text-transform: uppercase;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 .elementor-heading-title::after {
        display: inline-block;
        width: 70px;
        height: 3px;
        border-radius: 3px;
        background: #ff8a13;
        content: "";
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 {
        margin: 0 0 22px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 .elementor-heading-title {
        max-width: 610px;
        color: #ffffff !important;
        font-size: clamp(50px, 3.65vw, 64px) !important;
        font-weight: 800 !important;
        letter-spacing: -.047em !important;
        line-height: 1.035 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 .elementor-heading-title span {
        color: #ff7a0b !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2b1d45c {
        max-width: 540px;
        margin: 0 0 24px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2b1d45c .elementor-heading-title {
        color: rgba(255, 255, 255, .91) !important;
        font-size: 18px !important;
        font-weight: 400 !important;
        line-height: 1.62 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-76e49fa {
        width: 92px;
        margin: 0 0 26px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-76e49fa .elementor-divider-separator {
        width: 92px !important;
        border-top: 3px solid #ff8a13 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab {
        position: relative;
        margin: 0 0 16px !important;
        padding-left: 70px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd .elementor-heading-title,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab .elementor-heading-title {
        display: flex;
        min-height: 54px;
        align-items: center;
        color: #ffffff !important;
        font-size: 19px !important;
        font-weight: 750 !important;
        line-height: 1.42 !important;
        overflow-wrap: anywhere;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd .elementor-heading-title::before,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab .elementor-heading-title::before {
        position: absolute;
        top: 50%;
        left: 0;
        display: inline-flex;
        width: 54px;
        height: 54px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #ff8a13;
        color: #11142f;
        font-family: Arial, sans-serif;
        font-size: 24px;
        font-weight: 800;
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
        color: #ff9c2c !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 {
        margin: 26px 0 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button {
        display: inline-flex;
        width: min(420px, 100%) !important;
        min-height: 64px;
        align-items: center;
        justify-content: center;
        gap: 14px;
        padding: 16px 24px !important;
        border: 2px solid #ff8a13 !important;
        border-radius: 16px !important;
        background: rgba(4, 18, 36, .20) !important;
        color: #ffffff !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        line-height: 1.3 !important;
        text-decoration: none !important;
        transition: background .18s ease, color .18s ease, transform .18s ease;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button:hover {
        background: #ff8a13 !important;
        color: #11142f !important;
        transform: translateY(-2px);
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button-icon {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button-text::after {
        display: inline-block;
        margin-left: 14px;
        content: "→";
        font-size: 25px;
        font-weight: 500;
        line-height: .8;
        vertical-align: -1px;
      }

      /* Elevated quote card. */
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 {
        display: flex !important;
        min-height: 752px !important;
        align-items: stretch !important;
        border: 1px solid rgba(255, 255, 255, .98) !important;
        background: linear-gradient(135deg, #ffffff 0%, #faf9ff 58%, #f5f3fc 100%) !important;
        box-shadow: 0 24px 70px rgba(30, 33, 72, .13) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 .elementor-background-overlay {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 > .elementor-widget-wrap {
        display: flex !important;
        width: 100% !important;
        min-height: 752px !important;
        flex-direction: column !important;
        justify-content: center !important;
        padding: 48px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 {
        margin: 0 0 14px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title {
        position: relative;
        display: flex;
        align-items: center;
        gap: 28px;
        color: #11142f !important;
        font-size: clamp(38px, 3vw, 48px) !important;
        font-weight: 800 !important;
        letter-spacing: -.042em !important;
        line-height: 1.14 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title::before {
        display: inline-flex;
        width: 62px;
        height: 62px;
        flex: 0 0 62px;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background-color: #ff8716;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='34' height='34' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='1.9' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpath d='M14 2v6h6M8 13h8M8 17h8'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 36px 36px;
        content: "";
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title::after {
        position: absolute;
        top: 50%;
        left: 90px;
        width: 2px;
        height: 62px;
        background: rgba(17, 20, 47, .20);
        content: "";
        transform: translateY(-50%);
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5 {
        margin: 0 0 28px !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5,
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5 p {
        color: #535b70 !important;
        font-size: 18px !important;
        line-height: 1.58 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-form-fields-wrapper {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 0 16px;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field-group {
        box-sizing: border-box !important;
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        margin: 0 0 16px !important;
        padding: 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field-label {
        display: block !important;
        margin: 0 0 8px !important;
        color: #14213c !important;
        font-size: 16px !important;
        font-weight: 750 !important;
        line-height: 1.4 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field {
        box-sizing: border-box !important;
        width: 100% !important;
        min-height: 54px;
        padding: 14px 18px !important;
        border: 1px solid #d8dce5 !important;
        border-radius: 15px !important;
        outline: none !important;
        background: rgba(255, 255, 255, .94) !important;
        box-shadow: inset 0 1px 2px rgba(15, 28, 48, .025) !important;
        color: #102b4c !important;
        font-size: 16px !important;
        line-height: 1.45 !important;
        transition: border-color .18s ease, box-shadow .18s ease;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa textarea.elementor-field {
        min-height: 146px;
        resize: vertical;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field:focus {
        border-color: #ff8a13 !important;
        box-shadow: 0 0 0 3px rgba(255, 138, 19, .15) !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field::placeholder {
        color: #8991a1 !important;
        opacity: 1;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .e-form__buttons {
        margin: 8px 0 0 !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button {
        display: flex !important;
        width: 100% !important;
        min-height: 78px;
        align-items: center;
        justify-content: center;
        gap: 14px;
        padding: 18px 22px !important;
        border: 0 !important;
        border-radius: 15px !important;
        background: linear-gradient(100deg, #ff9b17 0%, #ff6b0a 100%) !important;
        box-shadow: 0 14px 28px rgba(233, 111, 12, .19) !important;
        color: #ffffff !important;
        font-size: 19px !important;
        font-weight: 800 !important;
        line-height: 1.3 !important;
        transition: filter .18s ease, transform .18s ease;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button:hover {
        filter: brightness(.97);
        transform: translateY(-1px);
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button-icon {
        display: none !important;
      }
      body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button-text::after {
        display: inline-block;
        margin-left: 18px;
        content: "→";
        font-size: 29px;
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

      /* The approved phone layout uses the existing site header logo, not a second panel logo. */
      @media (max-width: 900px) {
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa {
          padding: 12px 24px 28px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2c666fc {
          max-width: 560px !important;
          border: 0 !important;
          border-radius: 0 !important;
          background: transparent !important;
          box-shadow: none !important;
          overflow: visible !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2c666fc > .elementor-container {
          grid-template-columns: minmax(0, 1fr) !important;
          align-items: start !important;
          gap: 18px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3,
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 {
          min-height: 0 !important;
          border-radius: 21px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap {
          min-height: 0 !important;
          padding: 8px 22px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap::before {
          display: none !important;
          content: none !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap::after {
          display: none !important;
          content: none !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3::before {
          width: 145px;
          height: 112px;
          clip-path: ellipse(84% 78% at 100% 0%);
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3::after {
          display: none !important;
          content: none !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 {
          margin: 0 0 12px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 .elementor-heading-title {
          gap: 12px;
          font-size: 12px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2899ca6 .elementor-heading-title::after {
          width: 42px;
          height: 2px;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 {
          margin: 0 0 12px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-7f83029 .elementor-heading-title {
          font-size: clamp(29px, 7.8vw, 33px) !important;
          line-height: 1.02 !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2b1d45c {
          margin: 0 0 13px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-2b1d45c .elementor-heading-title {
          font-size: 12px !important;
          line-height: 1.25 !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-76e49fa {
          display: none !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd,
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab {
          margin: 0 0 6px !important;
          padding-left: 40px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd .elementor-heading-title,
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab .elementor-heading-title {
          min-height: 29px;
          font-size: 12.5px !important;
          line-height: 1.28 !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-21919dd .elementor-heading-title::before,
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-13ea4ab .elementor-heading-title::before {
          width: 29px;
          height: 29px;
          border-radius: 8px;
          font-size: 15px;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 {
          margin: 8px 0 0 !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button {
          width: 100% !important;
          min-height: 38px;
          padding: 8px 12px !important;
          border-radius: 11px !important;
          font-size: 13px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-61b5c29 .elementor-button-text::after {
          font-size: 20px;
          margin-left: 10px;
        }

        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 > .elementor-widget-wrap {
          min-height: 0 !important;
          padding: 10px 18px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 {
          margin: 0 0 10px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title {
          gap: 17px;
          font-size: 22px !important;
          line-height: 1.08 !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title::before {
          width: 32px;
          height: 32px;
          flex-basis: 32px;
          border-radius: 9px;
          background-size: 21px 21px;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c190397 .elementor-heading-title::after {
          left: 45px;
          height: 32px;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5 {
          margin: 0 0 7px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5,
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-d8fead5 p {
          font-size: 11.5px !important;
          line-height: 1.25 !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field-group {
          margin-bottom: 4px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field-label {
          margin-bottom: 3px !important;
          font-size: 11px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-field {
          min-height: 32px !important;
          height: 32px !important;
          padding: 6px 10px !important;
          border-radius: 10px !important;
          font-size: 13px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa textarea.elementor-field {
          min-height: 64px !important;
          height: 64px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .e-form__buttons {
          margin-top: 2px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button {
          min-height: 44px;
          padding: 10px 14px !important;
          border-radius: 10px !important;
          font-size: 14px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-4a4f7fa .elementor-button-text::after {
          margin-left: 10px;
          font-size: 22px;
        }
      }
      @media (max-width: 380px) {
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa {
          padding-right: 10px !important;
          padding-left: 10px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-c0c53c3 > .elementor-widget-wrap {
          padding: 23px 20px !important;
        }
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa .elementor-element-70493b0 > .elementor-widget-wrap {
          padding-right: 18px !important;
          padding-left: 18px !important;
        }
      }
      @media (prefers-reduced-motion: reduce) {
        body.page-id-1691 .elementor-1691 .elementor-element-511a5fa * {
          transition-duration: .01ms !important;
          animation-duration: .01ms !important;
        }
      }
      body.raan-africa-contact-visible #ht-ctc-chat {
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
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
