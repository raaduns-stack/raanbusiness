<?php
/**
 * Plugin Name: Raa International Market Experience
 * Description: Independent International market homepage and market-specific template routing.
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

function raan_intl_url($path) { return set_url_scheme(home_url(), 'https'); }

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
    #raan-international{--navy:#102b4c;--gold:#e99a22;--ink:#172b43;--muted:#65758a;color:var(--ink);font-family:inherit;overflow:hidden}
    #raan-international *{box-sizing:border-box}#raan-international a{text-decoration:none}
    #raan-international .ri-wrap{width:min(1180px,calc(100% - 48px));margin:auto}
    #raan-international h1,#raan-international h2,#raan-international h3{color:var(--navy);letter-spacing:-.035em}
    #raan-international .ri-kicker{font-size:12px;letter-spacing:.15em;text-transform:uppercase;font-weight:800;color:#b97514}
    #raan-international .ri-hero{padding:88px 0;background:linear-gradient(120deg,#f5f8fb,#fff 58%,#eef3f8)}
    #raan-international .ri-hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:55px;align-items:center}
    #raan-international h1{font-size:clamp(42px,5.2vw,68px);line-height:1.04;font-weight:780;margin:20px 0}
    #raan-international h1 em{font-style:normal;color:#c9821c}
    #raan-international .ri-lead{font-size:17px;line-height:1.8;color:#56677d;max-width:680px}
    #raan-international .ri-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
    #raan-international .ri-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 23px;border-radius:999px;font-size:14px;font-weight:750}
    #raan-international .ri-primary{background:var(--gold);color:#fff;box-shadow:0 9px 22px #e99a2238}
    #raan-international .ri-secondary{background:#fff;color:var(--navy);border:1px solid #dce4ec}
    #raan-international .ri-visual{min-height:420px;position:relative;overflow:hidden;border-radius:26px;background:radial-gradient(circle at 50% 45%,#396d91,transparent 48%),linear-gradient(145deg,#0c2543,#16466b);box-shadow:0 25px 60px #102b4c30}
    #raan-international .ri-orbit{position:absolute;width:300px;height:300px;left:50%;top:47%;transform:translate(-50%,-50%);border:1px solid #ffffff50;border-radius:50%;box-shadow:0 0 0 38px #ffffff09,0 0 0 82px #ffffff07}
    #raan-international .ri-globe{position:absolute;width:190px;height:190px;left:50%;top:47%;transform:translate(-50%,-50%);border-radius:50%;background:radial-gradient(circle at 32% 25%,#9bbdd4,#477a9e 40%,#123452 100%);box-shadow:inset -20px -15px 35px #0004}
    #raan-international .ri-globe:before{content:"";position:absolute;inset:10px 45px;border:1px solid #ffffff55;border-radius:50%}
    #raan-international .ri-globe:after{content:"";position:absolute;inset:45px 0;border-block:1px solid #ffffff55;border-radius:50%}
    #raan-international .ri-node{position:absolute;padding:9px 13px;border:1px solid #ffffff38;border-radius:30px;background:#ffffff18;color:#fff;font-size:11px;font-weight:700;backdrop-filter:blur(8px)}
    #raan-international .ri-n1{top:16%;left:8%}#raan-international .ri-n2{right:7%;top:30%}#raan-international .ri-n3{left:9%;bottom:22%}#raan-international .ri-n4{right:8%;bottom:13%}
    #raan-international .ri-visual-caption{position:absolute;bottom:22px;left:25px;color:#dce8f1;font-size:11px;letter-spacing:.1em;text-transform:uppercase}
    #raan-international .ri-proof{padding:22px 0;border-bottom:1px solid #edf1f5;background:#fff}
    #raan-international .ri-proof-row{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;color:#40536a;font-size:13px;font-weight:650}
    #raan-international .ri-proof strong{color:#bd791a;margin-right:8px}
    #raan-international .ri-section{padding:86px 0}
    #raan-international .ri-section-head{max-width:740px;margin-bottom:38px}
    #raan-international .ri-section-head h2{font-size:clamp(32px,4vw,46px);line-height:1.12;margin:16px 0}
    #raan-international .ri-section-head p{font-size:15px;line-height:1.8;color:var(--muted)}
    #raan-international .ri-services{background:#f6f8fb}
    #raan-international .ri-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
    #raan-international .ri-card{padding:27px;border:1px solid #e5ebf1;border-radius:17px;background:#fff;box-shadow:0 8px 25px #102b4c08}
    #raan-international .ri-icon{display:grid;place-items:center;width:43px;height:43px;border-radius:13px;background:#fff2dc;color:#b97514;font-size:19px;font-weight:800}
    #raan-international .ri-card h3{font-size:18px;margin:18px 0 9px}
    #raan-international .ri-card p{font-size:13px;line-height:1.75;color:#68788b;margin:0}
    #raan-international .ri-paths{display:grid;grid-template-columns:1fr 1fr;gap:20px}
    #raan-international .ri-path{padding:34px;border-radius:20px;background:#102b4c;color:#fff}
    #raan-international .ri-path.alt{background:#f4f7fa;border:1px solid #e4ebf2;color:var(--ink)}
    #raan-international .ri-path h3{font-size:27px;line-height:1.2;color:#fff;margin:15px 0}
    #raan-international .ri-path.alt h3{color:var(--navy)}
    #raan-international .ri-path p{font-size:14px;line-height:1.8;color:#d5e1ec}
    #raan-international .ri-path.alt p{color:#68788b}
    #raan-international .ri-path a{display:inline-block;margin-top:12px;color:#f4b34c;font-weight:750;font-size:13px}
    #raan-international .ri-path.alt a{color:#a9680c}
    #raan-international .ri-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:22px}
    #raan-international .ri-step-no{display:grid;place-items:center;width:40px;height:40px;border-radius:50%;background:#fff1d9;color:#a9680c;font-weight:800}
    #raan-international .ri-step h3{font-size:18px;margin:16px 0 8px}
    #raan-international .ri-step p{font-size:13px;line-height:1.75;color:#68788b}
    #raan-international .ri-compliance{background:linear-gradient(120deg,#0c2543,#16466b);color:#fff}
    #raan-international .ri-compliance-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:55px;align-items:center}
    #raan-international .ri-compliance h2{font-size:clamp(32px,4vw,45px);line-height:1.12;color:#fff;margin:16px 0}
    #raan-international .ri-compliance p{font-size:14px;line-height:1.85;color:#d3e0eb}
    #raan-international .ri-checks{display:grid;grid-template-columns:1fr 1fr;gap:13px}
    #raan-international .ri-check{padding:17px;border:1px solid #ffffff30;border-radius:12px;background:#ffffff0c;font-size:13px;line-height:1.6;color:#e7eff6}
    #raan-international .ri-check b{color:#f4b34c;margin-right:8px}
    #raan-international .ri-cta{background:#f5f7fa;padding:70px 0}
    #raan-international .ri-cta-box{display:flex;align-items:center;justify-content:space-between;gap:25px;padding:38px;border:1px solid #e5ebf1;border-radius:20px;background:#fff}
    #raan-international .ri-cta h2{font-size:clamp(28px,3vw,39px);margin:12px 0}
    #raan-international .ri-cta p{font-size:14px;line-height:1.7;color:#68788b;max-width:620px}
    @media(max-width:900px){#raan-international .ri-hero-grid{grid-template-columns:1fr;gap:34px}#raan-international .ri-grid{grid-template-columns:repeat(2,1fr)}#raan-international .ri-compliance-grid{grid-template-columns:1fr;gap:25px}}
    @media(max-width:600px){#raan-international .ri-wrap{width:calc(100% - 34px)}#raan-international .ri-hero{padding:55px 0}#raan-international h1{font-size:41px}#raan-international .ri-lead{font-size:15px}#raan-international .ri-visual{min-height:320px}#raan-international .ri-orbit{width:235px;height:235px}#raan-international .ri-globe{width:150px;height:150px}#raan-international .ri-node{font-size:9px;padding:8px 10px}#raan-international .ri-n1{left:4%}#raan-international .ri-n2{right:4%}#raan-international .ri-n3{left:4%}#raan-international .ri-n4{right:4%}#raan-international .ri-section{padding:60px 0}#raan-international .ri-grid,#raan-international .ri-paths,#raan-international .ri-steps,#raan-international .ri-checks{grid-template-columns:1fr}#raan-international .ri-cta-box{align-items:flex-start;flex-direction:column;padding:25px}#raan-international .ri-btn{width:100%}}
    </style>
    <?php
}, 120);

// Keep the independent International header usable at phone widths.
add_action('wp_head', function() {
    if (!raan_intl_is_route()) return;
    ?>
    <style id="raan-international-header-responsive">
    body.raan-international-market .elementor-1856 .elementor-element-7115715 a { background:url('https://raanbusiness.com/wp-content/uploads/2026/09/2-1.png') left center/contain no-repeat!important; }
    body.raan-international-market .elementor-1856 .elementor-element-7115715 img { opacity:0!important; }
    @media (max-width: 767px) {
      body.raan-international-market .elementor-1856 .elementor-element-c076a11 > .elementor-container {
        display:flex!important; flex-wrap:nowrap!important; align-items:center!important;
        width:100%!important; max-width:100%!important; padding:0 16px!important;
      }
      body.raan-international-market .elementor-1856 .elementor-element-c076a11 > .elementor-container > .elementor-element-8a49921 {
        display:block!important; width:100%!important; max-width:100%!important; flex:0 0 100%!important; padding:0!important;
      }
      body.raan-international-market .elementor-1856 .elementor-element-5733b9e > .elementor-container {
        display:flex!important; flex-direction:row!important; flex-wrap:nowrap!important;
        align-items:center!important; justify-content:space-between!important; gap:12px!important; width:100%!important;
      }
      body.raan-international-market .elementor-1856 .elementor-element-b525ae2 {
        width:auto!important; max-width:calc(100% - 54px)!important; flex:1 1 auto!important; padding:0!important;
      }
      body.raan-international-market .elementor-1856 .elementor-element-7115715 { width:100%!important; max-width:155px!important; margin:0!important; }
      body.raan-international-market .elementor-1856 .elementor-element-7115715 img { display:block!important; width:100%!important; max-width:155px!important; height:auto!important; opacity:0!important; }
      body.raan-international-market .elementor-1856 .elementor-element-7115715 a { display:block!important; width:100%!important; height:100%!important; background:url('https://raanbusiness.com/wp-content/uploads/2026/09/2-1.png') left center/contain no-repeat!important; }
      body.raan-international-market .elementor-1856 .elementor-element-c7026c3 { width:42px!important; max-width:42px!important; flex:0 0 42px!important; padding:0!important; }
      body.raan-international-market .elementor-1856 .elementor-element-a65d3a0 { width:42px!important; max-width:42px!important; margin:0 0 0 auto!important; }
      body.raan-international-market .elementor-1856 .elementor-menu-toggle { margin-left:auto!important; }
      body.raan-international-market .elementor-1856 nav.elementor-nav-menu--dropdown { max-width:100vw!important; }
      body.raan-international-market .elementor-1856 .elementor-element-c076a11 { margin-bottom:0!important; }
      body.raan-international-market .elementor-1856 .elementor-element-c076a11,
      body.raan-international-market .elementor-1856 .elementor-element-c076a11 > .elementor-container,
      body.raan-international-market .elementor-1856 .elementor-element-5733b9e,
      body.raan-international-market .elementor-1856 .elementor-element-5733b9e > .elementor-container,
      body.raan-international-market .elementor-1856 .elementor-element-b525ae2,
      body.raan-international-market .elementor-1856 .elementor-element-c7026c3 { box-sizing:border-box!important; }
      body.raan-international-market .elementor-1856 .elementor-element-5733b9e > .elementor-container { width:100%!important; max-width:100%!important; }
      body.raan-international-market .elementor-1856 .elementor-element-b525ae2 { order:0!important; }
      body.raan-international-market .elementor-1856 .elementor-element-c7026c3 { order:1!important; }
    }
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
      <section class="ri-hero"><div class="ri-wrap ri-hero-grid"><div>
        <span class="ri-kicker">Market entry consultancy &amp; growth partner</span>
        <h1>Your next market should be your next <em>growth story.</em></h1>
        <p class="ri-lead">Your product sells well at home, but the next market won't move? Raa Business Solutions works as an integral, hands-on part of your team—validating new markets, shaping localized go-to-market plans, building strategic partnerships and driving scalable revenue growth across new jurisdictions.</p>
        <div class="ri-actions"><a class="ri-btn ri-primary" href="<?php echo esc_url(raan_intl_url('/international/get-started/')); ?>">Plan your market entry →</a><a class="ri-btn ri-secondary" href="#ri-services">Explore our capabilities</a></div>
      </div><div class="ri-visual" aria-label="International market expansion illustration"><div class="ri-orbit"></div><div class="ri-globe"></div><span class="ri-node ri-n1">Market intelligence</span><span class="ri-node ri-n2">Local partnerships</span><span class="ri-node ri-n3">Go-to-market</span><span class="ri-node ri-n4">Scalable growth</span><div class="ri-visual-caption">Local insight. Connected execution. Sustainable growth.</div></div></div></section>
      <section class="ri-proof"><div class="ri-wrap ri-proof-row"><span><strong>01</strong> Validate opportunities</span><span><strong>02</strong> Localize your strategy</span><span><strong>03</strong> Navigate market requirements</span><span><strong>04</strong> Build for growth</span></div></section>
      <section class="ri-section ri-services" id="ri-services"><div class="ri-wrap"><div class="ri-section-head"><span class="ri-kicker">How we help you expand</span><h2>From market opportunity to on-the-ground execution.</h2><p>Entering a new jurisdiction takes more than a market plan. We bring commercial strategy, local coordination and the practical work of market entry together—so your team can stay focused on building revenue.</p></div><div class="ri-grid">
      <?php foreach($services as $s): ?><article class="ri-card"><span class="ri-icon"><?php echo esc_html($s[0]); ?></span><h3><?php echo esc_html($s[1]); ?></h3><p><?php echo esc_html($s[2]); ?></p></article><?php endforeach; ?>
      </div></div></section>
      <section class="ri-section" id="ri-markets"><div class="ri-wrap"><div class="ri-section-head"><span class="ri-kicker">Two routes to new opportunity</span><h2>One expansion partner. A wider world of possibilities.</h2><p>Whether you are entering a new global market or bringing your business into Africa, we align the commercial opportunity with the local work required to move forward.</p></div><div class="ri-paths">
      <article class="ri-path"><span class="ri-kicker">International market expansion</span><h3>Take your business into new jurisdictions.</h3><p>For companies ready to test new territories, adapt their route to market, establish strategic relationships and build a practical foundation for sustainable growth.</p><a href="#ri-process">Explore our expansion approach →</a></article>
      <article class="ri-path alt"><span class="ri-kicker">Africa market entry</span><h3>Build your next chapter across Africa.</h3><p>For international businesses seeking support to enter African markets, navigate local requirements and establish the right regulatory and operational foundations.</p><a href="https://raanbusiness.com/africa/">Explore the Africa market →</a></article>
      </div></div></section>
      <section class="ri-section" id="ri-process"><div class="ri-wrap"><div class="ri-section-head"><span class="ri-kicker">A hands-on expansion partner</span><h2>We work alongside your team, not just around it.</h2><p>Our role is to become an integral part of your expansion effort—connecting decisions, local execution and commercial priorities across each stage.</p></div><div class="ri-steps">
      <article class="ri-step"><span class="ri-step-no">01</span><h3>Validate</h3><p>Understand your objectives, assess the target market and identify the opportunity and barriers.</p></article>
      <article class="ri-step"><span class="ri-step-no">02</span><h3>Localize</h3><p>Shape a go-to-market plan around local customers, market conditions and jurisdictional realities.</p></article>
      <article class="ri-step"><span class="ri-step-no">03</span><h3>Connect &amp; establish</h3><p>Build strategic relationships and coordinate operational, legal and regulatory workstreams.</p></article>
      <article class="ri-step"><span class="ri-step-no">04</span><h3>Scale</h3><p>Support ongoing execution and growth as your business develops in the new market.</p></article>
      </div></div></section>
      <section class="ri-section ri-compliance" id="ri-compliance"><div class="ri-wrap ri-compliance-grid"><div><span class="ri-kicker">The complexity, handled</span><h2>Stay focused on revenue. We help manage the hurdles behind the scenes.</h2><p>Every new jurisdiction brings its own legal, regulatory and compliance requirements. We integrate those workstreams into your expansion plan and coordinate the support needed, so market-entry complexity does not distract your team from its commercial goals.</p></div><div class="ri-checks"><div class="ri-check"><b>✓</b> Company establishment and local structuring coordination</div><div class="ri-check"><b>✓</b> Regulatory registrations, permits and licensing support</div><div class="ri-check"><b>✓</b> Local compliance requirements and ongoing obligations</div><div class="ri-check"><b>✓</b> Jurisdiction-specific professional and strategic coordination</div></div></div></section>
      <section class="ri-cta"><div class="ri-wrap"><div class="ri-cta-box"><div><span class="ri-kicker">Make your next move count</span><h2>Ready to explore a new market?</h2><p>Tell us where you want to go and what you want to achieve. We will work with you to understand the opportunity and map the next steps.</p></div><a class="ri-btn ri-primary" href="<?php echo esc_url(raan_intl_url('/international/get-started/')); ?>">Start a conversation →</a></div></div></section>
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
