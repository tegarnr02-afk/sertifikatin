@extends('layouts.app')

@section('title', 'Sertifikatin.com – Solusi Sertifikasi & Legalitas Bisnis Indonesia')
@section('meta_description', 'Jasa sertifikasi ISO, SMK3,SPPG,NKV, halal, SKK konstruksi, pendirian perusahaan, dan perizinan usaha terpercaya di Indonesia.')

@push('styles')
<style>
/* ══════════════════════════════════════════════════
   HERO
══════════════════════════════════════════════════ */
.hero {
    background: linear-gradient(135deg, var(--blue-950) 0%, var(--blue-800) 55%, var(--blue-600) 100%);
    position: relative;
    overflow: hidden;
    padding: 90px 0 80px;
}
.hero::before {
    content: '';
    position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
}
.hero-ring {
    position: absolute;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.07);
    pointer-events: none;
}
.hero-ring-1 { width: 500px; height: 500px; top: -150px; right: -100px; }
.hero-ring-2 { width: 700px; height: 700px; top: -250px; right: -200px; }

.hero .container { position: relative; z-index: 1; }
.hero-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }

.hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 999px;
    padding: 6px 16px; font-size: 13px;
    color: rgba(255,255,255,.9); margin-bottom: 20px;
}
.hero-badge .dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #4ade80; flex-shrink: 0;
    animation: pulse 2s infinite;
}
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.6;transform:scale(1.3)} }

.hero h1 {
    font-size: clamp(30px,4.5vw,52px);
    font-weight: 800; color: var(--white);
    line-height: 1.15; margin-bottom: 20px;
}
.hero h1 em { font-style: normal; color: var(--accent); }
.hero p {
    font-size: 16px; color: rgba(255,255,255,.8);
    margin-bottom: 32px; max-width: 460px; line-height: 1.7;
}
.hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }

/* Hero card */
.hero-card-wrap {
    position: relative;
    padding-top: 28px;   /* ← FIX: ruang untuk float badge top-left agar tidak terpotong */
    padding-bottom: 28px; /* ← FIX: ruang untuk float badge bottom-right agar tidak terpotong */
    padding-left: 24px;   /* ← FIX: ruang untuk float badge yang overflow ke kiri */
}
.hero-card {
    background: rgba(255,255,255,.10);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius-xl);
    padding: 28px;
}
.hero-card-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700; font-size: 16px;
    color: var(--white); margin-bottom: 16px;
}
.service-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.service-chip {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.18);
    border-radius: var(--radius-md);
    padding: 10px 12px;
    display: flex; align-items: center; gap: 8px;
    cursor: pointer; transition: background .15s;
}
.service-chip:hover { background: rgba(255,255,255,.22); }
.service-chip .chip-icon {
    width: 30px; height: 30px;
    background: rgba(255,255,255,.15);
    border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; color: var(--white); flex-shrink: 0;
}
.service-chip .chip-text {
    font-size: 12.5px; font-weight: 600;
    color: rgba(255,255,255,.9); line-height: 1.3;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.hero-float-badge {
    position: absolute;
    background: var(--white);
    border-radius: var(--radius-lg);
    padding: 10px 14px;
    display: flex; align-items: center; gap: 10px;
    box-shadow: var(--shadow-lg);
    font-size: 13px; font-weight: 600; color: var(--gray-800);
    font-family: 'Plus Jakarta Sans', sans-serif;
    z-index: 2; /* ← FIX: pastikan badge selalu di atas card */
}
.hero-float-badge .badge-icon {
    width: 34px; height: 34px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; flex-shrink: 0;
}
/* ← FIX: sesuaikan posisi mengacu pada padding-top/left yang ditambahkan */
.hero-float-badge.top-left    { top: 0; left: 4px; }
.hero-float-badge.bottom-right { bottom: 10px; right: 5px; }
.hero-float-badge .sub { font-size: 11px; font-weight: 500; color: var(--gray-500); }

/* ══════════════════════════════════════════════════
   STATS BAR
══════════════════════════════════════════════════ */
.stats-bar { background: var(--white); box-shadow: 0 4px 20px rgba(0,0,0,.08); padding: 28px 0; }
.stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 0; }
.stat-item { text-align: center; padding: 8px 20px; }
.stat-item + .stat-item { border-left: 1px solid var(--gray-200); }
.stat-number {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 32px; font-weight: 800;
    color: var(--blue-700); line-height: 1; margin-bottom: 6px;
}
.stat-number span { color: var(--accent); }
.stat-label { font-size: 13px; color: var(--gray-600); font-weight: 500; }

/* ══════════════════════════════════════════════════
   PARTNER LOGOS
══════════════════════════════════════════════════ */
/* ══════════════════════════════════════════════════
   PARTNER LOGOS - MOBILE FIX
══════════════════════════════════════════════════ */
.partners {
    padding: 44px 0;
    border-top: 1px solid var(--gray-200);
    border-bottom: 1px solid var(--gray-200);
}

.partner-label {
    text-align: center; /* sudah ada, pastikan tidak tertimpa */
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-500);
    letter-spacing: .06em;
    text-transform: uppercase;
    margin-bottom: 24p
}

.partner-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    max-width: 400px;
    margin: 0 auto;
}

