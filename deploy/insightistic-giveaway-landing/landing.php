<?php defined( 'ABSPATH' ) || exit;

/**
 * Insightistic Giveaway landing — adapted from Shuvo's giveaway.html template,
 * re-branded (JOLLEY purple #7C3AED, navy) and corrected to the verified
 * KingSumo facts: 10 winners × Tier 5 lifetime license ($499 each, $4,990
 * total), giveaway ends 2026-11-30T06:00:51Z, entry via the KingSumo embed
 * (+3 bonus entries per referral friend), winners notified by email within
 * 48 hours. All product claims match the shipped Tier 5 limits.
 *
 * Static content only — nothing here renders user data.
 */

$ins_gv_giveaway_url = 'https://kingsumo.com/g/1j2n8k3/win-10-insightistic-ai-business-intelligence-license-tier-5-plans';
// The theme helper adds the tracked -ga slug; fall back to the raw tracked
// AppSumo URL when this mu-plugin runs without the theme loaded.
$ins_gv_appsumo_url  = function_exists( 'insightistic_promo_url' )
	? insightistic_promo_url( 'ga' )
	: 'https://appsumo.com/pl/awgmwlRYiT/';
$ins_gv_end_iso      = '2026-12-30T06:00:51Z'; // KingSumo ends_at (extended; verified 2026-11-30).

// This drop-in may live in mu-plugins OR a normal plugin folder — derive the
// asset base URL from the real path instead of plugins_url().
$ins_gv_base_url = untrailingslashit( content_url( str_replace( wp_normalize_path( WP_CONTENT_DIR ), '', wp_normalize_path( __DIR__ ) ) ) );
?>
<!DOCTYPE html>
<html lang="en"<?php if ( function_exists( 'insightistic_v4_campaign_assets' ) ) { echo ' class="ins-v4" data-theme="paper"'; } ?>>
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Win 10 Insightistic Tier 5 Lifetime Licenses (worth $4,990) | Insightistic Giveaway</title>
<meta name="description" content="Enter the Insightistic giveaway: 10 winners get a Tier 5 lifetime license — 50 websites, AI visibility runs, Agent JOLLEY, rank tracking and white-label reports. Free to enter, ends December 30." />
<meta name="robots" content="index, follow, max-image-preview:large" />
<link rel="canonical" href="https://www.insightistic.com/giveaway/" />

<meta property="og:image" content="<?php echo esc_url( get_template_directory_uri() . '/assets/images/insightistic-icon.png' ); ?>" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Win 10 Insightistic Tier 5 Lifetime Licenses (worth $4,990)" />
<meta property="og:description" content="10 winners each get Insightistic Tier 5 for life — AI visibility, rank tracking, Agent JOLLEY and WooCommerce intelligence. Free to enter on KingSumo." />
<meta property="og:url" content="https://www.insightistic.com/giveaway/" />
<meta property="og:site_name" content="Insightistic" />
<meta property="og:locale" content="en_US" />

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Win 10 Insightistic Tier 5 Lifetime Licenses — Giveaway",
  "url": "https://www.insightistic.com/giveaway/",
  "description": "Insightistic giveaway: 10 winners each receive a Tier 5 lifetime license (value $499 each, $4,990 total). Entry via KingSumo. Ends December 30, 2026.",
  "publisher": {
    "@type": "Organization",
    "name": "WordPressistic LLC",
    "url": "https://wordpressistic.com/"
  }
}
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.0.0/index.css" />
<link rel="stylesheet" href="<?php echo esc_url( $ins_gv_base_url . '/landing.css' ); ?>?ver=1.0.0" />
<?php if ( function_exists( 'insightistic_v4_campaign_assets' ) ) { insightistic_v4_campaign_assets(); } ?>
</head>
<body class="ins-gv">
<?php if ( function_exists( 'insightistic_v4_campaign_control' ) ) { insightistic_v4_campaign_control( 'progress' ); } ?>

<div class="ins-gv__bg" aria-hidden="true"><span class="ins-gv__blob ins-gv__blob--1"></span><span class="ins-gv__blob ins-gv__blob--2"></span><span class="ins-gv__blob ins-gv__blob--3"></span></div>

<nav class="ins-gv__nav">
	<div class="ins-gv__nav-inner">
		<a class="ins-gv__brand" href="https://www.insightistic.com/">
			<span class="ins-gv__brand-mark" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M2 12c3-6 7-6 10 0s7 6 10 0" /><path d="M2 17c3-4 7-4 10 0s7 4 10 0" opacity="0.5" /></svg>
			</span>
			Insightistic
		</a>
		<a class="ins-gv__nav-cta" href="https://www.insightistic.com/">Visit Website
			<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M7 17L17 7M8 7h9v9" /></svg>
		</a>
		<?php if ( function_exists( 'insightistic_v4_campaign_control' ) ) { insightistic_v4_campaign_control( 'preferences-trigger' ); } ?>
	</div>
