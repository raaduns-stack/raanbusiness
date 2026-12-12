<?php
/**
 * Plugin Name: Raan Nigeria Editorial Cards
 * Description: Nigeria-only editorial card styling for the About and Insights page copies.
 */
defined( 'ABSPATH' ) || exit;
add_action( 'wp_head', function () {
    if ( ! is_page( array( 1691, 1753 ) ) && ! ( is_singular( 'post' ) && has_category( 'nigeria' ) ) && ! ( is_page() && 1689 === (int) wp_get_post_parent_id( get_queried_object_id() ) ) ) { return; }
    ?>
<style id="raan-nigeria-editorial-cards">
body.page-id-1691 .tf-posts-wrap,body.page-id-1753 .tf-posts-wrap{width:100%}
body.page-id-1691 .tf-posts-wrap .tf-posts.grid,body.page-id-1753 .tf-posts-wrap .tf-posts.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:26px;align-items:stretch}
body.page-id-1691 .tf-posts-wrap .tf-posts.grid>.column,body.page-id-1753 .tf-posts-wrap .tf-posts.grid>.column{display:flex;width:auto;max-width:none;min-width:0;padding:0;margin:0}
body.page-id-1691 .tf-posts-wrap .blog-post,body.page-id-1753 .tf-posts-wrap .blog-post{display:flex;flex-direction:column;width:100%;height:100%;overflow:hidden;background:#fff;border:1px solid #e8edf3;border-radius:14px;box-shadow:0 5px 22px rgba(18,42,68,.07);transition:transform .2s ease,box-shadow .2s ease}
body.page-id-1691 .tf-posts-wrap .blog-post:hover,body.page-id-1753 .tf-posts-wrap .blog-post:hover{transform:translateY(-4px);box-shadow:0 12px 30px rgba(18,42,68,.12)}
body.page-id-1691 .tf-posts-wrap .wrap-featured-post,body.page-id-1753 .tf-posts-wrap .wrap-featured-post{position:relative;flex:0 0 auto;min-height:205px;overflow:hidden;background:linear-gradient(135deg,#102d4d 0%,#1e527b 58%,#e99a2c 160%)}
body.page-id-1691 .tf-posts-wrap .featured-post,body.page-id-1753 .tf-posts-wrap .featured-post{min-height:205px;height:205px;background:linear-gradient(135deg,#102d4d 0%,#1e527b 58%,#e99a2c 160%)}
body.page-id-1691 .tf-posts-wrap .featured-post img,body.page-id-1753 .tf-posts-wrap .featured-post img{display:block;width:100%;height:205px;min-height:205px;object-fit:cover;object-position:center}
/* Nigeria Insights article presentation: constrain content and media without changing article copy. */
body.single-post.category-nigeria .site-main,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .site-main{box-sizing:border-box;width:100%;max-width:1160px;margin-left:auto;margin-right:auto;padding-left:28px;padding-right:28px}
body.single-post.category-nigeria .page-content,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content{box-sizing:border-box;width:100%;max-width:100%;margin:0 auto;padding:28px 0 64px;color:#526174;font-size:17px;line-height:1.8}
body.single-post.category-nigeria .page-content img,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content img{display:block;max-width:100%!important;width:auto;height:auto!important;max-height:620px;object-fit:contain;margin:26px auto;border-radius:10px}
body.single-post.category-nigeria .page-content p,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content p{margin:0 0 20px}
/* Prevent un-sized inline social-share SVGs from expanding to the full article width. */
body.single-post.category-nigeria .page-content > p:first-child{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:0 0 24px;color:#657386;font-size:14px;line-height:1.4}
body.single-post.category-nigeria .page-content > p:first-child br{display:none}
body.single-post.category-nigeria .page-content > p:first-child svg{display:inline-block!important;flex:0 0 18px!important;width:18px!important;height:18px!important;max-width:18px!important;max-height:18px!important;min-width:18px!important;min-height:18px!important;overflow:visible;vertical-align:middle}
body.single-post.category-nigeria .page-content > p:first-child svg path{fill:#657386}
body.single-post.category-nigeria .page-content h2,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content h2{margin:38px 0 14px;color:#142b45;font-size:clamp(25px,3vw,36px);line-height:1.2;font-weight:700}
body.single-post.category-nigeria .page-content h3,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content h3{margin:28px 0 12px;color:#142b45;font-size:clamp(21px,2.5vw,28px);line-height:1.3;font-weight:700}
body.single-post.category-nigeria .page-content ul,body.single-post.category-nigeria .page-content ol,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content ul,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content ol{padding-left:26px;margin:0 0 22px}
body.single-post.category-nigeria .page-content li,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content li{margin:0 0 9px}
@media(max-width:640px){body.single-post.category-nigeria .site-main,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .site-main{padding-left:18px;padding-right:18px}body.single-post.category-nigeria .page-content,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content{padding-top:18px;font-size:16px;line-height:1.75}body.single-post.category-nigeria .page-content img,body.page-id-1830,body.page-id-1831,body.page-id-1832,body.page-id-1833,body.page-id-1834 .page-content img{max-height:420px}}
body.page-id-1691 .tf-posts-wrap .featured-post .overlay,body.page-id-1753 .tf-posts-wrap .featured-post .overlay{opacity:0}
body.page-id-1691 .tf-posts-wrap .box-time,body.page-id-1753 .tf-posts-wrap .box-time{position:absolute;z-index:3;top:16px;left:16px;right:auto;bottom:auto;margin:0}
body.page-id-1691 .tf-posts-wrap .box-time a,body.page-id-1753 .tf-posts-wrap .box-time a{display:flex;flex-direction:column;align-items:center;justify-content:center;min-width:54px;min-height:58px;padding:7px 9px;border-radius:8px;background:#d92335;color:#fff!important;text-decoration:none!important;box-shadow:0 3px 10px rgba(0,0,0,.16)}
body.page-id-1691 .tf-posts-wrap .box-time .day,body.page-id-1753 .tf-posts-wrap .box-time .day{display:block;color:#fff!important;font-size:22px;line-height:1.05;font-weight:750}
body.page-id-1691 .tf-posts-wrap .box-time .month,body.page-id-1753 .tf-posts-wrap .box-time .month{display:block;margin-top:3px;color:#fff!important;font-size:11px;line-height:1.1;font-weight:700;text-transform:uppercase}
body.page-id-1691 .tf-posts-wrap .content,body.page-id-1753 .tf-posts-wrap .content{display:flex;flex:1 1 auto;flex-direction:column;align-items:flex-start;padding:22px 22px 24px}
body.page-id-1691 .tf-posts-wrap .post-meta,body.page-id-1753 .tf-posts-wrap .post-meta{display:none!important}
body.page-id-1691 .tf-posts-wrap .blog-post .title,body.page-id-1753 .tf-posts-wrap .blog-post .title{margin:0 0 12px!important;font-family:inherit;font-size:19px!important;line-height:1.38!important;font-weight:700!important;letter-spacing:-.02em}
body.page-id-1691 .tf-posts-wrap .blog-post .title a,body.page-id-1753 .tf-posts-wrap .blog-post .title a{color:#172b43!important;text-decoration:none!important;border:0!important}
body.page-id-1691 .tf-posts-wrap .blog-post .title a:hover,body.page-id-1753 .tf-posts-wrap .blog-post .title a:hover{color:#d88920!important}
body.page-id-1691 .tf-posts-wrap .content-post,body.page-id-1753 .tf-posts-wrap .content-post{margin:0 0 20px!important;color:#657386!important;font-size:14px!important;line-height:1.75!important}
body.page-id-1691 .tf-posts-wrap .tf-button-container,body.page-id-1753 .tf-posts-wrap .tf-button-container{margin-top:auto}
body.page-id-1691 .tf-posts-wrap .tf-button-container a,body.page-id-1753 .tf-posts-wrap .tf-button-container a{display:inline-flex;align-items:center;gap:9px;padding:0;color:#c77a16!important;font-size:14px!important;font-weight:700;text-decoration:none!important;border:0!important;background:none!important}
body.page-id-1691 .tf-posts-wrap .tf-button-container a:hover,body.page-id-1753 .tf-posts-wrap .tf-button-container a:hover{color:#172b43!important}
@media(max-width:1024px){body.page-id-1691 .tf-posts-wrap .tf-posts.grid,body.page-id-1753 .tf-posts-wrap .tf-posts.grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}}
@media(max-width:640px){body.page-id-1691 .tf-posts-wrap .tf-posts.grid,body.page-id-1753 .tf-posts-wrap .tf-posts.grid{grid-template-columns:minmax(0,1fr);gap:18px}body.page-id-1691 .tf-posts-wrap .wrap-featured-post,body.page-id-1753 .tf-posts-wrap .wrap-featured-post,body.page-id-1691 .tf-posts-wrap .featured-post,body.page-id-1753 .tf-posts-wrap .featured-post{min-height:190px;height:190px}body.page-id-1691 .tf-posts-wrap .content,body.page-id-1753 .tf-posts-wrap .content{padding:19px}}
</style>
    <?php
}, 30 );