.partner-logo {
    height: 44px;
    background: var(--gray-100);
    border-radius: 10px;
    padding: 6px 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    color: var(--gray-500);
    letter-spacing: .04em;
    font-family: 'Plus Jakarta Sans', sans-serif;
    opacity: .7;
    transition: opacity .2s;
    text-align: center;
    width: 100%; /* agar semua chip sama lebar */
}

/* Jika jumlah item ganjil, buat item terakhir full width */
.partner-logo:last-child:nth-child(odd) {
    grid-column: span 2;
}

@media (min-width: 640px) {
    .partner-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        max-width: none;
    }

    .partner-logo {
        width: auto;
    }
}
/* ══════════════════════════════════════════════════
   LAYANAN UTAMA
══════════════════════════════════════════════════ */
.layanan-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
.layanan-card {
    background: var(--white);
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius-lg);
    padding: 28px;
    transition: all .22s; cursor: pointer;
    position: relative; overflow: hidden;
}
.layanan-card::before {
    content: '';
    position: absolute; top:0; left:0; right:0;
    height: 3px; background: var(--blue-600);
    transform: scaleX(0); transition: transform .22s; transform-origin: left;
}
.layanan-card:hover { border-color:var(--blue-300); box-shadow:var(--shadow-blue); transform:translateY(-4px); }
.layanan-card:hover::before { transform:scaleX(1); }
.card-icon {
    width:52px; height:52px; border-radius:var(--radius-md);
    background:var(--blue-100); display:flex; align-items:center; justify-content:center;
    font-size:22px; color:var(--blue-700); margin-bottom:16px; transition:background .2s;
}
.layanan-card:hover .card-icon { background:var(--blue-600); color:var(--white); }
.layanan-card h3 { font-size:16px; font-weight:700; color:var(--gray-900); margin-bottom:8px; }
.layanan-card p  { font-size:13.5px; color:var(--gray-600); line-height:1.65; margin-bottom:16px; }
.card-list { display:flex; flex-direction:column; gap:5px; }
.card-list li {
    font-size:13px; color:var(--gray-700);
    display:flex; align-items:flex-start; gap:7px;
}
.card-list li::before {
    content:'✓'; color:var(--blue-600); font-weight:700;
    font-size:12px; margin-top:1px; flex-shrink:0;
}
.card-link {
    display:inline-flex; align-items:center; gap:5px;
    margin-top:16px; font-size:13.5px; font-weight:700;
    color:var(--blue-600); font-family:'Plus Jakarta Sans',sans-serif;
    transition: gap .15s;
}
.layanan-card:hover .card-link { gap:9px; }

/* ══════════════════════════════════════════════════
   ISO SECTION
══════════════════════════════════════════════════ */
.iso-grid { display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:center; }
.iso-visual { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
.iso-badge {
    background:var(--white); border:1.5px solid var(--gray-200);
    border-radius:var(--radius-lg); padding:18px 16px;
    text-align:center; cursor:pointer; transition:all .2s;
}
.iso-badge:hover { border-color:var(--blue-400); box-shadow:var(--shadow-blue); transform:translateY(-3px); }
.iso-badge .num { font-family:'Plus Jakarta Sans',sans-serif; font-size:20px; font-weight:800; color:var(--blue-700); margin-bottom:4px; }
.iso-badge .name { font-size:12px; color:var(--gray-600); font-weight:500; }
.iso-badge.featured { background:var(--blue-600); border-color:var(--blue-600); grid-column:span 2; }
.iso-badge.featured .num  { color:var(--white); font-size:22px; }
.iso-badge.featured .name { color:rgba(255,255,255,.8); }
.iso-content h2 { font-size:clamp(22px,2.8vw,32px); font-weight:800; color:var(--gray-900); margin-bottom:14px; }
.iso-content h2 em { font-style:normal; color:var(--blue-600); }
.iso-content p { font-size:15px; color:var(--gray-600); line-height:1.7; margin-bottom:24px; }
.iso-features { display:flex; flex-direction:column; gap:12px; margin-bottom:28px; }
.iso-feature { display:flex; align-items:flex-start; gap:12px; }
.iso-feature .feat-icon {
    width:38px; height:38px; background:var(--blue-100);
    border-radius:var(--radius-sm); display:flex; align-items:center; justify-content:center;
    color:var(--blue-700); font-size:16px; flex-shrink:0;
}
.iso-feature .feat-text strong { display:block; font-size:14px; font-weight:700; color:var(--gray-900); margin-bottom:2px; }
.iso-feature .feat-text span   { font-size:13px; color:var(--gray-600); }

/* ══════════════════════════════════════════════════
   PROSES KERJA
══════════════════════════════════════════════════ */
.proses-grid {
    display:grid; grid-template-columns:repeat(5,1fr);
    gap:0; position:relative;
}
.proses-grid::before {
    content:''; position:absolute;
    top:36px; left:10%; right:10%; height:2px;
    background:linear-gradient(90deg, var(--blue-200), var(--blue-400), var(--blue-200));
    z-index:0;
}
.proses-step { text-align:center; padding:0 12px; position:relative; z-index:1; }
.proses-num {
    width:72px; height:72px; border-radius:50%;
    background:var(--white); border:3px solid var(--blue-200);
    display:flex; align-items:center; justify-content:center;
    margin:0 auto 16px; font-size:22px; color:var(--blue-600);
    transition:all .2s; box-shadow:0 0 0 5px var(--blue-50);
}
.proses-step:hover .proses-num {
    background:var(--blue-600); border-color:var(--blue-600);
    color:var(--white); box-shadow:0 0 0 5px rgba(37,99,235,.12);
}
.proses-step h4 { font-size:14px; font-weight:700; color:var(--gray-900); margin-bottom:6px; }
.proses-step p  { font-size:12.5px; color:var(--gray-600); line-height:1.55; }

/* ══════════════════════════════════════════════════
   KENAPA KAMI
══════════════════════════════════════════════════ */
.kenapa-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; }
.kenapa-card {
    background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12);
    border-radius:var(--radius-lg); padding:28px 22px;
    text-align:center; transition:all .2s;
}
.kenapa-card:hover { background:rgba(255,255,255,.10); border-color:rgba(255,255,255,.25); transform:translateY(-3px); }
.kenapa-icon {
    width:60px; height:60px; border-radius:var(--radius-md);
    background:rgba(255,255,255,.12); display:flex; align-items:center; justify-content:center;
    font-size:26px; margin:0 auto 16px; color:var(--white);
}
.kenapa-card h4 { font-size:15px; font-weight:700; color:var(--white); margin-bottom:8px; }
.kenapa-card p  { font-size:13px; color:rgba(255,255,255,.65); line-height:1.6; }