</nav>

<header class="ins-gv__hero">
	<p class="ins-gv__badge"><span class="ins-gv__flame" aria-hidden="true"></span> Limited-time giveaway — free to enter</p>
	<h1 class="ins-gv__title">
		Win <span class="ins-gv__grad">10 Tier 5 lifetime licenses</span><br />
		worth <span class="ins-gv__grad">$4,990</span>
	</h1>
	<p class="ins-gv__lead">
		Insightistic is the AI business-intelligence workspace for WordPress and WooCommerce.
		<strong>Ten winners</strong> each get the <strong>Tier 5 lifetime license</strong> —
		50 websites, daily AI-visibility and rank tracking, and <strong>Agent JOLLEY</strong>,
		the AI manager that briefs you every morning and fixes issues only after you approve.
	</p>

	<div class="ins-gv__countdown" id="ins-gv-countdown" data-end="<?php echo esc_attr( $ins_gv_end_iso ); ?>">
		<p class="ins-gv__countdown-label">Giveaway ends in — December 30, 12:00 PM (Dhaka) / 06:00 UTC</p>
		<div class="ins-gv__countdown-grid" role="timer" aria-label="Time left to enter the giveaway">
			<div class="ins-gv__cd-box"><span id="ins-gv-d">00</span><small>Days</small></div>
			<div class="ins-gv__cd-box"><span id="ins-gv-h">00</span><small>Hours</small></div>
			<div class="ins-gv__cd-box"><span id="ins-gv-m">00</span><small>Minutes</small></div>
			<div class="ins-gv__cd-box"><span id="ins-gv-s">00</span><small>Seconds</small></div>
		</div>
		<p class="ins-gv__ended" id="ins-gv-ended-note" hidden>The giveaway has closed. Winners are being notified — and you can still get Insightistic on AppSumo below.</p>
	</div>

	<div class="ins-gv__actions">
		<a class="ins-gv__btn" href="#enter">
			<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1" /><path d="M12 8v13M5 12H3a2 2 0 0 1 2-2M19 12h2a2 2 0 0 0-2-2M12 3v5" /></svg>
			Enter Giveaway Now
		</a>
		<a class="ins-gv__btn ins-gv__btn--ghost" href="<?php echo esc_url( $ins_gv_appsumo_url ); ?>" rel="sponsored noopener" target="_blank">Try it on AppSumo</a>
	</div>

	<p class="ins-gv__proof">No purchase necessary · KingSumo manages entries and the official rules</p>
</header>

