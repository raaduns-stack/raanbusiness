<?php
/**
 * Plugin Name: Raan Get Started Intake
 * Description: Multi-jurisdiction client intake form, secure request storage and email notifications.
 */
defined('ABSPATH') || exit;

function raan_gs_table() { global $wpdb; return $wpdb->prefix . 'raan_service_requests'; }
function raan_gs_install() {
    global $wpdb; require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $table = raan_gs_table(); $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE {$table} (
      id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
      reference varchar(32) NOT NULL,
      full_name varchar(190) NOT NULL,
      email varchar(190) NOT NULL,
      phone varchar(80) NOT NULL,
      company varchar(190) DEFAULT '',
      region varchar(40) NOT NULL,
      jurisdiction varchar(120) NOT NULL,
      service varchar(190) NOT NULL,
      details longtext NOT NULL,
      preferred_contact varchar(40) NOT NULL,
      source_market varchar(40) DEFAULT '',
      source_url text,
      ip_hash varchar(64) DEFAULT '',
      created_at datetime NOT NULL,
      email_status varchar(30) NOT NULL DEFAULT 'pending',
      PRIMARY KEY  (id),
      UNIQUE KEY reference (reference),
      KEY created_at (created_at),
      KEY email (email)
    ) {$charset};";
    dbDelta($sql);
}
add_action('init', function(){ if (get_option('raan_gs_db_version') !== '1') { raan_gs_install(); update_option('raan_gs_db_version','1'); } });