/* ══════════════════════════════════════════════════
   TESTIMONI
══════════════════════════════════════════════════ */
.testi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
.testi-card {
    background:var(--white); border:1.5px solid var(--gray-200);
    border-radius:var(--radius-lg); padding:24px; transition:all .2s;
}
.testi-card:hover { box-shadow:var(--shadow-md); border-color:var(--blue-200); }
.testi-stars  { color:var(--accent); font-size:14px; margin-bottom:14px; letter-spacing:2px; }
.testi-text   { font-size:14px; color:var(--gray-700); line-height:1.7; margin-bottom:18px; font-style:italic; }
.testi-author { display:flex; align-items:center; gap:12px; }
.testi-avatar {
    width:42px; height:42px; border-radius:50%;
    background:var(--blue-600); display:flex; align-items:center; justify-content:center;
    color:var(--white); font-size:15px; font-weight:700;
    font-family:'Plus Jakarta Sans',sans-serif; flex-shrink:0;
}
.testi-name { font-size:14px; font-weight:700; color:var(--gray-900); font-family:'Plus Jakarta Sans',sans-serif; }
.testi-role { font-size:12px; color:var(--gray-500); }

/* ══════════════════════════════════════════════════
   CTA BOX
══════════════════════════════════════════════════ */
.cta-box {
    background:linear-gradient(135deg, var(--blue-700) 0%, var(--blue-900) 100%);
    border-radius:var(--radius-xl); padding:60px 48px;
    display:grid; grid-template-columns:1fr auto;
    gap:40px; align-items:center;
    position:relative; overflow:hidden;
}
.cta-box::after {
    content:''; position:absolute; right:-60px; top:-60px;
    width:280px; height:280px; border-radius:50%;
    background:rgba(255,255,255,.04);
}
.cta-box h2 { font-size:clamp(22px,2.8vw,30px); font-weight:800; color:var(--white); margin-bottom:10px; }
.cta-box p  { font-size:15px; color:rgba(255,255,255,.75); line-height:1.6; }
.cta-btns   { display:flex; gap:12px; align-items:center; flex-shrink:0; }

.cs-section {
    padding: 64px 0;
    background: var(--white);
}
.cs-inner {
    background: linear-gradient(135deg, var(--blue-950) 0%, var(--blue-800) 60%, var(--blue-600) 100%);
    border-radius: 20px;
    padding: 48px;
    position: relative;
    overflow: hidden;
}
.cs-inner::before {
    content: '';
    position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
}
.cs-inner::after {
    content: '';
    position: absolute; right: -80px; top: -80px;
    width: 320px; height: 320px; border-radius: 50%;
    background: rgba(255,255,255,.04);
    pointer-events: none;
}
.cs-header {
    text-align: center;
    margin-bottom: 36px;
    position: relative; z-index: 1;
}
.cs-header .section-tag {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 999px;
    padding: 5px 14px; font-size: 12px; font-weight: 600;
    color: rgba(255,255,255,.9); margin-bottom: 12px;
    letter-spacing: .04em; text-transform: uppercase;
}
.cs-header h2 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 28px; font-weight: 800;
    color: var(--white); margin-bottom: 6px;
}
.cs-header p {
    font-size: 14px; color: rgba(255,255,255,.65);
}

.cs-layout {
    display: grid;
    grid-template-columns: 1fr 1px 1fr;
    gap: 0;
    align-items: stretch;
    position: relative; z-index: 1;
}
.cs-divider {
    background: rgba(255,255,255,.15);
    margin: 0 40px;
}

/* ── Call Center Side ── */
.cs-left { padding-right: 40px; }
.cs-callcenter {
    background: rgba(255,255,255,.1);
    border: 1.5px solid rgba(255,255,255,.2);
    border-radius: 16px;
    padding: 24px 28px;
    display: flex; align-items: center; gap: 20px;
    color: #fff;
    text-decoration: none;
    transition: background .2s, transform .15s;
    margin-bottom: 20px;
}
.cs-callcenter:hover {
    background: rgba(255,255,255,.16);
    transform: translateY(-2px);
}
.cs-callcenter .wa-icon {
    width: 60px; height: 60px; flex-shrink: 0;
    background: #22c55e;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; color: #fff;
    box-shadow: 0 4px 14px rgba(34,197,94,.4);
}
.cs-callcenter .cc-label {
    font-size: 13px; font-weight: 500;
    opacity: .75; margin-bottom: 4px;
}
.cs-callcenter .cc-number {
    font-size: 24px; font-weight: 800;
    font-family: 'Plus Jakarta Sans', sans-serif;
    letter-spacing: .3px;
}

