<?php
/**
 * Plugin Name: Raa International Market Experience
 * Description: Independent International market homepage and market-specific template routing.
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

function raan_intl_url($path) { return set_url_scheme(home_url($path), 'https'); }

function raan_intl_is_route() {
    $path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = is_string($path) ? untrailingslashit($path) : '/';
    return '/international' === $path || 0 === strpos($path, '/international/');
}

add_filter('body_class', function($classes) {
    if (raan_intl_is_route()) $classes[] = 'raan-international-market';
    return $classes;
}, 30);

add_filter('upload_dir', function($uploads) {
    if (!raan_intl_is_route()) return $uploads;
    foreach (array('baseurl','url') as $key) if (!empty($uploads[$key])) $uploads[$key] = set_url_scheme($uploads[$key], 'https');
    return $uploads;
}, 20);

add_action('wp', function() {
    if (is_admin() || is_preview() || !raan_intl_is_route()) return;
    $header = (int) get_option('raan_intl_header_template_id', 0);
    $footer = (int) get_option('raan_intl_footer_template_id', 0);
    if (!$header || !$footer || !class_exists('ElementsKit_Lite\\Modules\\Header_Footer\\Activator')) return;
    if ('publish' !== get_post_status($header) || 'publish' !== get_post_status($footer)) return;
    wp_cache_set('elementskit_template_ids', array($header, $footer));
    if (class_exists('ElementsKit_Lite\\Utils')) {
        call_user_func(array('ElementsKit_Lite\\Utils', 'render_elementor_content_css'), $header);
        call_user_func(array('ElementsKit_Lite\\Utils', 'render_elementor_content_css'), $footer);
    }
}, 1);

add_action('wp_head', function() {
    if (!raan_intl_is_route()) return;
    ?>
    <style id="raan-international-market">
    #raan-international{--navy:#102b4c;--gold:#e99a22;--ink:#172b43;--muted:#65758a;color:var(--ink);font-family:inherit;overflow:visible}
    #raan-international *{box-sizing:border-box}#raan-international a{text-decoration:none}
    #raan-international .ri-wrap{width:min(1180px,calc(100% - 48px));margin:auto}
    #raan-international h1,#raan-international h2,#raan-international h3{color:var(--navy);letter-spacing:-.035em}
    #raan-international .ri-kicker{font-size:12px;letter-spacing:.15em;text-transform:uppercase;font-weight:800;color:#b97514}
    #raan-international .ri-hero{position:relative;left:50%;width:117.647vw;max-width:117.647vw;margin-left:-58.8235vw;isolation:isolate;min-height:650px;background:#102b4c;overflow:hidden}
    #raan-international .ri-carousel-slide{position:absolute;inset:0;display:grid;align-items:center;padding:74px 0 92px;opacity:0;visibility:hidden;pointer-events:none;transition:opacity .65s ease,visibility .65s ease;background-image:linear-gradient(90deg,rgba(5,25,47,.96) 0%,rgba(5,25,47,.88) 43%,rgba(5,25,47,.30) 100%),linear-gradient(0deg,rgba(5,25,47,.36),transparent 48%),var(--ri-slide-image);background-size:cover;background-position:center 42%;}
    #raan-international .ri-carousel-slide.is-active{opacity:1;visibility:visible;pointer-events:auto;z-index:2}
    #raan-international .ri-carousel-slide:nth-child(2){background-position:center 38%}
    #raan-international .ri-carousel-slide:nth-child(3){background-position:center 48%}
    #raan-international .ri-carousel-slide:nth-child(4){background-position:center 42%}
    #raan-international .ri-hero-grid{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(300px,.78fr);gap:52px;align-items:center}
    #raan-international .ri-hero .ri-kicker{color:#f4b34c}
    #raan-international .ri-hero h1{font-size:clamp(42px,5.1vw,68px);line-height:1.04;font-weight:780;margin:20px 0;color:#fff;max-width:760px}
    #raan-international .ri-hero h1 em{font-style:normal;color:#f0a126}
    #raan-international .ri-lead{font-size:17px;line-height:1.7;color:#e0e8f0;max-width:680px}
    #raan-international .ri-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
    #raan-international .ri-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 23px;border-radius:9px;font-size:14px;font-weight:750}
    #raan-international .ri-primary{background:var(--gold);color:#102b4c;box-shadow:0 9px 22px #0003}
    #raan-international .ri-secondary{background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.65);backdrop-filter:blur(8px)}
    #raan-international .ri-visual{min-height:270px;position:relative;overflow:hidden;border-radius:16px;background:rgba(16,43,76,.90);border:1px solid rgba(255,255,255,.22);border-left:4px solid var(--gold);box-shadow:0 25px 60px #0004;padding:30px;color:#fff;backdrop-filter:blur(10px)}
    #raan-international .ri-visual h2{font-size:24px;line-height:1.2;color:#fff;margin:0 0 20px}
    #raan-international .ri-visual-list{display:grid;gap:15px}
    #raan-international .ri-visual-list span{display:flex;gap:12px;align-items:center;color:#e6edf4;font-size:14px;line-height:1.45}
    #raan-international .ri-visual-list b{display:grid;place-items:center;flex:0 0 28px;height:28px;border-radius:50%;background:#e99a22;color:#102b4c;font-size:13px}
    #raan-international .ri-hero-points{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0;margin:28px 0 0;max-width:660px}
    #raan-international .ri-hero-point{padding:0 18px;border-right:1px solid #ffffff55;color:#e6edf4;font-size:13px;line-height:1.5}
    #raan-international .ri-hero-point:first-child{padding-left:0}#raan-international .ri-hero-point:last-child{border:0}
    #raan-international .ri-hero-point b{display:block;color:#fff;font-size:15px;margin-bottom:5px}
    #raan-international .ri-hero-point i{display:block;color:#f0a126;font-style:normal;font-size:24px;margin-bottom:5px}
    #raan-international .ri-slide-controls{position:absolute;z-index:5;left:0;right:0;bottom:24px;display:flex;align-items:center;justify-content:center;gap:10px;pointer-events:none}
    #raan-international .ri-slide-controls button{pointer-events:auto;cursor:pointer;border:1px solid #ffffff85;background:#102b4c99;color:#fff;min-width:38px;height:38px;border-radius:50%;font:inherit;display:grid;place-items:center;transition:background .2s,border-color .2s}
    #raan-international .ri-slide-controls button:hover,#raan-international .ri-slide-controls button:focus-visible{background:#e99a22;border-color:#e99a22;color:#102b4c;outline:2px solid #fff;outline-offset:2px}
    #raan-international .ri-slide-dots{display:flex;gap:9px;align-items:center;margin:0 8px}
    #raan-international .ri-slide-dots button{min-width:11px;width:11px;height:11px;padding:0;border:1px solid #fff;background:#ffffff50}
    #raan-international .ri-slide-dots button[aria-pressed="true"]{background:#e99a22;border-color:#e99a22;transform:scale(1.18)}
    #raan-international .ri-region-label{display:inline-flex;align-items:center;gap:9px;color:#f4b34c;font-size:12px;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
    #raan-international .ri-region-label:before{content:"";width:38px;height:4px;background:#e99a22;display:inline-block}
    #raan-international .ri-orbit{position:absolute;width:300px;height:300px;left:50%;top:47%;transform:translate(-50%,-50%);border:1px solid #ffffff50;border-radius:50%;box-shadow:0 0 0 38px #ffffff09,0 0 0 82px #ffffff07}
    #raan-international .ri-globe{position:absolute;width:190px;height:190px;left:50%;top:47%;transform:translate(-50%,-50%);border-radius:50%;background:radial-gradient(circle at 32% 25%,#9bbdd4,#477a9e 40%,#123452 100%);box-shadow:inset -20px -15px 35px #0004}
    #raan-international .ri-globe:before{content:"";position:absolute;inset:10px 45px;border:1px solid #ffffff55;border-radius:50%}
    #raan-international .ri-globe:after{content:"";position:absolute;inset:45px 0;border-block:1px solid #ffffff55;border-radius:50%}
    #raan-international .ri-node{position:absolute;padding:9px 13px;border:1px solid #ffffff38;border-radius:30px;background:#ffffff18;color:#fff;font-size:11px;font-weight:700;backdrop-filter:blur(8px)}
    #raan-international .ri-n1{top:16%;left:8%}#raan-international .ri-n2{right:7%;top:30%}#raan-international .ri-n3{left:9%;bottom:22%}#raan-international .ri-n4{right:8%;bottom:13%}
    #raan-international .ri-visual-caption{position:absolute;bottom:22px;left:25px;color:#dce8f1;font-size:11px;letter-spacing:.1em;text-transform:uppercase}
    #raan-international .ri-proof{position:relative;isolation:isolate;padding:58px 0 48px;margin-top:-1px;background:#082542;color:#fff;overflow:hidden}
    #raan-international .ri-proof:before{content:"";position:absolute;z-index:-1;left:-5%;top:-35px;width:110%;height:58px;background:#eda01f;border-radius:0 0 50% 50% / 0 0 100% 100%;transform:rotate(1.2deg)}
    #raan-international .ri-proof-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0}
    #raan-international .ri-proof-item{display:flex;align-items:center;gap:17px;padding:8px 22px;border-right:1px solid #ffffff70;min-width:0}
    #raan-international .ri-proof-item:first-child{padding-left:0}#raan-international .ri-proof-item:last-child{border:0;padding-right:0}
    #raan-international .ri-proof-icon{flex:0 0 52px;width:52px;height:52px;display:grid;place-items:center;color:#f0a126}
    #raan-international .ri-proof-icon svg{display:block;width:50px;height:50px;fill:none;stroke:#f0a126!important;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-proof-item strong{display:block;color:#fff;font-size:16px;line-height:1.25;margin-bottom:6px}
    #raan-international .ri-proof-item span{display:block;color:#e0e9f2;font-size:12px;line-height:1.55}
    #raan-international .ri-section{padding:86px 0}
    #raan-international .ri-section-head{max-width:100%;margin:0 auto 42px;text-align:center}
    #raan-international .ri-section-head h2{font-size:clamp(32px,4vw,48px);line-height:1.12;margin:18px auto 13px;max-width:1080px}
    #raan-international .ri-section-head p{font-size:16px;line-height:1.65;color:#45566a;max-width:920px;margin:0 auto}
    #raan-international .ri-services,#raan-international .ri-proof{position:relative;left:50%;width:100vw;max-width:100vw;margin-left:-50vw}
    #raan-international .ri-services{isolation:isolate;background:#fff;padding:70px 0 62px;overflow:hidden}
    #raan-international .ri-services:before,#raan-international .ri-services:after{content:"";position:absolute;z-index:-1;top:35px;width:190px;height:190px;opacity:.14;pointer-events:none;background-image:radial-gradient(#71839a 1.3px,transparent 1.5px);background-size:8px 8px;mask-image:radial-gradient(ellipse at center,#000 15%,transparent 72%)}
    #raan-international .ri-services:before{left:-55px}#raan-international .ri-services:after{right:-55px}
    #raan-international .ri-services .ri-wrap,#raan-international .ri-proof .ri-wrap{position:relative;width:min(1280px,calc(100% - 128px));max-width:none;margin-left:auto;margin-right:auto}
    #raan-international .ri-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
    #raan-international .ri-card{position:relative;display:grid;grid-template-columns:94px minmax(0,1fr) 42px;align-items:center;gap:18px;min-height:148px;padding:22px 18px 22px 20px;border:1px solid #e3e8ed;border-left:4px solid #efa01f;border-radius:17px;background:linear-gradient(145deg,#fff 0%,#fcfcfb 100%);box-shadow:0 10px 24px rgba(16,43,76,.09);transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease}
    #raan-international .ri-card:hover{transform:translateY(-4px);box-shadow:0 16px 30px rgba(16,43,76,.14);border-color:#f0c77e}
    #raan-international .ri-icon{display:grid;place-items:center;width:94px;height:94px;border-radius:20px;background:#fff5e6;color:#e79514}
    #raan-international .ri-icon svg{display:block;width:52px;height:52px;fill:none;stroke:currentColor;stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-card h3{font-size:19px;line-height:1.2;margin:0 0 9px;color:#10233e}
    #raan-international .ri-card p{font-size:14px;line-height:1.55;color:#344255;margin:0}
    #raan-international .ri-card-link{display:grid;place-items:center;width:42px;height:42px;border-radius:50%;background:#fff5e6;color:#102b4c;font-size:22px;transition:background .2s,color .2s}
    #raan-international .ri-card-link:hover{background:#e99a22;color:#102b4c}
    #raan-international .ri-card-link:focus-visible{outline:3px solid #102b4c;outline-offset:3px}
    #raan-international .ri-section.ri-services + .ri-proof{margin-top:0}
    #raan-international .ri-markets{position:relative;box-sizing:border-box;width:117.647059vw;max-width:117.647059vw;margin-left:calc(50% - 58.823529vw);margin-right:calc(50% - 58.823529vw);isolation:isolate;background:#fff;padding:86px 0 82px;overflow:hidden}
    #raan-international .ri-markets:before{content:"";position:absolute;z-index:-1;inset:0;background:radial-gradient(ellipse at 50% 0%,#f5f8fc 0,transparent 58%)}
    #raan-international .ri-markets .ri-wrap{position:relative;box-sizing:border-box;width:calc(100% - 64px);max-width:1520px;padding:0;margin-left:auto;margin-right:auto}
    #raan-international .ri-market-head{text-align:center;max-width:1040px;margin:0 auto 42px}
    #raan-international .ri-market-head .ri-kicker{display:inline-flex;align-items:center;gap:16px;letter-spacing:.13em}
    #raan-international .ri-market-head .ri-kicker:before,#raan-international .ri-market-head .ri-kicker:after{content:"";display:block;width:48px;height:2px;background:#e99a22}
    #raan-international .ri-market-head h2{font-size:clamp(32px,4vw,47px);line-height:1.12;margin:16px 0 12px;color:#10233e}
    #raan-international .ri-market-head h2 em{font-style:normal;color:#e99a22}
    #raan-international .ri-market-head p{font-size:16px;line-height:1.65;color:#45566a;margin:0}
    #raan-international .ri-paths{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
    #raan-international .ri-path{position:relative;isolation:isolate;display:flex;flex-direction:column;justify-content:flex-end;min-height:490px;padding:28px 27px 27px;border-radius:22px;overflow:hidden;background:#082542;color:#fff;box-shadow:0 12px 30px rgba(10,35,63,.13)}
    #raan-international .ri-path:before{content:"";position:absolute;z-index:-2;inset:0;background-image:var(--ri-market-image);background-size:cover;background-position:center;transition:transform .55s ease}
    #raan-international .ri-path:after{content:"";position:absolute;z-index:-1;inset:0;background:linear-gradient(180deg,rgba(5,24,44,.02) 0%,rgba(5,24,44,.12) 36%,rgba(4,27,51,.94) 63%,#041b33 100%)}
    #raan-international .ri-path:hover:before{transform:scale(1.045)}
    #raan-international .ri-path-content{position:relative;z-index:1}
    #raan-international .ri-path-top{display:flex;align-items:center;gap:13px;margin-bottom:12px}
    #raan-international .ri-path-symbol{display:grid;place-items:center;width:54px;height:54px;color:#f4a51e;font-size:42px;line-height:1;font-weight:500}
    #raan-international .ri-path-symbol svg{width:48px;height:48px;fill:none;stroke:#f4a51e;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-path h3{font-size:clamp(24px,2.2vw,30px);line-height:1.12;color:#fff;margin:0}
    #raan-international .ri-path p{font-size:14px;line-height:1.6;color:#e5edf5;margin:0 0 18px;max-width:390px}
    #raan-international .ri-path-tags{display:flex;align-items:center;flex-wrap:wrap;gap:10px 15px;margin:0 0 22px}
    #raan-international .ri-path-tags span{display:inline-flex;align-items:center;gap:6px;color:#f4f6f8;font-size:11px;font-weight:650;white-space:nowrap}
    #raan-international .ri-path-tags b{font-size:17px;line-height:1;color:#f4a51e}
    #raan-international .ri-path a{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 22px;border:2px solid #f0a01d;border-radius:28px;color:#fff;font-size:13px;font-weight:750;text-decoration:none;transition:background .2s,color .2s;}
    #raan-international .ri-path:nth-child(2) a{background:#f0a01d;color:#10233e}
    #raan-international .ri-path a:hover{background:#f0a01d;color:#10233e}
    #raan-international .ri-market-other{display:grid;grid-template-columns:88px minmax(0,1fr) auto;align-items:center;gap:24px;margin-top:34px;padding:27px 34px;border:1px solid #e8eaf0;border-radius:20px;background:linear-gradient(110deg,#fff8ed,#fff 72%);overflow:hidden}
    #raan-international .ri-market-other-icon{display:grid;place-items:center;width:74px;height:74px;color:#e99a22;border-right:1px solid #e99a22;padding-right:18px}
    #raan-international .ri-market-other-icon svg{width:62px;height:62px;fill:none;stroke:currentColor;stroke-width:1.8}
    #raan-international .ri-market-other h3{font-size:25px;line-height:1.2;color:#10233e;margin:0 0 6px}
    #raan-international .ri-market-other p{font-size:14px;line-height:1.55;color:#45566a;margin:0}
    #raan-international .ri-market-other .ri-btn{white-space:nowrap}
    #raan-international .ri-process-section{position:relative;box-sizing:border-box;width:117.647059vw;max-width:117.647059vw;margin-left:calc(50% - 58.823529vw);margin-right:calc(50% - 58.823529vw);padding:78px 0 70px;background:linear-gradient(180deg,#fff 0%,#fbfcfd 100%);overflow:hidden}
    #raan-international .ri-process-section:before{content:"";position:absolute;inset:0 0 auto;height:420px;pointer-events:none;background:radial-gradient(ellipse at 72% 0%,#f4f7fa 0,transparent 55%)}
    #raan-international .ri-process-wrap{position:relative;box-sizing:border-box;width:min(1520px,calc(100% - 64px));max-width:none;margin:0 auto}
    #raan-international .ri-process-head{text-align:center;margin:0 auto 42px;max-width:1280px}
    #raan-international .ri-process-head .ri-kicker{display:inline-flex;align-items:center;gap:16px;letter-spacing:.13em}
    #raan-international .ri-process-head .ri-kicker:before,#raan-international .ri-process-head .ri-kicker:after{content:"";display:block;width:48px;height:2px;background:#e99a22}
    #raan-international .ri-process-head h2{font-size:clamp(32px,3.5vw,48px);line-height:1.12;margin:16px auto 12px;color:#10233e;max-width:1250px}
    #raan-international .ri-process-head h2 em{font-style:normal;color:#e99a22}
    #raan-international .ri-process-head p{font-size:16px;line-height:1.65;color:#45566a;margin:0 auto;max-width:1180px}
    #raan-international .ri-process-layout{display:grid;grid-template-columns:minmax(270px,.78fr) minmax(0,2.22fr);gap:28px;align-items:stretch}
    #raan-international .ri-process-intro{display:flex;flex-direction:column;justify-content:center;padding:10px 14px 12px 0;min-width:0}
    #raan-international .ri-world-mark{width:100%;max-width:330px;height:116px;margin:0 0 12px;color:#d8e0e8}
    #raan-international .ri-world-mark svg{width:100%;height:100%;overflow:visible}
    #raan-international .ri-process-intro h3{font-size:clamp(25px,2.25vw,36px);line-height:1.12;letter-spacing:-.035em;color:#10233e;margin:0 0 17px}
    #raan-international .ri-process-intro h3 em{font-style:normal;color:#e99a22}
    #raan-international .ri-process-rule{width:58px;height:3px;background:#efa01f;margin:0 0 22px}
    #raan-international .ri-process-intro p{font-size:14px;line-height:1.7;color:#45566a;margin:0 0 20px}
    #raan-international .ri-process-points{display:grid;gap:12px}
    #raan-international .ri-process-points span{display:flex;align-items:flex-start;gap:10px;color:#10233e;font-size:13px;line-height:1.45;font-weight:700}
    #raan-international .ri-process-points b{display:grid;place-items:center;flex:0 0 25px;width:25px;height:25px;border-radius:50%;background:#102b4c;color:#f4b34c;font-size:14px}
    #raan-international .ri-steps{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;min-width:0}
    #raan-international .ri-step{position:relative;isolation:isolate;display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);align-items:stretch;min-height:222px;border:1px solid #e6eaf0;border-radius:19px;background:#fff;box-shadow:0 9px 24px rgba(16,43,76,.09);overflow:hidden;transition:transform .22s ease,box-shadow .22s ease}
    #raan-international .ri-step:hover{transform:translateY(-3px);box-shadow:0 15px 30px rgba(16,43,76,.14)}
    #raan-international .ri-step-copy{position:relative;z-index:2;display:flex;flex-direction:column;align-items:flex-start;justify-content:center;padding:20px 12px 19px 22px;min-width:0}
    #raan-international .ri-step-top{display:flex;align-items:center;gap:13px;margin-bottom:8px}
    #raan-international .ri-step-no{display:grid;place-items:center;width:48px;height:36px;border-radius:22px;background:#fff0d2;color:#9a5600;font-size:17px;font-weight:850}
    #raan-international .ri-step-icon{display:grid;place-items:center;width:42px;height:42px;color:#f0a01d}
    #raan-international .ri-step-icon svg{width:40px;height:40px;fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-step h3{font-size:clamp(20px,1.7vw,27px);line-height:1.12;letter-spacing:-.025em;color:#10233e;margin:0 0 9px}
    #raan-international .ri-step p{font-size:13px;line-height:1.5;color:#344255;margin:0 0 13px}
    #raan-international .ri-step-link{display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#fff2d8;color:#102b4c;font-size:23px;line-height:1;text-decoration:none;transition:background .2s,color .2s}
    #raan-international .ri-step-link:hover{background:#efa01f;color:#10233e}
    #raan-international .ri-step-image{position:relative;min-width:0;overflow:hidden;background:#dfe7ed}
    #raan-international .ri-step-image:before{content:"";position:absolute;z-index:1;inset:0 auto 0 -1px;width:35%;background:#fff;clip-path:polygon(0 0,100% 0,76% 100%,0 100%)}
    #raan-international .ri-step-image:after{content:"";position:absolute;z-index:2;inset:0 auto 0 0;width:calc(35% + 3px);background:#efa01f;clip-path:polygon(0 0,100% 0,78% 100%,0 100%);transform:translateX(3px);opacity:.95}
    #raan-international .ri-step-image img{display:block;width:100%;height:100%;min-height:222px;object-fit:cover;object-position:center;transition:transform .45s ease}
    #raan-international .ri-step:hover .ri-step-image img{transform:scale(1.045)}
    #raan-international .ri-process-promise{display:grid;grid-template-columns:minmax(0,1.35fr) repeat(3,minmax(0,1fr));align-items:center;gap:20px;margin:34px 0 0;padding:24px 28px;border-radius:21px;background:linear-gradient(110deg,#071f39,#0d3457);color:#fff;box-shadow:0 13px 30px rgba(7,31,57,.15)}
    #raan-international .ri-promise-lead{display:flex;align-items:center;gap:16px;padding-right:20px;border-right:1px solid #f0a01d88}
    #raan-international .ri-promise-lead svg{flex:0 0 54px;width:54px;height:54px;fill:none;stroke:#f4a51e;stroke-width:2.1;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-promise-lead strong{display:block;font-size:clamp(17px,1.5vw,23px);line-height:1.18;color:#fff}
    #raan-international .ri-promise-lead em{display:block;font-style:normal;color:#f4a51e}
    #raan-international .ri-promise-item{display:flex;align-items:center;gap:12px;min-width:0}
    #raan-international .ri-promise-item svg{flex:0 0 42px;width:42px;height:42px;fill:none;stroke:#f4a51e;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-promise-item span{font-size:13px;line-height:1.5;color:#e8eef4}
    #raan-international .ri-promise-item strong{display:block;color:#fff;font-size:13px;margin-bottom:2px}
    #raan-international .ri-compliance{position:relative;isolation:isolate;box-sizing:border-box;width:117.647059vw;max-width:117.647059vw;margin-left:calc(50% - 58.823529vw);margin-right:calc(50% - 58.823529vw);padding:92px 0 105px;overflow:hidden;color:#fff;background:radial-gradient(ellipse at 20% 95%,rgba(16,79,124,.75),transparent 42%),linear-gradient(118deg,#061b32 0%,#092b4a 52%,#0d3658 100%)}
    #raan-international .ri-compliance:before{content:"";position:absolute;z-index:-1;inset:0;background:linear-gradient(135deg,transparent 0 39%,rgba(48,117,163,.13) 39.1%,transparent 61%),radial-gradient(ellipse at 80% 15%,rgba(45,112,157,.22),transparent 45%);pointer-events:none}
    #raan-international .ri-compliance:after{content:"";position:absolute;z-index:3;left:-2%;right:-2%;bottom:-2px;height:48px;background:#f5f7fa;clip-path:polygon(0 0,13% 42%,30% 82%,49% 96%,69% 78%,86% 38%,100% 0,100% 100%,0 100%);pointer-events:none}
    #raan-international .ri-compliance-grid{position:relative;display:grid;grid-template-columns:minmax(0,.92fr) minmax(0,1.38fr);gap:54px;align-items:center;width:min(1440px,calc(100% - 72px));max-width:none}
    #raan-international .ri-compliance-copy{position:relative;z-index:2;align-self:center;padding:0 0 12px}
    #raan-international .ri-compliance .ri-kicker{display:inline-flex;align-items:center;gap:16px;color:#f4a51e;letter-spacing:.13em;font-weight:800}
    #raan-international .ri-compliance .ri-kicker:before,#raan-international .ri-compliance .ri-kicker:after{content:"";display:block;width:36px;height:2px;background:#f4a51e}
    #raan-international .ri-compliance h2{font-size:clamp(34px,3.5vw,51px);line-height:1.08;letter-spacing:-.035em;color:#fff;margin:22px 0 19px;max-width:650px}
    #raan-international .ri-compliance h2 em{font-style:normal;color:#f4a51e}
    #raan-international .ri-compliance p{font-size:15px;line-height:1.75;color:#d3e0eb;max-width:580px;margin:0}
    #raan-international .ri-compliance-map{position:relative;width:min(100%,550px);height:205px;margin:18px 0 -12px;opacity:.95}
    #raan-international .ri-compliance-map svg{display:block;width:100%;height:100%;overflow:visible}
    #raan-international .ri-compliance-map .ri-map-dots{fill:#b9d2e5;opacity:.7}
    #raan-international .ri-compliance-map .ri-map-route{fill:none;stroke:#f4a51e;stroke-width:2;stroke-linecap:round}
    #raan-international .ri-compliance-map .ri-map-point{fill:#f4a51e;stroke:#fff;stroke-width:2}
    #raan-international .ri-checks{position:relative;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px 20px;min-width:0}
    #raan-international .ri-checks:before{content:"";position:absolute;z-index:-1;left:10%;right:10%;top:50%;height:2px;background:#f4a51e;opacity:.9}
    #raan-international .ri-checks:after{content:"";position:absolute;z-index:-1;top:13%;bottom:13%;left:50%;width:2px;background:#f4a51e;opacity:.9}
    #raan-international .ri-check{position:relative;display:flex;flex-direction:column;align-items:flex-start;min-height:220px;padding:22px 23px 20px;border:1px solid rgba(82,166,214,.65);border-radius:18px;background:linear-gradient(145deg,rgba(19,67,103,.92),rgba(7,34,60,.96));box-shadow:0 12px 28px rgba(0,0,0,.16),inset 0 1px 0 rgba(255,255,255,.08);font-size:13px;line-height:1.6;color:#e7eff6;backdrop-filter:blur(8px)}
    #raan-international .ri-check-top{display:flex;align-items:center;gap:17px;margin-bottom:14px}
    #raan-international .ri-check-icon{display:grid;place-items:center;width:54px;height:54px;color:#f4a51e}
    #raan-international .ri-check-icon svg{width:52px;height:52px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-check-divider{width:1px;height:44px;background:rgba(255,255,255,.65)}
    #raan-international .ri-check-number{display:grid;place-items:center;min-width:55px;height:38px;padding:0 12px;border-radius:22px;background:rgba(164,195,219,.2);color:#fff;font-size:17px;font-weight:800}
    #raan-international .ri-check h3{font-size:clamp(17px,1.45vw,22px);line-height:1.18;letter-spacing:-.02em;color:#fff;margin:0 0 9px}
    #raan-international .ri-check p{font-size:13px;line-height:1.55;color:#d6e4ef;margin:0}
    #raan-international .ri-compliance-note{display:flex;align-items:center;gap:10px;margin:24px 0 0;color:#d3e0eb;font-size:12px;line-height:1.55}
    #raan-international .ri-compliance-note svg{flex:0 0 19px;width:19px;height:19px;fill:none;stroke:#f4a51e;stroke-width:2}
    #raan-international .ri-cta{position:relative;isolation:isolate;overflow:hidden;box-sizing:border-box;width:117.647059vw;max-width:117.647059vw;margin-left:calc(50% - 58.823529vw);margin-right:calc(50% - 58.823529vw);padding:clamp(64px,7vw,104px) 0;background:radial-gradient(ellipse at 78% 48%,rgba(18,91,143,.42),transparent 42%),linear-gradient(118deg,#061a30 0%,#092b49 58%,#0c3455 100%);color:#fff}
    #raan-international .ri-cta:before{content:"";position:absolute;z-index:-1;inset:0;background:linear-gradient(135deg,transparent 0 68%,rgba(255,255,255,.035) 68.1%,transparent 68.5%),radial-gradient(ellipse at 12% 100%,rgba(13,80,125,.35),transparent 42%);pointer-events:none}
    #raan-international .ri-cta .ri-wrap{width:min(1440px,calc(100% - 96px));max-width:none;margin:0 auto;padding:0}
    #raan-international .ri-cta-box{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(420px,.95fr);align-items:center;gap:clamp(25px,4vw,68px);width:100%;max-width:none;padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
    #raan-international .ri-cta-copy{position:relative;z-index:2;max-width:760px}
    #raan-international .ri-cta .ri-kicker{display:inline-flex;align-items:center;gap:16px;color:#f4a51e;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}
    #raan-international .ri-cta .ri-kicker:before{content:"";width:40px;height:3px;background:#f4a51e}
    #raan-international .ri-cta h2{font-size:clamp(40px,5.1vw,72px);line-height:1.02;letter-spacing:-.045em;color:#fff;margin:27px 0 22px;max-width:760px}
    #raan-international .ri-cta h2 em{font-style:normal;color:#f4a51e}
    #raan-international .ri-cta p{font-size:clamp(15px,1.25vw,18px);line-height:1.65;color:#d6e3ef;max-width:690px;margin:0}
    #raan-international .ri-cta-actions{display:flex;align-items:center;flex-wrap:wrap;gap:14px;margin-top:32px}
    #raan-international .ri-cta-actions .ri-btn{min-height:58px;padding:0 26px;border-radius:999px;font-size:15px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;gap:12px;text-decoration:none;transition:transform .2s ease,box-shadow .2s ease}
    #raan-international .ri-cta-actions .ri-btn:hover{transform:translateY(-2px)}
    #raan-international .ri-cta-actions .ri-primary{background:linear-gradient(110deg,#ffb52d,#f29b12);color:#092744;box-shadow:0 12px 28px rgba(242,155,18,.2)}
    #raan-international .ri-cta-actions .ri-secondary{border:1.5px solid rgba(255,255,255,.8);background:rgba(4,26,47,.3);color:#fff}
    #raan-international .ri-cta-actions .ri-secondary svg{width:22px;height:22px;stroke:#f4a51e;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-cta-benefits{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0;margin-top:48px;max-width:820px}
    #raan-international .ri-cta-benefit{display:flex;align-items:center;gap:13px;min-width:0;padding:0 19px;border-right:1px solid rgba(215,231,244,.35);color:#f2f6fa;font-size:13px;line-height:1.4}
    #raan-international .ri-cta-benefit:first-child{padding-left:0}
    #raan-international .ri-cta-benefit:last-child{border:0;padding-right:0}
    #raan-international .ri-cta-benefit-icon{display:grid;place-items:center;flex:0 0 54px;width:54px;height:54px;border:1px solid rgba(151,194,225,.36);border-radius:15px;background:linear-gradient(145deg,rgba(83,139,179,.28),rgba(6,32,57,.82));box-shadow:inset 0 1px 0 rgba(255,255,255,.1),0 8px 20px rgba(0,0,0,.18);color:#f4a51e}
    #raan-international .ri-cta-benefit-icon svg{width:32px;height:32px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    #raan-international .ri-cta-benefit strong{display:block;color:#fff;font-size:14px;font-weight:750}
    #raan-international .ri-cta-globe{position:relative;min-width:0;min-height:500px;display:flex;align-items:center;justify-content:center;margin-right:-7vw}
    #raan-international .ri-cta-globe:before{content:"";position:absolute;width:90%;aspect-ratio:1;border-radius:50%;background:radial-gradient(circle,rgba(29,112,169,.34),rgba(14,66,108,.1) 52%,transparent 70%);filter:blur(16px)}
    #raan-international .ri-cta-globe svg{position:relative;display:block;width:min(112%,690px);height:auto;overflow:visible;filter:drop-shadow(0 25px 40px rgba(0,0,0,.28))}
    #raan-international .ri-cta-globe .ri-globe-route{fill:none;stroke:#ffc15a;stroke-width:2.2;stroke-linecap:round;filter:url(#ri-cta-glow)}
    #raan-international .ri-cta-globe .ri-globe-pin{fill:#ffb329;stroke:#fff;stroke-width:2.4}
    #raan-international .ri-cta-globe .ri-globe-land{fill:#f5b84d;stroke:#ffd88e;stroke-width:1;opacity:.88}
    #raan-international .ri-cta-globe .ri-globe-grid{fill:none;stroke:#8ac9f2;stroke-width:1;opacity:.25}
    #raan-international .ri-cta-globe .ri-globe-shine{fill:none;stroke:#e4f4ff;stroke-width:3;opacity:.65}
    @media(max-width:1100px){#raan-international .ri-process-layout{grid-template-columns:minmax(230px,.7fr) minmax(0,1.8fr);gap:20px}#raan-international .ri-step{grid-template-columns:minmax(0,1fr) minmax(0,.9fr);min-height:205px}#raan-international .ri-step-copy{padding:16px 8px 16px 16px}#raan-international .ri-step-image img{min-height:205px}#raan-international .ri-process-promise{gap:14px;padding:22px 20px}#raan-international .ri-path{min-height:465px;padding:23px 20px}#raan-international .ri-path-tags{gap:8px 10px}#raan-international .ri-market-other{grid-template-columns:72px minmax(0,1fr) auto;padding:24px}#raan-international .ri-grid{grid-template-columns:repeat(2,minmax(0,1fr))}#raan-international .ri-card{grid-template-columns:76px minmax(0,1fr) 38px;gap:14px}#raan-international .ri-icon{width:76px;height:76px}#raan-international .ri-icon svg{width:44px;height:44px}}
    @media(max-width:900px){#raan-international .ri-process-layout{grid-template-columns:1fr;gap:24px}#raan-international .ri-process-intro{max-width:760px;padding:0}#raan-international .ri-world-mark{height:90px;max-width:270px}#raan-international .ri-process-intro h3{max-width:650px}#raan-international .ri-process-promise{grid-template-columns:1fr 1fr}#raan-international .ri-promise-lead{border-right:0;padding-right:0}#raan-international .ri-paths{grid-template-columns:repeat(2,minmax(0,1fr))}#raan-international .ri-path:last-child{grid-column:1/-1;min-height:400px}#raan-international .ri-market-other{grid-template-columns:64px minmax(0,1fr)}#raan-international .ri-market-other .ri-btn{grid-column:2;justify-self:start}#raan-international .ri-hero-grid{grid-template-columns:1fr;gap:28px}#raan-international .ri-compliance-grid{grid-template-columns:1fr;gap:25px}#raan-international .ri-proof-row{grid-template-columns:repeat(2,minmax(0,1fr));row-gap:22px}#raan-international .ri-proof-item:nth-child(2){border:0}#raan-international .ri-proof-item:nth-child(3){padding-left:0}}
    @media(max-width:767px){#raan-international .ri-process-section{width:100vw;max-width:100vw;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw)}#raan-international .ri-process-wrap{width:calc(100% - 34px)}#raan-international .ri-process-head{margin-bottom:28px}#raan-international .ri-process-layout{gap:20px}#raan-international .ri-process-intro h3{font-size:29px}#raan-international .ri-steps{gap:13px}#raan-international .ri-step{min-height:190px}#raan-international .ri-step-image img{min-height:190px}#raan-international .ri-step-copy{padding:15px 7px 14px 14px}#raan-international .ri-step-no{width:40px;height:32px;font-size:15px}#raan-international .ri-step-icon{width:34px;height:34px}#raan-international .ri-step-icon svg{width:33px;height:33px}#raan-international .ri-step h3{font-size:20px}#raan-international .ri-step p{font-size:12px}#raan-international .ri-process-promise{grid-template-columns:1fr 1fr;gap:17px;padding:21px}#raan-international .ri-promise-lead{grid-column:1/-1;padding-bottom:15px;border-bottom:1px solid #f0a01d88}#raan-international .ri-promise-item svg{width:34px;height:34px;flex-basis:34px}#raan-international .ri-hero{left:50%;width:100vw;max-width:100vw;margin-left:-50vw;min-height:700px;height:700px}#raan-international .ri-carousel-slide{padding:42px 0 78px;background-position:62% center}#raan-international .ri-hero-grid{gap:20px}#raan-international .ri-visual{display:none!important}#raan-international .ri-hero-points{margin-top:18px}}
    @media(max-width:1100px){#raan-international .ri-cta .ri-wrap{width:calc(100% - 56px)}#raan-international .ri-cta-box{grid-template-columns:minmax(0,1fr) minmax(330px,.8fr);gap:22px;width:100%}#raan-international .ri-cta-globe{min-height:390px;margin-right:-5vw}#raan-international .ri-cta-benefit{padding:0 10px;gap:8px;font-size:12px}#raan-international .ri-cta-benefit-icon{flex-basis:44px;width:44px;height:44px}#raan-international .ri-cta-benefit-icon svg{width:27px;height:27px}}
    @media(max-width:900px){#raan-international .ri-cta .ri-wrap{width:calc(100% - 48px)}#raan-international .ri-cta-box{grid-template-columns:1fr;gap:8px;width:100%}#raan-international .ri-cta-copy{max-width:760px}#raan-international .ri-cta-globe{min-height:0;max-height:440px;width:min(100%,540px);margin:-4px auto -18px}#raan-international .ri-cta-globe svg{width:100%}}
    @media(max-width:600px){#raan-international .ri-cta{width:100vw;max-width:100vw;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw);padding:62px 0 70px}#raan-international .ri-cta .ri-wrap{width:calc(100% - 36px)}#raan-international .ri-cta-box{width:100%;gap:12px}#raan-international .ri-cta .ri-kicker{font-size:10px;letter-spacing:.1em;gap:10px}#raan-international .ri-cta .ri-kicker:before{width:26px}#raan-international .ri-cta h2{font-size:clamp(37px,10vw,48px);margin:19px 0 15px}#raan-international .ri-cta p{font-size:14px;line-height:1.65}#raan-international .ri-cta-actions{display:grid;grid-template-columns:1fr;gap:11px;margin-top:23px}#raan-international .ri-cta-actions .ri-btn{min-height:54px;font-size:14px}#raan-international .ri-cta-benefits{grid-template-columns:1fr;gap:12px;margin-top:24px}#raan-international .ri-cta-benefit,#raan-international .ri-cta-benefit:first-child,#raan-international .ri-cta-benefit:last-child{padding:0;border:0;gap:12px;font-size:13px}#raan-international .ri-cta-benefit-icon{flex-basis:43px;width:43px;height:43px;border-radius:12px}#raan-international .ri-cta-benefit-icon svg{width:26px;height:26px}#raan-international .ri-cta-globe{width:min(100%,410px);margin:0 auto -5px}#raan-international .ri-cta-globe svg{width:100%}}
    @media(max-width:400px){#raan-international .ri-cta-benefit strong{font-size:13px}}
    @media(max-width:400px){#raan-international .ri-process-promise{grid-template-columns:1fr}#raan-international .ri-promise-item{gap:14px}#raan-international .ri-promise-item span{font-size:13px}}
    @media(max-width:1100px){#raan-international .ri-compliance-grid{grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:28px;width:calc(100% - 48px)}#raan-international .ri-check{min-height:225px;padding:18px}#raan-international .ri-check h3{font-size:18px}}
    @media(max-width:900px){#raan-international .ri-compliance{padding:76px 0 85px}#raan-international .ri-compliance-grid{grid-template-columns:1fr;gap:30px;width:calc(100% - 48px)}#raan-international .ri-compliance-copy{max-width:760px}#raan-international .ri-compliance-map{max-width:480px;height:155px;margin:14px 0 -8px}#raan-international .ri-checks{gap:16px}#raan-international .ri-check{min-height:195px}}
    @media(max-width:600px){#raan-international .ri-compliance{width:100vw;max-width:100vw;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw);padding:62px 0 78px}#raan-international .ri-compliance-grid{width:calc(100% - 36px);gap:24px}#raan-international .ri-compliance h2{font-size:34px;margin:17px 0 14px}#raan-international .ri-compliance p{font-size:14px;line-height:1.7}#raan-international .ri-compliance-map{height:125px;margin:10px 0 -4px}#raan-international .ri-checks{grid-template-columns:1fr;gap:13px}#raan-international .ri-checks:before,#raan-international .ri-checks:after{display:none}#raan-international .ri-check{min-height:0;padding:17px 18px;border-radius:15px}#raan-international .ri-check-top{gap:13px;margin-bottom:10px}#raan-international .ri-check-icon{width:43px;height:43px}#raan-international .ri-check-icon svg{width:42px;height:42px}#raan-international .ri-check-divider{height:36px}#raan-international .ri-check-number{min-width:48px;height:33px;font-size:15px}#raan-international .ri-check h3{font-size:19px}#raan-international .ri-check p{font-size:13px}#raan-international .ri-compliance-note{align-items:flex-start;font-size:11px;margin-top:17px}}
    @media(prefers-reduced-motion:reduce){#raan-international .ri-slide{animation:none!important;opacity:0!important}#raan-international .ri-slide:first-child{opacity:1!important}}
    @media(max-width:600px){#raan-international .ri-markets{width:100vw;max-width:100vw;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw)}#raan-international .ri-wrap{width:calc(100% - 34px)}#raan-international .ri-services .ri-wrap,#raan-international .ri-proof .ri-wrap{width:calc(100% - 34px);left:auto;transform:none;margin-left:auto;margin-right:auto}#raan-international .ri-markets .ri-wrap{width:calc(100% - 34px);max-width:none;padding:0;left:auto;transform:none;margin-left:auto;margin-right:auto}#raan-international .ri-hero{min-height:700px;height:700px}#raan-international .ri-carousel-slide{padding:38px 0 78px}#raan-international h1{font-size:41px}#raan-international .ri-lead{font-size:15px;line-height:1.55}#raan-international .ri-visual{display:none!important}#raan-international .ri-orbit{width:235px;height:235px}#raan-international .ri-globe{width:150px;height:150px}#raan-international .ri-node{font-size:9px;padding:8px 10px}#raan-international .ri-hero-points{grid-template-columns:1fr;gap:10px}#raan-international .ri-hero-point{padding:0;border:0;display:flex;align-items:center;gap:9px}#raan-international .ri-hero-point i{font-size:18px;margin:0}#raan-international .ri-hero-point b{margin:0}#raan-international .ri-slide-controls{bottom:20px}#raan-international .ri-n1{left:4%}#raan-international .ri-n2{right:4%}#raan-international .ri-n3{left:4%}#raan-international .ri-n4{right:4%}#raan-international .ri-section{padding:60px 0}#raan-international .ri-grid,#raan-international .ri-paths,#raan-international .ri-steps,#raan-international .ri-checks{grid-template-columns:1fr}#raan-international .ri-path,#raan-international .ri-path:last-child{grid-column:auto;min-height:440px;padding:23px 21px}#raan-international .ri-market-head{margin-bottom:30px}#raan-international .ri-market-head .ri-kicker:before,#raan-international .ri-market-head .ri-kicker:after{width:24px}#raan-international .ri-market-other{grid-template-columns:1fr;gap:12px;padding:23px}#raan-international .ri-market-other-icon{width:58px;height:58px;border:0;padding:0}#raan-international .ri-market-other-icon svg{width:52px;height:52px}#raan-international .ri-market-other h3{font-size:22px}#raan-international .ri-market-other .ri-btn{grid-column:auto;width:100%}#raan-international .ri-card{grid-template-columns:64px minmax(0,1fr) 36px;gap:13px;min-height:112px;padding:15px 13px}#raan-international .ri-icon{width:64px;height:64px;border-radius:15px}#raan-international .ri-icon svg{width:37px;height:37px}#raan-international .ri-card h3{font-size:17px}#raan-international .ri-card p{font-size:13px}#raan-international .ri-card-link{width:36px;height:36px}#raan-international .ri-proof{padding:48px 0 35px}#raan-international .ri-proof-row{grid-template-columns:1fr;gap:16px}#raan-international .ri-proof-item,#raan-international .ri-proof-item:first-child,#raan-international .ri-proof-item:nth-child(3){padding:0;border:0}#raan-international .ri-proof-icon{flex-basis:44px;width:44px;height:44px}#raan-international .ri-proof-icon svg{width:42px;height:42px}#raan-international .ri-cta-box{grid-template-columns:1fr;gap:18px;width:calc(100% - 36px)}#raan-international .ri-cta-globe{min-height:0;max-height:390px;margin:0 auto;width:min(100%,500px)}#raan-international .ri-cta-globe svg{width:100%}#raan-international .ri-cta-benefits{margin-top:30px}#raan-international .ri-cta-actions{gap:10px}#raan-international .ri-cta-actions .ri-btn{width:100%}}
    </style>
    <?php
}, 120);

// International uses the established Africa header contract, with its own menu and market actions.
add_action('wp_head', function() {
    if (!raan_intl_is_route()) return;
    ?>
    <style id="raan-international-shared-header">
      /* Match the Africa market's navy utility strip and navigation. */
      .ekit-template-content-header,
      .ekit-template-content-header .elementor-1856 {
        box-sizing:border-box;
        width:100%;
        max-width:100%;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 {
        box-sizing:border-box;
        min-height:70px;
        margin:0!important;
        padding-top:8px!important;
        padding-bottom:8px!important;
        background:#102b4c!important;
        border-bottom:1px solid rgba(255,255,255,.14);
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 > .elementor-container {
        box-sizing:border-box;
        display:flex;
        align-items:center;
        min-height:70px;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 .elementor-icon-box-title,
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 .elementor-icon-box-title a,
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 .elementor-icon-box-description,
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 .elementor-icon-box-description a {
        color:#fff!important;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 .elementor-icon-box-icon .elementor-icon {
        color:#e99a22!important;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 .elementor-icon-box-title {font-weight:600;}
      .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 .elementor-icon-box-description {font-size:13px;line-height:1.45;}

      .ekit-template-content-header .elementor-1856 #raan-market-switcher .raan-market-toggle {
        min-height:44px;padding:10px 18px;border-radius:8px;border:1px solid #e99a22;
        background:#e99a22;box-shadow:0 3px 10px rgba(0,0,0,.12);font-size:14px;font-weight:600;
        transition:background-color .2s ease,border-color .2s ease,box-shadow .2s ease;
      }
      .ekit-template-content-header .elementor-1856 #raan-market-switcher .raan-market-toggle:hover,
      .ekit-template-content-header .elementor-1856 #raan-market-switcher .raan-market-toggle:focus {
        background:#fff;border-color:#fff;color:#102b4c;box-shadow:0 4px 12px rgba(0,0,0,.14);
      }
      .ekit-template-content-header .elementor-1856 #raan-market-switcher .raan-market-chevron {color:inherit;}

      .ekit-template-content-header .elementor-1856 .elementor-element-c076a11 {
        box-sizing:border-box;min-height:92px;margin:0!important;padding:0!important;
        background:#102b4c!important;background-image:none!important;position:relative!important;z-index:99990!important;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-c076a11 > .elementor-container {
        box-sizing:border-box;display:flex;align-items:center;min-height:92px;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-7115715 img {
        display:block;max-height:54px;width:auto;object-fit:contain;opacity:1!important;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-7115715 a {
        display:inline-block;background:none!important;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .elementor-item {
        color:#fff!important;font-weight:600;transition:color .2s ease,background-color .2s ease;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .elementor-item:hover,
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .elementor-item:focus,
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .elementor-item.elementor-item-active {
        color:#e99a22!important;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-5764720 .elementor-button {
        min-height:44px;padding:11px 22px!important;border-radius:8px!important;font-size:15px;line-height:1.2;
        background:#e99a22;color:#102b4c!important;border:1px solid #e99a22;font-weight:700;
        box-shadow:0 4px 12px rgba(16,43,76,.16);
        transition:background-color .2s ease,border-color .2s ease,box-shadow .2s ease,transform .2s ease;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-5764720 .elementor-button:hover,
      .ekit-template-content-header .elementor-1856 .elementor-element-5764720 .elementor-button:focus {
        background:#fff;border-color:#fff;color:#102b4c!important;box-shadow:0 6px 16px rgba(16,43,76,.2);transform:translateY(-1px);
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu {
        min-width:300px;padding:8px;background:#fff;border:1px solid rgba(16,43,76,.08);border-radius:12px;
        box-shadow:0 16px 36px rgba(16,43,76,.18);
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu a {
        display:flex;align-items:center;min-height:42px;padding:10px 14px;border-radius:7px;color:#26384d!important;
        font-size:15px;font-weight:500;line-height:1.4;transition:color .18s ease,background-color .18s ease;
      }
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu a:hover,
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu a:focus,
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main .sub-menu a.highlighted {color:#102b4c!important;background:#fff4e3;}

      .ekit-template-content-header,
      .ekit-template-content-header .elementor-1856,
      .ekit-template-content-header .elementor-1856 .elementor-element-c076a11,
      .ekit-template-content-header .elementor-1856 .elementor-element-c076a11 > .elementor-container,
      .ekit-template-content-header .elementor-1856 .elementor-element-c076a11 .elementor-column,
      .ekit-template-content-header .elementor-1856 .elementor-element-c076a11 .elementor-widget-wrap,
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0,
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-widget-container,
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-nav-menu--main {overflow:visible!important;}
      .ekit-template-content-header {position:relative!important;z-index:99990!important;}
      .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 {position:relative!important;z-index:99999!important;}

      @media(max-width:767px){
        html:has(body.raan-international-market){zoom:1!important;}
        .ekit-template-content-header .elementor-1856 .elementor-element-4a20b8a9 {display:none!important;}
        .ekit-template-content-header .elementor-1856 .elementor-element-c076a11 {height:108px!important;min-height:108px!important;margin:0!important;padding:0!important;}
        .ekit-template-content-header .elementor-1856 .elementor-element-c076a11 > .elementor-container {
          display:flex!important;flex-direction:row!important;align-items:center!important;flex-wrap:nowrap!important;gap:8px!important;
          width:100vw!important;max-width:100vw!important;height:108px!important;min-height:108px!important;padding:0 14px!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-8a49921 {
          display:block!important;order:0!important;flex:0 0 69%!important;width:69%!important;max-width:69%!important;padding:0!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-5733b9e > .elementor-container {
          display:flex!important;flex-direction:row!important;align-items:center!important;justify-content:space-between!important;
          flex-wrap:nowrap!important;gap:8px!important;width:100%!important;max-width:100%!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-c7026c3 {
          order:0!important;display:flex!important;flex:0 0 44px!important;width:44px!important;max-width:44px!important;padding:0!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 {width:44px!important;max-width:44px!important;margin:0!important;}
        .ekit-template-content-header .elementor-1856 .elementor-menu-toggle {
          display:flex!important;align-items:center!important;justify-content:center!important;width:44px!important;height:44px!important;
          padding:0!important;border-radius:12px!important;background:#e99a22!important;color:#102b4c!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-b525ae2 {
          order:1!important;display:flex!important;align-items:center!important;flex:1 1 auto!important;width:auto!important;max-width:none!important;padding:0!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-7115715 {width:100%!important;width:178px!important;max-width:178px!important;margin:0!important;}
        .ekit-template-content-header .elementor-1856 .elementor-element-7115715 img {
          display:block!important;width:178px!important;max-width:100%!important;height:auto!important;max-height:54px!important;opacity:1!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-01cd4c4 {
          display:block!important;order:1!important;flex:0 0 29%!important;width:29%!important;max-width:29%!important;padding:0!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-55b685a {display:block!important;width:100%!important;}
        .ekit-template-content-header .elementor-1856 .elementor-element-55b685a .elementor-social-icons-wrapper {
          display:flex!important;justify-content:flex-end!important;gap:12px!important;flex-wrap:nowrap!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-55b685a .elementor-icon {
          display:flex!important;align-items:center!important;justify-content:center!important;
          width:30px!important;height:30px!important;line-height:30px!important;background:#fff!important;color:#17395f!important;fill:#17395f!important;border-radius:50%!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-55b685a .elementor-icon svg {
          display:block!important;width:15px!important;height:15px!important;max-width:15px!important;max-height:15px!important;overflow:visible!important;
        }
        .ekit-template-content-header .elementor-1856 .elementor-element-55b685a .elementor-icon svg path,
        .ekit-template-content-header .elementor-1856 .elementor-element-55b685a .elementor-icon i {color:#17395f!important;fill:#17395f!important;}
        .ekit-template-content-header .elementor-1856 .elementor-element-5733b9e,
        .ekit-template-content-header .elementor-1856 .elementor-element-5733b9e > .elementor-container,
        .ekit-template-content-header .elementor-1856 .elementor-element-8a49921,
        .ekit-template-content-header .elementor-1856 .elementor-element-01cd4c4 {box-sizing:border-box!important;}
      }
      @media(prefers-reduced-motion:reduce){
        .ekit-template-content-header .elementor-1856 .elementor-element-a65d3a0 .elementor-item,
        .ekit-template-content-header .elementor-1856 .elementor-element-5764720 .elementor-button {transition:none;}
      }

    /* Lead slide visual refresh: retain the existing four-slide carousel and controls. */
    #raan-international .ri-hero:has(.ri-carousel-slide--lead){height:620px;min-height:620px}
    #raan-international .ri-hero:has(.ri-carousel-slide--lead) .ri-slide-controls{justify-content:flex-end;padding-right:38px}
    @media(min-width:768px) and (max-width:900px){#raan-international .ri-hero:has(.ri-carousel-slide--lead){height:850px;min-height:850px}}
    @media(max-width:767px){#raan-international .ri-hero:has(.ri-carousel-slide--lead) .ri-slide-controls{justify-content:center;padding-right:0}}
    #raan-international .ri-carousel-slide--lead{background-color:#21094d;background-image:radial-gradient(ellipse at 78% 44%,rgba(132,35,226,.78) 0%,rgba(82,20,151,.44) 34%,transparent 63%),radial-gradient(ellipse at 48% 100%,rgba(106,24,190,.5),transparent 48%),linear-gradient(112deg,#16092f 0%,#26094f 52%,#35106c 100%);background-size:cover;background-position:center}
    #raan-international .ri-carousel-slide--lead:before{content:"";position:absolute;inset:0;z-index:0;pointer-events:none;background:linear-gradient(120deg,transparent 0 67%,rgba(255,255,255,.035) 67.2%,transparent 67.6%),radial-gradient(ellipse at 72% 12%,rgba(180,100,255,.18),transparent 40%)}
    #raan-international .ri-carousel-slide--lead .ri-hero-grid{position:relative;z-index:1;grid-template-columns:minmax(0,.93fr) minmax(0,1.07fr);gap:20px;align-items:center;padding-top:14px;padding-bottom:8px}
    #raan-international .ri-carousel-slide--lead .ri-hero-copy{position:relative;z-index:2;max-width:680px}
    #raan-international .ri-carousel-slide--lead .ri-lead-pill{display:inline-flex;align-items:center;padding:11px 20px;border:1px solid rgba(220,170,255,.28);border-radius:30px;background:rgba(121,39,177,.46);color:#fff;font-size:14px;font-weight:750;letter-spacing:0;box-shadow:0 8px 24px rgba(0,0,0,.12)}
    #raan-international .ri-carousel-slide--lead h1{max-width:690px;margin:22px 0 20px;font-size:clamp(43px,4.25vw,62px);line-height:1.04;letter-spacing:-.045em;font-weight:800;color:#fff}
    #raan-international .ri-carousel-slide--lead h1 em{color:#ff6a16;font-style:normal;white-space:normal}
    #raan-international .ri-carousel-slide--lead .ri-lead{max-width:590px;color:#f1eafa;font-size:17px;line-height:1.58;margin:0}
    #raan-international .ri-carousel-slide--lead .ri-actions{gap:14px;margin-top:25px}
    #raan-international .ri-carousel-slide--lead .ri-actions .ri-btn{min-height:54px;padding:0 24px;border-radius:12px;font-size:15px;font-weight:800}
    #raan-international .ri-carousel-slide--lead .ri-actions .ri-primary{background:linear-gradient(110deg,#ff7518,#f45a0b);color:#fff;box-shadow:0 10px 28px rgba(255,100,18,.24)}
    #raan-international .ri-carousel-slide--lead .ri-actions .ri-secondary{border:1.5px solid rgba(255,255,255,.86);background:rgba(28,8,62,.24);color:#fff}
    #raan-international .ri-carousel-slide--lead .ri-hero-points--lead{max-width:600px;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0;margin-top:29px}
    #raan-international .ri-carousel-slide--lead .ri-hero-point{display:flex;align-items:center;gap:12px;min-width:0;padding:0 14px;border-right:1px solid rgba(255,255,255,.23);font-size:13px;line-height:1.35;color:#fff}
    #raan-international .ri-carousel-slide--lead .ri-hero-point:first-child{padding-left:0}
    #raan-international .ri-carousel-slide--lead .ri-hero-point:last-child{border:0}
    #raan-international .ri-carousel-slide--lead .ri-hero-point i{display:grid;place-items:center;flex:0 0 48px;width:48px;height:48px;margin:0;border:1px solid rgba(255,255,255,.18);border-radius:50%;background:rgba(133,59,195,.38);color:#fff;font-size:25px;font-style:normal}
    #raan-international .ri-carousel-slide--lead .ri-hero-point b{display:block;margin:0 0 2px;font-size:13px;color:#fff;font-weight:750}
    #raan-international .ri-hero-art{position:relative;isolation:isolate;min-width:0;height:465px;max-width:700px;margin-left:auto;width:100%}
    #raan-international .ri-hero-art:before{content:"";position:absolute;z-index:-2;inset:7% 1% 4%;border-radius:50%;background:radial-gradient(ellipse,rgba(175,90,255,.42),rgba(121,35,197,.15) 50%,transparent 72%);filter:blur(20px)}
    #raan-international .ri-city-panel{position:absolute;z-index:-1;top:12%;width:31%;height:70%;border:3px solid rgba(255,255,255,.86);border-radius:24px;box-shadow:0 0 24px rgba(160,100,255,.42);background-size:cover;background-position:center;transform:skewY(-8deg) rotate(4deg)}
    #raan-international .ri-city-panel--europe{left:2%;background-image:url('https://raanbusiness.com/wp-content/uploads/2026/12/raan-regional-slides/europe-london-skyline.jpg');transform:skewY(-8deg) rotate(4deg)}
    #raan-international .ri-city-panel--usa{left:35%;top:2%;height:82%;background-image:url('https://raanbusiness.com/wp-content/uploads/2026/12/raan-regional-slides/africa-nairobi-skyline.jpg');transform:skewY(-8deg) rotate(3deg)}
    #raan-international .ri-city-panel--asia{right:0;top:14%;background-image:url('https://raanbusiness.com/wp-content/uploads/2026/12/raan-regional-slides/southeast-asia-singapore-skyline.jpg');transform:skewY(-8deg) rotate(4deg)}
    #raan-international .ri-hero-person{position:absolute;z-index:2;left:19%;bottom:0;width:63%;height:94%;overflow:hidden;border:2px solid rgba(255,255,255,.24);border-radius:30px 30px 0 0;box-shadow:0 18px 55px rgba(0,0,0,.28);background:#251044}
    #raan-international .ri-hero-person img{display:block;width:100%;height:100%;object-fit:cover;object-position:47% center;filter:saturate(1.05);mask-image:linear-gradient(to bottom,#000 0%,#000 88%,transparent 100%)}
    #raan-international .ri-art-glow{position:absolute;z-index:1;left:8%;right:6%;bottom:1%;height:3px;background:linear-gradient(90deg,transparent,#8e39f4,#fff,#ff6a16,transparent);box-shadow:0 0 18px 4px rgba(163,77,255,.62);transform:rotate(-8deg)}
    #raan-international .ri-carousel-slide--lead .ri-visual{display:none}
    #raan-international .ri-carousel-slide--lead .ri-region-label{display:none}
    #raan-international .ri-carousel-slide--lead .ri-hero-grid{grid-template-columns:minmax(0,.93fr) minmax(0,1.07fr)}
    @media(max-width:1100px){#raan-international .ri-carousel-slide--lead .ri-hero-grid{grid-template-columns:minmax(0,1fr) minmax(0,.95fr);gap:10px}#raan-international .ri-carousel-slide--lead h1{font-size:clamp(40px,4.5vw,54px)}#raan-international .ri-hero-art{height:400px}#raan-international .ri-carousel-slide--lead .ri-hero-point{padding:0 8px;gap:8px}#raan-international .ri-carousel-slide--lead .ri-hero-point i{flex-basis:40px;width:40px;height:40px;font-size:21px}}
    @media(max-width:900px){#raan-international .ri-carousel-slide--lead .ri-hero-grid{grid-template-columns:1fr;gap:12px}#raan-international .ri-carousel-slide--lead .ri-hero-copy{max-width:740px}#raan-international .ri-hero-art{height:300px;width:min(100%,560px);margin:0 auto}#raan-international .ri-carousel-slide--lead h1{max-width:720px}#raan-international .ri-carousel-slide--lead .ri-hero-points--lead{max-width:650px;margin-top:20px}}
    @media(max-width:767px){#raan-international .ri-hero:has(.ri-carousel-slide--lead){height:860px;min-height:860px}#raan-international .ri-carousel-slide--lead{padding:32px 0 74px;align-items:start}#raan-international .ri-carousel-slide--lead .ri-hero-grid{gap:8px;padding-top:0;padding-bottom:0}#raan-international .ri-carousel-slide--lead .ri-lead-pill{padding:8px 13px;font-size:11px}#raan-international .ri-carousel-slide--lead h1{font-size:clamp(36px,9.4vw,46px);line-height:1.05;margin:15px 0 13px}#raan-international .ri-carousel-slide--lead .ri-lead{font-size:14px;line-height:1.5}#raan-international .ri-carousel-slide--lead .ri-actions{margin-top:17px;gap:9px}#raan-international .ri-carousel-slide--lead .ri-actions .ri-btn{min-height:47px;padding:0 15px;font-size:12px;border-radius:10px}#raan-international .ri-carousel-slide--lead .ri-hero-points--lead{margin-top:17px;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}#raan-international .ri-carousel-slide--lead .ri-hero-point,#raan-international .ri-carousel-slide--lead .ri-hero-point:first-child{padding:0 5px;border:0;display:flex;flex-direction:column;align-items:flex-start;gap:5px;font-size:10px}#raan-international .ri-carousel-slide--lead .ri-hero-point i{width:34px;height:34px;flex-basis:34px;font-size:18px}#raan-international .ri-carousel-slide--lead .ri-hero-point b{font-size:10px}#raan-international .ri-hero-art{height:230px;width:min(100%,350px);margin:4px auto 0}#raan-international .ri-city-panel{border-width:2px;border-radius:13px}#raan-international .ri-hero-person{border-radius:18px 18px 0 0;width:62%;left:19%}#raan-international .ri-slide-controls{bottom:17px}}
    @media(max-width:390px){#raan-international .ri-hero:has(.ri-carousel-slide--lead){height:860px;min-height:860px}#raan-international .ri-carousel-slide--lead h1{font-size:35px}#raan-international .ri-carousel-slide--lead .ri-actions .ri-btn{padding:0 12px;font-size:11px}#raan-international .ri-hero-art{height:185px}}
    </style>
    <?php
}, 121);

add_shortcode('raan_international_home' , function() {
    $services = array(
        array('⌕','Market validation & intelligence','Assess market opportunity, customer demand, competitive context and entry considerations before committing resources.'),
        array('↗','Localized go-to-market strategy','Adapt positioning, route to market, customer approach and launch priorities to each jurisdiction.'),
        array('◎','Strategic partnerships','Identify and develop relevant local relationships, commercial connections and partnership opportunities.'),
        array('▣','Market entry execution','Coordinate practical workstreams, local requirements and operational foundations needed to establish your presence.'),
        array('⚖','Legal, regulatory & compliance','Coordinate jurisdiction-specific legal, regulatory, licensing and compliance requirements as part of expansion.'),
        array('⌁','Growth & expansion support','Stay engaged beyond launch—helping refine execution, strengthen local relationships and support scalable growth.')
    );
    ob_start(); ?>
    <main id="raan-international">
      <section class="ri-hero" aria-label="International market entry and expansion" data-ri-carousel>
        <article class="ri-carousel-slide is-active ri-carousel-slide--lead" role="group" aria-roledescription="slide" aria-label="1 of 4: Business solutions across markets" aria-hidden="false" style="--ri-slide-image:url('https://raanbusiness.com/wp-content/uploads/2026/09/diverse-business-shoot.jpg')">
          <div class="ri-wrap ri-hero-grid"><div class="ri-hero-copy">
            <span class="ri-lead-pill">Global Business &amp; Technology Partner</span>
            <h1>Business Solutions That <em>Drive Growth</em> Across Markets</h1>
            <p class="ri-lead">We help organisations and entrepreneurs build, automate, and scale their businesses with technology, talent, and advisory support — in Africa, the US and globally.</p>
            <div class="ri-actions"><a class="ri-btn ri-primary" href="<?php echo esc_url(raan_intl_url('/international/get-started/?region=International')); ?>">Get Started <span aria-hidden="true">→</span></a><a class="ri-btn ri-secondary" href="#ri-services">Explore Our Services <span aria-hidden="true">▶</span></a></div>
            <div class="ri-hero-points ri-hero-points--lead"><div class="ri-hero-point"><i aria-hidden="true">▥</i><span><b>Strategy</b>&amp; Advisory</span></div><div class="ri-hero-point"><i aria-hidden="true">⚙</i><span><b>Technology</b>&amp; Automation</span></div><div class="ri-hero-point"><i aria-hidden="true">▱</i><span><b>Business</b>Growth</span></div></div>
          </div><div class="ri-hero-art" aria-label="Business team and global market imagery"><div class="ri-city-panel ri-city-panel--europe"></div><div class="ri-city-panel ri-city-panel--usa"></div><div class="ri-city-panel ri-city-panel--asia"></div><div class="ri-hero-person"><img src="https://raanbusiness.com/wp-content/uploads/2026/09/businesswoman-on-business-meeting-talking-with-colleagues-standing-in-office.jpg" alt="Business leaders collaborating in a meeting" loading="eager" fetchpriority="high"></div><span class="ri-art-glow" aria-hidden="true"></span></div></div>
        </article>
        <article class="ri-carousel-slide" role="group" aria-roledescription="slide" aria-label="2 of 4: Europe" aria-hidden="true" style="--ri-slide-image:url('https://raanbusiness.com/wp-content/uploads/2026/12/raan-regional-slides/europe-london-skyline.jpg')">
          <div class="ri-wrap ri-hero-grid"><div><span class="ri-region-label">Explore Europe</span><h1>Build your next opportunity in <em>Europe.</em></h1><p class="ri-lead">Identify the right markets, understand local conditions and build the partnerships needed to establish and grow your business across Europe.</p><div class="ri-hero-points"><div class="ri-hero-point"><i>◎</i><span><b>Market selection</b>Assess the right opportunities</span></div><div class="ri-hero-point"><i>↗</i><span><b>Local partnerships</b>Connect with relevant networks</span></div><div class="ri-hero-point"><i>⌁</i><span><b>Market establishment</b>Coordinate your entry</span></div></div><div class="ri-actions"><a class="ri-btn ri-primary" href="<?php echo esc_url(raan_intl_url('/international/get-started/?region=Europe')); ?>">Discuss Europe expansion →</a><a class="ri-btn ri-secondary" href="#ri-process">Our approach</a></div></div><aside class="ri-visual"><h2>Make your European expansion more deliberate.</h2><div class="ri-visual-list"><span><b>01</b> Compare target markets</span><span><b>02</b> Understand routes to market</span><span><b>03</b> Identify local partners</span><span><b>04</b> Coordinate establishment requirements</span></div></aside></div>
        </article>
        <article class="ri-carousel-slide" role="group" aria-roledescription="slide" aria-label="3 of 4: Africa" aria-hidden="true" style="--ri-slide-image:url('https://raanbusiness.com/wp-content/uploads/2026/12/raan-regional-slides/africa-nairobi-skyline.jpg')">
          <div class="ri-wrap ri-hero-grid"><div><span class="ri-region-label">Explore Africa</span><h1>Turn African market potential into <em>progress.</em></h1><p class="ri-lead">Enter and expand across African jurisdictions with stronger local insight, trusted relationships and coordinated market-entry support.</p><div class="ri-hero-points"><div class="ri-hero-point"><i>◎</i><span><b>Market insight</b>Understand local opportunity</span></div><div class="ri-hero-point"><i>↗</i><span><b>Local connections</b>Build trusted relationships</span></div><div class="ri-hero-point"><i>⌁</i><span><b>Entry coordination</b>Navigate local requirements</span></div></div><div class="ri-actions"><a class="ri-btn ri-primary" href="<?php echo esc_url(raan_intl_url('/international/get-started/?region=Africa')); ?>">Discuss Africa expansion →</a><a class="ri-btn ri-secondary" href="https://raanbusiness.com/africa/">Explore the Africa market</a></div></div><aside class="ri-visual"><h2>Local insight. Connected execution.</h2><div class="ri-visual-list"><span><b>01</b> Assess country-level opportunities</span><span><b>02</b> Build commercial partnerships</span><span><b>03</b> Coordinate local establishment</span><span><b>04</b> Support sustainable growth</span></div></aside></div>
        </article>
        <article class="ri-carousel-slide" role="group" aria-roledescription="slide" aria-label="4 of 4: Southeast Asia" aria-hidden="true" style="--ri-slide-image:url('https://raanbusiness.com/wp-content/uploads/2026/12/raan-regional-slides/southeast-asia-singapore-skyline.jpg')">
          <div class="ri-wrap ri-hero-grid"><div><span class="ri-region-label">Explore Southeast Asia</span><h1>Find your route into <em>Southeast Asia.</em></h1><p class="ri-lead">Explore priority markets, connect with relevant local partners and build a practical plan for entering and growing across Southeast Asia.</p><div class="ri-hero-points"><div class="ri-hero-point"><i>◎</i><span><b>Market assessment</b>Prioritise opportunities</span></div><div class="ri-hero-point"><i>↗</i><span><b>Business connections</b>Develop local relationships</span></div><div class="ri-hero-point"><i>⌁</i><span><b>Entry &amp; growth</b>Plan and coordinate expansion</span></div></div><div class="ri-actions"><a class="ri-btn ri-primary" href="<?php echo esc_url(raan_intl_url('/international/get-started/?region=Southeast%20Asia')); ?>">Discuss Southeast Asia →</a><a class="ri-btn ri-secondary" href="#ri-process">Our approach</a></div></div><aside class="ri-visual"><h2>Build a considered path into the region.</h2><div class="ri-visual-list"><span><b>01</b> Identify priority markets</span><span><b>02</b> Understand local routes to market</span><span><b>03</b> Connect with business networks</span><span><b>04</b> Coordinate entry and scale</span></div></aside></div>
        </article>
        <div class="ri-slide-controls" aria-label="Hero slide controls"><button type="button" data-ri-prev aria-label="Previous slide">‹</button><div class="ri-slide-dots"><button type="button" data-ri-dot="0" aria-label="Show international expansion slide" aria-pressed="true"></button><button type="button" data-ri-dot="1" aria-label="Show Europe slide" aria-pressed="false"></button><button type="button" data-ri-dot="2" aria-label="Show Africa slide" aria-pressed="false"></button><button type="button" data-ri-dot="3" aria-label="Show Southeast Asia slide" aria-pressed="false"></button></div><button type="button" data-ri-next aria-label="Next slide">›</button><button type="button" data-ri-toggle aria-label="Pause automatic slides" aria-pressed="false" title="Pause automatic slides">Ⅱ</button></div>
      </section>
      <script>
      (function(){var root=document.querySelector('[data-ri-carousel]');if(!root||root.dataset.initialized)return;root.dataset.initialized='1';var slides=[].slice.call(root.querySelectorAll('.ri-carousel-slide'));var dots=[].slice.call(root.querySelectorAll('[data-ri-dot]'));var index=0,timer=null,paused=false,toggle=root.querySelector('[data-ri-toggle]');function show(n){index=(n+slides.length)%slides.length;slides.forEach(function(s,i){var active=i===index;s.classList.toggle('is-active',active);s.setAttribute('aria-hidden',active?'false':'true');});dots.forEach(function(d,i){d.setAttribute('aria-pressed',i===index?'true':'false');});}function stop(){if(timer){window.clearInterval(timer);timer=null;}}function start(){stop();if(!paused&&!document.hidden)timer=window.setInterval(function(){show(index+1);},6500);}function syncToggle(){toggle.textContent=paused?'▶':'Ⅱ';toggle.setAttribute('aria-label',paused?'Resume automatic slides':'Pause automatic slides');toggle.setAttribute('title',paused?'Resume automatic slides':'Pause automatic slides');toggle.setAttribute('aria-pressed',paused?'true':'false');}root.querySelector('[data-ri-prev]').addEventListener('click',function(){show(index-1);start();});root.querySelector('[data-ri-next]').addEventListener('click',function(){show(index+1);start();});dots.forEach(function(d){d.addEventListener('click',function(){show(Number(d.getAttribute('data-ri-dot')));start();});});toggle.addEventListener('click',function(){paused=!paused;syncToggle();start();});document.addEventListener('visibilitychange',function(){if(document.hidden)stop();else start();});syncToggle();start();})();
      </script>
      <section class="ri-section ri-services" id="ri-services" aria-labelledby="ri-services-title"><div class="ri-wrap"><div class="ri-section-head"><span class="ri-kicker">What we do</span><h2 id="ri-services-title">From market opportunity to <em style="font-style:normal;color:#e99a22">market presence.</em></h2><p>The expertise and practical support to help your business enter, establish and grow in new jurisdictions.</p></div><div class="ri-grid">
      <?php $ri_icons=array('<svg viewBox="0 0 48 48"><path d="M7 39V27h8v12M20 39V19h8v20M33 39V9h8v30M5 43h38M8 20l11-8 8 3 13-11M33 4h7v7"/></svg>','<svg viewBox="0 0 48 48"><path d="M24 43s15-15 15-26a15 15 0 1 0-30 0c0 11 15 26 15 26Z"/><circle cx="24" cy="17" r="5"/><path d="M7 35 2 40l10 5 10-5 10 5 14-7"/></svg>','<svg viewBox="0 0 48 48"><path d="M18 28 9 19l5-6 9 5M30 28l9-9-5-6-9 5M17 27l-4 4a4 4 0 0 0 6 5l4-4M22 31l-2 2a4 4 0 0 0 6 5l3-3M28 34l-1 1a4 4 0 0 0 6 5l5-5M19 18l5-4a7 7 0 0 1 8 0l4 3M9 19l-5 5 8 8 5-5M39 19l5 5-8 8-5-5"/></svg>','<svg viewBox="0 0 48 48"><path d="M7 43V8h21v35M28 19h13v24M13 14h4m5 0h1m-10 8h4m5 0h1m-10 8h4m5 0h1m-10 8h4m5 0h1M34 26h2m-2 7h2m-2 7h2M3 43h42"/></svg>','<svg viewBox="0 0 48 48"><path d="M24 7v34M8 13h32M12 13 4 29h16L12 13ZM36 13l-8 16h16l-8-16ZM16 41h16M20 45h8"/><path d="M18 7h12"/></svg>','<svg viewBox="0 0 48 48"><path d="M6 41h37M10 35V25h7v10M22 35V17h7v18M34 35V7h7v28M7 19l11-8 8 2L41 3M34 3h7v7"/></svg>'); foreach($services as $i=>$s): ?><article class="ri-card"><span class="ri-icon" aria-hidden="true"><?php echo $ri_icons[$i]; ?></span><div><h3><?php echo esc_html(array('Market Intelligence','Market Entry Strategy','Strategic Partnerships','Business Establishment','Regulatory Coordination','Growth & Expansion')[$i]); ?></h3><p><?php echo esc_html(array('Understand demand, competition and market opportunities.','Develop a practical route into your target jurisdiction.','Connect with relevant local businesses and stakeholders.','Coordinate operational setup and local presence.','Coordinate licensing, compliance and professional support.','Develop partnerships, commercial opportunities and sustainable growth.')[$i]); ?></p></div><a class="ri-card-link" href="<?php echo esc_url(raan_intl_url($i===4?'/international/#ri-compliance':'/international/#ri-process')); ?>" aria-label="Learn more about <?php echo esc_attr(array('Market Intelligence','Market Entry Strategy','Strategic Partnerships','Business Establishment','Regulatory Coordination','Growth & Expansion')[$i]); ?>">→</a></article><?php endforeach; ?>
      </div></div></section>
      <section class="ri-proof" aria-label="Why work with Raa Business Solutions"><div class="ri-wrap ri-proof-row">
        <div class="ri-proof-item"><span class="ri-proof-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="20" cy="27" r="11"/><circle cx="20" cy="27" r="5"/><path d="M20 27 39 8m-9 0h9v9M30 35l-5 5M6 42h28"/></svg></span><div><strong>Practical &amp; Hands-on</strong><span>More than advice, we help you execute.</span></div></div>
        <div class="ri-proof-item"><span class="ri-proof-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="17" cy="14" r="6"/><circle cx="32" cy="16" r="5"/><path d="M5 38v-4a12 12 0 0 1 24 0v4H5ZM28 27a10 10 0 0 1 15 9v2H32"/><path d="M17 28v10m-5-5h10"/></svg></span><div><strong>Local Relationships</strong><span>Access to trusted partners and networks.</span></div></div>
        <div class="ri-proof-item"><span class="ri-proof-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="m24 5 19 10-19 10L5 15 24 5ZM5 24l19 10 19-10M5 33l19 10 19-10"/></svg></span><div><strong>Multi-Jurisdictional</strong><span>Support across key global markets.</span></div></div>
        <div class="ri-proof-item"><span class="ri-proof-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M24 4 41 11v12c0 11-7 17-17 21C14 40 7 34 7 23V11L24 4Z"/><path d="m15 24 6 6 12-13"/></svg></span><div><strong>Cost-Effective</strong><span>A flexible alternative to large consulting engagements.</span></div></div>
      </div></section>
      <section class="ri-section ri-markets" id="ri-markets" aria-labelledby="ri-markets-title"><div class="ri-wrap"><div class="ri-market-head"><span class="ri-kicker">Our market pathways</span><h2 id="ri-markets-title">Explore key markets with a <em>proven partner.</em></h2><p>Focused market entry and growth support across major business jurisdictions.</p></div><div class="ri-paths">
      <article class="ri-path" style="--ri-market-image:url('<?php echo esc_url(home_url('/wp-content/uploads/2026/12/raan-regional-slides/europe-london-skyline.jpg')); ?>')"><div class="ri-path-content"><div class="ri-path-top"><span class="ri-path-symbol" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="17" stroke-dasharray="2 4"/><path d="m24 12 2.8 8.6h9l-7.3 5.3 2.8 8.6-7.3-5.3-7.3 5.3 2.8-8.6-7.3-5.3h9L24 12Z"/></svg></span><h3>Europe</h3></div><p>Explore established and emerging opportunities across European markets.</p><div class="ri-path-tags"><span><b>↗</b> Market Entry</span><span><b>⇄</b> Partnerships</span><span><b>◇</b> Compliance</span></div><a href="<?php echo esc_url(raan_intl_url('/international/get-started/?region=Europe')); ?>">Explore Europe&nbsp; →</a></div></article>
      <article class="ri-path" style="--ri-market-image:url('<?php echo esc_url(home_url('/wp-content/uploads/2026/12/raan-regional-slides/africa-nairobi-skyline.jpg')); ?>')"><div class="ri-path-content"><div class="ri-path-top"><span class="ri-path-symbol" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="m18 4 7 3 4-1 5 5-1 6 6 5-4 5-1 7-7 4-2 6-5-3-4-8-5-4 2-8-4-5 4-7Z"/></svg></span><h3>Africa</h3></div><p>Turn Africa’s market potential into sustainable business growth.</p><div class="ri-path-tags"><span><b>↗</b> Market Insight</span><span><b>⇄</b> Local Networks</span><span><b>◇</b> Setup &amp; Growth</span></div><a href="https://raanbusiness.com/africa/">Explore Africa&nbsp; →</a></div></article>
      <article class="ri-path" style="--ri-market-image:url('<?php echo esc_url(home_url('/wp-content/uploads/2026/12/raan-regional-slides/southeast-asia-singapore-skyline.jpg')); ?>')"><div class="ri-path-content"><div class="ri-path-top"><span class="ri-path-symbol" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M5 42h38M9 42V24l15-13 15 13v18M16 42V29h16v13M5 24h38L24 5 5 24ZM18 19h.1M30 19h.1"/></svg></span><h3>Southeast Asia</h3></div><p>Establish and grow your business across high-opportunity Asian markets.</p><div class="ri-path-tags"><span><b>↗</b> Opportunity Scan</span><span><b>⇄</b> Market Entry</span><span><b>◇</b> Expansion</span></div><a href="<?php echo esc_url(raan_intl_url('/international/get-started/?region=Southeast%20Asia')); ?>">Explore Southeast Asia&nbsp; →</a></div></article>
      </div><div class="ri-market-other"><span class="ri-market-other-icon" aria-hidden="true"><svg viewBox="0 0 64 64"><circle cx="32" cy="32" r="25"/><path d="M7 32h50M32 7c8 8 12 16 12 25S40 49 32 57C24 49 20 41 20 32S24 15 32 7ZM12 18h40M12 46h40"/></svg></span><div><h3>Expanding to another market?</h3><p>We also support market entry and growth in other jurisdictions worldwide.</p></div><a class="ri-btn ri-primary" href="<?php echo esc_url(raan_intl_url('/international/get-started/?region=Other')); ?>">Discuss Your Market&nbsp; →</a></div></div></section>
      <section class="ri-process-section" id="ri-process" aria-labelledby="ri-process-title"><div class="ri-process-wrap">
        <header class="ri-process-head"><span class="ri-kicker">A hands-on expansion partner</span><h2 id="ri-process-title">We work alongside your team, <em>not just around it.</em></h2><p>Our role is to become an integral part of your expansion effort—connecting decisions, local execution and commercial priorities across each stage.</p></header>
        <div class="ri-process-layout"><aside class="ri-process-intro"><div class="ri-world-mark" aria-hidden="true"><svg viewBox="0 0 360 125"><defs><pattern id="ri-world-dots" width="5" height="5" patternUnits="userSpaceOnUse"><circle cx="1.5" cy="1.5" r="1.25" fill="#aab8c8"/></pattern></defs><path d="M14 38 33 25 57 23 72 12 103 18 119 31 139 28 155 43 143 56 122 58 113 75 96 79 82 67 61 72 45 59 24 60ZM145 76 161 69 177 77 182 97 170 119 159 104 151 90ZM194 29 218 19 242 23 259 16 282 27 310 26 341 43 331 60 306 57 289 69 266 64 254 78 233 72 218 58 200 58Z" fill="url(#ri-world-dots)"/><path d="M40 54Q180 -10 316 47" fill="none" stroke="#d7e0e9" stroke-width="1.4" stroke-dasharray="3 5"/><path d="M92 51Q185 110 278 51" fill="none" stroke="#d7e0e9" stroke-width="1.4" stroke-dasharray="3 5"/><g fill="#f0a01d" stroke="#fff" stroke-width="2"><path d="M89 24c-8 0-14 6-14 14 0 10 14 25 14 25s14-15 14-25c0-8-6-14-14-14Z"/><circle cx="89" cy="38" r="4" fill="#fff" stroke="none"/><path d="M206 4c-8 0-14 6-14 14 0 10 14 25 14 25s14-15 14-25c0-8-6-14-14-14Z"/><circle cx="206" cy="18" r="4" fill="#fff" stroke="none"/><path d="M291 40c-8 0-14 6-14 14 0 10 14 25 14 25s14-15 14-25c0-8-6-14-14-14Z"/><circle cx="291" cy="54" r="4" fill="#fff" stroke="none"/></g></svg></div><h3>A global expansion approach that is practical, local and <em>results-focused.</em></h3><span class="ri-process-rule"></span><p>From opportunity assessment to market establishment and growth, we provide the expertise, local connections and execution support to help you succeed in new jurisdictions.</p><div class="ri-process-points"><span><b>✓</b> Strategy and execution, end to end</span><span><b>✓</b> Local insight and on-the-ground support</span><span><b>✓</b> Flexible, cost-effective engagement</span></div></aside>
        <div class="ri-steps">
          <article class="ri-step"><div class="ri-step-copy"><div class="ri-step-top"><span class="ri-step-no">01</span><span class="ri-step-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M6 42h37M10 34V25h8v9M23 34V17h8v17M36 34V8h7v26M8 17l11-9 8 3L42 3M35 3h7v7"/></svg></span></div><h3>Validate</h3><p>Assess the opportunity, market demand and commercial viability.</p><a class="ri-step-link" href="<?php echo esc_url(raan_intl_url('/international/get-started/')); ?>" aria-label="Discuss market validation">→</a></div><div class="ri-step-image"><img src="<?php echo esc_url(home_url('/wp-content/uploads/2026/09/people-working-on-business-charts.jpg')); ?>" alt="Business team reviewing market data and commercial charts" loading="lazy"></div></article>
          <article class="ri-step"><div class="ri-step-copy"><div class="ri-step-top"><span class="ri-step-no">02</span><span class="ri-step-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M24 43s15-15 15-26a15 15 0 1 0-30 0c0 11 15 26 15 26Z"/><circle cx="24" cy="17" r="5"/><path d="M6 41h36"/></svg></span></div><h3>Localise</h3><p>Adapt your business approach to the jurisdiction and its market realities.</p><a class="ri-step-link" href="<?php echo esc_url(raan_intl_url('/international/get-started/')); ?>" aria-label="Discuss localising your market entry">→</a></div><div class="ri-step-image"><img src="<?php echo esc_url(home_url('/wp-content/uploads/2026/09/businesswoman-on-business-meeting-talking-with-colleagues-standing-in-office.jpg')); ?>" alt="Business professionals discussing a locally adapted market approach" loading="lazy"></div></article>
          <article class="ri-step"><div class="ri-step-copy"><div class="ri-step-top"><span class="ri-step-no">03</span><span class="ri-step-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="m18 27-7-7 6-6 8 5 4-3a7 7 0 0 1 9 1l4 4-11 11-5-3-5 4a5 5 0 0 1-7-7l4-4M7 20l-4 5 8 8 5-5M41 20l4 5-8 8-5-5"/></svg></span></div><h3>Establish</h3><p>Coordinate local relationships, partnerships and market presence.</p><a class="ri-step-link" href="<?php echo esc_url(raan_intl_url('/international/get-started/')); ?>" aria-label="Discuss establishing in a new market">→</a></div><div class="ri-step-image"><img src="<?php echo esc_url(home_url('/wp-content/uploads/2026/09/business-meeting-1.jpg')); ?>" alt="Business partners meeting to establish a local commercial relationship" loading="lazy"></div></article>
          <article class="ri-step"><div class="ri-step-copy"><div class="ri-step-top"><span class="ri-step-no">04</span><span class="ri-step-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M5 42h38M10 35V26h8v9M23 35V17h8v18M36 35V7h7v28M8 18l11-9 8 3L42 3M35 3h7v7"/></svg></span></div><h3>Scale</h3><p>Support commercial growth and expansion into further markets.</p><a class="ri-step-link" href="<?php echo esc_url(raan_intl_url('/international/get-started/')); ?>" aria-label="Discuss scaling into further markets">→</a></div><div class="ri-step-image"><img src="<?php echo esc_url(home_url('/wp-content/uploads/2026/09/young-business-professionals-discussing-work-documents.jpg')); ?>" alt="Business team planning growth and further market expansion" loading="lazy"></div></article>
        </div></div>
        <div class="ri-process-promise"><div class="ri-promise-lead"><svg viewBox="0 0 56 56"><circle cx="24" cy="30" r="16"/><circle cx="24" cy="30" r="8"/><path d="m24 30 25-25m-12 0h12v12M8 49h32"/></svg><div><strong>Big Four-level ambition</strong><em>without the Big Four overhead.</em></div></div><div class="ri-promise-item"><svg viewBox="0 0 48 48"><path d="m24 4 6 4 7-1 2 7 6 4-3 7 3 7-6 4-2 7-7-1-6 4-6-4-7 1-2-7-6-4 3-7-3-7 6-4 2-7 7 1 6-4Z"/><circle cx="24" cy="24" r="8"/><path d="m20 24 3 3 6-7"/></svg><span><strong>Senior expertise</strong>and proven methods</span></div><div class="ri-promise-item"><svg viewBox="0 0 48 48"><path d="M7 15h34v7H7zM11 8h26v7H11zM11 22v18h26V22M18 29h12m-12 6h12"/></svg><span><strong>Practical support</strong>focused on execution</span></div><div class="ri-promise-item"><svg viewBox="0 0 48 48"><ellipse cx="24" cy="9" rx="16" ry="5"/><path d="M8 9v9c0 7 32 7 32 0V9M8 18v9c0 7 32 7 32 0v-9M8 27v9c0 7 32 7 32 0v-9"/></svg><span><strong>Flexible engagement</strong>with cost-conscious delivery</span></div></div>
      </div></section>
      <section class="ri-section ri-compliance" id="ri-compliance" aria-labelledby="ri-compliance-title"><div class="ri-wrap ri-compliance-grid"><div class="ri-compliance-copy"><span class="ri-kicker">The complexity, handled</span><h2 id="ri-compliance-title">Stay focused on revenue. We help manage the hurdles <em>behind the scenes.</em></h2><p>Every new jurisdiction brings its own legal, regulatory and compliance requirements. We integrate those workstreams into your expansion plan and coordinate the support needed, so market-entry complexity does not distract your team from its commercial goals.</p><div class="ri-compliance-map" aria-hidden="true"><svg viewBox="0 0 560 210"><defs><pattern id="ri-compliance-dots" width="5" height="5" patternUnits="userSpaceOnUse"><circle cx="1.5" cy="1.5" r="1.15" class="ri-map-dots"/></pattern><radialGradient id="ri-compliance-glow"><stop offset="0" stop-color="#f4a51e" stop-opacity=".65"/><stop offset="1" stop-color="#f4a51e" stop-opacity="0"/></radialGradient></defs><path d="M18 65 43 43 70 40 90 22 124 29 143 48 166 43 183 63 169 80 144 82 131 104 111 110 92 94 65 101 48 83 24 84ZM176 107 195 98 214 109 219 133 204 159 187 142 181 124ZM243 51 269 36 298 41 317 32 346 46 378 45 410 66 398 88 370 84 349 102 324 95 309 113 283 106 265 84 248 84Z" fill="url(#ri-compliance-dots)"/><path d="M48 83Q265 -30 496 75M108 100Q260 215 426 92M177 63Q283 150 380 61M92 90Q282 5 468 95" class="ri-map-route" opacity=".8"/><circle cx="92" cy="90" r="18" fill="url(#ri-compliance-glow)"/><circle cx="92" cy="90" r="5" class="ri-map-point"/><circle cx="267" cy="68" r="18" fill="url(#ri-compliance-glow)"/><circle cx="267" cy="68" r="5" class="ri-map-point"/><circle cx="388" cy="84" r="18" fill="url(#ri-compliance-glow)"/><circle cx="388" cy="84" r="5" class="ri-map-point"/><circle cx="204" cy="145" r="18" fill="url(#ri-compliance-glow)"/><circle cx="204" cy="145" r="5" class="ri-map-point"/></svg></div><div class="ri-compliance-note"><svg viewBox="0 0 24 24"><path d="M12 3 21 7v5c0 5-3.5 8-9 10-5.5-2-9-5-9-10V7l9-4Z"/><path d="m8 12 2.5 2.5L16 9"/></svg><span>We coordinate the right workstreams and relevant local professionals for each jurisdiction.</span></div></div><div class="ri-checks"><article class="ri-check"><div class="ri-check-top"><span class="ri-check-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M5 42h38M9 42V16l8-5v31M17 42V6l13-3v39M30 42V15l9-4v31M13 20h1m-1 7h1m-1 7h1m10-21h1m-1 7h1m-1 7h1m-1 7h1m10-9h1m-1 7h1"/></svg></span><span class="ri-check-divider"></span><span class="ri-check-number">01</span></div><h3>Company establishment</h3><p>Coordinate company setup and local structuring requirements in the target jurisdiction.</p></article><article class="ri-check"><div class="ri-check-top"><span class="ri-check-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M10 4h20l9 9v17H10zM30 4v10h9M16 20h16M16 26h11"/><circle cx="33" cy="35" r="8"/><path d="m29 35 3 3 5-6"/></svg></span><span class="ri-check-divider"></span><span class="ri-check-number">02</span></div><h3>Registrations &amp; licensing</h3><p>Coordinate relevant registrations, permits and sector-specific licensing support.</p></article><article class="ri-check"><div class="ri-check-top"><span class="ri-check-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="m24 3 17 7v12c0 11-7 18-17 23C14 40 7 33 7 22V10l17-7Z"/><path d="m15 24 6 6 13-14"/></svg></span><span class="ri-check-divider"></span><span class="ri-check-number">03</span></div><h3>Local compliance</h3><p>Help coordinate applicable local compliance requirements and recurring obligations.</p></article><article class="ri-check"><div class="ri-check-top"><span class="ri-check-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><circle cx="24" cy="11" r="6"/><circle cx="10" cy="34" r="6"/><circle cx="38" cy="34" r="6"/><path d="M20 16 13 28m15-12 7 12M16 34h16M24 17v7"/></svg></span><span class="ri-check-divider"></span><span class="ri-check-number">04</span></div><h3>Professional coordination</h3><p>Coordinate with relevant local professionals and partners to support entry and growth.</p></article></div></div></section>
      <section class="ri-cta" aria-labelledby="ri-cta-title"><div class="ri-wrap"><div class="ri-cta-box"><div class="ri-cta-copy"><span class="ri-kicker">Your next market starts here</span><h2 id="ri-cta-title">Let’s make your <em>next market move.</em></h2><p>Tell us which jurisdiction you are considering, what you want to achieve and where you need support. We’ll help you define a practical route forward.</p><div class="ri-cta-actions"><a class="ri-btn ri-primary" href="<?php echo esc_url(raan_intl_url('/international/get-started/')); ?>">Plan your market entry <span aria-hidden="true">→</span></a><a class="ri-btn ri-secondary" href="mailto:enquiries@raanbusiness.com"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM4 7l8 6 8-6"/></svg>Talk to our team</a></div><div class="ri-cta-benefits"><div class="ri-cta-benefit"><span class="ri-cta-benefit-icon"><svg viewBox="0 0 48 48"><circle cx="24" cy="24" r="19"/><path d="M5 24h38M24 5c6 6 9 12 9 19s-3 13-9 19c-6-6-9-13-9-19s3-13 9-19Z"/><path d="M8 14h32M8 34h32"/></svg></span><span><strong>Multi-jurisdiction</strong>perspective</span></div><div class="ri-cta-benefit"><span class="ri-cta-benefit-icon"><svg viewBox="0 0 48 48"><circle cx="24" cy="13" r="7"/><circle cx="10" cy="21" r="5"/><circle cx="38" cy="21" r="5"/><path d="M11 42v-5c0-7 5-12 13-12s13 5 13 12v5M2 40v-4c0-5 3-9 8-10m36 14v-4c0-5-3-9-8-10"/></svg></span><span><strong>Local partner</strong>coordination</span></div><div class="ri-cta-benefit"><span class="ri-cta-benefit-icon"><svg viewBox="0 0 48 48"><path d="m24 4 20 11-20 11L4 15 24 4Z"/><path d="m4 24 20 11 20-11M4 33l20 11 20-11"/></svg></span><span><strong>Flexible</strong>engagement</span></div></div></div><div class="ri-cta-globe" aria-hidden="true"><svg viewBox="0 0 700 620" role="presentation"><defs><radialGradient id="ri-cta-earth" cx="35%" cy="28%" r="78%"><stop offset="0" stop-color="#397eaa"/><stop offset=".48" stop-color="#0c4774"/><stop offset="1" stop-color="#031b33"/></radialGradient><linearGradient id="ri-cta-edge" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e9f7ff" stop-opacity=".95"/><stop offset=".42" stop-color="#4bb5ef" stop-opacity=".3"/><stop offset="1" stop-color="#f4a51e" stop-opacity=".8"/></linearGradient><filter id="ri-cta-glow"><feGaussianBlur stdDeviation="4" result="blur"/><feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge></filter><clipPath id="ri-cta-earth-clip"><circle cx="370" cy="305" r="260"/></clipPath></defs><circle cx="370" cy="305" r="276" fill="none" stroke="#e9a32e" stroke-opacity=".22" stroke-width="1.5"/><circle cx="370" cy="305" r="260" fill="url(#ri-cta-earth)" stroke="url(#ri-cta-edge)" stroke-width="5"/><g clip-path="url(#ri-cta-earth-clip)"><ellipse cx="370" cy="305" rx="112" ry="260" class="ri-globe-grid"/><ellipse cx="370" cy="305" rx="205" ry="260" class="ri-globe-grid"/><ellipse cx="370" cy="305" rx="260" ry="93" class="ri-globe-grid"/><ellipse cx="370" cy="305" rx="260" ry="174" class="ri-globe-grid"/><path class="ri-globe-land" d="m126 168 27-34 51-13 31-27 51 12 27 31-10 29-36 12-17 31-31 3-18 36-30 6-22-26-33-2-14-31-25-8ZM255 268l37 9 35 39-5 39-27 36-13 54-31 40-21-32-9-47-28-38 12-43ZM352 140l28-23 43 8 18 27-13 25-40 2-25-16ZM390 226l47-28 56 7 38 30-9 30-35 6-13 37-40 9-16 43-34-4-21-39-30-20 8-34ZM485 382l38-14 35 21-10 35-44 16-28-22ZM570 174l43-16 38 19-7 31-48 13-32-19Z"/><path d="M112 300Q370 30 630 292M132 390Q360 180 616 404M165 160Q400 410 600 230M250 65Q440 330 530 555" class="ri-globe-route"/><path d="M100 306Q370 36 642 305" class="ri-globe-shine" opacity=".4"/><g class="ri-globe-pin"><circle cx="244" cy="198" r="8"/><circle cx="485" cy="245" r="8"/><circle cx="402" cy="424" r="8"/><circle cx="186" cy="368" r="8"/></g><g fill="#fff"><circle cx="244" cy="198" r="2.7"/><circle cx="485" cy="245" r="2.7"/><circle cx="402" cy="424" r="2.7"/><circle cx="186" cy="368" r="2.7"/></g><path d="M115 100 210 65M518 78l77 37M535 520l84 28" fill="none" stroke="#f4a51e" stroke-opacity=".45" stroke-width="2"/></g><circle cx="370" cy="305" r="260" fill="none" stroke="url(#ri-cta-edge)" stroke-width="4" opacity=".8"/></svg></div></div></div></section>
    </main>
    <?php return ob_get_clean();
});


add_action('wp_head', function() {
    if (!raan_intl_is_route()) return;
    echo '<style id="raan-international-footer-css">body.raan-international-market .ekit-template-content-footer{display:none!important}#raan-intl-footer{background:#0c2543;color:#d7e3ed;padding:58px 0 22px;font-family:inherit}#raan-intl-footer .rif-wrap{width:min(1180px,calc(100% - 48px));margin:auto}#raan-intl-footer .rif-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:34px}#raan-intl-footer h3{color:#fff;font-size:17px;margin:0 0 17px}#raan-intl-footer p{color:#c2d1df;font-size:13px;line-height:1.8;margin:0;max-width:360px}#raan-intl-footer a{display:block;color:#c2d1df;font-size:13px;line-height:2.2;text-decoration:none}#raan-intl-footer a:hover{color:#f5b34d}#raan-intl-footer .rif-brand{color:#fff;font-size:21px;font-weight:800;letter-spacing:-.03em;margin-bottom:12px}#raan-intl-footer .rif-bottom{display:flex;justify-content:space-between;gap:18px;flex-wrap:wrap;border-top:1px solid #ffffff24;margin-top:38px;padding-top:18px;color:#9eb2c5;font-size:11px}#raan-intl-footer .rif-legal{display:flex;gap:20px}#raan-intl-footer .rif-legal a{font-size:11px}@media(max-width:760px){#raan-intl-footer{padding:44px 0 20px}#raan-intl-footer .rif-wrap{width:calc(100% - 36px)}#raan-intl-footer .rif-grid{grid-template-columns:1fr 1fr;gap:26px 18px}#raan-intl-footer .rif-brand-col{grid-column:1/-1}}@media(max-width:440px){#raan-intl-footer .rif-grid{grid-template-columns:1fr}#raan-intl-footer .rif-brand-col{grid-column:auto}}</style>';
}, 130);

add_action('wp_footer', function() {
    if (!raan_intl_is_route()) return;
    ?>
    <footer id="raan-intl-footer"><div class="rif-wrap"><div class="rif-grid">
      <div class="rif-brand-col"><div class="rif-brand">Raa Business Solutions</div><p>Market entry consultancy and growth partner helping international businesses launch and scale across new jurisdictions. We work alongside your team to connect market strategy, local execution and sustainable growth.</p></div>
      <div><h3>What we do</h3><a href="<?php echo esc_url(raan_intl_url('/international/#ri-services')); ?>">Market entry &amp; expansion</a><a href="<?php echo esc_url(raan_intl_url('/international/#ri-services')); ?>">Go-to-market strategy</a><a href="<?php echo esc_url(raan_intl_url('/international/#ri-services')); ?>">Strategic partnerships</a><a href="<?php echo esc_url(raan_intl_url('/international/#ri-compliance')); ?>">Regulatory &amp; compliance</a></div>
      <div><h3>Markets</h3><a href="<?php echo esc_url(raan_intl_url('/international/')); ?>">International</a><a href="https://raanbusiness.com/africa/">Africa market</a><a href="<?php echo esc_url(raan_intl_url('/international/#ri-process')); ?>">Our approach</a><a href="<?php echo esc_url(raan_intl_url('/international/get-started/')); ?>">Start a conversation</a></div>
      <div><h3>Get in touch</h3><p>Tell us about the market you want to enter and the growth you want to achieve.</p><a href="mailto:enquiries@raanbusiness.com">enquiries@raanbusiness.com</a></div>
    </div><div class="rif-bottom"><span>© <?php echo esc_html(gmdate('Y')); ?> Raa Business Solutions. All rights reserved.</span><span class="rif-legal"><a href="<?php echo esc_url(raan_intl_url('/privacy-policy/')); ?>">Privacy Policy</a><a href="<?php echo esc_url(raan_intl_url('/terms-of-use/')); ?>">Terms of Use</a></span></div></div></footer>
    <?php
}, 90);


add_filter('pre_get_document_title', function($title) {
    if (is_page(1836)) return 'International Market Entry & Expansion | Raa Business Solutions';
    return $title;
}, 20);