<main class="ins-gv__main">

	<section class="ins-gv__section" aria-labelledby="ins-gv-prize-title">
		<h2 id="ins-gv-prize-title">What you can win</h2>
		<p class="ins-gv__section-lead">Ten complete Tier 5 lifetime licenses — the most generous plan Insightistic offers.</p>

		<div class="ins-gv__prize-grid">
			<div class="ins-gv__prize-card">
				<div class="ins-gv__prize-medal" aria-hidden="true">
					<svg viewBox="0 0 24 24" width="56" height="56" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="9" r="6" /><path d="M8.5 14.5L7 22l5-3 5 3-1.5-7.5" /></svg>
				</div>
				<h3>Tier 5 Lifetime License</h3>
				<p class="ins-gv__prize-sub">Everything in Insightistic — for life, on one payment.</p>
				<dl class="ins-gv__prize-stats">
					<div><dt>Winners</dt><dd>10</dd></div>
					<div class="ins-gv__stat-div"></div>
					<div><dt>Each value</dt><dd>$499</dd></div>
					<div class="ins-gv__stat-div"></div>
					<div><dt>Total value</dt><dd>$4,990</dd></div>
				</dl>
			</div>

			<div class="ins-gv__features">
				<article class="ins-gv__feature"><div class="ins-gv__feature-ic ins-gv__feature-ic--1" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3a5 5 0 0 1 5 5c0 1.5-.7 2.7-1.6 3.6-.6.6-1.4 1.4-1.4 2.4h-4c0-1-.8-1.8-1.4-2.4A5 5 0 0 1 12 3zM9 18h6M10 21h4" /></svg></div><div><h4>Agent JOLLEY — your AI manager</h4><p>A morning brief on what changed, what needs a decision and what is on fire. Drafted fixes apply only after you approve — with full receipts. Up to 2,000 messages a month on Tier 5.</p></div></article>
				<article class="ins-gv__feature"><div class="ins-gv__feature-ic ins-gv__feature-ic--2" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9" /><path d="M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18M3 12h18" /></svg></div><div><h4>AI search visibility</h4><p>See whether AI answers mention and cite your brand for the prompts your customers actually ask — up to 5,000 runs a month.</p></div></article>
				<article class="ins-gv__feature"><div class="ins-gv__feature-ic ins-gv__feature-ic--3" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 17l6-6 4 4 8-8" /><path d="M14 7h7v7" /></svg></div><div><h4>Google rank tracking</h4><p>Track up to 100 keywords in the top-100 results across desktop and mobile, with Google Maps keywords for local businesses.</p></div></article>
				<article class="ins-gv__feature"><div class="ins-gv__feature-ic ins-gv__feature-ic--4" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="6" rx="1" /><rect x="3" y="14" width="18" height="6" rx="1" /><path d="M7 7h.01M7 17h.01" /></svg></div><div><h4>50 websites, one workspace</h4><p>WooCommerce revenue, Search Console, uptime, PageSpeed and SSL monitoring — all your sites together, with white-label reports and unlimited teammates.</p></div></article>
			</div>
		</div>
	</section>

	<section id="enter" class="ins-gv__section ins-gv__section--enter" aria-labelledby="ins-gv-enter-title">
		<h2 id="ins-gv-enter-title">Enter the giveaway</h2>
		<p class="ins-gv__section-lead">It takes a few seconds. Enter with your email on KingSumo, then share your link for bonus entries.</p>

		<div class="ins-gv__enter-grid">
			<div class="ins-gv__card ins-gv__card--embed">
				<h3>Step 1 · Enter on KingSumo</h3>
				<div id="kingsumo-embed" data-url="<?php echo esc_url( $ins_gv_giveaway_url ); ?>"></div>
				<script src="https://kingsumo.com/js/embed.js"></script>
				<noscript><p>JavaScript is required for the entry panel — <a href="<?php echo esc_url( $ins_gv_giveaway_url ); ?>" target="_blank" rel="noopener">open the giveaway on KingSumo</a>.</p></noscript>
				<p class="ins-gv__fineprint">Entry requires agreeing to receive promotional emails; KingSumo protects the form with reCAPTCHA and publishes the official rules.</p>
			</div>

			<aside class="ins-gv__card">
				<h3>Step 2 · Get Insightistic updates</h3>
				<p>Product notes, practical analytics guidance and giveaway news — through SendFox. Unsubscribe any time.</p>
				<div class="ins-gv__sendfox" aria-label="Insightistic email updates signup form">
					<script src="https://cdn.sendfox.com/js/embed.js" data-form="m78r7x" data-api="https://sendfox.com" async></script>
				</div>
			</aside>
		</div>
	</section>

	<section class="ins-gv__section" aria-labelledby="ins-gv-how-title">
		<h2 id="ins-gv-how-title">How it works</h2>
		<p class="ins-gv__section-lead">Three steps, and every one is free.</p>
		<div class="ins-gv__steps">
			<article class="ins-gv__step"><span class="ins-gv__step-num">1</span><h3>Enter with your email</h3><p>Drop your email into the KingSumo panel above. That is your first entry — no purchase, no card.</p></article>
			<article class="ins-gv__step ins-gv__step--2"><span class="ins-gv__step-num">2</span><h3>Share and earn bonus entries</h3><p>KingSumo gives you a unique referral link — every friend who joins through it adds <strong>3 more entries</strong> for you.</p></article>
			<article class="ins-gv__step ins-gv__step--3"><span class="ins-gv__step-num">3</span><h3>Winners notified by email</h3><p>When the giveaway closes on December 30, we draw <strong>10 winners</strong> and email them within 48 hours.</p></article>
		</div>
	</section>

	<section class="ins-gv__section" aria-labelledby="ins-gv-faq-title">
		<h2 id="ins-gv-faq-title">Frequently asked questions</h2>
		<div class="ins-gv__faq">
			<details><summary>When does the giveaway end?</summary><p>December 30, 2026 — 12:00 PM in Dhaka (06:00 UTC). The countdown at the top of this page shows the exact time left; when it reaches zero, entry closes.</p></details>
			<details><summary>How many winners are there?</summary><p>Ten. Each winner receives one Insightistic Tier 5 lifetime license — a $499 value each, $4,990 in total.</p></details>
			<details><summary>How will winners be notified?</summary><p>By email within 48 hours after the giveaway ends. Enter with an email address you actually check.</p></details>
			<details><summary>Can I earn more than one entry?</summary><p>Yes — share the referral link KingSumo gives you. Every friend who enters through your link earns you 3 bonus entries.</p></details>
			<details><summary>Does it cost anything to enter?</summary><p>No. The giveaway is free to enter and no purchase is necessary. KingSumo hosts the entry form and publishes the official rules.</p></details>
			<details><summary>What exactly is included in the Tier 5 license?</summary><p>The full Tier 5 plan, for life: 50 websites, 100 tracked keywords (top-100 results), 5,000 AI-visibility runs a month, 2,000 Agent JOLLEY messages a month, 250,000 Insight Credits a month, 3 local business profiles with Google Maps keywords, white-label reports and unlimited teammates. Monthly allowances renew; the license itself is a one-time purchase on AppSumo terms.</p></details>
			<details><summary>Can I just buy Insightistic instead?</summary><p>Of course — the lifetime deal is live on AppSumo right now, with a 60-day refund window. Use the button below (Black Friday pricing applies while the campaign runs).</p></details>
		</div>
	</section>

	<section class="ins-gv__section ins-gv__section--final">
		<div class="ins-gv__card ins-gv__card--final">
			<h2>Don't miss your chance</h2>
			<p id="ins-gv-final-copy">Ten Tier 5 lifetime licenses, worth $4,990 in total, go to ten winners. Enter now — it takes seconds.</p>
			<a class="ins-gv__btn" href="#enter">Enter Giveaway Now</a>
			<a class="ins-gv__link" href="<?php echo esc_url( $ins_gv_appsumo_url ); ?>" rel="sponsored noopener" target="_blank">Or get the lifetime deal on AppSumo →</a>
		</div>
	</section>