.cs-office-card {
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 14px;
    padding: 18px 22px;
    display: flex; align-items: flex-start; gap: 14px;
}
.cs-office-card .office-icon {
    width: 40px; height: 40px; flex-shrink: 0;
    background: rgba(255,255,255,.12);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; color: rgba(255,255,255,.8);
}
.cs-office-card strong {
    display: block; font-size: 13px; font-weight: 700;
    color: rgba(255,255,255,.5); text-transform: uppercase;
    letter-spacing: .06em; margin-bottom: 4px;
}
.cs-office-card p {
    font-size: 14px; color: rgba(255,255,255,.85); line-height: 1.55;
}

/* ── Agents Side ── */
.cs-right { padding-left: 40px; }
.cs-agents-label {
    font-size: 12px; font-weight: 700;
    color: rgba(255,255,255,.5); text-transform: uppercase;
    letter-spacing: .08em; margin-bottom: 14px;
}
.cs-agents { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.cs-agent {
    background: rgba(255,255,255,.1);
    border: 1.5px solid rgba(255,255,255,.18);
    border-radius: 14px;
    padding: 20px 18px;
    color: #fff;
    text-decoration: none;
    display: flex; align-items: center; gap: 14px;
    transition: background .2s, border-color .2s, transform .15s;
}
.cs-agent:hover {
    background: rgba(255,255,255,.18);
    border-color: rgba(255,255,255,.35);
    transform: translateY(-2px);
}
.cs-agent .agent-avatar {
    width: 44px; height: 44px; flex-shrink: 0;
    background: #22c55e;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; color: #fff;
    box-shadow: 0 3px 10px rgba(34,197,94,.35);
}
.cs-agent .agent-name {
    font-size: 16px; font-weight: 800;
    font-family: 'Plus Jakarta Sans', sans-serif;
    margin-bottom: 2px;
}
.cs-agent .agent-phone {
    font-size: 13px; font-weight: 500;
    opacity: .75;
}

@media (max-width: 768px) {
    .cs-inner { padding: 32px 24px; }
    .cs-layout { grid-template-columns: 1fr; }
    .cs-divider { display: none; }
    .cs-left { padding-right: 0; margin-bottom: 28px; }
    .cs-right { padding-left: 0; }
}
@media (max-width: 480px) {
    .cs-agents { grid-template-columns: 1fr; }
}

/* ══════════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════════ */
@media (max-width: 1024px) {
    .layanan-grid { grid-template-columns: repeat(2,1fr); }
    .kenapa-grid  { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 768px) {
    .hero-layout    { grid-template-columns: 1fr; }
    .hero-card-wrap { 
        display: block;
        margin-top: 32px;
        padding-top: 20px;
        padding-bottom: 20px;
        padding-left: 0;
    }
    .hero-float-badge.top-left { 
    display: none;
    }
    .hero-float-badge.bottom-right { 
    bottom: -20px; 
    right: 0;
    font-size: 11px;
    padding: 9px 12px;
    }
    .service-grid { grid-template-columns: 1fr 1fr; }
    .stats-grid     { grid-template-columns: repeat(2,1fr); }
    .stat-item:nth-child(3) { border-left: none; }
    .iso-grid    { grid-template-columns: 1fr; }
    .iso-visual  { order: -1; }
    .proses-grid { grid-template-columns: 1fr 1fr; }
    .proses-grid::before { display: none; }
    .testi-grid  { grid-template-columns: 1fr; }
    .cta-box     { grid-template-columns: 1fr; }
    .cta-btns    { justify-content: flex-start; }
    .layanan-grid { grid-template-columns: 1fr; }
    .kenapa-grid  { grid-template-columns: 1fr 1fr; }
    .hero { padding: 60px 0 50px; }
}
@media (max-width: 480px) {
    .stats-grid  { grid-template-columns: 1fr 1fr; }
    .proses-grid { grid-template-columns: 1fr; }
    .kenapa-grid { grid-template-columns: 1fr; }
    .cta-box     { padding: 36px 24px; }
}
</style>
@endpush

@section('content')

{{-- ════════════════════════════════════════
     HERO
════════════════════════════════════════ --}}
<section class="hero">
    <div class="hero-ring hero-ring-1"></div>
    <div class="hero-ring hero-ring-2"></div>
    <div class="container">
        <div class="hero-layout">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Terpercaya sejak {{ $hero['since'] ?? '2018' }} &middot; {{ $hero['clients'] ?? '2.500+' }} Klien
                </div>
                <h1>Solusi <em>Sertifikasi</em> &amp; Legalitas<br>Bisnis di Indonesia</h1>
                <p>{{ $hero['description'] ?? 'Kami membantu perusahaan Anda mendapatkan sertifikasi ISO, perizinan usaha, Ijin Edar, Halal dan legalitas bisnis dengan proses cepat, transparan, dan terjangkau.' }}</p>
                <div class="hero-btns">
                    <a href="#layanan" class="btn btn-white btn-lg">
                        <i class="fas fa-th-large"></i> Lihat Layanan
                    </a>
                    <a href="https://wa.me/628113182829" class="btn btn-ghost btn-lg" target="_blank" rel="noopener">
                        <i class="fab fa-whatsapp"></i> Konsultasi Gratis
                    </a>
                </div>
            </div>
                <div class="hero-card">
                    <div class="hero-card-title">Layanan Populer</div>
                    <div class="service-grid">
                        @foreach($popularServices ?? [] as $svc)
                        <a href="{{ $svc['url'] }}" class="service-chip">
                            <div class="chip-icon"><i class="{{ $svc['icon'] }}"></i></div>
                            <div class="chip-text">{!! $svc['label'] !!}</div>
                        </a>
                        @endforeach

                        @if(empty($popularServices))
                        <div class="service-chip">
                            <div class="chip-icon"><i class="fas fa-certificate"></i></div>
                            <div class="chip-text">ISO 9001<br>Sistem Mutu</div>
                        </div>
                        <div class="service-chip">
                            <div class="chip-icon"><i class="fas fa-hard-hat"></i></div>
                            <div class="chip-text">SMK3<br>K3 Perusahaan</div>
                        </div>
                        <div class="service-chip">
                            <div class="chip-icon"><i class="fas fa-building"></i></div>
                            <div class="chip-text">Pendirian<br>PT &amp; CV</div>
                        </div>
                        <div class="service-chip">
                            <div class="chip-icon"><i class="fas fa-star-and-crescent"></i></div>
                            <div class="chip-text">Sertifikat<br>Halal</div>
                        </div>
                        <div class="service-chip">
                            <div class="chip-icon"><i class="fas fa-hammer"></i></div>
                            <div class="chip-text">SKK<br>Konstruksi</div>
                        </div>
                        <div class="service-chip">
                            <div class="chip-icon"><i class="fas fa-file-check"></i></div>
                            <div class="chip-text">SBUJK<br>Konstruksi</div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="hero-float-badge bottom-right">
                    <div class="badge-icon" style="background:#d1fae5; color:#065f46">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <div>{{ $stats[0]['number'] ?? '2.500+' }} Sertifikat</div>
                        <div class="sub">Berhasil Diterbitkan</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ════════════════════════════════════════
     STATS BAR
════════════════════════════════════════ --}}
<section class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            @foreach($stats ?? [] as $stat)
            <div class="stat-item">
                <div class="stat-number">{!! $stat['number'] !!}<span>{{ $stat['suffix'] }}</span></div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach

            @if(empty($stats))
            <div class="stat-item">
                <div class="stat-number">2.500<span>+</span></div>
                <div class="stat-label">Klien Puas Seluruh Indonesia</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50<span>+</span></div>
                <div class="stat-label">Jenis Layanan Tersedia</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">7<span> Hari</span></div>
                <div class="stat-label">Rata-rata Waktu Penyelesaian</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98<span>%</span></div>
                <div class="stat-label">Tingkat Kepuasan Klien</div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════
     PARTNER LOGOS
