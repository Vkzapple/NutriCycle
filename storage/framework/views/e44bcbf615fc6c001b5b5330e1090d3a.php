<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NutriCycle</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<!-- Lenis smooth scroll -->
<script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root {
  /* Palette - Light */
  --bg:         #F5F2EB;
  --bg2:        #EDE9DF;
  --bg3:        #E4DFD3;
  --surface:    #FFFFFF;
  --surface2:   #FAFAF7;
  --ink:        #16120B;
  --ink2:       #4A4236;
  --ink3:       #9A907E;
  --ink4:       #C4BBAA;
  --border:     rgba(22,18,11,.07);
  --border2:    rgba(22,18,11,.13);
  --border3:    rgba(22,18,11,.22);
  /* Brand */
  --leaf:       #2A6840;
  --leaf-h:     #1E5030;
  --leaf-l:     #3D8F58;
  --leaf-x:     #C5E8D0;
  --leaf-xx:    #EAF7EE;
  --gold:       #B87A1A;
  --gold-l:     #D4922A;
  --gold-x:     #FAE8C0;
  --gold-xx:    #FDF5E6;
  --rust:       #B83A2A;
  --rust-xx:    #FAEAE8;
  --blue:       #1A5A8A;
  --blue-xx:    #E8F2FA;
  --teal:       #147A6A;
  --teal-xx:    #E8F7F4;
  --sh-sm:      0 2px 8px rgba(22,18,11,.06);
  --sh-md:      0 4px 24px rgba(22,18,11,.09);
  --sh-lg:      0 12px 48px rgba(22,18,11,.14);
  --sh-xl:      0 24px 80px rgba(22,18,11,.18);
  --r:8px; --r2:12px; --r3:18px; --r4:24px; --r5:32px;
  --serif: 'Instrument Serif', Georgia, serif;
  --sans:  'Outfit', sans-serif;
  --mono:  'JetBrains Mono', monospace;
  --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
  --ease-in-out: cubic-bezier(0.45, 0, 0.15, 1);
}

[data-theme="dark"] {
  --bg:         #0F0D09;
  --bg2:        #161309;
  --bg3:        #1D1A11;
  --surface:    #1A1710;
  --surface2:   #221F16;
  --ink:        #F2EEE4;
  --ink2:       #C8BFA8;
  --ink3:       #7A7060;
  --ink4:       #4A4234;
  --border:     rgba(242,238,228,.07);
  --border2:    rgba(242,238,228,.12);
  --border3:    rgba(242,238,228,.20);
  --leaf:       #4AB870;
  --leaf-h:     #5CD080;
  --leaf-l:     #3A9458;
  --leaf-x:     rgba(74,184,112,.18);
  --leaf-xx:    rgba(74,184,112,.08);
  --gold:       #D4A040;
  --gold-l:     #E8B850;
  --gold-x:     rgba(212,160,64,.18);
  --gold-xx:    rgba(212,160,64,.08);
  --rust:       #E05A48;
  --rust-xx:    rgba(224,90,72,.08);
  --blue:       #4A8EC8;
  --blue-xx:    rgba(74,142,200,.08);
  --teal:       #3AB8A0;
  --teal-xx:    rgba(58,184,160,.08);
  --sh-sm:      0 2px 8px rgba(0,0,0,.3);
  --sh-md:      0 4px 24px rgba(0,0,0,.4);
  --sh-lg:      0 12px 48px rgba(0,0,0,.5);
  --sh-xl:      0 24px 80px rgba(0,0,0,.6);
}

html { scroll-behavior: auto; font-size: 16px; }
body {
  background: var(--bg);
  color: var(--ink);
  font-family: var(--sans);
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
  overflow-x: hidden;
  transition: background .3s var(--ease-out), color .3s var(--ease-out);
}
::selection { background: var(--leaf-x); color: var(--leaf); }

.view { display: none !important; }
.view.on { display: block !important; }
#view-dash.on {
  display: grid !important;
  grid-template-columns: 252px 1fr;
  min-height: 100vh;
}

#main-nav {
  position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
  padding: 0 52px; height: 68px;
  display: flex; align-items: center; justify-content: space-between;
  transition: all .4s var(--ease-out);
}
#main-nav.scrolled {
  background: rgba(245,242,235,.88);
  backdrop-filter: blur(20px) saturate(180%);
  border-bottom: 1px solid var(--border);
  box-shadow: var(--sh-sm);
}
[data-theme="dark"] #main-nav.scrolled {
  background: rgba(15,13,9,.88);
}