function raan_gs_shortcode() {
    $success = isset($_GET['request']) ? sanitize_text_field(wp_unslash($_GET['request'])) : '';
    ob_start(); ?>
    <style>
    .raan-gs{--navy:#0b1f3a;--orange:#f59a18;--ink:#17243a;--muted:#64748b;max-width:1160px;margin:54px auto 76px;padding:0 22px;color:var(--ink);font-family:inherit}
    .raan-gs-hero{background:linear-gradient(120deg,#0b1f3a,#173b63);border-radius:22px;padding:48px 52px;color:#fff;position:relative;overflow:hidden}
    .raan-gs-hero:after{content:'';position:absolute;width:340px;height:340px;border:1px solid rgba(255,255,255,.12);border-radius:50%;right:-100px;top:-170px;box-shadow:0 0 0 35px rgba(255,255,255,.035),0 0 0 75px rgba(255,255,255,.025)}
    .raan-gs-kicker{font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#ffbd59;font-weight:700;margin:0 0 14px}
    .raan-gs-hero h1{color:#fff;font-size:clamp(34px,4vw,48px);line-height:1.12;margin:0 0 14px;font-weight:750;max-width:720px}
    .raan-gs-hero p{color:#dce6f2;font-size:16px;line-height:1.7;margin:0;max-width:720px}
    .raan-gs-layout{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:26px;align-items:start;margin-top:28px}
    .raan-gs-card,.raan-gs-aside{background:#fff;border:1px solid #e6ebf1;border-radius:18px;box-shadow:0 12px 35px rgba(15,35,60,.06)}
    .raan-gs-card{padding:34px}.raan-gs-aside{padding:26px;position:sticky;top:24px}
    .raan-gs-section{margin:0 0 30px}.raan-gs-section:last-of-type{margin-bottom:22px}
    .raan-gs-section-head{display:flex;align-items:center;gap:12px;margin:0 0 20px;padding-bottom:15px;border-bottom:1px solid #edf0f4}
    .raan-gs-step{width:32px;height:32px;display:grid;place-items:center;border-radius:10px;background:#fff1dc;color:#a85e00;font-weight:750;font-size:14px;flex:0 0 auto}
    .raan-gs-section-head h2{font-size:19px;line-height:1.3;margin:0;color:var(--navy);font-weight:700}
    .raan-gs-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
    .raan-gs-field{min-width:0}.raan-gs-field.full{grid-column:1/-1}
    .raan-gs label{display:block;font-size:13px;font-weight:650;color:#26364c;margin:0 0 8px}
    .raan-gs input,.raan-gs select,.raan-gs textarea{width:100%;box-sizing:border-box;border:1px solid #dbe2ea;border-radius:10px;background:#fff;padding:13px 14px;font:inherit;font-size:14px;color:#17243a;outline:none;transition:border-color .15s,box-shadow .15s}
    .raan-gs input,.raan-gs select{height:48px}.raan-gs textarea{min-height:142px;resize:vertical;line-height:1.55}
    .raan-gs input:focus,.raan-gs select:focus,.raan-gs textarea:focus{border-color:var(--orange);box-shadow:0 0 0 3px rgba(245,154,24,.14)}
    .raan-gs .hint{font-size:12px;color:var(--muted);margin:7px 0 0;line-height:1.5}
    .raan-gs-consent{display:flex;align-items:flex-start;gap:10px;font-size:13px;color:#536176;line-height:1.55;margin:16px 0 20px}.raan-gs-consent input{width:17px;height:17px;flex:0 0 auto;margin:2px 0 0;accent-color:var(--orange)}
    .raan-gs-submit{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:54px;padding:0 26px;border:1px solid #ed9410;border-radius:999px;background:var(--orange);color:#fff;font-family:inherit;font-size:14px;font-weight:700;cursor:pointer;box-shadow:0 8px 18px rgba(245,154,24,.2);transition:transform .15s,background .15s}
    .raan-gs-submit:hover{background:#e98d0c;transform:translateY(-1px)}
    .raan-gs-aside h3{font-size:18px;color:var(--navy);margin:0 0 16px}.raan-gs-aside p{font-size:13px;line-height:1.65;color:var(--muted);margin:0 0 18px}
    .raan-gs-benefit{display:flex;gap:11px;margin:16px 0}.raan-gs-check{width:25px;height:25px;display:grid;place-items:center;flex:0 0 auto;border-radius:50%;background:#eaf6ef;color:#17834a;font-weight:800}.raan-gs-benefit strong{display:block;font-size:13px;color:var(--ink);margin:1px 0 3px}.raan-gs-benefit span{display:block;font-size:12px;color:var(--muted);line-height:1.45}
    .raan-gs-contact{border-top:1px solid #edf0f4;padding-top:17px;margin-top:20px;font-size:13px;line-height:1.7;color:#536176}.raan-gs-contact a{color:#a85e00;font-weight:650;text-decoration:none}
    .raan-gs-success{padding:28px;border:1px solid #b8e2c8;background:#f0fbf4;border-radius:16px;color:#14532d;margin:24px 0}.raan-gs-success strong{display:block;font-size:19px;margin-bottom:8px}
    .raan-gs-error{padding:14px 16px;border:1px solid #fecaca;background:#fff1f2;border-radius:10px;color:#9f1239;margin:18px 0;font-size:14px}
    .raan-gs-hp{position:absolute!important;left:-10000px!important;width:1px!important;height:1px!important;overflow:hidden!important}
    @media(max-width:850px){.raan-gs-layout{grid-template-columns:1fr}.raan-gs-aside{position:static;order:2}.raan-gs-hero{padding:36px 28px}.raan-gs-card{padding:26px}}
    @media(max-width:560px){.raan-gs{margin:28px auto 48px;padding:0 14px}.raan-gs-fields{grid-template-columns:1fr;gap:14px}.raan-gs-field.full{grid-column:auto}.raan-gs-card{padding:20px}.raan-gs-hero{padding:30px 22px;border-radius:16px}.raan-gs-submit{width:100%}}
    </style>
    <div class="raan-gs">
      <header class="raan-gs-hero"><div class="raan-gs-kicker">Raa Business Solutions · Client Services</div><h1>Let's move your business forward.</h1><p>Tell us what you are looking to achieve. Share a few details and our consulting team will review your request and direct it to the appropriate jurisdiction and service team.</p></header>
      <?php if ($success) : ?><div class="raan-gs-success"><strong>Thank you. Your request has been received.</strong>Your reference number is <b><?php echo esc_html($success); ?></b>. Our team will review your requirements and contact you using your preferred method.</div><?php endif; ?>
      <div class="raan-gs-layout"><main class="raan-gs-card">
        <?php if (isset($_GET['request_error'])) : ?><div class="raan-gs-error">We could not process your request. Please check the required fields and try again.</div><?php endif; ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
          <input type="hidden" name="action" value="raan_gs_submit"><?php wp_nonce_field('raan_gs_submit','raan_gs_nonce'); ?>
          <input type="hidden" name="source_url" value="<?php echo esc_attr(home_url(add_query_arg(array(), $GLOBALS['wp']->request ?? ''))); ?>">
          <div class="raan-gs-hp"><label>Leave this field empty<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>
          <section class="raan-gs-section"><div class="raan-gs-section-head"><span class="raan-gs-step">01</span><h2>Your contact details</h2></div><div class="raan-gs-fields">
            <div class="raan-gs-field"><label for="raan-gs-name">Full name *</label><input id="raan-gs-name" name="full_name" required maxlength="190" autocomplete="name" placeholder="Your full name"></div>
            <div class="raan-gs-field"><label for="raan-gs-email">Business email *</label><input id="raan-gs-email" name="email" type="email" required maxlength="190" autocomplete="email" placeholder="you@company.com"></div>
            <div class="raan-gs-field"><label for="raan-gs-phone">Phone / WhatsApp *</label><input id="raan-gs-phone" name="phone" type="tel" required maxlength="80" autocomplete="tel" placeholder="Include country code"></div>
            <div class="raan-gs-field"><label for="raan-gs-company">Company / organisation</label><input id="raan-gs-company" name="company" maxlength="190" autocomplete="organization" placeholder="Company name (optional)"></div>
          </div></section>
          <section class="raan-gs-section"><div class="raan-gs-section-head"><span class="raan-gs-step">02</span><h2>Where do you need support?</h2></div><div class="raan-gs-fields">
            <div class="raan-gs-field"><label for="raan-gs-region">Service region *</label><select id="raan-gs-region" name="region" required><option value="">Select a region</option><option value="Europe">Europe</option><option value="Africa">Africa</option><option value="Southeast Asia">Southeast Asia</option><option value="United States">United States</option><option value="International">International / Multiple jurisdictions</option><option value="Other">Other jurisdiction</option></select></div>
            <div class="raan-gs-field"><label for="raan-gs-jurisdiction">Country / state / jurisdiction *</label><input id="raan-gs-jurisdiction" name="jurisdiction" required maxlength="120" placeholder="e.g. Ghana, Lagos State, California"></div>
            <div class="raan-gs-field full"><label for="raan-gs-service">Service or assistance required *</label><input id="raan-gs-service" name="service" required maxlength="190" placeholder="What service are you interested in?"><p class="hint">If you are unsure which service applies, describe the outcome you need.</p></div>
            <div class="raan-gs-field full"><label for="raan-gs-details">Tell us about your requirements *</label><textarea id="raan-gs-details" name="details" required maxlength="12000" placeholder="Briefly describe your business, objective, timeline and any relevant requirements..."></textarea></div>
          </div></section>
          <section class="raan-gs-section"><div class="raan-gs-section-head"><span class="raan-gs-step">03</span><h2>How should we contact you?</h2></div><div class="raan-gs-fields"><div class="raan-gs-field"><label for="raan-gs-contact">Preferred contact method *</label><select id="raan-gs-contact" name="preferred_contact" required><option value="">Choose a method</option><option>Email</option><option>Phone call</option><option>WhatsApp</option></select></div></div></section>
          <label class="raan-gs-consent"><input type="checkbox" name="consent" value="1" required><span>I agree that Raa Business Solutions may use the information submitted to respond to and manage this service request. *</span></label>
          <button class="raan-gs-submit" type="submit">Submit Get Started Request <span aria-hidden="true">→</span></button>
          <p class="hint">Your information will be used to respond to this request. Please do not include passwords or sensitive personal information.</p>
        </form>
      </main><aside class="raan-gs-aside"><h3>What happens next?</h3><p>Your request is routed to our team for review. We will use your selected region and jurisdiction to understand the regulatory or business context.</p>
        <div class="raan-gs-benefit"><span class="raan-gs-check">✓</span><div><strong>Request review</strong><span>We review your objectives and service requirements.</span></div></div>
        <div class="raan-gs-benefit"><span class="raan-gs-check">✓</span><div><strong>Jurisdiction-aware routing</strong><span>Your selected region and location help us identify the appropriate team.</span></div></div>
        <div class="raan-gs-benefit"><span class="raan-gs-check">✓</span><div><strong>Direct follow-up</strong><span>We contact you through your preferred channel.</span></div></div>
        <div class="raan-gs-contact">Need assistance? Contact us at<br><a href="mailto:enquiries@raanbusiness.com">enquiries@raanbusiness.com</a></div>
      </aside></div>
      <script>(function(){var f=document.getElementById('raan-gs-region');if(!f)return;var q=new URLSearchParams(window.location.search).get('region');if(q){var o=Array.prototype.find.call(f.options,function(x){return x.value.toLowerCase()===q.toLowerCase();});if(o)f.value=o.value;}})();</script>
    </div>
    <?php return ob_get_clean();
}
add_shortcode('raan_get_started_form','raan_gs_shortcode');

function raan_gs_submit() {
    if (empty($_POST['raan_gs_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['raan_gs_nonce'])),'raan_gs_submit')) wp_die('Security check failed. Please go back and try again.', 'Request not submitted', array('response'=>403));
    if (!empty($_POST['website_url'])) wp_die('Request rejected.', 'Request not submitted', array('response'=>400));
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
    $rate_key = 'raan_gs_rate_' . hash('sha256', $ip . wp_salt('auth'));
    $attempts = (int)get_transient($rate_key); if ($attempts >= 5) wp_die('Too many requests. Please try again later.', 'Request limit reached', array('response'=>429)); set_transient($rate_key,$attempts+1,10*MINUTE_IN_SECONDS);
    $v = function($key,$max=500){return isset($_POST[$key]) ? sanitize_text_field(substr(wp_unslash($_POST[$key]),0,$max)) : '';};
    $name=$v('full_name',190); $email=sanitize_email($v('email',190)); $phone=$v('phone',80); $company=$v('company',190); $region=$v('region',40); $jurisdiction=$v('jurisdiction',120); $service=$v('service',190); $details=isset($_POST['details']) ? sanitize_textarea_field(wp_unslash($_POST['details'])) : ''; $preferred=$v('preferred_contact',40); $source=isset($_POST['source_url']) ? esc_url_raw(wp_unslash($_POST['source_url'])) : '';
    if (!$name || !is_email($email) || !$phone || !in_array($region,array('Europe','Africa','Southeast Asia','United States','International','Other'),true) || !$jurisdiction || !$service || !$details || !in_array($preferred,array('Email','Phone call','WhatsApp'),true) || empty($_POST['consent'])) { wp_safe_redirect(add_query_arg('request_error','1',wp_get_referer() ?: home_url('/africa/get-started/'))); exit; }
    global $wpdb; $table=raan_gs_table(); $ref='RAA-' . gmdate('ymd') . '-' . strtoupper(wp_generate_password(6,false,false));
    $market=''; $path=wp_parse_url($source,PHP_URL_PATH); if (strpos((string)$path,'/africa')===0) $market='Africa'; elseif (strpos((string)$path,'/us')===0) $market='United States'; elseif (strpos((string)$path,'/international')===0) $market='International'; if (!$market && !empty($_COOKIE['raan_market'])) { $cookie_market=sanitize_key(wp_unslash($_COOKIE['raan_market'])); $market=array('africa'=>'Africa','us'=>'United States','international'=>'International')[$cookie_market] ?? ''; }
    $saved=$wpdb->insert($table,array('reference'=>$ref,'full_name'=>$name,'email'=>$email,'phone'=>$phone,'company'=>$company,'region'=>$region,'jurisdiction'=>$jurisdiction,'service'=>$service,'details'=>$details,'preferred_contact'=>$preferred,'source_market'=>$market,'source_url'=>$source,'ip_hash'=>hash('sha256',$ip . wp_salt('auth')),'created_at'=>current_time('mysql'),'email_status'=>'pending'),array('%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s'));
    if (!$saved) wp_die('We could not save your request. Please try again or email enquiries@raanbusiness.com.', 'Submission error', array('response'=>500));
    $subject='New Get Started Request: ' . $ref;
    $body='<h2>New client service request</h2><p><strong>Reference:</strong> '.esc_html($ref).'</p><table cellpadding="7" cellspacing="0" border="0">';
    $rows=array('Name'=>$name,'Email'=>$email,'Phone'=>$phone,'Company'=>$company,'Service region'=>$region,'Country / state / jurisdiction'=>$jurisdiction,'Service required'=>$service,'Preferred contact'=>$preferred,'Source market'=>$market,'Source URL'=>$source,'Submitted'=>$wpdb->get_var($wpdb->prepare("SELECT created_at FROM {$table} WHERE reference=%s",$ref)));
    foreach($rows as $label=>$value) $body.='<tr><td><strong>'.esc_html($label).'</strong></td><td>'.nl2br(esc_html($value)).'</td></tr>';
    $body.='</table><h3>Requirements</h3><p>'.nl2br(esc_html($details)).'</p>';
    $headers=array('Content-Type: text/html; charset=UTF-8','Reply-To: '.sanitize_text_field($name).' <'.$email.'>');
    $admin_sent=wp_mail('enquiries@raanbusiness.com',$subject,$body,$headers);
    $client_body='<p>Dear '.esc_html($name).',</p><p>Thank you for contacting Raa Business Solutions. We have received your service request.</p><p><strong>Your reference number: '.esc_html($ref).'</strong></p><p>Our team will review your requirements and contact you using your preferred method.</p><p>Regards,<br>Raa Business Solutions<br><a href="mailto:enquiries@raanbusiness.com">enquiries@raanbusiness.com</a></p>';
    wp_mail($email,'We received your request — '.$ref,$client_body,array('Content-Type: text/html; charset=UTF-8'));
    $wpdb->update($table,array('email_status'=>$admin_sent?'sent':'failed'),array('reference'=>$ref),array('%s'),array('%s'));
    $return_path = wp_parse_url($source, PHP_URL_PATH);
    $return_url = home_url('/africa/get-started/');
    if (is_string($return_path) && 0 === strpos($return_path, '/international')) $return_url = home_url('/international/get-started/');
    elseif (is_string($return_path) && 0 === strpos($return_path, '/us')) $return_url = home_url('/us/get-started/');
    wp_safe_redirect(add_query_arg('request', rawurlencode($ref), $return_url)); exit;
}
add_action('admin_post_nopriv_raan_gs_submit','raan_gs_submit'); add_action('admin_post_raan_gs_submit','raan_gs_submit');

add_action('admin_menu',function(){add_management_page('Get Started Requests','Get Started Requests','manage_options','raan-gs-requests','raan_gs_admin_page');});
function raan_gs_admin_page(){if(!current_user_can('manage_options'))return;global $wpdb;$table=raan_gs_table();$rows=$wpdb->get_results("SELECT reference,full_name,email,phone,region,jurisdiction,service,created_at,email_status FROM {$table} ORDER BY id DESC LIMIT 200");echo '<div class="wrap"><h1>Get Started Requests</h1><p>Latest 200 client submissions.</p><table class="widefat striped"><thead><tr><th>Reference</th><th>Submitted</th><th>Name</th><th>Email</th><th>Phone</th><th>Region</th><th>Jurisdiction</th><th>Service</th><th>Admin email</th></tr></thead><tbody>';foreach($rows as $r){echo '<tr>';foreach(array('reference','created_at','full_name','email','phone','region','jurisdiction','service','email_status') as $k)echo '<td>'.esc_html($r->$k).'</td>';echo '</tr>';}if(!$rows)echo '<tr><td colspan="9">No requests received yet.</td></tr>';echo '</tbody></table></div>';}

add_action('wp_footer', function(){ if (is_admin()) return; ?>
<script id="raan-get-started-cta-target">document.addEventListener('DOMContentLoaded',function(){var path=window.location.pathname;var target=path.indexOf('/international')===0?'https://raanbusiness.com/international/get-started/':(path.indexOf('/us')===0?'https://raanbusiness.com/us/get-started/':'https://raanbusiness.com/africa/get-started/');document.querySelectorAll('.elementor-element-5764720 a.elementor-button').forEach(function(a){a.href=target;});});</script>
<?php }, 99);