════════════════════════════════════════ --}}
<section class="partners">
    <div class="container">
        <div class="partner-label">Dipercaya oleh perusahaan dari berbagai sektor industri</div>
        <div class="partner-row">
            @foreach($partners ?? ['BUMN','KONSTRUKSI','MANUFAKTUR','KULINER','IT & TEKNOLOGI','PERKEBUNAN','PROPERTI'] as $partner)
            <div class="partner-logo">{{ $partner }}</div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════
     LAYANAN UTAMA
════════════════════════════════════════ --}}
<section class="section section-alt" id="layanan">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><i class="fas fa-th"></i> &nbsp;Layanan Kami</div>
            <h2 class="section-title">Semua Kebutuhan <em>Sertifikasi</em> Bisnis Anda</h2>
            <p class="section-subtitle">Dari ISO, perizinan, hingga kompetensi kerja – kami tangani semuanya secara profesional dan efisien.</p>
        </div>
        <div class="layanan-grid">
            @foreach($layananUtama ?? [] as $layanan)
            <div class="layanan-card">
                <div class="card-icon"><i class="{{ $layanan['icon'] }}"></i></div>
                <h3>{{ $layanan['title'] }}</h3>
                <p>{{ $layanan['description'] }}</p>
                <ul class="card-list">
                    @foreach($layanan['items'] as $item)
                    <li>{{ $item }}</li>
                    @endforeach
                </ul>
                <a href="{{ $layanan['url'] }}" class="card-link">Pelajari lebih lanjut <i class="fas fa-arrow-right"></i></a>
            </div>
            @endforeach

            {{-- Fallback statis --}}
            @if(empty($layananUtama))
            <div class="layanan-card">
                <div class="card-icon"><i class="fas fa-building"></i></div>
                <h3>Pendirian Perusahaan</h3>
                <p>Proses cepat dan aman untuk mendirikan badan usaha Anda secara legal di Indonesia.</p>
                <ul class="card-list">
                    <li>Pendirian PT (Perseroan Terbatas)</li>
                    <li>Pendirian CV</li>
                    <li>Pendirian Koperasi</li>
                    <li>NIB &amp; OSS Terintegrasi</li>
                </ul>
                <a href="{{ route('layanan.pendirian-pt') }}" class="card-link">Pelajari lebih lanjut <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="layanan-card">
                <div class="card-icon"><i class="fas fa-certificate"></i></div>
                <h3>Sertifikasi ISO</h3>
                <p>Tingkatkan kepercayaan klien dan daya saing bisnis dengan sertifikasi ISO internasional.</p>
                <ul class="card-list">
                    <li>ISO 9001 – Sistem Manajemen Mutu</li>
                    <li>ISO 14001 – Manajemen Lingkungan</li>
                    <li>ISO 45001 – K3</li>
                    <li>ISO 22000 – Keamanan Pangan</li>
                </ul>
                <a href="{{ route('layanan.iso', '9001') }}" class="card-link">Pelajari lebih lanjut <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="layanan-card">
                <div class="card-icon"><i class="fas fa-hard-hat"></i></div>
                <h3>Sertifikasi Badan Usaha</h3>
                <p>Wajibkan dan lengkapi sertifikat legalitas usaha Anda agar memenuhi regulasi pemerintah.</p>
                <ul class="card-list">
                    <li>SMK3 Kemnaker</li>
                    <li>Ijin Edar</li>
                    <li>SBUJK Konstruksi</li>
                    <li>Sertifikat Halal MUI/BPJPH</li>
                    <li>Sertifikat Laik Operasi (SLO)</li>
                </ul>
                <a href="{{ route('layanan.smk3') }}" class="card-link">Pelajari lebih lanjut <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="layanan-card">
                <div class="card-icon"><i class="fas fa-file-alt"></i></div>
                <h3>Perizinan Usaha</h3>
                <p>Urus semua izin usaha dan kewajiban pelaporan perusahaan dengan mudah bersama kami.</p>
                <ul class="card-list">
                    <li>Pengurusan PKP</li>
                    <li>LKPM &amp; WLKP Online</li>
                    <li>Pengurusan P2K3</li>
                    <li>Aplikasi E-SIMPAN &amp; SIMPK</li>
                </ul>
                <a href="{{ route('layanan.pkp') }}" class="card-link">Pelajari lebih lanjut <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="layanan-card">
                <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                <h3>Pelatihan &amp; Kompetensi</h3>
                <p>Tingkatkan kompetensi SDM perusahaan dengan pelatihan bersertifikat resmi pemerintah.</p>
                <ul class="card-list">
                    <li>Ahli K3 Umum Kemnaker &amp; BNSP</li>
                    <li>SKK Konstruksi</li>
                    <li>Auditor SMK3, Auditor Halal</li>
                    <li>Sertifikasi Chef &amp; Tour Leader</li>
                </ul>
                <a href="{{ route('layanan.ahli-k3') }}" class="card-link">Pelajari lebih lanjut <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="layanan-card">
                <div class="card-icon"><i class="fas fa-folder-open"></i></div>
                <h3>Layanan Dokumen</h3>
                <p>Penyusunan dan pengelolaan dokumen sistem manajemen sesuai standar internasional.</p>
                <ul class="card-list">
                    <li>Dokumen CSMS</li>
                    <li>Dokumen CPPOB,HACCP,PKPRT</li>
                    <li>Sertifikat Penyelia Halal</li>
                    <li>Dokumen K3 Lengkap</li>
                </ul>
                <a href="#" class="card-link">Pelajari lebih lanjut <i class="fas fa-arrow-right"></i></a>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════
     ISO SECTION
