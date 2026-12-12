<?php
/**
 * Plugin Name: Raan Market Selector
 * Description: Persistent manual market selector for Nigeria, United States and International.
 */
defined( 'ABSPATH' ) || exit;

function raan_current_market_key() {
    $path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    $path = is_string( $path ) ? untrailingslashit( $path ) : '/';
    if ( '/nigeria' === $path || 0 === strpos( $path, '/nigeria/' ) ) return 'nigeria';
    if ( '/us' === $path || 0 === strpos( $path, '/us/' ) ) return 'us';
    if ( '/international' === $path || 0 === strpos( $path, '/international/' ) ) return 'international';
    return 'nigeria'; // Existing root site is the original Nigeria-first homepage until geo-routing is separately implemented.
}

add_action( 'wp_head', function () {
    if ( is_admin() ) return;
    ?>
    <style id="raan-market-selector-css">
      #raan-market-switcher{position:relative;z-index:99999;display:inline-block;flex:0 0 auto;margin:0 0 0 14px;vertical-align:middle;font:500 13px/1.3 Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:#172033}
      #raan-market-switcher .raan-market-toggle{display:flex;align-items:center;gap:9px;padding:10px 15px;border:1px solid #ed9410;border-radius:999px;background:#f59a18;box-shadow:0 5px 22px rgba(18,32,54,.18);cursor:pointer;color:#fff}
      #raan-market-switcher .raan-market-toggle:hover{border-color:#d98208;background:#e98d0c}
      #raan-market-switcher .raan-market-globe{font-size:16px}
      #raan-market-switcher .raan-market-current{font-weight:650}
      #raan-market-switcher .raan-market-chevron{font-size:11px;color:#fff}
      .raan-market-dropdown-row{display:none;position:relative;z-index:99998;width:100%;min-height:0!important;height:auto!important;box-sizing:border-box;flex-direction:row;justify-content:flex-end;align-items:center;padding:8px max(24px,calc((100% - 1140px)/2));margin:0!important;background:#0B1F3A;border-top:1px solid rgba(255,255,255,.12);border-bottom:1px solid rgba(255,255,255,.16)}
      .elementor-element-4a20b8a9.raan-market-header-open{background-color:#0B1F3A!important;background-image:none!important;}
      .elementor-element-4a20b8a9 .elementor-element-5764720{display:flex!important;align-items:center!important;align-self:center!important;margin:0 0 0 10px!important;}
      .elementor-element-4a20b8a9 .elementor-element-5764720 .elementor-widget-container{display:flex!important;align-items:center!important;}
      .elementor-element-4a20b8a9 .elementor-element-5764720 .elementor-button{display:inline-flex!important;align-items:center!important;justify-content:center!important;min-height:54px;box-sizing:border-box;margin:0!important;padding:10px 25px!important;border:1px solid #ed9410!important;border-radius:999px!important;background:#f59a18!important;color:#fff!important;box-shadow:0 5px 22px rgba(18,32,54,.18)!important;line-height:1.2!important;}
      .elementor-element-4a20b8a9 .elementor-element-5764720 .elementor-button:hover{background:#e98d0c!important;border-color:#d98208!important;color:#fff!important;}
      .elementor-element-4a20b8a9 .elementor-element-5764720 .elementor-button-text,.elementor-element-4a20b8a9 .elementor-element-5764720 .elementor-button-icon{color:#fff!important;}
      #raan-market-switcher{align-self:center!important;margin:0 0 0 12px!important;}
      #raan-market-switcher .raan-market-toggle{min-height:54px;box-sizing:border-box;justify-content:center;}
      .raan-market-dropdown-row.is-open{display:flex!important}
      #raan-market-switcher .raan-market-menu{display:none}
      .raan-market-dropdown-row .raan-market-menu{display:flex;position:static;width:auto;max-width:100%;box-sizing:border-box;align-items:center;justify-content:flex-end;gap:8px;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
      .raan-market-dropdown-row .raan-market-option{display:flex;align-items:center;justify-content:center;width:auto;min-width:132px;padding:9px 16px;border:1px solid rgba(255,255,255,.22);border-radius:999px;background:transparent;text-align:center;color:#fff;font-family:inherit;font-size:13px;font-weight:500;line-height:1.2;cursor:pointer}
      .raan-market-dropdown-row .raan-market-option:hover,.raan-market-dropdown-row .raan-market-option[aria-current="true"]{background:#f59a18;border-color:#f59a18;color:#fff}
      .raan-market-dropdown-row .raan-market-code{display:none}
      .raan-mobile-header-actions{display:none;box-sizing:border-box;width:100%;padding:16px;background:#102b4c;border-top:1px solid rgba(255,255,255,.14);gap:12px;}
      .raan-mobile-header-actions #raan-market-switcher{display:block!important;width:100%;margin:0!important;}
      .raan-mobile-header-actions #raan-market-switcher .raan-market-toggle{display:flex;width:100%;min-height:48px;justify-content:center;padding:12px 16px;border:1px solid rgba(255,255,255,.32);border-radius:9px;background:rgba(255,255,255,.08);color:#fff;box-shadow:none;font-size:14px;}
      .raan-mobile-header-actions #raan-market-switcher .raan-market-menu{display:none;position:static;box-sizing:border-box;width:100%;margin-top:8px;padding:8px;flex-direction:column;gap:7px;border:1px solid rgba(255,255,255,.16);border-radius:10px;background:#0b203a;box-shadow:none;}
      .raan-mobile-header-actions #raan-market-switcher[aria-expanded="true"] .raan-market-menu{display:flex;}
      .raan-mobile-header-actions #raan-market-switcher .raan-market-option{display:flex;width:100%;min-height:44px;align-items:center;justify-content:center;padding:10px 14px;border:1px solid rgba(255,255,255,.22);border-radius:7px;background:transparent;color:#fff;font-size:14px;}
      .raan-mobile-header-actions #raan-market-switcher .raan-market-option[aria-current="true"]{border-color:#f59a18;background:#f59a18;color:#102b4c;font-weight:700;}
      .raan-mobile-header-actions .elementor-element-5764720{display:block!important;width:100%!important;margin:0!important;}
      .raan-mobile-header-actions .elementor-element-5764720 .elementor-widget-container{display:block!important;width:100%;}
      .raan-mobile-header-actions .elementor-element-5764720 .elementor-button{display:flex!important;width:100%;min-height:50px;align-items:center;justify-content:center;box-sizing:border-box;margin:0!important;padding:13px 18px!important;border:1px solid #f59a18!important;border-radius:9px!important;background:#f59a18!important;color:#102b4c!important;font-size:15px;font-weight:750;text-decoration:none!important;box-shadow:0 5px 16px rgba(0,0,0,.18)!important;}
      .raan-mobile-header-actions .elementor-element-5764720 .elementor-button-text{text-decoration:none!important;color:#102b4c!important;}
      @media(max-width:767px){.raan-market-dropdown-row{display:none!important}}
      @media(max-width:767px){.raan-mobile-header-actions{display:flex!important;flex-direction:column!important}}
      @media(min-width:768px){.raan-mobile-header-actions{display:none!important}}
    </style>
    <?php
}, 30 );

add_action( 'wp_body_open', function () {
    if ( is_admin() ) return;
    $current = raan_current_market_key();
    $markets = array(
        'international' => array( 'label' => 'International', 'code' => 'Global', 'url' => home_url( '/international/' ) ),
        'us' => array( 'label' => 'United States', 'code' => 'US', 'url' => home_url( '/us/' ) ),
        'nigeria' => array( 'label' => 'Africa', 'code' => 'AF', 'url' => home_url( '/nigeria/' ) ),
    );
    ?>
    <div id="raan-market-switcher" aria-expanded="false" data-current="<?php echo esc_attr( $current ); ?>">
      <button class="raan-market-toggle" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="raan-market-menu">
        <span class="raan-market-globe" aria-hidden="true">◎</span><span>Market:</span><span class="raan-market-current"><?php echo esc_html( $markets[ $current ]['label'] ); ?></span><span class="raan-market-chevron" aria-hidden="true">▾</span>
      </button>
      <div class="raan-market-menu" id="raan-market-menu" role="menu" aria-label="Select market">
        <?php foreach ( $markets as $key => $market ) : ?>
          <button class="raan-market-option" type="button" role="menuitem" data-market="<?php echo esc_attr( $key ); ?>" data-url="<?php echo esc_url( $market['url'] ); ?>" aria-current="<?php echo $current === $key ? 'true' : 'false'; ?>">
            <span><?php echo esc_html( $market['label'] ); ?></span><span class="raan-market-code"><?php echo esc_html( $market['code'] ); ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
    <script id="raan-market-selector-js">
    (function(){
      var root=document.getElementById('raan-market-switcher');if(!root)return;
      var menu=root.querySelector('.raan-market-menu');
      var toggle=root.querySelector('.raan-market-toggle');
      var dropdownRow=null,topbar=null,actions=null,mobileNav=null;
      var buttonWidget=null,buttonParent=null,buttonNext=null;
      var desktopParent=null,desktopNext=null;
      var isNigeria=false;
      var mobile=window.matchMedia('(max-width: 767px)');
      function prepare(){
        isNigeria=!!document.querySelector('.ekit-template-content-header .elementor-1687');
        buttonWidget=document.querySelector('.ekit-template-content-header .elementor-element-5764720.elementor-widget-button');
        topbar=document.querySelector('.ekit-template-content-header .elementor-element-4a20b8a9');
        mobileNav=document.querySelector('.ekit-template-content-header .elementor-element-a65d3a0 nav.elementor-nav-menu--dropdown');
        if(!buttonWidget||!topbar||!topbar.parentNode||!menu||(isNigeria&&!mobileNav))return false;
        buttonParent=buttonWidget.parentNode;buttonNext=buttonWidget.nextSibling;
        desktopParent=buttonWidget.parentNode;
        if(!dropdownRow){
          dropdownRow=document.createElement('div');
          dropdownRow.className='raan-market-dropdown-row';
          dropdownRow.setAttribute('aria-label','Market selection');
          topbar.parentNode.insertBefore(dropdownRow,topbar.nextSibling);
        }
        if(isNigeria&&mobileNav){
          actions=document.createElement('div');
          actions.className='raan-mobile-header-actions';
          actions.setAttribute('aria-label','Market and account actions');
          mobileNav.appendChild(actions);
        }
        root.style.display='inline-block';
        return true;
      }
      function placeForViewport(){
        if(!buttonWidget||!dropdownRow)return;
        if(isNigeria&&mobile.matches&&actions){
          actions.appendChild(root);
          root.appendChild(menu);
          actions.appendChild(buttonWidget);
        }else{
          if(buttonWidget.parentNode!==buttonParent){
            if(buttonNext&&buttonNext.parentNode===buttonParent)buttonParent.insertBefore(buttonWidget,buttonNext);
            else buttonParent.appendChild(buttonWidget);
          }
          if(root.parentNode!==buttonParent)buttonParent.insertBefore(root,buttonWidget.nextSibling);
          dropdownRow.appendChild(menu);
        }
        close();
      }
      function setOpen(open){
        root.setAttribute('aria-expanded',open?'true':'false');
        toggle.setAttribute('aria-expanded',open?'true':'false');
        if(dropdownRow)dropdownRow.classList.toggle('is-open',open&&!mobile.matches);
        if(topbar)topbar.classList.toggle('raan-market-header-open',open&&!mobile.matches);
      }
      function close(){setOpen(false);}
      root.style.display='none';
      function init(){if(!prepare())return;placeForViewport();}
      if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
      if(mobile.addEventListener)mobile.addEventListener('change',placeForViewport);else mobile.addListener(placeForViewport);
      toggle.addEventListener('click',function(){setOpen(root.getAttribute('aria-expanded')!=='true');});
      menu.querySelectorAll('[data-market]').forEach(function(item){item.addEventListener('click',function(){var market=item.getAttribute('data-market'),url=item.getAttribute('data-url');document.cookie='raan_market='+encodeURIComponent(market)+'; Max-Age=31536000; Path=/; SameSite=Lax; Secure';window.location.assign(url);});});
      document.addEventListener('click',function(event){if(!root.contains(event.target)&&(!dropdownRow||!dropdownRow.contains(event.target)))close();});
      document.addEventListener('keydown',function(event){if(event.key==='Escape')close();});
    })();
    </script>
    <?php
}, 5 );