</main>

<footer class="ins-gv__footer">
	<div class="ins-gv__footer-inner">
		<a class="ins-gv__brand ins-gv__brand--footer" href="https://www.insightistic.com/"><span class="ins-gv__brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M2 12c3-6 7-6 10 0s7 6 10 0" /></svg></span> Insightistic</a>
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> WordPressistic LLC. All rights reserved. · <a href="https://www.insightistic.com/terms/">Terms</a> · <a href="https://www.insightistic.com/privacy/">Privacy</a> · <a href="<?php echo esc_url( $ins_gv_giveaway_url ); ?>" target="_blank" rel="noopener">Official giveaway rules</a></p>
		<p class="ins-gv__footer-fine">Giveaway administered on KingSumo. Insightistic is a product of WordPressistic LLC; AppSumo handles lifetime-deal checkout and refunds.</p>
	</div>
</footer>

<script>
(function () {
	"use strict";
	var endEl = document.getElementById("ins-gv-countdown");
	if (!endEl) return;
	var end = new Date(endEl.getAttribute("data-end")).getTime();
	var ids = { d: "ins-gv-d", h: "ins-gv-h", m: "ins-gv-m", s: "ins-gv-s" };
	var els = {};
	Object.keys(ids).forEach(function (k) { els[k] = document.getElementById(ids[k]); });
	var endedNote = document.getElementById("ins-gv-ended-note");
	var label = endEl.querySelector(".ins-gv__countdown-label");
	var finalCopy = document.getElementById("ins-gv-final-copy");
	var grid = endEl.querySelector(".ins-gv__countdown-grid");

	function pad(n) { return String(n).padStart(2, "0"); }

	function tick() {
		var dist = end - Date.now();
		if (isNaN(end) || dist <= 0) {
			if (grid) grid.hidden = true;
			if (label) label.textContent = "The giveaway has ended";
			if (endedNote) endedNote.hidden = false;
			if (finalCopy) finalCopy.textContent = "The giveaway has closed. Winners are being notified by email — and you can still get the lifetime deal on AppSumo.";
			clearInterval(timer);
			return;
		}
		els.d.textContent = pad(Math.floor(dist / 86400000));
		els.h.textContent = pad(Math.floor(dist % 86400000 / 3600000));
		els.m.textContent = pad(Math.floor(dist % 3600000 / 60000));
		els.s.textContent = pad(Math.floor(dist % 60000 / 1000));
	}

	var timer = setInterval(tick, 1000);
	tick();

	document.querySelectorAll(".ins-gv__faq summary").forEach(function (s) {
		s.addEventListener("click", function () {
			var open = s.parentElement.hasAttribute("open");
			document.querySelectorAll(".ins-gv__faq details[open]").forEach(function (d) {
				if (d !== s.parentElement) d.removeAttribute("open");
			});
			if (open) s.parentElement.removeAttribute("open");
		});
	});
})();
</script>
<?php if ( function_exists( 'insightistic_v4_campaign_control' ) ) { insightistic_v4_campaign_control( 'preferences' ); } ?>
</body>
</html>