════════════════════════════════════════ --}}
<section class="section" id="iso">
    <div class="container">
        <div class="iso-grid">
            <div class="iso-visual">
                @foreach($isoList ?? [] as $iso)
                <div class="iso-badge {{ $iso['featured'] ?? false ? 'featured' : '' }}">
                    <div class="num">{{ $iso['code'] }}</div>
                    <div class="name">{{ $iso['name'] }}</div>
                </div>
                @endforeach

                @if(empty($isoList))
                <div class="iso-badge"><div class="num">ISO 9001</div><div class="name">Sistem Manajemen Mutu</div></div>
                <div class="iso-badge"><div class="num">ISO 14001</div><div class="name">Manajemen Lingkungan</div></div>
                <div class="iso-badge"><div class="num">ISO 45001</div><div class="name">Keselamatan &amp; Kesehatan Kerja</div></div>
                <div class="iso-badge"><div class="num">ISO 22000</div><div class="name">Keamanan Pangan &amp; HACCP</div></div>
                <div class="iso-badge"><div class="num">ISO 27001</div><div class="name">Keamanan Informasi IT</div></div>
                <div class="iso-badge"><div class="num">ISO 37001</div><div class="name">Sistem Anti Penyuapan</div></div>
                <div class="iso-badge featured">
                    <div class="num">Paket Bundle ISO</div>
                    <div class="name">9001 + 45001 + 14001 – Akreditasi KAN/Internasional</div>
                </div>
                @endif
            </div>

            <div class="iso-content">
                <div class="section-tag" style="margin-bottom:14px">
                    <i class="fas fa-certificate"></i> &nbsp;Sertifikasi ISO
                </div>
                <h2>Raih Standar <em>Internasional</em><br>untuk Bisnis Anda</h2>
                <p>Sertifikasi ISO meningkatkan kepercayaan pelanggan, membuka akses tender pemerintah, dan memperkuat sistem manajemen perusahaan Anda.</p>
                <div class="iso-features">
                    <div class="iso-feature">
                        <div class="feat-icon"><i class="fas fa-clock"></i></div>
                        <div class="feat-text">
                            <strong>Proses Cepat &amp; Terstruktur</strong>
                            <span>Pendampingan dari gap analysis hingga sertifikat terbit, rata-rata 30–90 hari.</span>
                        </div>
                    </div>
                    <div class="iso-feature">
                        <div class="feat-icon"><i class="fas fa-shield-alt"></i></div>
                        <div class="feat-text">
                            <strong>Akreditasi Resmi KAN &amp; Internasional</strong>
                            <span>Sertifikat diakui secara nasional dan internasional oleh lembaga akreditasi terpercaya.</span>
                        </div>
                    </div>
                    <div class="iso-feature">
                        <div class="feat-icon"><i class="fas fa-headset"></i></div>
                        <div class="feat-text">
                            <strong>Konsultan Berpengalaman</strong>
                            <span>Tim konsultan bersertifikat dengan pengalaman lebih dari 15 tahun di berbagai industri.</span>
                        </div>
                    </div>
                </div>
                <a href="https://wa.me/{{ config('sertifikatin.whatsapp') }}" class="btn btn-primary btn-lg" target="_blank" rel="noopener">
                    <i class="fab fa-whatsapp"></i> Konsultasi ISO Gratis
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════
     PROSES KERJA
