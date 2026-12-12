<?php
/** Independent editorial presentation for Nigeria Insights article copies. */
if ( ! defined( 'ABSPATH' ) ) exit;
$page_id = (int) get_queried_object_id();
$page = get_post( $page_id );
if ( ! $page ) { status_header( 404 ); nocache_headers(); get_header(); echo '<main class="raan-article-shell"><h1>Article not found</h1></main>'; get_footer(); return; }
$title = get_the_title( $page_id );
$date = get_the_date( 'F j, Y', $page_id );
$raw = (string) $page->post_content;
// Remove the legacy un-sized social-share SVG block without changing stored article content.
$raw = preg_replace( '/^\s*Share it\s*(?:<svg\b.*?<\/svg>\s*)+/is', '', $raw, 1 );
$raw = preg_replace( '/^\s*(?:<p>\s*)?(?:<br\s*\/?\s*>\s*)*/i', '', $raw );
$raw = wp_kses_post( $raw );
$hero = get_the_post_thumbnail_url( $page_id, 'full' );
if ( ! $hero && preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $raw, $match ) ) $hero = $match[1];
// Avoid displaying the same lead image twice when it is also the featured image.
if ( $hero ) {
    $raw = preg_replace( '/<p>\s*<img[^>]+src=["\']' . preg_quote( $hero, '/' ) . '["\'][^>]*>\s*<\/p>/i', '', $raw, 1 );
}
$word_count = str_word_count( wp_strip_all_tags( $raw ) );
$read_time = max( 1, (int) ceil( $word_count / 220 ) );
$toc = [];
// Convert legacy bold-only section labels into semantic headings and build a contents list.
$raw = preg_replace_callback( '/<p\b[^>]*>\s*<strong>(.*?)<\/strong>\s*<\/p>/is', function ( $match ) use ( &$toc ) {
    $label = trim( wp_strip_all_tags( $match[1] ) );
    if ( '' === $label ) return $match[0];
    $id = 'section-' . sanitize_title( $label );
    $toc[] = [ 'id' => $id, 'title' => $label ];
    return '<h2 id="' . esc_attr( $id ) . '">' . $match[1] . '</h2>';
}, $raw );
get_header();
?>
<style id="raan-nigeria-unified-article-css">
/* Article-only shell. The shared header is hidden only on article routes; its template remains untouched. */
body.raan-nigeria-article-page{background:#f5f7fa;color:#26364a}
/* Article routes have no hero image behind the transparent navigation. Keep the exact shared header widgets, but give its navigation row the same solid navy treatment as the contact bar and restore normal document flow. */
body.raan-nigeria-article-page .ekit-template-content-header .elementor-1687 .elementor-element-c076a11{
  background-color:#102b4c!important;
  background-image:none!important;
  margin-bottom:0!important;
}
body.raan-nigeria-article-page .ekit-template-content-header .elementor-1687 .elementor-element-c076a11 > .elementor-container{
  background-color:transparent!important;
}
/* Reuse the existing Nigeria ElementsKit header; do not override its layout. */
.raan-article-header{position:relative;z-index:30;background:#102b4c;color:#fff;box-shadow:0 4px 18px rgba(8,25,44,.12)}
.raan-article-topbar{width:min(1440px,calc(100% - 48px));min-height:74px;margin:0 auto;display:flex;align-items:center;justify-content:flex-end;gap:clamp(12px,1.5vw,24px);font-size:14px}
.raan-article-topbar a{color:#fff;text-decoration:none}.raan-article-topbar .raan-top-contact{display:flex;align-items:center;gap:8px;white-space:nowrap}.raan-article-topbar .raan-top-icon{color:#eda12d;font-size:17px}
.raan-article-actions{display:flex;align-items:center;gap:12px;flex:0 0 auto}.raan-article-topbar .raan-top-cta,.raan-article-market-toggle{display:inline-flex;align-items:center;justify-content:center;min-height:54px;padding:10px 24px;border:1px solid #ed9410;border-radius:999px;background:#f59a18;color:#fff;font-size:15px;font-weight:650;white-space:nowrap;text-decoration:none;box-shadow:0 5px 18px rgba(18,32,54,.12)}.raan-article-market{position:relative}.raan-article-market-toggle{gap:9px;cursor:pointer}.raan-article-market-menu{display:none;position:absolute;right:0;top:calc(100% + 9px);z-index:100;background:#fff;min-width:190px;padding:7px;border:1px solid #e6ebf1;border-radius:13px;box-shadow:0 14px 36px rgba(10,30,55,.2)}.raan-article-market.is-open .raan-article-market-menu{display:block}.raan-article-market-menu button{display:block;width:100%;padding:11px 13px;border:0;border-radius:8px;background:#fff;color:#18314f;text-align:left;font-family:inherit;font-size:14px;font-weight:600;cursor:pointer}.raan-article-market-menu button:hover,.raan-article-market-menu button[aria-current=true]{background:#fff1d9;color:#a66a14}
.raan-article-nav{border-top:1px solid rgba(255,255,255,.14)}.raan-article-nav-inner{width:min(1440px,calc(100% - 48px));min-height:86px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:28px}
.raan-article-brand img{display:block;width:220px;max-height:58px;object-fit:contain}.raan-article-links{display:flex;align-items:center;justify-content:center;gap:clamp(14px,1.8vw,30px);flex-wrap:wrap;list-style:none;margin:0;padding:0}.raan-article-links>li{position:relative;list-style:none;margin:0;padding:0}.raan-article-links a{display:block;color:#fff;text-decoration:none;font-size:16px;font-weight:650;white-space:nowrap;padding:12px 2px}.raan-article-links a:hover,.raan-article-links .current-menu-item>a,.raan-article-links .current-menu-ancestor>a{color:#f5a21b}.raan-article-links .sub-menu{display:none;position:absolute;left:-14px;top:100%;z-index:50;min-width:245px;max-height:70vh;overflow:auto;margin:0;padding:9px;list-style:none;background:#fff;border:1px solid #e7ecf2;border-radius:12px;box-shadow:0 16px 36px rgba(8,25,44,.2)}.raan-article-links li:hover>.sub-menu,.raan-article-links li:focus-within>.sub-menu{display:block}.raan-article-links .sub-menu a{padding:10px 12px;color:#233a55;font-size:14px;font-weight:550;white-space:normal;border-radius:7px}.raan-article-links .sub-menu a:hover{background:#fff2df;color:#a66a14}.raan-article-links .raan-submenu-toggle{display:none;border:0;background:transparent;color:#fff;font-size:13px;padding:8px;cursor:pointer}.raan-article-links li.is-open>.sub-menu{display:block}
.raan-article-social{display:flex;align-items:center;gap:9px}.raan-article-social a{display:inline-flex;width:31px;height:31px;align-items:center;justify-content:center;border-radius:50%;background:rgba(255,255,255,.15);color:#fff;text-decoration:none;font-size:12px;font-weight:750}
@media(max-width:1050px){.raan-article-topbar{justify-content:center;flex-wrap:wrap;padding:12px 0;gap:10px 18px}.raan-article-nav-inner{min-height:auto;padding:17px 0;flex-direction:column;gap:12px}.raan-article-links{gap:10px 20px}}
@media(max-width:560px){.raan-article-topbar{width:calc(100% - 24px);font-size:12px;gap:8px 10px}.raan-article-topbar .raan-top-contact:first-child{display:none}.raan-article-actions{width:100%;justify-content:center;gap:8px}.raan-article-topbar .raan-top-cta,.raan-article-market-toggle{min-height:44px;padding:8px 14px;font-size:13px}.raan-article-nav-inner{width:calc(100% - 24px)}.raan-article-brand img{width:180px}.raan-article-links{gap:4px 14px;justify-content:center}.raan-article-links a{font-size:13px;padding:8px 1px}.raan-article-links .sub-menu{left:50%;transform:translateX(-50%);min-width:210px}.raan-article-links li.menu-item-has-children{display:flex;align-items:center;flex-wrap:wrap}.raan-article-links .raan-submenu-toggle{display:inline-flex;align-items:center;justify-content:center}.raan-article-links li.menu-item-has-children>.sub-menu{flex:0 0 100%;position:static;transform:none;max-height:55vh;box-shadow:0 8px 22px rgba(8,25,44,.15)}}
.raan-article-shell{width:min(1160px,calc(100% - 40px));margin:0 auto;padding:34px 0 76px}
.raan-article-breadcrumb{font-size:13px;line-height:1.6;color:#778497;margin:0 0 28px;overflow-wrap:anywhere}
.raan-article-breadcrumb a{color:#b4771e;text-decoration:none}.raan-article-breadcrumb a:hover{text-decoration:underline}
.raan-article-hero{max-width:960px;margin:0 auto 30px;text-align:center}
.raan-article-kicker{display:inline-flex;align-items:center;padding:7px 14px;border-radius:30px;background:#fff1d9;color:#9b6417;font-size:12px;font-weight:750;letter-spacing:.08em;text-transform:uppercase;margin-bottom:18px}
.raan-article-hero h1{max-width:940px;margin:0 auto 18px;color:#102844;font-size:clamp(32px,4.2vw,54px);font-weight:760;line-height:1.13;letter-spacing:-.035em;text-wrap:balance}
.raan-article-meta{display:flex;justify-content:center;align-items:center;gap:12px;flex-wrap:wrap;color:#758296;font-size:14px}
.raan-article-meta span+span:before{content:'•';margin-right:12px;color:#c58a34}
.raan-article-cover{width:100%;max-width:1080px;margin:0 auto 38px;max-height:620px;overflow:hidden;border-radius:16px;background:#fff;box-shadow:0 14px 40px rgba(16,40,68,.10)}
.raan-article-cover img{display:block;width:100%;height:auto;max-height:620px;object-fit:contain;object-position:center}
.raan-article-grid{display:grid;grid-template-columns:minmax(0,1fr) 250px;gap:34px;max-width:1080px;margin:0 auto;align-items:start}
.raan-article-body{min-width:0;padding:clamp(24px,4vw,52px);background:#fff;border:1px solid #e7ecf2;border-radius:15px;box-shadow:0 7px 26px rgba(16,40,68,.045);color:#4b596b;font-size:17px;line-height:1.85;overflow-wrap:anywhere}
.raan-article-body p{margin:0 0 22px}.raan-article-body h2{margin:40px 0 15px;color:#142e4b;font-size:clamp(23px,2.5vw,30px);line-height:1.25;letter-spacing:-.02em;font-weight:750}.raan-article-body h2:first-child{margin-top:0}
.raan-article-body h3{margin:28px 0 12px;color:#183653;font-size:21px;line-height:1.35}.raan-article-body ul,.raan-article-body ol{margin:0 0 24px;padding-left:26px}.raan-article-body li{margin:0 0 9px;padding-left:4px}
.raan-article-body a{color:#ad701a;text-decoration:underline;text-underline-offset:3px}.raan-article-body img{display:block;max-width:100%;height:auto;margin:24px auto;border-radius:10px}.raan-article-body blockquote{margin:26px 0;padding:18px 22px;border-left:4px solid #e99a22;border-radius:0 10px 10px 0;background:#fff7e9}
.raan-article-aside{position:sticky;top:24px}.raan-article-aside-card{padding:21px;background:#fff;border:1px solid #e7ecf2;border-radius:14px;box-shadow:0 7px 26px rgba(16,40,68,.045)}
.raan-article-aside h2{margin:0 0 14px;color:#17314f;font-size:15px}.raan-article-toc{margin:0;padding:0;list-style:none}.raan-article-toc li{margin:0 0 11px}.raan-article-toc a{color:#68778a;font-size:13px;line-height:1.5;text-decoration:none}.raan-article-toc a:hover{color:#b4771e}
.raan-article-cta{max-width:1080px;margin:28px auto 0;padding:22px 25px;display:flex;align-items:center;justify-content:space-between;gap:18px;border-radius:13px;background:#102b4c;color:#fff}.raan-article-cta strong{font-size:17px}.raan-article-cta a{display:inline-flex;align-items:center;justify-content:center;padding:11px 18px;border-radius:28px;background:#ed9b22;color:#172d49;font-weight:750;text-decoration:none;white-space:nowrap}
@media(max-width:850px){.raan-article-grid{grid-template-columns:1fr;gap:20px}.raan-article-aside{position:static;grid-row:1}.raan-article-aside-card{padding:17px}.raan-article-toc{columns:2}}
@media(max-width:560px){.raan-article-shell{width:calc(100% - 28px);padding:25px 0 52px}.raan-article-hero h1{font-size:32px}.raan-article-body{padding:22px 18px;font-size:16px;line-height:1.8}.raan-article-toc{columns:1}.raan-article-cta{align-items:flex-start;flex-direction:column}.raan-article-cover{border-radius:11px}}
</style>


<main class="raan-article-shell" id="main-content">
  <nav class="raan-article-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/nigeria/' ) ); ?>">Home</a> / <a href="<?php echo esc_url( home_url( '/nigeria/insights/' ) ); ?>">Insights</a> / <span><?php echo esc_html( $title ); ?></span></nav>
  <header class="raan-article-hero"><span class="raan-article-kicker">Nigeria Insights</span><h1><?php echo esc_html( $title ); ?></h1><div class="raan-article-meta"><span>Raa Business Solutions</span><span><?php echo esc_html( $date ); ?></span><span><?php echo esc_html( $read_time ); ?> min read</span></div></header>
  <?php if ( $hero ) : ?><figure class="raan-article-cover"><img src="<?php echo esc_url( $hero ); ?>" alt="<?php echo esc_attr( $title ); ?>" fetchpriority="high"></figure><?php endif; ?>
  <div class="raan-article-grid">
    <article class="raan-article-body" itemprop="articleBody"><?php echo $raw; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized with wp_kses_post above. ?></article>
    <?php if ( $toc ) : ?><aside class="raan-article-aside"><div class="raan-article-aside-card"><h2>In this article</h2><ol class="raan-article-toc"><?php foreach ( $toc as $item ) : ?><li><a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></li><?php endforeach; ?></ol></div></aside><?php endif; ?>
  </div>
  <div class="raan-article-cta"><strong>Need professional guidance on doing business in Nigeria?</strong><a href="<?php echo esc_url( home_url( '/nigeria/get-started/' ) ); ?>">Get Started&nbsp; →</a></div>
</main>
<?php get_footer(); ?>