.nav-logo {
  display: flex; align-items: center; gap: 10px;
  text-decoration: none; flex-shrink: 0;
}
.nav-logo-icon {
  width: 36px; height: 36px; border-radius: 10px;
  background: var(--leaf);
  display: flex; align-items: center; justify-content: center;
  position: relative; overflow: hidden;
  transition: transform .2s var(--ease-out);
}
.nav-logo-icon::after {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(255,255,255,.2) 0%, transparent 60%);
}
.nav-logo-icon svg { width: 18px; height: 18px; color: #fff; position: relative; z-index: 1; }
.nav-logo:hover .nav-logo-icon { transform: rotate(-8deg) scale(1.05); }
.nav-logo-name {
  font-family: var(--serif); font-size: 20px; color: var(--ink);
  letter-spacing: -.3px; transition: color .2s;
}
.nav-logo-name em { font-style: italic; color: var(--leaf); }

.nav-links { display: flex; align-items: center; gap: 36px; }
.nav-links a {
  color: var(--ink2); text-decoration: none; font-size: 14px; font-weight: 500;
  position: relative; padding-bottom: 2px;
  transition: color .2s;
}
.nav-links a::after {
  content: '';
  position: absolute; bottom: -2px; left: 0; right: 100%;
  height: 1.5px; background: var(--leaf);
  transition: right .3s var(--ease-out);
}
.nav-links a:hover, .nav-links a.active { color: var(--leaf); }
.nav-links a.active::after, .nav-links a:hover::after { right: 0; }

.nav-actions { display: flex; gap: 10px; align-items: center; }
.nav-theme {
  width: 38px; height: 38px; border-radius: var(--r);
  border: 1px solid var(--border2); background: var(--surface2);
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; transition: all .2s; color: var(--ink2);
}
.nav-theme:hover { background: var(--bg2); color: var(--ink); border-color: var(--border3); }
.nav-theme svg { width: 16px; height: 16px; }

.btn {
  display: inline-flex; align-items: center; gap: 8px;
  padding: 10px 20px; border-radius: var(--r);
  font-size: 14px; font-weight: 600; cursor: pointer;
  transition: all .2s var(--ease-out); border: none;
  font-family: var(--sans); text-decoration: none;
  letter-spacing: -.1px; white-space: nowrap;
  position: relative; overflow: hidden;
}
.btn::before {
  content: '';
  position: absolute; inset: 0;
  background: rgba(255,255,255,.1);
  opacity: 0; transition: opacity .15s;
}
.btn:hover::before { opacity: 1; }
.btn-primary {
  background: var(--leaf); color: #fff;
  box-shadow: 0 1px 0 rgba(0,0,0,.15), inset 0 1px 0 rgba(255,255,255,.1);
}
.btn-primary:hover { background: var(--leaf-h); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(42,104,64,.3), 0 1px 0 rgba(0,0,0,.15); }
.btn-primary:active { transform: translateY(0); }
.btn-outline { background: transparent; color: var(--ink); border: 1.5px solid var(--border2); }
.btn-outline:hover { background: var(--surface); border-color: var(--leaf); color: var(--leaf); transform: translateY(-1px); }
.btn-ghost { background: transparent; color: var(--ink2); border: 1px solid var(--border); }
.btn-ghost:hover { background: var(--bg2); color: var(--ink); border-color: var(--border2); }
.btn-danger { background: transparent; color: var(--rust); border: 1px solid rgba(184,58,42,.2); }
.btn-danger:hover { background: var(--rust-xx); }
.btn-confirm { background: var(--leaf-xx); color: var(--leaf); border: 1px solid var(--leaf-x); }
.btn-confirm:hover { background: var(--leaf-x); transform: translateY(-1px); }
.btn-sm { padding: 6px 12px; font-size: 12.5px; }
.btn-lg { padding: 14px 28px; font-size: 15px; }
.btn-xl { padding: 16px 36px; font-size: 16px; border-radius: var(--r2); }

.hero {
  min-height: 100vh;
  display: grid; place-items: center;
  padding: 130px 52px 80px;
  position: relative; overflow: hidden;
}

/* Grain texture overlay */
.hero::before {
  content: '';
  position: absolute; inset: 0; z-index: 0;
  opacity: .04;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
  background-size: 200px;
}

.hero-orb {
  position: absolute; border-radius: 50%;
  filter: blur(80px); pointer-events: none;
}
.hero-orb-1 {
  width: 600px; height: 600px;
  top: -100px; right: -100px;
  background: radial-gradient(circle, rgba(42,104,64,.18) 0%, transparent 70%);
}
.hero-orb-2 {
  width: 400px; height: 400px;
  bottom: -50px; left: -50px;
  background: radial-gradient(circle, rgba(184,122,26,.12) 0%, transparent 70%);
}
.hero-orb-3 {
  width: 300px; height: 300px;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  background: radial-gradient(circle, rgba(42,104,64,.06) 0%, transparent 70%);
}

.hero-inner {
  max-width: 1160px; width: 100%; margin: 0 auto;
  display: grid; grid-template-columns: 1.1fr 1fr;
  gap: 80px; align-items: center;
  position: relative; z-index: 1;
}

.hero-label {
  display: inline-flex; align-items: center; gap: 8px;
  background: var(--leaf-xx); border: 1px solid var(--leaf-x);
  border-radius: 100px; padding: 5px 14px 5px 8px;
  font-size: 12px; font-weight: 600; color: var(--leaf);
  letter-spacing: .04em; text-transform: uppercase;
  margin-bottom: 28px;
  opacity: 0; /* GSAP will animate */
}
.hero-label-dot {
  width: 20px; height: 20px; border-radius: 50%;
  background: var(--leaf);
  display: flex; align-items: center; justify-content: center;
}
.hero-label-dot svg { width: 10px; height: 10px; color: #fff; }

.hero-title {
  font-family: var(--serif);
  font-size: clamp(44px, 5.5vw, 76px);
  font-weight: 400;
  line-height: 1.05;
  letter-spacing: -1px;
  color: var(--ink);
  margin-bottom: 24px;
  opacity: 0;
}
.hero-title .italic { font-style: italic; color: var(--leaf); }

.hero-sub {
  font-size: 16px; color: var(--ink2); line-height: 1.8;
  margin-bottom: 40px; font-weight: 300; max-width: 480px;
  opacity: 0;
}
.hero-sub strong { color: var(--ink); font-weight: 600; }

.hero-actions { display: flex; gap: 12px; flex-wrap: wrap; opacity: 0; }

.hero-visual {
  position: relative;
  opacity: 0; transform: translateY(30px);
}
.hero-card {
  background: var(--surface);
  border: 1px solid var(--border2);
  border-radius: var(--r4);
  overflow: hidden;
  box-shadow: var(--sh-xl);
}
.hero-card-bar {
  background: var(--leaf); padding: 14px 20px;
  display: flex; align-items: center; gap: 10px;
}
.hero-card-dots { display: flex; gap: 5px; }
.hero-card-dots span {
  width: 10px; height: 10px; border-radius: 50%;
  background: rgba(255,255,255,.3);
  transition: background .2s;
}
.hero-card-dots span:first-child:hover { background: #FF6057; }
.hero-card-dots span:nth-child(2):hover { background: #FEBC2E; }
.hero-card-dots span:nth-child(3):hover { background: #27C840; }
.hero-card-label {
  font-size: 11px; font-weight: 700; color: rgba(255,255,255,.7);
  letter-spacing: .06em; text-transform: uppercase; margin-left: 4px;
  flex: 1;
}
.hero-card-badge {
  font-size: 10px; font-weight: 700; padding: 3px 10px;
  border-radius: 100px; background: rgba(255,255,255,.2);
  color: rgba(255,255,255,.9);
}
.hero-card-body { padding: 18px; }
.hero-rank-row {
  display: flex; align-items: center; gap: 12px;
  padding: 10px 12px; border-radius: var(--r);
  border: 1px solid var(--border);
  margin-bottom: 8px; background: var(--bg);
  transition: all .2s; cursor: default;
}
.hero-rank-row:hover { border-color: var(--leaf-x); background: var(--leaf-xx); transform: translateX(4px); }
.hero-rank-row:last-child { margin-bottom: 0; }
.rn-bubble {
  width: 30px; height: 30px; border-radius: 8px;
  display: flex; align-items: center; justify-content: center;
  font-size: 12px; font-weight: 700; font-family: var(--mono);
  flex-shrink: 0;
}
.rn1 { background: rgba(184,122,26,.12); color: var(--gold); border: 1px solid rgba(184,122,26,.2); }
.rn2 { background: rgba(120,130,140,.1); color: #7A8A9A; border: 1px solid rgba(120,130,140,.15); }
.rn3 { background: var(--leaf-xx); color: var(--leaf); border: 1px solid var(--leaf-x); }
.rnn { background: var(--bg2); color: var(--ink3); border: 1px solid var(--border); }
.hero-rank-info { flex: 1; min-width: 0; }
.hero-rank-name { font-size: 12.5px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.hero-rank-sub { font-size: 11px; color: var(--ink3); margin-top: 1px; }
.hero-rank-score { text-align: right; flex-shrink: 0; }
.score-num { font-family: var(--mono); font-size: 12.5px; font-weight: 500; color: var(--leaf); }
.score-bar { height: 3px; background: var(--bg3); border-radius: 2px; margin-top: 4px; width: 56px; overflow: hidden; }
.score-fill { height: 100%; background: linear-gradient(90deg, var(--leaf), var(--leaf-l)); border-radius: 2px; }
.ptag { font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 100px; margin-left: 8px; flex-shrink: 0; }
.pt1 { background: var(--rust-xx); color: var(--rust); }
.pt2 { background: var(--gold-xx); color: var(--gold); }
.pt3 { background: var(--leaf-xx); color: var(--leaf); }

.hero-insight {
  margin-top: 12px; padding: 11px 14px;
  background: var(--leaf-xx); border: 1px solid var(--leaf-x);
  border-radius: var(--r); font-size: 12px;
}
.hero-insight-title { font-weight: 700; color: var(--leaf); margin-bottom: 2px; }
.hero-insight-msg { color: var(--ink2); line-height: 1.5; }

.hero-float {
  position: absolute; right: -24px; top: -24px;
  background: var(--surface); border: 1px solid var(--border2);
  border-radius: var(--r2); padding: 14px 18px;
  box-shadow: var(--sh-md); min-width: 160px;
  animation: heroFloat 4s ease-in-out infinite;
}
@keyframes heroFloat {
  0%, 100% { transform: translateY(0) rotate(-1deg); }
  50% { transform: translateY(-8px) rotate(1deg); }
}
.hero-float-v { font-family: var(--serif); font-size: 28px; font-weight: 400; color: var(--leaf); line-height: 1; }
.hero-float-l { font-size: 11px; color: var(--ink3); margin-top: 3px; }

.ticker {
  background: var(--ink); padding: 16px 0;
  overflow: hidden; position: relative; white-space: nowrap;
}
.ticker-track {
  display: inline-flex; gap: 0;
  animation: ticker 25s linear infinite;
}
@keyframes ticker {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
.ticker-item {
  display: inline-flex; align-items: center; gap: 12px;
  padding: 0 40px; color: rgba(255,255,255,.5);
  font-size: 13px; font-weight: 500; letter-spacing: .03em;
}
.ticker-item strong { color: rgba(255,255,255,.9); font-weight: 600; }
.ticker-sep { color: var(--leaf); font-size: 18px; opacity: .6; }

.container { max-width: 1160px; margin: 0 auto; padding: 0 52px; }
.section { padding: 110px 0; }

.section-label {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 11px; font-weight: 700; letter-spacing: .1em;
  text-transform: uppercase; color: var(--leaf);
  margin-bottom: 16px;
}
.section-label::before {
  content: '';
  width: 24px; height: 1.5px;
  background: var(--leaf); display: block;
}
.section-title {
  font-family: var(--serif);
  font-size: clamp(32px, 4vw, 52px);
  font-weight: 400; letter-spacing: -1px;
  color: var(--ink); line-height: 1.1;
  margin-bottom: 20px;
}
.section-title em { font-style: italic; color: var(--leaf); }
.section-sub {
  font-size: 16px; color: var(--ink2); max-width: 560px;
  line-height: 1.75; font-weight: 300;
}
.text-c { text-align: center; }
.text-c .section-sub { margin: 0 auto; }

[data-reveal] {
  opacity: 0;
  transform: translateY(40px);
  transition: opacity .8s var(--ease-out), transform .8s var(--ease-out);
}
[data-reveal].revealed {
  opacity: 1;
  transform: translateY(0);
}
[data-reveal-delay="1"] { transition-delay: .1s; }
[data-reveal-delay="2"] { transition-delay: .2s; }
[data-reveal-delay="3"] { transition-delay: .3s; }
[data-reveal-delay="4"] { transition-delay: .4s; }
[data-reveal-delay="5"] { transition-delay: .5s; }

.how-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 0; margin-top: 64px;
  position: relative;
}
.how-grid::before {
  content: ''; position: absolute;
  top: 28px; left: 10%; right: 10%;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--leaf-x), var(--leaf), var(--leaf-x), transparent);
}
.how-step {
  text-align: center; padding: 0 14px;
  position: relative; z-index: 1;
}
.how-num {
  width: 56px; height: 56px; border-radius: 50%;
  background: var(--surface); border: 2px solid var(--border2);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 20px;
  font-family: var(--mono); font-size: 16px; font-weight: 700;
  color: var(--ink3); box-shadow: 0 0 0 8px var(--bg);
  transition: all .3s var(--ease-out);
}
.how-step:hover .how-num,
.how-step.active .how-num {
  background: var(--leaf); color: #fff;
  border-color: var(--leaf);
  box-shadow: 0 0 0 8px var(--leaf-xx), 0 8px 24px rgba(42,104,64,.3);
  transform: scale(1.1);
}
.how-step-title { font-size: 13px; font-weight: 700; color: var(--ink); margin-bottom: 6px; }
.how-step-desc { font-size: 12px; color: var(--ink3); line-height: 1.6; }

.tech-bg {
  background: var(--ink);
  padding: 110px 0; overflow: hidden; position: relative;
}
.tech-bg::before {
  content: '';
  position: absolute; inset: 0;
  background-image: radial-gradient(ellipse 60% 40% at 80% 50%, rgba(42,104,64,.15) 0%, transparent 60%);
}
.tech-title-inv { font-family: var(--serif); font-size: clamp(32px,4vw,52px); font-weight: 400; letter-spacing: -1px; color: #fff; line-height: 1.1; margin-bottom: 20px; }
.tech-title-inv em { font-style: italic; color: rgba(74,184,112,1); }
.tech-sub-inv { font-size: 15px; color: rgba(255,255,255,.45); max-width: 480px; line-height: 1.75; font-weight: 300; margin: 0 auto; }
.tech-cards { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; margin-top: 60px; position: relative; z-index: 1; }
.tech-card {
  background: rgba(255,255,255,.04);
  border: 1px solid rgba(255,255,255,.08);
  border-radius: var(--r3); padding: 30px;
  transition: all .3s var(--ease-out);
  position: relative; overflow: hidden;
}
.tech-card::before {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(255,255,255,.04) 0%, transparent 60%);
  opacity: 0; transition: opacity .3s;
}
.tech-card:hover { border-color: rgba(255,255,255,.16); transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,.3); }
.tech-card:hover::before { opacity: 1; }
.tc-tag {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 10px; font-weight: 700; letter-spacing: .1em;
  text-transform: uppercase; padding: 4px 12px;
  border-radius: 100px; margin-bottom: 16px;
}
.tc-green { background: rgba(74,184,112,.2); color: #7ED4A0; }
.tc-gold { background: rgba(212,160,64,.2); color: #E8C060; }
.tc-blue { background: rgba(74,142,200,.2); color: #80B8E8; }
.tc-title { font-family: var(--serif); font-size: 24px; color: #fff; margin-bottom: 12px; letter-spacing: -.3px; }
.tc-desc { font-size: 13.5px; color: rgba(255,255,255,.45); line-height: 1.75; font-weight: 300; }
.tc-formula {
  margin-top: 20px; padding: 16px;
  background: rgba(255,255,255,.04); border-radius: var(--r);
  border: 1px solid rgba(255,255,255,.06);
  font-family: var(--mono); font-size: 13px;
}
.tc-crit { margin-top: 18px; display: flex; flex-direction: column; gap: 7px; }
.tc-crit-row { display: flex; align-items: center; gap: 9px; }
.tc-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.tc-crit-lbl { font-size: 12.5px; color: rgba(255,255,255,.45); }
.tc-badge {
  margin-left: auto; font-size: 9.5px; font-weight: 700;
  padding: 2px 8px; border-radius: 100px; flex-shrink: 0;
}

.impact-cards { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; margin-top: 60px; }
.impact-card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--r3); padding: 32px;
  position: relative; overflow: hidden;
  transition: all .3s var(--ease-out);
}
.impact-card:hover { transform: translateY(-6px); box-shadow: var(--sh-lg); border-color: var(--border2); }
.impact-card::after {
  content: '';
  position: absolute; bottom: 0; left: 0; right: 0;
  height: 3px;
}
.ic-env::after { background: linear-gradient(90deg, var(--leaf), var(--leaf-l)); }
.ic-soc::after { background: linear-gradient(90deg, var(--gold), var(--gold-l)); }
.ic-eco::after { background: linear-gradient(90deg, var(--blue), #4AAAE8); }
.impact-icon {
  width: 52px; height: 52px; border-radius: var(--r2);
  display: flex; align-items: center; justify-content: center;
  margin-bottom: 24px;
}
.ii-env { background: var(--leaf-xx); }
.ii-soc { background: var(--gold-xx); }
.ii-eco { background: var(--blue-xx); }
.impact-icon svg { width: 24px; height: 24px; }
.impact-num {
  font-family: var(--serif); font-size: 48px;
  font-weight: 400; letter-spacing: -2px; line-height: 1;
  margin-bottom: 10px;
}
.in-env { color: var(--leaf); }
.in-soc { color: var(--gold); }
.in-eco { color: var(--blue); }
.impact-title { font-size: 16px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
.impact-desc { font-size: 13.5px; color: var(--ink2); line-height: 1.65; }

.cta-wrap {
  background: var(--leaf);
  padding: 110px 0; position: relative; overflow: hidden;
}
.cta-wrap::before {
  content: '';
  position: absolute; inset: 0;
  background: radial-gradient(ellipse 50% 80% at 50% -10%, rgba(255,255,255,.15) 0%, transparent 60%);
}
.cta-wrap::after {
  content: '';
  position: absolute; inset: 0; opacity: .04;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
  background-size: 200px;
}
.cta-inner { text-align: center; position: relative; z-index: 1; }
.cta-title {
  font-family: var(--serif); font-size: clamp(36px,5vw,64px);
  font-weight: 400; letter-spacing: -1.5px; color: #fff;
  line-height: 1.1; margin-bottom: 18px;
}
.cta-title em { font-style: italic; opacity: .8; }
.cta-sub { font-size: 16px; color: rgba(255,255,255,.65); margin-bottom: 40px; font-weight: 300; max-width: 480px; margin-left: auto; margin-right: auto; margin-bottom: 40px; }
.btn-white { background: #fff; color: var(--leaf); font-weight: 700; }
.btn-white:hover { background: var(--bg); box-shadow: 0 8px 24px rgba(0,0,0,.2); transform: translateY(-2px); }
.btn-ghost-white { background: transparent; color: rgba(255,255,255,.8); border: 1.5px solid rgba(255,255,255,.3); }
.btn-ghost-white:hover { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.6); }

/* footer */
footer {
  background: var(--ink); padding: 64px 0 36px;
  position: relative;
}
footer::before {
  content: '';
  position: absolute; top: 0; left: 52px; right: 52px;
  height: 1px; background: rgba(255,255,255,.06);
}
.footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; margin-bottom: 56px; }
.footer-brand-name { font-family: var(--serif); font-size: 22px; color: #fff; margin-bottom: 12px; }
.footer-brand-name em { font-style: italic; color: rgba(74,184,112,1); }
.footer-desc { font-size: 13px; color: rgba(255,255,255,.35); line-height: 1.7; max-width: 260px; }
.footer-col h4 { font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: rgba(255,255,255,.25); margin-bottom: 16px; }
.footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
.footer-col a { font-size: 13px; color: rgba(255,255,255,.4); text-decoration: none; transition: color .15s; }
.footer-col a:hover { color: rgba(255,255,255,.8); }
.footer-bottom {
  border-top: 1px solid rgba(255,255,255,.06);
  padding-top: 28px; display: flex; justify-content: space-between; align-items: center;
}
.footer-copy { font-size: 12px; color: rgba(255,255,255,.25); }
.footer-live { display: flex; align-items: center; gap: 6px; font-size: 12px; color: rgba(255,255,255,.35); }
.footer-live-dot { width: 6px; height: 6px; border-radius: 50%; background: rgba(74,184,112,1); animation: pulse 2.5s infinite; }
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(.8)} }

/* login */
#view-login {
  min-height: 100vh;
  display: none !important;
  background: var(--bg);
}
#view-login.on {
  display: grid !important;
  grid-template-columns: 1fr 1fr;
}
.login-visual {
  background: var(--leaf);
  padding: 60px;
  display: flex; flex-direction: column; justify-content: space-between;
  position: relative; overflow: hidden;
}
.login-visual::before {
  content: '';
  position: absolute; inset: 0;
  background: radial-gradient(ellipse 70% 60% at 30% 40%, rgba(255,255,255,.1) 0%, transparent 60%);
}
.login-visual::after {
  content: '';
  position: absolute; inset: 0; opacity: .05;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
  background-size: 200px;
}
.login-vis-content { position: relative; z-index: 1; }
.login-vis-logo {
  display: flex; align-items: center; gap: 10px; margin-bottom: 64px;
}
.login-vis-logo-icon {
  width: 40px; height: 40px; border-radius: 12px;
  background: rgba(255,255,255,.2);
  display: flex; align-items: center; justify-content: center;
}
.login-vis-logo-icon svg { width: 20px; height: 20px; color: #fff; }
.login-vis-logo-name { font-family: var(--serif); font-size: 20px; color: #fff; }
.login-vis-tagline {
  font-family: var(--serif); font-size: 38px; font-weight: 400;
  color: #fff; letter-spacing: -1px; line-height: 1.15;
  margin-bottom: 20px;
}
.login-vis-tagline em { font-style: italic; color: rgba(255,255,255,.6); }
.login-vis-sub { font-size: 15px; color: rgba(255,255,255,.55); line-height: 1.75; font-weight: 300; }
.login-vis-stats { display: flex; gap: 36px; position: relative; z-index: 1; }
.lvs-item {}
.lvs-num { font-family: var(--serif); font-size: 36px; color: #fff; letter-spacing: -1px; line-height: 1; }
.lvs-num em { font-style: italic; opacity: .7; }
.lvs-lbl { font-size: 11px; color: rgba(255,255,255,.45); margin-top: 4px; text-transform: uppercase; letter-spacing: .06em; }

.login-form-wrap {
  padding: 60px 56px;
  display: flex; flex-direction: column; justify-content: center;
  background: var(--bg);
}
.login-form-box { max-width: 380px; width: 100%; }
.login-back {
  display: inline-flex; align-items: center; gap: 6px;
  font-size: 13px; color: var(--ink3); text-decoration: none;
  margin-bottom: 36px; cursor: pointer; background: none;
  border: none; font-family: var(--sans); transition: color .15s;
}
.login-back:hover { color: var(--ink); }
.login-back svg { width: 16px; height: 16px; }
.login-title { font-family: var(--serif); font-size: 34px; font-weight: 400; letter-spacing: -.5px; color: var(--ink); margin-bottom: 6px; }
.login-sub { font-size: 14px; color: var(--ink3); margin-bottom: 32px; }
.login-hint {
  font-size: 12px; color: var(--ink2); margin-bottom: 24px;
  padding: 11px 14px; background: var(--leaf-xx);
  border-radius: var(--r); border-left: 3px solid var(--leaf);
  line-height: 1.5;
}
.login-hint code {
  font-family: var(--mono); font-size: 11.5px;
  background: rgba(42,104,64,.12); padding: 1px 5px; border-radius: 3px;
}
.login-err {
  display: none; font-size: 13px; color: var(--rust);
  padding: 11px 14px; background: var(--rust-xx);
  border-radius: var(--r); border-left: 3px solid var(--rust);
  margin-bottom: 16px;
}
.login-err.on { display: block; animation: shake .4s var(--ease-out); }
@keyframes shake {
  0%,100%{transform:translateX(0)}
  25%{transform:translateX(-6px)}
  75%{transform:translateX(6px)}
}
.form-g { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
.form-lbl { font-size: 11.5px; font-weight: 600; color: var(--ink2); text-transform: uppercase; letter-spacing: .07em; }
.form-inp {
  background: var(--surface); border: 1.5px solid var(--border2);
  border-radius: var(--r); padding: 12px 14px;
  font-size: 14px; font-family: var(--sans); color: var(--ink);
  outline: none; transition: all .2s;
}
.form-inp:focus { border-color: var(--leaf); box-shadow: 0 0 0 3px var(--leaf-xx); background: var(--surface); }
.form-inp::placeholder { color: var(--ink4); }

/* dashboardnya */
.d-sidebar {
  background: var(--surface);
  border-right: 1px solid var(--border);
  display: flex; flex-direction: column;
  position: sticky; top: 0; height: 100vh; overflow-y: auto;
  z-index: 30;
}
.d-sb-logo {
  padding: 20px 18px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; gap: 10px;
}
.d-sb-logo-icon {
  width: 34px; height: 34px; border-radius: 10px;
  background: var(--leaf); display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.d-sb-logo-icon svg { width: 16px; height: 16px; color: #fff; }
.d-sb-logo-name { font-family: var(--serif); font-size: 17px; color: var(--ink); }
.d-sb-logo-name em { font-style: italic; color: var(--leaf); }
.d-sb-logo-tag { font-size: 9px; color: var(--ink3); letter-spacing: .08em; text-transform: uppercase; margin-top: 1px; }
.d-sb-nav { padding: 12px 10px; flex: 1; }
.d-sb-sec { font-size: 9px; font-weight: 700; color: var(--ink4); letter-spacing: .1em; text-transform: uppercase; padding: 12px 8px 6px; }
.d-sb-btn {
  display: flex; align-items: center; gap: 9px;
  width: 100%; padding: 9px 10px;
  border-radius: var(--r); border: none;
  background: none; color: var(--ink2);
  font-family: var(--sans); font-size: 13px; font-weight: 500;
  cursor: pointer; transition: all .15s; text-align: left; margin-bottom: 2px;
  position: relative;
}
.d-sb-btn:hover { background: var(--bg); color: var(--ink); }
.d-sb-btn.active { background: var(--leaf-xx); color: var(--leaf); }
.d-sb-btn.active::before {
  content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%);
  width: 3px; height: 60%; background: var(--leaf); border-radius: 0 2px 2px 0;
}
.d-sb-btn svg { width: 15px; height: 15px; flex-shrink: 0; opacity: .6; }
.d-sb-btn.active svg, .d-sb-btn:hover svg { opacity: 1; }
.d-sb-badge {
  margin-left: auto; font-size: 10px; font-family: var(--mono);
  background: var(--bg2); color: var(--ink3); padding: 1px 7px; border-radius: 100px;
}
.d-sb-badge.live { background: var(--leaf-xx); color: var(--leaf); }
.d-sb-ft { padding: 12px 14px; border-top: 1px solid var(--border); }
.anp-pill {
  display: flex; align-items: center; gap: 8px;
  background: var(--bg); border: 1px solid var(--border2);
  border-radius: var(--r); padding: 9px 12px;
}
.anp-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--ink4); flex-shrink: 0; transition: all .4s; }
.anp-dot.ok { background: var(--leaf); box-shadow: 0 0 0 3px var(--leaf-xx); }
.anp-dot.err { background: var(--rust); box-shadow: 0 0 0 3px var(--rust-xx); }
.anp-lbl { font-size: 11.5px; color: var(--ink2); }
.anp-val { margin-left: auto; font-family: var(--mono); font-size: 11px; color: var(--ink3); }
.anp-val.ok { color: var(--leaf); } .anp-val.err { color: var(--rust); }

/* TOPBAR */
.d-topbar {
  padding: 14px 28px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
  background: var(--surface); position: sticky; top: 0; z-index: 20;
  backdrop-filter: blur(10px);
}
.d-page-h { font-family: var(--serif); font-size: 18px; font-weight: 400; letter-spacing: -.3px; color: var(--ink); }
.d-page-s { font-size: 11.5px; color: var(--ink3); margin-top: 1px; }
.d-topbar-r { display: flex; gap: 8px; align-items: center; }
.user-chip {
  display: flex; align-items: center; gap: 8px;
  background: var(--bg2); border: 1px solid var(--border2);
  border-radius: var(--r); padding: 6px 12px;
  cursor: pointer; transition: all .15s;
  font-size: 13px; font-weight: 600; color: var(--ink);
}
.user-chip:hover { background: var(--bg3); }
.user-av {
  width: 26px; height: 26px; border-radius: 50%;
  background: var(--leaf); display: flex; align-items: center; justify-content: center;
  font-size: 11px; font-weight: 700; color: #fff; flex-shrink: 0;
}
.d-theme-btn {
  width: 36px; height: 36px; border-radius: var(--r);
  border: 1px solid var(--border2); background: var(--surface2);
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; transition: all .2s; color: var(--ink2);
}
.d-theme-btn:hover { background: var(--bg2); border-color: var(--border3); }
.d-theme-btn svg { width: 15px; height: 15px; }

.d-main { overflow-y: auto; background: var(--bg); }
.d-pg { display: none; }
.d-pg.on { display: block; }
.d-wrap { padding: 28px; }

.kpi-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 24px; }
.kpi {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--r3); padding: 20px;
  position: relative; overflow: hidden;
  transition: all .2s var(--ease-out);
  cursor: default;
}
.kpi:hover { transform: translateY(-2px); box-shadow: var(--sh-md); border-color: var(--border2); }
.kpi::after {
  content: ''; position: absolute;
  top: -24px; right: -24px; width: 80px; height: 80px;
  border-radius: 50%; opacity: .08;
}
.kpi-g::after { background: var(--leaf); }
.kpi-a::after { background: var(--gold); }
.kpi-r::after { background: var(--rust); }
.kpi-b::after { background: var(--blue); }
.kpi-ic {
  width: 32px; height: 32px; border-radius: 9px;
  display: flex; align-items: center; justify-content: center; margin-bottom: 14px;
}
.kic-g { background: var(--leaf-xx); }
.kic-a { background: var(--gold-xx); }
.kic-r { background: var(--rust-xx); }
.kic-b { background: var(--blue-xx); }
.kpi-ic svg { width: 15px; height: 15px; }
.kpi-lbl { font-size: 10.5px; font-weight: 600; color: var(--ink3); text-transform: uppercase; letter-spacing: .07em; margin-bottom: 6px; }
.kpi-val { font-family: var(--serif); font-size: 32px; font-weight: 400; letter-spacing: -1px; line-height: 1; }
.kv-g { color: var(--leaf); } .kv-a { color: var(--gold); } .kv-r { color: var(--rust); } .kv-b { color: var(--blue); }
.kpi-hint { font-size: 11px; color: var(--ink3); margin-top: 4px; }

.panel {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--r3); margin-bottom: 18px;
}
.ph {
  padding: 15px 20px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between; gap: 8px;
}
.ph-title { font-family: var(--serif); font-size: 14px; font-weight: 400; color: var(--ink); }
.pb { padding: 20px; }
.g2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.g3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 14px; }
.divider { height: 1px; background: var(--border); margin: 18px 0; }

.chart-wrap { position: relative; }
.chart-wrap canvas { max-height: 200px; }

.tag {
  display: inline-flex; align-items: center; gap: 4px;
  font-size: 10.5px; font-weight: 700; padding: 2px 9px;
  border-radius: 100px; white-space: nowrap; letter-spacing: .03em;
}
.tag-g { background: var(--leaf-xx); color: var(--leaf); }
.tag-a { background: var(--gold-xx); color: var(--gold); }
.tag-r { background: var(--rust-xx); color: var(--rust); }
.tag-b { background: var(--blue-xx); color: var(--blue); }
.tag-t { background: var(--teal-xx); color: var(--teal); }
.tag-n { background: var(--bg2); color: var(--ink3); }

.tscroll { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; font-size: 13px; white-space: nowrap; }
th {
  color: var(--ink3); font-weight: 600; font-size: 10px;
  text-transform: uppercase; letter-spacing: .08em;
  padding: 10px 18px; text-align: left;
  border-bottom: 1px solid var(--border); background: var(--bg);
}
td { padding: 13px 18px; border-bottom: 1px solid var(--border); color: var(--ink); vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tbody tr { transition: background .1s; }
tbody tr:hover td { background: var(--leaf-xx); }
.tf {
  padding: 12px 20px; border-top: 1px solid var(--border);
  font-size: 11.5px; color: var(--ink3);
  display: flex; justify-content: space-between; align-items: center;
}
.mono { font-family: var(--mono); font-size: 12px; }

.prio {
  display: inline-flex; align-items: center; gap: 5px;
  font-size: 10px; font-weight: 700; padding: 3px 9px; border-radius: 100px;
}
.pr-1 { background: var(--rust-xx); color: var(--rust); border: 1px solid rgba(184,58,42,.15); }
.pr-2 { background: var(--gold-xx); color: var(--gold); border: 1px solid rgba(184,122,26,.15); }
.pr-3 { background: var(--leaf-xx); color: var(--leaf); border: 1px solid var(--leaf-x); }

.rn {
  width: 28px; height: 28px; border-radius: 8px;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: 11.5px; font-weight: 700; font-family: var(--mono); flex-shrink: 0;
}
.rn-1 { background: rgba(184,122,26,.1); color: var(--gold); border: 1px solid rgba(184,122,26,.2); }
.rn-2 { background: rgba(120,130,140,.1); color: #7A8A9A; }
.rn-3 { background: var(--leaf-xx); color: var(--leaf); border: 1px solid var(--leaf-x); }
.rn-n { background: var(--bg2); color: var(--ink3); }

.bar-r { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
.bar-lbl { font-size: 12px; color: var(--ink2); width: 130px; flex-shrink: 0; }
.bar-bg { flex: 1; height: 6px; background: var(--bg2); border-radius: 3px; overflow: hidden; }
.bar-fill { height: 100%; border-radius: 3px; transition: width .9s var(--ease-out); }
.bar-pct { font-size: 11px; font-family: var(--mono); color: var(--ink3); width: 42px; text-align: right; }
.ybar { height: 3px; background: var(--bg2); border-radius: 2px; overflow: hidden; margin-top: 4px; }
.yfill { height: 100%; background: linear-gradient(90deg, var(--leaf), var(--leaf-l)); border-radius: 2px; }
.dots { display: flex; gap: 3px; align-items: center; }
.dot { width: 7px; height: 7px; border-radius: 2px; background: var(--bg3); }
.dot.on { background: var(--leaf); }

.insight-card {
  display: flex; gap: 12px;
  background: var(--bg); border: 1px solid var(--border);
  border-radius: var(--r); padding: 14px; margin-bottom: 10px;
  transition: border-color .2s;
}
.insight-card:hover { border-color: var(--border2); }
.i-ic {
  width: 34px; height: 34px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.i-warn { background: var(--gold-xx); }
.i-info { background: var(--blue-xx); }
.i-ok { background: var(--leaf-xx); }
.i-imp { background: var(--teal-xx); }
.i-ic svg { width: 15px; height: 15px; }
.i-title { font-size: 12.5px; font-weight: 700; color: var(--ink); margin-bottom: 3px; }
.i-msg { font-size: 12px; color: var(--ink2); line-height: 1.5; }

.cr-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; }
.cr-c {
  border-radius: var(--r); padding: 15px; border: 1px solid;
}
.cr-ben { background: var(--leaf-xx); border-color: var(--leaf-x); }
.cr-cost { background: var(--gold-xx); border-color: rgba(184,122,26,.18); }
.cr-neu { background: var(--bg); border-color: var(--border); }
.cr-type { font-size: 9.5px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; margin-bottom: 6px; }
.cr-ben .cr-type { color: var(--leaf); } .cr-cost .cr-type { color: var(--gold); } .cr-neu .cr-type { color: var(--ink3); }
.cr-h { font-size: 13px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
.cr-d { font-size: 11.5px; color: var(--ink2); line-height: 1.5; }

.fg { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
.fl { font-size: 11px; font-weight: 600; color: var(--ink2); text-transform: uppercase; letter-spacing: .07em; }
.fi {
  background: var(--bg); border: 1.5px solid var(--border2);
  border-radius: var(--r); padding: 9px 12px;
  color: var(--ink); font-size: 13px; font-family: var(--sans);
  outline: none; transition: all .2s; width: 100%;
}
.fi:focus { border-color: var(--leaf); background: var(--surface); box-shadow: 0 0 0 3px var(--leaf-xx); }
.fi::placeholder { color: var(--ink4); }
select.fi { cursor: pointer; }
.fh { font-size: 11px; color: var(--ink3); }

.d-steps {
  display: flex; gap: 0; margin-bottom: 24px;
  overflow: hidden; border-radius: var(--r);
  border: 1px solid var(--border);
}
.d-step {
  flex: 1; padding: 10px; text-align: center;
  font-size: 11px; font-weight: 600; color: var(--ink3);
  background: var(--bg); border-right: 1px solid var(--border);
  transition: all .2s;
}
.d-step:last-child { border-right: none; }
.d-step.done { background: var(--leaf-xx); color: var(--leaf); }
.d-step-n { display: block; font-family: var(--mono); font-size: 16px; font-weight: 800; margin-bottom: 2px; }

#pcm-table td,#pcm-table th { padding: 9px 14px; font-size: 12px; }

.drop {
  border: 1.5px dashed var(--border2); border-radius: var(--r2);
  padding: 44px 20px; text-align: center; cursor: pointer; transition: all .2s;
}
.drop:hover,.drop.over { border-color: var(--leaf); background: var(--leaf-xx); }
.drop-icon {
  width: 48px; height: 48px; border-radius: var(--r2);
  background: var(--bg2); display: flex; align-items: center; justify-content: center;
  margin: 0 auto 14px;
}
.drop-title { font-size: 15px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
.drop-sub { font-size: 12px; color: var(--ink3); }

.modal {
  position: fixed; inset: 0;
  background: rgba(22,18,11,.6);
  display: none; align-items: center; justify-content: center;
  z-index: 50; backdrop-filter: blur(8px);
}
.modal.on { display: flex; animation: fadeIn .2s var(--ease-out); }
@keyframes fadeIn { from { opacity: 0; } }
.modal-box {
  background: var(--surface); border: 1px solid var(--border2);
  border-radius: var(--r4); width: 94%; max-width: 640px;
  max-height: 90vh; overflow-y: auto; box-shadow: var(--sh-xl);
  animation: slideUp .3s var(--ease-out);
}
@keyframes slideUp { from { opacity: 0; transform: translateY(20px) scale(.97); } }
.modal-h {
  padding: 22px 26px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
  position: sticky; top: 0; background: var(--surface); z-index: 2;
}
.modal-b { padding: 26px; }
.info-g { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px; }
.info-i .il { font-size: 10px; color: var(--ink3); text-transform: uppercase; letter-spacing: .07em; margin-bottom: 4px; }
.info-i .iv { font-size: 14px; font-weight: 600; color: var(--ink); }
.mclose {
  background: var(--bg2); border: 1px solid var(--border);
  border-radius: 8px; width: 30px; height: 30px;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; color: var(--ink2); font-size: 14px; transition: all .15s;
}
.mclose:hover { background: var(--bg3); color: var(--ink); }

/* OVERLAY */
.overlay {
  position: fixed; inset: 0; background: rgba(22,18,11,.8);
  display: flex; align-items: center; justify-content: center;
  z-index: 100; backdrop-filter: blur(10px);
}
.overlay-box {
  background: var(--surface); border: 1px solid var(--border2);
  border-radius: var(--r3); padding: 36px 48px;
  text-align: center; min-width: 240px; box-shadow: var(--sh-xl);
}
.spin {
  width: 28px; height: 28px; border-radius: 50%;
  border: 2.5px solid var(--bg3); border-top-color: var(--leaf);
  animation: spin .7s linear infinite; margin: 0 auto 16px;
}
@keyframes spin { to { transform: rotate(360deg); } }
.ov-msg { font-family: var(--serif); font-size: 17px; color: var(--ink); }
.ov-sub { font-size: 12px; color: var(--ink3); margin-top: 6px; }

.toasts { position: fixed; bottom: 24px; right: 24px; z-index: 200; display: flex; flex-direction: column; gap: 8px; }
.toast {
  background: var(--surface); border: 1px solid var(--border2);
  border-radius: var(--r); padding: 12px 18px;
  font-size: 13px; display: flex; align-items: center; gap: 10px;
  min-width: 260px; max-width: 380px; box-shadow: var(--sh-lg);
  animation: toastIn .25s var(--ease-out);
  transition: opacity .3s;
}
@keyframes toastIn { from { opacity: 0; transform: translateY(8px) scale(.96); } }
.toast.ok { border-left: 3px solid var(--leaf); }
.toast.err { border-left: 3px solid var(--rust); }
.toast.warn { border-left: 3px solid var(--gold); }

.btn-mark-done {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 5px 11px; border-radius: var(--r); font-size: 11.5px; font-weight: 700;
  cursor: pointer; transition: all .18s; border: none; font-family: var(--sans);
  background: var(--leaf-xx); color: var(--leaf); border: 1px solid var(--leaf-x);
}
.btn-mark-done:hover { background: var(--leaf-x); transform: translateY(-1px); }
.btn-mark-done.done { background: var(--bg2); color: var(--ink3); border-color: var(--border); cursor: default; pointer-events: none; }
.btn-mark-done svg { width: 12px; height: 12px; }

.empty { text-align: center; padding: 48px 20px; color: var(--ink3); }
.empty-t { font-size: 14px; font-weight: 600; color: var(--ink2); margin-top: 10px; margin-bottom: 4px; }
.empty-s { font-size: 12px; }

@media(max-width:900px){
  .hero-inner,.impact-cards,.tech-cards,.footer-grid,.g2{grid-template-columns:1fr}
  .hero,.section{padding:80px 24px}
  .container{padding:0 24px}
  #main-nav{padding:0 24px}
  #view-login{grid-template-columns:1fr!important}
  .login-visual{display:none}
  .login-form-wrap{padding:40px 24px}
  #view-dash{grid-template-columns:1fr!important}
  .d-sidebar{display:none!important}
  .kpi-row{grid-template-columns:1fr 1fr}
  .cr-grid{grid-template-columns:1fr 1fr}
  .how-grid{grid-template-columns:1fr 1fr}
}
</style>
</head>
<body>

<div id="view-landing" class="view on">

<!-- NAV -->
<nav id="main-nav">
  <a class="nav-logo" href="#" onclick="return false">
    <div class="nav-logo-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9" stroke-opacity=".4"/><path d="M12 3v4M12 17v4M3 12h4M17 12h4M6.3 6.3l2.8 2.8M14.9 14.9l2.8 2.8M17.7 6.3l-2.8 2.8M9.1 14.9l-2.8 2.8"/></svg>
    </div>
    <div class="nav-logo-name">Nutri<em>Cycle</em></div>
  </a>
  <div class="nav-links">
    <a href="#how" data-section="how">Cara Kerja</a>
    <a href="#teknologi" data-section="teknologi">Teknologi</a>
    <a href="#dampak" data-section="dampak">Dampak</a>
  </div>
  <div class="nav-actions">
    <button class="nav-theme" id="theme-btn" onclick="toggleTheme()" title="Ganti tema">
      <svg id="theme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
    </button>
    <button class="btn btn-outline btn-sm" onclick="showView('login')">Masuk</button>
    <button class="btn btn-primary btn-sm" onclick="showView('login')">
      <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 8h12M8 2l6 6-6 6"/></svg>
      Mulai Analisis
    </button>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-orb hero-orb-1"></div>
  <div class="hero-orb hero-orb-2"></div>
  <div class="hero-orb hero-orb-3"></div>
  <div class="hero-inner">
    <div>
      <div class="hero-label" id="hero-label">
        <div class="hero-label-dot">
          <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 6h8M6 2l4 4-4 4"/></svg>
        </div>
        AI · ANP · MOORA Platform
      </div>
      <h1 class="hero-title" id="hero-title">
        Selamatkan<br>
        <span class="italic">Makanan,</span><br>
        Selamatkan Nyawa
      </h1>
      <p class="hero-sub" id="hero-sub">
        Platform redistribusi makanan berlebih berbasis <strong>Analytic Network Process</strong> dan <strong>MOORA</strong> — menghubungkan restoran ke panti asuhan, komunitas, dan masjid dengan keputusan berbasis data.
      </p>
      <div class="hero-actions" id="hero-actions">
        <button class="btn btn-primary btn-lg" onclick="showView('login')">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 8h12M8 2l6 6-6 6"/></svg>
          Mulai Sekarang
        </button>
        <a href="#how" class="btn btn-outline btn-lg">Pelajari Lebih →</a>
      </div>
    </div>
    <div class="hero-visual" id="hero-visual">
      <div class="hero-float">
        <div class="hero-float-v">40%</div>
        <div class="hero-float-l">Waste Reduction</div>
      </div>
      <div class="hero-card">
        <div class="hero-card-bar">
          <div class="hero-card-dots"><span></span><span></span><span></span></div>
          <div class="hero-card-label">Hasil Distribusi — Sesi Aktif</div>
          <div class="hero-card-badge">CR = 0.023 ✓</div>
        </div>
        <div class="hero-card-body">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
            <div style="font-size:11px;color:var(--ink3);font-weight:700;text-transform:uppercase;letter-spacing:.07em">Ranking MOORA</div>
            <span class="tag tag-g" style="font-size:9.5px">4 donasi · 6 penerima</span>
          </div>
          <div class="hero-rank-row"><span class="rn-bubble rn1">1</span><div class="hero-rank-info"><div class="hero-rank-name">Nasi Box Jumat Berkah</div><div class="hero-rank-sub">→ Panti Asuhan Al-Hikmah</div></div><div class="hero-rank-score"><div class="score-num">0.3214</div><div class="score-bar"><div class="score-fill" style="width:100%"></div></div></div><span class="ptag pt1">Utama</span></div>
          <div class="hero-rank-row"><span class="rn-bubble rn2">2</span><div class="hero-rank-info"><div class="hero-rank-name">Roti & Pastry Sisa</div><div class="hero-rank-sub">→ Rumah Singgah Harapan</div></div><div class="hero-rank-score"><div class="score-num">0.2876</div><div class="score-bar"><div class="score-fill" style="width:89%"></div></div></div><span class="ptag pt1">Utama</span></div>
          <div class="hero-rank-row"><span class="rn-bubble rn3">3</span><div class="hero-rank-info"><div class="hero-rank-name">Ayam Goreng Sisa</div><div class="hero-rank-sub">→ Masjid Al-Falah</div></div><div class="hero-rank-score"><div class="score-num">0.2540</div><div class="score-bar"><div class="score-fill" style="width:79%"></div></div></div><span class="ptag pt2">Menengah</span></div>
          <div class="hero-rank-row"><span class="rn-bubble rnn" style="width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:11.5px;font-weight:700;font-family:var(--mono)">4</span><div class="hero-rank-info"><div class="hero-rank-name">Sayur Sop Sisa</div><div class="hero-rank-sub">→ Komunitas Lansia RW05</div></div><div class="hero-rank-score"><div class="score-num">0.1982</div><div class="score-bar"><div class="score-fill" style="width:62%"></div></div></div><span class="ptag pt3">Rendah</span></div>
          <div class="hero-insight">
            <div class="hero-insight-title">⚡ AI Insight — Kritis Terdeteksi</div>
            <div class="hero-insight-msg">2 donasi kadaluarsa &lt;6 jam — prioritaskan Panti Al-Hikmah (1.2 km, urgensi 5/5)</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker-track" id="ticker">
    <div class="ticker-item"><strong>100kg</strong> diselamatkan hari ini<span class="ticker-sep">·</span></div>
    <div class="ticker-item"><strong>ANP + MOORA</strong> berbasis data<span class="ticker-sep">·</span></div>
    <div class="ticker-item">CR &lt; 0.10 — analisis <strong>valid</strong><span class="ticker-sep">·</span></div>
    <div class="ticker-item"><strong>40%</strong> pengurangan food waste<span class="ticker-sep">·</span></div>
    <div class="ticker-item">50+ restoran terhubung<span class="ticker-sep">·</span></div>
    <div class="ticker-item">Distribusi <strong>tepat sasaran</strong><span class="ticker-sep">·</span></div>
    <div class="ticker-item"><strong>Circular Economy</strong> pangan<span class="ticker-sep">·</span></div>
    <!-- duplicate for seamless loop -->
    <div class="ticker-item"><strong>100kg</strong> diselamatkan hari ini<span class="ticker-sep">·</span></div>
    <div class="ticker-item"><strong>ANP + MOORA</strong> berbasis data<span class="ticker-sep">·</span></div>
    <div class="ticker-item">CR &lt; 0.10 — analisis <strong>valid</strong><span class="ticker-sep">·</span></div>
    <div class="ticker-item"><strong>40%</strong> pengurangan food waste<span class="ticker-sep">·</span></div>
    <div class="ticker-item">50+ restoran terhubung<span class="ticker-sep">·</span></div>
    <div class="ticker-item">Distribusi <strong>tepat sasaran</strong><span class="ticker-sep">·</span></div>
    <div class="ticker-item"><strong>Circular Economy</strong> pangan<span class="ticker-sep">·</span></div>
  </div>
</div>

<!-- HOW IT WORKS -->
<section class="section" id="how">
  <div class="container">
    <div class="text-c" data-reveal>
      <div class="section-label">Cara Kerja</div>
      <h2 class="section-title">5 Langkah dari <em>Input ke Distribusi</em></h2>
      <p class="section-sub">Sistem otomatis — dari data restoran hingga rekomendasi distribusi siap eksekusi di lapangan</p>
    </div>
    <div class="how-grid" style="margin-top:64px">
      <div class="how-step" data-reveal data-reveal-delay="1">
        <div class="how-num">01</div>
        <div class="how-step-title">Input Donasi</div>
        <div class="how-step-desc">Restoran input makanan sisa — jenis, jumlah kg, dan jam kadaluarsa</div>
      </div>
      <div class="how-step" data-reveal data-reveal-delay="2">
        <div class="how-num">02</div>
        <div class="how-step-title">Input Penerima</div>
        <div class="how-step-desc">Panti & komunitas input kebutuhan, urgensi, kapasitas, dan lokasi GPS</div>
      </div>
      <div class="how-step active" data-reveal data-reveal-delay="3">
        <div class="how-num">03</div>
        <div class="how-step-title">ANP Bobot</div>
        <div class="how-step-desc">Eigenvector 5 kriteria via Analytic Network Process. CR &lt; 0.10 = valid</div>
      </div>
      <div class="how-step" data-reveal data-reveal-delay="4">
        <div class="how-num">04</div>
        <div class="how-step-title">MOORA Ranking</div>
        <div class="how-step-desc">Y-Score tiap pasangan donasi × penerima. Makin tinggi = prioritas utama</div>
      </div>
      <div class="how-step" data-reveal data-reveal-delay="5">
        <div class="how-num">05</div>
        <div class="how-step-title">Distribusi</div>
        <div class="how-step-desc">Tim lapangan eksekusi, status diperbarui ke "disalurkan" secara real-time</div>
      </div>
    </div>
  </div>
</section>

<!-- TECH -->
<section class="tech-bg" id="teknologi">
  <div class="container">
    <div class="text-c" style="position:relative;z-index:1" data-reveal>
      <div class="section-label" style="color:rgba(74,184,112,1);justify-content:center">Teknologi Inti</div>
      <h2 class="tech-title-inv">ANP + MOORA + <em>AI Insights</em></h2>
      <p class="tech-sub-inv">Tiga teknologi saling melengkapi untuk keputusan distribusi yang presisi dan terukur</p>
    </div>
    <div class="tech-cards">
      <div class="tech-card" data-reveal data-reveal-delay="1">
        <div class="tc-tag tc-green">
          <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.5"><polygon points="2,1 8,5 2,9"/></svg>
          ANP Method
        </div>
        <div class="tc-title">Analytic Network Process</div>
        <div class="tc-desc">Bobot kriteria via pairwise comparison matrix. Consistency Ratio harus &lt; 0.10 agar analisis valid secara matematis.</div>
        <div class="tc-crit">
          <div class="tc-crit-row"><div class="tc-dot" style="background:#7ED4A0"></div><span class="tc-crit-lbl">Jumlah Makanan</span><span class="tc-badge tc-green">BENEFIT ↑</span></div>
          <div class="tc-crit-row"><div class="tc-dot" style="background:#E8C060"></div><span class="tc-crit-lbl">Jarak ke Penerima</span><span class="tc-badge tc-gold">COST ↓</span></div>
          <div class="tc-crit-row"><div class="tc-dot" style="background:#7ED4A0"></div><span class="tc-crit-lbl">Urgensi Penerima</span><span class="tc-badge tc-green">BENEFIT ↑</span></div>
          <div class="tc-crit-row"><div class="tc-dot" style="background:#E8C060"></div><span class="tc-crit-lbl">Waktu Kadaluarsa</span><span class="tc-badge tc-gold">COST ↓</span></div>
          <div class="tc-crit-row"><div class="tc-dot" style="background:#7ED4A0"></div><span class="tc-crit-lbl">Kapasitas Penerima</span><span class="tc-badge tc-green">BENEFIT ↑</span></div>
        </div>
      </div>
      <div class="tech-card" data-reveal data-reveal-delay="2">
        <div class="tc-tag tc-gold">MOORA</div>
        <div class="tc-title">Multi-Objective Optimization</div>
        <div class="tc-desc">Y-Score tiap pasangan donasi × penerima via normalisasi rasio. Makin tinggi = prioritas distribusi utama.</div>
        <div class="tc-formula" style="margin-top:24px">
          <div style="color:rgba(255,255,255,.3);font-size:10px;margin-bottom:8px;letter-spacing:.06em;text-transform:uppercase">Rumus Y-Score</div>
          <div style="color:#E8C060;font-size:14px">Y<sub style="font-size:10px">i</sub> = Σ<sub style="font-size:10px">j∈B</sub>(w<sub style="font-size:10px">j</sub> × r<sub style="font-size:10px">ij</sub>)</div>
          <div style="color:rgba(255,255,255,.3);margin:5px 0">−</div>
          <div style="color:#FF8A80;font-size:14px">Σ<sub style="font-size:10px">j∈C</sub>(w<sub style="font-size:10px">j</sub> × r<sub style="font-size:10px">ij</sub>)</div>
          <div style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,.07);font-size:11px;color:rgba(255,255,255,.25);line-height:1.6">w = bobot ANP<br>r = nilai ternormalisasi<br>B = benefit criteria, C = cost criteria</div>
        </div>
      </div>
      <div class="tech-card" data-reveal data-reveal-delay="3">
        <div class="tc-tag tc-blue">AI Insights</div>
        <div class="tc-title">Rekomendasi Cerdas</div>
        <div class="tc-desc">Analisis pola real-time untuk insight distribusi otomatis dan deteksi makanan kritis sebelum kadaluarsa.</div>
        <div style="margin-top:20px;display:flex;flex-direction:column;gap:8px">
          <div style="padding:11px 13px;background:rgba(255,255,255,.04);border-radius:8px;border:1px solid rgba(255,255,255,.06);font-size:12.5px;color:rgba(255,255,255,.5);display:flex;gap:10px;align-items:center">
            <span style="color:#E8C060"></span> Deteksi makanan kritis ≤6 jam
          </div>
          <div style="padding:11px 13px;background:rgba(255,255,255,.04);border-radius:8px;border:1px solid rgba(255,255,255,.06);font-size:12.5px;color:rgba(255,255,255,.5);display:flex;gap:10px;align-items:center">
            <span style="color:#80B8E8"></span> Estimasi dampak CO₂ (kg/distribusi)
          </div>
          <div style="padding:11px 13px;background:rgba(255,255,255,.04);border-radius:8px;border:1px solid rgba(255,255,255,.06);font-size:12.5px;color:rgba(255,255,255,.5);display:flex;gap:10px;align-items:center">
            <span style="color:#7ED4A0"></span> Rekomendasi waktu distribusi terbaik
          </div>
          <div style="padding:11px 13px;background:rgba(255,255,255,.04);border-radius:8px;border:1px solid rgba(255,255,255,.06);font-size:12.5px;color:rgba(255,255,255,.5);display:flex;gap:10px;align-items:center">
            <span style="color:#E8C060"></span> Konfirmasi distribusi otomatis terupdate
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- IMPACT -->
<section class="section" id="dampak">
  <div class="container">
    <div class="text-c" data-reveal>
      <div class="section-label">Dampak Terukur</div>
      <h2 class="section-title">Dari Data ke <em>Dampak Nyata</em></h2>
      <p class="section-sub">Setiap kilogram yang terselamatkan membawa dampak tiga dimensi sekaligus</p>
    </div>
    <div class="impact-cards">
      <div class="impact-card ic-env" data-reveal data-reveal-delay="1">
        <div class="impact-icon ii-env">
          <svg viewBox="0 0 24 24" fill="none" stroke="var(--leaf)" stroke-width="2"><path d="M2 22s4-4 8-4 8 4 8 4"/><path d="M12 18V6"/><path d="M8 10l4-4 4 4"/><path d="M5 14l7-3 7 3"/></svg>
        </div>
        <div class="impact-num in-env">30–40%</div>
        <div class="impact-title">Pengurangan Food Waste</div>
        <div class="impact-desc">Makanan yang sebelumnya dibuang kini tersalurkan — mengurangi emisi metana dari TPA dan jejak karbon industri kuliner.</div>
      </div>
      <div class="impact-card ic-soc" data-reveal data-reveal-delay="2">
        <div class="impact-icon ii-soc">
          <svg viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2"/><path d="M16 3.13a4 4 0 010 7.75"/><path d="M21 21v-2a4 4 0 00-3-3.87"/></svg>
        </div>
        <div class="impact-num in-soc">100<span style="font-size:26px">kg/hari</span></div>
        <div class="impact-title">Makanan Tersalurkan</div>
        <div class="impact-desc">Simulasi: 50 restoran × 5kg/hari = 250kg tersedia. 40% = 100kg/hari selamat dan sampai ke yang membutuhkan.</div>
      </div>
      <div class="impact-card ic-eco" data-reveal data-reveal-delay="3">
        <div class="impact-icon ii-eco">
          <svg viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-4 0v2"/><path d="M12 11v6M9 14h6"/></svg>
        </div>
        <div class="impact-num in-eco">Efisien</div>
        <div class="impact-title">Penghematan Operasional</div>
        <div class="impact-desc">Restoran hemat biaya pembuangan. Penerima mendapat bantuan tanpa logistik mahal. Keputusan berbasis data = sumber daya optimal.</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-wrap">
  <div class="container">
    <div class="cta-inner" data-reveal>
      <h2 class="cta-title">Mulai Redistribusi<br><em>Hari Ini</em></h2>
      <p class="cta-sub">Bergabung dengan platform yang mengubah sisa makanan menjadi harapan bagi yang membutuhkan.</p>
      <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
        <button class="btn btn-white btn-xl" onclick="showView('login')">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 8h12M8 2l6 6-6 6"/></svg>
          Buka Dashboard
        </button>
        <a href="#how" class="btn btn-ghost-white btn-xl">Lihat Demo →</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand-name">Nutri<em>Cycle</em> AI</div>
        <div class="footer-desc">Platform redistribusi makanan berbasis AI — menggabungkan ANP, MOORA, dan AI Insights untuk distribusi yang tepat sasaran dan terukur.</div>
      </div>
      <div class="footer-col">
        <h4>Platform</h4>
        <ul>
          <li><a href="#" onclick="showView('login');return false">Dashboard</a></li>
          <li><a href="#how">Cara Kerja</a></li>
          <li><a href="#teknologi">Teknologi</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Metode</h4>
        <ul>
          <li><a href="#teknologi">ANP</a></li>
          <li><a href="#teknologi">MOORA</a></li>
          <li><a href="#teknologi">AI Insights</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Dampak</h4>
        <ul>
          <li><a href="#dampak">Lingkungan</a></li>
          <li><a href="#dampak">Sosial</a></li>
          <li><a href="#dampak">Ekonomi</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-copy">© 2026 NutriCycle | EROBO</div>
      <div class="footer-live"><div class="footer-live-dot"></div>Platform aktif & siap digunakan</div>
    </div>
  </div>
</footer>
</div><!-- end landing -->

<div id="view-login" class="view">
  <div class="login-visual">
    <div class="login-vis-content">
      <div class="login-vis-logo">
        <div class="login-vis-logo-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9" stroke-opacity=".5"/><path d="M12 3v4M12 17v4M3 12h4M17 12h4"/></svg>
        </div>
        <div class="login-vis-logo-name">NutriCycle AI</div>
      </div>
      <div class="login-vis-tagline">
        Data-driven<br><em>food redistribution</em><br>platform
      </div>
      <div class="login-vis-sub">Masuk untuk mengakses dashboard ANP + MOORA dan mulai analisis distribusi makanan secara real-time.</div>
    </div>
    <div class="login-vis-stats">
      <div class="lvs-item"><div class="lvs-num">40<em>%</em></div><div class="lvs-lbl">Less waste</div></div>
      <div class="lvs-item"><div class="lvs-num">5</div><div class="lvs-lbl">Kriteria</div></div>
      <div class="lvs-item"><div class="lvs-num">CR <em>&lt;0.1</em></div><div class="lvs-lbl">Valid</div></div>
    </div>
  </div>
  <div class="login-form-wrap">
    <div class="login-form-box">
      <button class="login-back" onclick="showView('landing')">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 4L6 8l4 4"/></svg>
        Kembali ke beranda
      </button>
      <div class="login-title">Selamat Datang</div>
      <div class="login-sub">Masuk ke dashboard NutriCycle AI</div>
      <div class="login-hint">
        <strong>Demo access: tanyakan ke admin "E"</strong><br>
        <!-- Email: <code>admin@nutricycle.ai</code><br>
        Password: <code>nutricycle123</code> -->
      </div>
      <div class="login-err" id="login-err">Email atau password salah. Silakan coba lagi.</div>
      <div class="form-g">
        <label class="form-lbl">Email</label>
        <input type="email" class="form-inp" id="l-email" placeholder="admin@nutricycle.ai" value="admin@nutricycle.ai">
      </div>
      <div class="form-g">
        <label class="form-lbl">Password</label>
        <input type="password" class="form-inp" id="l-pass" placeholder="••••••••" value="nutricycle123">
      </div>
      <button class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:15px;margin-top:4px;border-radius:var(--r2)" onclick="doLogin()">
        Masuk ke Dashboard
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M2 8h12M8 2l6 6-6 6"/></svg>
      </button>
      <div style="margin-top:20px;text-align:center;font-size:12.5px;color:var(--ink3)">
        Belum punya akun? <a href="#" style="color:var(--leaf);font-weight:600">Hubungi admin</a>
      </div>
    </div>
  </div>
</div>

<div id="view-dash" class="view">

<aside class="d-sidebar">
  <div class="d-sb-logo">
    <div class="d-sb-logo-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9" stroke-opacity=".4"/><path d="M12 3v4M12 17v4M3 12h4M17 12h4" stroke-opacity=".7"/></svg>
    </div>
    <div>
      <div class="d-sb-logo-name">Nutri<em>Cycle</em></div>
      <div class="d-sb-logo-tag">ANP · MOORA · AI</div>
    </div>
  </div>
  <nav class="d-sb-nav">
    <div class="d-sb-sec">Utama</div>
    <button class="d-sb-btn active" onclick="dgo('overview')">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="1" y="1" width="6" height="6" rx="1.2"/><rect x="9" y="1" width="6" height="6" rx="1.2"/><rect x="1" y="9" width="6" height="6" rx="1.2"/><rect x="9" y="9" width="6" height="6" rx="1.2"/></svg>
      Overview
    </button>
    <div class="d-sb-sec" style="margin-top:6px">Data</div>
    <button class="d-sb-btn" onclick="dgo('donasi')">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 5a2 2 0 012-2h6a2 2 0 012 2v1H3V5z"/><rect x="1" y="6" width="14" height="8" rx="1.5"/></svg>
      Donasi Makanan
      <span class="d-sb-badge" id="nb-don">0</span>
    </button>
    <button class="d-sb-btn" onclick="dgo('penerima')">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="6" cy="5" r="2.5"/><path d="M1 13c0-2.8 2.2-5 5-5h0c2.8 0 5 2.2 5 5"/><circle cx="12" cy="5" r="1.5"/></svg>
      Penerima
      <span class="d-sb-badge" id="nb-rec">0</span>
    </button>
    <button class="d-sb-btn" onclick="dgo('upload')">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M8 10V4M5 7l3-3 3 3"/><path d="M2 12h12"/></svg>
      Upload Excel
    </button>
    <div class="d-sb-sec" style="margin-top:6px">Analisis</div>
    <button class="d-sb-btn" onclick="dgo('analisis')">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><polygon points="3,2 13,8 3,14"/></svg>
      Jalankan Analisis
    </button>
    <button class="d-sb-btn" onclick="dgo('ranking')">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 12V8M8 12V4M13 12V7"/></svg>
      Hasil Distribusi
      <span class="d-sb-badge live" id="nb-rank">—</span>
    </button>
  </nav>
  <div class="d-sb-ft">
    <div class="anp-pill">
      <div class="anp-dot" id="anp-dot"></div>
      <span class="anp-lbl">Konsistensi ANP</span>
      <span class="anp-val" id="anp-val">—</span>
    </div>
  </div>
</aside>

<main class="d-main">
  <div class="d-topbar">
    <div>
      <div class="d-page-h" id="d-ph">Overview</div>
      <div class="d-page-s" id="d-ps">Ringkasan sistem NutriCycle</div>
    </div>
    <div class="d-topbar-r">
      <button class="d-theme-btn" onclick="toggleTheme()" title="Toggle dark mode">
        <svg id="dash-theme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
      </button>
      <button class="btn btn-ghost btn-sm" onclick="dgo('upload')">Upload Excel</button>
      <button class="btn btn-primary btn-sm" onclick="dgo('analisis')">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="3,2 13,8 3,14"/></svg>
        Jalankan Analisis
      </button>
      <div class="user-chip" onclick="doLogout()">
        <div class="user-av">A</div>
        Admin
      </div>
    </div>
  </div>

  <!-- OVERVIEW -->
  <div id="d-overview" class="d-pg on d-wrap">
    <div class="kpi-row">
      <div class="kpi kpi-g">
        <div class="kpi-ic kic-g"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="var(--leaf)" stroke-width="1.8"><rect x="1" y="2" width="14" height="12" rx="2"/><path d="M3 6h10M3 9h7"/></svg></div>
        <div class="kpi-lbl">Total Donasi</div>
        <div class="kpi-val kv-g" id="k-don">—</div>
        <div class="kpi-hint">Batch makanan tersedia</div>
      </div>
      <div class="kpi kpi-b">
        <div class="kpi-ic kic-b"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="var(--blue)" stroke-width="1.8"><circle cx="6" cy="5" r="2"/><path d="M1 13c0-2.8 2.2-5 5-5h0c2.8 0 5 2.2 5 5"/><circle cx="12" cy="5" r="1.5"/></svg></div>
        <div class="kpi-lbl">Penerima Aktif</div>
        <div class="kpi-val kv-b" id="k-rec">—</div>
        <div class="kpi-hint">Panti & komunitas</div>
      </div>
      <div class="kpi kpi-a">
        <div class="kpi-ic kic-a"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="var(--gold)" stroke-width="1.8"><path d="M8 2v12M2 8h12"/></svg></div>
        <div class="kpi-lbl">Total Makanan</div>
        <div class="kpi-val kv-a" id="k-kg">—</div>
        <div class="kpi-hint">Kilogram tersedia</div>
      </div>
      <div class="kpi kpi-r">
        <div class="kpi-ic kic-r"><svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="var(--rust)" stroke-width="1.8"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg></div>
        <div class="kpi-lbl">Kritis (≤6 jam)</div>
        <div class="kpi-val kv-r" id="k-krit">—</div>
        <div class="kpi-hint">Segera distribusikan</div>
      </div>
    </div>

    <!-- CHARTS ROW -->
    <div class="g2" style="margin-bottom:18px">
      <div class="panel">
        <div class="ph">
          <span class="ph-title">Tren Donasi 7 Hari Terakhir</span>
          <span class="tag tag-g" style="font-size:10px">kg/hari</span>
        </div>
        <div class="pb"><div class="chart-wrap"><canvas id="chart-tren"></canvas></div></div>
      </div>
      <div class="panel">
        <div class="ph">
          <span class="ph-title">Distribusi per Jenis Penerima</span>
          <span class="tag tag-b" style="font-size:10px">Proporsi</span>
        </div>
        <div class="pb" style="display:flex;align-items:center;gap:20px">
          <div style="flex:1;max-width:160px;margin:0 auto"><canvas id="chart-pie"></canvas></div>
          <div id="pie-legend" style="flex:1"></div>
        </div>
      </div>
    </div>

    <div class="g2">
      <div class="panel">
        <div class="ph"><span class="ph-title">AI Insights</span><span class="tag tag-g" style="font-size:10px">Real-time</span></div>
        <div class="pb" id="ai-panel">
          <div class="empty"><div class="empty-t">Jalankan analisis untuk insight</div><div class="empty-s">AI akan memberikan rekomendasi otomatis</div></div>
        </div>
      </div>
      <div class="panel">
        <div class="ph"><span class="ph-title">Bobot Kriteria ANP</span><span class="tag tag-n" id="cr-tag">—</span></div>
        <div class="pb" id="w-panel">
          <div class="empty"><div class="empty-t">Jalankan analisis terlebih dahulu</div></div>
        </div>
      </div>
    </div>

    <div class="g2">
      <div class="panel">
        <div class="ph"><span class="ph-title">Top Rekomendasi Distribusi</span><button class="btn btn-ghost btn-sm" onclick="dgo('ranking')">Lihat semua →</button></div>
        <div class="pb" id="top-panel"><div class="empty"><div class="empty-t">Belum ada hasil analisis</div></div></div>
      </div>
      <div class="panel">
        <div class="ph"><span class="ph-title">Donasi Kritis</span><span class="tag tag-r">Segera!</span></div>
        <div class="pb" id="krit-panel"><div class="empty"><div class="empty-t" style="color:var(--leaf)">✓ Tidak ada donasi kritis</div></div></div>
      </div>
    </div>

    <div class="panel">
      <div class="ph"><span class="ph-title">Kriteria Analisis ANP + MOORA</span></div>
      <div class="pb">
        <div class="cr-grid">
          <div class="cr-c cr-ben"><div class="cr-type">BENEFIT ↑</div><div class="cr-h">Jumlah Makanan</div><div class="cr-d">Semakin banyak (kg), semakin prioritas untuk segera disalurkan.</div></div>
          <div class="cr-c cr-cost"><div class="cr-type">COST ↓</div><div class="cr-h">Jarak ke Penerima</div><div class="cr-d">Dihitung otomatis via haversine dari koordinat GPS (km).</div></div>
          <div class="cr-c cr-ben"><div class="cr-type">BENEFIT ↑</div><div class="cr-h">Urgensi Penerima</div><div class="cr-d">Skor 1–5. Panti asuhan & lansia = urgensi tinggi.</div></div>
          <div class="cr-c cr-cost"><div class="cr-type">COST ↓</div><div class="cr-h">Waktu Kadaluarsa</div><div class="cr-d">Jam tersisa. Makin sedikit = lebih diprioritaskan.</div></div>
          <div class="cr-c cr-ben"><div class="cr-type">BENEFIT ↑</div><div class="cr-h">Kapasitas Penerima</div><div class="cr-d">Skor 1–5 kemampuan menerima & mendistribusikan makanan.</div></div>
          <div class="cr-c cr-neu"><div class="cr-type">OUTPUT</div><div class="cr-h">Y-Score MOORA</div><div class="cr-d">Benefit − Cost. Makin tinggi = prioritas distribusi utama.</div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- DONASI -->
  <div id="d-donasi" class="d-pg d-wrap">
    <div class="panel">
      <div class="ph"><span class="ph-title">Daftar Donasi Makanan</span><button class="btn btn-ghost btn-sm" onclick="dgo('upload')">+ Upload Excel</button></div>
      <div class="tscroll">
        <table><thead><tr><th>#</th><th>Nama Donasi</th><th>Restoran</th><th>Jenis</th><th>Jumlah</th><th>Kadaluarsa</th><th>Status</th><th></th></tr></thead>
        <tbody id="tb-don"><tr><td colspan="8" style="text-align:center;padding:40px;color:var(--ink3)">Memuat...</td></tr></tbody></table>
      </div>
      <div class="tf"><span id="inf-don">—</span><button class="btn btn-ghost btn-sm" onclick="loadDonasi()">Refresh</button></div>
    </div>
    <div class="panel">
      <div class="ph"><span class="ph-title">Tambah Donasi Manual</span></div>
      <div class="pb">
        <div class="g2">
          <div class="fg"><div class="fl">Nama Donasi *</div><input class="fi" id="dn-name" placeholder="Nasi Box Sisa Makan Siang"></div>
          <div class="fg"><div class="fl">Restoran / Donatur *</div><input class="fi" id="dn-resto" placeholder="Warung Makan Ibu Sri"></div>
          <div class="fg"><div class="fl">Jenis Makanan</div><input class="fi" id="dn-jenis" placeholder="Nasi & Lauk, Roti, dll"></div>
          <div class="fg"><div class="fl">Jumlah (kg) *</div><input class="fi" id="dn-kg" type="number" step="0.5" min="0.5" placeholder="10"></div>
          <div class="fg"><div class="fl">Waktu Kadaluarsa (jam) *</div><input class="fi" id="dn-jam" type="number" min="1" max="72" placeholder="8"><div class="fh">1–72 jam dari sekarang</div></div>
          <div class="fg"><div class="fl">Deskripsi</div><input class="fi" id="dn-desc" placeholder="Kondisi makanan, pantangan, dll"></div>
        </div>
        <button class="btn btn-primary" onclick="simpanDonasi()">Simpan Donasi</button>
      </div>
    </div>
  </div>

  <!-- PENERIMA -->
  <div id="d-penerima" class="d-pg d-wrap">
    <div class="panel">
      <div class="ph"><span class="ph-title">Daftar Penerima</span><button class="btn btn-ghost btn-sm" onclick="dgo('upload')">+ Upload Excel</button></div>
      <div class="tscroll">
        <table><thead><tr><th>#</th><th>Nama</th><th>Jenis</th><th>Urgensi</th><th>Kapasitas</th><th>Jiwa</th><th>Status</th><th></th></tr></thead>
        <tbody id="tb-rec"><tr><td colspan="8" style="text-align:center;padding:40px;color:var(--ink3)">Memuat...</td></tr></tbody></table>
      </div>
      <div class="tf"><span id="inf-rec">—</span><button class="btn btn-ghost btn-sm" onclick="loadPenerima()">Refresh</button></div>
    </div>
    <div class="panel">
      <div class="ph"><span class="ph-title">Tambah Penerima Manual</span></div>
      <div class="pb">
        <div class="g2">
          <div class="fg"><div class="fl">Nama Penerima *</div><input class="fi" id="rc-name" placeholder="Panti Asuhan Al-Hikmah"></div>
          <div class="fg"><div class="fl">Jenis Penerima</div><select class="fi" id="rc-jenis"><option value="">Pilih jenis...</option><option>Panti Asuhan</option><option>Panti Jompo</option><option>Rumah Singgah</option><option>Komunitas</option><option>Masjid/Mushola</option><option>Posyandu</option><option>Lainnya</option></select></div>
          <div class="fg"><div class="fl">Urgensi (1–5) *</div><input class="fi" id="rc-urgensi" type="number" min="1" max="5" placeholder="5"><div class="fh">1=Rendah, 5=Sangat Mendesak</div></div>
          <div class="fg"><div class="fl">Kapasitas (1–5) *</div><input class="fi" id="rc-kapasitas" type="number" min="1" max="5" placeholder="4"></div>
          <div class="fg"><div class="fl">Jumlah Jiwa</div><input class="fi" id="rc-jiwa" type="number" min="0" placeholder="75"></div>
          <div class="fg"><div class="fl">PIC</div><input class="fi" id="rc-pic" placeholder="Nama koordinator"></div>
          <div class="fg"><div class="fl">Latitude</div><input class="fi" id="rc-lat" type="number" step="any" placeholder="-6.2088"></div>
          <div class="fg"><div class="fl">Longitude</div><input class="fi" id="rc-lng" type="number" step="any" placeholder="106.8456"></div>
        </div>
        <button class="btn btn-primary" onclick="simpanPenerima()">Simpan Penerima</button>
      </div>
    </div>
  </div>

  <!-- ANALISIS -->
  <div id="d-analisis" class="d-pg d-wrap">
    <div class="d-steps">
      <div class="d-step done"><span class="d-step-n">01</span>Data Donasi</div>
      <div class="d-step done"><span class="d-step-n">02</span>Data Penerima</div>
      <div class="d-step"><span class="d-step-n">03</span>Konfigurasi</div>
      <div class="d-step"><span class="d-step-n">04</span>Jalankan ANP</div>
      <div class="d-step"><span class="d-step-n">05</span>Hasil MOORA</div>
    </div>
    <div class="panel">
      <div class="ph"><span class="ph-title">Konfigurasi Analisis</span></div>
      <div class="pb">
        <div style="background:var(--leaf-xx);border:1px solid var(--leaf-x);border-radius:var(--r);padding:12px 14px;margin-bottom:18px;font-size:12.5px;color:var(--ink2);display:flex;gap:10px;align-items:flex-start">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="var(--leaf)" stroke-width="1.7" style="flex-shrink:0;margin-top:1px"><circle cx="8" cy="8" r="6"/><path d="M8 7v4M8 5v1"/></svg>
          Sistem menjalankan <strong>ANP</strong> untuk bobot kriteria, lalu <strong>MOORA</strong> untuk meranking pasangan donasi × penerima. CR harus &lt; 0.10 agar analisis valid.
        </div>
        <div class="g2">
          <div class="fg"><div class="fl">Nama Sesi</div><input class="fi" id="a-sesi" placeholder="Distribusi Jumat 25 April"></div>
          <div class="fg"><div class="fl">Nama Titik Distribusi</div><input class="fi" id="a-cname" placeholder="Dapur Sosial Menteng"></div>
          <div class="fg"><div class="fl">Latitude Titik Distribusi *</div><input class="fi" id="a-lat" type="number" step="any" value="-6.2088"><div class="fh">Koordinat titik kumpul</div></div>
          <div class="fg"><div class="fl">Longitude Titik Distribusi *</div><input class="fi" id="a-lng" type="number" step="any" value="106.8456"></div>
        </div>
        <div style="display:flex;align-items:center;gap:14px;margin-top:6px">
          <button class="btn btn-primary" id="btn-run" onclick="runAnalysis()">
            <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="3,2 13,8 3,14"/></svg>
            Jalankan ANP + MOORA
          </button>
          <span style="font-size:12px;color:var(--ink3)" id="n-data">Memuat data...</span>
        </div>
      </div>
    </div>
    <div class="panel">
      <div class="ph"><span class="ph-title">Pairwise Comparison Matrix (ANP)</span><span class="tag tag-g">Expert Judgment</span></div>
      <div class="pb">
        <div style="font-size:12px;color:var(--ink3);margin-bottom:12px">Matriks dikalibrasi untuk food waste redistribution. CR = <span class="mono" style="color:var(--leaf)">~0.023</span></div>
        <div class="tscroll">
          <table id="pcm-table">
            <thead><tr><th></th><th>Jml Makanan</th><th>Jarak</th><th>Urgensi</th><th>Kadaluarsa</th><th>Kapasitas</th></tr></thead>
            <tbody id="pcm-tbody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- RANKING -->
  <div id="d-ranking" class="d-pg d-wrap">
    <div style="display:flex;gap:8px;margin-bottom:18px;align-items:center;flex-wrap:wrap">
      <select class="fi" id="sesi-sel" style="width:auto;min-width:240px" onchange="loadRanking()"><option value="">Pilih sesi analisis...</option></select>
      <button class="btn btn-ghost btn-sm" onclick="loadSesiList()">↻ Refresh</button>
    </div>
    <div id="r-empty" class="panel">
      <div class="pb empty">
        <svg width="40" height="40" viewBox="0 0 16 16" fill="none" stroke="var(--ink3)" stroke-width="1.2"><path d="M2 10l4-4 3 3 5-6"/></svg>
        <div class="empty-t">Pilih sesi atau jalankan analisis baru</div>
        <div class="empty-s">Hasil ranking ANP+MOORA akan tampil di sini</div>
        <button class="btn btn-primary btn-sm" onclick="dgo('analisis')" style="margin-top:14px">Jalankan Analisis</button>
      </div>
    </div>
    <div id="r-content" style="display:none">
      <div class="panel" style="margin-bottom:18px">
        <div class="pb">
          <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px">
            <div><div style="font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px">Sesi</div><div style="font-weight:700;font-family:var(--serif);font-size:15px" id="r-sesi">—</div></div>
            <div><div style="font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px">Titik Distribusi</div><div style="font-weight:600;font-size:13px" id="r-center">—</div></div>
            <div><div style="font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px">CI Value</div><div style="font-weight:700;font-family:var(--mono);color:var(--leaf)" id="r-ci">—</div></div>
            <div><div style="font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:.07em;margin-bottom:4px">Total Pasangan</div><div style="font-weight:700" id="r-total">—</div></div>
          </div>
          <div class="divider"></div>
          <div style="font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:.07em;margin-bottom:12px">Bobot Kriteria ANP</div>
          <div id="r-bars"></div>
          <div class="divider"></div>
          <div id="r-insights"></div>
        </div>
      </div>
      <div class="panel">
        <div class="ph">
          <span class="ph-title">Hasil Ranking Distribusi MOORA</span>
          <div style="display:flex;gap:8px">
            <span class="tag tag-n" style="font-size:10px">Klik "Tandai Selesai" untuk konfirmasi distribusi</span>
            <button class="btn btn-ghost btn-sm" onclick="exportCSV()">↓ Export CSV</button>
          </div>
        </div>
        <div class="tscroll">
          <table>
            <thead><tr><th>Rank</th><th>Donasi</th><th>Restoran</th><th>Penerima</th><th>Jenis</th><th>Y-Score</th><th>Jarak</th><th>Kadaluarsa</th><th>Urgensi</th><th>Prioritas</th><th>Aksi</th><th></th></tr></thead>
            <tbody id="tb-rank"></tbody>
          </table>
        </div>
        <div class="tf"><span id="r-info">—</span></div>
      </div>
    </div>
  </div>

  <!-- UPLOAD -->
  <div id="d-upload" class="d-pg d-wrap">
    <div class="g2" style="margin-bottom:18px">
      <div class="panel" style="margin-bottom:0">
        <div class="ph"><span class="ph-title">Upload Data Donasi</span><span class="tag tag-g">Restoran</span></div>
        <div class="pb">
          <div class="drop" id="drop-don" onclick="document.getElementById('file-don').click()" ondragover="event.preventDefault();this.classList.add('over')" ondragleave="this.classList.remove('over')" ondrop="onDrop(event,'don')">
            <div class="drop-icon"><svg width="22" height="22" viewBox="0 0 16 16" fill="none" stroke="var(--ink3)" stroke-width="1.5"><path d="M8 10V4M5 7l3-3 3 3"/><path d="M2 12h12"/></svg></div>
            <div class="drop-title">Upload Excel Donasi</div>
            <div class="drop-sub">.xlsx / .xls — maks 10MB</div>
            <input type="file" id="file-don" accept=".xlsx,.xls" style="display:none" onchange="onFile(this,'don')">
          </div>
          <div id="prev-don" style="display:none;margin-top:10px;background:var(--bg);border:1px solid var(--border);border-radius:var(--r);padding:10px">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <div><div style="font-weight:600;font-size:13px" id="fn-don">—</div><div style="font-size:11px;color:var(--ink3)" id="fs-don">—</div></div>
              <button class="btn btn-danger btn-sm" onclick="clearFile('don')">✕</button>
            </div>
          </div>
          <div style="display:flex;align-items:center;gap:8px;margin-top:10px">
            <input type="checkbox" id="rep-don" style="accent-color:var(--leaf)">
            <label for="rep-don" style="font-size:12px;color:var(--ink2)">Hapus data lama sebelum import</label>
          </div>
          <button class="btn btn-primary btn-sm" id="btn-don" onclick="doUpload('don')" disabled style="margin-top:10px">Import Donasi</button>
          <div id="res-don" style="display:none;margin-top:10px;border-radius:var(--r);padding:10px;font-size:12.5px"></div>
        </div>
      </div>
      <div class="panel" style="margin-bottom:0">
        <div class="ph"><span class="ph-title">Upload Data Penerima</span><span class="tag tag-b">Panti / Komunitas</span></div>
        <div class="pb">
          <div class="drop" id="drop-rec" onclick="document.getElementById('file-rec').click()" ondragover="event.preventDefault();this.classList.add('over')" ondragleave="this.classList.remove('over')" ondrop="onDrop(event,'rec')">
            <div class="drop-icon"><svg width="22" height="22" viewBox="0 0 16 16" fill="none" stroke="var(--ink3)" stroke-width="1.5"><circle cx="6" cy="5" r="2"/><path d="M1 13c0-2.8 2.2-5 5-5h0c2.8 0 5 2.2 5 5"/><circle cx="12" cy="5" r="1.5"/></svg></div>
            <div class="drop-title">Upload Excel Penerima</div>
            <div class="drop-sub">.xlsx / .xls — maks 10MB</div>
            <input type="file" id="file-rec" accept=".xlsx,.xls" style="display:none" onchange="onFile(this,'rec')">
          </div>
          <div id="prev-rec" style="display:none;margin-top:10px;background:var(--bg);border:1px solid var(--border);border-radius:var(--r);padding:10px">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <div><div style="font-weight:600;font-size:13px" id="fn-rec">—</div><div style="font-size:11px;color:var(--ink3)" id="fs-rec">—</div></div>
              <button class="btn btn-danger btn-sm" onclick="clearFile('rec')">✕</button>
            </div>
          </div>
          <div style="display:flex;align-items:center;gap:8px;margin-top:10px">
            <input type="checkbox" id="rep-rec" style="accent-color:var(--leaf)">
            <label for="rep-rec" style="font-size:12px;color:var(--ink2)">Hapus data lama sebelum import</label>
          </div>
          <button class="btn btn-primary btn-sm" id="btn-rec" onclick="doUpload('rec')" disabled style="margin-top:10px">Import Penerima</button>
          <div id="res-rec" style="display:none;margin-top:10px;border-radius:var(--r);padding:10px;font-size:12.5px"></div>
        </div>
      </div>
    </div>
    <div class="panel">
      <div class="ph"><span class="ph-title">Panduan Format Excel</span></div>
      <div class="pb">
        <div class="g2">
          <div>
            <div style="font-size:13px;font-weight:700;color:var(--leaf);margin-bottom:12px">📋 Sheet Donasi Makanan</div>
            <div class="tscroll"><table style="font-size:12px"><thead><tr><th>Kolom</th><th>Field</th><th>Wajib</th></tr></thead><tbody>
              <tr><td class="mono">Nama Donasi</td><td>Nama donasi</td><td><span class="tag tag-r">✓</span></td></tr>
              <tr><td class="mono">Restoran</td><td>Donatur</td><td><span class="tag tag-r">✓</span></td></tr>
              <tr><td class="mono">Jenis Makanan</td><td>Kategori</td><td><span class="tag tag-n">—</span></td></tr>
              <tr><td class="mono">Jumlah (kg)</td><td>Berat (kg)</td><td><span class="tag tag-r">✓</span></td></tr>
              <tr><td class="mono">Kadaluarsa (jam)</td><td>Jam tersisa</td><td><span class="tag tag-r">✓</span></td></tr>
            </tbody></table></div>
          </div>
          <div>
            <div style="font-size:13px;font-weight:700;color:var(--blue);margin-bottom:12px">👥 Sheet Penerima</div>
            <div class="tscroll"><table style="font-size:12px"><thead><tr><th>Kolom</th><th>Field</th><th>Wajib</th></tr></thead><tbody>
              <tr><td class="mono">Nama Penerima</td><td>Nama</td><td><span class="tag tag-r">✓</span></td></tr>
              <tr><td class="mono">Jenis Penerima</td><td>Kategori</td><td><span class="tag tag-n">—</span></td></tr>
              <tr><td class="mono">Urgensi</td><td>Skor 1–5</td><td><span class="tag tag-r">✓</span></td></tr>
              <tr><td class="mono">Kapasitas</td><td>Skor 1–5</td><td><span class="tag tag-r">✓</span></td></tr>
              <tr><td class="mono">Latitude / Longitude</td><td>Koordinat</td><td><span class="tag tag-n">—</span></td></tr>
            </tbody></table></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
</div>

<!-- MODAL -->
<div class="modal" id="modal" onclick="if(event.target===this)closeModal()">
  <div class="modal-box">
    <div class="modal-h">
      <div>
        <div style="font-family:var(--serif);font-size:17px" id="m-title">—</div>
        <div style="font-size:12px;color:var(--ink3)" id="m-sub">—</div>
      </div>
      <div class="mclose" onclick="closeModal()">✕</div>
    </div>
    <div class="modal-b" id="m-body"></div>
  </div>
</div>
<div class="overlay" id="overlay" style="display:none">
  <div class="overlay-box">
    <div class="spin"></div>
    <div class="ov-msg" id="ov-msg">Memproses...</div>
    <div class="ov-sub" id="ov-sub">Harap tunggu sebentar</div>
  </div>
</div>

<div class="toasts" id="toasts"></div>

<script>

const THEME_KEY = 'nc-theme';
function getPreferredTheme() {
  const saved = localStorage.getItem(THEME_KEY);
  if (saved) return saved;
  return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}
function applyTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  localStorage.setItem(THEME_KEY, theme);
  updateThemeIcons(theme);
  if (window.chartTren) updateChartColors();
}
function toggleTheme() {
  const cur = document.documentElement.getAttribute('data-theme');
  applyTheme(cur === 'dark' ? 'light' : 'dark');
}
function updateThemeIcons(theme) {
  const moonPath = '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>';
  const sunPath = '<circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>';
  const ico = theme === 'dark' ? moonPath : sunPath;
  ['theme-icon','dash-theme-icon'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.innerHTML = ico;
  });
}
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
  if (!localStorage.getItem(THEME_KEY)) applyTheme(e.matches ? 'dark' : 'light');
});
// Apply on load
applyTheme(getPreferredTheme());

let lenis;
document.addEventListener('DOMContentLoaded', () => {
  // Init Lenis smooth scroll (landing only)
  if (typeof Lenis !== 'undefined') {
    lenis = new Lenis({ duration: 1.2, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
    function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
    requestAnimationFrame(raf);
  }
  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    const tl = gsap.timeline({ delay: 0.1 });
    tl.to('#hero-label',   { opacity: 1, y: 0, duration: .6, ease: 'power3.out' })
      .to('#hero-title',   { opacity: 1, y: 0, duration: .7, ease: 'power3.out' }, '-=.3')
      .to('#hero-sub',     { opacity: 1, y: 0, duration: .6, ease: 'power3.out' }, '-=.4')
      .to('#hero-actions', { opacity: 1, y: 0, duration: .5, ease: 'power3.out' }, '-=.4')
      .to('#hero-visual',  { opacity: 1, y: 0, duration: .8, ease: 'power3.out' }, '-=.6');

    document.querySelectorAll('[data-reveal]').forEach(el => {
      ScrollTrigger.create({
        trigger: el, start: 'top 85%',
        onEnter: () => el.classList.add('revealed'),
        once: true,
      });
    });

    gsap.to('.hero-orb-1', { y: -60, scrollTrigger: { trigger: '.hero', scrub: 1.5 } });
    gsap.to('.hero-orb-2', { y: 40,  scrollTrigger: { trigger: '.hero', scrub: 1.2 } });
  }

  // Scroll Spy for nav
  setupScrollSpy();
  initCharts();
});

function setupScrollSpy() {
  const sections = ['how','teknologi','dampak'];
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        document.querySelectorAll('.nav-links a').forEach(a => a.classList.remove('active'));
        const link = document.querySelector(`.nav-links a[data-section="${entry.target.id}"]`);
        if (link) link.classList.add('active');
      }
    });
  }, { threshold: 0.4 });
  sections.forEach(id => {
    const el = document.getElementById(id);
    if (el) observer.observe(el);
  });

  window.addEventListener('scroll', () => {
    const nav = document.getElementById('main-nav');
    if (nav) nav.classList.toggle('scrolled', window.scrollY > 20);
    // Remove active if scrolled back to top
    if (window.scrollY < 200) {
      document.querySelectorAll('.nav-links a').forEach(a => a.classList.remove('active'));
    }
  }, { passive: true });
}

let chartTren, chartPie;
const CHART_COLORS = {
  leaf:   '#2A6840', leafA: 'rgba(42,104,64,.15)',
  gold:   '#B87A1A', goldA: 'rgba(184,122,26,.15)',
  rust:   '#B83A2A', blue:  '#1A5A8A', teal: '#147A6A',
  purple: '#6A3A8A',
};

function getChartThemeColors() {
  const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
  return {
    text:    isDark ? 'rgba(242,238,228,.5)'  : 'rgba(22,18,11,.4)',
    grid:    isDark ? 'rgba(242,238,228,.06)' : 'rgba(22,18,11,.06)',
    surface: isDark ? '#1A1710' : '#FFFFFF',
    bar:     isDark ? '#4AB870' : '#2A6840',
    barA:    isDark ? 'rgba(74,184,112,.15)'  : 'rgba(42,104,64,.12)',
  };
}

function initCharts() {
  if (typeof Chart === 'undefined') return;
  Chart.defaults.font.family = "'Outfit', sans-serif";

  const days = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
  const trendData = [32, 45, 28, 62, 51, 74, 43];
  const tc = getChartThemeColors();

  const trenCtx = document.getElementById('chart-tren');
  if (trenCtx) {
    chartTren = new Chart(trenCtx, {
      type: 'bar',
      data: {
        labels: days,
        datasets: [{
          label: 'kg donasi',
          data: trendData,
          backgroundColor: tc.barA,
          borderColor: tc.bar,
          borderWidth: 1.5,
          borderRadius: 6,
          borderSkipped: false,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` ${ctx.raw} kg` } } },
        scales: {
          x: { grid: { color: tc.grid }, ticks: { color: tc.text, font: { size: 11 } }, border: { display: false } },
          y: { grid: { color: tc.grid }, ticks: { color: tc.text, font: { size: 11 } }, border: { display: false } }
        }
      }
    });
  }

  const pieData = [38, 25, 18, 12, 7];
  const pieLabels = ['Panti Asuhan','Komunitas','Masjid/Mushola','Panti Jompo','Lainnya'];
  const pieColors = [CHART_COLORS.leaf, CHART_COLORS.blue, CHART_COLORS.gold, CHART_COLORS.teal, CHART_COLORS.purple];

  const pieCtx = document.getElementById('chart-pie');
  if (pieCtx) {
    chartPie = new Chart(pieCtx, {
      type: 'doughnut',
      data: {
        labels: pieLabels,
        datasets: [{
          data: pieData,
          backgroundColor: pieColors,
          borderWidth: 0,
          hoverOffset: 6,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: true,
        cutout: '68%',
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw}%` } }
        }
      }
    });
    const legend = document.getElementById('pie-legend');
    if (legend) {
      legend.innerHTML = pieLabels.map((l,i) => `
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
          <div style="width:10px;height:10px;border-radius:3px;background:${pieColors[i]};flex-shrink:0"></div>
          <span style="font-size:12px;color:var(--ink2)">${l}</span>
          <span style="margin-left:auto;font-family:var(--mono);font-size:11.5px;color:var(--ink3)">${pieData[i]}%</span>
        </div>`).join('');
    }
  }
}

function updateChartColors() {
  if (!chartTren) return;
  const tc = getChartThemeColors();
  chartTren.data.datasets[0].backgroundColor = tc.barA;
  chartTren.data.datasets[0].borderColor = tc.bar;
  chartTren.options.scales.x.grid.color = tc.grid;
  chartTren.options.scales.x.ticks.color = tc.text;
  chartTren.options.scales.y.grid.color = tc.grid;
  chartTren.options.scales.y.ticks.color = tc.text;
  chartTren.update();
}

let isLoggedIn = false;
let lRankings = [];
let selFiles = { don: null, rec: null };
let confirmedRows = new Set();

function showView(v) {
  document.querySelectorAll('.view').forEach(el => el.classList.remove('on'));
  const el = document.getElementById('view-' + v);
  if (el) el.classList.add('on');
  if (v === 'dash' || v === 'landing') window.scrollTo(0,0);
  if (lenis) { if (v !== 'landing') lenis.stop(); else lenis.start(); }
}

function doLogin() {
  const email = document.getElementById('l-email').value.trim();
  const pass  = document.getElementById('l-pass').value;
  const errEl = document.getElementById('login-err');
  errEl.classList.remove('on');
  if (email === 'admin@nutricycle.ai' && pass === 'nutricycle123') {
    isLoggedIn = true;
    showView('dash');
    loadDash(); renderPCM(); updN();
    setTimeout(() => initCharts(), 200);
    toast('Selamat datang, Admin!');
  } else {
    errEl.classList.add('on');
  }
}
function doLogout() {
  if (!confirm('Keluar dari dashboard?')) return;
  isLoggedIn = false;
  showView('landing');
  toast('Berhasil keluar');
}

const D_INFO = {
  overview:  { h:'Overview',           s:'Ringkasan sistem NutriCycle' },
  donasi:    { h:'Donasi Makanan',      s:'Kelola data donasi dari restoran' },
  penerima:  { h:'Penerima',            s:'Kelola panti, komunitas, masjid' },
  analisis:  { h:'Jalankan Analisis',   s:'Konfigurasi dan jalankan ANP + MOORA' },
  ranking:   { h:'Hasil Distribusi',    s:'Ranking pasangan distribusi terbaik' },
  upload:    { h:'Upload Excel',        s:'Import dataset dari file Excel' },
};

function dgo(p) {
  document.querySelectorAll('.d-pg').forEach(el => el.classList.remove('on'));
  document.querySelectorAll('.d-sb-btn').forEach(el => el.classList.remove('active'));
  const pg = document.getElementById('d-' + p);
  if (pg) pg.classList.add('on');

  document.querySelectorAll('.d-sb-btn').forEach(btn => {
    const t = btn.textContent.trim();
    const info = D_INFO[p];
    if (info && t.startsWith(info.h.split(' ')[0])) btn.classList.add('active');
  });
  const info = D_INFO[p] || { h: p, s: '' };
  document.getElementById('d-ph').textContent = info.h;
  document.getElementById('d-ps').textContent = info.s;
  if (p === 'overview')  { loadDash(); setTimeout(initCharts, 100); }
  if (p === 'donasi')    loadDonasi();
  if (p === 'penerima')  loadPenerima();
  if (p === 'analisis')  { renderPCM(); updN(); }
  if (p === 'ranking')   loadSesiList();
}

function toast(msg, type = 'ok') {
  const c = document.getElementById('toasts');
  const el = document.createElement('div');
  el.className = `toast ${type}`;
  const colors = { ok: 'var(--leaf)', warn: 'var(--gold)', err: 'var(--rust)' };
  const icons  = { ok: '✓', warn: '⚠', err: '✕' };
  el.innerHTML = `<span style="font-weight:800;color:${colors[type]||colors.ok}">${icons[type]||'·'}</span><span>${msg}</span>`;
  c.appendChild(el);
  setTimeout(() => { el.style.opacity = '0'; el.style.transform = 'translateY(4px)'; }, 2800);
  setTimeout(() => el.remove(), 3100);
}
function showOv(msg='Memproses...', sub='Harap tunggu sebentar') {
  document.getElementById('overlay').style.display = 'flex';
  document.getElementById('ov-msg').textContent = msg;
  document.getElementById('ov-sub').textContent = sub;
}
function hideOv() { document.getElementById('overlay').style.display = 'none'; }
async function req(path, opts = {}) {
  const res = await fetch('/api' + path, {
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
               'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
    ...opts
  });
  return res.json();
}
function setAnp(ok) {
  const dot = document.getElementById('anp-dot');
  const val = document.getElementById('anp-val');
  dot.className = 'anp-dot ' + (ok ? 'ok' : 'err');
  val.textContent = ok ? 'OK ✓' : 'Gagal';
  val.className = 'anp-val ' + (ok ? 'ok' : 'err');
}

const PCM  = [[1,3,.5,1/3,2],[1/3,1,1/3,.2,.5],[2,3,1,.5,3],[3,5,2,1,3],[.5,2,1/3,1/3,1]];
const PLBLS = ['Jumlah Makanan','Jarak','Urgensi Penerima','Waktu Kadaluarsa','Kapasitas'];
const WKEYS  = ['jumlah_makanan','jarak','urgensi_penerima','waktu_kadaluarsa','kapasitas'];
const WLBLS  = { jumlah_makanan:'Jumlah Makanan',jarak:'Jarak',urgensi_penerima:'Urgensi Penerima',waktu_kadaluarsa:'Waktu Kadaluarsa',kapasitas:'Kapasitas' };
const WCOLS  = ['var(--leaf)','var(--blue)','var(--rust)','var(--gold)','var(--teal)'];
const PRIO_CLS = { 'Prioritas Utama':'pr-1','Prioritas Menengah':'pr-2','Prioritas Rendah':'pr-3' };
const I_ICON  = {
  warning: '<path d="M8 3L14 13H2L8 3z"/><path d="M8 7v3M8 11v1"/>',
  info:    '<circle cx="8" cy="8" r="6"/><path d="M8 7v4M8 5v1"/>',
  success: '<circle cx="8" cy="8" r="6"/><path d="M5 8l2 2 4-4"/>',
  impact:  '<path d="M8 2C5 2 2 5 2 8s3 6 6 6 6-3 6-6-3-6-6-6z" opacity=".3"/><path d="M5 8c0-1.7 1.3-3 3-3s3 1.3 3 3-1.3 3-3 3"/>',
};
const I_COL  = { warning:'var(--gold)',info:'var(--blue)',success:'var(--leaf)',impact:'var(--teal)' };
const I_BG   = { warning:'i-warn',info:'i-info',success:'i-ok',impact:'i-imp' };

function renderPCM() {
  document.getElementById('pcm-tbody').innerHTML = PCM.map((row,i) => `
    <tr><td style="font-weight:600;color:var(--ink2)">${PLBLS[i]}</td>
    ${row.map((v,j) => {
      const d = v===1?'1':v>=1?v.toFixed(0):'1/'+Math.round(1/v);
      const c = i===j?'color:var(--ink3)':v>1?'color:var(--leaf)':'color:var(--gold)';
      return `<td class="mono" style="${c}">${d}</td>`;
    }).join('')}</tr>`).join('');
}

async function loadDash() {
  try {
    const [ds,rs,sess] = await Promise.all([req('/donations/stats'),req('/recipients/stats'),req('/distribution')]);
    document.getElementById('k-don').textContent  = ds.total ?? '—';
    document.getElementById('k-rec').textContent  = rs.total ?? '—';
    document.getElementById('k-kg').textContent   = ds.total_kg ? Number(ds.total_kg).toFixed(1)+' kg' : '—';
    document.getElementById('k-krit').textContent = ds.kritis ?? '0';
    document.getElementById('nb-don').textContent = ds.total ?? 0;
    document.getElementById('nb-rec').textContent = rs.total ?? 0;
    const valid = sess.data?.find(s => parseInt(s.results_count)>0);
    if (valid) { document.getElementById('nb-rank').textContent = valid.results_count; const d = await req('/distribution/'+valid.id); if (d.success) renderDashSess(d.session,d.rankings,d.insights); }
    const kr = await req('/donations?status=tersedia');
    const krit = (kr.data||[]).filter(d => (d.waktu_kadaluarsa||99)<=6);
    renderKritPanel(krit);
  } catch(e) { console.error(e); }
}
function renderKritPanel(list) {
  const el = document.getElementById('krit-panel');
  if (!list.length) { el.innerHTML = '<div class="empty" style="padding:20px"><div class="empty-t" style="color:var(--leaf)">✓ Tidak ada donasi kritis</div></div>'; return; }
  el.innerHTML = list.map(d => `<div style="display:flex;align-items:center;gap:8px;background:var(--rust-xx);border:1px solid rgba(184,58,42,.15);border-radius:var(--r);padding:9px 12px;margin-bottom:8px;font-size:12.5px;color:var(--rust);font-weight:600"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg><div style="flex:1"><strong>${d.name}</strong></div><span>${d.waktu_kadaluarsa}j tersisa</span></div>`).join('');
}
function renderDashSess(s,rankings,insights) {
  const crOk = s.cr_passed===true||s.cr_passed===1||s.cr_passed==='1';
  setAnp(crOk);
  document.getElementById('cr-tag').textContent = crOk?'CR Valid':'CR Gagal';
  document.getElementById('cr-tag').className = 'tag '+(crOk?'tag-g':'tag-r');
  const w = {}; WKEYS.forEach(k => { w[k]=parseFloat(s['weight_'+k]??0)||0; });
  const maxW = Math.max(...Object.values(w));
  document.getElementById('w-panel').innerHTML = WKEYS.map((k,i) => `<div class="bar-r"><span class="bar-lbl">${WLBLS[k]}</span><div class="bar-bg"><div class="bar-fill" style="width:${maxW?((w[k]/maxW)*100).toFixed(0):0}%;background:${WCOLS[i]}"></div></div><span class="bar-pct">${(w[k]*100).toFixed(1)}%</span></div>`).join('');
  if (insights?.length) document.getElementById('ai-panel').innerHTML = insights.map(ins => `<div class="insight-card"><div class="i-ic ${I_BG[ins.type]||'i-info'}"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="${I_COL[ins.type]||'var(--blue)'}" stroke-width="1.7">${I_ICON[ins.type]||''}</svg></div><div><div class="i-title">${ins.title}</div><div class="i-msg">${ins.message}</div></div></div>`).join('');
  const top = (rankings||[]).slice(0,5);
  document.getElementById('top-panel').innerHTML = top.length ? top.map((r,i) => {
    const rc = i===0?'rn-1':i===1?'rn-2':i===2?'rn-3':'rn-n';
    return `<div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--border)"><span class="rn ${rc}">${r.rank}</span><div style="flex:1;min-width:0"><div style="font-size:13px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${r.donation_name||'—'}</div><div style="font-size:11px;color:var(--ink3)">→ ${r.recipient_name||'—'}</div></div><div style="text-align:right;flex-shrink:0"><div class="mono" style="color:var(--leaf);font-size:12px">${parseFloat(r.y_score||0).toFixed(4)}</div><span class="prio ${PRIO_CLS[r.kategori_distribusi]||'pr-3'}" style="font-size:10px">${r.kategori_distribusi||'—'}</span></div></div>`;
  }).join('') : '<div class="empty" style="padding:20px"><div class="empty-t">Tidak ada data</div></div>';
}
async function updN() {
  try {
    const [dr,rr] = await Promise.all([req('/donations/stats'),req('/recipients/stats')]);
    document.getElementById('n-data').textContent = `${dr.total||0} donasi × ${rr.total||0} penerima = ${(dr.total||0)*(rr.total||0)} alternatif MOORA`;
    const steps = document.querySelectorAll('.d-step');
    if ((dr.total||0)>0) steps[0].classList.add('done');
    if ((rr.total||0)>0) steps[1].classList.add('done');
  } catch(e){}
}
async function loadDonasi() {
  const r = await req('/donations');
  const list = r.data||[];
  document.getElementById('nb-don').textContent = list.length;
  document.getElementById('inf-don').textContent = `${list.length} donasi`;
  const SC = {tersedia:'tag-g',dijadwalkan:'tag-a',disalurkan:'tag-b',kadaluarsa:'tag-r'};
  const tb = document.getElementById('tb-don');
  if (!list.length) { tb.innerHTML = '<tr><td colspan="8"><div class="empty"><div class="empty-t">Belum ada data donasi</div></div></td></tr>'; return; }
  tb.innerHTML = list.map((d,i) => `<tr><td style="color:var(--ink3)">${i+1}</td><td style="font-weight:700">${d.name}${d.waktu_kadaluarsa<=6?' <span class="tag tag-r" style="font-size:10px">Kritis</span>':''}</td><td style="color:var(--ink2)">${d.restaurant?.name||'—'}</td><td><span class="tag tag-n">${d.jenis_makanan||'—'}</span></td><td class="mono" style="color:var(--leaf)">${Number(d.jumlah_makanan).toFixed(1)} kg</td><td><span class="${d.waktu_kadaluarsa<=6?'tag tag-r':d.waktu_kadaluarsa<=12?'tag tag-a':'tag tag-n'}">${d.waktu_kadaluarsa}j</span></td><td><span class="tag ${SC[d.status]||'tag-n'}">${d.status}</span></td><td><button class="btn btn-danger btn-sm" onclick="delDonasi(${d.id},'${d.name.replace(/'/g,"\\'")}')">Hapus</button></td></tr>`).join('');
}
async function simpanDonasi() {
  const d={restaurant_id:1,name:document.getElementById('dn-name').value.trim(),jenis_makanan:document.getElementById('dn-jenis').value.trim()||null,jumlah_makanan:document.getElementById('dn-kg').value,waktu_kadaluarsa:document.getElementById('dn-jam').value,deskripsi:document.getElementById('dn-desc').value.trim()||null};
  if(!d.name||!d.jumlah_makanan||!d.waktu_kadaluarsa){toast('Lengkapi field wajib','err');return;}
  const r=await req('/donations',{method:'POST',body:JSON.stringify(d)});
  if(r.success){toast('Donasi berhasil ditambahkan');['dn-name','dn-resto','dn-jenis','dn-kg','dn-jam','dn-desc'].forEach(id=>document.getElementById(id).value='');loadDonasi();}else toast(r.message,'err');
}
async function delDonasi(id,name){if(!confirm(`Hapus donasi "${name}"?`))return;const r=await req('/donations/'+id,{method:'DELETE'});if(r.success){toast('Donasi dihapus');loadDonasi();}else toast(r.message,'err');}

async function loadPenerima() {
  const r=await req('/recipients');const list=r.data||[];
  document.getElementById('nb-rec').textContent=list.length;document.getElementById('inf-rec').textContent=`${list.length} penerima`;
  const UL=['','Sangat Rendah','Rendah','Sedang','Mendesak','Sangat Mendesak'];
  const UC=[,'tag-n','tag-n','tag-b','tag-a','tag-r'];
  const JC={'Panti Asuhan':'tag-r','Panti Jompo':'tag-a','Rumah Singgah':'tag-a','Komunitas':'tag-b','Masjid/Mushola':'tag-g','Posyandu':'tag-b','Lainnya':'tag-n'};
  const tb=document.getElementById('tb-rec');
  if(!list.length){tb.innerHTML='<tr><td colspan="8"><div class="empty"><div class="empty-t">Belum ada data penerima</div></div></td></tr>';return;}
  tb.innerHTML=list.map((rec,i)=>`<tr><td style="color:var(--ink3)">${i+1}</td><td style="font-weight:700">${rec.name}</td><td><span class="tag ${JC[rec.jenis_penerima]||'tag-n'}">${rec.jenis_penerima||'—'}</span></td><td><div style="display:flex;align-items:center;gap:6px"><div class="dots">${[...Array(5)].map((_,j)=>`<div class="dot${j<rec.urgensi_penerima?' on':''}"></div>`).join('')}</div><span class="tag ${UC[rec.urgensi_penerima]||'tag-n'}" style="font-size:10px">${UL[rec.urgensi_penerima]||'—'}</span></div></td><td><div class="dots">${[...Array(5)].map((_,j)=>`<div class="dot${j<rec.kapasitas?' on':''}"></div>`).join('')}</div></td><td class="mono">${rec.jumlah_penerima||'—'} jiwa</td><td><span class="tag ${rec.status==='aktif'?'tag-g':'tag-n'}">${rec.status}</span></td><td><button class="btn btn-danger btn-sm" onclick="delPenerima(${rec.id},'${rec.name.replace(/'/g,"\\'")}')">Hapus</button></td></tr>`).join('');
}
async function simpanPenerima(){const d={name:document.getElementById('rc-name').value.trim(),jenis_penerima:document.getElementById('rc-jenis').value||'Lainnya',urgensi_penerima:document.getElementById('rc-urgensi').value,kapasitas:document.getElementById('rc-kapasitas').value,jumlah_penerima:document.getElementById('rc-jiwa').value||null,pic_name:document.getElementById('rc-pic').value.trim()||null,latitude:document.getElementById('rc-lat').value||null,longitude:document.getElementById('rc-lng').value||null};if(!d.name||!d.urgensi_penerima||!d.kapasitas){toast('Lengkapi field wajib','err');return;}const r=await req('/recipients',{method:'POST',body:JSON.stringify(d)});if(r.success){toast('Penerima berhasil ditambahkan');['rc-name','rc-jenis','rc-urgensi','rc-kapasitas','rc-jiwa','rc-pic','rc-lat','rc-lng'].forEach(id=>document.getElementById(id).value='');loadPenerima();}else toast(r.message,'err');}
async function delPenerima(id,name){if(!confirm(`Hapus penerima "${name}"?`))return;const r=await req('/recipients/'+id,{method:'DELETE'});if(r.success){toast('Penerima dihapus');loadPenerima();}else toast(r.message,'err');}

async function runAnalysis() {
  const lat=parseFloat(document.getElementById('a-lat').value);const lng=parseFloat(document.getElementById('a-lng').value);
  const sesi=document.getElementById('a-sesi').value.trim();const cname=document.getElementById('a-cname').value.trim();
  if(isNaN(lat)||isNaN(lng)){toast('Koordinat titik distribusi wajib diisi','err');return;}
  showOv('Menjalankan ANP + MOORA...','Python engine sedang berjalan');
  document.getElementById('btn-run').disabled=true;
  try {
    const r=await req('/distribution/run',{method:'POST',body:JSON.stringify({center:{lat,lng,name:cname||'Titik Distribusi'},session_name:sesi||null})});
    hideOv();document.getElementById('btn-run').disabled=false;
    if(r.success){setAnp(r.session.cr_passed);toast(`Analisis selesai! ${r.session.total_rankings} pasangan diranking`);lRankings=r.rankings;document.querySelectorAll('.d-step')[3].classList.add('done');document.querySelectorAll('.d-step')[4].classList.add('done');setTimeout(()=>dgo('ranking'),400);}
    else toast(r.message,'err');
  } catch(e){hideOv();document.getElementById('btn-run').disabled=false;toast('Error: '+e.message,'err');}
}

async function loadSesiList() {
  const r=await req('/distribution');const sel=document.getElementById('sesi-sel');
  sel.innerHTML='<option value="">Pilih sesi analisis...</option>';
  (r.data||[]).forEach(s=>{const o=document.createElement('option');o.value=s.id;o.textContent=`${s.session_name} (${s.results_count} pasangan) — ${new Date(s.created_at).toLocaleDateString('id')}`;sel.appendChild(o);});
  const valid=r.data?.find(s=>parseInt(s.results_count)>0);if(valid){sel.value=valid.id;await loadRanking();}
}
async function loadRanking() {
  const id=document.getElementById('sesi-sel').value;
  if(!id){document.getElementById('r-content').style.display='none';document.getElementById('r-empty').style.display='block';return;}
  let r;try{r=await req('/distribution/'+id);}catch(e){toast('Gagal memuat: '+e.message,'err');return;}
  if(!r?.success){toast('Gagal memuat: '+(r?.message||'unknown'),'err');return;}
  document.getElementById('r-empty').style.display='none';document.getElementById('r-content').style.display='block';
  const s=r.session||{};const crOk=s.cr_passed===true||s.cr_passed===1||s.cr_passed==='1';setAnp(crOk);
  document.getElementById('r-sesi').textContent=s.session_name||'—';
  document.getElementById('r-center').textContent=`${s.center_name||'—'}`;
  document.getElementById('r-ci').textContent=parseFloat(s.ci_value||0).toFixed(6);
  document.getElementById('r-total').textContent=s.total_rankings??'—';
  const w={};WKEYS.forEach(k=>{w[k]=parseFloat(s['weight_'+k]??0)||0;});const maxW=Math.max(...Object.values(w));
  document.getElementById('r-bars').innerHTML=WKEYS.map((k,i)=>`<div class="bar-r"><span class="bar-lbl">${WLBLS[k]}</span><div class="bar-bg"><div class="bar-fill" style="width:${maxW>0?((w[k]/maxW)*100).toFixed(0):0}%;background:${WCOLS[i]}"></div></div><span class="bar-pct">${(w[k]*100).toFixed(1)}%</span></div>`).join('');
  const insights=r.insights||[];
  document.getElementById('r-insights').innerHTML=insights.length?insights.map(ins=>`<div class="insight-card" style="margin-top:6px"><div class="i-ic ${I_BG[ins.type]||'i-info'}"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="${I_COL[ins.type]||'var(--blue)'}" stroke-width="1.7">${I_ICON[ins.type]||''}</svg></div><div><div class="i-title">${ins.title}</div><div class="i-msg">${ins.message}</div></div></div>`).join('') : '';
  lRankings=r.rankings||[];renderRankTable(lRankings);
  document.getElementById('r-info').textContent=`${lRankings.length} pasangan distribusi`;
  document.getElementById('nb-rank').textContent=lRankings.length;
}

function renderRankTable(ranks) {
  if(!ranks?.length){document.getElementById('tb-rank').innerHTML='<tr><td colspan="12"><div class="empty"><div class="empty-t">Tidak ada data ranking</div></div></td></tr>';return;}
  const ys=ranks.map(r=>parseFloat(r.y_score||0));const maxY=Math.max(...ys);
  document.getElementById('tb-rank').innerHTML=ranks.map(r=>{
    const rc=r.rank===1?'rn-1':r.rank===2?'rn-2':r.rank===3?'rn-3':'rn-n';
    const y=parseFloat(r.y_score||0);
    const yp=maxY>0?Math.max(0,(y/maxY*100)).toFixed(0):0;
    const prio=r.kategori_distribusi||'—';
    const done=confirmedRows.has(r.rank);
    return `<tr>
      <td><span class="rn ${rc}">${r.rank}</span></td>
      <td style="font-weight:700;max-width:140px;overflow:hidden;text-overflow:ellipsis">${r.donation_name||'—'}</td>
      <td style="color:var(--ink3);font-size:12px">${r.restaurant_name||'—'}</td>
      <td style="font-weight:600">${r.recipient_name||'—'}</td>
      <td><span class="tag tag-b" style="font-size:10px">${r.jenis_penerima||'—'}</span></td>
      <td><div class="mono" style="color:${y>=0?'var(--leaf)':'var(--rust)'}">${y.toFixed(4)}</div><div class="ybar"><div class="yfill" style="width:${yp}%"></div></div></td>
      <td class="mono">${r.jarak_km??'—'} km</td>
      <td><span class="${r.waktu_kadaluarsa<=6?'tag tag-r':r.waktu_kadaluarsa<=12?'tag tag-a':'tag tag-n'}">${r.waktu_kadaluarsa||'—'}j</span></td>
      <td><div class="dots">${[...Array(5)].map((_,j)=>`<div class="dot${j<(r.urgensi_penerima||0)?' on':''}"></div>`).join('')}</div></td>
      <td><span class="prio ${PRIO_CLS[prio]||'pr-3'}">${prio}</span></td>
      <td>
        <button class="btn-mark-done ${done?'done':''}" id="btn-confirm-${r.rank}" onclick="confirmDistribusi(${r.rank-1})" ${done?'disabled':''}>
          ${done
            ? `<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 8l3.5 3.5L13 4"/></svg> Selesai`
            : `<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 8l3.5 3.5L13 4"/></svg> Tandai Selesai`
          }
        </button>
      </td>
      <td><button class="btn btn-ghost btn-sm" onclick="showDetail(${r.rank-1})">Detail</button></td>
    </tr>`;
  }).join('');
}

async function confirmDistribusi(idx) {
  const r = lRankings[idx];
  if (!r) return;
  const btn = document.getElementById(`btn-confirm-${r.rank}`);

  if (!confirm(`Konfirmasi distribusi:\n"${r.donation_name}" → "${r.recipient_name}"\n\nIni akan mengubah status donasi menjadi "disalurkan".`)) return;

  confirmedRows.add(r.rank);
  if (btn) {
    btn.classList.add('done');
    btn.disabled = true;
    btn.innerHTML = `<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 8l3.5 3.5L13 4"/></svg> Selesai`;
  }
  toast(`✓ Distribusi #${r.rank} dikonfirmasi — ${r.donation_name}`);

  try {
    const resp = await req(`/donations/${r.donation_id}/confirm`, { method: 'POST' });
    if (!resp.success) {
      console.warn('Backend confirm not available (demo mode)');
    }
  } catch(e) {
    console.warn('Demo mode — backend confirm skipped');
  }
}

function showDetail(idx) {
  const r = lRankings[idx]; if (!r) return;
  const prio = r.kategori_distribusi||'—';
  document.getElementById('m-title').textContent = `${r.donation_name} → ${r.recipient_name}`;
  document.getElementById('m-sub').textContent = `Rank #${r.rank} — ${prio}`;
  document.getElementById('m-body').innerHTML = `
    <div class="info-g">
      <div class="info-i"><div class="il">Y-Score MOORA</div><div class="iv mono" style="font-size:22px;color:${parseFloat(r.y_score)>=0?'var(--leaf)':'var(--rust)'}">${parseFloat(r.y_score).toFixed(6)}</div></div>
      <div class="info-i"><div class="il">Prioritas</div><div class="iv"><span class="prio ${PRIO_CLS[prio]||'pr-3'}">${prio}</span></div></div>
      <div class="info-i"><div class="il">Restoran</div><div class="iv">${r.restaurant_name||'—'}</div></div>
      <div class="info-i"><div class="il">Jenis Makanan</div><div class="iv">${r.jenis_makanan||'—'}</div></div>
      <div class="info-i"><div class="il">Jumlah Makanan</div><div class="iv" style="color:var(--leaf)">${r.jumlah_makanan||'—'} kg</div></div>
      <div class="info-i"><div class="il">Waktu Kadaluarsa</div><div class="iv" style="color:${r.waktu_kadaluarsa<=6?'var(--rust)':'var(--ink)'}">${r.waktu_kadaluarsa||'—'} jam tersisa</div></div>
      <div class="info-i"><div class="il">Penerima</div><div class="iv">${r.recipient_name||'—'}</div></div>
      <div class="info-i"><div class="il">Jenis Penerima</div><div class="iv">${r.jenis_penerima||'—'}</div></div>
      <div class="info-i"><div class="il">Urgensi</div><div class="iv">${r.urgensi_penerima}/5</div></div>
      <div class="info-i"><div class="il">Kapasitas</div><div class="iv">${r.kapasitas}/5</div></div>
      <div class="info-i"><div class="il">Jarak</div><div class="iv">${r.jarak_km} km — ${r.kategori_jarak||'—'}</div></div>
      <div class="info-i"><div class="il">Ranking</div><div class="iv" style="font-family:var(--serif);font-size:36px;color:var(--gold)">#${r.rank}</div></div>
    </div>
    ${r.normalized?`<div class="divider"></div><div style="font-size:10px;color:var(--ink3);text-transform:uppercase;letter-spacing:.07em;margin-bottom:12px">Nilai Ternormalisasi MOORA</div>${WKEYS.map((k,i)=>`<div class="bar-r"><span class="bar-lbl">${WLBLS[k]}</span><div class="bar-bg"><div class="bar-fill" style="width:${(parseFloat(r.normalized[k]||0)*500).toFixed(0)}%;background:${WCOLS[i]}"></div></div><span class="bar-pct">${parseFloat(r.normalized[k]||0).toFixed(4)}</span></div>`).join('')}`:''}
    <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border)">
      <button class="btn btn-primary" style="width:100%;justify-content:center" onclick="confirmDistribusi(${idx});closeModal()">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 8l3.5 3.5L13 4"/></svg>
        Konfirmasi Distribusi
      </button>
    </div>`;
  document.getElementById('modal').classList.add('on');
}
function closeModal() { document.getElementById('modal').classList.remove('on'); }

function onFile(inp,type){const f=inp.files[0];if(!f)return;selFiles[type]=f;document.getElementById('fn-'+type).textContent=f.name;document.getElementById('fs-'+type).textContent=(f.size/1024).toFixed(1)+' KB';document.getElementById('prev-'+type).style.display='block';document.getElementById('btn-'+type).disabled=false;}
function onDrop(e,type){e.preventDefault();document.getElementById('drop-'+type).classList.remove('over');const f=e.dataTransfer.files[0];if(f){document.getElementById('file-'+type).files=e.dataTransfer.files;onFile(document.getElementById('file-'+type),type);}}
function clearFile(type){selFiles[type]=null;document.getElementById('file-'+type).value='';document.getElementById('prev-'+type).style.display='none';document.getElementById('btn-'+type).disabled=true;document.getElementById('res-'+type).style.display='none';}
async function doUpload(type){const f=selFiles[type];if(!f)return;const fd=new FormData();fd.append('file',f);fd.append('replace_all',document.getElementById('rep-'+type).checked?'1':'0');if(type==='rec')fd.append('type','recipients');const endpoint=type==='don'?'/donations/import':'/recipients/import';showOv(`Mengimport data ${type==='don'?'donasi':'penerima'}...`);try{const res=await fetch('/api'+endpoint,{method:'POST',body:fd,headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||''}});const d=await res.json();hideOv();const el=document.getElementById('res-'+type);el.style.display='block';if(d.success){el.style.cssText='display:block;margin-top:10px;border-radius:8px;padding:10px;font-size:12.5px;background:var(--leaf-xx);border:1px solid var(--leaf-x);color:var(--ink)';el.innerHTML=`✓ ${d.imported} data berhasil diimport. Dilewati: ${d.skipped}.`;toast(`${d.imported} data berhasil diimport`);clearFile(type);if(type==='don')loadDonasi();else loadPenerima();}else{el.style.cssText='display:block;margin-top:10px;border-radius:8px;padding:10px;font-size:12.5px;background:var(--rust-xx);border:1px solid rgba(184,58,42,.2);color:var(--rust)';el.innerHTML=d.message;toast(d.message,'err');}}catch(e){hideOv();toast('Error: '+e.message,'err');}}

function exportCSV(){if(!lRankings.length){toast('Tidak ada data untuk diekspor','err');return;}const h=['Rank','Donasi','Restoran','Penerima','Jenis','Y-Score','Jarak(km)','Kadaluarsa(j)','Urgensi','Kapasitas','Prioritas','Status'];const rows=lRankings.map(r=>[r.rank,r.donation_name,r.restaurant_name,r.recipient_name,r.jenis_penerima,r.y_score,r.jarak_km,r.waktu_kadaluarsa,r.urgensi_penerima,r.kapasitas,r.kategori_distribusi,confirmedRows.has(r.rank)?'Selesai':'Pending']);const csv=[h,...rows].map(r=>r.map(v=>`"${v??''}"`).join(',')).join('\n');const a=document.createElement('a');a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8;'}));a.download=`nutricycle_${new Date().toISOString().split('T')[0]}.csv`;a.click();toast('CSV berhasil diekspor');}

document.addEventListener('keydown', e => {
  if (e.key === 'Enter' && document.getElementById('view-login')?.classList.contains('on')) doLogin();
  if (e.key === 'Escape') closeModal();
});
</script>
</body>
</html><?php /**PATH C:\Users\evell\Downloads\NutriCycle\resources\views/app.blade.php ENDPATH**/ ?>