════════════════════════════════════════ --}}
<section class="section section-alt" id="proses">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><i class="fas fa-route"></i> &nbsp;Alur Proses</div>
            <h2 class="section-title">Mudah &amp; <em>Transparan</em> dari Awal Hingga Akhir</h2>
            <p class="section-subtitle">Proses layanan kami dirancang agar Anda selalu tahu perkembangan setiap tahapan.</p>
        </div>
        <div class="proses-grid">
            @foreach($prosesKerja ?? [] as $proses)
            <div class="proses-step">
                <div class="proses-num"><i class="{{ $proses['icon'] }}"></i></div>
                <h4>{{ $proses['title'] }}</h4>
                <p>{{ $proses['description'] }}</p>
            </div>
            @endforeach

            @if(empty($prosesKerja))
            <div class="proses-step">
                <div class="proses-num"><i class="fas fa-comments"></i></div>
                <h4>Konsultasi Gratis</h4>
                <p>Diskusikan kebutuhan sertifikasi dan perizinan Anda bersama konsultan kami.</p>
            </div>
            <div class="proses-step">
                <div class="proses-num"><i class="fas fa-search"></i></div>
                <h4>Analisis Kebutuhan</h4>
                <p>Tim kami melakukan analisis gap dan menyusun roadmap yang tepat untuk bisnis Anda.</p>
            </div>
            <div class="proses-step">
                <div class="proses-num"><i class="fas fa-file-signature"></i></div>
                <h4>Penyusunan Dokumen</h4>
                <p>Kami siapkan seluruh dokumen yang diperlukan sesuai standar yang berlaku.</p>
            </div>
            <div class="proses-step">
                <div class="proses-num"><i class="fas fa-check-double"></i></div>
                <h4>Proses &amp; Pengajuan</h4>
                <p>Pengajuan ke lembaga terkait dengan monitoring progres secara real-time.</p>
            </div>
            <div class="proses-step">
                <div class="proses-num"><i class="fas fa-award"></i></div>
                <h4>Sertifikat Terbit</h4>
                <p>Sertifikat diterima dan kami bantu untuk proses pemeliharaan dan perpanjangan.</p>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════
     KENAPA KAMI
════════════════════════════════════════ --}}
<section class="section section-blue" id="kenapa">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><i class="fas fa-star"></i> &nbsp;Keunggulan Kami</div>
            <h2 class="section-title">Kenapa <em>SERTIFIKATIN.com</em>?</h2>
            <p class="section-subtitle">Kami bukan sekadar penyedia jasa – kami adalah mitra pertumbuhan bisnis Anda jangka panjang.</p>
        </div>
        <div class="kenapa-grid">
            @foreach($keunggulan ?? [] as $item)
            <div class="kenapa-card">
                <div class="kenapa-icon"><i class="{{ $item['icon'] }}"></i></div>
                <h4>{{ $item['title'] }}</h4>
                <p>{{ $item['description'] }}</p>
            </div>
            @endforeach

            @if(empty($keunggulan))
            <div class="kenapa-card">
                <div class="kenapa-icon"><i class="fas fa-shield-alt"></i></div>
                <h4>Legalitas Terjamin</h4>
                <p>Semua layanan kami mengacu pada regulasi pemerintah yang berlaku dan diproses melalui jalur resmi.</p>
            </div>
            <div class="kenapa-card">
                <div class="kenapa-icon"><i class="fas fa-bolt"></i></div>
                <h4>Proses Cepat</h4>
                <p>Dengan pengalaman ribuan kasus, kami tahu cara mempercepat proses tanpa mengorbankan kualitas.</p>
            </div>
            <div class="kenapa-card">
                <div class="kenapa-icon"><i class="fas fa-wallet"></i></div>
                <h4>Harga Transparan</h4>
                <p>Tidak ada biaya tersembunyi. Anda mendapatkan penawaran lengkap sebelum memulai proses apapun.</p>
            </div>
            <div class="kenapa-card">
                <div class="kenapa-icon"><i class="fas fa-headset"></i></div>
                <h4>Support Penuh</h4>
                <p>Tim konsultan kami siap mendampingi Anda dari awal konsultasi hingga sertifikat berhasil diterbitkan.</p>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════
     TESTIMONI
