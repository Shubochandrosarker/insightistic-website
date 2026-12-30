<?php
/**
 * Insightistic V4 public homepage.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', static function () {
	foreach ( array( 'theme', 'blocks', 'responsive', 'marketing-design', 'promo-bar', 'public-overview' ) as $handle ) {
		wp_dequeue_style( 'insightistic-' . $handle );
		wp_dequeue_script( 'insightistic-' . $handle );
	}
}, 100 );

$insightistic_assets = trailingslashit( get_stylesheet_directory_uri() ) . 'assets/images/';
?>
<!DOCTYPE html>
<html lang="en" data-theme="paper">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<meta name="color-scheme" content="light dark">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=IBM+Plex+Mono:wght@400;500;600&display=optional" rel="stylesheet">
<script data-cfasync="false" bv-exclude="true">
/* Theme bootstrap — runs BEFORE first paint (kills the FOUC found in the 05 audit).
   Use the saved theme when supported, otherwise start in Paper. */
(function(){
  var t = null;
  try { t = localStorage.getItem('insightistic_v4_theme'); } catch(e){}
  if (t !== 'ink') t = 'paper';
  document.documentElement.setAttribute('data-theme', t);
  var m = null;
  try { m = localStorage.getItem('insightistic_v4_motion'); } catch(e){}
  if (m === 'off') document.documentElement.setAttribute('data-motion', 'off');
})();
</script>
<style>
/* ============================================================
   INSIGHTISTIC V4 — design system
   Palette: Insightistic teal and blue, with dashboard violet for Agent JOLLEY. Two themes:
   paper (light, default) / ink (dark).
   Theme tokens set readable foregrounds for the teal controls.
   ============================================================ */
:root{
  --disp:'Bricolage Grotesque','DM Sans',system-ui,sans-serif;
  --body:'DM Sans',system-ui,sans-serif;
  --mono:'IBM Plex Mono',ui-monospace,monospace;
  --nav-h:72px; --maxw:1480px;
  --r-s:10px; --r-m:16px; --r-l:24px; --r-xl:32px;
  --sh-1:0 10px 30px rgba(11,27,67,.35);
  --sh-2:0 30px 80px rgba(11,27,67,.45);
  --signal-gradient:linear-gradient(90deg,#0B1B43,#0064F9,#04D2C0,#9FE7EA);
  --ease:cubic-bezier(.2,.7,.3,1);
  --snap:cubic-bezier(.2,.8,.2,1);
}
html[data-theme="ink"]{
  color-scheme:dark;
  --bg:#0a1224; --bg2:#0e1830; --surface:#13203a; --surface2:#1a2946; --overlay:#203253;
  --line:#283a5b; --line2:#496080;
  --text:#eff7ff; --muted:#a6bad7; --dim:#8da5c8;
  --accent:#04D2C0; --accent-2:#9FE7EA; --accent-text:#04D2C0; --accent-soft:rgba(4,210,192,.16); --accent-line:rgba(159,231,234,.35);
  --good:#35D6B0; --warn:#FFB547; --bad:#FF6B6B; --info:#6E8BFF;
  --scrim:rgba(4,10,23,.74); --band:#0e1830; --band-line:#283a5b; --grid:rgba(159,231,234,.07);
  --on-accent:#0B1B43; --jolley:#7C3AED;
}
html[data-theme="paper"]{
  color-scheme:light;
  --bg:#F1EEE6; --bg2:#F8F5EE; --surface:#FFFDF8; --surface2:#EAE5D9; --overlay:#FFFFFF;
  --line:#D8D1C2; --line2:#B9B09E;
  --text:#151A14; --muted:#5C665A; --dim:#505A50;
  --accent:#04D2C0; --accent-2:#065F5B; --accent-text:#065f5b; --accent-soft:rgba(4,210,192,.10); --accent-line:rgba(6,95,91,.30);
  --good:#067A68; --warn:#9A5B00; --bad:#C83232; --info:#2C4FD8;
  --scrim:rgba(21,26,20,.38); --band:#FFFDF8; --band-line:#D8D1C2; --grid:rgba(21,26,20,.055);
  --on-accent:#0B1B43; --jolley:#7C3AED;
  --sh-1:0 10px 30px rgba(23,19,31,.10); --sh-2:0 30px 80px rgba(23,19,31,.14);
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth}
html[data-motion="off"]{scroll-behavior:auto}
body{
  margin:0; background:var(--bg); color:var(--text);
  font:400 15px/1.65 var(--body);
  overflow-x:hidden;
  transition:background-color .45s var(--ease), color .45s var(--ease);
  -webkit-font-smoothing:antialiased;
}
img,svg,video,canvas{max-width:100%}
a{color:inherit}
button,input,select,textarea{font:inherit;color:inherit}
:focus-visible{outline:2px solid var(--accent-2);outline-offset:3px;border-radius:4px}
::selection{background:var(--accent);color:var(--on-accent)}
.skip{position:fixed;left:12px;top:-60px;z-index:300;background:var(--accent);color:var(--on-accent);padding:10px 16px;border-radius:var(--r-s);text-decoration:none;transition:top .2s}
.skip:focus{top:12px}
.vh{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}

/* background layers */
#bgAuroraFallback{position:fixed;inset:0;z-index:-3;pointer-events:none;
  background:
    radial-gradient(60% 42% at 78% -6%, var(--accent-soft), transparent 62%),
    radial-gradient(50% 38% at 8% 18%, rgba(10,105,250,.10), transparent 60%),
    radial-gradient(46% 40% at 50% 108%, rgba(10,206,195,.07), transparent 60%),
    var(--bg);}
#bgGrid{position:fixed;inset:0;z-index:-2;pointer-events:none;opacity:.8;
  background-image:linear-gradient(var(--grid) 1px,transparent 1px),linear-gradient(90deg,var(--grid) 1px,transparent 1px);
  background-size:44px 44px;mask-image:radial-gradient(80% 70% at 50% 0%,#000 30%,transparent 100%)}
#aurora{position:fixed;inset:0;z-index:-1;pointer-events:none;opacity:0;transition:opacity 1.2s}
#aurora.on{opacity:.55}
html[data-motion="off"] #aurora{display:none}
@media (max-width:980px){#aurora{display:none}}

/* scroll progress */
#progress{position:fixed;top:0;left:0;height:2px;width:0;z-index:210;background:var(--signal-gradient)}

/* type + section furniture */
.wrap{max-width:var(--maxw);margin:0 auto;padding:0 clamp(14px,2.6vw,34px)}
section{padding:clamp(52px,6vw,96px) 0;position:relative}
.kicker{font:600 11px/1 var(--mono);letter-spacing:.22em;text-transform:uppercase;color:var(--accent-text)}
.sec-tag{font:600 11px/1 var(--mono);letter-spacing:.18em;color:var(--dim);margin-bottom:14px}
h1,h2,h3{font-family:var(--disp);line-height:1.04;letter-spacing:-.03em;margin:0 0 14px}
h1{font-size:clamp(42px,6.6vw,84px);font-weight:600}
h2{font-size:clamp(28px,4vw,48px);font-weight:600}
h3{font-size:clamp(18px,1.6vw,22px);font-weight:600;letter-spacing:-.01em}
.lead{font-size:clamp(16px,1.5vw,19px);color:var(--muted);max-width:62ch}
.sec-head{display:grid;grid-template-columns:1.2fr .8fr;gap:28px;align-items:end;margin-bottom:clamp(26px,3vw,44px)}
.sec-head p{color:var(--muted);margin:0}
em.acc{font-style:normal;color:var(--accent-2)}
.band{background:var(--band);border-block:1px solid var(--band-line)}
.mono{font-family:var(--mono)}

/* buttons + chips (44px+ targets) */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:44px;padding:10px 20px;border-radius:999px;
  border:1px solid var(--line2);background:var(--surface2);color:var(--text);font-weight:600;font-size:14px;cursor:pointer;
  text-decoration:none;transition:background .2s,border-color .2s,transform .2s,color .2s}
.btn:hover{border-color:var(--accent-line);transform:translateY(-1px)}
.btn.acc{background:var(--accent);border-color:var(--accent);color:var(--on-accent);position:relative;overflow:hidden}
.btn.acc::before{content:"";position:absolute;top:0;bottom:0;left:0;width:60%;transform:translateX(-120%) skewX(-18deg);
  background:linear-gradient(90deg,transparent,rgba(255,255,255,.28),transparent)}
.btn.acc:hover::before{transform:translateX(220%);transition:transform .6s var(--ease)}
.btn.ghost{background:transparent}
.btn:disabled{opacity:.6;cursor:not-allowed;transform:none}
.chip{display:inline-flex;align-items:center;gap:8px;min-height:34px;padding:5px 13px;border-radius:999px;border:1px solid var(--line);
  background:var(--surface);font:500 12px/1 var(--mono);color:var(--muted)}
.chip.acc{border-color:var(--accent-line);background:var(--accent-soft);color:var(--accent-text)}
.dot{width:7px;height:7px;border-radius:50%;background:var(--good);animation:pulse 2.4s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.35}}

/* tick cards (corner ticks motif) */
.tick{position:relative;border:1px solid var(--line);border-radius:var(--r-m);background:var(--surface)}
.tick::before,.tick::after{content:"";position:absolute;width:12px;height:12px;pointer-events:none}
.tick::before{top:-1px;left:-1px;border-top:2px solid var(--accent-2);border-left:2px solid var(--accent-2);border-top-left-radius:var(--r-m)}
.tick::after{bottom:-1px;right:-1px;border-bottom:2px solid var(--accent-2);border-right:2px solid var(--accent-2);border-bottom-right-radius:var(--r-m)}

/* reveal */
[data-reveal]{opacity:0;transform:translateY(26px);transition:opacity .75s var(--ease),transform .75s var(--ease)}
[data-reveal].in{opacity:1;transform:none}
noscript ~ main [data-reveal],[data-reveal].no-js{opacity:1;transform:none}

/* ============ NAV ============ */
.nav{position:relative;z-index:200;height:var(--nav-h);display:flex;align-items:center;
  background:color-mix(in srgb, var(--bg) 82%, transparent);backdrop-filter:blur(14px);border-bottom:1px solid transparent;transition:border-color .3s,background .3s}
.nav.scrolled{border-bottom-color:var(--line);background:color-mix(in srgb, var(--bg) 94%, transparent)}
.nav-in{display:flex;align-items:center;gap:18px;width:100%;max-width:var(--maxw);margin:0 auto;padding:0 clamp(14px,2.6vw,34px)}
.brand{display:flex;align-items:center;gap:11px;text-decoration:none;flex-shrink:0}
.brand-mark img{width:100%;height:100%;object-fit:contain}.brand-mark{width:34px;height:34px;border-radius:9px;display:grid;place-items:center}
.brand-name{font:600 17px/1 var(--disp);letter-spacing:-.02em}
.brand-kick{display:block;font:600 9px/1 var(--mono);letter-spacing:.24em;color:var(--dim);text-transform:uppercase;margin-top:3px}
.nav-links{display:flex;align-items:center;gap:4px;margin-left:auto}
.nav-links a,.nav-links button{min-height:44px;display:inline-flex;align-items:center;padding:8px 13px;border-radius:10px;border:0;background:none;
  color:var(--muted);font-weight:600;font-size:13.5px;text-decoration:none;cursor:pointer;transition:color .2s,background .2s}
.nav-links a:hover,.nav-links button:hover{color:var(--text);background:var(--surface2)}
.nav-right{display:flex;align-items:center;gap:8px}
.icon-btn{width:44px;height:44px;display:inline-flex;align-items:center;justify-content:center;border-radius:12px;border:1px solid var(--line);
  background:var(--surface);color:var(--muted);cursor:pointer;transition:all .2s;flex-shrink:0}
.icon-btn:hover{color:var(--text);border-color:var(--accent-line)}
.badge-ver{display:inline-flex;align-items:center;gap:7px;min-height:44px;padding:6px 13px;border-radius:999px;cursor:pointer;
  border:1px solid var(--accent-line);background:var(--accent-soft);color:var(--accent-text);font:600 11px/1 var(--mono);letter-spacing:.06em}
.badge-ver .lv{width:6px;height:6px;border-radius:50%;background:var(--warn)}
/* What's New dropdown */
.wn{position:relative}
.wn-panel{position:absolute;top:calc(100% + 10px);right:0;width:min(360px,86vw);background:var(--surface);border:1px solid var(--line2);
  border-radius:var(--r-m);box-shadow:var(--sh-2);padding:14px;display:none;z-index:220}
.wn-panel.open{display:block;animation:fadeUp .3s var(--ease)}
.wn-item{display:block;padding:11px 12px;border-radius:10px;text-decoration:none;transition:background .2s}
.wn-item:hover{background:var(--surface2)}
.wn-item .t{font-weight:600;font-size:13.5px;display:flex;gap:8px;align-items:baseline}
.wn-item .d{font:500 10.5px/1.5 var(--mono);color:var(--dim);margin-top:3px}
.wn-foot{display:block;text-align:center;padding:10px;font:600 11px/1 var(--mono);color:var(--accent-text);text-decoration:none;border-top:1px solid var(--line);margin-top:8px}
.hamburger{display:none}
/* drawer */
.drawer{position:absolute;top:100%;left:0;right:0;z-index:190;background:var(--bg);border-bottom:1px solid var(--line);
  padding:10px 18px 22px;display:none;transform:translateY(-12px);opacity:0;transition:transform .32s var(--ease),opacity .32s var(--ease)}
.drawer.open{transform:none;opacity:1}
.drawer a{display:flex;align-items:center;min-height:48px;padding:8px 6px;border-bottom:1px solid var(--line);text-decoration:none;font-weight:600;color:var(--muted)}
.drawer a:last-child{border-bottom:0}

/* ============ HERO ============ */
.hero{padding-top:clamp(36px,5vw,74px)}
.hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(24px,4vw,60px);align-items:center}
.console{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}
.console .pill{display:inline-flex;align-items:center;gap:8px;min-height:34px;padding:6px 12px;border-radius:999px;border:1px solid var(--line);
  background:var(--surface);font:500 11px/1 var(--mono);letter-spacing:.08em;color:var(--muted)}
.hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}
.hero-points{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
.hero-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-top:34px}
.stat{border:1px solid var(--line);border-radius:var(--r-m);background:var(--surface);padding:16px 16px 13px}
.stat b{display:block;font:600 clamp(26px,2.6vw,38px)/1 var(--disp);color:var(--text);letter-spacing:-.02em}
.stat b .u{color:var(--accent-2)}
.stat span{display:block;margin-top:7px;font:500 10.5px/1.5 var(--mono);letter-spacing:.1em;text-transform:uppercase;color:var(--dim)}
.src-strip{margin-top:30px;border-top:1px solid var(--line);padding-top:16px}
.src-strip .lb{font:600 10px/1 var(--mono);letter-spacing:.2em;color:var(--dim)}
.src-strip .row{display:flex;flex-wrap:wrap;gap:8px 18px;margin-top:10px}
.src-strip .row span{font:500 12.5px/1 var(--mono);color:var(--muted)}

/* --- 3D signal bay --- */
.bay-wrap{perspective:1200px;min-height:540px;display:grid;place-items:center;position:relative}
.bay{position:relative;width:min(560px,100%);height:480px;transform-style:preserve-3d;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg));transition:transform .25s ease-out}
.bay-float{position:absolute;inset:0;transform-style:preserve-3d;animation:bayFloat 9s ease-in-out infinite}
@keyframes bayFloat{0%,100%{transform:translateY(-6px)}50%{transform:translateY(8px)}}
.bay-lines{position:absolute;inset:0;transform:translateZ(-46px);opacity:.6}
.bay-lines line{stroke:var(--accent-line);stroke-width:1.4;stroke-dasharray:5 7}
.bay-core{position:absolute;left:50%;top:50%;width:206px;height:206px;margin:-103px 0 0 -103px;border-radius:50%;
  display:grid;place-content:center;text-align:center;gap:5px;
  background:radial-gradient(circle at 32% 26%, color-mix(in srgb,var(--accent) 62%, #FFFFFF 12%), var(--accent) 58%, color-mix(in srgb,var(--accent) 55%, #000 22%) 100%);
  border:1px solid var(--accent-line);box-shadow:0 0 0 22px var(--accent-soft),0 0 0 44px rgba(10,206,195,.07),var(--sh-2);
  transform:translateZ(60px);animation:corePulse 4.5s ease-in-out infinite}
@keyframes corePulse{0%,100%{box-shadow:0 0 0 22px var(--accent-soft),0 0 0 44px rgba(10,206,195,.07),var(--sh-2)}50%{box-shadow:0 0 0 26px var(--accent-soft),0 0 0 54px rgba(10,206,195,.10),var(--sh-2)}}
.bay-core .cn{font:600 13px/1 var(--disp);color:var(--on-accent);letter-spacing:.02em}
.bay-core .ck{font:600 9px/1 var(--mono);letter-spacing:.3em;color:var(--on-accent);text-transform:uppercase}
.bay-core .cv{font:500 9.5px/1.4 var(--mono);color:var(--on-accent)}
.source-card{position:absolute;width:186px;padding:13px 14px;border-radius:var(--r-m);background:var(--surface);border:1px solid var(--line2);
  box-shadow:var(--sh-1);backdrop-filter:blur(4px)}
.source-card .sc-k{font:600 9px/1 var(--mono);letter-spacing:.2em;color:var(--accent-text);display:flex;align-items:center;gap:7px}
.source-card .sc-k i{width:6px;height:6px;border-radius:50%;background:var(--good);animation:pulse 2.4s infinite;font-style:normal}
.source-card .sc-v{font:600 13px/1.35 var(--disp);margin-top:8px;color:var(--text)}
.source-card .sc-s{font:500 10px/1.5 var(--mono);color:var(--dim);margin-top:4px}
.sc-1{left:2%;top:9%;transform:translateZ(88px);animation:cardFloat 7s ease-in-out infinite}
.sc-2{right:1%;top:22%;transform:translateZ(30px);animation:cardFloat 7s ease-in-out .9s infinite}
.sc-3{left:6%;bottom:14%;transform:translateZ(24px);animation:cardFloat 7s ease-in-out 1.7s infinite}
.sc-4{right:5%;bottom:5%;transform:translateZ(96px);animation:cardFloat 7s ease-in-out 2.5s infinite}
@keyframes cardFloat{0%,100%{margin-top:-5px}50%{margin-top:6px}}
.bay-callout{position:absolute;left:50%;bottom:-6px;transform:translateX(-50%) translateZ(70px);white-space:nowrap;
  padding:8px 14px;border-radius:999px;border:1px solid var(--warn);color:var(--warn);background:var(--surface);
  font:600 10px/1 var(--mono);letter-spacing:.14em}
.bay-scan{position:absolute;left:6%;right:6%;height:1.5px;top:12%;transform:translateZ(40px);
  background:linear-gradient(90deg,transparent,var(--accent-2),transparent);opacity:.75;animation:scan 7s linear infinite}
@keyframes scan{0%{top:8%}50%{top:88%}100%{top:8%}}
.bay-note{position:absolute;right:0;top:-30px;font:500 10px/1.5 var(--mono);color:var(--dim);max-width:230px;text-align:right}

/* ============ PROOF BAND ============ */
.proof-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(22px,3vw,44px);align-items:start}
.proof-tiles{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.ptile{padding:18px;border:1px solid var(--band-line);border-radius:var(--r-m);background:var(--surface)}
.ptile b{display:block;font:600 15px/1.3 var(--disp)}
.ptile span{display:block;margin-top:6px;font:400 12.5px/1.6 var(--body);color:var(--muted)}
.founder-note{margin-top:18px;padding:16px 18px;border-left:3px solid var(--accent-2);background:var(--surface2);border-radius:0 var(--r-s) var(--r-s) 0;color:var(--text);font-size:14px}

/* ============ FEATURES ============ */
.product-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.pcard{padding:20px;display:flex;flex-direction:column;gap:10px;background:var(--surface);transition:background .25s,border-color .25s,transform .25s}
.pcard:hover{background:var(--surface2);border-color:var(--accent-line);transform:translateY(-3px)}
.pcard .ph{display:flex;justify-content:space-between;align-items:center;gap:10px}
.pcard .arrow{width:30px;height:30px;border-radius:50%;border:1px solid var(--line2);display:grid;place-items:center;transition:all .25s;font-size:13px}
.pcard:hover .arrow{background:var(--accent);border-color:var(--accent);color:var(--on-accent);transform:rotate(-45deg)}
.pcard p{margin:0;color:var(--muted);font-size:13.5px;flex:1}
.pcard[data-tool-link]{cursor:pointer}

/* ============ SHOWCASE (guided glance) ============ */
.glance{max-width:1080px;margin:0 auto}
.frame{border:1px solid var(--line2);border-radius:var(--r-l);background:var(--surface);overflow:hidden;box-shadow:var(--sh-2)}
.frame-bar{display:flex;align-items:center;gap:10px;padding:11px 16px;border-bottom:1px solid var(--line);background:var(--surface2)}
.frame-bar .tl{display:flex;gap:6px}
.frame-bar .tl i{width:10px;height:10px;border-radius:50%;background:var(--line2)}
.frame-bar .url{font:500 11px/1 var(--mono);color:var(--muted);letter-spacing:.04em;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.frame-progress{height:2px;background:var(--line)}
.frame-progress i{display:block;height:100%;width:0;background:var(--accent);transition:width .5s var(--ease)}
.frame-shot{position:relative;background:var(--bg2)}
.frame-shot img{display:block;width:100%;height:auto}
.frame-caption{display:flex;flex-wrap:wrap;gap:10px 16px;align-items:center;justify-content:space-between;padding:14px 18px;border-top:1px solid var(--line)}
.frame-caption .cap{font-size:14px;color:var(--muted)}
.frame-caption .cap b{color:var(--text)}
.glance-ctl{display:flex;align-items:center;gap:10px}
.gdots{display:flex;gap:8px}
.gdot{position:relative;width:44px;height:44px;border:0;background:none;cursor:pointer;display:grid;place-items:center;padding:0}
.gdot i{width:9px;height:9px;border-radius:50%;background:var(--line2);transition:background .2s,transform .2s}
.gdot.on i{background:var(--accent);transform:scale(1.25)}
.click-ring{position:absolute;width:44px;height:44px;border-radius:50%;border:2px solid var(--accent-2);pointer-events:none;
  animation:clickRing .48s ease-out forwards}
@keyframes clickRing{from{transform:scale(.2);opacity:.85}to{transform:scale(1.6);opacity:0}}
.glance-note{margin-top:14px;font:500 11px/1.6 var(--mono);color:var(--dim);text-align:center}

/* ============ METHOD ============ */
.method-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:clamp(22px,3vw,44px)}
.compare{border:1px solid var(--line);border-radius:var(--r-l);background:var(--surface);overflow:hidden}
.compare header{padding:16px 20px;border-bottom:1px solid var(--line);font:600 11px/1 var(--mono);letter-spacing:.18em;color:var(--dim);display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}
.crow{display:grid;grid-template-columns:150px 1fr 1fr;gap:14px;padding:15px 20px;border-bottom:1px solid var(--line);align-items:center}
.crow:last-child{border-bottom:0}
.crow .sig{font:600 12px/1.3 var(--mono);color:var(--text)}
.crow .ev{font:500 12.5px/1.4 var(--mono);color:var(--muted)}
.crow .gap b{display:inline-block;font:600 12px/1 var(--mono);padding:5px 10px;border-radius:999px}
.gap-red b{color:var(--bad);border:1px solid var(--bad)}
.gap-amber b{color:var(--warn);border:1px solid var(--warn)}
.gap-teal b{color:var(--good);border:1px solid var(--good)}
.gap-acc b{color:var(--accent-text);border:1px solid var(--accent-line);background:var(--accent-soft)}
.step-cards{display:grid;gap:12px;margin-top:26px;grid-template-columns:repeat(3,1fr)}
.step{padding:18px}
.step .n{font:600 11px/1 var(--mono);letter-spacing:.16em;color:var(--accent-text)}
.step h3{margin:9px 0 6px;font-size:16px}
.step p{margin:0;color:var(--muted);font-size:13px}
.src-list{margin:18px 0 0;padding:0;list-style:none;display:grid;grid-template-columns:1fr 1fr;gap:8px 18px}
.src-list li{font:500 12.5px/1.5 var(--mono);color:var(--muted);padding-left:16px;position:relative}
.src-list li::before{content:"";position:absolute;left:0;top:7px;width:6px;height:6px;border-radius:2px;background:var(--accent-2)}

/* ============ TOOLS DESK ============ */
.tool-tabs{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:22px}
.tool-tab{min-height:44px;display:inline-flex;align-items:center;gap:10px;padding:8px 18px;border-radius:999px;border:1px solid var(--line);
  background:var(--surface);cursor:pointer;font-weight:600;font-size:13.5px;color:var(--muted);transition:all .2s}
.tool-tab .kick{font:600 9px/1 var(--mono);letter-spacing:.14em;color:var(--dim)}
.tool-tab[aria-selected="true"]{background:var(--accent);border-color:var(--accent);color:var(--on-accent)}
.tool-tab[aria-selected="true"] .kick{color:var(--on-accent)}
.tool-tab .free{font:600 9px/1 var(--mono);letter-spacing:.1em;padding:4px 8px;border-radius:999px;background:var(--accent-soft);color:var(--accent-text);border:1px solid var(--accent-line)}
.tool-tab[aria-selected="true"] .free{background:rgba(255,255,255,.2);color:var(--on-accent);border-color:transparent}
.desk{display:grid;grid-template-columns:370px 1fr;gap:18px;align-items:start}
.desk-rail{position:sticky;top:calc(var(--nav-h) + 16px);display:grid;gap:14px}
.panel{border:1px solid var(--line);border-radius:var(--r-l);background:var(--surface);padding:20px}
.panel h3{font-size:15px;margin:0 0 12px}
.checks{margin:0;padding:0 0 0 18px;color:var(--muted);font-size:13px;display:grid;gap:6px}
.demo-badge{display:inline-flex;align-items:center;gap:8px;min-height:34px;padding:6px 12px;border-radius:999px;border:1px dashed var(--warn);color:var(--warn);font:600 11px/1.4 var(--mono)}
.run-card{display:flex;flex-direction:column;gap:10px}
.run-dots{display:flex;gap:8px;align-items:center}
.run-dots i{width:12px;height:12px;border-radius:50%;border:1.5px solid var(--accent-2);background:transparent;transition:background .3s}
.run-dots i.used{background:var(--accent-2)}
.run-meta{font:500 11px/1.6 var(--mono);color:var(--dim)}
.field{position:relative;margin-bottom:14px}
.field input,.field select,.field textarea{width:100%;min-height:48px;padding:20px 14px 7px;border-radius:var(--r-s);border:1px solid var(--line2);
  background:var(--surface2);color:var(--text);transition:border-color .2s,box-shadow .2s}
.field select{appearance:none;background-image:linear-gradient(45deg,transparent 50%,var(--dim) 50%),linear-gradient(135deg,var(--dim) 50%,transparent 50%);
  background-position:calc(100% - 19px) 55%,calc(100% - 14px) 55%;background-size:5px 5px;background-repeat:no-repeat}
.field label{position:absolute;left:14px;top:14px;font-size:13px;color:var(--muted);pointer-events:none;transition:all .2s var(--ease)}
.field input:focus + label,.field input:not(:placeholder-shown) + label,
.field textarea:focus + label,.field textarea:not(:placeholder-shown) + label,
.field select:focus + label,.field select.hasval + label{top:6px;font-size:9.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--accent-text)}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-soft)}
.field .field-line{position:absolute;left:14px;right:14px;bottom:0;height:2px;background:var(--accent);transform:scaleX(0);transform-origin:left;transition:transform .4s var(--ease)}
.field input:focus ~ .field-line,.field select:focus ~ .field-line,.field textarea:focus ~ .field-line{transform:scaleX(1)}
.desk-main{min-width:0}
.desk-state{border:1px dashed var(--line2);border-radius:var(--r-l);min-height:420px;display:grid;place-content:center;text-align:center;padding:34px;gap:12px;background:var(--surface)}
.desk-state .big{font:600 20px/1.3 var(--disp)}
.desk-state .sm{color:var(--muted);font-size:14px;max-width:40ch;margin:0 auto}
.sheets{display:flex;gap:10px;justify-content:center;margin-bottom:6px}
.sheets i{width:34px;height:44px;border-radius:6px;border:1px solid var(--line2);background:var(--surface2);position:relative}
.sheets i::after{content:"DIFF";position:absolute;inset:auto 0 5px;text-align:center;font:600 6px/1 var(--mono);color:var(--dim)}
.load-steps{display:grid;gap:10px;text-align:left;max-width:380px;margin:0 auto}
.load-steps .ls{display:flex;gap:10px;align-items:center;font:500 12.5px/1.4 var(--mono);color:var(--dim)}
.load-steps .ls.on{color:var(--text)}
.load-steps .ls .b{width:22px;height:22px;border-radius:50%;border:1px solid var(--line2);display:grid;place-items:center;font-size:10px;flex-shrink:0}
.load-steps .ls.on .b{border-color:var(--accent);background:var(--accent);color:var(--on-accent)}
.meter{height:3px;border-radius:3px;background:var(--line);overflow:hidden;max-width:380px;margin:16px auto 0}
.meter i{display:block;height:100%;width:0;background:var(--signal-gradient);transition:width .45s var(--ease)}
/* results */
.res-top{display:flex;flex-wrap:wrap;gap:18px;align-items:center;padding:20px;border:1px solid var(--line);border-radius:var(--r-l) var(--r-l) 0 0;background:var(--surface)}
.ring{width:86px;height:86px;flex-shrink:0}
.ring svg{transform:rotate(-90deg)}
.ring .val{font:600 22px/1 var(--disp);fill:var(--text)}
.ring .lab{font:600 7px/1 var(--mono);fill:var(--dim);letter-spacing:.16em}
.ring .bgc{stroke:var(--line);fill:none}
.ring .fgc{stroke:var(--good);fill:none;stroke-linecap:round;transition:stroke-dashoffset .9s var(--ease),stroke .3s}
.res-head{flex:1;min-width:220px}
.res-head .k{font:600 10px/1 var(--mono);letter-spacing:.2em;color:var(--accent-text)}
.res-head h3{margin:6px 0 4px;font-size:19px}
.res-head p{margin:0;color:var(--muted);font-size:13px}
.res-tools{display:flex;flex-wrap:wrap;gap:8px}
.cnt{min-height:44px;display:inline-flex;align-items:center;gap:7px;padding:8px 14px;border-radius:999px;border:1px solid var(--line);
  background:var(--surface);cursor:pointer;font:600 11.5px/1 var(--mono);color:var(--muted);transition:all .2s}
.cnt.on{border-color:var(--accent-line);background:var(--accent-soft);color:var(--accent-text)}
.toolbar{display:flex;flex-wrap:wrap;gap:10px;padding:14px 20px;border:1px solid var(--line);border-top:0;background:var(--surface2)}
.toolbar input,.toolbar select{min-height:44px;padding:8px 13px;border-radius:var(--r-s);border:1px solid var(--line2);background:var(--surface);color:var(--text)}
.toolbar input{flex:1;min-width:170px}
.toolbar select{min-width:150px}
.findings{border:1px solid var(--line);border-top:0;border-radius:0 0 var(--r-l) var(--r-l);background:var(--surface);overflow:hidden}
.frow{border-bottom:1px solid var(--line)}
.frow:last-child{border-bottom:0}
.frow-head{display:flex;flex-wrap:wrap;gap:10px 14px;align-items:center;padding:14px 18px;width:100%;text-align:left;background:none;border:0;cursor:pointer}
.frow-head:hover{background:var(--surface2)}
.stpill{font:600 9.5px/1 var(--mono);letter-spacing:.1em;padding:5px 10px;border-radius:999px;flex-shrink:0}
.stpill.critical{color:var(--bad);border:1px solid var(--bad)}
.stpill.opportunity{color:var(--warn);border:1px solid var(--warn)}
.stpill.pass{color:var(--good);border:1px solid var(--good)}
.stpill.verified{color:var(--accent-text);border:1px solid var(--accent-line);background:var(--accent-soft)}
.frow-title{font-weight:600;font-size:14px;flex:1;min-width:180px}
.frow-tag{font:500 10.5px/1 var(--mono);color:var(--dim)}
.frow-chev{color:var(--dim);transition:transform .3s}
.frow.open .frow-chev{transform:rotate(90deg)}
.frow-body{display:none;padding:0 18px 18px}
.frow.open .frow-body{display:grid;gap:14px}
.vals{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.valbox{border:1px solid var(--line);border-radius:var(--r-s);padding:12px 14px;background:var(--bg2)}
.valbox .vl{font:600 9px/1 var(--mono);letter-spacing:.18em;color:var(--dim);margin-bottom:7px}
.valbox .vv{font:500 13px/1.5 var(--mono);color:var(--text);word-break:break-word}
.valbox input{width:100%;border:1px solid var(--accent-line);background:var(--surface);color:var(--text);border-radius:8px;padding:8px 10px;font:500 13px/1.4 var(--mono);min-height:40px}
.why{border-left:3px solid var(--accent-2);padding:10px 14px;background:var(--surface2);border-radius:0 var(--r-s) var(--r-s) 0;font-size:13px;color:var(--muted);display:grid;gap:6px}
.why b{color:var(--text);font-size:12px}
.frow-actions{display:flex;flex-wrap:wrap;gap:8px}
.mini{min-height:44px;padding:8px 14px;border-radius:999px;border:1px solid var(--line2);background:var(--surface);cursor:pointer;font-weight:600;font-size:12px;color:var(--muted);transition:all .2s;display:inline-flex;align-items:center;gap:6px}
.mini:hover{color:var(--text);border-color:var(--accent-line)}
.mini.done{color:var(--accent-text);border-color:var(--accent-line);background:var(--accent-soft)}
.jolley-card{margin:16px 20px 20px;padding:18px;border:1px solid var(--accent-line);border-radius:var(--r-m);background:var(--accent-soft)}
.jolley-card .jk{font:600 10px/1 var(--mono);letter-spacing:.2em;color:var(--accent-text)}
.jolley-card .jt{font:600 16px/1.35 var(--disp);margin:8px 0 6px}
.jolley-card p{margin:0 0 10px;color:var(--muted);font-size:13.5px}
.jolley-actions{display:flex;flex-wrap:wrap;gap:8px}
.jolley-actions span{font:600 11px/1 var(--mono);padding:7px 12px;border-radius:999px;border:1px solid var(--accent-line);color:var(--accent-text)}
.brief-srcs{display:flex;flex-wrap:wrap;gap:8px;margin:0 20px 20px}
.brief-srcs span{font:500 10.5px/1 var(--mono);color:var(--muted);border:1px solid var(--line);border-radius:999px;padding:6px 11px}
.previews{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin:0 20px 20px}
.pv{border:1px solid var(--line);border-radius:var(--r-m);padding:14px 16px;min-width:0}
.pv .pl{font:600 10px/1 var(--mono);letter-spacing:.18em;color:var(--dim);margin-bottom:9px}
.pv ul{margin:0;padding-left:16px;color:var(--muted);font-size:12.5px;display:grid;gap:5px}
.res-export{display:flex;flex-wrap:wrap;gap:10px;padding:0 20px 20px}

/* ============ AI STUDIO ============ */
.ai-featured{margin-bottom:22px;padding:22px;border:1px solid var(--accent-line);border-radius:var(--r-l);background:linear-gradient(140deg,var(--accent-soft),transparent 60%),var(--surface)}
.ai-featured .fk{font:600 10px/1 var(--mono);letter-spacing:.2em;color:var(--accent-text)}
.ai-featured h3{font-size:clamp(20px,2vw,26px);margin:8px 0 6px}
.ai-featured p{margin:0 0 12px;color:var(--muted);font-size:14px;max-width:70ch}
.ai-featured .btn{margin-top:12px}
.ai-plat{display:flex;flex-wrap:wrap;gap:8px;margin:6px 0 4px}
.ai-plat button{min-height:40px;padding:8px 14px;border-radius:999px;border:1px solid var(--line2);background:var(--surface);cursor:pointer;font-weight:600;font-size:12.5px;color:var(--muted);transition:all .2s}
.ai-plat button:hover{color:var(--text);border-color:var(--accent-line)}
.ai-plat button[aria-pressed="true"]{background:var(--accent);border-color:var(--accent);color:var(--on-accent)}
.ai-sub{display:flex;flex-wrap:wrap;gap:6px;margin:10px 0 2px;padding:10px;border:1px dashed var(--accent-line);border-radius:var(--r-m);background:var(--accent-soft)}
.ai-sub button{min-height:34px;padding:5px 12px;border-radius:999px;border:1px solid var(--accent-line);background:var(--surface);cursor:pointer;font:600 11px/1 var(--mono);color:var(--muted);transition:all .2s}
.ai-sub button:hover{color:var(--text)}
.ai-sub button[aria-pressed="true"]{background:var(--accent);color:var(--on-accent);border-color:var(--accent)}
.ai-sub .sl{font:600 9px/1 var(--mono);letter-spacing:.16em;color:var(--accent-text);align-self:center;margin-right:4px}
.ai-note{font:500 11.5px/1.6 var(--mono);color:var(--dim)}
.ai-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:26px}
.ai-card{padding:16px;display:flex;flex-direction:column;gap:9px;background:var(--surface);border:1px solid var(--line);border-radius:var(--r-m);cursor:pointer;text-align:left;transition:background .2s,border-color .2s,transform .2s;color:inherit;font:inherit}
.ai-card:hover{background:var(--surface2);border-color:var(--accent-line);transform:translateY(-2px)}
.ai-card.on{border-color:var(--accent);box-shadow:0 0 0 1px var(--accent-line)}
.ai-card h4{margin:0;font:600 14.5px/1.3 var(--disp);letter-spacing:-.01em}
.ai-card p{margin:0;color:var(--muted);font-size:12.5px;flex:1}
.ai-badges{display:flex;flex-wrap:wrap;gap:6px}
.ai-badges .b{font:600 9px/1 var(--mono);letter-spacing:.08em;padding:4px 8px;border-radius:999px;border:1px solid var(--line2);color:var(--dim)}
.ai-badges .b.free{color:var(--accent-text);border-color:var(--accent-line);background:var(--accent-soft)}
.ai-badges .b.acc{color:var(--accent-text);border-color:var(--accent-line)}
.ai-popular{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:16px}
.ai-popular .lb{font:600 10px/1 var(--mono);letter-spacing:.2em;color:var(--dim);margin-right:4px}
.ai-popular .chip{cursor:pointer;transition:border-color .2s,color .2s,transform .2s}
.ai-popular .chip:hover{border-color:var(--accent-line);color:var(--text);transform:translateY(-1px)}
.ai-out{display:grid;gap:14px;padding:20px;border:1px solid var(--line);border-top:0;border-radius:0 0 var(--r-l) var(--r-l);background:var(--surface)}
.ai-cluster{border:1px solid var(--line);border-radius:var(--r-m);padding:16px;background:var(--bg2)}
.ai-cluster h4{margin:0 0 4px;font:600 15px/1.3 var(--disp)}
.ai-cluster .meta{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px}
.ai-angles{margin:6px 0 0;padding-left:18px;color:var(--muted);font-size:13px;display:grid;gap:4px}
.ai-tlist{display:grid;gap:8px}
.ai-trow{border:1px solid var(--line);border-radius:var(--r-s);padding:12px 14px;background:var(--bg2);display:grid;gap:4px}
.ai-trow b{font-size:13.5px}
.ai-trow span{color:var(--muted);font-size:12.5px}
.ai-tablewrap{overflow-x:auto;border:1px solid var(--line);border-radius:var(--r-m)}
table.ai-table{width:100%;border-collapse:collapse;font-size:13px;min-width:520px}
.ai-table th{font:600 9.5px/1 var(--mono);letter-spacing:.14em;text-align:left;color:var(--dim);background:var(--surface2);padding:10px 12px;border-bottom:1px solid var(--line)}
.ai-table td{padding:10px 12px;border-bottom:1px solid var(--line);color:var(--muted);vertical-align:top}
.ai-table tr:last-child td{border-bottom:0}
.ai-table td.k{color:var(--text);font-weight:600}
.ai-code{margin:0;padding:14px;border-radius:var(--r-m);background:var(--bg2);border:1px solid var(--line2);font:500 12px/1.6 var(--mono);color:var(--text);overflow-x:auto;white-space:pre}
.gate-amount{margin:2px 0 14px;text-align:center}
.gate-amount .g{display:inline-block;font:600 40px/1 var(--disp);color:var(--accent-2);animation:gateFloat 2.8s ease-in-out infinite}
.gate-amount .gu{display:block;font:600 10px/1 var(--mono);letter-spacing:.2em;color:var(--dim);margin-top:8px}
@keyframes gateFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@media (max-width:1280px){.ai-grid{grid-template-columns:1fr 1fr}}
@media (max-width:680px){.ai-grid{grid-template-columns:1fr}.ai-plat button{flex:1 1 auto}}

/* ============ PRICING ============ */
.bill-toggle{display:inline-flex;gap:0;border:1px solid var(--line2);border-radius:999px;overflow:hidden;margin-bottom:26px}
.bill-toggle button{min-height:44px;padding:8px 20px;border:0;background:var(--surface);color:var(--muted);font-weight:600;font-size:13px;cursor:pointer}
.bill-toggle button.on{background:var(--accent);color:var(--on-accent)}
.price-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.price-card{padding:24px 22px;display:flex;flex-direction:column;gap:14px;background:var(--surface);position:relative}
.price-card.hot{border-color:var(--accent-line);box-shadow:0 0 0 1px var(--accent-line),var(--sh-1)}
.price-card .pop{position:absolute;top:-11px;left:22px;background:var(--accent);color:var(--on-accent);font:600 9.5px/1 var(--mono);letter-spacing:.12em;padding:6px 11px;border-radius:999px}
.price-card .pn{font:600 12px/1 var(--mono);letter-spacing:.14em;color:var(--dim);text-transform:uppercase}
.price-card .amount{font:600 40px/1 var(--disp);letter-spacing:-.03em}
.price-card .amount small{font:500 13px/1 var(--body);color:var(--dim);letter-spacing:0}
.price-card .per{font:500 11px/1 var(--mono);color:var(--dim)}
.price-card ul{margin:0;padding:0;list-style:none;display:grid;gap:8px;color:var(--muted);font-size:13px;flex:1}
.price-card ul li{padding-left:20px;position:relative}
.price-card ul li::before{content:"";position:absolute;left:0;top:7px;width:9px;height:9px;border-radius:50%;border:2px solid var(--accent-2)}
.price-card .btn{width:100%}
.ltd{margin-top:26px;padding:24px;border:1px solid var(--accent-line);border-radius:var(--r-l);background:var(--accent-soft)}
.ltd h3{margin:0 0 4px}
.ltd .sub{color:var(--muted);font-size:13.5px;margin:0 0 16px}
.ltd-tiers{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:16px}
.ltd-tier{padding:13px 12px;border:1px solid var(--line);border-radius:var(--r-m);background:var(--surface);text-align:center}
.ltd-tier .t{font:600 10px/1 var(--mono);letter-spacing:.14em;color:var(--accent-text)}
.ltd-tier .a{font:600 24px/1 var(--disp);margin-top:7px}
.ltd-tier .s{font:500 10.5px/1.4 var(--mono);color:var(--dim);margin-top:5px}
.ltd-note{font:500 12px/1.7 var(--mono);color:var(--muted)}
.ltd-note b{color:var(--text)}
.price-foot{margin-top:16px;font:500 11.5px/1.7 var(--mono);color:var(--dim)}

/* ============ FAQ ============ */
.faq{max-width:860px;margin:0 auto;display:grid;gap:10px}
.qa{border:1px solid var(--line);border-radius:var(--r-m);background:var(--surface);overflow:hidden}
.qa button{width:100%;display:flex;justify-content:space-between;align-items:center;gap:16px;min-height:44px;padding:16px 20px;
  background:none;border:0;cursor:pointer;text-align:left;font:600 15px/1.4 var(--body);color:var(--text)}
.qa .gx{font-size:20px;color:var(--accent-2);transition:transform .4s var(--ease);flex-shrink:0}
.qa.open .gx{transform:rotate(45deg)}
.qa .aa{max-height:0;overflow:hidden;transition:max-height .4s var(--ease)}
.qa .aa p{margin:0;padding:0 20px 18px;color:var(--muted);font-size:14px}

/* ============ CHANGELOG ============ */
.chg{max-width:920px;margin:0 auto;display:grid;gap:14px}
.rel{padding:22px;border:1px solid var(--line);border-radius:var(--r-l);background:var(--surface)}
.rel-top{display:flex;flex-wrap:wrap;gap:10px 14px;align-items:center;margin-bottom:10px}
.rel-ver{font:600 15px/1 var(--mono);color:var(--text)}
.rel-date{font:500 11px/1 var(--mono);color:var(--dim)}
.chan{font:600 9.5px/1 var(--mono);letter-spacing:.12em;padding:5px 10px;border-radius:999px}
.chan.stable{color:var(--good);border:1px solid var(--good)}
.chan.candidate{color:var(--warn);border:1px solid var(--warn)}
.rel h3{margin:0 0 6px;font-size:18px}
.rel ul{margin:8px 0 0;padding-left:18px;color:var(--muted);font-size:13.5px;display:grid;gap:6px}
.rel .ety{display:flex;gap:10px;align-items:baseline}
.rel .ety .ty{font:600 9px/1.6 var(--mono);letter-spacing:.1em;text-transform:uppercase;flex-shrink:0;padding:2px 8px;border-radius:6px;border:1px solid var(--line2);color:var(--dim)}
.ty.feature{color:var(--accent-text);border-color:var(--accent-line)}
.ty.fix{color:var(--bad)}
.ty.improvement{color:var(--info)}
.ty.release{color:var(--good)}
.prodline{margin-top:18px;padding:14px 18px;border:1px solid var(--line);border-radius:var(--r-m);background:var(--surface2);
  font:500 12px/1.8 var(--mono);color:var(--muted)}
.prodline b{color:var(--text)}
.chg-src{margin-top:14px;font:500 11.5px/1.7 var(--mono);color:var(--dim)}

/* ============ LOGIN (section + modal share classes) ============ */
.login-shell{display:grid;grid-template-columns:1fr 1fr;border:1px solid var(--line2);border-radius:var(--r-l);overflow:hidden;background:var(--surface)}
.login-visual{position:relative;min-height:420px;background:linear-gradient(160deg,var(--accent-soft),transparent 55%),var(--surface2);display:grid;place-items:center;overflow:hidden}
.login-visual canvas{position:absolute;inset:0;width:100%;height:100%}
.login-visual .lvcopy{position:relative;z-index:2;text-align:center;padding:26px}
.login-visual .lvcopy .k{font:600 10px/1 var(--mono);letter-spacing:.24em;color:var(--accent-text)}
.login-visual .lvcopy h3{color:var(--text);margin-top:10px}
.login-form{padding:clamp(24px,3vw,40px);display:flex;flex-direction:column;gap:16px;justify-content:center}
.login-note{font:500 11.5px/1.6 var(--mono);color:var(--warn);border:1px dashed var(--warn);border-radius:var(--r-s);padding:9px 12px}
.login-tabs{display:flex;gap:6px}
.login-tabs button{flex:1;min-height:44px;border:1px solid var(--line);background:var(--surface2);border-radius:var(--r-s);cursor:pointer;font-weight:600;font-size:13px;color:var(--muted)}
.login-tabs button.on{background:var(--accent);border-color:var(--accent);color:var(--on-accent)}
.auth-submit{min-height:48px;border-radius:999px;border:1px solid var(--accent);background:var(--accent);color:var(--on-accent);
  font-weight:700;cursor:pointer;position:relative;overflow:hidden;transition:transform .2s}
.auth-submit:hover{transform:translateY(-2px)}
.auth-submit::before{content:"";position:absolute;top:0;bottom:0;left:0;width:60%;transform:translateX(-120%) skewX(-18deg);
  background:linear-gradient(90deg,transparent,rgba(255,255,255,.3),transparent)}
.auth-submit:hover::before{transform:translateX(220%);transition:transform .6s var(--ease)}
.auth-submit.ok{background:var(--good);border-color:var(--good)}
.remember{display:flex;align-items:center;gap:10px;font-size:13px;color:var(--muted);cursor:pointer;min-height:44px}
.remember input{width:18px;height:18px;accent-color:var(--accent)}
.alt-auth{display:grid;gap:8px}
.alt-auth button{min-height:44px;border-radius:var(--r-s);border:1px solid var(--line2);background:var(--surface);cursor:pointer;font-weight:600;font-size:13px;color:var(--muted);transition:all .2s}
.alt-auth button:hover{border-color:var(--accent-line);color:var(--text)}

/* ============ MODALS (unified popup system) ============ */
.modal-open{overflow:hidden}
.overlay{position:fixed;inset:0;z-index:240;display:none;align-items:center;justify-content:center;padding:34px 18px;
  background:var(--scrim);backdrop-filter:blur(14px);opacity:0;transition:opacity .4s var(--ease);overflow-y:auto}
.overlay.open{display:flex;opacity:1}
.modal{position:relative;width:min(720px,100%);max-height:88vh;display:flex;flex-direction:column;background:var(--surface);
  border:1px solid var(--line2);border-radius:var(--r-l);box-shadow:var(--sh-2);animation:modalIn .6s var(--snap)}
.modal.wide{width:min(1080px,100%)}
@keyframes modalIn{from{opacity:0;transform:translateY(30px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
.m-head{display:flex;align-items:center;gap:14px;padding:20px 24px;border-bottom:1px solid var(--line);flex-shrink:0}
.m-head h3{margin:0;font-size:18px}
.m-head .k{font:600 10px/1 var(--mono);letter-spacing:.2em;color:var(--accent-text);display:block;margin-bottom:5px}
.m-close{margin-left:auto;width:44px;height:44px;border-radius:50%;border:1px solid var(--line2);background:var(--surface2);cursor:pointer;
  display:grid;place-items:center;font-size:15px;transition:all .3s;flex-shrink:0}
.m-close:hover{background:var(--accent);border-color:var(--accent);color:var(--on-accent);transform:rotate(90deg)}
.m-body{padding:24px;overflow-y:auto;min-height:0}
.m-foot{padding:16px 24px;border-top:1px solid var(--line);display:flex;flex-wrap:wrap;gap:10px;justify-content:flex-end;flex-shrink:0}
.modal .login-shell{border:0;border-radius:0}
/* article lightbox: scrollable, sticky close */
.overlay.lightbox{align-items:flex-start}
.overlay.lightbox .modal{width:min(860px,100%);margin:30px 0;max-height:none}
.lb-close{position:sticky;top:16px;float:right;margin:16px 16px 0 0;z-index:5}
.lb-drop::first-letter{font:600 54px/0.8 var(--disp);float:left;color:var(--accent-2);padding:6px 10px 0 0}
.pullquote{border-left:3px solid var(--accent-2);padding:12px 18px;margin:18px 0;font-style:italic;color:var(--muted);background:var(--surface2);border-radius:0 var(--r-s) var(--r-s) 0}
.lb-nav{display:flex;justify-content:space-between;gap:10px;padding:16px 24px;border-top:1px solid var(--line)}
/* bottom sheet ≤680px */
@media (max-width:680px){
  .overlay{padding:0;align-items:flex-end}
  .modal{width:100%;max-height:calc(100dvh - 44px);border-radius:var(--r-l) var(--r-l) 0 0;border-bottom:0}
  .overlay.lightbox .modal{margin:0;border-radius:var(--r-l) var(--r-l) 0 0}
}

/* toasts */
#toasts{position:fixed;bottom:18px;left:50%;transform:translateX(-50%);z-index:280;display:grid;gap:8px;width:min(540px,calc(100% - 20px))}
.toast{padding:12px 16px;border-radius:var(--r-m);border:1px solid var(--line2);background:var(--surface);box-shadow:var(--sh-1);
  font-size:13.5px;display:flex;gap:10px;align-items:center;animation:fadeUp .3s var(--ease)}
.toast.ok{border-color:var(--good)}
.toast.warn{border-color:var(--warn)}
.toast.bad{border-color:var(--bad)}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}

/* footer */
footer{border-top:1px solid var(--line);padding:44px 0 30px;background:var(--bg2)}
.foot-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:28px}
.foot-grid h3{font:600 10.5px/1 var(--mono);letter-spacing:.2em;text-transform:uppercase;color:var(--dim);margin:0 0 14px}
.foot-grid a{display:block;min-height:32px;color:var(--muted);text-decoration:none;font-size:13.5px;padding:5px 0}
.foot-grid a:hover{color:var(--text)}
.foot-link{display:block;width:100%;text-align:left;min-height:32px;padding:5px 0;background:none;border:0;cursor:pointer;color:var(--muted);font-size:13.5px}
.foot-link:hover{color:var(--text)}
.foot-tag{color:var(--muted);font-size:13.5px;max-width:34ch;margin:10px 0 0}
.foot-base{margin-top:34px;padding-top:18px;border-top:1px solid var(--line);display:flex;flex-wrap:wrap;gap:10px 22px;justify-content:space-between;
  font:500 11px/1.7 var(--mono);color:var(--dim)}

/* ============ RESPONSIVE: 1280 / 980 / 680 ============ */
@media (max-width:1280px){
  .hero-grid{grid-template-columns:1fr;gap:34px}
  .bay-wrap{min-height:470px}
  .product-grid,.price-grid{grid-template-columns:1fr 1fr}
  .desk{grid-template-columns:1fr}
  .desk-rail{position:static;grid-template-columns:1fr 1fr;display:grid}
  .method-grid{grid-template-columns:1fr}
}
@media (max-width:980px){
  .nav-links{display:none}
  .hamburger{display:inline-flex}
  .drawer.open{display:block}
  .drawer{display:none}
  .sec-head{grid-template-columns:1fr;align-items:start}
  .proof-grid{grid-template-columns:1fr}
  .step-cards{grid-template-columns:1fr}
  .desk-rail{grid-template-columns:1fr}
  .foot-grid{grid-template-columns:1fr 1fr}
  .login-shell{grid-template-columns:1fr}
  .login-visual{min-height:230px}
  .ltd-tiers{grid-template-columns:repeat(3,1fr)}
}
@media (max-width:680px){
  :root{--nav-h:64px}
  body{font-size:14.5px}
  .brand-kick{display:none}
  .hero-stats{grid-template-columns:1fr 1fr}
  .product-grid,.price-grid{grid-template-columns:1fr}
  .foot-grid{grid-template-columns:1fr}
  .source-card{width:138px;padding:11px 12px}
  .bay{height:400px}
  .bay-wrap{min-height:430px}
  .bay-core{width:158px;height:158px;margin:-79px 0 0 -79px}
  .bay-callout{white-space:normal;text-align:center;width:88%;font-size:9px}
  .bay-note{display:none}
  .crow{grid-template-columns:1fr;gap:6px;padding:13px 16px}
  .vals{grid-template-columns:1fr}
  .tool-tab{width:100%;justify-content:flex-start}
  .ltd-tiers{grid-template-columns:1fr 1fr}
  .previews{grid-template-columns:1fr}
  .hide-sm{display:none !important}
}

/* ============ REDUCED MOTION + MOTION OFF ============ */
@media (prefers-reduced-motion: reduce){
  *,*::before,*::after{animation-duration:.001ms !important;animation-iteration-count:1 !important;transition-duration:.05ms !important}
  html{scroll-behavior:auto}
  .bay-float,.source-card,.bay-scan,.bay-core{animation:none !important}
  .bay{transform:none !important}
  [data-reveal]{opacity:1;transform:none}
}
html[data-motion="off"] *,html[data-motion="off"] *::before,html[data-motion="off"] *::after{
  animation-duration:.001ms !important;animation-iteration-count:1 !important;transition-duration:.05ms !important}
html[data-motion="off"] .bay-float,html[data-motion="off"] .source-card,html[data-motion="off"] .bay-scan,html[data-motion="off"] .bay-core{animation:none !important}
html[data-motion="off"] .bay{transform:none !important}
html[data-motion="off"] [data-reveal]{opacity:1;transform:none}

/* ============ PRINT ============ */
@media print{
  #bgAuroraFallback,#bgGrid,#aurora,.nav,.drawer,#progress,#toasts,.overlay,.glance-ctl,.hero-cta,.bay,.bay-wrap,
  .res-export,.frow-actions,.bill-toggle,.skip{display:none !important}
  body{background:#fff;color:#000;font-size:12px}
  section{padding:18px 0;page-break-inside:avoid}
  [data-reveal]{opacity:1 !important;transform:none !important}
  .tick,.panel,.price-card,.frow,.qa,.rel{border-color:#bbb;box-shadow:none;background:#fff}
  a{color:#000;text-decoration:none}
  .frame{border-color:#bbb;box-shadow:none}
  h1,h2,h3{color:#000}
  .stat b,.price-card .amount{color:#000}
  .jolley-card{background:#fff;border-color:#777}
  .ltd{background:#fff}
}

/* Marketing navigation and AppSumo banners */
html{scroll-padding-top:var(--chrome-height,var(--nav-h))}
.site-chrome{position:sticky;top:0;z-index:200;background:var(--bg)}
.site-chrome .drawer{max-height:calc(100dvh - var(--chrome-height,var(--nav-h)));overflow:auto}
.appsumo-top,.appsumo-bottom{background:linear-gradient(115deg,#0f1230,#16254a 72%,#173437);color:#fff}
.appsumo-top{border-bottom:1px solid rgba(245,196,81,.3)}
.appsumo-bottom{border-top:1px solid rgba(245,196,81,.3)}
.appsumo-top[hidden]{display:none}
.appsumo-inner{display:flex;align-items:center;justify-content:center;gap:12px;padding:6px 14px;min-width:0;line-height:1.25;font-size:13px}
.appsumo-inner p{margin:0;flex:1;font-weight:600}
.appsumo-badge{color:#221a00;background:#f5c451;padding:4px 9px;border-radius:999px;white-space:nowrap;font-weight:800;font-size:11px}
.appsumo-link,.appsumo-dismiss{display:inline-flex;align-items:center;justify-content:center;min-height:44px}
.appsumo-link{gap:6px;color:#221a00;background:#f5c451;border-radius:10px;padding:0 12px;text-decoration:none;font-weight:700}
.appsumo-link:hover{text-decoration:underline;text-underline-offset:3px}
.appsumo-link:focus-visible,.appsumo-dismiss:focus-visible{outline:2px solid #fff;outline-offset:3px}
.appsumo-dismiss{flex:0 0 44px;background:transparent;border:0;color:#fff;font-size:22px;cursor:pointer}
.appsumo-bottom .appsumo-inner{justify-content:space-between}
.appsumo-bottom .appsumo-link{margin-left:auto}
@media(max-width:680px){.appsumo-top .appsumo-badge{display:none}.appsumo-inner{gap:8px;padding-inline:12px}.appsumo-link{text-align:center}}
@media(max-height:430px) and (orientation:landscape){.site-chrome{position:relative}html{scroll-padding-top:0}}

/* Connected workflows and site capacity selector */
.integration-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,235px),1fr));gap:14px}
.integration-card{border:1px solid var(--line);border-radius:var(--r-l);background:var(--surface);padding:22px;display:flex;flex-direction:column;gap:10px;min-width:0}
.integration-card h3,.integration-card p{margin:0}
.integration-card p{color:var(--muted)}
.integration-card .mono{color:var(--accent-text);font-size:12px}
.integration-card a{margin-top:auto;color:var(--accent-text);font-weight:700;text-underline-offset:3px}
.integration-card--jolley{border-top:3px solid var(--jolley)}


.pricing-launch{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:18px;padding:clamp(18px,4vw,32px);border:1px solid var(--line2);border-radius:var(--r-l);background:linear-gradient(115deg,var(--accent-soft),transparent 63%),var(--surface)}
.pricing-launch h3{margin:0 0 4px;font:700 clamp(22px,3vw,31px)/1.12 var(--disp)}
.pricing-launch p{margin:0;color:var(--muted)}
.pricing-launch .btn{gap:10px}
.pricing-table-billing{margin-bottom:26px}
.pricing-dialog{overflow:hidden}
.pricing-dialog::before{content:"";display:block;flex:0 0 3px;background:var(--signal-gradient)}
.pricing-dialog [hidden]{display:none!important}
.pricing-dialog .m-head h3{font:700 clamp(23px,3vw,30px)/1.15 var(--disp)}
.pricing-dialog .m-body{padding:0}
.pricing-dialog .m-foot{justify-content:space-between;padding:12px clamp(12px,3vw,24px);background:var(--surface)}
.pricing-dialog .m-foot .btn{min-height:44px}
#pricingNext,#quoteSubmit{margin-left:auto}
.pricing-steps{display:flex;gap:5px;margin:0;padding:8px clamp(12px,3vw,24px);list-style:none;border-bottom:1px solid var(--line);background:var(--bg2)}
.pricing-steps li{flex:1;display:flex;min-width:0;align-items:center;gap:7px;padding:4px 8px;color:var(--muted);font-size:12px;font-weight:700}
.pricing-steps li+li{border-left:1px solid var(--line)}
.pricing-steps [aria-current=step]{border-radius:var(--r-s);background:var(--accent-soft);color:var(--accent-text)}
.pricing-steps span{font:600 10px var(--mono);font-variant-numeric:tabular-nums}
.pricing-panel{padding:0;animation:pricingPanelIn .28s var(--ease) both}
@keyframes pricingPanelIn{from{opacity:0;transform:translateY(9px)}to{opacity:1;transform:none}}
.pricing-dialog .calculator-grid{grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr);gap:0;min-height:0}
.pricing-panel[data-pricing-panel=calculator] .calculator-controls{grid-column:2;grid-row:1}
.pricing-panel[data-pricing-panel=calculator] .pricing-rail{grid-column:1;grid-row:1}
.pricing-rail.login-visual{display:block;min-height:0;padding:clamp(16px,3vw,26px);border-right:1px solid var(--line);background:linear-gradient(150deg,var(--accent-soft),transparent 72%),var(--surface2)}
.pricing-rail>div{position:relative;z-index:1}
.pricing-rail canvas{opacity:.56;pointer-events:none}
.pricing-dialog .calculator-controls,.quote-form-panel,.quote-draft-panel{padding:clamp(16px,3vw,26px)}
.pricing-dialog .calculator-estimate,.pricing-dialog .calculator-jolley{background:var(--surface);box-shadow:var(--sh-1)}
.pricing-dialog .calculator-estimate strong{display:inline-block;font-variant-numeric:tabular-nums;letter-spacing:-.04em;margin-top:6px}
.pricing-dialog .calculator-estimate .calculator-warning{margin-top:10px}
.quote-form-panel h4,.quote-draft-panel h4,.quote-recap h4{margin:0 0 8px;font:700 clamp(20px,3vw,27px)/1.15 var(--disp)}
.quote-form-panel>p,.quote-draft-panel>p,.quote-recap p{margin:0 0 12px;color:var(--muted)}
.quote-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;border:0;padding:0;margin:0;min-width:0}
.quote-recap{border:1px solid var(--line);background:var(--surface);padding:16px;border-radius:var(--r-m)}
.quote-recap dl{margin:14px 0 0;display:grid;gap:10px}
.quote-recap dl>div{display:flex;justify-content:space-between;gap:8px;border-top:1px solid var(--line);padding-top:8px}
.quote-recap dt{color:var(--muted)}
.quote-recap dd{margin:0;text-align:right;font-weight:700}
.calculator-field textarea{color:var(--text);background:var(--surface2);border:1px solid var(--line2);border-radius:var(--r-s);padding:9px 11px;font:inherit;width:100%;min-width:0;resize:vertical}
.quote-draft-panel textarea{min-height:145px}
.quote-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
@media(max-width:760px){
  .pricing-dialog .calculator-grid{grid-template-columns:1fr}
  .pricing-rail.login-visual{border-right:0;border-bottom:1px solid var(--line)}
  .pricing-panel[data-pricing-panel=calculator] .calculator-controls{grid-column:1;grid-row:1}
  .pricing-panel[data-pricing-panel=calculator] .pricing-rail{grid-column:1;grid-row:2}
  .quote-form-panel{order:-1}
}
@media(max-width:430px){
  .pricing-launch .btn{width:100%}
  .quote-form-grid{grid-template-columns:1fr}
  .pricing-steps li{padding-inline:4px;gap:4px}
}
.calculator-grid{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:clamp(16px,3vw,30px)}
.calculator-controls{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;align-content:start}
.calculator-field{display:grid;gap:5px;align-content:start;min-width:0}
.calculator-field label{font-weight:700}
.calculator-field input,.calculator-field select,.site-picker button{color:var(--text);background:var(--surface2);border:1px solid var(--line2);border-radius:var(--r-s);min-height:44px;padding:6px 10px;font:inherit;width:100%;min-width:0}
.calculator-full{grid-column:1 / -1}
.site-picker{display:flex;flex-wrap:wrap;gap:8px}
.site-picker button{min-width:44px;width:auto;cursor:pointer}
.site-picker button[aria-pressed=true]{background:var(--accent);color:var(--on-accent);border-color:var(--accent)}
.calculator-controls .bill-toggle{justify-self:start;margin:0;max-width:100%}
.calculator-controls .bill-toggle button{padding-inline:clamp(10px,2vw,20px)}
.calculator-result{display:grid;grid-template-columns:minmax(0,1fr);align-content:start;gap:14px;min-width:0}
.calculator-estimate,.calculator-jolley{border-radius:var(--r-m);padding:16px;background:var(--bg2);border:1px solid var(--line)}
.calculator-estimate h4,.calculator-jolley h4,.calculator-result p{margin:0}
.calculator-estimate>p,.calculator-jolley>p{margin-top:5px;color:var(--muted)}
.calculator-estimate strong{font:700 clamp(26px,4vw,40px)/1.1 var(--disp);color:var(--text)}
.calculator-estimate .calculator-warning{color:var(--warn)}
.calculator-jolley{border-inline-start:3px solid var(--jolley)}
.calculator-jolley h4{color:var(--accent-text)}
.calculator-jolley a{display:inline-flex;align-items:center;min-height:44px;color:var(--accent-text);font-weight:700}
.calculator-jolley a[hidden]{display:none}
@media(max-width:760px){.calculator-grid{grid-template-columns:1fr}}
@media(max-width:420px){.calculator-controls{grid-template-columns:1fr}}
.price-card.fit{border-color:var(--accent-text);box-shadow:0 0 0 1px var(--accent-text),var(--sh-1)}
.price-card .pop[hidden]{display:none}
.site-capacity{color:var(--accent-text);font-weight:700}
.site-capacity[data-short=true]{color:var(--warn)}
/* Keep modal controls reachable at short and narrow viewports. */
.overlay{padding:clamp(6px,3vh,28px) clamp(6px,3vw,18px);overscroll-behavior:contain}
.modal{max-height:100%;min-width:0}
.m-body{overscroll-behavior:contain;overflow-wrap:anywhere}
.m-head,.m-body,.m-foot,.lb-nav{padding:clamp(8px,3vw,22px)}
.m-close{color:var(--text)}
.overlay.lightbox{align-items:center}
.overlay.lightbox .modal{margin:0;max-height:100%}
.lb-close{flex-shrink:0;align-self:flex-end;float:none;position:static}
@media(max-width:680px){.overlay{padding:0;align-items:flex-end}.overlay.lightbox{align-items:flex-end}.modal,.overlay.lightbox .modal{max-height:calc(100dvh - max(8px,env(safe-area-inset-top)));padding-bottom:env(safe-area-inset-bottom)}}
@media(max-height:450px){.overlay .m-head,.overlay .m-foot{padding-block:6px}.m-foot .btn{min-height:44px}.lb-close{margin-top:6px}}

</style>
</head>
<body>
<?php wp_body_open(); ?>
<a class="skip" href="#tools">Skip to the AI Studio</a>
<a class="skip" href="#ftr" style="left:auto;right:12px">Skip to footer</a>
<div id="bgAuroraFallback" aria-hidden="true"></div>
<div id="bgGrid" aria-hidden="true"></div>
<canvas id="aurora" aria-hidden="true"></canvas>
<div id="progress" aria-hidden="true"></div>

<!-- inline fallback for the version data (file:// has no fetch; live fetch is tried first) -->
<script type="application/json" id="versions-inline">{"badge": "v4.0", "releases": [{"version": "4.0", "channel": "stable", "date": "2026-12-05", "title": "The Insightistic V4 website", "highlights": ["Explore the workspace, try sample AI Studio tools, and compare subscription plans."], "entries": [{"type": "new", "text": "A pricing calculator recommends a plan based on sites, seats and reporting needs."}, {"type": "new", "text": "The developer guide explains API and MCP access."}]}]}</script>

<!-- AI Studio catalog — bundled fallback (live catalog fetch degrades to this; keep in sync with <?php echo esc_url( $insightistic_assets . 'v4-ai-tools.json' ); ?>) -->
<script type="application/json" id="ai-tools-inline">{
  "schema": 1,
  "generatedAt": "2026-12-04",
  "source": "Project-Docs/insightistic-v4-site/20-ai-tools-program.md §1 — AI Generator tools catalog (16)",
  "funnel": { "guestFreeRunsPerDay": 3, "freeAccountCredits": 1000, "creditNote": "Debit per run by tool weight; Ads Optimizers 5, brief 5, others 1–2." },
  "adapter": { "run": "window.INSIGHTISTIC_TOOLS_ENDPOINT — POST { tool, input }", "catalog": "GET /api/tools/ai/catalog on the same origin (optional; degrades to this file)" },
  "categories": [
    { "id": "topics", "label": "Topics & Content" },
    { "id": "meta", "label": "Meta & Schema" },
    { "id": "ads", "label": "Ads — META + Google" },
    { "id": "local", "label": "Local" },
    { "id": "woo", "label": "WooCommerce" }
  ],
  "tools": [
    { "id": "trendy-topic-finder", "name": "Trendy Topic Finder", "cat": "topics", "credits": 2, "out": "topics", "outcome": "Trending topic clusters with intent and seasonality — plus ten ready angles.", "platforms": ["Google", "Website Blog", "Webpage Content", "Social Content"], "socialSub": true },
    { "id": "title-optimizer", "name": "AI Title Optimizer", "cat": "topics", "credits": 1, "out": "titles", "outcome": "Ten CTR-focused title options — each with a one-line reason it works.", "platforms": ["Google", "Blog", "Webpage", "Social", "META"], "socialSub": true },
    { "id": "meta-ads-optimizer", "name": "Meta Ads Optimizer", "cat": "ads", "credits": 5, "out": "adsMeta", "outcome": "Three primary texts, five headlines and descriptions for Meta, with compliance notes.", "platforms": ["META (Facebook/Instagram)"] },
    { "id": "google-ads-optimizer", "name": "Google Ads Optimizer", "cat": "ads", "credits": 5, "out": "adsGoogle", "outcome": "A complete responsive search ad: 15 headlines (30 char) and 4 descriptions (90 char).", "platforms": ["Google Ads"] },
    { "id": "meta-description", "name": "AI Meta Description", "cat": "meta", "credits": 1, "out": "metaDesc", "outcome": "Five length-safe meta descriptions with your keyword woven in.", "platforms": ["Google", "Webpage"] },
    { "id": "blog-title-generator", "name": "AI Blog Title Generator", "cat": "topics", "credits": 1, "out": "titles", "outcome": "Ten SEO-aware blog titles in mixed formats — listicle, how-to, comparison.", "platforms": ["Blog"] },
    { "id": "schema-builder", "name": "AI Schema Builder", "cat": "meta", "credits": 2, "out": "jsonld", "outcome": "A validated JSON-LD schema block from a short brief.", "platforms": ["Website (any)"] },
    { "id": "faq-generator", "name": "AI FAQ Generator", "cat": "meta", "credits": 2, "out": "faq", "outcome": "Answer-engine-ready FAQs with direct, quotable answers (AEO).", "platforms": ["Website", "Webpage"] },
    { "id": "product-description", "name": "AI Product Description", "cat": "woo", "credits": 2, "out": "product", "outcome": "WooCommerce product copy: short body, scan bullets and SEO meta.", "platforms": ["Webpage", "WooCommerce"] },
    { "id": "social-caption", "name": "AI Social Caption", "cat": "topics", "credits": 1, "out": "captions", "outcome": "Platform-native captions with hooks and hashtags, tone-matched.", "platforms": ["Facebook", "Instagram", "LinkedIn", "X", "Threads", "YouTube", "Pinterest"], "socialSub": true },
    { "id": "email-subject", "name": "AI Email Subject", "cat": "topics", "credits": 1, "out": "subjects", "outcome": "Ten open-optimized subject lines with preview text.", "platforms": ["Email"] },
    { "id": "local-post-generator", "name": "AI Local Post Generator", "cat": "local", "credits": 2, "out": "gbp", "outcome": "Google Business Profile posts and offer framing, ready to schedule.", "platforms": ["Google (Business Profile)"] },
    { "id": "keyword-cluster", "name": "AI Keyword Cluster Builder", "cat": "topics", "credits": 2, "out": "clusters", "outcome": "Semantic keyword clusters mapped to the pages that should rank.", "platforms": ["Google", "Website"] },
    { "id": "content-brief", "name": "AI Content Brief Generator", "cat": "topics", "credits": 5, "out": "brief", "outcome": "A full content brief: H-map, entities, internal links and a length target.", "platforms": ["Website Blog", "Webpage"] },
    { "id": "audience-angles", "name": "AI Audience Angles (META)", "cat": "ads", "credits": 5, "out": "angles", "outcome": "Audience angle ideation for Meta targeting — a hook per segment.", "platforms": ["META (Facebook/Instagram)"] },
    { "id": "review-response", "name": "AI Review Response Generator", "cat": "local", "credits": 1, "out": "replies", "outcome": "On-brand Google review replies for positive, mixed and critical reviews.", "platforms": ["Google (Business Profile)"] }
  ]
}</script>

<!-- ============ NAV ============ -->
<div class="site-chrome">
<div class="appsumo-top" id="appsumoTop" role="region" aria-label="AppSumo lifetime deal">
  <div class="wrap appsumo-inner">
    <span class="appsumo-badge">Lifetime deal</span>
    <p><span id="appsumoHeadline">Explore current Insightistic lifetime offers on AppSumo.</span></p>
    <a class="appsumo-link" href="https://appsumo.com/pl/insightistic-ai-business-intelligence-w/" rel="sponsored noopener">Get the Lifetime Deal <span aria-hidden="true">→</span></a>
    <button class="appsumo-dismiss" id="appsumoDismiss" type="button" aria-label="Dismiss the AppSumo announcement">×</button>
  </div>
</div>
<header class="nav" id="nav">
  <div class="nav-in">
    <a class="brand" href="#top" aria-label="Insightistic home">
      <span class="brand-mark"><img src="<?php echo esc_url( $insightistic_assets . 'insightistic-icon.png' ); ?>" width="34" height="34" alt=""></span>
      <span><span class="brand-name">Insightistic</span><span class="brand-kick">AI Business Manager</span></span>
    </a>
    <nav class="nav-links" aria-label="Primary">
      <a href="#features">Features</a>
      <a href="#premium">Integrations</a>
      <a href="#showcase">Workspace</a>
      <a href="#tools">Free tools</a>
      <a href="#pricing">Pricing</a>
      <a href="#changelog">Changelog</a>
      <div class="wn">
        <button class="badge-ver" id="btnWhatsNew" aria-haspopup="true" aria-expanded="false" aria-controls="wnPanel" title="What's new">
          <span class="lv" aria-hidden="true"></span><span id="badgeVer">v4.0</span>
        </button>
        <div class="wn-panel" id="wnPanel" role="menu" aria-label="What's new">
          <div id="wnList"></div>
          <a class="wn-foot" href="#changelog">Full changelog →</a>
        </div>
      </div>
    </nav>
    <div class="nav-right">
      <button class="icon-btn" id="btnTheme" aria-label="Toggle dark or light theme" title="Dark ⇄ Light">
        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" aria-hidden="true"><path d="M13.5 10.2A6 6 0 0 1 6.8 3.5 6 6 0 1 0 13.5 10.2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
      </button>
      <div class="wn">
        <button class="icon-btn hide-sm" id="btnThemeMenu" aria-haspopup="true" aria-expanded="false" aria-controls="themeMenu" aria-label="Theme menu" title="Theme: Paper · Ink" style="font:600 10px/1 var(--mono);letter-spacing:.06em">
          <span id="themeName">PAPER</span>
        </button>
        <div class="wn-panel" id="themeMenu" role="menu" aria-label="Choose theme">
          <button class="wn-item" role="menuitemradio" data-set-theme="ink" aria-checked="false" style="width:100%;text-align:left;border:0;background:none;cursor:pointer"><span class="t">Ink <span class="d" style="display:inline">— dark</span></span></button>
          <button class="wn-item" role="menuitemradio" data-set-theme="paper" aria-checked="true" style="width:100%;text-align:left;border:0;background:none;cursor:pointer"><span class="t">Paper <span class="d" style="display:inline">— light (default)</span></span></button>
        </div>
      </div>
      <button class="icon-btn" id="btnMotion" aria-label="Toggle motion" aria-pressed="true" title="Motion on/off">
        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" aria-hidden="true"><path d="M2 8.5h4l2-5 3 10 2-5h2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
      <button class="btn acc hide-sm" id="btnLoginNav" data-open="mLogin" style="min-height:44px">Sign in</button>
      <button class="icon-btn hamburger" id="btnDrawer" aria-label="Open menu" aria-expanded="false" aria-controls="drawer">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M2 4.5h14M2 9h14M2 13.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </button>
    </div>
  </div>
</header>
<div class="drawer" id="drawer">
  <a href="#features">Features</a>
  <a href="#showcase">Workspace tour</a>
  <a href="#premium">Integrations</a>
  <a href="#tools">Free tools</a>
  <a href="#pricing">Pricing</a>
  <a href="#changelog">Changelog</a>
  <a href="#login" data-open="mLogin">Sign in</a>
</div>
</div>

<main id="top">
  <!-- ============ HERO ============ -->
  <section class="hero" aria-labelledby="heroH1">
    <div class="wrap">
      <div class="hero-grid">
        <div>
          <div class="console" aria-label="Live desk status (sample)">
            <span class="pill"><span class="dot" aria-hidden="true"></span> JOLLEY ONLINE</span>
            <span class="pill">FREE RUNS <span id="runsConsole">3 / 3</span></span>
            <span class="pill">DEMO DATA · SAMPLE SIGNALS</span>
            <span class="pill">SOURCES 6</span>
          </div>
          <p class="kicker">Evidence-first AI · Built for operators</p>
          <h1 id="heroH1">Your business, <em class="acc">reconciled.</em></h1>
          <p class="lead">Connect search, site health, store, and AI answers. Agent JOLLEY shows what changed, the evidence behind it, and the next move — before you approve it.</p>
          <div class="hero-cta">
            <a class="btn acc" href="#tools">Try the AI Studio ↓</a>
            <a class="btn" href="#showcase">See the live workspace</a>
            <button class="btn ghost" data-open="mHelp">How it works</button>
          </div>
          <div class="ai-popular" aria-label="Most popular AI Studio tools">
            <span class="lb">MOST POPULAR</span>
            <button class="chip acc" type="button" data-ai-go="trendy-topic-finder">Trendy Topic Finder</button>
            <button class="chip acc" type="button" data-ai-go="title-optimizer">AI Title Optimizer</button>
            <button class="chip acc" type="button" data-ai-go="meta-ads-optimizer">Meta Ads Optimizer</button>
            <button class="chip acc" type="button" data-ai-go="content-brief">Content Brief</button>
          </div>
          <div class="hero-points" aria-label="Trust points">
            <span class="chip">No card</span><span class="chip">No black-box score</span><span class="chip">Approval before action</span>
          </div>
          <div class="hero-stats">
            <div class="stat"><b><span data-count="16">16</span></b><span>AI studio tools, free to try</span></div>
            <div class="stat"><b><span data-count="6">6</span></b><span>sources in one workspace</span></div>
            <div class="stat"><b><span data-count="3">3</span></b><span>free runs, no account</span></div>
            <div class="stat"><b><span data-count="0">0</span></b><span>guesswork</span></div>
          </div>
          <div class="src-strip">
            <span class="lb">CONNECTED SOURCES</span>
            <div class="row"><span>WordPress</span><span>WooCommerce</span><span>GA4</span><span>Search Console</span><span>PageSpeed</span><span>Cloudflare</span><span>Bing</span></div>
          </div>
        </div>
        <div class="bay-wrap" id="bayWrap" aria-label="Illustrative signal bay (sample data)">
          <div class="bay" id="bay">
            <svg class="bay-lines" viewBox="0 0 560 480" aria-hidden="true">
              <line x1="110" y1="86" x2="280" y2="240"/>
              <line x1="470" y1="130" x2="280" y2="240"/>
              <line x1="120" y1="392" x2="280" y2="240"/>
              <line x1="452" y1="430" x2="280" y2="240"/>
            </svg>
            <div class="bay-float">
              <div class="bay-core">
                <span class="ck">Agent JOLLEY</span>
                <span class="cn">Reconcile</span>
                <span class="cv">Evidence attached</span>
              </div>
              <div class="source-card sc-1"><span class="sc-k"><i></i>SEARCH CONSOLE</span><span class="sc-v">Clicks −18%</span><span class="sc-s">7 landing pages involved</span></div>
              <div class="source-card sc-2"><span class="sc-k"><i></i>SITE HEALTH</span><span class="sc-v">LCP 3.1 s</span><span class="sc-s">Product template</span></div>
              <div class="source-card sc-3"><span class="sc-k"><i></i>AI ANSWERS</span><span class="sc-v">Not cited</span><span class="sc-s">2 competitors cited instead</span></div>
              <div class="source-card sc-4"><span class="sc-k"><i></i>WOOCOMMERCE</span><span class="sc-v">Orders +12%</span><span class="sc-s">Refunds 4.1% · on target</span></div>
              <div class="bay-callout">APPROVAL REQUIRED · NOTHING CHANGES WITHOUT YOU</div>
              <div class="bay-scan" aria-hidden="true"></div>
            </div>
          </div>
          <span class="bay-note">Sample signals shown for illustration — the live workspace shows your own connected data.</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ PROOF ============ -->
  <section id="proof" class="band" aria-labelledby="proofH2">
    <div class="wrap">
      <div class="sec-head">
        <div><p class="sec-tag">[ 01 ] PROOF OF METHOD</p><h2 id="proofH2">Built for people who have to <em class="acc">defend the decision.</em></h2></div>
        <p>Evidence-first is not a slogan. It is the review trail: every brief cites the source it read, every recommendation waits for your approval, and every failure degrades politely instead of throwing a red box at you.</p>
      </div>
      <div class="proof-grid">
        <div>
          <div class="founder-note">“Analytics tools tell you what happened. Reconciliation tells you what it means for the target, where the gap is, and what to do first — with the receipts attached. That is the product I wanted for my own agencies, so I built it.”<br><span class="mono" style="font-size:11px;color:var(--muted)">— Shuvo Sarker, founder, Insightistic</span></div>
        </div>
        <div class="proof-tiles">
          <div class="ptile tick"><b>Every number gets a source</b><span>Briefs and insights cite the connected source they read — Search Console, GA4, WooCommerce and more.</span></div>
          <div class="ptile tick"><b>Approval before action</b><span>Agent JOLLEY drafts, then waits. Nothing changes on your site without your explicit approval.</span></div>
          <div class="ptile tick"><b>No red-box model errors</b><span>When an AI provider hiccups, JOLLEY retries silently and offers a calm Try again — never a raw error.</span></div>
          <div class="ptile tick"><b>Your data stays yours</b><span>Provider costs are internal owner analytics and never render on tenant dashboards.</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ FEATURES ============ -->
  <section id="features" aria-labelledby="featH2">
    <div class="wrap">
      <div class="sec-head">
        <div><p class="sec-tag">[ 02 ] FEATURES</p><h2 id="featH2">One operating layer for the work behind <em class="acc">growth.</em></h2></div>
        <p>Real capabilities of the live product — each card maps to a working dashboard module, not a roadmap promise.</p>
      </div>
      <div class="product-grid">
        <div class="pcard tick" data-tool-link="audit" tabindex="0" role="button" aria-haspopup="dialog" aria-label="Site audit — an Insightistic app feature"><div class="ph"><span class="chip acc">In the app</span><span class="arrow" aria-hidden="true">→</span></div><h3>Site audit</h3><p>Crawl-driven issue list: LCP, schema, links, titles, alt text and canonicals — reconciled against best practice.</p></div>
        <div class="pcard tick" data-tool-link="keywords" tabindex="0" role="button" aria-haspopup="dialog" aria-label="Keyword finder — an Insightistic app feature"><div class="ph"><span class="chip acc">In the app</span><span class="arrow" aria-hidden="true">→</span></div><h3>Keyword finder</h3><p>Queries, pages and winnable opportunities surfaced from Search Console with Agent JOLLEY's read on them.</p></div>
        <div class="pcard tick" data-tool-link="local" tabindex="0" role="button" aria-haspopup="dialog" aria-label="Local ranking — an Insightistic app feature"><div class="ph"><span class="chip acc">In the app</span><span class="arrow" aria-hidden="true">→</span></div><h3>Local ranking</h3><p>Maps-side position tracking and Google Business Profile health for local visibility.</p></div>
        <div class="pcard tick" data-tool-link="ai" tabindex="0" role="button" aria-haspopup="dialog" aria-label="AI visibility — an Insightistic app feature"><div class="ph"><span class="chip acc">In the app</span><span class="arrow" aria-hidden="true">→</span></div><h3>AI visibility</h3><p>See when AI answer engines cite you — and when they cite your competitors instead.</p></div>
        <article class="pcard tick"><div class="ph"><span class="chip">All plans</span><span class="arrow" aria-hidden="true">→</span></div><h3>Search analytics</h3><p>Queries, pages, Search Performance and IndexNow submission in one connected view.</p></article>
        <article class="pcard tick"><div class="ph"><span class="chip">Growth and higher</span><span class="arrow" aria-hidden="true">→</span></div><h3>WooCommerce intelligence</h3><p>Revenue, orders, products and customers — with honest net revenue that subtracts refunds.</p></article>
        <article class="pcard tick"><div class="ph"><span class="chip">Workspace tools</span><span class="arrow" aria-hidden="true">→</span></div><h3>Automation studio</h3><p>Rule proposals you review and approve; the agent works, you decide.</p></article>
        <article class="pcard tick"><div class="ph"><span class="chip">Agency</span><span class="arrow" aria-hidden="true">→</span></div><h3>Client reporting</h3><p>Branded reports, white-label delivery and agency-grade workspaces.</p></article>
      </div>
    </div>
  </section>

  <!-- ============ SHOWCASE ============ -->
  <section id="showcase" class="band" aria-labelledby="showH2">
    <div class="wrap">
      <div class="sec-head">
        <div><p class="sec-tag">[ 03 ] THE WORKSPACE</p><h2 id="showH2">The live workspace, <em class="acc">not a mockup.</em></h2></div>
        <p>Walk through the Insightistic workspace, from search and site health to client reporting.</p>
      </div>
      <div class="glance" id="glance" aria-roledescription="guided tour" aria-label="Guided glance of the live workspace">
        <div class="frame">
          <div class="frame-bar"><span class="tl" aria-hidden="true"><i></i><i></i><i></i></span><span class="url" id="frameUrl">app.insightistic.com · Overview</span></div>
          <div class="frame-progress"><i id="frameBar"></i></div>
          <div class="frame-shot" id="glancePanel" role="tabpanel" aria-labelledby="glance-tab-0" tabindex="0"><img id="frameImg" src="<?php echo esc_url( $insightistic_assets . 'v4-overview.jpeg' ); ?>" alt="Overview dashboard of the live Insightistic app" width="1575" height="2289" fetchpriority="low" decoding="async" loading="lazy"></div>
          <div class="frame-caption">
            <span class="cap" id="frameCap"><b>Overview</b> — today's brief, KPI cards and what changed.</span>
            <div class="glance-ctl">
              <button class="mini" id="glPrev" aria-label="Previous screen">←</button>
              <div class="gdots" id="gDots" role="tablist" aria-label="Workspace screens" aria-orientation="horizontal"></div>
              <button class="mini" id="glNext" aria-label="Next screen">→</button>
              <button class="mini" id="glPlay" aria-label="Pause guided glance" aria-pressed="true">❚❚</button>
            </div>
          </div>
        </div>
        <p class="glance-note">Guided glance auto-advances · hover to pause · arrow keys step screens · motion can be switched off in the nav</p>
      </div>
    </div>
  </section>

  <!-- ============ METHOD ============ -->
  <section id="method" aria-labelledby="methodH2">
    <div class="wrap">
      <div class="sec-head">
        <div><p class="sec-tag">[ 04 ] METHOD</p><h2 id="methodH2">Reconciliation, <em class="acc">not another dashboard.</em></h2></div>
        <p>Dashboards pile charts on you. Reconciliation compares the target with what was actually found, attaches the evidence, and names the gap. Sample signals below illustrate the shape.</p>
      </div>
      <div class="method-grid">
        <div>
          <div class="compare" role="group" aria-label="Signal to evidence to gap comparison">
            <header><span>SIGNAL</span><span>EVIDENCE</span><span>GAP</span></header>
            <div class="crow"><span class="sig">Search Console</span><span class="ev">Clicks −18% · 7 pages</span><span class="gap gap-red"><b>INVESTIGATE</b></span></div>
            <div class="crow"><span class="sig">PageSpeed</span><span class="ev">LCP 3.1 s · +0.6 s WoW</span><span class="gap gap-amber"><b>WATCH</b></span></div>
            <div class="crow"><span class="sig">AI answers</span><span class="ev">Not cited · 2 competitors are</span><span class="gap gap-red"><b>GAP</b></span></div>
            <div class="crow"><span class="sig">WooCommerce</span><span class="ev">Orders +12% · refunds 4.1%</span><span class="gap gap-teal"><b>ON TARGET</b></span></div>
            <div class="crow"><span class="sig">Agent JOLLEY</span><span class="ev">Fix the product template first</span><span class="gap gap-acc"><b>APPROVAL</b></span></div>
          </div>
          <ul class="src-list" aria-label="Connected sources">
            <li>Search Console</li><li>GA4 traffic</li><li>WooCommerce store</li><li>Site crawler</li><li>PageSpeed</li><li>AI answer engines</li>
          </ul>
        </div>
        <div>
          <h3 style="font-size:20px">Every number gets a source. Every gap gets a next step.</h3>
          <p style="color:var(--muted)">The desk reads the signals you already own, reconciles target against found, and writes the brief in language a client or a boss can defend. You approve; only then does anything move.</p>
          <div class="step-cards">
            <div class="step tick"><span class="n">01 · OBSERVE</span><h3>Connect the signals you already own.</h3><p>WordPress, WooCommerce, GA4, Search Console, PageSpeed, Cloudflare.</p></div>
            <div class="step tick"><span class="n">02 · RECONCILE</span><h3>Compare target with found.</h3><p>Every gap is scored by impact and confidence, with the source attached.</p></div>
            <div class="step tick"><span class="n">03 · ACT</span><h3>Review the brief. Approve the move.</h3><p>JOLLEY drafts the fix. You approve it. Nothing runs without you.</p></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ AI STUDIO (replaces the free reconciliation desk) ============ -->
  <section id="tools" aria-labelledby="toolsH2">
    <div class="wrap">
      <div class="sec-head">
        <div><p class="sec-tag">[ 05 ] AI STUDIO</p><h2 id="toolsH2">Sixteen SEO AI tools. <em class="acc">Three free runs a day.</em></h2></div>
        <p>The AI Studio drafts the work: topics, titles, ads, schema, local posts and product copy — each result honest about being a draft. Your first three runs each day need no account; a free account starts you with 1,000 AI credits, debited by each tool’s per-run cost.</p>
      </div>
      <div class="ai-featured" data-reveal>
        <span class="fk">FIRST · MOST POPULAR</span>
        <h3>Trendy Topic Finder</h3>
        <p>Trending topic clusters with intent and seasonality — plus ten ready-to-write angles for wherever you publish.</p>
        <div class="ai-badges"><span class="b free">FREE</span><span class="b">TOPICS &amp; CONTENT</span><span class="b">2 CREDITS / RUN</span></div>
        <div class="ai-plat" role="group" aria-label="Platform for Trendy Topic Finder" id="aiFeatPlat">
          <button type="button" aria-pressed="true" data-plat="Google">Google</button>
          <button type="button" aria-pressed="false" data-plat="Website Blog">Website Blog</button>
          <button type="button" aria-pressed="false" data-plat="Webpage Content">Webpage Content</button>
          <button type="button" aria-pressed="false" data-plat="Social Content">Social Content</button>
        </div>
        <div class="ai-sub" id="aiFeatSub" hidden>
          <span class="sl">NETWORK</span>
          <button type="button" aria-pressed="true" data-net="Facebook">Facebook</button>
          <button type="button" aria-pressed="false" data-net="Instagram">Instagram</button>
          <button type="button" aria-pressed="false" data-net="LinkedIn">LinkedIn</button>
          <button type="button" aria-pressed="false" data-net="X">X</button>
          <button type="button" aria-pressed="false" data-net="Threads">Threads</button>
          <button type="button" aria-pressed="false" data-net="YouTube">YouTube</button>
          <button type="button" aria-pressed="false" data-net="Pinterest">Pinterest</button>
        </div>
        <p class="ai-note" id="aiFeatNote">Clusters optimized for Google search intent and query demand.</p>
        <div><button class="btn acc" type="button" id="aiFeatGo">Open Trendy Topic Finder ↓</button></div>
      </div>
      <div class="tool-tabs" role="tablist" aria-label="AI Studio categories" id="aiCatTabs">
        <button class="tool-tab" role="tab" aria-selected="true" data-cat="topics" id="aiTab-topics" aria-controls="aiCardGrid"><span class="kick">7 TOOLS</span> Topics &amp; Content</button>
        <button class="tool-tab" role="tab" aria-selected="false" data-cat="meta" id="aiTab-meta" aria-controls="aiCardGrid"><span class="kick">3 TOOLS</span> Meta &amp; Schema</button>
        <button class="tool-tab" role="tab" aria-selected="false" data-cat="ads" id="aiTab-ads" aria-controls="aiCardGrid"><span class="kick">3 TOOLS</span> Ads — META + Google</button>
        <button class="tool-tab" role="tab" aria-selected="false" data-cat="local" id="aiTab-local" aria-controls="aiCardGrid"><span class="kick">2 TOOLS</span> Local</button>
        <button class="tool-tab" role="tab" aria-selected="false" data-cat="woo" id="aiTab-woo" aria-controls="aiCardGrid"><span class="kick">1 TOOL</span> WooCommerce</button>
      </div>
      <div class="ai-grid" id="aiCardGrid" role="tabpanel" aria-label="AI tools in this category"></div>
      <div class="desk">
        <div class="desk-rail">
          <div class="panel">
            <h3 id="aiFormTitle">Trendy Topic Finder</h3>
            <div id="aiPlatSlot"><!-- platform selector rendered per tool --></div>
            <form id="aiForm" novalidate>
              <div id="aiFields"><!-- JS-rendered per tool --></div>
              <button class="btn acc" type="submit" id="btnAiRun" style="width:100%">Run the tool</button>
              <p class="run-meta" style="margin:10px 0 0">Ctrl/⌘ + Enter also runs · <button type="button" class="mini" id="btnAiFill" style="min-height:36px">Load a sample</button></p>
            </form>
          </div>
          <div class="panel">
            <h3>What you get</h3>
            <ul class="checks" id="aiGives"></ul>
          </div>
          <div class="panel run-card">
            <span class="demo-badge">Sample data · explore connected workflows in the Insightistic app</span>
            <div class="run-dots" id="aiRunDots" aria-hidden="true"><i></i><i></i><i></i></div>
            <span class="run-meta" id="aiRunsMeta">3 of 3 free runs left today · no account needed</span>
            <span class="run-meta">Free account: 1,000 AI credits, debited per run</span>
            <button class="mini" id="btnAiReset" style="align-self:flex-start">Reset demo state</button>
          </div>
        </div>
        <div class="desk-main" id="aiMain" role="tabpanel" aria-label="AI tool results" tabindex="0">
          <div class="desk-state" id="aiEmpty">
            <div class="sheets" aria-hidden="true"><i></i><i></i><i></i></div>
            <div class="big">Pick a tool. Give it a brief.</div>
            <p class="sm">Every tool renders its own output type — topic clusters, title sets, ad tables, JSON-LD, FAQs — as clearly-badged sample data until the API adapter is configured.</p>
          </div>
          <div class="desk-state" id="aiLoading" hidden>
            <div class="big">Drafting…</div>
            <div class="load-steps" id="aiLoadSteps"></div>
            <div class="meter"><i id="aiLoadMeter"></i></div>
          </div>
          <div id="aiResults" hidden></div>
        </div>
      </div>
    </div>
  </section>


  <section id="premium" class="band" aria-labelledby="premiumH2">
    <div class="wrap">
      <div class="sec-head">
        <div><h2 id="premiumH2">Connect Insightistic to the tools you already use.</h2></div>
        <p>Give an AI client scoped access to site evidence, build an integration against the REST API, or connect a supported data source in your workspace.</p>
      </div>
      <div class="integration-grid">
        <article class="integration-card integration-card--jolley">
          <span class="mono">MODEL CONTEXT PROTOCOL</span>
          <h3>Hosted MCP server</h3>
          <p>Connect a compatible MCP client with a site-scoped token. Use read access to inspect SEO evidence for the connected site. Owners and admins can revoke a token when access is no longer needed.</p>
          <a href="/developers/#mcp">Explore MCP and token scopes</a>
        </article>
        <article class="integration-card">
          <span class="mono">DEVELOPER API</span>
          <h3>REST API</h3>
          <p>Read the public version and plan catalog without a session. Workspace data uses authenticated access. The developer guide includes example requests and release status.</p>
          <a href="/developers/">Open the developer guide</a>
        </article>
        <article class="integration-card">
          <span class="mono">SOURCE CONNECTIONS</span>
          <h3>Search, commerce, and site health</h3>
          <p>Connect Google Search Console, GA4, and supported WordPress and WooCommerce data. Compare search, revenue, and performance evidence by site.</p>
          <a href="/integrations/">See supported integrations</a>
        </article>
        <article class="integration-card">
          <span class="mono">PLANNED</span>
          <h3>Outbound webhooks</h3>
          <p>Signed events for third-party destinations are planned. Workspace-managed outbound delivery and replay are pending release.</p>
          <a href="/developers/#webhooks">See webhook status</a>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ PRICING ============ -->
  <section id="pricing" class="band" aria-labelledby="priceH2">
    <div class="wrap">
      <div class="sec-head">
        <div><p class="sec-tag">[ 06 ] PRICING</p><h2 id="priceH2">Start free. Add capacity when it <em class="acc">pays for itself.</em></h2></div>
        <p>Compare monthly payments and annual totals. Annual billing costs the same as ten monthly payments.</p>
      </div>
      <div class="pricing-launch">
        <div><h3>Find your plan with JOLLEY</h3><p>Compare plan costs for your websites and team, then prepare a quote draft.</p></div>
        <button class="btn acc" type="button" data-open="mPricing" aria-haspopup="dialog">Open pricing calculator <span aria-hidden="true">↗</span></button>
      </div>
      <div class="bill-toggle pricing-table-billing" role="group" aria-label="Plan card billing period">
        <button type="button" class="on" data-billing-period="monthly" aria-pressed="true">Monthly</button>
        <button type="button" data-billing-period="annual" aria-pressed="false">Annual · 2 months free</button>
      </div>
      <div class="price-grid" id="priceGrid">
        <article class="price-card tick" data-m="29" data-y="290" data-sites="1" data-seats="1" data-plan="starter" data-features="">
          <span class="pop" data-site-fit hidden>JOLLEY’s pick</span>
          <span class="pn">Starter</span>
          <span class="site-capacity" data-capacity>Up to 1 site</span>
          <div><span class="amount">$<span class="amt">29</span></span><small class="price-unit"> /mo</small><div class="per" data-per>billed monthly</div></div>
          <ul><li>1 seat</li><li>Search analytics and AI insights</li><li>30 tracked keywords</li><li>10 client-ready reports per month</li></ul>
          <a class="btn" href="https://app.insightistic.com/register?plan=starter" rel="noopener">Start Starter</a>
        </article>
        <article class="price-card tick" data-m="69" data-y="690" data-sites="3" data-seats="3" data-plan="growth" data-features="woocommerce_analytics">
          <span class="pop" data-site-fit hidden>JOLLEY’s pick</span>
          <span class="pn">Growth</span>
          <span class="site-capacity" data-capacity>Up to 3 sites</span>
          <div><span class="amount">$<span class="amt">69</span></span><small class="price-unit"> /mo</small><div class="per" data-per>billed monthly</div></div>
          <ul><li>3 seats</li><li>WooCommerce analytics</li><li>100 tracked keywords</li><li>40 client-ready reports per month</li></ul>
          <a class="btn acc" href="https://app.insightistic.com/register?plan=growth" rel="noopener">Start Growth</a>
        </article>
        <article class="price-card tick" data-m="149" data-y="1490" data-sites="10" data-seats="10" data-plan="agency" data-features="woocommerce_analytics white_label_reports">
          <span class="pop" data-site-fit hidden>JOLLEY’s pick</span>
          <span class="pn">Agency</span>
          <span class="site-capacity" data-capacity>Up to 10 sites</span>
          <div><span class="amount">$<span class="amt">149</span></span><small class="price-unit"> /mo</small><div class="per" data-per>billed monthly</div></div>
          <ul><li>10 seats</li><li>White-label reports and dashboard</li><li>250 tracked keywords</li><li>150 client-ready reports per month</li></ul>
          <a class="btn" href="https://app.insightistic.com/register?plan=agency" rel="noopener">Start Agency</a>
        </article>
        <article class="price-card tick" data-m="299" data-y="2990" data-sites="30" data-seats="25" data-plan="agency_pro" data-features="woocommerce_analytics white_label_reports custom_domain">
          <span class="pop" data-site-fit hidden>JOLLEY’s pick</span>
          <span class="pn">Agency Pro</span>
          <span class="site-capacity" data-capacity>Up to 30 sites</span>
          <div><span class="amount">$<span class="amt">299</span></span><small class="price-unit"> /mo</small><div class="per" data-per>billed monthly</div></div>
          <ul><li>25 seats</li><li>Custom domain and white-label dashboard</li><li>600 tracked keywords</li><li>500 client-ready reports per month</li></ul>
          <a class="btn" href="https://app.insightistic.com/register?plan=agency_pro" rel="noopener">Start Agency Pro</a>
        </article>
      </div>
      <div class="ltd">
        <h3>Prefer one payment?</h3>
        <p class="sub">Compare the current lifetime tiers and terms on AppSumo. Review limits and eligibility on the listing.</p>
        <a class="btn" href="https://appsumo.com/pl/insightistic-ai-business-intelligence-w/" rel="sponsored noopener">Compare lifetime tiers</a>
      </div>
      <p class="price-foot">Estimates use published USD subscription prices and plan allowances. Taxes are calculated at checkout where applicable.</p>
    </div>
  </section>

  <!-- ============ FAQ ============ -->
  <section id="faq" aria-labelledby="faqH2">
    <div class="wrap">
      <div class="sec-head">
        <div><p class="sec-tag">[ 07 ] FAQ</p><h2 id="faqH2">Good questions make <em class="acc">better decisions.</em></h2></div>
        <p>Find help with sample runs, connected data and agency reporting.</p>
      </div>
      <div class="faq" id="faqList">
        <?php if ( function_exists( 'insightistic_home_faqs' ) ) : ?>
          <?php foreach ( insightistic_home_faqs() as $insightistic_faq ) : ?>
            <div class="qa"><button type="button" aria-expanded="false"><span><?php echo esc_html( $insightistic_faq['q'] ); ?></span><span class="gx" aria-hidden="true">+</span></button><div class="aa"><p><?php echo esc_html( $insightistic_faq['a'] ); ?></p></div></div>
          <?php endforeach; ?>
        <?php endif; ?>
        <div class="qa"><button aria-expanded="false"><span>01 — What exactly are the 3 free runs?</span><span class="gx" aria-hidden="true">+</span></button><div class="aa"><p>Each AI Studio tool consumes one run per generation, counted per browser and reset every day. The first three runs of the day are free with no account; when the third completes, the studio shows the account gate. A free account switches the counter to 1,000 AI credits, debited by each tool’s per-run cost (shown on every card). In this static build, runs render clearly-badged sample data; live runs connect to the Insightistic API when the endpoint adapter is configured.</p></div></div>
        <div class="qa"><button aria-expanded="false"><span>02 — Do I need to connect Google or WordPress to try it?</span><span class="gx" aria-hidden="true">+</span></button><div class="aa"><p>No. Demo runs work with nothing connected — the sample workspace stands in for your data, and every demo result is badged as sample data. Connected, real-time evidence starts in the app once you connect Search Console, GA4 or your WordPress site.</p></div></div>
        <div class="qa"><button aria-expanded="false"><span>03 — Does Agent JOLLEY change my site automatically?</span><span class="gx" aria-hidden="true">+</span></button><div class="aa"><p>No. JOLLEY can explain findings and draft next steps. In supported workflows, review the evidence and scope before approving an action.</p></div></div>
        <div class="qa"><button aria-expanded="false"><span>04 — Is this just another SEO dashboard?</span><span class="gx" aria-hidden="true">+</span></button><div class="aa"><p>It is a reconciliation layer, not a chart pile. Every signal is compared against a target, every gap gets a scored next step, and every answer carries its source. The method section above shows the exact shape of a reconciliation row.</p></div></div>
        <div class="qa"><button aria-expanded="false"><span>05 — How is my data handled?</span><span class="gx" aria-hidden="true">+</span></button><div class="aa"><p>Connected sources are read for analytics in your workspace. Read our <a href="/privacy-policy/">privacy policy</a> for details about handling personal information.</p></div></div>
        <div class="qa"><button aria-expanded="false"><span>06 — Can agencies white-label the reports?</span><span class="gx" aria-hidden="true">+</span></button><div class="aa"><p>White-label client reporting is included with Agency and Agency Pro subscriptions. Check the AppSumo listing for the features in each lifetime tier.</p></div></div>
      </div>
    </div>
  </section>

  <!-- ============ CHANGELOG ============ -->
  <section id="changelog" class="band" aria-labelledby="chgH2">
    <div class="wrap">
      <div class="sec-head">
        <div><p class="sec-tag">[ 08 ] CHANGELOG</p><h2 id="chgH2">What actually shipped, <em class="acc">dated and sourced.</em></h2></div>
        <p>See what’s changed on the website and check the current app release.</p>
      </div>
      <div class="chg" id="chgList" aria-live="polite"><p class="run-meta">Loading changelog…</p></div>
      <p class="prodline" id="prodLine"><a href="https://api.insightistic.com/api/version">Check the live app version</a></p>
    </div>
  </section>

  <section id="login" aria-labelledby="loginH2">
    <div class="wrap">
      <span id="access" class="vh" aria-hidden="true"></span>
      <div class="sec-head"><h2 id="loginH2">Sign in to your <em class="acc">workspace.</em></h2></div>
      <p class="login-note">Open the Insightistic app to sign in or create a Free Connected workspace.</p>
        <div class="hero-actions" style="display:flex;flex-wrap:wrap;gap:12px;margin-top:18px">
          <a class="btn acc" href="https://app.insightistic.com/login">Sign in</a>
          <a class="btn" href="https://app.insightistic.com/register">Create a free account</a>
        </div>
    </div>
  </section>

</main>

<!-- ============ FOOTER ============ -->
<footer id="ftr">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <a class="brand" href="#top" style="text-decoration:none">
          <span class="brand-mark"><img src="<?php echo esc_url( $insightistic_assets . 'insightistic-icon.png' ); ?>" width="34" height="34" alt=""></span>
          <span><span class="brand-name">Insightistic</span><span class="brand-kick">AI Business Manager</span></span>
        </a>
        <p class="foot-tag">Evidence-first AI business management. Connect the signals. Reconcile the gap. Approve the next move.</p>
        <a href="mailto:hello@insightistic.com">Business inquiries</a><a href="mailto:support@insightistic.com">Technical support</a><a href="mailto:hi@agentjolley.com?subject=15-minute%20consultation">Book a free 15-minute consultation</a>
      </div>
      <div><h3>Product</h3><a href="#tools">Free tools</a><a href="#features">Agent JOLLEY</a><a href="/features/">Product suite</a><a href="/pricing/">Pricing</a><a href="/seo-analytics/">SEO analytics</a><a href="/woocommerce-analytics/">WooCommerce analytics</a><a href="/performance-monitoring/">Site health</a><a href="/agency/">For agencies</a></div>
      <div><h3>Resources</h3><a href="#showcase">Workspace tour</a><a href="#changelog">Changelog</a><a href="#faq">FAQ</a><a href="/knowledgebase/">Knowledgebase</a><a href="/sitemap/">Sitemap</a><a href="/developers/">Developer guide</a><button class="foot-link" data-article="0" type="button">Desk notes: why reconciliation</button><button class="foot-link" data-article="1" type="button">Desk notes: how JOLLEY cites</button></div>
      <div><h3>Company</h3><a href="https://www.insightistic.com/privacy-policy/" rel="noopener">Privacy policy</a><a href="/refunds/">Refunds</a><a href="/terms/">Terms</a><a href="/about/">About Insightistic</a><a href="https://www.insightistic.com/contact/">Contact</a><a href="https://www.insightistic.com/blog/">Blog</a></div>
    </div>
    <div class="foot-base">
      <span>© 2026 Insightistic · Evidence-first. Claims second.</span>
      <span>Explore three daily AI Studio sample runs without an account</span>
    </div>
  </div>
</footer>
<aside class="appsumo-bottom" aria-label="AppSumo lifetime access">
  <div class="wrap appsumo-inner">
    <p>All your site data, one dashboard</p>
    <a class="appsumo-link" href="https://appsumo.com/pl/bH6aYvyymH/" rel="sponsored noopener">Lifetime Access <span aria-hidden="true">→</span></a>
  </div>
</aside>


<div class="overlay" id="mPricing" role="dialog" aria-modal="true" aria-labelledby="mPricingTitle">
  <div class="modal wide pricing-dialog">
    <header class="m-head">
      <div><span class="k">AGENT JOLLEY</span><h3 id="mPricingTitle">Build your plan</h3></div>
      <button class="m-close" type="button" data-close aria-label="Close pricing calculator">✕</button>
    </header>
    <ol class="pricing-steps" aria-label="Quote progress">
      <li data-pricing-step="calculator" aria-current="step"><span>01</span> Calculator</li>
      <li data-pricing-step="contact"><span>02</span> Details</li>
      <li data-pricing-step="draft"><span>03</span> Draft</li>
    </ol>
    <div class="m-body">
      <section class="pricing-panel" data-pricing-panel="calculator" aria-label="Pricing calculator">
        <div class="calculator-grid">
          <div class="calculator-controls">
            <div class="calculator-field">
              <label for="requiredSites">Websites you manage</label>
              <input type="number" id="requiredSites" min="1" step="1" value="1" inputmode="numeric">
              <div class="site-picker" role="group" aria-label="Website presets">
                <button type="button" data-site-preset="1" aria-label="1 website" aria-pressed="true">1</button>
                <button type="button" data-site-preset="3" aria-label="3 websites" aria-pressed="false">3</button>
                <button type="button" data-site-preset="10" aria-label="10 websites" aria-pressed="false">10</button>
                <button type="button" data-site-preset="25" aria-label="25 websites" aria-pressed="false">25</button>
              </div>
            </div>
            <div class="calculator-field">
              <label for="requiredSeats">Team seats</label>
              <input type="number" id="requiredSeats" min="1" step="1" value="1" inputmode="numeric">
            </div>
            <div class="calculator-field">
              <label for="businessNeed">Business requirement</label>
              <select id="businessNeed">
                <option value="">SEO and site analytics</option>
                <option value="woocommerce_analytics">WooCommerce analytics</option>
                <option value="white_label_reports">White-label client reports</option>
                <option value="custom_domain">Custom reporting domain</option>
              </select>
            </div>
            <div class="calculator-field">
              <label for="chosenPlan">Plan to price</label>
              <select id="chosenPlan"><option value="">JOLLEY’s recommendation</option></select>
            </div>
            <div class="bill-toggle calculator-full" role="group" aria-label="Billing period">
              <button id="billMonthly" type="button" data-billing-period="monthly" class="on" aria-pressed="true">Monthly</button>
              <button id="billYearly" type="button" data-billing-period="annual" aria-pressed="false">Annual · 2 months free</button>
            </div>
          </div>
          <div class="pricing-rail login-visual">
            <canvas data-constellation aria-hidden="true"></canvas>
            <div class="calculator-result" role="status" aria-atomic="true">
            <div class="calculator-estimate">
              <h4 id="estimatePlan" tabindex="-1">Starter subscription</h4>
              <strong id="estimateCharge">$29.00</strong>
              <p id="estimateSchedule">Billed monthly in USD · $348.00 over 12 months</p>
              <p class="calculator-warning" id="estimateWarning" hidden></p>
            </div>
            <div class="calculator-jolley">
              <h4 id="jolleyPlan">Agent JOLLEY recommends Starter</h4>
              <p id="jolleyReason">Starter is the lowest-priced subscription that covers 1 website and 1 team seat.</p>
            </div>
          </div>
          </div>
        </div>
      </section>

      <section class="pricing-panel" data-pricing-panel="contact" aria-labelledby="pricingContactTitle" hidden>
        <div class="calculator-grid">
          <aside class="pricing-rail login-visual">
            <canvas data-constellation aria-hidden="true"></canvas>
            <div class="quote-recap">
              <h4>Quote summary</h4>
              <p id="quoteRecommendation"></p>
              <dl>
                <div><dt>Websites</dt><dd id="quoteSites"></dd></div>
                <div><dt>Team seats</dt><dd id="quoteSeats"></dd></div>
                <div><dt>Requirement</dt><dd id="quoteNeed"></dd></div>
                <div><dt>Billing preference</dt><dd id="quoteBilling"></dd></div>
              </dl>
            </div>
          </aside>
          <div class="quote-form-panel">
            <h4 id="pricingContactTitle" tabindex="-1">Who is the quote for?</h4>
            <p>JOLLEY uses these details to prepare a draft you can review and share.</p>
            <form id="pricingQuoteForm" method="post">
              <fieldset id="quoteFields" class="quote-form-grid" disabled>
                <div class="calculator-field"><label for="quoteName">Your name</label><input id="quoteName" name="name" autocomplete="name" maxlength="100" required></div>
                <div class="calculator-field"><label for="quoteOrganization">Organization (optional)</label><input id="quoteOrganization" name="organization" autocomplete="organization" maxlength="100"></div>
                <div class="calculator-field calculator-full"><label for="quoteEmail">Reply email</label><input id="quoteEmail" name="email" type="email" autocomplete="email" maxlength="254" required></div>
                <div class="calculator-field calculator-full"><label for="quoteNotes">Anything else we should know? (optional)</label><textarea id="quoteNotes" name="notes" rows="3" maxlength="600"></textarea></div>
              </fieldset>
            </form>
          </div>
        </div>
      </section>
      <section class="pricing-panel quote-draft-panel" data-pricing-panel="draft" aria-labelledby="pricingDraftTitle" hidden>
        <h4 id="pricingDraftTitle" tabindex="-1">Review your quote draft</h4>
        <p>Share the draft when you’re ready. Custom pricing is confirmed by Insightistic after review.</p>
        <div class="calculator-field"><label for="pricingDraft">JOLLEY quote draft</label><textarea id="pricingDraft" rows="8" readonly></textarea></div>
        <div class="quote-actions">
          <a class="btn acc" id="quoteMail">Open in email app <span aria-hidden="true">↗</span></a>
          <button class="btn" type="button" id="quoteCopy">Copy draft</button>
          <a class="btn" id="quoteDownload" download="insightistic-quote-draft.txt">Download draft</a>
        </div>
        <p id="quoteCopyStatus" role="status"></p>
      </section>

    </div>
    <footer class="m-foot">
      <button class="btn" id="pricingBack" type="button" hidden>← Back</button>
      <button class="btn acc" id="pricingNext" type="button">Prepare quote <span aria-hidden="true">→</span></button>
      <button class="btn acc" id="quoteSubmit" type="submit" form="pricingQuoteForm" hidden>Generate draft <span aria-hidden="true">→</span></button>
    </footer>
  </div>
</div>

<div class="overlay" id="mLogin" role="dialog" aria-modal="true" aria-labelledby="mLoginTitle">
  <div class="modal wide">
    <button class="m-close" type="button" data-close aria-label="Close sign in">✕</button>
    <div class="login-shell">
      <div class="login-visual">
        <canvas class="constellation" data-constellation aria-hidden="true"></canvas>
        <div class="lvcopy"><span class="k">AGENT JOLLEY</span><h3>Your signals, reconciled.</h3></div>
      </div>
      <div class="login-form"><h3 id="mLoginTitle">Sign in</h3><p class="login-note">Open the Insightistic app to sign in or create a Free Connected workspace.</p>
        <div class="hero-actions" style="display:flex;flex-wrap:wrap;gap:12px;margin-top:18px">
          <a class="btn acc" href="https://app.insightistic.com/login">Sign in</a>
          <a class="btn" href="https://app.insightistic.com/register">Create a free account</a>
        </div></div>
    </div>
  </div>
</div>

<!-- ============ MODAL: TOOL DETAIL ============ -->
<div class="overlay" id="mTool" role="dialog" aria-modal="true" aria-labelledby="mToolTitle">
  <div class="modal">
    <div class="m-head"><div><span class="k" id="mToolKick">FREE TOOL</span><h3 id="mToolTitle">Tool detail</h3></div><button class="m-close" data-close aria-label="Close tool detail">✕</button></div>
    <div class="m-body" id="mToolBody"></div>
    <div class="m-foot"><button class="btn" data-close>Close</button><a class="btn acc" href="#tools" data-close id="mToolGo">Explore the AI Studio ↓</a></div>
  </div>
</div>

<!-- ============ MODAL: ARTICLE LIGHTBOX ============ -->
<div class="overlay lightbox" id="mArticle" role="dialog" aria-modal="true" aria-labelledby="mArticleTitle">
  <div class="modal">
    <button class="m-close lb-close" data-close aria-label="Close article">✕</button>
    <div class="m-body" id="mArticleBody"></div>
    <div class="lb-nav">
      <button class="btn" id="lbPrev">← Previous article</button>
      <button class="btn" id="lbNext">Next article →</button>
    </div>
  </div>
</div>

<div class="overlay" id="mContact" role="dialog" aria-modal="true" aria-labelledby="mContactTitle">
  <div class="modal">
    <div class="m-head"><h3 id="mContactTitle">Contact Insightistic</h3><button class="m-close" type="button" data-close aria-label="Close contact">✕</button></div>
    <div class="m-body">
      <p>Business and plan inquiries <a href="mailto:hello@insightistic.com">hello@insightistic.com</a></p>
      <p>Technical support and setup <a href="mailto:support@insightistic.com">support@insightistic.com</a></p>
      <p>Free 15-minute business consultation <a href="mailto:hi@agentjolley.com?subject=15-minute%20consultation">hi@agentjolley.com</a></p>
    </div>
    <div class="m-foot"><a class="btn acc" href="/contact/">Open contact page</a></div>
  </div>
</div>

<!-- ============ MODAL: HELP ============ -->
<div class="overlay" id="mHelp" role="dialog" aria-modal="true" aria-labelledby="mHelpTitle">
  <div class="modal wide">
    <div class="m-head"><div><span class="k">GUIDE</span><h3 id="mHelpTitle">How the AI Studio works</h3></div><button class="m-close" data-close aria-label="Close help">✕</button></div>
    <div class="m-body">
      <h3 style="font-size:16px">The studio loop</h3>
      <p style="color:var(--muted);font-size:14px">Pick an AI tool, give it a short brief, and read the draft. Every result is clearly badged as sample data until the API adapter is configured — nothing pretends to be live. Your first three runs each day are free; when the third completes, the studio asks for a free account, which starts you with 1,000 AI credits debited per run.</p>
      <h3 style="font-size:16px;margin-top:18px">Keyboard</h3>
      <ul class="checks"><li><span class="mono">Ctrl/⌘ + Enter</span> run the current tool</li><li><span class="mono">Esc</span> close the topmost popup or the menu</li><li><span class="mono">← / →</span> step the guided glance</li></ul>
      <h3 style="font-size:16px;margin-top:18px">Themes &amp; motion</h3>
      <p style="color:var(--muted);font-size:14px">Paper (light) is the default. Switch to Ink for a dark theme. The theme is applied before first paint and remembered. The pulse button in the nav switches all motion off — the same courtesy the site extends automatically when your OS asks for reduced motion.</p>
      <h3 style="font-size:16px;margin-top:18px">Tools adapter contract</h3>
      <p style="color:var(--muted);font-size:14px">Live runs plug in with one global. Define it before the page scripts run:</p>
      <pre class="mono" style="background:var(--surface2);border:1px solid var(--line);border-radius:10px;padding:12px 14px;font-size:12px;overflow-x:auto;color:var(--muted)">window.INSIGHTISTIC_TOOLS_ENDPOINT = "https://…/tools/run";
// POST { tool, input }  →  { result:{ type, headline, … } }
// Optional metadata: GET /api/tools/ai/catalog on the same origin.
// When unset, the AI Studio runs in Demo mode: clearly-badged sample data.</pre>
      <h3 style="font-size:16px;margin-top:18px">Demo controls</h3>
      <div style="display:flex;gap:10px;flex-wrap:wrap"><button class="btn" id="btnHelpReset">Reset the studio (demo state)</button><button class="btn" data-open="mContact">Contact support</button></div>
    </div>
  </div>
</div>

<!-- ============ MODAL: AI FUNNEL GATE ============ -->
<div class="overlay" id="mGate" role="dialog" aria-modal="true" aria-labelledby="mGateTitle">
  <div class="modal" style="width:min(540px,100%)">
    <div class="m-head"><div><span class="k" id="mGateKick">AI STUDIO · FREE RUNS USED</span><h3 id="mGateTitle">Create a free account — 1,000 AI credits</h3></div><button class="m-close" data-close aria-label="Close the account gate">✕</button></div>
    <div class="m-body">
      <p class="gate-amount" aria-hidden="true"><span class="g">1,000</span><span class="gu">AI CREDITS</span></p>
      <ul class="checks">
        <li>1,000 AI credits the moment your account is confirmed</li>
        <li>Credits work in the Insightistic dashboard and in the community tools</li>
        <li>Per-run cost is shown on every tool card before you spend</li>
        <li>Credits renew with your plan — no surprise metering</li>
      </ul>
      <p class="run-meta" id="mGateMeta" style="margin-top:12px">You have used today’s 3 free runs. Create a free account to keep going.</p>
      <p class="login-note" style="margin-top:12px">The Insightistic app handles account registration.</p>
    </div>
    <div class="m-foot"><button class="btn" data-close>Maybe later</button><a class="btn acc" href="https://app.insightistic.com/register" data-close id="mGateGo">Create a free account →</a></div>
  </div>
</div>

<div id="toasts" aria-live="polite"></div>

<script data-cfasync="false" bv-exclude="true">
/* ============================================================
   INSIGHTISTIC V4 — behaviors (vanilla, single IIFE)
   ============================================================ */
(function(){
'use strict';
var $=function(s,c){return (c||document).querySelector(s)};
var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
var reduced=function(){try{return matchMedia('(prefers-reduced-motion: reduce)').matches}catch(e){return false}};
var motionOff=function(){return document.documentElement.getAttribute('data-motion')==='off'};
var motionLive=function(){return !reduced() && !motionOff()};
var store={get:function(k){try{return localStorage.getItem(k)}catch(e){return null}},set:function(k,v){try{localStorage.setItem(k,v)}catch(e){}}};

/* ---------- toasts ---------- */
function toast(msg,kind){var t=document.createElement('div');t.className='toast '+(kind||'');t.textContent=msg;$('#toasts').appendChild(t);setTimeout(function(){t.style.opacity='0';t.style.transition='opacity .3s'},4200);setTimeout(function(){t.remove()},4600);}

/* ---------- theme system ---------- */
function setTheme(t,label){
  if(t!=='ink')t='paper';
  document.documentElement.setAttribute('data-theme',t);
  store.set('insightistic_v4_theme',t);
  var n=$('#themeName'); if(n)n.textContent=t.toUpperCase();
  $$('#themeMenu [data-set-theme]').forEach(function(b){b.setAttribute('aria-checked',String(b.getAttribute('data-set-theme')===t))});
  if(label)toast('Theme: '+label,'ok');
}
$('#btnTheme').addEventListener('click',function(){
  var cur=document.documentElement.getAttribute('data-theme');
  var next=(cur==='ink')?'paper':'ink';
  setTheme(next,next==='paper'?'Paper (light)':'Ink (dark)');
});
var themeMenu=$('#themeMenu'),btnThemeMenu=$('#btnThemeMenu');
btnThemeMenu.addEventListener('click',function(e){e.stopPropagation();var o=themeMenu.classList.toggle('open');btnThemeMenu.setAttribute('aria-expanded',String(o));});
$$('#themeMenu [data-set-theme]').forEach(function(b){b.addEventListener('click',function(){setTheme(b.getAttribute('data-set-theme'));themeMenu.classList.remove('open');btnThemeMenu.setAttribute('aria-expanded','false');});});
document.addEventListener('click',function(e){
  if(!themeMenu.contains(e.target)&&e.target!==btnThemeMenu){themeMenu.classList.remove('open');btnThemeMenu.setAttribute('aria-expanded','false');}
  if(!wnPanel.contains(e.target)&&e.target!==btnWhatsNew&&!btnWhatsNew.contains(e.target)){wnPanel.classList.remove('open');btnWhatsNew.setAttribute('aria-expanded','false');}
});
setTheme(document.documentElement.getAttribute('data-theme'));

/* ---------- subscription calculator ---------- */
var billingButtons=$$('[data-billing-period]');
var priceNumber=new Intl.NumberFormat('en-US');
var priceMoney=new Intl.NumberFormat('en-US',{style:'currency',currency:'USD'});
var siteInput=$('#requiredSites'),seatInput=$('#requiredSeats'),sitePresets=$$('[data-site-preset]');
var businessNeed=$('#businessNeed'),chosenPlan=$('#chosenPlan');
var estimatePlan=$('#estimatePlan'),estimateCharge=$('#estimateCharge'),estimateSchedule=$('#estimateSchedule');
var estimateWarning=$('#estimateWarning'),jolleyPlan=$('#jolleyPlan'),jolleyReason=$('#jolleyReason');
var yearlyBilling=false;
var publishedPlans=$$('#priceGrid .price-card').map(function(card){
  var plan={
    card:card, id:card.dataset.plan, name:$('.pn',card).textContent,
    monthly:Number(card.dataset.m), annual:Number(card.dataset.y),
    sites:Number(card.dataset.sites), seats:Number(card.dataset.seats),
    features:card.dataset.features.split(' ')
  };
  chosenPlan.add(new Option(plan.name,plan.id));
  return plan;
});

function setBillingPeriod(yearly){
  yearlyBilling=yearly;
  billingButtons.forEach(function(button){
    var active=(button.dataset.billingPeriod==='annual')===yearly;
    button.classList.toggle('on',active);
    button.setAttribute('aria-pressed',String(active));
  });
  publishedPlans.forEach(function(plan){
    $('.amt',plan.card).textContent=priceNumber.format(yearly ? plan.annual : plan.monthly);
    $('.price-unit',plan.card).textContent=yearly ? ' /yr' : ' /mo';
    $('[data-per]',plan.card).textContent=yearly ? 'billed annually' : 'billed monthly';
    $('.btn',plan.card).setAttribute('href','https://app.insightistic.com/register?plan='+encodeURIComponent(plan.id)+(yearly?'&interval=yearly':''));
  });
  updatePricing();
}

function counted(quantity,singular,plural){
  return priceNumber.format(quantity)+' '+(quantity===1 ? singular : plural);
}

function planGaps(plan,sites,seats,need,needLabel){
  var gaps=[];
  if(plan.sites<sites)gaps.push('supports up to '+counted(plan.sites,'website','websites'));
  if(plan.seats<seats)gaps.push('includes '+counted(plan.seats,'team seat','team seats'));
  if(need&&!plan.features.includes(need))gaps.push('excludes '+needLabel);
  return gaps;
}

function updatePricing(){
  var sites=siteInput.valueAsNumber,seats=seatInput.valueAsNumber,need=businessNeed.value;
  var siteValid=Number.isSafeInteger(sites)&&sites>0;
  var seatValid=Number.isSafeInteger(seats)&&seats>0;
  var valid=siteValid&&seatValid;
  var needLabel=businessNeed.selectedOptions[0].textContent;
  var fit=valid ? publishedPlans.find(function(plan){return planGaps(plan,sites,seats,need,needLabel).length===0;}) : null;
  var selected=publishedPlans.find(function(plan){return plan.id===chosenPlan.value;})||fit;
  siteInput.setAttribute('aria-invalid',String(!siteValid));
  seatInput.setAttribute('aria-invalid',String(!seatValid));
  sitePresets.forEach(function(preset){preset.setAttribute('aria-pressed',String(siteValid&&Number(preset.dataset.sitePreset)===sites));});
  publishedPlans.forEach(function(plan){
    var remaining=plan.sites-sites;
    var capacity=$('[data-capacity]',plan.card);
    plan.card.classList.toggle('fit',plan===fit);
    $('[data-site-fit]',plan.card).hidden=plan!==fit;
    capacity.dataset.short=String(siteValid&&remaining<0);
    capacity.textContent='Up to '+counted(plan.sites,'website','websites');
    if(siteValid&&remaining<0)capacity.textContent+=' · '+counted(-remaining,'website over limit','websites over limit');
  });

  quoteNext.disabled=!valid;
  quoteNext.dataset.custom=String(!fit);
  quoteNext.textContent=fit ? 'Prepare quote →' : 'Prepare custom quote →';
  estimateWarning.hidden=true;
  if(!valid){
    estimatePlan.textContent='Enter your requirements';
    estimateCharge.textContent='—';
    estimateSchedule.textContent='Use a whole number of at least 1 for websites and team seats.';
    jolleyPlan.textContent='Agent JOLLEY’s recommendation';
    jolleyReason.textContent='Enter valid website and team counts to find a subscription.';
    return;
  }

  var requested=counted(sites,'website','websites')+' and '+counted(seats,'team seat','team seats');
  if(fit){
    jolleyPlan.textContent='Agent JOLLEY recommends '+fit.name;
    var spare=fit.sites-sites;
    jolleyReason.textContent=fit.name+' is the lowest-priced subscription that covers '+requested+
      (need ? ' and includes '+needLabel : '')+'. '+(spare ? 'It leaves room for '+counted(spare,'more website','more websites')+'.' : 'Your website count uses the full site allowance.');
  }else{
    jolleyPlan.textContent='Agent JOLLEY recommends a custom quote';
    jolleyReason.textContent='Your requirements include '+requested+
      (need ? '. You selected '+needLabel : '')+'. The largest published plan includes '+counted(publishedPlans.at(-1).sites,'website','websites')+
      ' and '+counted(publishedPlans.at(-1).seats,'team seat','team seats')+'.';
  }

  if(!selected){
    estimatePlan.textContent='Custom quote';
    estimateCharge.textContent='—';
    estimateSchedule.textContent='Pricing is confirmed after your requirements are reviewed.';
    return;
  }

  estimatePlan.textContent=selected.name+' subscription';
  var formatted=priceMoney.format(yearlyBilling ? selected.annual : selected.monthly);
  if(estimateCharge.textContent!==formatted && motionLive() && estimateCharge.animate){
    estimateCharge.animate([{opacity:.48,transform:'translateY(5px)'},{opacity:1,transform:'none'}],{duration:220,easing:'ease-out'});
  }
  estimateCharge.textContent=formatted;
  estimateSchedule.textContent=yearlyBilling ?
    'Billed annually in USD · '+priceMoney.format(selected.annual/12)+'/month equivalent · '+priceMoney.format(selected.monthly*12-selected.annual)+' annual savings' :
    'Billed monthly in USD · '+priceMoney.format(selected.monthly*12)+' over 12 months';
  var gaps=planGaps(selected,sites,seats,need,needLabel);
  if(gaps.length){
    estimateWarning.textContent=selected.name+' '+gaps.join(', ') +'. Check the recommendation for a plan that fits.';
    estimateWarning.hidden=false;
  }
}

billingButtons.forEach(function(button){
  button.addEventListener('click',function(){setBillingPeriod(button.dataset.billingPeriod==='annual');});
});

var pricingDialog=$('#mPricing'),quoteNext=$('#pricingNext'),quoteBack=$('#pricingBack');
var quoteForm=$('#pricingQuoteForm'),quoteDraft=$('#pricingDraft'),quoteMail=$('#quoteMail'),quoteDownload=$('#quoteDownload');
var pricingStep='calculator';
var quoteFile;

function showPricingStep(step,focusHeading){
  pricingStep=step;
  $$('[data-pricing-panel]',pricingDialog).forEach(function(panel){panel.hidden=panel.dataset.pricingPanel!==step;});
  $$('[data-pricing-step]',pricingDialog).forEach(function(item){
    if(item.dataset.pricingStep===step)item.setAttribute('aria-current','step');
    else item.removeAttribute('aria-current');
  });
  quoteBack.hidden=step==='calculator';
  quoteBack.textContent=step==='draft' ? '← Edit details' : '← Calculator';
  quoteNext.hidden=step!=='calculator';
  $('#quoteSubmit').hidden=step!=='contact';
  if(step==='contact'){
    $('#quoteSites').textContent=priceNumber.format(siteInput.valueAsNumber);
    $('#quoteSeats').textContent=priceNumber.format(seatInput.valueAsNumber);
    $('#quoteNeed').textContent=businessNeed.selectedOptions[0].textContent;
    $('#quoteBilling').textContent=yearlyBilling ? 'Annual' : 'Monthly';
    $('#quoteRecommendation').textContent=jolleyPlan.textContent+'. '+jolleyReason.textContent;
  }
  stopConstellations(pricingDialog);
  startConstellations(pricingDialog);
  $('.m-body',pricingDialog).scrollTop=0;
  if(focusHeading){
    var focusTarget=step==='calculator' ? siteInput : $('[data-pricing-panel="'+step+'"] h4',pricingDialog);
    focusTarget.focus({preventScroll:true});
  }
}

quoteNext.addEventListener('click',function(){showPricingStep('contact',true);});
quoteBack.addEventListener('click',function(){
  showPricingStep(pricingStep==='draft' ? 'contact' : 'calculator',true);
});
quoteForm.addEventListener('submit',function(event){
  event.preventDefault();
  var details=new FormData(quoteForm);
  var name=String(details.get('name')).trim();
  var organization=String(details.get('organization')).trim();
  var notes=String(details.get('notes')).trim();
  var nameField=$('#quoteName');
  if(!name){nameField.setCustomValidity('Enter your name.');nameField.reportValidity();return;}
  var custom=quoteNext.dataset.custom==='true';
  var subject=custom ? 'Insightistic custom quote request' : 'Insightistic subscription quote request';
  var lines=[
    subject,
    '',
    'Name: '+name,
    'Reply email: '+String(details.get('email')).trim(),
    organization ? 'Organization: '+organization : '',
    '',
    'Websites: '+$('#quoteSites').textContent,
    'Team seats: '+$('#quoteSeats').textContent,
    'Business requirement: '+$('#quoteNeed').textContent,
    'Billing preference: '+$('#quoteBilling').textContent,
    '',
    jolleyPlan.textContent+'. '+jolleyReason.textContent,
    custom ? 'Custom pricing pending review. Please confirm a package and price for these requirements.' :
      'Published estimate: '+estimatePlan.textContent+' · '+estimateCharge.textContent+' · '+estimateSchedule.textContent+'.',
    !custom&&!estimateWarning.hidden ? estimateWarning.textContent : '',
    notes ? 'Additional requirements: '+notes : '',
    '',
    'Prepared by Agent JOLLEY from published plan information. Please confirm final terms.'
  ];
  quoteDraft.value=lines.join('\n').replace(/\n{3,}/g,'\n\n');
  quoteMail.href='mailto:hello@insightistic.com?subject='+encodeURIComponent(subject)+'&body='+encodeURIComponent(quoteDraft.value);
  if(quoteFile)URL.revokeObjectURL(quoteFile);
  quoteFile=URL.createObjectURL(new Blob([quoteDraft.value],{type:'text/plain;charset=utf-8'}));
  quoteDownload.href=quoteFile;
  $('#quoteCopyStatus').textContent='';
  showPricingStep('draft',true);
});
$('#quoteName').addEventListener('input',function(){this.setCustomValidity('');});
$('#quoteFields').disabled=false;
$('#quoteCopy').addEventListener('click',async function(){
  var status=$('#quoteCopyStatus');
  try{
    await navigator.clipboard.writeText(quoteDraft.value);
    status.textContent='Draft copied.';
  }catch(error){
    quoteDraft.focus();
    quoteDraft.select();
    status.textContent='Draft selected. Use your device’s copy command.';
  }
});

siteInput.addEventListener('input',updatePricing);
seatInput.addEventListener('input',updatePricing);
businessNeed.addEventListener('change',updatePricing);
chosenPlan.addEventListener('change',updatePricing);
sitePresets.forEach(function(preset){
  preset.addEventListener('click',function(){siteInput.value=preset.dataset.sitePreset;updatePricing();});
});
updatePricing();

var promo=$('#appsumoTop'),chrome=$('.site-chrome');
function syncChromeHeight(){document.documentElement.style.setProperty('--chrome-height',chrome.offsetHeight+'px');}
if('ResizeObserver' in window)new ResizeObserver(syncChromeHeight).observe(chrome);
else window.addEventListener('resize',syncChromeHeight);
promo.hidden=store.get('ins_v4_appsumo_dismissed')==='1';
$('#appsumoDismiss').addEventListener('click',function(){promo.hidden=true;store.set('ins_v4_appsumo_dismissed','1');syncChromeHeight();});
syncChromeHeight();



/* ---------- motion toggle ---------- */
var btnMotion=$('#btnMotion');
function syncMotion(){var off=motionOff();btnMotion.setAttribute('aria-pressed',String(!off));btnMotion.style.color=off?'var(--warn)':'';}
btnMotion.addEventListener('click',function(){
  var off=motionOff();
  if(off){document.documentElement.removeAttribute('data-motion');store.set('insightistic_v4_motion','on');toast('Motion on','ok');}
  else{document.documentElement.setAttribute('data-motion','off');store.set('insightistic_v4_motion','off');toast('Motion off — ambient animation paused','warn');}
  syncMotion();
});
syncMotion();

/* ---------- scroll progress + nav state ---------- */
var nav=$('#nav'),progress=$('#progress');
function onScroll(){
  var h=document.documentElement,frac=h.scrollTop/(h.scrollHeight-h.clientHeight||1);
  progress.style.width=(frac*100).toFixed(2)+'%';
  nav.classList.toggle('scrolled',h.scrollTop>10);
}
document.addEventListener('scroll',onScroll,{passive:true});onScroll();

/* ---------- reveal ---------- */
var reveals=$$('[data-reveal]');
if('IntersectionObserver' in window){
  var io=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){en.target.classList.add('in');io.unobserve(en.target);}});},{threshold:.12});
  reveals.forEach(function(el){io.observe(el)});
}else{reveals.forEach(function(el){el.classList.add('in')});}

/* ---------- count-ups ---------- */
$$('[data-count]').forEach(function(el){
  var target=parseInt(el.getAttribute('data-count'),10)||0;
  var done=false;
  function run(){if(done)return;done=true;
    if(!motionLive()){el.textContent=target;return;}
    var t0=null,dur=900;
    function step(ts){if(!t0)t0=ts;var p=Math.min(1,(ts-t0)/dur);el.textContent=Math.round(target*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(step);}
    requestAnimationFrame(step);
  }
  if('IntersectionObserver' in window){var io2=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){run();io2.disconnect();}});},{threshold:.4});io2.observe(el);}
  else run();
});

/* ---------- drawer ---------- */
var drawer=$('#drawer'),btnDrawer=$('#btnDrawer');
btnDrawer.addEventListener('click',function(){var o=drawer.classList.toggle('open');btnDrawer.setAttribute('aria-expanded',String(o));});
$$('#drawer a').forEach(function(a){a.addEventListener('click',function(){drawer.classList.remove('open');btnDrawer.setAttribute('aria-expanded','false');});});

/* ============================================================
   UNIFIED POPUP SYSTEM — one primitive, five instances.
   modalIn entrance, blurred scrim, ESC (topmost only), click-out,
   focus trap + focus return, scroll lock, bottom sheet ≤680px.
   ============================================================ */
var overlayStack=[];
function openModal(id){
  var ov=document.getElementById(id); if(!ov||ov.classList.contains('open'))return;
  ov._trigger=document.activeElement;
  if(id==='mPricing')showPricingStep('calculator',false);
  ov.classList.add('open');ov.style.display='flex';
  document.body.classList.add('modal-open');
  var previous=overlayStack[overlayStack.length-1];
  if(previous)previous.inert=true;
  overlayStack.push(ov);
  ov.style.zIndex=240+overlayStack.length;
  var f=ov.querySelector('a[href],button:not([disabled]),input:not([disabled]),select,textarea,[tabindex]:not([tabindex="-1"])');
  if(f)f.focus({preventScroll:true});
  ov._onKey=function(e){
    if(overlayStack[overlayStack.length-1]!==ov)return;
    if(e.key==='Escape'){e.stopPropagation();closeModal(ov);return;}
    if(e.key==='Tab'){
      var items=$$('a[href],button:not([disabled]),input:not([disabled]),select,textarea,[tabindex]:not([tabindex="-1"])',ov).filter(function(x){return x.offsetParent!==null});
      if(!items.length)return;
      var first=items[0],last=items[items.length-1];
      if(e.shiftKey&&document.activeElement===first){e.preventDefault();last.focus();}
      else if(!e.shiftKey&&document.activeElement===last){e.preventDefault();first.focus();}
      else if(!ov.contains(document.activeElement)){e.preventDefault();first.focus();}
    }
  };
  document.addEventListener('keydown',ov._onKey,true);
  if(id==='mLogin'||id==='mPricing')startConstellations(ov);
}
function closeModal(ov){
  if(!ov||!ov.classList.contains('open'))return;
  ov.classList.remove('open');ov.style.display='';
  stopConstellations(ov);
  ov.style.zIndex='';
  ov.inert=false;
  overlayStack=overlayStack.filter(function(x){return x!==ov});
  var previous=overlayStack[overlayStack.length-1];
  if(previous)previous.inert=false;
  if(!overlayStack.length)document.body.classList.remove('modal-open');
  document.removeEventListener('keydown',ov._onKey,true);
  if(ov._trigger&&ov._trigger.focus)try{ov._trigger.focus()}catch(e){}
}
$$('.overlay').forEach(function(ov){
  ov.addEventListener('click',function(e){if(e.target===ov)closeModal(ov);});
  $$('[data-close]',ov).forEach(function(b){b.addEventListener('click',function(){closeModal(ov);});});
});
document.addEventListener('keydown',function(e){ /* global ESC fallback for drawer + menus */
  if(e.key==='Escape'){
    if(overlayStack.length)return; /* modal handler owns it */
    drawer.classList.remove('open');btnDrawer.setAttribute('aria-expanded','false');
    themeMenu.classList.remove('open');btnThemeMenu.setAttribute('aria-expanded','false');
    wnPanel.classList.remove('open');btnWhatsNew.setAttribute('aria-expanded','false');
  }
});
document.addEventListener('click',function(e){ /* delegated so dynamically-rendered CTAs work too */
  var b=e.target.closest?e.target.closest('[data-open]'):null;
  if(!b)return;
  e.preventDefault();
  if(drawer.contains(b))btnDrawer.focus({preventScroll:true});
  openModal(b.getAttribute('data-open'));
});

/* ---------- What's New dropdown ---------- */
var wnPanel=$('#wnPanel'),btnWhatsNew=$('#btnWhatsNew');
btnWhatsNew.addEventListener('click',function(e){e.stopPropagation();var o=wnPanel.classList.toggle('open');btnWhatsNew.setAttribute('aria-expanded',String(o));});

/* Release notes are included in the page. */
function loadVersions(){
  return Promise.resolve(JSON.parse($('#versions-inline').textContent));
}

function chanBadge(ch){return '<span class="chan '+ch+'">'+ch.toUpperCase()+'</span>';}
function renderVersions(d){
  if(!d)return;
  if(d.badge)$('#badgeVer').textContent=d.badge;
  var wn=$('#wnList');
  wn.innerHTML=d.releases.slice(0,3).map(function(r){
    return '<a class="wn-item" href="#changelog"><span class="t">'+esc(r.title)+' '+chanBadge(r.channel)+'</span><span class="d">'+esc(r.version)+' · '+esc(r.date)+' · '+esc(r.highlights[0]||'')+'</span></a>';
  }).join('');
  $('#chgList').innerHTML=d.releases.map(function(r){
    var ets=(r.entries||[]).map(function(e2){return '<div class="ety"><span class="ty '+e2.type+'">'+e2.type+'</span><span>'+esc(e2.text)+'</span></div>';}).join('');
    var hls=(r.highlights||[]).map(function(h){return '<li>'+esc(h)+'</li>';}).join('');
    return '<article class="rel"><div class="rel-top"><span class="rel-ver">'+esc(r.version)+'</span><span class="rel-date">'+esc(r.date)+' · '+esc(r.sha||'')+'</span>'+chanBadge(r.channel)+'</div><h3>'+esc(r.title)+'</h3><ul>'+hls+'</ul>'+(ets?'<div style="margin-top:12px;display:grid;gap:7px">'+ets+'</div>':'')+'</article>';
  }).join('');
  if(d.products){
    $('#prodLine').innerHTML='Products — <b>app</b>: '+esc(d.products.app.version)+' · <b>plugin</b>: '+esc(d.products.plugin.version)+' · <b>theme</b>: '+esc(d.products.theme.version);
  }
}
function esc(s){return String(s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
loadVersions().then(renderVersions);

/* ============================================================
   GUIDED GLANCE — auto-advancing framed dash screenshots
   (browser chrome + progress bar + click-ring, from the JOLLEY explorer)
   ============================================================ */
var GLANCE=[
 {src:'<?php echo esc_url( $insightistic_assets . 'v4-overview.jpeg' ); ?>',title:'Overview',url:'app.insightistic.com · Overview',cap:'<b>Overview</b> — today\u2019s brief, KPI cards and what changed.'},
 {src:'<?php echo esc_url( $insightistic_assets . 'v4-seo.jpeg' ); ?>',title:'SEO Analytics',url:'app.insightistic.com · SEO',cap:'<b>SEO Analytics</b> — queries, pages and opportunities from Search Console.'},
 {src:'<?php echo esc_url( $insightistic_assets . 'v4-rank.jpeg' ); ?>',title:'Rank Tracker',url:'app.insightistic.com · Rank',cap:'<b>Rank Tracker</b> — positions over time, locally and per device.'},
 {src:'<?php echo esc_url( $insightistic_assets . 'v4-visibility.jpeg' ); ?>',title:'AI Visibility',url:'app.insightistic.com · Visibility',cap:'<b>AI Visibility</b> — where AI answer engines cite you, and where they cite competitors.'},
 {src:'<?php echo esc_url( $insightistic_assets . 'v4-site-health.jpeg' ); ?>',title:'Site Health',url:'app.insightistic.com · Site Health',cap:'<b>Site Health</b> — the crawl-driven issue list behind the audit.'},
 {src:'<?php echo esc_url( $insightistic_assets . 'v4-reports.jpeg' ); ?>',title:'Reports',url:'app.insightistic.com · Reports',cap:'<b>Reports</b> — client-ready exports.'}
];
var gIdx=0,gPlaying=!reduced()&&!motionOff(),gTimer=null;
var gDots=$('#gDots');
GLANCE.forEach(function(s,i){
  var b=document.createElement('button');b.className='gdot';b.type='button';b.id='glance-tab-'+i;b.setAttribute('role','tab');b.setAttribute('aria-controls','glancePanel');b.setAttribute('aria-selected',String(i===0));b.setAttribute('tabindex',i===0?'0':'-1');b.setAttribute('aria-label','Show '+s.title);b.innerHTML='<i></i>';
  b.addEventListener('click',function(){showGlance(i,true);});b.addEventListener('keydown',function(e){var next=null;if(e.key==='ArrowRight')next=(i+1)%GLANCE.length;else if(e.key==='ArrowLeft')next=(i+GLANCE.length-1)%GLANCE.length;else if(e.key==='Home')next=0;else if(e.key==='End')next=GLANCE.length-1;if(next!==null){e.preventDefault();e.stopPropagation();showGlance(next,true);$('#glance-tab-'+next).focus();}});
  gDots.appendChild(b);
});
function showGlance(i,manual){
  gIdx=(i+GLANCE.length)%GLANCE.length;
  var s=GLANCE[gIdx],img=$('#frameImg');
  img.src=s.src;img.alt=s.title+' dashboard of the live Insightistic app';
  $('#frameUrl').textContent=s.url;$('#frameCap').innerHTML=s.cap;
  $('#frameBar').style.width=(((gIdx+1)/GLANCE.length)*100)+'%';
  $$('.gdot',gDots).forEach(function(d,j){d.classList.toggle('on',j===gIdx);d.setAttribute('aria-selected',String(j===gIdx));d.setAttribute('tabindex',j===gIdx?'0':'-1');});$('#glancePanel').setAttribute('aria-labelledby','glance-tab-'+gIdx);
  if(manual&&motionLive()){
    var d=$$('.gdot',gDots)[gIdx],r=document.createElement('span');r.className='click-ring';d.appendChild(r);setTimeout(function(){r.remove()},520);
  }
  if(manual)restartGlanceTimer();
}
function restartGlanceTimer(){clearInterval(gTimer);if(gPlaying&&motionLive()){gTimer=setInterval(function(){showGlance(gIdx+1,false);},5000);}}
$('#glPrev').addEventListener('click',function(){showGlance(gIdx-1,true);});
$('#glNext').addEventListener('click',function(){showGlance(gIdx+1,true);});
$('#glPlay').addEventListener('click',function(){gPlaying=!gPlaying;$('#glPlay').textContent=gPlaying?'❚❚':'▶';$('#glPlay').setAttribute('aria-pressed',String(gPlaying));restartGlanceTimer();});
$('#glance').addEventListener('mouseenter',function(){clearInterval(gTimer);});
$('#glance').addEventListener('mouseleave',restartGlanceTimer);
document.addEventListener('keydown',function(e){
  if(overlayStack.length)return;
  var tag=(document.activeElement&&document.activeElement.tagName)||'';
  if(tag==='INPUT'||tag==='TEXTAREA'||tag==='SELECT')return;
  var r=$('#glance').getBoundingClientRect();
  if(r.bottom<80||r.top>innerHeight-80)return;
  if(e.key==='ArrowLeft')showGlance(gIdx-1,true);
  if(e.key==='ArrowRight')showGlance(gIdx+1,true);
});
/* pause auto-advance entirely under reduced motion or motion-off */
if(!motionLive()){gPlaying=false;$('#glPlay').textContent='▶';$('#glPlay').setAttribute('aria-pressed','false');}
showGlance(0,false);restartGlanceTimer();

/* ---------- hero 3D tilt (desktop, motion-permitting only) ---------- */
(function(){
  var wrap=$('#bayWrap'),bay=$('#bay');
  if(!wrap||!bay)return;
  var fine=matchMedia('(pointer: fine)').matches;
  if(!fine||reduced())return;
  wrap.addEventListener('pointermove',function(e){
    if(!motionLive())return;
    var r=wrap.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
    bay.style.setProperty('--ry',(x*10).toFixed(2)+'deg');
    bay.style.setProperty('--rx',(-y*8).toFixed(2)+'deg');
  });
  wrap.addEventListener('pointerleave',function(){bay.style.setProperty('--rx','0deg');bay.style.setProperty('--ry','0deg');});
})();



/* ============================================================
   AI STUDIO — 16 SEO AI tools · platform selectors · funnel.
   Demo mode is the default; live runs use the same adapter global
   as before (window.INSIGHTISTIC_TOOLS_ENDPOINT, POST {tool, input}),
   and catalog metadata can come live from GET /api/tools/ai/catalog
   when an endpoint is configured (bundled JSON otherwise).
   ============================================================ */
var AI_CATS=[
  {id:'topics',label:'Topics & Content'},
  {id:'meta',label:'Meta & Schema'},
  {id:'ads',label:'Ads — META + Google'},
  {id:'local',label:'Local'},
  {id:'woo',label:'WooCommerce'}
];
var AI_SOCIALS=['Facebook','Instagram','LinkedIn','X','Threads','YouTube','Pinterest'];
var AI_TOOLS=[
 {id:'trendy-topic-finder',name:'Trendy Topic Finder',cat:'topics',credits:2,out:'topics',
  outcome:'Trending topic clusters with intent and seasonality — plus ten ready angles.',
  plat:{mode:'multi',options:['Google','Website Blog','Webpage Content','Social Content'],social:true},
  note:'Clusters come back with intent, a seasonality window and ten angles.',
  extra:{'Google':{label:'Market / locale',sample:'US English'},'Website Blog':{label:'Blog niche',sample:'specialty coffee'},'Webpage Content':{label:'Page or product focus',sample:'pour-over starter guide'},'Social Content':{label:'Audience',sample:'home baristas'}},
  fields:[{id:'topic',type:'text',label:'Topic or brand',sample:'home coffee roasting'}],
  gives:['Topic clusters with search intent','Seasonality window per cluster','10 ready-to-write angles','Tone matched to the selected platform']},
 {id:'title-optimizer',name:'AI Title Optimizer',cat:'topics',credits:1,out:'titles',
  outcome:'Ten CTR-focused title options — each with a one-line reason it works.',
  plat:{mode:'multi',options:['Google','Blog','Webpage','Social','META'],social:true},
  note:'Titles adapt their framing to the selected surface.',
  extra:{'Social':{label:'Network focus',sample:'LinkedIn'},'META':{label:'Placement',sample:'Facebook feed'}},
  fields:[{id:'headline',type:'text',label:'Current headline or topic',sample:'10 coffee grinders compared'},{id:'keyword',type:'text',label:'Target keyword',sample:'best coffee grinder'}],
  gives:['10 rewritten titles','Why each one works','Length and keyword fit','Platform-appropriate framing']},
 {id:'blog-title-generator',name:'AI Blog Title Generator',cat:'topics',credits:1,out:'titles',
  outcome:'Ten SEO-aware blog titles in mixed formats — listicle, how-to, comparison.',
  plat:{mode:'fixed',label:'Blog'},note:'Titles mix listicle, how-to and comparison formats.',
  fields:[{id:'topic',type:'text',label:'Post topic',sample:'cold brew at home'},{id:'audience',type:'text',label:'Audience',sample:'beginner brewers'}],
  gives:['10 titles in mixed formats','Listicle, how-to and comparison shapes','SEO-aware phrasing','An angle per title']},
 {id:'social-caption',name:'AI Social Caption',cat:'topics',credits:1,out:'captions',
  outcome:'Platform-native captions with hooks and hashtags, tone-matched.',
  plat:{mode:'multi',options:AI_SOCIALS},note:'Tone follows the selected network, not one generic voice.',
  fields:[{id:'topic',type:'text',label:'What to post about',sample:'new pour-over kit launch'},{id:'promo',type:'text',label:'Promo note (optional)',sample:'20% off launch week'}],
  gives:['2 caption variants','Platform-native tone and format','Hashtag set where it belongs','Hook-first structure']},
 {id:'email-subject',name:'AI Email Subject',cat:'topics',credits:1,out:'subjects',
  outcome:'Ten open-optimized subject lines with preview text.',
  plat:{mode:'fixed',label:'Email'},note:'Subject and preview text are written to pair, not repeat.',
  fields:[{id:'goal',type:'text',label:'Campaign goal',sample:'win-back offer for lapsed subscribers'},{id:'audience',type:'text',label:'Audience',sample:'customers inactive 60+ days'}],
  gives:['10 subject lines','Preview text pairing','An open-reason per line','Length-safe on mobile']},
 {id:'keyword-cluster',name:'AI Keyword Cluster Builder',cat:'topics',credits:2,out:'clusters',
  outcome:'Semantic keyword clusters mapped to the pages that should rank.',
  plat:{mode:'multi',options:['Google','Website']},note:'Terms map to real page targets, not a flat list.',
  fields:[{id:'seed',type:'text',label:'Seed keyword',sample:'cold brew coffee'},{id:'siteType',type:'text',label:'Site type',sample:'coffee equipment store'}],
  gives:['Semantic clusters','Terms mapped to target pages','Head vs long-tail split','Internal-link suggestions']},
 {id:'content-brief',name:'AI Content Brief Generator',cat:'topics',credits:5,out:'brief',
  outcome:'A full content brief: H-map, entities, internal links and a length target.',
  plat:{mode:'multi',options:['Website Blog','Webpage']},note:'The outline reconciles against what currently ranks.',
  fields:[{id:'title',type:'text',label:'Working title',sample:'How to choose a pour-over kettle'},{id:'keyword',type:'text',label:'Primary keyword',sample:'pour over kettle'},{id:'audience',type:'text',label:'Audience',sample:'home brewers upgrading from drip'}],
  gives:['H1–H3 map','Entities to cover','Internal links to include','A length target with reasoning']},
 {id:'meta-description',name:'AI Meta Description',cat:'meta',credits:1,out:'metaDesc',
  outcome:'Five length-safe meta descriptions with your keyword woven in.',
  plat:{mode:'multi',options:['Google','Webpage']},note:'Length-safe against the ~155-character cut-off.',
  fields:[{id:'topic',type:'text',label:'Page topic',sample:'cold brew coffee guide'},{id:'keyword',type:'text',label:'Target keyword',sample:'cold brew coffee'}],
  gives:['5 descriptions','Keyword woven naturally','Length-safe for SERP cut-off','Page-intent matched']},
 {id:'schema-builder',name:'AI Schema Builder',cat:'meta',credits:2,out:'jsonld',
  outcome:'A validated JSON-LD schema block from a short brief.',
  plat:{mode:'fixed',label:'Website'},note:'The block is paste-ready; validate before shipping.',
  fields:[{id:'schemaType',type:'select',label:'Schema type',options:['Product','Article','FAQPage','LocalBusiness','HowTo','Event']},{id:'about',type:'text',label:'What the page is about',sample:'Lakeside Dental — family dentist in Boulder, CO'},{id:'name',type:'text',label:'Business or product name',sample:'Lakeside Dental'}],
  gives:['Paste-ready JSON-LD','Type matched to the page','Sample values clearly marked','Validation reminder included']},
 {id:'faq-generator',name:'AI FAQ Generator',cat:'meta',credits:2,out:'faq',
  outcome:'Answer-engine-ready FAQs with direct, quotable answers (AEO).',
  plat:{mode:'multi',options:['Website','Webpage']},note:'Answers are written to stand alone when lifted by answer engines.',
  fields:[{id:'topic',type:'text',label:'Page topic',sample:'our shipping policy'},{id:'audience',type:'text',label:'Audience',sample:'online shoppers'}],
  gives:['6 FAQs with direct answers','40–60 word answer blocks','AEO-ready phrasing','Follow-up question coverage']},
 {id:'meta-ads-optimizer',name:'Meta Ads Optimizer',cat:'ads',credits:5,out:'adsMeta',
  outcome:'Three primary texts, five headlines and descriptions for Meta, with compliance notes.',
  plat:{mode:'ads-meta'},note:'Compliance notes ship with the creative.',
  fields:[{id:'offer',type:'text',label:'Product or offer',sample:'Ceramic pour-over kit'},{id:'audience',type:'text',label:'Audience',sample:'home baristas'},{id:'promo',type:'select',label:'Promo',options:['None','10% launch discount','Free shipping','Bundle offer']}],
  gives:['3 primary texts','5 headlines + descriptions','Compliance notes before you spend','Facebook / Instagram placement toggle']},
 {id:'google-ads-optimizer',name:'Google Ads Optimizer',cat:'ads',credits:5,out:'adsGoogle',
  outcome:'A complete responsive search ad: 15 headlines (30 char) and 4 descriptions (90 char).',
  plat:{mode:'ads-google'},note:'Character limits are enforced exactly as Google Ads trims them.',
  fields:[{id:'offer',type:'text',label:'Product or offer',sample:'Pour-over coffee kit'},{id:'keyword',type:'text',label:'Landing-page keyword',sample:'pour over coffee kit'}],
  gives:['15 headlines at ≤ 30 characters','4 descriptions at ≤ 90 characters','Keyword-adapter notes','Rotation guidance']},
 {id:'audience-angles',name:'AI Audience Angles (META)',cat:'ads',credits:5,out:'angles',
  outcome:'Audience angle ideation for Meta targeting — a hook per segment.',
  plat:{mode:'ads-meta'},note:'Each angle names why the segment buys.',
  fields:[{id:'product',type:'text',label:'Product',sample:'Ceramic pour-over kit'},{id:'segment',type:'text',label:'Audience segment',sample:'apartment dwellers'}],
  gives:['5 audience angles','A hook per segment','Why each segment buys','Placement suggestion per angle']},
 {id:'local-post-generator',name:'AI Local Post Generator',cat:'local',credits:2,out:'gbp',
  outcome:'Google Business Profile posts and offer framing, ready to schedule.',
  plat:{mode:'fixed',label:'Google Business Profile'},note:'Posts stay inside GBP length limits.',
  fields:[{id:'business',type:'text',label:'Business name',sample:'Lakeside Dental'},{id:'ptype',type:'select',label:'Post type',options:['Offer','Update','Event','What\u2019s new']}],
  gives:['3 GBP-ready posts','Offer framing that stays compliant','A CTA per post','Scheduling-ready length']},
 {id:'review-response',name:'AI Review Response Generator',cat:'local',credits:1,out:'replies',
  outcome:'On-brand Google review replies for positive, mixed and critical reviews.',
  plat:{mode:'fixed',label:'Google Business Profile'},note:'Replies are drafts — edit before posting, always.',
  fields:[{id:'business',type:'text',label:'Business name',sample:'Lakeside Dental'},{id:'tone',type:'select',label:'Tone',options:['Warm','Professional','Direct']}],
  gives:['Replies for 5★, 3★ and 1★','Tone-matched wording','Policy-safe phrasing','Edit-before-post reminders']},
 {id:'product-description',name:'AI Product Description',cat:'woo',credits:2,out:'product',
  outcome:'WooCommerce product copy: short body, scan bullets and SEO meta.',
  plat:{mode:'multi',options:['WooCommerce','Webpage']},note:'Copy fits the WooCommerce short and long description fields.',
  fields:[{id:'product',type:'text',label:'Product name',sample:'Stainless pour-over kettle'},{id:'features',type:'text',label:'Key features',sample:'gooseneck spout, 1 L capacity, matte finish'},{id:'tone',type:'select',label:'Tone',options:['Confident','Warm','Technical','Playful']}],
  gives:['Short description + long body','Scan-friendly bullets','SEO meta title + description','Tone-matched copy']}
];
var AI_BY_ID={};AI_TOOLS.forEach(function(t){AI_BY_ID[t.id]=t;});
var AI={cat:'topics',tool:'trendy-topic-finder',plat:{},net:{},running:false};
function aiCatLabel(id){for(var i=0;i<AI_CATS.length;i++)if(AI_CATS[i].id===id)return AI_CATS[i].label;return id;}

/* ---------- funnel: guests 3 runs/day; demo account = 1,000 credits ---------- */
var AI_DAY_KEY='insightistic_v4_ai_day',AI_ACCT_KEY='insightistic_v4_ai_account',AI_CRED_KEY='insightistic_v4_ai_credits';
function aiToday(){var d=new Date(),p=function(n){return (n<10?'0':'')+n;};return d.getFullYear()+'-'+p(d.getMonth()+1)+'-'+p(d.getDate());}
function aiDay(){var v=null;try{v=JSON.parse(store.get(AI_DAY_KEY)||'null');}catch(e){}if(!v||v.d!==aiToday())v={d:aiToday(),used:0};return v;}
function aiIsAcct(){return false;}
function aiCredits(){var v=parseInt(store.get(AI_CRED_KEY),10);return isNaN(v)?1000:Math.max(0,v);}
function aiLeft(){return aiIsAcct()?aiCredits():Math.max(0,3-aiDay().used);}
function aiConsume(cost){
  if(aiIsAcct()){store.set(AI_CRED_KEY,String(Math.max(0,aiCredits()-cost)));}
  else{var d=aiDay();d.used=Math.min(3,d.used+1);store.set(AI_DAY_KEY,JSON.stringify(d));}
  syncAI();
}
function syncAI(){
  var l=aiLeft(),c=$('#runsConsole'),dots=$('#aiRunDots');
  if(aiIsAcct()){
    if(c)c.textContent=l+' CR';
    if(dots)dots.style.display='none';
    var m=$('#aiRunsMeta');if(m)m.textContent=l+' of 1,000 demo credits left · debited per run';
  }else{
    if(c)c.textContent=l+' / 3';
    if(dots){dots.style.display='';$$('#aiRunDots i').forEach(function(d,i){d.classList.toggle('used',i>=l);});}
    var m2=$('#aiRunsMeta');if(m2)m2.textContent=l+' of 3 free runs left today · no account needed';
  }
}
function openGate(kind){
  var kick=$('#mGateKick'),title=$('#mGateTitle'),meta=$('#mGateMeta');
  if(kind==='credits'){
    if(kick)kick.textContent='AI STUDIO · CREDITS';
    if(title)title.textContent='Out of credits — a plan adds more';
    if(meta)meta.textContent='The demo credit balance ran out. In the live product, plans grant larger monthly credit allowances.';
  }else{
    if(kick)kick.textContent='AI STUDIO · FREE RUNS USED';
    if(title)title.textContent='Create a free account — 1,000 AI credits';
    if(meta)meta.textContent='You have used today\u2019s 3 free runs. A free account keeps the studio going.';
  }
  openModal('mGate');
}
/* ---------- platform selectors ---------- */
function aiPlatOf(t){
  if(AI.plat[t.id])return AI.plat[t.id];
  if(t.plat.mode==='multi')return t.plat.options[0];
  if(t.plat.mode==='ads-meta')return 'Facebook';
  if(t.plat.mode==='ads-google')return 'Google Ads';
  return t.plat.label;
}
function aiNetOf(t){return AI.net[t.id]||AI_SOCIALS[0];}
function aiPlatNote(t){
  var p=aiPlatOf(t);
  if(t.id==='trendy-topic-finder'){
    if(p==='Google')return 'Clusters optimized for Google search intent and query demand.';
    if(p==='Website Blog')return 'Clusters shaped for an editorial calendar — evergreen plus seasonal spikes.';
    if(p==='Webpage Content')return 'Clusters matched to one page\u2019s focus and its internal links.';
    return 'Native tone for '+aiNetOf(t)+' — hooks, formats and posting cadence per network.';
  }
  if(t.id==='title-optimizer'){
    if(p==='META')return 'Feed-first framing for '+aiNetOf(t)+' — the hook carries the stop, the brand follows.';
    if(p==='Social')return 'Native tone for '+aiNetOf(t)+' — the hook does the stopping.';
    if(p==='Google')return 'Titles framed for Google search intent.';
    if(p==='Blog')return 'Editorial titles framed for blog readers.';
    return 'Titles framed for the page\u2019s single focus.';
  }
  if(t.id==='social-caption')return 'Native tone for '+p+' — hooks first, hashtags only where the platform uses them.';
  if(t.plat.mode==='ads-meta')return 'Placement: '+p+' — primary text carries the promise, headlines carry the specifics.';
  if(t.plat.mode==='ads-google')return 'Responsive search ad: 15 headlines at 30 characters and 4 descriptions at 90.';
  if(t.plat.mode==='fixed')return t.note;
  return (t.note?t.note+' ':'')+'Output framed for: '+p+'.';
}
function aiSubRow(t,which){
  var opts=which==='meta'?['Facebook','Instagram']:AI_SOCIALS;
  var cur=aiNetOf(t);
  return '<div class="ai-sub" data-ai-sub><span class="sl">'+(which==='meta'?'PLACEMENT':'NETWORK')+'</span>'+opts.map(function(o){return '<button type="button" data-net="'+o+'" aria-pressed="'+String(o===cur)+'">'+o+'</button>';}).join('')+'</div>';
}
function aiPlatHtml(t){
  var p=aiPlatOf(t),html='';
  if(t.plat.mode==='multi'){
    html='<div class="ai-plat" role="group" aria-label="Platform for '+esc(t.name)+'">'+t.plat.options.map(function(o){return '<button type="button" data-plat="'+o+'" aria-pressed="'+String(o===p)+'">'+o+'</button>';}).join('')+'</div>';
    if(t.plat.social&&(p==='Social Content'||p==='Social'))html+=aiSubRow(t,'social');
    else if(p==='META')html+=aiSubRow(t,'meta');
  }else if(t.plat.mode==='ads-meta'){
    html='<div class="ai-plat" role="group" aria-label="Platform"><button type="button" aria-pressed="true">META</button></div>'+aiSubRow(t,'meta');
  }else if(t.plat.mode==='ads-google'){
    html='<div class="ai-plat" role="group" aria-label="Platform"><button type="button" aria-pressed="true">Google Ads</button></div>';
  }else{
    html='<div class="ai-plat" role="group" aria-label="Platform"><button type="button" aria-pressed="true">'+esc(t.plat.label)+'</button></div>';
  }
  html+='<p class="ai-note" data-ai-note>'+esc(aiPlatNote(t))+'</p>';
  return html;
}
function aiExtraOf(t){var p=aiPlatOf(t);return (t.extra&&t.extra[p])?t.extra[p]:null;}

/* ---------- form + cards + featured strip ---------- */
function aiRenderForm(){
  var t=AI_BY_ID[AI.tool];if(!t)return;
  var prev={};$$('#aiFields input,#aiFields select').forEach(function(el){prev[el.id]=el.value;});
  $('#aiFormTitle').textContent=t.name;
  $('#aiPlatSlot').innerHTML=aiPlatHtml(t);
  var fields=t.fields.slice();
  var ex=aiExtraOf(t);
  if(ex)fields.splice(1,0,{id:'extra',type:'text',label:ex.label,sample:ex.sample});
  $('#aiFields').innerHTML=fields.map(function(f){
    if(f.type==='select'){
      return '<div class="field"><select id="af-'+f.id+'"><option>'+f.options.join('</option><option>')+'</option></select><label for="af-'+f.id+'">'+esc(f.label)+'</label><span class="field-line"></span></div>';
    }
    return '<div class="field"><input type="'+f.type+'" id="af-'+f.id+'" placeholder=" "><label for="af-'+f.id+'">'+esc(f.label)+'</label><span class="field-line"></span></div>';
  }).join('');
  $$('#aiFields select').forEach(function(s){s.classList.add('hasval');s.addEventListener('change',function(){s.classList.toggle('hasval',!!s.value);});});
  Object.keys(prev).forEach(function(id){var el=document.getElementById(id);if(el&&prev[id]!=='')el.value=prev[id];});
  $('#aiGives').innerHTML=t.gives.map(function(g){return '<li>'+esc(g)+'</li>';}).join('');
  $$('#aiPlatSlot [data-plat]').forEach(function(b){b.addEventListener('click',function(){
    AI.plat[t.id]=b.getAttribute('data-plat');aiRenderForm();
    if(t.id==='trendy-topic-finder')renderAiFeatured();
  });});
  $$('#aiPlatSlot [data-net]').forEach(function(b){b.addEventListener('click',function(){
    AI.net[t.id]=b.getAttribute('data-net');aiRenderForm();
    if(t.id==='trendy-topic-finder')renderAiFeatured();
  });});
}
function aiInputs(){
  var t=AI_BY_ID[AI.tool],out={platform:aiPlatOf(t)};
  if(t.plat.mode==='ads-meta')out.network=aiNetOf(t);
  if(t.plat.mode==='multi'&&t.plat.social&&(out.platform==='Social Content'||out.platform==='Social'))out.network=aiNetOf(t);
  if(t.id==='title-optimizer'&&out.platform==='META')out.network=aiNetOf(t);
  if(t.id==='social-caption')out.network=out.platform;
  var ex=aiExtraOf(t);if(ex){var elx=$('#af-extra');out.extra=elx?elx.value.trim():'';}
  t.fields.forEach(function(f){var el=$('#af-'+f.id);out[f.id]=el?el.value.trim():'';});
  return out;
}
$('#aiForm').addEventListener('submit',function(e){e.preventDefault();aiRun();});
document.addEventListener('keydown',function(e){
  if((e.ctrlKey||e.metaKey)&&e.key==='Enter'){var r=$('#tools').getBoundingClientRect();if(r.top<innerHeight&&r.bottom>0)aiRun();}
});
$('#btnAiFill').addEventListener('click',function(){
  var t=AI_BY_ID[AI.tool];
  t.fields.forEach(function(f){var el=$('#af-'+f.id);if(el&&f.sample!==undefined)el.value=f.sample;});
  var ex=aiExtraOf(t);if(ex){var el2=$('#af-extra');if(el2)el2.value=ex.sample;}
});
function renderAiCards(){
  var cat=AI.cat;
  $('#aiCardGrid').innerHTML=AI_TOOLS.filter(function(t){return t.cat===cat;}).map(function(t){
    var pop=t.id==='trendy-topic-finder'?'<span class="b acc">MOST POPULAR</span>':'';
    return '<div class="ai-card'+(AI.tool===t.id?' on':'')+'" data-ai-tool="'+t.id+'" tabindex="0" role="button" aria-pressed="'+String(AI.tool===t.id)+'">'+
      '<span class="ai-badges"><span class="b free">FREE</span>'+pop+'<span class="b">'+esc(aiCatLabel(t.cat).toUpperCase())+'</span><span class="b">'+t.credits+' CREDITS</span></span>'+
      '<h4>'+esc(t.name)+'</h4><p>'+esc(t.outcome)+'</p></div>';
  }).join('');
  $$('#aiCardGrid [data-ai-tool]').forEach(function(b){
    var id=b.getAttribute('data-ai-tool');
    b.addEventListener('click',function(){selectAiTool(id,true);});
    b.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();selectAiTool(id,true);}});
  });
}
$$('#aiCatTabs .tool-tab').forEach(function(tab){
  tab.addEventListener('click',function(){
    $$('#aiCatTabs .tool-tab').forEach(function(x){x.setAttribute('aria-selected','false');});
    tab.setAttribute('aria-selected','true');
    AI.cat=tab.getAttribute('data-cat');
    renderAiCards();
    var first=AI_TOOLS.filter(function(t){return t.cat===AI.cat;})[0];
    if(first)selectAiTool(first.id,false);
  });
});
function selectAiTool(id,scroll){
  var t=AI_BY_ID[id];if(!t)return;
  if(AI.cat!==t.cat){
    $$('#aiCatTabs .tool-tab').forEach(function(x){x.setAttribute('aria-selected','false');});
    var tab=$('#aiTab-'+t.cat);if(tab)tab.setAttribute('aria-selected','true');
    AI.cat=t.cat;
  }
  AI.tool=id;aiRenderForm();aiResetDesk();renderAiCards();
  if(scroll){var m=$('#aiMain');if(m)m.scrollIntoView({behavior:motionLive()?'smooth':'auto',block:'start'});}
}
function aiResetDesk(){$('#aiEmpty').hidden=false;$('#aiLoading').hidden=true;var R=$('#aiResults');R.hidden=true;R.innerHTML='';}
function aiResetState(closeHelp){
  store.set(AI_DAY_KEY,JSON.stringify({d:aiToday(),used:0}));
  if(aiIsAcct())store.set(AI_CRED_KEY,'1000');
  syncAI();aiResetDesk();toast('Studio demo state reset','ok');
  if(closeHelp)closeModal($('#mHelp'));
}
$('#btnAiReset').addEventListener('click',function(){aiResetState(false);});
$('#btnHelpReset').addEventListener('click',function(){aiResetState(true);});

/* featured strip (Trendy Topic Finder, prominent FIRST) */
function renderAiFeatured(){
  var t=AI_BY_ID['trendy-topic-finder'],p=aiPlatOf(t);
  $$('#aiFeatPlat [data-plat]').forEach(function(b){b.setAttribute('aria-pressed',String(b.getAttribute('data-plat')===p));});
  var sub=$('#aiFeatSub');
  if(p==='Social Content'){sub.hidden=false;$$('#aiFeatSub [data-net]').forEach(function(b){b.setAttribute('aria-pressed',String(b.getAttribute('data-net')===aiNetOf(t)));});}
  else sub.hidden=true;
  var note=$('#aiFeatNote');if(note)note.textContent=aiPlatNote(t);
}
$$('#aiFeatPlat [data-plat]').forEach(function(b){b.addEventListener('click',function(){
  AI.plat['trendy-topic-finder']=b.getAttribute('data-plat');
  renderAiFeatured();
  if(AI.tool==='trendy-topic-finder')aiRenderForm();
});});
$$('#aiFeatSub [data-net]').forEach(function(b){b.addEventListener('click',function(){
  AI.net['trendy-topic-finder']=b.getAttribute('data-net');
  renderAiFeatured();
  if(AI.tool==='trendy-topic-finder')aiRenderForm();
});});
$('#aiFeatGo').addEventListener('click',function(){selectAiTool('trendy-topic-finder',true);});

/* popular-tools strip (hero) → deep-link into the studio */
$$('[data-ai-go]').forEach(function(b){b.addEventListener('click',function(){selectAiTool(b.getAttribute('data-ai-go'),true);});});

/* ---------- bundled + live catalog metadata ---------- */
function loadAiCatalog(){
  fetch('<?php echo esc_url( $insightistic_assets . 'v4-ai-tools.json' ); ?>',{cache:'no-store'}).then(function(r){if(!r.ok)throw 0;return r.json();}).catch(function(){
    try{return JSON.parse($('#ai-tools-inline').textContent);}catch(e){return null;}
  }).then(function(d){
    if(d&&d.tools)applyCatalog(d,false);
    return callCatalog();
  }).then(function(d){if(d&&d.tools)applyCatalog(d,true);}).catch(function(){});
}
function applyCatalog(d,live){
  var n=0;
  (d.tools||[]).forEach(function(td){var m=AI_BY_ID[td.id||td.tool];if(!m)return;
    if(td.name)m.name=td.name;
    var oc=td.outcome||td.description;if(oc)m.outcome=oc;
    if(typeof td.credits==='number')m.credits=td.credits;
    n++;
  });
  if(n){renderAiCards();aiRenderForm();if(live)toast('Live AI tool catalog loaded ('+n+' tools)','ok');}
}

/* adapter contract: POST {tool, input} -> {result:{...}} (same global the desk used) */
function callEndpoint(tool,inputs){
  var ep=window.INSIGHTISTIC_TOOLS_ENDPOINT;
  if(typeof ep!=='string'||!ep)return null;
  return fetch(ep,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({tool:tool,input:inputs})})
    .then(function(r){if(!r.ok)throw new Error('HTTP '+r.status);return r.json();});
}
/* catalog metadata: GET /api/tools/ai/catalog on the endpoint’s origin — optional, degrades silently */
function callCatalog(){
  var ep=window.INSIGHTISTIC_TOOLS_ENDPOINT;
  if(typeof ep!=='string'||!ep)return null;
  var url;try{url=new URL('/api/tools/ai/catalog',ep).toString();}catch(e){return null;}
  return fetch(url,{cache:'no-store'}).then(function(r){if(!r.ok)throw new Error('HTTP '+r.status);return r.json();});
}
var AI_STEPS=['Reading your brief','Checking platform rules','Drafting via the free-first model chain','Formatting the deliverable'];
function aiRun(){
  if(AI.running)return;
  var t=AI_BY_ID[AI.tool];if(!t)return;
  var inputs=aiInputs();
  var primary=t.fields[0];
  if(!inputs[primary.id]){toast('Add the primary input first','warn');var f0=$('#af-'+primary.id);if(f0)f0.focus();return;}
  if(!aiIsAcct()&&aiDay().used>=3){openGate('run');return;}
  if(aiIsAcct()&&aiCredits()<t.credits){openGate('credits');return;}
  AI.running=true;
  var live=typeof window.INSIGHTISTIC_TOOLS_ENDPOINT==='string'&&!!window.INSIGHTISTIC_TOOLS_ENDPOINT;
  $('#aiEmpty').hidden=true;var R=$('#aiResults');R.hidden=true;R.innerHTML='';
  $('#aiLoading').hidden=false;
  var steps=$('#aiLoadSteps');steps.innerHTML=AI_STEPS.map(function(s,i){return '<div class="ls" data-step="'+i+'"><span class="b">'+(i+1)+'</span>'+esc(s)+'</div>';}).join('');
  var meter=$('#aiLoadMeter');meter.style.width='0%';
  var i=0,per=motionLive()?420:40;
  var iv=setInterval(function(){
    $$('.ls',steps).forEach(function(el,j){el.classList.toggle('on',j<=i);});
    meter.style.width=Math.min(100,((i+1)/AI_STEPS.length)*100)+'%';
    i++;if(i>=AI_STEPS.length)clearInterval(iv);
  },per);
  var total=per*AI_STEPS.length+150;
  var work=(live?callEndpoint(t.id,inputs):new Promise(function(res){setTimeout(function(){res(aiDemo(t,inputs));},0);}));
  setTimeout(function(){
    work.then(function(data){
      clearInterval(iv);meter.style.width='100%';
      var result=data&&data.result?data.result:data;
      var wasThird=(!aiIsAcct()&&aiDay().used===2);
      if(!live)aiConsume(t.credits);
      renderAi(result,t,inputs,live);
      $('#aiLoading').hidden=true;R.hidden=false;
      if(innerWidth<1100){R.scrollIntoView({behavior:motionLive()?'smooth':'auto',block:'start'});}
      toast((live?'Live run complete.':'Demo run complete — sample data, clearly badged.'),'ok');
      AI.running=false;
      if(wasThird)openGate('run');
    }).catch(function(err){
      clearInterval(iv);$('#aiLoading').hidden=true;$('#aiEmpty').hidden=false;AI.running=false;
      toast('The run could not complete: '+err.message+'. Try again — nothing was consumed.','bad');
    });
  },total);
}




/* ---------- deterministic AI sample data (clearly badged) ---------- */
function hash(s){var h=2166136261;for(var i=0;i<s.length;i++){h^=s.charCodeAt(i);h=Math.imul(h,16777619);}return (h>>>0);}
function pick(seed,i,mod){return (hash(seed+':'+i)%mod);}
function aiDemo(t,inp){
  var seed=t.id+'|'+JSON.stringify(inp);
  switch(t.out){
    case 'topics':return aiDemoTopics(inp,seed);
    case 'titles':return aiDemoTitles(inp,seed);
    case 'adsMeta':return aiDemoAdsMeta(inp);
    case 'adsGoogle':return aiDemoAdsGoogle(inp);
    case 'metaDesc':return aiDemoMetaDesc(inp);
    case 'jsonld':return aiDemoJsonld(inp);
    case 'faq':return aiDemoFaq(inp);
    case 'product':return aiDemoProduct(inp);
    case 'captions':return aiDemoCaptions(inp);
    case 'subjects':return aiDemoSubjects(inp);
    case 'gbp':return aiDemoGbp(inp);
    case 'clusters':return aiDemoClusters(inp);
    case 'brief':return aiDemoBrief(inp);
    case 'angles':return aiDemoAngles(inp);
    case 'replies':return aiDemoReplies(inp);
  }
  return {type:'list',headline:'Sample output',sub:'',items:[]};
}
function aiDemoTopics(inp,seed){
  var t=inp.topic||'your topic';
  var intents=['Informational','Commercial intent','Transactional'];
  var seasons=['Steady year-round','Peaks Nov\u2013Dec (gift intent)','Peaks January (fresh-start intent)','Peaks in spring'];
  var sfx=[' fundamentals',' tools worth buying',' mistakes to avoid'];
  var clusters=sfx.map(function(s2,i){
    var nm=t+s2;
    var stems=['The 15-minute guide to '+nm,nm+': what changed in 2026','Why your '+nm+' plan stalls',nm+' on a budget: the honest version','The tools pros use for '+nm,'A printable '+nm+' checklist','A one-week plan for '+nm,nm+' vs the alternatives','What nobody tells you about '+nm,nm+' for skeptics'];
    return {name:nm,intent:intents[pick(seed,i,3)],season:seasons[pick(seed,i+5,4)],angles:stems};
  });
  return {type:'topics',headline:'3 topic clusters around \u201c'+t+'\u201d',sub:'Sample clusters for the '+inp.platform+' selection — live runs read current trend and query data.',clusters:clusters};
}
function aiDemoTitles(inp){
  var h=inp.headline||inp.topic||'your topic';
  var pairs=[
    [h+' — without the fluff','Specificity plus a promise; sets the expectation of a fast, useful read.'],
    ['How to get '+h+' right the first time','How-to phrasing matches how beginners actually phrase the search.'],
    ['10 '+h+' picks, tested this year','A number plus a freshness cue earns the research click.'],
    ['The honest '+h+' comparison','\u201cHonest\u201d frames the page as an evaluation, not a sales pitch.'],
    ['Stop guessing: '+h+' explained','Names the reader\u2019s pain before promising the fix.'],
    [h+' for beginners — no jargon','The audience qualifier filters the right readers in.'],
    ['What the data says about '+h,'Data framing signals evidence over opinion.'],
    [h+' that actually converts','Outcome-focused: speaks to the result, not the process.'],
    ['Read this before you buy '+h,'Pre-purchase framing catches high-intent searchers.'],
    ['The 15-minute guide to '+h,'A time-boxed promise lowers perceived effort to near zero.']
  ];
  return {type:'titles',headline:'10 title options for \u201c'+h+'\u201d',sub:'Sample set for the '+inp.platform+' surface — live runs score against current SERP data.',items:pairs.map(function(p){return {t:p[0],why:p[1]};})};
}
function aiDemoAdsMeta(inp){
  var offer=inp.offer||'your offer',aud=inp.audience||'your audience';
  var promo={'None':'','10% launch discount':' Launch week: 10% off.','Free shipping':' Free shipping this month.','Bundle offer':' Bundle pricing while stock lasts.'}[inp.promo]||'';
  var net=inp.network||'Facebook';
  var prim=[
    'Meet the '+offer+' — built for '+aud+'. Honest specs, real reviews and a checkout that does not nag.'+promo,
    aud+' keep asking for a simpler '+offer+'. Straightforward pricing, fast shipping, and a support desk that actually answers.'+promo,
    'Skip the research rabbit hole. The '+offer+' does the job for '+aud+' — see the specs, read the reviews, decide in minutes.'+promo
  ];
  return {type:'adsMeta',headline:'Meta ad set for \u201c'+offer+'\u201d ('+net+')',sub:'Sample creative — live runs draft against your ad account\u2019s tone and policies.',primary:prim,
    headlines:[offer,'Built for '+aud,'See specs & reviews',promo?'Limited: '+promo.trim():'Fair, clear pricing','Fast, tracked shipping'],
    descs:['Straightforward pricing and a support desk that answers. Order today, get it fast.','Specs, reviews and honest photos — decide for yourself before you spend.'],
    compliance:['Describe the product, not outcomes — no income, health or guaranteed-result framing.','Show promo terms (end date, limits) in the primary text or on the landing page.']};
}
function aiDemoAdsGoogle(inp){
  var offer=inp.offer||'your offer',kw=inp.keyword||'your keyword';
  function cut(s,n){s=s.replace(/\s+/g,' ').trim();return s.length>n?s.slice(0,n-1)+'\u2026':s;}
  var heads=[offer,kw,'Shop '+offer,'Best '+kw,offer+' on sale',kw+' guide','Compare '+kw,'Fast, tracked shipping','Free 30-day returns','Top-rated '+kw,'New: '+offer,kw+' deals','Why pros choose '+offer,offer+' in stock today','Limited stock — order'].map(function(h){return cut(h,30);});
  var descs=['Specs, reviews and honest photos for '+kw+'. Fast, tracked shipping and easy returns.','Compare '+kw+' options side by side. Clear pricing, no hidden fees, real buyer reviews.','Built for daily use — '+offer+' with free 30-day returns. Order while stock lasts.','Questions? Our desk answers fast. See '+kw+' specs, pricing and delivery options.'].map(function(d){return cut(d,90);});
  return {type:'adsGoogle',headline:'Responsive search ad for \u201c'+kw+'\u201d',sub:'Sample RSA — character limits enforced at 30 / 90 exactly as Google Ads trims them.',headlines:heads,descs:descs,
    notes:['All 15 headlines rotate in the ad slot — keep them mutually distinct.','Pin headline 1 only when it carries the brand name.','Descriptions serve two-at-a-time; lead with the strongest benefit.']};
}
function aiDemoMetaDesc(inp){
  var topic=inp.topic||'your page',kw=inp.keyword||topic;
  var items=[
    'A practical guide to '+topic+': what matters, what to skip, and where '+kw+' fits in.',
    'Everything about '+topic+' — explained without jargon, with '+kw+' covered end to end.',
    'Compare '+kw+' options in one place: specs, prices and honest trade-offs.',
    'New to '+topic+'? Start here — the short version plus the '+kw+' basics that matter.',
    'Direct answers about '+topic+' first, sources second, no fluff in between.'
  ].map(function(s){return s.length>155?s.slice(0,152)+'\u2026':s;});
  return {type:'metaDesc',headline:'5 meta descriptions for \u201c'+topic+'\u201d',sub:'Sample copy, length-safe against the ~155-character SERP cut-off.',items:items};
}
function aiDemoJsonld(inp){
  var about=inp.about||'the page',name=inp.name||'Sample Business',ty=inp.schemaType||'Article';
  var obj;
  if(ty==='Product'){obj={'@context':'https://schema.org','@type':'Product','name':name,'description':'Sample product description — replace with the real copy.','brand':{'@type':'Brand','name':name},'offers':{'@type':'Offer','price':'49.00','priceCurrency':'USD','availability':'https://schema.org/InStock'}};}
  else if(ty==='Article'){obj={'@context':'https://schema.org','@type':'Article','headline':about,'author':{'@type':'Person','name':'Sample Author'},'datePublished':'2026-12-04'};}
  else if(ty==='FAQPage'){obj={'@context':'https://schema.org','@type':'FAQPage','mainEntity':[{'@type':'Question','name':'Sample question one?','acceptedAnswer':{'@type':'Answer','text':'Sample answer one — replace with real copy.'}},{'@type':'Question','name':'Sample question two?','acceptedAnswer':{'@type':'Answer','text':'Sample answer two — replace with real copy.'}}]};}
  else if(ty==='LocalBusiness'){obj={'@context':'https://schema.org','@type':'LocalBusiness','name':name,'description':about,'address':{'@type':'PostalAddress','addressLocality':'Sample City','addressCountry':'US'}};}
  else if(ty==='HowTo'){obj={'@context':'https://schema.org','@type':'HowTo','name':about,'step':[1,2,3].map(function(n){return {'@type':'HowToStep','name':'Sample step '+n,'text':'Describe step '+n+' here.'};})};}
  else{obj={'@context':'https://schema.org','@type':'Event','name':about,'startDate':'2026-12-18','eventAttendanceMode':'https://schema.org/OfflineEventAttendanceMode','location':{'@type':'Place','name':name}};}
  return {type:'jsonld',headline:ty+' JSON-LD draft',sub:'Sample values are clearly marked — replace them, then validate in Google\u2019s Rich Results Test before shipping.',code:JSON.stringify(obj,null,2)};
}
function aiDemoFaq(inp){
  var p=inp.topic||'the topic';
  var qa=[
    ['What is '+p+'?','A short, direct definition goes here — 40–60 words that answer the question completely, because answer engines lift passages that resolve the query on their own.'],
    ['How do I get started with '+p+'?','List the first three concrete steps in order. Answer engines favor steps that stand alone without needing the surrounding page for context.'],
    ['How much does '+p+' cost?','State the pricing shape honestly (ranges, tiers or \u201cit depends\u201d with the deciding factors). Vague answers get skipped; concrete ones get quoted.'],
    ['How long does '+p+' take?','Give a realistic range and the two factors that move it. Time expectations are among the most-asked and least-answered questions.'],
    ['Is '+p+' right for beginners?','Answer yes or no with the one condition that changes it. Direct framing here wins the featured snippet more often than hedging.'],
    ['Where can I learn more about '+p+'?','Point to one next resource on the same site — this keeps the answer useful and the visit on your domain.']
  ];
  return {type:'faq',headline:'Answer-engine FAQ for \u201c'+p+'\u201d',sub:'Sample Q/A — live runs draft from your page content and real customer questions.',items:qa.map(function(x){return {q:x[0],a:x[1]};})};
}
function aiDemoProduct(inp){
  var prod=inp.product||'the product',feat=inp.features||'the key features you listed',tone=inp.tone||'Confident';
  return {type:'product',headline:'Product copy for \u201c'+prod+'\u201d',sub:'Sample copy in a '+tone.toLowerCase()+' tone — live runs draft from your real product data.',
    lead:prod+' — the short version for category pages and comparison shoppers.',
    body:'The '+prod+' is built around '+feat+'. Every choice — materials, finish, packaging — is made for people who will actually use it daily, not just unbox it once. Shipping is tracked, returns are straightforward, and the spec sheet says what the photos cannot.',
    bullets:['Built around '+feat,'Ships tracked; returns handled without a fight','Spec sheet matches what is in the box','Backed by a support desk that answers'],
    meta:{title:prod+' — specs, price and honest review',description:'The '+prod+' in one page: '+feat+'. See specs, reviews and current availability.'}};
}
function aiDemoCaptions(inp){
  var net=inp.network||'Facebook',t=inp.topic||'the update',promo=inp.promo?' '+inp.promo:'';
  var sets={
    'Facebook':['Here is what changed this week: '+t+'. Same promise as always — no hype, just the update.'+promo,'Quick one for the feed: '+t+'. Questions in the comments, answered honestly.'+promo],
    'Instagram':['One image, one idea: '+t+'.'+promo,'Behind the scenes of '+t+' — swipe for the details.'+promo],
    'LinkedIn':['The operational lesson inside '+t+', and what it changed about how we work.','Why we rebuilt '+t+' — the constraint that forced the redesign, in three lines.'],
    'X':[t+' — shipped. Details in the thread.','We rebuilt '+t+' this week. Here is the one-line version:'],
    'Threads':['Casual update: '+t+'. Ask anything in the replies.','Something we learned making '+t+' — thread below.'],
    'YouTube':['NEW: '+t+' (full walkthrough)',t+' — what we learned, on camera'],
    'Pinterest':['Pin save for later: '+t+' — the full guide on the site.',t+': ideas, setups and the checklist to start tonight.']
  };
  var tags=(net==='Instagram'||net==='Pinterest')?['#behindthescenes','#smallbusiness','#howto']:(net==='X'?[]:['#update']);
  var toneNote={'Facebook':'Warm and conversational — invite comments.','Instagram':'Visual-first: one idea per post.','LinkedIn':'Lead with the operational insight; keep hashtags minimal.','X':'Punchy and under 280 characters.','Threads':'Casual and human; reply-friendly.','YouTube':'Title and description framed for search intent.','Pinterest':'Keyword-rich — the board does the SEO.'}[net]||'';
  return {type:'captions',headline:'Captions for '+net,sub:'Sample captions in the native tone of '+net+' — live runs match your brand voice.',items:sets[net]||sets['Facebook'],hashtags:tags,toneNote:toneNote};
}
function aiDemoSubjects(inp){
  var goal=inp.goal||'the campaign';
  var items=['The '+goal+' note you asked for','A 2-minute idea for '+goal,goal+' — before the month turns','Can I borrow 90 seconds?','The honest version of '+goal,'What we changed about '+goal,'Your '+goal+' shortcut','This made '+goal+' simpler','One small favor (about '+goal+')','Last call: '+goal];
  return {type:'subjects',headline:'10 subject lines for \u201c'+goal+'\u201d',sub:'Sample lines with one shared preview text — live runs test against your list\u2019s open history.',items:items,preview:'Short preview text pairs with the subject — keep them complementary, not repetitive.'};
}
function aiDemoGbp(inp){
  var biz=inp.business||'the business',ty=(inp.ptype||'Offer').toUpperCase();
  return {type:'gbp',headline:'3 Google Business Profile posts for '+biz,sub:'Sample posts — live runs keep within GBP length limits and current feature rules.',
    posts:[
      {type:ty,text:'This month at '+biz+': the offer regulars ask about, framed plainly — what it includes, who it fits, and when it ends.',cta:'See the offer'},
      {type:'UPDATE',text:'A short operational update: what improved, what it means for walk-ins and bookings, and the one thing to know before you visit.',cta:'Learn more'},
      {type:'EVENT',text:'An upcoming date worth the calendar: what happens, who it suits, and how to reserve a spot without a phone call.',cta:'Reserve a spot'}
    ]};
}
function aiDemoClusters(inp){
  var kw=inp.seed||'your keyword',st=inp.siteType||'your site';
  function slug(s){return s.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'');}
  var defs=[
    [kw+' — the head term','/'+slug(kw)+'-guide',[kw,kw+' guide',kw+' explained','what is '+kw,kw+' basics']],
    [kw+' buying intent','/shop/'+slug(kw),['best '+kw,kw+' for sale','buy '+kw,kw+' price',kw+' reviews']],
    [kw+' how-to cluster','/guides/'+slug(kw)+'-how-to',['how to '+kw,kw+' tutorial',kw+' step by step',kw+' tips',kw+' mistakes']],
    [kw+' local / near-me','/locations/'+slug(kw),[kw+' near me',kw+' local',kw+' in stock',kw+' same day',kw+' nearby']]
  ];
  return {type:'clusters',headline:'4 clusters mapped to pages for '+st,sub:'Sample mapping — live runs reconcile the clusters against the pages you already rank for.',clusters:defs.map(function(d){return {name:d[0],page:d[1],terms:d[2]};})};
}
function aiDemoBrief(inp){
  var ti=inp.title||'the working title',kw=inp.keyword||'the primary keyword';
  return {type:'brief',headline:'Content brief: \u201c'+ti+'\u201d',sub:'Sample brief — live runs reconcile the outline against the current top-10 before you write.',
    h1:ti,
    h2:['What '+kw+' actually means (definition, no fluff)','The 3 decisions before you buy anything about '+kw,'Step-by-step: the '+kw+' workflow','Common '+kw+' mistakes and their fixes','Tools and setups we would recommend','FAQ — the questions searchers actually ask'],
    entities:[kw,'search intent','buyer journey','topical authority','internal linking','structured data'],
    links:['Link the pillar page from every cluster article','Link one product or commerce page from the workflow section','Link the FAQ block to the support knowledge base'],
    length:'1,400–1,800 words — a sample target; match the live top-10 median before publishing.',
    angle:'Answer the primary question in the first 60 words, then earn the scroll with the decision framework.'};
}
function aiDemoAngles(inp){
  var prod=inp.product||'the product',seg=inp.segment||'the audience';
  return {type:'angles',headline:'5 Meta audience angles for '+prod,sub:'Sample angles — live runs layer your ad account\u2019s learnings on top.',
    items:[
      {segment:'Budget-first first-timers',hook:'The honest entry point: everything needed, nothing decorative.',why:seg+' starting out buy on clarity, not polish.'},
      {segment:'Time-poor upgraders',hook:'Set it once, forget it — the '+prod+' that removes the daily friction.',why:'Upgraders pay for minutes saved, not features added.'},
      {segment:'Gift buyers',hook:'The gift that looks considered because it is: '+prod+', wrapped and shipped.',why:'Seasonal spikes reward offer framing over spec depth.'},
      {segment:'Researchers who verify',hook:'Full spec sheet, real reviews, no stock photos — decide for yourself.',why:'Skeptics convert when the evidence is up front.'},
      {segment:'Status-driven pros',hook:'The '+prod+' the pros quietly standardized on.',why:'Peer social proof outperforms discounts here.'}
    ]};
}
function aiDemoReplies(inp){
  var biz=inp.business||'the business',tone=inp.tone||'Warm';
  return {type:'replies',headline:'Review replies for '+biz+' ('+tone.toLowerCase()+' tone)',sub:'Sample replies — edit before posting; never paste responses unreviewed.',
    items:[
      {stars:'5 STARS',text:'Thank you for the kind words about '+biz+'! We are glad the visit went smoothly, and we have passed your note to the team — see you next time.'},
      {stars:'3 STARS',text:'Thanks for the balanced feedback about '+biz+'. You are right that the wait ran long that day; we have adjusted scheduling. We would value the chance to do better next visit.'},
      {stars:'1 STAR',text:'We are sorry this visit missed the mark at '+biz+'. That is not the standard we hold, and a manager would like to make it right — please reach out directly and we will follow up promptly.'}
    ]};
}

/* ---------- AI results rendering ---------- */
var AI_RES=null;
function renderAi(res,t,inputs,live){
  AI_RES={res:res,t:t,inputs:inputs};
  var badge=live?'<span class="demo-badge" style="border-color:var(--good);color:var(--good)">Live run — served by the Insightistic API</span>'
                :'<span class="demo-badge">Sample data · explore connected workflows in the Insightistic app</span>';
  var platLine='Platform: '+esc(inputs.platform||'—')+(inputs.network?' · Network: '+esc(inputs.network):'')+' · Cost: '+t.credits+' credit'+(t.credits===1?'':'s');
  var html=
  '<div class="res-top">'+
    '<div class="res-head"><span class="k">AI STUDIO · OUTPUT</span><h3>'+esc(res.headline||t.name)+'</h3><p>'+esc(res.sub||'')+'</p></div>'+
    '<div class="res-tools">'+badge+'</div>'+
  '</div>'+
  '<div class="toolbar"><span class="run-meta" style="align-self:center">'+platLine+'</span>'+
    '<span style="flex:1"></span>'+
    '<button class="cnt" id="aiCopyBtn" type="button">Copy output</button>'+
    '<button class="cnt" id="aiCsvBtn" type="button">Export CSV</button>'+
    '<button class="cnt" id="aiPrintBtn" type="button">Print</button>'+
  '</div>'+
  '<div class="ai-out">'+aiBodyHtml(res)+'</div>';
  var R=$('#aiResults');R.innerHTML=html;R.hidden=false;
  $('#aiCopyBtn').addEventListener('click',function(){copyText(aiPlainText(res,t,inputs)).then(function(){toast('Output copied','ok');});});
  $('#aiCsvBtn').addEventListener('click',function(){aiCsv(res,t);});
  $('#aiPrintBtn').addEventListener('click',function(){window.print();});
}
function aiBodyHtml(res){
  switch(res.type){
    case 'topics':return res.clusters.map(function(c){
      return '<div class="ai-cluster"><h4>'+esc(c.name)+'</h4><div class="meta"><span class="stpill verified">INTENT · '+esc(c.intent)+'</span><span class="stpill opportunity">SEASON · '+esc(c.season)+'</span></div><p class="ai-note">Ten angles:</p><ol class="ai-angles">'+c.angles.map(function(a){return '<li>'+esc(a)+'</li>';}).join('')+'</ol></div>';
    }).join('');
    case 'titles':return '<div class="ai-tlist">'+res.items.map(function(x,i){return '<div class="ai-trow"><b>'+(i+1)+'. '+esc(x.t)+'</b><span>Why it works — '+esc(x.why)+'</span></div>';}).join('')+'</div>';
    case 'adsMeta':return '<div class="ai-cluster"><h4>Primary texts (3)</h4>'+res.primary.map(function(p){return '<div class="ai-trow"><span>'+esc(p)+'</span></div>';}).join('')+'</div>'+
      '<div class="ai-cluster"><h4>Headlines (5)</h4><div class="ai-tablewrap"><table class="ai-table"><thead><tr><th>#</th><th>HEADLINE</th></tr></thead><tbody>'+res.headlines.map(function(h,i){return '<tr><td>'+(i+1)+'</td><td class="k">'+esc(h)+'</td></tr>';}).join('')+'</tbody></table></div></div>'+
      '<div class="ai-cluster"><h4>Descriptions</h4>'+res.descs.map(function(d){return '<div class="ai-trow"><span>'+esc(d)+'</span></div>';}).join('')+'</div>'+
      '<div class="why"><span><b>Compliance notes</b></span>'+res.compliance.map(function(c){return '<span>'+esc(c)+'</span>';}).join('')+'</div>';
    case 'adsGoogle':return '<div class="ai-cluster"><h4>Headlines — 15 × 30 characters</h4><div class="ai-tablewrap"><table class="ai-table"><thead><tr><th>#</th><th>HEADLINE</th><th>CHARS</th></tr></thead><tbody>'+res.headlines.map(function(h,i){return '<tr><td>'+(i+1)+'</td><td class="k">'+esc(h)+'</td><td>'+h.length+'</td></tr>';}).join('')+'</tbody></table></div></div>'+
      '<div class="ai-cluster"><h4>Descriptions — 4 × 90 characters</h4><div class="ai-tablewrap"><table class="ai-table"><thead><tr><th>#</th><th>DESCRIPTION</th><th>CHARS</th></tr></thead><tbody>'+res.descs.map(function(d,i){return '<tr><td>'+(i+1)+'</td><td class="k">'+esc(d)+'</td><td>'+d.length+'</td></tr>';}).join('')+'</tbody></table></div></div>'+
      '<div class="why"><span><b>Keyword-adapter notes</b></span>'+res.notes.map(function(n){return '<span>'+esc(n)+'</span>';}).join('')+'</div>';
    case 'metaDesc':return '<div class="ai-tlist">'+res.items.map(function(s,i){return '<div class="ai-trow"><b>'+(i+1)+'.</b><span>'+esc(s)+'</span><span class="ai-note">'+s.length+' characters</span></div>';}).join('')+'</div>';
    case 'jsonld':return '<pre class="ai-code">'+esc(res.code)+'</pre><p class="ai-note">'+esc(res.sub)+'</p>';
    case 'faq':return '<div class="ai-tlist">'+res.items.map(function(x){return '<div class="ai-trow"><b>'+esc(x.q)+'</b><span>'+esc(x.a)+'</span></div>';}).join('')+'</div>';
    case 'product':return '<div class="ai-cluster"><h4>'+esc(res.lead)+'</h4><p class="ai-note">Long description</p><p style="color:var(--muted);font-size:13.5px;margin:6px 0 10px">'+esc(res.body)+'</p><p class="ai-note">Scan bullets</p><ul class="ai-angles">'+res.bullets.map(function(b){return '<li>'+esc(b)+'</li>';}).join('')+'</ul></div>'+
      '<div class="vals"><div class="valbox"><div class="vl">SEO META TITLE</div><div class="vv">'+esc(res.meta.title)+'</div></div><div class="valbox"><div class="vl">SEO META DESCRIPTION</div><div class="vv">'+esc(res.meta.description)+'</div></div></div>';
    case 'captions':return '<p class="ai-note">'+esc(res.toneNote)+'</p><div class="ai-tlist">'+res.items.map(function(c,i){return '<div class="ai-trow"><span class="stpill verified">VARIANT '+(i+1)+'</span><b>'+esc(c)+'</b></div>';}).join('')+'</div>'+(res.hashtags&&res.hashtags.length?'<p class="ai-note">Hashtags: '+res.hashtags.map(esc).join(' ')+'</p>':'');
    case 'subjects':return '<div class="ai-tlist">'+res.items.map(function(s,i){return '<div class="ai-trow"><b>'+(i+1)+'. '+esc(s)+'</b></div>';}).join('')+'</div><div class="why"><span><b>Preview text</b> '+esc(res.preview)+'</span></div>';
    case 'gbp':return '<div class="ai-tlist">'+res.posts.map(function(p){return '<div class="ai-trow"><span class="stpill opportunity">'+esc(p.type)+'</span><span>'+esc(p.text)+'</span><span class="ai-note">CTA: '+esc(p.cta)+'</span></div>';}).join('')+'</div>';
    case 'clusters':return '<div class="ai-tablewrap"><table class="ai-table"><thead><tr><th>CLUSTER</th><th>TERMS (SAMPLE)</th><th>TARGET PAGE</th></tr></thead><tbody>'+res.clusters.map(function(c){return '<tr><td class="k">'+esc(c.name)+'</td><td>'+esc(c.terms.join(', '))+'</td><td class="mono">'+esc(c.page)+'</td></tr>';}).join('')+'</tbody></table></div>';
    case 'brief':return '<div class="vals"><div class="valbox"><div class="vl">H1</div><div class="vv">'+esc(res.h1)+'</div></div><div class="valbox"><div class="vl">LENGTH TARGET</div><div class="vv">'+esc(res.length)+'</div></div></div>'+
      '<div class="ai-cluster"><h4>H2 map</h4><ol class="ai-angles">'+res.h2.map(function(h){return '<li>'+esc(h)+'</li>';}).join('')+'</ol></div>'+
      '<div class="ai-cluster"><h4>Entities to cover</h4><p style="color:var(--muted);font-size:13px;margin:0">'+res.entities.map(esc).join(' · ')+'</p></div>'+
      '<div class="ai-cluster"><h4>Internal links</h4><ul class="ai-angles">'+res.links.map(function(l){return '<li>'+esc(l)+'</li>';}).join('')+'</ul></div>'+
      '<div class="why"><span><b>Angle</b> '+esc(res.angle)+'</span></div>';
    case 'angles':return '<div class="ai-tlist">'+res.items.map(function(a){return '<div class="ai-trow"><span class="stpill verified">'+esc(a.segment.toUpperCase())+'</span><b>'+esc(a.hook)+'</b><span>Why it lands — '+esc(a.why)+'</span></div>';}).join('')+'</div>';
    case 'replies':return '<div class="ai-tlist">'+res.items.map(function(r){return '<div class="ai-trow"><span class="stpill '+(r.stars==='5 STARS'?'pass':(r.stars==='3 STARS'?'opportunity':'critical'))+'">'+esc(r.stars)+'</span><span>'+esc(r.text)+'</span></div>';}).join('')+'</div>';
    default:return '<div class="ai-tlist">'+(res.items||[]).map(function(x){return '<div class="ai-trow"><span>'+esc(typeof x==='string'?x:JSON.stringify(x))+'</span></div>';}).join('')+'</div>';
  }
}
function aiPlainText(res,t,inputs){
  var L=['AI STUDIO — '+t.name,'Platform: '+(inputs.platform||'—')+(inputs.network?' / '+inputs.network:''),'(Sample data · explore connected workflows in the Insightistic app)',''];
  function push(x){L.push(x);}
  switch(res.type){
    case 'topics':res.clusters.forEach(function(c){push(c.name+' ['+c.intent+' · '+c.season+']');c.angles.forEach(function(a,i){push('  '+(i+1)+'. '+a);});push('');});break;
    case 'titles':res.items.forEach(function(x,i){push((i+1)+'. '+x.t);push('   why: '+x.why);});break;
    case 'adsMeta':push('PRIMARY TEXTS:');res.primary.forEach(function(p){push('  - '+p);});push('HEADLINES:');res.headlines.forEach(function(h){push('  - '+h);});push('DESCRIPTIONS:');res.descs.forEach(function(d){push('  - '+d);});push('COMPLIANCE:');res.compliance.forEach(function(c){push('  - '+c);});break;
    case 'adsGoogle':push('HEADLINES (30ch):');res.headlines.forEach(function(h,i){push('  '+(i+1)+'. '+h+' ('+h.length+')');});push('DESCRIPTIONS (90ch):');res.descs.forEach(function(d,i){push('  '+(i+1)+'. '+d+' ('+d.length+')');});push('NOTES:');res.notes.forEach(function(n){push('  - '+n);});break;
    case 'metaDesc':res.items.forEach(function(s,i){push((i+1)+'. '+s+' ('+s.length+' ch)');});break;
    case 'jsonld':push(res.code);break;
    case 'faq':res.items.forEach(function(x){push('Q: '+x.q);push('A: '+x.a);push('');});break;
    case 'product':push(res.lead);push('');push(res.body);push('');res.bullets.forEach(function(b){push('  - '+b);});push('');push('META TITLE: '+res.meta.title);push('META DESCRIPTION: '+res.meta.description);break;
    case 'captions':res.items.forEach(function(c,i){push('Variant '+(i+1)+': '+c);});if(res.hashtags&&res.hashtags.length)push('Hashtags: '+res.hashtags.join(' '));break;
    case 'subjects':res.items.forEach(function(s,i){push((i+1)+'. '+s);});push('Preview: '+res.preview);break;
    case 'gbp':res.posts.forEach(function(p){push('['+p.type+'] '+p.text);push('CTA: '+p.cta);push('');});break;
    case 'clusters':res.clusters.forEach(function(c){push(c.name+' → '+c.page);push('  terms: '+c.terms.join(', '));push('');});break;
    case 'brief':push('H1: '+res.h1);push('H2 map:');res.h2.forEach(function(h){push('  - '+h);});push('Entities: '+res.entities.join(', '));push('Internal links:');res.links.forEach(function(l){push('  - '+l);});push('Length: '+res.length);push('Angle: '+res.angle);break;
    case 'angles':res.items.forEach(function(a){push(a.segment+': '+a.hook);push('  why: '+a.why);});break;
    case 'replies':res.items.forEach(function(r){push('['+r.stars+'] '+r.text);push('');});break;
    default:push(res.headline||'');
  }
  return L.join('\n');
}
function aiCsv(res,t){
  var rows=null;
  if(res.type==='titles')rows=[['#','title','why it works']].concat(res.items.map(function(x,i){return [i+1,x.t,x.why];}));
  else if(res.type==='metaDesc'||res.type==='subjects')rows=[['#','text','characters']].concat(res.items.map(function(s,i){return [i+1,s,String(s.length)];}));
  else if(res.type==='faq')rows=[['#','question','answer']].concat(res.items.map(function(x,i){return [i+1,x.q,x.a];}));
  else if(res.type==='adsGoogle')rows=[['type','#','text','characters']].concat(res.headlines.map(function(h,i){return ['headline',i+1,h,h.length];}),res.descs.map(function(d,i){return ['description',i+1,d,d.length];}));
  else if(res.type==='adsMeta')rows=[['type','text']].concat(res.primary.map(function(p){return ['primary text',p];}),res.headlines.map(function(h){return ['headline',h];}),res.descs.map(function(d){return ['description',d];}));
  else if(res.type==='clusters')rows=[['cluster','terms','target page']].concat(res.clusters.map(function(c){return [c.name,c.terms.join(' | '),c.page];}));
  if(!rows){toast('This output copies as text — use Copy output for this type','warn');return;}
  var lines=rows.map(function(r){return r.map(function(c){return '"'+String(c).replace(/"/g,'""')+'"';}).join(',');});
  var blob=new Blob(['\ufeff'+lines.join('\r\n')],{type:'text/csv;charset=utf-8'}),a=document.createElement('a');
  a.href=URL.createObjectURL(blob);a.download='insightistic-'+t.id+'.csv';a.click();URL.revokeObjectURL(a.href);
  toast('CSV exported','ok');
}
function copyText(t){
  if(navigator.clipboard&&navigator.clipboard.writeText)return navigator.clipboard.writeText(t);
  return new Promise(function(res){var ta=document.createElement('textarea');ta.value=t;document.body.appendChild(ta);ta.select();try{document.execCommand('copy')}catch(e){}ta.remove();res();});
}

/* feature cards (site audit, keyword finder, local ranking, AI visibility) → detail modal.
   These four reconciliation checks live in the connected app; the free desk on this
   page became the AI Studio, so the modal now points there. */
var DESK_LEGACY={
  audit:{label:'Site audit',kick:'TECHNICAL SEO',
    checks:['Response codes & redirects','Title & meta description','H1 structure','Image alt coverage','Canonical tags','LCP field data','Schema presence','Internal links'],
    detail:'The site audit crawls the pages you point it at and reconciles each technical signal against best practice. In the live product this is the same engine behind dashboard/site-health: response codes, titles, H1 structure, alt coverage, canonicals, LCP, schema and internal links — each finding scored by impact with its evidence attached.'},
  keywords:{label:'Keyword finder',kick:'AGENT JOLLEY',
    checks:['Query clusters','Winnable page-2 terms','CTR-gap queries','Cannibalization risk','Long-tail questions','Seasonality flags','Competitor overlap','Intent mapping'],
    detail:'Keyword Miner groups the queries your site already touches and marks the winnable ones: striking-distance positions, CTR gaps and cannibalization. In the live product it is the Opportunities explorer on dashboard/seo; Agent JOLLEY annotates which cluster deserves the next hour of work.'},
  local:{label:'Local ranking',kick:'MAPS + REVIEWS',
    checks:['NAP consistency','GBP categories','Review velocity','Rating response rate','Local landing pages','Maps pack distance','Citations','Photo freshness'],
    detail:'Local Rank Check reconciles your maps-side presence: Google Business Profile categories, review velocity and response rate, NAP consistency, citations and how far you sit from the maps pack for the keyword and city you enter.'},
  ai:{label:'AI visibility',kick:'AI ANSWERS',
    checks:['Branded prompts','Comparison prompts','Buying prompts','Citation share','Competitor presence','Snippet readiness','Content freshness','Source quality'],
    detail:'AI Next Move asks the prompt set an AI answer engine would face and reconciles who gets cited: you, a competitor, or nobody. The live product tracks this continuously on dashboard/visibility; the tool gives you the one-move summary.'}
};
$$('[data-tool-link]').forEach(function(card){
  function open(){
    var t=card.getAttribute('data-tool-link'),m=DESK_LEGACY[t];if(!m)return;
    $('#mToolKick').textContent=m.kick+' · INSIGHTISTIC FEATURE';
    $('#mToolTitle').textContent=m.label;
    $('#mToolBody').innerHTML='<p style="color:var(--muted)">'+esc(m.detail)+'</p><div class="previews" style="margin:0"><div class="pv"><div class="pl">CHECKS INCLUDED IN THE APP</div><ul>'+m.checks.map(function(c){return '<li>'+esc(c)+'</li>';}).join('')+'</ul></div><div class="pv"><div class="pl">WHERE TO RUN IT</div><ul><li>The free AI drafting tools are in the AI Studio below</li><li>3 free runs a day, no account needed</li><li>Full live checks run inside the connected dashboard</li><li>Live AI runs need the API endpoint adapter</li></ul></div></div>';
    openModal('mTool');
  }
  card.addEventListener('click',open);
  card.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();open();}});
});

/* ---------- FAQ accordion ---------- */
$$('#faqList .qa button').forEach(function(b){
  b.addEventListener('click',function(){
    var qa=b.closest('.qa'),o=qa.classList.toggle('open');
    b.setAttribute('aria-expanded',String(o));
    qa.querySelector('.aa').style.maxHeight=o?qa.querySelector('.aa').scrollHeight+'px':'0px';
  });
});

/* ---------- article lightbox (chained prev/next, sticky close) ---------- */
var ARTICLES=[
 {t:'Why reconciliation beats another dashboard',b:'<p class="lb-drop">A dashboard answers “what happened”. A reconciliation answers “what was supposed to happen, what actually happened, and what closes the gap” — with the source attached to every number. That difference is the whole product.</p><p>Traditional dashboards optimize for coverage: more charts, more metrics, more tabs. But coverage is not decision-making. When an operator opens a dashboard, they are really asking one question: <em>what should I do next, and can I defend it?</em></p><div class="pullquote">“Evidence-first is not a slogan. It is the review trail.”</div><p>Reconciliation starts from the target. Each signal — search, store, site health, AI answers — is compared against the expectation, scored by impact and confidence, and written into a brief a human can approve. The chart is never the deliverable; the decision is.</p>'},
 {t:'How Agent JOLLEY cites its evidence',b:'<p class="lb-drop">Every answer Agent JOLLEY writes carries its sources: which connector it read, which date range, which query sample. If the evidence does not support a claim, the claim does not ship.</p><p>This is enforced in the product\u2019s design, not by policy alone. When an AI provider fails mid-answer, JOLLEY retries silently, and if it still cannot answer, the interface shows a calm pill with a Try again button — never a raw technical error. The failure stays in the logs; the conversation stays trustworthy.</p><p>Approval is the second half of the contract. JOLLEY drafts; you approve. Nothing changes on your site without an explicit yes, and every approved change is applied by the WordPress plugin with rollback and an audit log.</p>'},
 {t:'Approval gates: automation you can defend',b:'<p class="lb-drop">Automation fails in public when nobody designed the gate. The gate is the product: who may act, on what scope, with what evidence, and how it gets undone.</p><p>Insightistic\u2019s automation studio proposes, never acts. A proposal arrives in your review queue with the diff it intends to make and the evidence that motivated it. Approve, and the change runs through the plugin with a signed job, a snapshot, and one-click rollback. Reject, and the proposal is archived with your reason.</p><p>The result is automation a manager can defend in a Monday meeting — because the trail of who knew what, and who approved what, is the interface.</p>'}
];
var lbIdx=0;
function openArticle(i){
  lbIdx=(i+ARTICLES.length)%ARTICLES.length;
  var a=ARTICLES[lbIdx];
  $('#mArticleBody').innerHTML='<div style="padding:26px 30px 6px"><span class="kicker">KNOWLEDGE · '+(lbIdx+1)+' / '+ARTICLES.length+'</span><h3 id="mArticleTitle" style="font-size:26px;margin-top:10px">'+esc(a.t)+'</h3></div><div style="padding:0 30px 26px">'+a.b+'</div>';
  var ov=$('#mArticle');ov.scrollTop=0;
  if(!ov.classList.contains('open'))openModal('mArticle');
}
$('#lbPrev').addEventListener('click',function(){openArticle(lbIdx-1);});
$('#lbNext').addEventListener('click',function(){openArticle(lbIdx+1);});
$$('[data-article]').forEach(function(c){c.addEventListener('click',function(){openArticle(parseInt(c.getAttribute('data-article'),10));});});



/* ============================================================
   LOGIN — constellation canvas + floating labels + staged submit.
   Shared by the login modal and the #login section. Demo only.
   ============================================================ */
function Constellation(canvas){
  var ctx=canvas.getContext('2d');if(!ctx)return {start:function(){},stop:function(){}};
  var P=[],raf=null,visible=true;
  function size(){
    var r=canvas.getBoundingClientRect();
    canvas.width=Math.max(300,r.width);canvas.height=Math.max(200,r.height);
  }
  function init(){
    size();P=[];
    var n=Math.round(canvas.width/12);
    for(var i=0;i<n;i++)P.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,vx:(Math.random()-.5)*.35,vy:(Math.random()-.5)*.35,r:Math.random()*1.6+.8});
  }
  function accent(){return getComputedStyle(document.documentElement).getPropertyValue('--accent-2').trim()||'#9FE7EA';}
  function frame(){
    if(!visible){raf=requestAnimationFrame(frame);return;}
    ctx.clearRect(0,0,canvas.width,canvas.height);
    var col=accent();
    for(var i=0;i<P.length;i++){
      var p=P[i];p.x+=p.vx;p.y+=p.vy;
      if(p.x<0||p.x>canvas.width)p.vx*=-1;
      if(p.y<0||p.y>canvas.height)p.vy*=-1;
      ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,7);ctx.fillStyle=col;ctx.globalAlpha=.7;ctx.fill();ctx.globalAlpha=1;
      for(var j=i+1;j<P.length;j++){
        var q=P[j],dx=p.x-q.x,dy=p.y-q.y,d=dx*dx+dy*dy;
        if(d<8100){ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(q.x,q.y);ctx.strokeStyle=col;ctx.globalAlpha=(1-Math.sqrt(d)/90)*.35;ctx.stroke();ctx.globalAlpha=1;}
      }
    }
    raf=requestAnimationFrame(frame);
  }
  function start(){if(reduced()||motionOff()||!canvas.getClientRects().length)return;init();if(!raf)raf=requestAnimationFrame(frame);}
  function stop(){if(raf){cancelAnimationFrame(raf);raf=null;}}
  document.addEventListener('visibilitychange',function(){visible=!document.hidden;});
  window.addEventListener('resize',function(){stop();start();});
  return {start:start,stop:stop};
}
var constellations=$$('[data-constellation]').map(function(c){return {c:c,inst:Constellation(c)};});
function startConstellations(scope){constellations.forEach(function(x){if(scope.contains(x.c))x.inst.start();});}
function stopConstellations(scope){constellations.forEach(function(x){if(scope.contains(x.c))x.inst.stop();});}
/* start the section canvas when scrolled into view */
(function(){
  var sec=$('#login');if(!sec)return;
  if('IntersectionObserver' in window){
    var io3=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){startConstellations(sec);io3.disconnect();}});},{threshold:.2});
    io3.observe(sec);
  }else startConstellations(sec);
})();


renderAiFeatured();renderAiCards();selectAiTool('trendy-topic-finder',false);syncAI();loadAiCatalog();
if(reduced()||motionOff()){gPlaying=false;}
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