════════════════════════════════════════ --}}
<section class="section section-alt" id="testimoni">
    <div class="container">
        <div class="section-header">
            <div class="section-tag"><i class="fas fa-star"></i> &nbsp;Testimoni</div>
            <h2 class="section-title">Apa Kata <em>Klien Kami</em>?</h2>
            <p class="section-subtitle">Lebih dari 92.500 perusahaan telah mempercayakan urusan sertifikasi mereka kepada kami.</p>
        </div>
        <div class="testi-grid">
            @foreach($testimonials ?? [] as $testi)
            <div class="testi-card">
                <div class="testi-stars">{{ str_repeat('★', $testi['rating'] ?? 5) }}</div>
                <p class="testi-text">"{{ $testi['text'] }}"</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="{{ isset($testi['avatar_color']) ? 'background:'.$testi['avatar_color'] : '' }}">
                        {{ $testi['initials'] }}
                    </div>
                    <div>
                        <div class="testi-name">{{ $testi['name'] }}</div>
                        <div class="testi-role">{{ $testi['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach

            @if(empty($testimonials))
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Proses ISO 45001-ISO 22000 dan HACCP  SPPG milik kami selesai kurang dari 5 hari kerja. Tim SERTIFIKATIN.com sangat profesional dan selalu update progress. Sangat direkomendasikan!"</p>
                <div class="testi-author">
                    <div class="testi-avatar">BW</div>
                    <div>
                        <div class="testi-name">Sulthan Dipo</div>
                        <div class="testi-role">Kepala SPPG SILO Jember</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Kami berhasil mendapatkan sertifikat halal untuk warehouse kami. Prosesnya mudah, tim selalu responsif, dan harganya sangat reasonable."</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:var(--blue-500)">SR</div>
                    <div>
                        <div class="testi-name"> Listya Sastrawati</div>
                        <div class="testi-role">Direktur PT. Indra Jaya Swastika</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"SMK3 dan P2K3 selesai bersamaan. Konsultan SERTIFIKATIN.COM sangat berpengalaman, dokumen sudah disiapkan semua. Kami tinggal audit saja. Luar biasa!"</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:var(--blue-800)">AP</div>
                    <div>
                        <div class="testi-name">Muhdi Prasetyo</div>
                        <div class="testi-role">HSE Manager, PT Konstruksi Andalan Sejahtera</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- ════════════════════════════════════════
     CTA SECTION
════════════════════════════════════════ --}}
<section class="cs-section" id="kontak">
    <div class="container">
        <div class="cs-inner">

            {{-- Header --}}
            <div class="cs-header">
                <div class="section-tag"><i class="fas fa-headset"></i> &nbsp;Hubungi Kami</div>
                <h2>Customer Service</h2>
                <p>Tim kami siap membantu Anda – Senin hingga Minggu, 08.00 – 19.00 WIB</p>
            </div>

            {{-- Layout 2 kolom --}}
            <div class="cs-layout">

                {{-- Kiri: Call Center + Office --}}
                <div class="cs-left">
                    <a href="https://wa.me/628113182829" class="cs-callcenter" target="_blank" rel="noopener">
                        <div class="wa-icon"><i class="fab fa-whatsapp"></i></div>
                        <div>
                            <div class="cc-label">Call Center</div>
                            <div class="cc-number">0811-3182-829</div>
                        </div>
                    </a>
                    <div class="cs-office-card">
                        <div class="office-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <strong>Office</strong>
                            <p>Jl. DEMAK SELATAN V/22 Kota Surabaya</p>
                            <p>KALIBATA CITY Tower Gaharu,
Pancoran, Jakarta Selatan</p>
                            <p>Jl. PURI INDAH CE 14  Sidoarjo</p>
                            <p>Jl. Adi Sucipto 51 Mataram Nusa Tenggara Barat</p>
                        </div>
                    </div>
                </div>

                {{-- Garis pembatas --}}
                <div class="cs-divider"></div>

                {{-- Kanan: Agents --}}
                <div class="cs-right">
                    <div class="cs-agents-label"><i class="fas fa-user-headset"></i> &nbsp;Tim Konsultan</div>
                    <div class="cs-agents">
                        <a href="https://wa.me/628155180797" class="cs-agent" target="_blank" rel="noopener">
                            <div class="agent-avatar"><i class="fab fa-whatsapp"></i></div>
                            <div>
                                <div class="agent-name">Pras</div>
                                <div class="agent-phone">0815-5180-797</div>
                            </div>
                        </a>
                        <a href="https://wa.me/62816870011" class="cs-agent" target="_blank" rel="noopener">
                            <div class="agent-avatar"><i class="fab fa-whatsapp"></i></div>
                            <div>
                                <div class="agent-name">Pram</div>
                                <div class="agent-phone">0816 870 011</div>
                            </div>
                        </a>
                        <a href="https://wa.me/6287877878999" class="cs-agent" target="_blank" rel="noopener">
                            <div class="agent-avatar"><i class="fab fa-whatsapp"></i></div>
                            <div>
                                <div class="agent-name">Dito</div>
                                <div class="agent-phone">0878 7787 8999</div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection