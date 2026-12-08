@php
$reportBrandLogoUrl = asset('images/ca-hubb-report-logo.png');
@endphp

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>
    CA HUBB Inspection Report
</title>

<style>
body{
    margin:0;
    background:#f4f5f7;
    color:#1d2633;
    font-family:Arial,sans-serif;
}

.wrap{
    max-width:1050px;
    margin:auto;
    padding:24px;
}

.hero{
    background:#111827;
    color:white;
    border-radius:22px;
    padding:28px;
}

.hero-grid{
    display:grid;
    grid-template-columns:1fr auto;
    gap:24px;
    align-items:center;
}

.score{
    width:132px;
    height:132px;
    border-radius:50%;
    border:10px solid #d6aa42;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    font-size:28px;
    font-weight:700;
}

.card{
    background:white;
    margin-top:18px;
    padding:22px;
    border-radius:18px;
    box-shadow:0 6px 22px rgba(0,0,0,.05);
}

.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:12px;
}

.info{
    background:#f7f8fa;
    border-radius:12px;
    padding:12px;
}

.category{
    margin:12px 0;
}

.bar{
    height:10px;
    border-radius:20px;
    background:#eceff3;
    overflow:hidden;
}

.fill{
    height:100%;
    background:#d6aa42;
}

.pass{color:#17834c;font-weight:700}
.warning{color:#b7791f;font-weight:700}
.fail{color:#c53030;font-weight:700}

.actions{
    display:flex;
    gap:10px;
    margin-top:20px;
    flex-wrap:wrap;
}

.btn{
    display:inline-block;
    padding:12px 18px;
    border-radius:10px;
    background:#111827;
    color:white;
    text-decoration:none;
    border:0;
    cursor:pointer;
}

@media(max-width:700px){
    .grid{grid-template-columns:1fr 1fr}
    .hero-grid{grid-template-columns:1fr}
}

.inspection-watermark{
    position:relative;
    display:inline-block;
}

.inspection-watermark::after{
    content:"CA HUBB";
    position:absolute;
    right:7px;
    bottom:7px;
    background:rgba(17,24,39,.68);
    color:white;
    font-size:10px;
    font-weight:800;
    letter-spacing:1px;
    padding:4px 7px;
    border-radius:6px;
    pointer-events:none;
}

.exterior-map{
    max-width:620px;
    margin:20px auto;
    position:relative;
    background:#f8fafc;
    border:1px solid #e5e7eb;
    border-radius:24px;
    padding:25px;
}

.car-shell{
    width:270px;
    height:510px;
    margin:auto;
    position:relative;
    border:4px solid #1f2937;
    border-radius:80px 80px 55px 55px;
    background:#fff;
}

.car-cabin{
    position:absolute;
    left:43px;
    right:43px;
    top:120px;
    height:245px;
    border:3px solid #9ca3af;
    border-radius:42px;
}

.car-panel{
    position:absolute;
    cursor:pointer;
    border:2px solid #fff;
    font-size:10px;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:3px;
    transition:.15s;
}

.car-panel:hover{
    transform:scale(1.05);
    z-index:5;
}

.car-panel.original{background:#b7efc5}
.car-panel.painted{background:#ffe69c}
.car-panel.scratch{background:#ffd8a8}
.car-panel.dent{background:#ffbd8a}
.car-panel.repaired{background:#ffd166}
.car-panel.replaced{background:#ff9b9b}
.car-panel.major_damage{background:#ff6b6b}

.report-modal{
    display:none;
    position:fixed;
    inset:0;
    z-index:9999;
    background:rgba(0,0,0,.62);
    align-items:center;
    justify-content:center;
    padding:20px;
}

.report-modal.open{
    display:flex;
}

.report-modal-card{
    width:min(720px,100%);
    max-height:88vh;
    overflow:auto;
    background:white;
    border-radius:20px;
    padding:22px;
}

.issue-photo-grid{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:10px;
}

@media(max-width:700px){
    .car-shell{
        width:225px;
        height:440px;
    }
}


.carsure-exterior{
    padding-top:10px;
}

.carsure-stage{
    position:relative;
    display:grid;
    grid-template-columns:minmax(0,650px) 210px;
    gap:28px;
    align-items:center;
    max-width:930px;
    margin:0 auto;
}

.carsure-car-svg{
    width:100%;
    max-height:690px;
    overflow:visible;
}

.vehicle-outline{
    fill:#fff;
    stroke:#20242b;
    stroke-width:3;
    filter:url(#softShadow);
}

.vehicle-glass{
    fill:#e8f5f8;
    stroke:#20242b;
    stroke-width:3;
}

.vehicle-wheel{
    fill:#fff;
    stroke:#20242b;
    stroke-width:3;
}

.defect-marker{
    cursor:pointer;
    outline:none;
}

.defect-marker:hover .defect-dot,
.defect-marker:focus .defect-dot{
    stroke:#111827;
    stroke-width:4;
    transform:scale(1.12);
}

.defect-dot{
    fill:#f4c84e;
    stroke:white;
    stroke-width:3;
    transition:.15s;
}

.defect-painted{fill:#f6c344}
.defect-scratch{fill:#61c7ce}
.defect-dent{fill:#48b9c2}
.defect-repaired{fill:#efc04d}
.defect-replaced{fill:#ef7070}
.defect-major_damage{fill:#d94747}

.defect-code{
    font-size:11px;
    font-weight:800;
    fill:#183044;
    pointer-events:none;
}

.exterior-hover-card{
    border:2px solid #78889a;
    background:white;
    min-height:205px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:flex-start;
    text-align:center;
}

.exterior-hover-card img{
    width:100%;
    height:130px;
    object-fit:cover;
    border-bottom:1px solid #9aa6b2;
    display:none;
}

#exterior-hover-empty{
    width:100%;
    height:130px;
    align-items:center;
    justify-content:center;
    color:#8a949f;
    border-bottom:1px solid #9aa6b2;
    font-size:12px;
}

.exterior-hover-card strong{
    width:100%;
    padding:8px 8px 2px;
}

.exterior-hover-card span{
    width:100%;
    padding:2px 8px 8px;
    border-bottom:1px solid #cbd2d8;
}

.exterior-hover-card small{
    padding:8px;
    color:#6b7280;
}

.carsure-legend{
    max-width:900px;
    margin:20px auto 0;
}

.legend-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:5px 32px;
}

@media(max-width:800px){
    .carsure-stage{
        grid-template-columns:1fr;
    }

    .exterior-hover-card{
        max-width:280px;
        margin:auto;
    }

    .legend-grid{
        grid-template-columns:1fr;
    }
}


.inspection-table{
    width:100%;
    border-collapse:collapse;
    margin-top:12px;
}

.inspection-table th{
    background:#4b5563;
    color:#fff;
    padding:12px 14px;
    text-align:left;
    font-size:14px;
}

.inspection-table td{
    border-bottom:1px solid #e5e7eb;
    padding:13px 14px;
    vertical-align:middle;
}

.inspection-item-cell{
    width:55%;
}

.inspection-result-cell{
    width:25%;
    font-weight:800;
}

.inspection-action-cell{
    width:20%;
}

.result-pass{
    background:#e8f8ed;
    color:#198754;
}

.result-warning{
    background:#fff1d6;
    color:#a96d00;
}

.result-fail{
    background:#ffe3e3;
    color:#c92a2a;
}

.view-evidence-btn{
    border:1px solid #d6dde5;
    background:#fff;
    color:#2563eb;
    border-radius:6px;
    padding:6px 10px;
    font-size:12px;
    font-weight:700;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    gap:5px;
}

.view-evidence-btn:hover{
    background:#f8fafc;
}

.evidence-modal{
    display:none;
    position:fixed;
    inset:0;
    z-index:99999;
    background:rgba(0,0,0,.72);
    align-items:center;
    justify-content:center;
    padding:20px;
}

.evidence-modal.open{
    display:flex;
}

.evidence-modal-card{
    width:min(900px,100%);
    max-height:90vh;
    overflow:auto;
    background:#fff;
    border-radius:18px;
    padding:20px;
}

.evidence-gallery{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:12px;
    margin-top:16px;
}

.evidence-gallery a{
    position:relative;
    display:block;
}

.evidence-gallery img{
    width:100%;
    aspect-ratio:4/3;
    object-fit:cover;
    border-radius:10px;
    border:1px solid #e5e7eb;
}

@media(max-width:700px){
    .inspection-table{
        font-size:13px;
    }

    .inspection-table td,
    .inspection-table th{
        padding:9px 8px;
    }

    .inspection-action-cell{
        width:auto;
    }
}


.report-brand-row{
    display:inline-flex;
    align-items:center;
    gap:14px;
    margin-bottom:8px;
}
.report-brand-mark{
    width:52px;
    height:52px;
    min-width:52px;
    border-radius:14px;
    background:rgba(255,255,255,.08);
    display:inline-flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.14);
    box-shadow:0 10px 24px rgba(0,0,0,.18);
}
.report-brand-mark img{
    width:100%;
    height:100%;
    object-fit:contain;
    padding:8px;
    background:#fff;
}
.report-brand-fallback{
    font-weight:800;
    font-size:18px;
    color:#fff;
    letter-spacing:.6px;
}
.report-brand-copy{
    font-size:16px;
    font-weight:700;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:rgba(255,255,255,.88);
}

.score-circle,
.overall-score,
.report-score,
.hero-score,
.score-ring{
    box-shadow:
        inset 0 0 0 10px rgba(212,175,55,.18),
        0 16px 34px rgba(0,0,0,.22);
    border-radius:50%;
}

.score-circle,
.overall-score,
.report-score,
.hero-score{
    background:
        radial-gradient(circle at center, rgba(255,255,255,.02) 0%, rgba(255,255,255,0) 60%);
}

.report-top-note,
.score-subtitle{
    color:rgba(255,255,255,.72);
    font-size:13px;
    font-weight:600;
    letter-spacing:.03em;
}

.vehicle-report-hero,
.report-hero,
.hero-card{
    position:relative;
    overflow:hidden;
}
.vehicle-report-hero::after,
.report-hero::after,
.hero-card::after{
    content:"";
    position:absolute;
    inset:auto -60px -60px auto;
    width:220px;
    height:220px;
    border-radius:50%;
    background:radial-gradient(circle, rgba(212,175,55,.12) 0%, rgba(212,175,55,0) 70%);
    pointer-events:none;
}

</style>

<style id="ca-final-report-polish">

/* ---------------- BRAND ---------------- */
.report-brand-mark{
    width:74px !important;
    height:74px !important;
    min-width:74px !important;
    border-radius:16px !important;
    background:#fff !important;
    padding:5px !important;
    box-shadow:0 12px 28px rgba(0,0,0,.20) !important;
}

.report-brand-mark img{
    width:100% !important;
    height:100% !important;
    object-fit:contain !important;
    padding:2px !important;
    background:#fff !important;
}

.report-brand-row{
    display:flex !important;
    align-items:center !important;
    gap:16px !important;
}

/* ---------------- TOP BUTTONS ---------------- */
.report-top-actions{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
    margin-top:18px;
    position:relative;
    z-index:5;
}

.report-top-actions a,
.report-top-actions button{
    border:0;
    border-radius:9px;
    padding:10px 17px;
    font-weight:700;
    font-size:14px;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.report-top-actions .report-save-btn{
    background:#d9ab37;
    color:#101827;
}

.report-top-actions .report-print-btn{
    background:#fff;
    color:#101827;
}

.report-top-actions a:hover,
.report-top-actions button:hover{
    transform:translateY(-1px);
}

/* ---------------- FILTER BAR ---------------- */
.report-filter-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    padding:18px 22px;
    margin:20px 0;
    background:#fff;
    border-radius:14px;
    box-shadow:0 5px 20px rgba(16,24,39,.06);
}

.report-filter-title{
    font-size:15px;
    font-weight:800;
    color:#172033;
}

.report-filter-controls{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
}

.ca-toggle-row{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:14px;
    font-weight:700;
    color:#354052;
}

.ca-switch{
    width:46px;
    height:25px;
    border-radius:50px;
    background:#d5d9de;
    position:relative;
    cursor:pointer;
    transition:.2s;
    flex:none;
}

.ca-switch::after{
    content:"";
    width:19px;
    height:19px;
    border-radius:50%;
    background:#fff;
    position:absolute;
    left:3px;
    top:3px;
    box-shadow:0 1px 4px rgba(0,0,0,.25);
    transition:.2s;
}

.ca-switch.active{
    background:#1f7ae0;
}

.ca-switch.active::after{
    left:24px;
}

/* ---------------- COLLAPSIBLE REPORT ---------------- */
.inspection-table{
    margin-bottom:0 !important;
}

.ca-inspection-section{
    margin:18px 0;
    border-radius:10px;
    overflow:hidden;
    background:#fff;
    border:1px solid #e5e9ef;
}

.ca-section-header{
    min-height:52px;
    background:#62676d;
    color:#fff;
    padding:12px 16px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    cursor:pointer;
    user-select:none;
}

.ca-section-name{
    font-weight:800;
    font-size:15px;
}

.ca-section-meta{
    display:flex;
    align-items:center;
    gap:15px;
    font-weight:800;
}

.ca-section-score{
    min-width:45px;
    text-align:right;
}

.ca-section-arrow{
    font-size:20px;
    line-height:1;
    width:20px;
    text-align:center;
}

.ca-section-body{
    display:block;
}

.ca-inspection-section.collapsed .ca-section-body{
    display:none;
}

.ca-inspection-section.collapsed .ca-section-arrow{
    transform:rotate(-90deg);
}

/* faults-only hidden rows */
.ca-fault-hidden{
    display:none !important;
}

/* minor exterior markers */
.ca-minor-hidden{
    display:none !important;
}

@media(max-width:700px){
    .report-filter-bar{
        align-items:flex-start;
        flex-direction:column;
    }

    .report-filter-controls{
        width:100%;
        justify-content:space-between;
    }

    .report-top-actions{
        width:100%;
    }

    .report-top-actions a,
    .report-top-actions button{
        flex:1;
        justify-content:center;
    }

    .report-brand-mark{
        width:58px !important;
        height:58px !important;
        min-width:58px !important;
    }
}

</style>


<style id="ca-report-top-toolbar-v2">

/* ================================
   TOP ACTION TOOLBAR
================================ */
.ca-report-top-toolbar{
    max-width:1080px;
    margin:18px auto 10px;
    padding:10px 12px;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:10px;
    background:#fff;
    border-radius:12px;
    box-shadow:0 4px 18px rgba(15,23,42,.06);
}

.ca-report-top-toolbar a,
.ca-report-top-toolbar button{
    border:0;
    border-radius:7px;
    padding:10px 16px;
    font-size:14px;
    font-weight:700;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    text-decoration:none;
    transition:.18s ease;
}

.ca-report-top-toolbar a:hover,
.ca-report-top-toolbar button:hover{
    transform:translateY(-1px);
}

.ca-report-top-toolbar .ca-save-top{
    background:#d9aa32;
    color:#111827;
}

.ca-report-top-toolbar .ca-print-top{
    background:#334155;
    color:#fff;
}


/* ================================
   CLEAN LOGO - NO BOX LOOK
================================ */
.report-brand-mark{
    width:78px !important;
    height:78px !important;
    min-width:78px !important;

    background:transparent !important;
    border:0 !important;
    border-radius:0 !important;
    box-shadow:none !important;
    padding:0 !important;

    overflow:visible !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
}

.report-brand-mark img{
    width:76px !important;
    height:76px !important;
    object-fit:contain !important;

    padding:0 !important;
    margin:0 !important;

    background:transparent !important;
    border:0 !important;
    border-radius:0 !important;

    filter:
        brightness(1.35)
        contrast(1.10)
        drop-shadow(0 3px 7px rgba(0,0,0,.18));
}

.report-brand-row{
    display:flex !important;
    align-items:center !important;
    gap:16px !important;
}

.report-brand-copy{
    font-size:16px !important;
    font-weight:800 !important;
    letter-spacing:.07em !important;
    color:#eef2f7 !important;
}


/* remove old toolbar if previous script inserted inside hero */
.report-hero .report-top-actions,
.vehicle-report-hero .report-top-actions,
.hero-card .report-top-actions,
.inspection-hero .report-top-actions{
    display:none !important;
}


/* Mobile */
@media(max-width:700px){
    .ca-report-top-toolbar{
        margin:10px 12px 8px;
        max-width:none;
    }

    .ca-report-top-toolbar a,
    .ca-report-top-toolbar button{
        flex:1;
        padding:10px 8px;
        font-size:13px;
    }

    .report-brand-mark{
        width:60px !important;
        height:60px !important;
        min-width:60px !important;
    }

    .report-brand-mark img{
        width:58px !important;
        height:58px !important;
    }
}

@media print{
    .ca-report-top-toolbar{
        display:none !important;
    }
}

</style>


<style id="ca-premium-report-v3-css">

.ca-premium-report-shell{
    max-width:1080px;
    margin:18px auto 22px;
    font-family:inherit;
}

.ca-premium-actions{
    display:flex;
    justify-content:flex-end;
    gap:9px;
    margin-bottom:9px;
}

.ca-premium-btn{
    border:0;
    border-radius:7px;
    padding:10px 15px;
    font-size:13px;
    font-weight:800;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    box-shadow:0 3px 9px rgba(15,23,42,.10);
}

.ca-premium-btn-gold{
    background:#d8aa34;
    color:#111827;
}

.ca-premium-btn-dark{
    background:#24344a;
    color:#fff;
}

.ca-premium-brandbar{
    min-height:110px;
    display:grid;
    grid-template-columns:190px 1fr 120px;
    align-items:center;
    gap:20px;
    background:#fff;
    padding:18px 24px;
    border-radius:16px 16px 0 0;
    border-bottom:1px solid #edf0f4;
    box-shadow:0 8px 28px rgba(15,23,42,.07);
}

.ca-premium-logo-wrap{
    display:flex;
    align-items:center;
}

.ca-premium-logo{
    width:155px;
    max-height:80px;
    object-fit:contain;

    /*
     * User supplied logo is dark.
     * White page gives it maximum contrast/clarity.
     */
    filter:
        contrast(1.12)
        brightness(1.15);

    mix-blend-mode:multiply;
}

.ca-premium-title{
    text-align:center;
}

.ca-premium-kicker{
    color:#b88718;
    font-size:11px;
    font-weight:900;
    letter-spacing:.13em;
    margin-bottom:3px;
}

.ca-premium-title h1{
    margin:0;
    font-size:26px;
    color:#17243b;
    font-weight:900;
}

.ca-premium-id{
    margin-top:6px;
    color:#697386;
    font-weight:700;
    font-size:13px;
}

.ca-premium-qr{
    text-align:center;
    justify-self:end;
}

#ca-premium-qr-code{
    width:78px;
    height:78px;
    margin:auto;
}

#ca-premium-qr-code img,
#ca-premium-qr-code canvas{
    width:78px !important;
    height:78px !important;
}

.ca-premium-qr-label{
    font-size:10px;
    margin-top:3px;
    color:#5c6573;
    font-weight:700;
}

.ca-premium-summary{
    display:grid;
    grid-template-columns:39% 1fr 210px;
    gap:30px;
    align-items:center;

    min-height:310px;

    background:
        linear-gradient(
            135deg,
            #ffffff 0%,
            #ffffff 65%,
            #faf6e9 100%
        );

    padding:28px 30px 32px;

    border-radius:0 0 16px 16px;

    box-shadow:
        0 12px 32px rgba(15,23,42,.08);
}

.ca-premium-photo{
    height:235px;
    border-radius:13px;
    overflow:hidden;
    background:#f1f3f6;
    border:1px solid #e5e8ed;
}

.ca-premium-photo img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

.ca-premium-photo-empty{
    height:100%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:#8a94a2;
    gap:8px;
    font-size:13px;
}

.ca-premium-car-icon{
    font-size:45px;
}

.ca-premium-vehicle{
    min-width:0;
}

.ca-premium-verified{
    color:#b88718;
    font-size:11px;
    font-weight:900;
    letter-spacing:.10em;
    margin-bottom:8px;
}

.ca-premium-vehicle h2{
    margin:0 0 8px;
    font-size:27px;
    line-height:1.15;
    color:#1a2233;
    font-weight:900;
}

.ca-premium-subline{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    color:#667085;
    font-size:14px;
    font-weight:700;
}

.ca-premium-subline span:not(:last-child)::after{
    content:"•";
    margin-left:8px;
    color:#c99d32;
}

.ca-premium-mini-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:13px 18px;
    margin-top:28px;
}

.ca-premium-mini-grid div{
    border-left:3px solid #d5a83d;
    padding-left:10px;
}

.ca-premium-mini-grid small{
    display:block;
    color:#8a94a5;
    font-size:10px;
    margin-bottom:2px;
}

.ca-premium-mini-grid strong{
    color:#293548;
    font-size:12px;
}

.ca-premium-rating{
    display:flex;
    justify-content:center;
}

.ca-premium-ring{
    --score:0%;

    width:175px;
    height:175px;
    border-radius:50%;

    display:grid;
    place-items:center;

    background:
        conic-gradient(
            #d9aa37 var(--score),
            #e8ebef 0
        );

    box-shadow:
        0 13px 30px rgba(15,23,42,.10);
}

.ca-premium-ring::before{
    content:"";
    position:absolute;
}

.ca-premium-ring-inner{
    width:145px;
    height:145px;
    border-radius:50%;
    background:#fff;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    box-shadow:
        inset 0 0 0 1px #edf0f3;
}

.ca-premium-ring-inner small{
    color:#667085;
    font-size:11px;
    font-weight:700;
}

.ca-premium-ring-inner strong{
    margin-top:4px;
    font-size:36px;
    line-height:1;
    color:#192438;
    font-weight:900;
}

.ca-premium-ring-inner span{
    font-size:13px;
    color:#687386;
    font-weight:800;
}


/* ========================================================
   HIDE OLD HEADER
   ======================================================== */

.report-hero,
.vehicle-report-hero,
.hero-card,
.inspection-hero{
    display:none !important;
}


/*
Old toolbar injected by previous patches.
*/
.ca-report-top-toolbar,
.report-top-actions{
    display:none !important;
}


/*
Hide old Inspector Notes buttons only.
Do not hide the Notes section.
*/
.ca-premium-hide-old-actions{
    display:none !important;
}


/* ========================================================
   PRINT
   ======================================================== */
@media print{

    .ca-premium-actions{
        display:none !important;
    }

    .ca-premium-report-shell{
        margin-top:0;
    }
}


/* ========================================================
   RESPONSIVE
   ======================================================== */
@media(max-width:800px){

    .ca-premium-report-shell{
        margin:10px 12px 18px;
    }

    .ca-premium-brandbar{
        grid-template-columns:110px 1fr 75px;
        padding:14px;
    }

    .ca-premium-logo{
        width:100px;
    }

    .ca-premium-title h1{
        font-size:19px;
    }

    .ca-premium-summary{
        grid-template-columns:1fr;
        gap:18px;
        padding:18px;
    }

    .ca-premium-photo{
        height:220px;
    }

    .ca-premium-rating{
        justify-content:flex-start;
    }

    .ca-premium-ring{
        width:145px;
        height:145px;
    }

    .ca-premium-ring-inner{
        width:119px;
        height:119px;
    }

    .ca-premium-actions{
        width:100%;
    }

    .ca-premium-btn{
        flex:1;
    }
}

</style>


<style id="ca-final-header-cleanup-css">

/* =========================================================
   FINAL TOP ACTIONS
========================================================= */
.ca-final-report-actions{
    max-width:1080px;
    margin:18px auto 8px;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:9px;
}

.ca-final-report-actions a,
.ca-final-report-actions button{
    border:0;
    border-radius:7px;
    padding:10px 15px;
    font-size:13px;
    font-weight:800;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    box-shadow:0 3px 10px rgba(15,23,42,.10);
}

.ca-final-save-btn{
    background:#d8aa34 !important;
    color:#111827 !important;
}

.ca-final-print-btn{
    background:#24344a !important;
    color:#fff !important;
}

/* hide all old toolbars */
.ca-report-top-toolbar,
.report-top-actions,
.ca-premium-actions{
    display:none !important;
}

/* duplicate legacy dark hero */
.ca-legacy-report-hero-hidden{
    display:none !important;
}

@media(max-width:700px){
    .ca-final-report-actions{
        margin:10px 12px 8px;
    }

    .ca-final-report-actions a,
    .ca-final-report-actions button{
        flex:1;
    }
}

@media print{
    .ca-final-report-actions{
        display:none !important;
    }
}

</style>


<style id="ca-live-report-actions-disclaimer-css">

.ca-live-report-actions{
    max-width:1080px;
    margin:16px auto;
    padding:12px 14px;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:10px;
    background:#fff;
    border-radius:12px;
    box-shadow:0 5px 18px rgba(15,23,42,.06);
}

.ca-live-report-actions a,
.ca-live-report-actions button{
    border:0;
    border-radius:8px;
    padding:10px 16px;
    font-size:13px;
    font-weight:800;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
}

.ca-live-save{
    background:#d9aa36;
    color:#111827;
}

.ca-live-print{
    background:#24344a;
    color:#fff;
}

.ca-report-disclaimer{
    max-width:1080px;
    margin:24px auto 35px;
    padding:22px 24px;
    background:#fff;
    border:1px solid #e4e8ee;
    border-radius:12px;
    box-shadow:0 5px 18px rgba(15,23,42,.05);
}

.ca-report-disclaimer h3{
    margin:0 0 12px;
    font-size:16px;
    font-weight:900;
    color:#1e293b;
}

.ca-report-disclaimer p{
    margin:7px 0;
    font-size:12px;
    line-height:1.65;
    color:#596579;
}

.ca-report-disclaimer strong{
    color:#26364d;
}

@media(max-width:700px){
    .ca-live-report-actions{
        margin:12px;
    }

    .ca-live-report-actions a,
    .ca-live-report-actions button{
        flex:1;
    }

    .ca-report-disclaimer{
        margin:20px 12px 30px;
    }
}

@media print{
    .ca-live-report-actions{
        display:none !important;
    }
}

</style>


<style id="ca-final-disclaimer-print-cleanup-css">

/* =========================================================
   DISCLAIMER SAME WIDTH AS OTHER REPORT CARDS
========================================================= */
.ca-report-disclaimer{
    width:auto !important;
    max-width:1080px !important;
    margin:24px auto 35px !important;

    padding:18px 20px !important;

    background:#fff !important;
    border:1px solid #e5e9ef !important;
    border-radius:16px !important;

    box-shadow:
        0 8px 24px rgba(15,23,42,.06) !important;
}

.ca-report-disclaimer h3{
    margin:0 0 10px !important;
    font-size:16px !important;
    line-height:1.3 !important;
}

.ca-report-disclaimer p{
    margin:6px 0 !important;
    font-size:12px !important;
    line-height:1.55 !important;
}

/* =========================================================
   HIDE ALL EXTRA PRINT BUTTONS
   ONLY PRINT INSIDE LIVE ACTION BAR SHOULD REMAIN
========================================================= */
body > .ca-final-report-actions,
body > .ca-report-top-toolbar,
body > .ca-premium-actions{
    display:none !important;
}

.ca-extra-print-hidden{
    display:none !important;
}

@media(max-width:1100px){
    .ca-report-disclaimer{
        margin-left:12px !important;
        margin-right:12px !important;
    }
}

</style>


<style id="ca-disclaimer-compact-v2">

.ca-report-disclaimer{
    width:calc(100% - 80px) !important;
    max-width:980px !important;
    margin:22px auto 34px !important;

    padding:16px 20px !important;

    border-radius:14px !important;
}

.ca-report-disclaimer h3{
    margin:0 0 9px !important;
    font-size:15px !important;
}

.ca-report-disclaimer p{
    margin:5px 0 !important;
    font-size:11.5px !important;
    line-height:1.5 !important;
}

@media(max-width:800px){
    .ca-report-disclaimer{
        width:calc(100% - 24px) !important;
        margin:18px 12px 28px !important;
        padding:15px 16px !important;
    }
}

</style>


<style id="ca-mobile-report-final">

html, body{
    max-width:100%;
    overflow-x:hidden;
}

img{
    max-width:100%;
    height:auto;
}

.ca-premium-report-shell,
.ca-live-report-actions,
.report-filter-bar,
.ca-report-disclaimer{
    box-sizing:border-box;
}

@media(max-width:700px){

    body{
        margin:0 !important;
        padding:0 !important;
        font-size:14px;
    }

    .ca-premium-report-shell{
        width:100% !important;
        max-width:none !important;
        margin:8px 0 16px !important;
        padding:0 10px !important;
    }

    .ca-live-report-actions{
        width:calc(100% - 20px) !important;
        margin:10px !important;
        padding:10px !important;
        gap:8px !important;
    }

    .ca-live-report-actions a,
    .ca-live-report-actions button{
        min-width:0 !important;
        flex:1 1 0 !important;
        padding:10px 8px !important;
        font-size:12px !important;
        white-space:normal !important;
        text-align:center !important;
    }

    .ca-premium-brandbar{
        grid-template-columns:72px 1fr 72px !important;
        gap:8px !important;
        padding:12px 10px !important;
    }

    .ca-premium-logo{
        width:64px !important;
        max-height:64px !important;
    }

    .ca-premium-title h1{
        font-size:18px !important;
        line-height:1.15 !important;
        word-break:break-word !important;
    }

    .ca-premium-kicker,
    .ca-premium-id{
        font-size:9px !important;
    }

    #ca-premium-qr-code,
    #ca-premium-qr-code img,
    #ca-premium-qr-code canvas{
        width:64px !important;
        height:64px !important;
    }

    .ca-premium-summary{
        display:block !important;
        min-height:0 !important;
        padding:14px 14px 18px !important;
    }

    .ca-premium-photo{
        width:100% !important;
        height:210px !important;
        margin-bottom:18px !important;
    }

    .ca-premium-photo img{
        width:100% !important;
        height:100% !important;
        object-fit:cover !important;
    }

    .ca-premium-vehicle{
        width:100% !important;
    }

    .ca-premium-vehicle h2{
        font-size:24px !important;
        line-height:1.15 !important;
        overflow-wrap:anywhere !important;
    }

    .ca-premium-subline{
        font-size:13px !important;
    }

    .ca-premium-mini-grid{
        grid-template-columns:1fr 1fr !important;
        gap:12px !important;
        margin-top:18px !important;
    }

    .ca-premium-mini-grid strong{
        font-size:12px !important;
        overflow-wrap:anywhere !important;
    }

    .ca-premium-rating{
        margin-top:18px !important;
        justify-content:center !important;
    }

    .ca-premium-ring{
        width:145px !important;
        height:145px !important;
    }

    .ca-premium-ring-inner{
        width:119px !important;
        height:119px !important;
    }

    .ca-premium-ring-inner strong{
        font-size:30px !important;
    }

    .report-filter-bar{
        width:calc(100% - 20px) !important;
        margin:12px 10px !important;
        padding:12px !important;
        flex-direction:column !important;
        align-items:flex-start !important;
        gap:12px !important;
    }

    .report-filter-controls{
        width:100% !important;
        gap:12px !important;
        flex-direction:column !important;
        align-items:flex-start !important;
    }

    .ca-toggle-row{
        width:100% !important;
        justify-content:space-between !important;
    }

    .ca-inspection-section{
        margin:12px 10px !important;
        border-radius:10px !important;
    }

    .ca-section-header{
        padding:11px 12px !important;
    }

    .ca-section-name{
        font-size:13px !important;
        padding-right:8px !important;
    }

    .inspection-table{
        width:100% !important;
        table-layout:fixed !important;
    }

    .inspection-table th,
    .inspection-table td{
        padding:9px 8px !important;
        font-size:11px !important;
        vertical-align:top !important;
        overflow-wrap:anywhere !important;
        word-break:break-word !important;
    }

    .inspection-table th:nth-child(1),
    .inspection-table td:nth-child(1){
        width:48% !important;
    }

    .inspection-table th:nth-child(2),
    .inspection-table td:nth-child(2){
        width:22% !important;
    }

    .inspection-table th:nth-child(3),
    .inspection-table td:nth-child(3){
        width:30% !important;
    }

    .view-evidence-btn{
        font-size:10px !important;
        padding:6px 7px !important;
        white-space:normal !important;
    }

    .carsure-stage,
    .interactive-exterior,
    .body-map-wrapper{
        max-width:100% !important;
        overflow-x:auto !important;
    }

    .ca-report-disclaimer{
        width:calc(100% - 20px) !important;
        max-width:none !important;
        margin:16px 10px 24px !important;
        padding:14px !important;
    }

    .ca-report-disclaimer p{
        font-size:11px !important;
        line-height:1.45 !important;
    }
}

</style>


<style id="ca-evidence-gallery-css">

.ca-evidence-gallery-section{
    max-width:1080px;
    margin:24px auto;
    padding:22px;
    background:#fff;
    border:1px solid #e5e9ef;
    border-radius:16px;
    box-shadow:0 8px 24px rgba(15,23,42,.06);
}

.ca-evidence-gallery-header{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    margin-bottom:18px;
}

.ca-evidence-gallery-header h2{
    margin:0 0 4px;
    font-size:22px;
    color:#1d2939;
}

.ca-evidence-gallery-header p{
    margin:0;
    color:#768195;
    font-size:12px;
}

.ca-evidence-gallery-header > span{
    background:#d8aa34;
    color:#111827;
    font-size:11px;
    font-weight:800;
    border-radius:20px;
    padding:7px 11px;
    white-space:nowrap;
}

.ca-evidence-gallery-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:14px;
}

.ca-evidence-gallery-card{
    margin:0;
    overflow:hidden;
    border:1px solid #e4e8ee;
    border-radius:11px;
    background:#f8fafc;
}

.ca-evidence-gallery-card a{
    display:block;
    width:100%;
    aspect-ratio:4 / 3;
    background:#eef1f4;
    overflow:hidden;
}

.ca-evidence-gallery-card img{
    display:block;
    width:100%;
    height:100%;
    object-fit:cover;
}

.ca-evidence-gallery-card figcaption{
    padding:9px 10px 10px;
}

.ca-evidence-gallery-card figcaption strong{
    display:block;
    font-size:11px;
    color:#1f2937;
    margin-bottom:2px;
}

.ca-evidence-gallery-card figcaption span{
    display:block;
    color:#778397;
    font-size:10px;
    overflow-wrap:anywhere;
}

@media(max-width:800px){

    .ca-evidence-gallery-section{
        width:calc(100% - 20px);
        margin:18px 10px;
        padding:14px;
        box-sizing:border-box;
    }

    .ca-evidence-gallery-grid{
        grid-template-columns:1fr 1fr;
        gap:9px;
    }

    .ca-evidence-gallery-header h2{
        font-size:18px;
    }
}

@media(max-width:480px){

    .ca-evidence-gallery-grid{
        grid-template-columns:1fr;
    }
}

@media print{

    .ca-evidence-gallery-section{
        page-break-before:always;
        break-before:page;
        box-shadow:none !important;
        border:0 !important;
        padding:0 !important;
    }

    .ca-evidence-gallery-grid{
        grid-template-columns:1fr 1fr;
        gap:12px;
    }

    .ca-evidence-gallery-card{
        page-break-inside:avoid;
        break-inside:avoid;
    }
}

</style>


<style id="ca-global-report-responsive-fix">

/*
|--------------------------------------------------------------------------
| CA HUBB REPORT - GLOBAL RESPONSIVE FIX
|--------------------------------------------------------------------------
*/

html,
body {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

*,
*::before,
*::after {
    box-sizing: border-box;
}

img,
svg,
canvas {
    max-width: 100%;
}

/*
 * Long URLs / verification strings must never push
 * report cards outside the mobile viewport.
 */
[class*="verify"],
[class*="verification"],
[class*="qr"] {
    min-width: 0 !important;
    max-width: 100% !important;
}

[class*="verify"] p,
[class*="verify"] div,
[class*="verification"] p,
[class*="verification"] div,
[class*="qr"] p,
[class*="qr"] div,
[class*="qr"] span {
    min-width: 0;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/*
 * QR itself must scale instead of forcing card width.
 */
#ca-premium-qr-code {
    width: 100%;
    max-width: 260px !important;
    min-width: 0 !important;
}

#ca-premium-qr-code img,
#ca-premium-qr-code canvas {
    display: block;
    width: 100% !important;
    max-width: 260px !important;
    height: auto !important;
    margin: 0 auto;
}

/*
 * Evidence photos.
 */
.issue-photo-grid img,
.evidence-gallery img,
.ca-evidence-gallery-card img,
.ca-premium-photo img {
    display: block;
    max-width: 100%;
    object-fit: cover;
}


/* ---------------- MOBILE / TABLET ---------------- */

@media (max-width: 768px) {

    body {
        margin: 0;
        overflow-x: hidden !important;
    }

    /*
     * Any grid/flex child must be allowed to shrink.
     */
    body div,
    body section,
    body article,
    body figure {
        min-width: 0;
    }

    /*
     * Verification / QR sections become stacked where
     * required on narrow devices.
     */
    [class*="verify"],
    [class*="verification"] {
        width: 100% !important;
        max-width: 100% !important;
    }

    /*
     * Modern browsers: target containers that directly
     * contain the QR.
     */
    *:has(#ca-premium-qr-code) {
        min-width: 0 !important;
        max-width: 100% !important;
    }

    *:has(> #ca-premium-qr-code) {
        width: 100% !important;
        min-width: 0 !important;
    }

    /*
     * Prevent long verification URL from escaping.
     */
    a,
    p,
    span,
    div {
        overflow-wrap: anywhere;
    }

    /*
     * Issue evidence.
     */
    .issue-photo-grid {
        width: 100%;
        max-width: 100%;
    }

    .issue-photo-grid img {
        width: 100%;
        height: auto;
        max-height: 320px;
        object-fit: cover;
    }

    /*
     * Gallery becomes single-column on small phones.
     */
    .ca-evidence-gallery-grid {
        grid-template-columns: 1fr !important;
    }

    .ca-evidence-gallery-card {
        width: 100%;
        max-width: 100%;
    }

    .ca-evidence-gallery-card img {
        width: 100%;
        height: auto;
        min-height: 180px;
        max-height: 360px;
        object-fit: cover;
    }
}


/* Small phones */
@media (max-width: 480px) {

    #ca-premium-qr-code {
        max-width: 220px !important;
        margin: 0 auto;
    }

    #ca-premium-qr-code img,
    #ca-premium-qr-code canvas {
        max-width: 220px !important;
    }

    [class*="verify"],
    [class*="verification"] {
        font-size: 14px;
    }
}

</style>

</head>


@php
if (! function_exists('caReportImageUrl')) {
    function caReportImageUrl($url) {
        if (empty($url)) {
            return '';
        }

        $url = trim((string) $url);

        /*
         * Local / development URLs must use the same host
         * from which the report is currently opened.
         *
         * Example:
         * 0.0.0.0:8000
         * 127.0.0.1:8000
         * localhost:8000
         * old 192.168.x.x address
         */
        if (
            preg_match(
                '#^https?://(?:0\.0\.0\.0|127\.0\.0\.1|localhost|192\.168\.\d+\.\d+)(?::\d+)?(/.*)$#i',
                $url,
                $matches
            )
        ) {
            return rtrim(request()->getSchemeAndHttpHost(), '/')
                . $matches[1];
        }

        /*
         * Relative storage URL.
         */
        if (str_starts_with($url, '/')) {
            return rtrim(request()->getSchemeAndHttpHost(), '/')
                . $url;
        }

        return $url;
    }
}
@endphp


@php
    $caAllEvidence = [];

    $caAddEvidence = function ($url, $label = 'Inspection Evidence')
        use (&$caAllEvidence) {

        if (empty($url)) {
            return;
        }

        $url = (string) $url;

        foreach ($caAllEvidence as $existing) {
            if (($existing['url'] ?? null) === $url) {
                return;
            }
        }

        $caAllEvidence[] = [
            'url' => $url,
            'label' => $label,
        ];
    };

    /*
     * General report evidence
     */
    foreach (($report->images ?? []) as $image) {
        $caAddEvidence(
            $image,
            'General Inspection Evidence'
        );
    }

    /*
     * Item-level evidence
     */
    foreach (($report->item_evidence ?? []) as $key => $images) {
        foreach ((array) $images as $image) {
            $label = ucwords(
                str_replace(
                    ['_', ':'],
                    [' ', ' - '],
                    (string) $key
                )
            );

            $caAddEvidence(
                $image,
                $label
            );
        }
    }

    /*
     * Body-panel evidence
     */
    foreach (($report->body_evidence ?? []) as $panel => $images) {
        foreach ((array) $images as $image) {
            $label =
                'Body - '
                .ucwords(
                    str_replace(
                        '_',
                        ' ',
                        (string) $panel
                    )
                );

            $caAddEvidence(
                $image,
                $label
            );
        }
    }
@endphp

<body>

@php
    /*
    |--------------------------------------------------------------------------
    | HERO VEHICLE IMAGE
    |--------------------------------------------------------------------------
    | Priority:
    | 1. General report evidence
    | 2. Body evidence
    | 3. Item evidence
    */
    $heroVehicleImage = null;

    foreach (($report->images ?? []) as $img) {
        if (!empty($img)) {
            $heroVehicleImage = $img;
            break;
        }
    }

    if (!$heroVehicleImage) {
        foreach (($report->body_evidence ?? []) as $images) {
            if (is_array($images) && !empty($images[0])) {
                $heroVehicleImage = $images[0];
                break;
            }
        }
    }

    if (!$heroVehicleImage) {
        foreach (($report->item_evidence ?? []) as $images) {
            if (is_array($images) && !empty($images[0])) {
                $heroVehicleImage = $images[0];
                break;
            }
        }
    }

    $publicReportUrl =
        route(
            'car-inspection-reports.public',
            $report->verification_token
        );

    $pdfReportUrl =
        route(
            'car-inspection-reports.pdf',
            $report->verification_token
        );
@endphp

<div class="ca-premium-report-shell">

    <div class="ca-premium-actions">
        <a
            href="{{ route(
    'car-inspection-reports.pdf',
    $report->verification_token
) }}" target="_blank" rel="noopener" target="_blank" rel="noopener"
            class="ca-premium-btn ca-premium-btn-gold"
        >
            ⬇ Save Report / PDF
        </a>

        <button
            type="button"
            onclick="window.print()"
            class="ca-premium-btn ca-premium-btn-dark"
        >
            🖨 Print Report
        </button>
    </div>

    <section class="ca-premium-brandbar">

        <div class="ca-premium-logo-wrap">
            <img
                src="{{ asset('images/ca-hubb-report-logo.png') }}"
                alt="CA HUBB"
                class="ca-premium-logo"
            >
        </div>

        <div class="ca-premium-title">
            <div class="ca-premium-kicker">
                CA HUBB VERIFIED
            </div>

            <h1>Car Inspection Report</h1>

            <div class="ca-premium-id">
                Report #{{ $report->id }}
            </div>
        </div>

        <div class="ca-premium-qr">
            <div id="ca-premium-qr-code"></div>
            <div class="ca-premium-qr-label">
                Scan to Verify
            </div>
        </div>

    </section>

    <section class="ca-premium-summary">

        <div class="ca-premium-photo">

            @if($heroVehicleImage)

                <img
                    src="{{ caReportImageUrl($heroVehicleImage) }}"
                    alt="Inspected Vehicle"
                >

            @else

                <div class="ca-premium-photo-empty">
                    <div class="ca-premium-car-icon">🚘</div>
                    <div>No main vehicle photo added</div>
                </div>

            @endif

        </div>

        <div class="ca-premium-vehicle">

            <div class="ca-premium-verified">
                VERIFIED VEHICLE INSPECTION
            </div>

            <h2>
                {{ $report->vehicle_make ?? '' }}
                {{ $report->vehicle_model ?? '' }}
            </h2>

            <div class="ca-premium-subline">

                @if(!empty($report->vehicle_variant))
                    <span>{{ $report->vehicle_variant }}</span>
                @endif

                @if(!empty($report->year))
                    <span>{{ $report->year }}</span>
                @endif

                @if(!empty($report->mileage))
                    <span>
                        {{ number_format((int)$report->mileage) }} km
                    </span>
                @endif

            </div>

            <div class="ca-premium-mini-grid">

                <div>
                    <small>Registration</small>
                    <strong>
                        {{ $report->registration_number ?? '—' }}
                    </strong>
                </div>

                <div>
                    <small>Fuel</small>
                    <strong>
                        {{ $report->fuel_type ?? '—' }}
                    </strong>
                </div>

                <div>
                    <small>Transmission</small>
                    <strong>
                        {{ $report->transmission ?? '—' }}
                    </strong>
                </div>

                <div>
                    <small>Inspection City</small>
                    <strong>
                        {{ $report->inspection_city ?? '—' }}
                    </strong>
                </div>

            </div>

        </div>

        <div class="ca-premium-rating">

            <div
                class="ca-premium-ring"
                style="--score: {{ max(0,min(10,(float)($report->overall_score ?? 0))) * 10 }}%"
            >
                <div class="ca-premium-ring-inner">
                    <small>Overall Rating</small>

                    <strong>
                        {{ number_format(
                            (float)($report->overall_score ?? 0),
                            1
                        ) }}
                    </strong>

                    <span>/10</span>
                </div>
            </div>

        </div>

    </section>

</div>



<div class="wrap">

<div class="hero">
<div class="hero-grid">

<div>
<div style="opacity:.75">
    <span class="report-brand-row">
    <span class="report-brand-mark">
        @if($reportBrandLogoUrl)
            <img src="{{ $reportBrandLogoUrl }}" alt="CA HUBB Logo">
        @else
            <span class="report-brand-fallback">CA</span>
        @endif
    </span>
    <span class="report-brand-copy">CA HUBB VERIFIED INSPECTION</span>
</span>
</div>

<h1 style="margin:8px 0">
    {{ trim(($report->vehicle_make ?? '') . ' ' . ($report->vehicle_model ?? '')) }}
</h1>

<div>
    {{ $report->vehicle_variant }}
    @if($report->model_year)
        • {{ $report->model_year }}
    @endif
</div>

<div style="margin-top:14px;opacity:.75">
    Report #{{ $report->id }}
</div>
</div>

<div class="score">
<span>
    {{ number_format($report->overall_score ?? 0,1) }}
</span>
<small style="font-size:14px">/10</small>
</div>

</div>
</div>


<div class="card">

<h2>Vehicle Details</h2>

<div class="grid">

@foreach([
'Registration'=>$report->registration_number,
'Mileage'=>$report->mileage ? number_format($report->mileage).' km' : null,
'Fuel'=>$report->fuel_type,
'Transmission'=>$report->transmission,
'Color'=>$report->color,
'Registered City'=>$report->registered_city,
'Inspection City'=>$report->inspection_city,
'Inspection Date'=>optional($report->inspected_at)->format('d M Y'),
] as $label=>$value)

<div class="info">
<small>{{ $label }}</small>
<div><strong>{{ $value ?: '-' }}</strong></div>
</div>

@endforeach

</div>

</div>


<div class="card">

<h2>Condition Overview</h2>

@foreach(($report->category_scores ?? []) as $key=>$value)

<div class="category">

<div style="display:flex;justify-content:space-between">

<strong>
{{ ucwords(str_replace('_',' ',$key)) }}
</strong>

<strong>
{{ number_format((float)$value,0) }}%
</strong>

</div>

<div class="bar">
<div
    class="fill"
    style="width:{{ max(0,min(100,(float)$value)) }}%"
></div>
</div>

</div>

@endforeach

</div>



@if(!empty($report->body_map))

<div class="card">

<h2>Body & Paint Condition</h2>

<p style="color:#666">
Panel-by-panel exterior assessment recorded during inspection.
</p>

<div class="grid">

@foreach($report->body_map as $panel => $detail)

@php
$status = $detail['status'] ?? 'original';

$bg = match($status) {
    'original' => '#e8f7ee',
    'painted' => '#fff4cf',
    'scratch' => '#fff0db',
    'dent' => '#ffe2cc',
    'repaired' => '#ffe8a8',
    'replaced' => '#ffd3d3',
    'major_damage' => '#ffbcbc',
    default => '#f3f4f6'
};
@endphp

<div
    class="info"
    style="background:{{ $bg }}"
>
<small>
{{ ucwords(str_replace('_',' ',$panel)) }}
</small>

<div style="margin-top:5px">
<strong>
{{ ucwords(str_replace('_',' ',$status)) }}
</strong>
</div>

@if(!empty($detail['note']))
<div style="font-size:12px;margin-top:5px;color:#555">
{{ $detail['note'] }}
</div>
@endif

</div>

@endforeach

</div>
</div>

@endif


@if(!empty($report->issues_summary))

<div class="card">

<h2>Issues Found</h2>

@foreach($report->issues_summary as $issue)

<div style="padding:10px 0;border-bottom:1px solid #eee">

<strong>
{{ $issue['title'] ?? $issue['name'] ?? 'Issue' }}
</strong>

@if(!empty($issue['note']))
<div style="margin-top:4px;color:#666">
{{ $issue['note'] }}
</div>
@endif

@if(!empty($issue['images']))
<div class="issue-photo-grid">

@foreach($issue['images'] as $issueImage)

<a
    href="{{ $issueImage }}"
    target="_blank"
    class="inspection-watermark"
>
<img
    src="{{ $issueImage }}"
    style="
        width:125px;
        height:90px;
        object-fit:cover;
        border-radius:10px;
    "
>
</a>

@endforeach

</div>
@endif


</div>

@endforeach

</div>

@endif



@if(!empty($report->body_map))

<div class="card">

<h2>Interactive Exterior Condition</h2>

<p style="color:#666">
Tap any highlighted body part to view its condition,
issue details and inspection evidence.
</p>


<div class="carsure-exterior">

<div class="carsure-stage">

<svg
    viewBox="0 0 620 760"
    class="carsure-car-svg"
    role="img"
    aria-label="Interactive vehicle exterior condition"
>

<defs>
    <filter id="softShadow">
        <feDropShadow
            dx="0"
            dy="3"
            stdDeviation="3"
            flood-opacity=".12"
        />
    </filter>
</defs>

<!-- FRONT BUMPER -->
<path
    class="vehicle-outline"
    d="M220 54 Q310 20 400 54 L390 92 Q310 76 230 92 Z"
/>

<!-- BONNET -->
<path
    class="vehicle-outline"
    d="M230 102 Q310 80 390 102 L410 205 Q310 180 210 205 Z"
/>

<!-- WINDSCREEN -->
<path
    class="vehicle-glass"
    d="M220 218 Q310 192 400 218 L375 285 Q310 270 245 285 Z"
/>

<!-- ROOF -->
<path
    class="vehicle-outline"
    d="M247 296 Q310 280 373 296 L385 465 Q310 480 235 465 Z"
/>

<!-- REAR GLASS -->
<path
    class="vehicle-glass"
    d="M245 478 Q310 493 375 478 L393 548 Q310 568 227 548 Z"
/>

<!-- BOOT -->
<path
    class="vehicle-outline"
    d="M225 560 Q310 580 395 560 L405 630 Q310 646 215 630 Z"
/>

<!-- REAR BUMPER -->
<path
    class="vehicle-outline"
    d="M205 645 Q310 670 415 645 L405 695 Q310 715 215 695 Z"
/>

<!-- LEFT FRONT FENDER -->
<path
    class="vehicle-outline"
    d="M145 125 Q185 95 220 110 L205 205 L155 232 Q135 190 145 125 Z"
/>

<!-- RIGHT FRONT FENDER -->
<path
    class="vehicle-outline"
    d="M475 125 Q435 95 400 110 L415 205 L465 232 Q485 190 475 125 Z"
/>

<!-- LEFT FRONT DOOR -->
<path
    class="vehicle-outline"
    d="M153 245 L215 220 L225 360 L150 370 Z"
/>

<!-- RIGHT FRONT DOOR -->
<path
    class="vehicle-outline"
    d="M467 245 L405 220 L395 360 L470 370 Z"
/>

<!-- LEFT REAR DOOR -->
<path
    class="vehicle-outline"
    d="M150 382 L227 372 L232 475 L158 488 Z"
/>

<!-- RIGHT REAR DOOR -->
<path
    class="vehicle-outline"
    d="M470 382 L393 372 L388 475 L462 488 Z"
/>

<!-- LEFT REAR QUARTER -->
<path
    class="vehicle-outline"
    d="M160 500 L228 487 L215 555 Q180 570 145 538 Z"
/>

<!-- RIGHT REAR QUARTER -->
<path
    class="vehicle-outline"
    d="M460 500 L392 487 L405 555 Q440 570 475 538 Z"
/>

<!-- WHEELS -->
<circle class="vehicle-wheel" cx="118" cy="175" r="40"/>
<circle class="vehicle-wheel" cx="502" cy="175" r="40"/>
<circle class="vehicle-wheel" cx="118" cy="525" r="40"/>
<circle class="vehicle-wheel" cx="502" cy="525" r="40"/>

@php
$markerPositions = [
    'front_bumper' => [310,70],
    'bonnet' => [310,145],
    'front_left_fender' => [180,160],
    'front_right_fender' => [440,160],
    'left_front_door' => [185,295],
    'right_front_door' => [435,295],
    'left_rear_door' => [185,425],
    'right_rear_door' => [435,425],
    'roof' => [310,380],
    'rear_left_quarter' => [180,520],
    'rear_right_quarter' => [440,520],
    'boot' => [310,600],
    'rear_bumper' => [310,675],
];
@endphp

@foreach($report->body_map as $panel => $detail)

@php
$coords = $markerPositions[$panel] ?? null;
$code = $detail['code'] ?? '';
$status = $detail['status'] ?? 'original';

$photos = ($report->body_evidence ?? [])[$panel] ?? [];

if (empty($photos)) {

    $panelToExteriorItem = [
        'front_bumper' => 'Front bumper',
        'rear_bumper' => 'Rear bumper',
        'bonnet' => 'Bonnet',
        'roof' => 'Roof',
        'boot' => 'Boot / trunk',
        'front_left_fender' => 'Front left fender',
        'front_right_fender' => 'Front right fender',
        'rear_left_quarter' => 'Rear left quarter panel',
        'rear_right_quarter' => 'Rear right quarter panel',
        'left_front_door' => 'Left doors',
        'left_rear_door' => 'Left doors',
        'right_front_door' => 'Right doors',
        'right_rear_door' => 'Right doors',
    ];

    $target = $panelToExteriorItem[$panel] ?? null;

    if ($target) {
        foreach (($report->checklist ?? []) as $sec) {
            if (($sec['section'] ?? '') !== 'Exterior & Body') {
                continue;
            }

            foreach (($sec['items'] ?? []) as $index => $itm) {
                if (($itm['name'] ?? '') !== $target) {
                    continue;
                }

                $photos =
                    $itm['images']
                    ?? (
                        ($report->item_evidence ?? [])
                        ['exterior_body:' . $index]
                        ?? []
                    );

                break 2;
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| FALLBACK: use Exterior & Body item evidence
|--------------------------------------------------------------------------
| If inspector uploaded evidence on the normal inspection row instead of
| the body-map upload control, use that same photo in the interactive car.
*/
if (empty($photos)) {

    $panelToItem = [
        'front_bumper' => 'Front bumper',
        'rear_bumper' => 'Rear bumper',
        'bonnet' => 'Bonnet',
        'roof' => 'Roof',
        'front_left_fender' => 'Front left fender',
        'front_right_fender' => 'Front right fender',
        'rear_left_quarter' => 'Rear left quarter panel',
        'rear_right_quarter' => 'Rear right quarter panel',

        'left_front_door' => 'Left doors',
        'left_rear_door' => 'Left doors',

        'right_front_door' => 'Right doors',
        'right_rear_door' => 'Right doors',

        'boot' => 'Boot / trunk',
    ];

    $targetItemName = $panelToItem[$panel] ?? null;

    if ($targetItemName) {

        foreach (($report->checklist ?? []) as $checkSection) {

            if (($checkSection['section'] ?? '') !== 'Exterior & Body') {
                continue;
            }

            foreach (($checkSection['items'] ?? []) as $checkItemIndex => $checkItem) {

                if (($checkItem['name'] ?? '') !== $targetItemName) {
                    continue;
                }

                /*
                 * First try images embedded directly inside checklist item.
                 */
                $photos = $checkItem['images'] ?? [];

                /*
                 * Then fallback to raw item_evidence JSON.
                 */
                if (empty($photos)) {
                    $evidenceKey =
                        'exterior_body:' . $checkItemIndex;

                    $photos =
                        ($report->item_evidence ?? [])[$evidenceKey] ?? [];
                }

                break 2;
            }
        }
    }
}
@endphp

@if($coords && ($code || $status !== 'original'))

<g
    class="defect-marker"
    tabindex="0"
    data-title="{{ ucwords(str_replace('_',' ',$panel)) }}"
    data-code="{{ $code }}"
    data-status="{{ ucwords(str_replace('_',' ',$status)) }}"
    data-note="{{ $detail['note'] ?? '' }}"
    data-images='@json(array_values(array_map(
        fn($photo) => caReportImageUrl($photo),
        $photos
    )))'
    transform="translate({{ $coords[0] }},{{ $coords[1] }})"
>
    <circle
        r="17"
        class="defect-dot defect-{{ $status }}"
    />

    <text
        text-anchor="middle"
        dominant-baseline="central"
        class="defect-code"
    >
        {{ $code ?: '●' }}
    </text>
</g>

@endif

@endforeach

</svg>

<div
    id="exterior-hover-card"
    class="exterior-hover-card"
>
    <img
        id="exterior-hover-image"
        src=""
        alt=""
    >

    <div
        id="exterior-hover-empty"
        style="display:none"
    >
        No evidence photo
    </div>

    <strong id="exterior-hover-title"></strong>
    <span id="exterior-hover-defect"></span>
    <small>Click marker to enlarge</small>
</div>

</div>

<div class="carsure-legend">

<h3>Legend</h3>

<div class="legend-grid">
    <span><b>A1:</b> Small Scratch</span>
    <span><b>P:</b> Paint Marked</span>

    <span><b>U1:</b> Small Dent</span>
    <span><b>A3:</b> Big Scratch</span>

    <span><b>A2:</b> Scratch</span>
    <span><b>U2:</b> Dent</span>

    <span><b>B1:</b> Small Dent + Scratch</span>
    <span><b>U3:</b> Big Dent</span>

    <span><b>B2:</b> Dent + Scratch</span>
    <span><b>B3:</b> Big Dent + Scratch</span>

    <span><b>H:</b> Paint Faded</span>
    <span><b>C1:</b> Corrosion</span>

    <span><b>XX:</b> Replaced Panel</span>
    <span><b>●:</b> Minor Scratch / Dent</span>
</div>

</div>

</div>



</div>

<div id="body-panel-modal" class="report-modal">
<div class="report-modal-card">

<div style="display:flex;justify-content:space-between;gap:15px">
<div>
<h2 id="body-modal-title" style="margin:0"></h2>
<div id="body-modal-status" style="margin-top:5px;font-weight:700"></div>
</div>

<button
    type="button"
    id="body-modal-close"
    style="
        border:0;
        background:#eee;
        width:38px;
        height:38px;
        border-radius:50%;
        cursor:pointer;
    "
>×</button>
</div>

<p id="body-modal-note" style="color:#666"></p>

<div id="body-modal-images" class="issue-photo-grid"></div>

</div>
</div>

@endif



<div class="card">

<h2>Detailed Inspection</h2>

@foreach(($report->checklist ?? []) as $section)

<h3 style="margin-top:24px;margin-bottom:10px">
    {{ $section['section'] ?? 'Inspection' }}
</h3>

<table class="inspection-table">

<thead>
<tr>
    <th>Inspection Point</th>
    <th>Result</th>
    <th>Evidence</th>
</tr>
</thead>

<tbody>

@foreach(($section['items'] ?? []) as $item)

@php
$status = strtolower($item['status'] ?? 'pass');

$currentSectionKey = match($section['section'] ?? '') {
    'Engine & Transmission' => 'engine_transmission_clutch',
    'Brakes' => 'brakes',
    'Suspension & Steering' => 'suspension_steering',
    'Exterior & Body' => 'exterior_body',
    'Interior' => 'interior',
    'AC & Heater' => 'ac_heater',
    'Electrical & Electronics' => 'electrical_electronics',
    'Tyres & Wheels' => 'tyres',
    'Road Test' => 'road_test',
    'Engine Compartment' => 'engine_compartment',
    'Underbody & Chassis' => 'underbody_chassis',
    'OBD & Warning Lights' => 'obd_warning_lights',
    default => strtolower(
        preg_replace(
            '/[^a-zA-Z0-9]+/',
            '_',
            trim($section['section'] ?? '')
        )
    ),
};

$itemEvidenceKey =
    $currentSectionKey . ':' . $loop->index;

$itemImages =
    $item['images']
    ?? (($report->item_evidence ?? [])[$itemEvidenceKey] ?? []);

$resultClass = match($status) {
    'pass' => 'result-pass',
    'warning' => 'result-warning',
    'fail' => 'result-fail',
    default => '',
};
@endphp

<tr>

<td class="inspection-item-cell">
    <strong>{{ $item['name'] ?? '-' }}</strong>

    @if(!empty($item['note']))
        <div style="margin-top:4px;color:#666;font-size:13px">
            {{ $item['note'] }}
        </div>
    @endif
</td>

<td class="inspection-result-cell {{ $resultClass }}">
    {{ strtoupper($status) }}
</td>

<td class="inspection-action-cell">

    @if(!empty($itemImages))

        <button
            type="button"
            class="view-evidence-btn"
            data-title="{{ $item['name'] ?? 'Inspection Evidence' }}"
            data-images='@json($itemImages)'
        >
            🖼 View Image
        </button>

    @else
        <span style="color:#9ca3af;font-size:12px">
            No image
        </span>
    @endif

</td>

</tr>

@endforeach

</tbody>
</table>

@endforeach

</div>


<div id="item-evidence-modal" class="evidence-modal">

<div class="evidence-modal-card">

<div
    style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
    "
>

<h2
    id="item-evidence-modal-title"
    style="margin:0"
>
    Inspection Evidence
</h2>

<button
    type="button"
    id="close-item-evidence-modal"
    style="
        width:38px;
        height:38px;
        border-radius:50%;
        border:0;
        background:#eee;
        cursor:pointer;
        font-size:22px;
    "
>
    ×
</button>

</div>

<div
    id="item-evidence-gallery"
    class="evidence-gallery"
></div>

</div>

</div>

<div class="card">

<h2>Inspector Notes</h2>

<p>
{{ $report->inspector_notes ?: 'No additional notes.' }}
</p>

<div style="margin-top:12px">
<strong>
Inspector:
</strong>
{{ $report->inspector_name ?: '-' }}
</div>

<div class="actions">

<a
    class="btn"
    href="{{ route(
    'car-inspection-reports.pdf',
    $report->verification_token
) }}" target="_blank" rel="noopener"
    target="_blank"
>
Save Report / PDF
</a>

<button
    class="btn"
    onclick="window.print()"
>
Print Report
</button>

</div>

</div>


<div class="card">

<div style="display:grid;grid-template-columns:auto 1fr;gap:22px;align-items:center">

<div
    id="inspection-report-qr"
    style="
        width:174px;
        min-height:174px;
        background:white;
        padding:12px;
        border:1px solid #eee;
        border-radius:14px;
        display:flex;
        align-items:center;
        justify-content:center;
    "
></div>

<div>
<h2 style="margin-top:0">Verified CA HUBB Report</h2>

<p>
Scan this QR code to open the live inspection report and verify authenticity.
</p>

<div style="font-size:12px;color:#666;word-break:break-all">
{{ route('car-inspection-reports.public', $report->verification_token) }}
</div>
</div>

</div>

</div>


<div class="card">

<strong>Verification</strong>

<p>
This report can be verified using this live CA HUBB report link.
Screenshots or downloaded copies may become outdated.
</p>

<small>
Token:
{{ $report->verification_token }}
</small>

</div>

</div>


<script src="{{ asset('vendor/qrcodejs/qrcode.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const qrBox = document.getElementById('inspection-report-qr');

    if (qrBox && typeof QRCode !== 'undefined') {
        new QRCode(qrBox, {
            text: @json(route(
                'car-inspection-reports.public',
                $report->verification_token
            )),
            width: 150,
            height: 150,
            correctLevel: QRCode.CorrectLevel.H
        });
    } else if (qrBox) {
        qrBox.innerHTML =
            '<div style="font-size:12px;text-align:center;color:#555">' +
            'Verification link available below' +
            '</div>';
    }
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal =
        document.getElementById('body-panel-modal');

    const title =
        document.getElementById('body-modal-title');

    const status =
        document.getElementById('body-modal-status');

    const note =
        document.getElementById('body-modal-note');

    const images =
        document.getElementById('body-modal-images');

    document.querySelectorAll('.car-panel').forEach(panel => {

        panel.addEventListener('click', function () {

            if (!modal) return;

            title.textContent =
                panel.dataset.title || '';

            status.textContent =
                'Condition: ' +
                (panel.dataset.status || '');

            note.textContent =
                panel.dataset.note ||
                'No additional inspector note.';

            images.innerHTML = '';

            let list = [];

            try {
                list = JSON.parse(
                    panel.dataset.images || '[]'
                );
            } catch (_) {}

            if (!list.length) {
                images.innerHTML =
                    '<span style="color:#777">No evidence photo attached for this panel.</span>';
            }

            list.forEach(url => {

                const link =
                    document.createElement('a');

                link.href = url;
                link.target = '_blank';
                link.className =
                    'inspection-watermark';

                const img =
                    document.createElement('img');

                img.src = url;
                img.style.width = '145px';
                img.style.height = '105px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '10px';

                link.appendChild(img);
                images.appendChild(link);
            });

            modal.classList.add('open');
        });
    });

    document.getElementById(
        'body-modal-close'
    )?.addEventListener('click', function () {
        modal?.classList.remove('open');
    });

    modal?.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.classList.remove('open');
        }
    });
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const hoverCard =
        document.getElementById('exterior-hover-card');

    const hoverImage =
        document.getElementById('exterior-hover-image');

    const hoverEmpty =
        document.getElementById('exterior-hover-empty');

    const hoverTitle =
        document.getElementById('exterior-hover-title');

    const hoverDefect =
        document.getElementById('exterior-hover-defect');

    const modal =
        document.getElementById('body-panel-modal');

    const modalTitle =
        document.getElementById('body-modal-title');

    const modalStatus =
        document.getElementById('body-modal-status');

    const modalNote =
        document.getElementById('body-modal-note');

    const modalImages =
        document.getElementById('body-modal-images');

    function markerData(marker) {
        let images = [];

        try {
            images = JSON.parse(
                marker.dataset.images || '[]'
            );
        } catch (_) {}

        return {
            title: marker.dataset.title || '',
            code: marker.dataset.code || '',
            status: marker.dataset.status || '',
            note: marker.dataset.note || '',
            images: images
        };
    }

    function previewMarker(marker) {
        const data = markerData(marker);

        hoverTitle.textContent =
            data.title;

        hoverDefect.textContent =
            [
                data.code,
                data.status
            ].filter(Boolean).join(' - ');

        if (data.images.length) {
            hoverImage.src =
                data.images[0];

            hoverImage.style.display =
                'block';

            hoverEmpty.style.display =
                'none';
        } else {
            hoverImage.style.display =
                'none';

            hoverEmpty.style.display =
                'flex';
        }
    }

    function openMarker(marker) {
        const data = markerData(marker);

        if (!modal) return;

        modalTitle.textContent =
            data.title;

        modalStatus.textContent =
            [
                data.code,
                data.status
            ].filter(Boolean).join(' - ');

        modalNote.textContent =
            data.note ||
            'No additional inspector note.';

        modalImages.innerHTML = '';

        if (!data.images.length) {
            modalImages.innerHTML =
                '<span style="color:#777">No evidence photo attached.</span>';
        }

        data.images.forEach(url => {
            const link =
                document.createElement('a');

            link.href = url;
            link.target = '_blank';
            link.className =
                'inspection-watermark';

            const img =
                document.createElement('img');

            img.src = url;
            img.style.width = '175px';
            img.style.height = '125px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '10px';

            link.appendChild(img);
            modalImages.appendChild(link);
        });

        modal.classList.add('open');
    }

    document.querySelectorAll(
        '.defect-marker'
    ).forEach(marker => {

        marker.addEventListener(
            'mouseenter',
            () => previewMarker(marker)
        );

        marker.addEventListener(
            'focus',
            () => previewMarker(marker)
        );

        marker.addEventListener(
            'click',
            () => openMarker(marker)
        );

        marker.addEventListener(
            'keydown',
            event => {
                if (
                    event.key === 'Enter' ||
                    event.key === ' '
                ) {
                    event.preventDefault();
                    openMarker(marker);
                }
            }
        );
    });

    const firstMarker =
        document.querySelector('.defect-marker');

    if (firstMarker) {
        previewMarker(firstMarker);
    }

});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal =
        document.getElementById('item-evidence-modal');

    const title =
        document.getElementById('item-evidence-modal-title');

    const gallery =
        document.getElementById('item-evidence-gallery');

    document.querySelectorAll(
        '.view-evidence-btn'
    ).forEach(button => {

        button.addEventListener('click', function () {

            let images = [];

            try {
                images = JSON.parse(
                    button.dataset.images || '[]'
                );
            } catch (_) {}

            title.textContent =
                button.dataset.title ||
                'Inspection Evidence';

            gallery.innerHTML = '';

            images.forEach(url => {

                const link =
                    document.createElement('a');

                link.href = url;
                link.target = '_blank';
                link.className =
                    'inspection-watermark';

                const img =
                    document.createElement('img');

                img.src = url;
                img.alt = 'Inspection evidence';

                link.appendChild(img);
                gallery.appendChild(link);
            });

            modal.classList.add('open');
        });
    });

    document.getElementById(
        'close-item-evidence-modal'
    )?.addEventListener('click', function () {
        modal?.classList.remove('open');
    });

    modal?.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.classList.remove('open');
        }
    });
});
</script>


<script id="ca-final-report-js">
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       A) MOVE SAVE + PRINT BUTTONS TO TOP HERO
       ===================================================== */

    const allElements =
        Array.from(document.querySelectorAll('a,button'));

    const saveButton =
        allElements.find(el =>
            (el.textContent || '')
                .trim()
                .toLowerCase()
                .includes('save report')
        );

    const printButton =
        allElements.find(el =>
            (el.textContent || '')
                .trim()
                .toLowerCase()
                .includes('print report')
        );

    const hero =
        document.querySelector(
            '.report-hero,' +
            '.vehicle-report-hero,' +
            '.hero-card,' +
            '.inspection-hero'
        );

    if (hero && (saveButton || printButton)) {

        let actionBox =
            hero.querySelector('.report-top-actions');

        if (!actionBox) {
            actionBox = document.createElement('div');
            actionBox.className = 'report-top-actions';
            hero.appendChild(actionBox);
        }

        if (saveButton) {
            saveButton.classList.add('report-save-btn');
            actionBox.appendChild(saveButton);
        }

        if (printButton) {
            printButton.classList.add('report-print-btn');
            actionBox.appendChild(printButton);
        }
    }


    /* =====================================================
       B) BUILD VIEW FAULTS / MINOR SCRATCHES CONTROL BAR
       ===================================================== */

    const tables =
        Array.from(
            document.querySelectorAll('.inspection-table')
        );

    if (tables.length) {

        const firstTable = tables[0];

        const bar = document.createElement('div');
        bar.className = 'report-filter-bar';

        bar.innerHTML = `
            <div class="report-filter-title">
                Detailed Inspection Filters
            </div>

            <div class="report-filter-controls">

                <div class="ca-toggle-row">
                    <span>View Faults Only</span>
                    <span
                        class="ca-switch"
                        id="ca-faults-toggle"
                        role="switch"
                        aria-checked="false"
                    ></span>
                </div>

                <div class="ca-toggle-row">
                    <span>Show Minor Scratches / Dents</span>
                    <span
                        class="ca-switch active"
                        id="ca-minor-toggle"
                        role="switch"
                        aria-checked="true"
                    ></span>
                </div>

            </div>
        `;

        firstTable
            .closest('section, .card, div')
            ?.parentNode
            ?.insertBefore(
                bar,
                firstTable.closest('section, .card, div')
            );

        if (!bar.parentNode) {
            firstTable.parentNode.insertBefore(
                bar,
                firstTable
            );
        }
    }


    /* =====================================================
       C) VIEW FAULTS ONLY
       PASS / OK / ORIGINAL will be hidden
       ===================================================== */

    const faultToggle =
        document.getElementById('ca-faults-toggle');

    function updateFaultFilter() {

        if (!faultToggle) return;

        const enabled =
            faultToggle.classList.contains('active');

        document
            .querySelectorAll(
                '.inspection-table tbody tr'
            )
            .forEach(row => {

                const cells =
                    row.querySelectorAll('td');

                if (cells.length < 2) return;

                const result =
                    (cells[1].textContent || '')
                    .trim()
                    .toUpperCase();

                const healthy =
                    result === 'PASS' ||
                    result === 'OK' ||
                    result === 'ORIGINAL' ||
                    result === 'GOOD';

                row.classList.toggle(
                    'ca-fault-hidden',
                    enabled && healthy
                );
            });

        document
            .querySelectorAll('.ca-inspection-section')
            .forEach(section => {

                if (!enabled) {
                    section.style.display = '';
                    return;
                }

                const visibleRows =
                    Array.from(
                        section.querySelectorAll(
                            '.inspection-table tbody tr'
                        )
                    )
                    .some(row =>
                        !row.classList.contains(
                            'ca-fault-hidden'
                        )
                    );

                section.style.display =
                    visibleRows ? '' : 'none';
            });
    }

    faultToggle?.addEventListener(
        'click',
        function () {
            this.classList.toggle('active');

            this.setAttribute(
                'aria-checked',
                this.classList.contains('active')
                    ? 'true'
                    : 'false'
            );

            updateFaultFilter();
        }
    );


    /* =====================================================
       D) MINOR SCRATCH / DENT TOGGLE
       codes A1, U1, B1 treated as minor
       ===================================================== */

    const minorToggle =
        document.getElementById('ca-minor-toggle');

    function updateMinorMarkers() {

        if (!minorToggle) return;

        const show =
            minorToggle.classList.contains('active');

        document
            .querySelectorAll(
                '.defect-marker,[data-code]'
            )
            .forEach(marker => {

                const code =
                    (
                        marker.dataset.code ||
                        marker.getAttribute('data-code') ||
                        marker.textContent ||
                        ''
                    )
                    .trim()
                    .toUpperCase();

                const isMinor =
                    code === 'A1' ||
                    code === 'U1' ||
                    code === 'B1';

                if (isMinor) {
                    marker.classList.toggle(
                        'ca-minor-hidden',
                        !show
                    );
                }
            });
    }

    minorToggle?.addEventListener(
        'click',
        function () {

            this.classList.toggle('active');

            this.setAttribute(
                'aria-checked',
                this.classList.contains('active')
                    ? 'true'
                    : 'false'
            );

            updateMinorMarkers();
        }
    );


    /* =====================================================
       E) COLLAPSIBLE INSPECTION SECTIONS
       ===================================================== */

    const scoreMap = {};

    document
        .querySelectorAll(
            '.condition-row,.score-row,.category-score-row'
        )
        .forEach(row => {

            const text =
                (row.textContent || '').trim();

            const match =
                text.match(
                    /(.+?)\s+(\d{1,3})%/
                );

            if (match) {
                scoreMap[
                    match[1]
                        .trim()
                        .toLowerCase()
                ] = match[2] + '%';
            }
        });

    tables.forEach(table => {

        if (
            table.closest('.ca-inspection-section')
        ) {
            return;
        }

        let title =
            table.previousElementSibling;

        if (
            !title ||
            !/H2|H3|H4|DIV/.test(
                title.tagName
            )
        ) {
            return;
        }

        const titleText =
            (title.textContent || '')
                .trim();

        if (!titleText) return;

        const wrapper =
            document.createElement('div');

        wrapper.className =
            'ca-inspection-section';

        table.parentNode.insertBefore(
            wrapper,
            title
        );

        const header =
            document.createElement('div');

        header.className =
            'ca-section-header';

        const normalized =
            titleText
                .toLowerCase()
                .replace(/&/g, '')
                .replace(/\//g, ' ')
                .replace(/\s+/g, ' ')
                .trim();

        let sectionScore = '';

        Object.keys(scoreMap)
            .some(key => {

                const normalizedKey =
                    key
                        .replace(/&/g, '')
                        .replace(/\//g, ' ')
                        .replace(/\s+/g, ' ')
                        .trim();

                if (
                    normalizedKey.includes(normalized) ||
                    normalized.includes(normalizedKey)
                ) {
                    sectionScore =
                        scoreMap[key];
                    return true;
                }

                return false;
            });

        header.innerHTML = `
            <div class="ca-section-name">
                ${titleText}
            </div>

            <div class="ca-section-meta">
                <span class="ca-section-score">
                    ${sectionScore}
                </span>
                <span class="ca-section-arrow">
                    −
                </span>
            </div>
        `;

        const body =
            document.createElement('div');

        body.className =
            'ca-section-body';

        wrapper.appendChild(header);
        wrapper.appendChild(body);

        body.appendChild(table);

        title.remove();

        header.addEventListener(
            'click',
            function () {

                wrapper.classList.toggle(
                    'collapsed'
                );

                const arrow =
                    header.querySelector(
                        '.ca-section-arrow'
                    );

                arrow.textContent =
                    wrapper.classList.contains(
                        'collapsed'
                    )
                    ? '+'
                    : '−';
            }
        );
    });

});
</script>


<script id="ca-report-top-toolbar-v2-js">
document.addEventListener('DOMContentLoaded', function () {

    /*
    =========================================================
    Find original Save + Print buttons
    =========================================================
    */
    const controls =
        Array.from(
            document.querySelectorAll('a,button')
        );

    const saveBtn =
        controls.find(el => {
            const t =
                (el.textContent || '')
                .trim()
                .toLowerCase();

            return (
                t.includes('save report') ||
                t.includes('save as pdf')
            );
        });

    const printBtn =
        controls.find(el => {
            const t =
                (el.textContent || '')
                .trim()
                .toLowerCase();

            return t === 'print report';
        });


    /*
    =========================================================
    Find main report container / hero
    =========================================================
    */
    const hero =
        document.querySelector(
            '.report-hero,' +
            '.vehicle-report-hero,' +
            '.hero-card,' +
            '.inspection-hero'
        )
        ||
        Array.from(
            document.querySelectorAll('div')
        ).find(el => {
            const text =
                (el.textContent || '');

            return (
                text.includes(
                    'CA HUBB VERIFIED INSPECTION'
                ) &&
                text.includes('Report #')
            );
        });


    if (!hero) {
        console.warn(
            'CA report hero not found'
        );
        return;
    }


    /*
    =========================================================
    Create top toolbar ABOVE hero
    =========================================================
    */
    let toolbar =
        document.querySelector(
            '.ca-report-top-toolbar'
        );

    if (!toolbar) {

        toolbar =
            document.createElement('div');

        toolbar.className =
            'ca-report-top-toolbar';

        hero.parentNode.insertBefore(
            toolbar,
            hero
        );
    }


    /*
    =========================================================
    MOVE the real buttons
    (same href / same onclick / same functionality)
    =========================================================
    */
    if (saveBtn) {

        saveBtn.classList.remove(
            'report-save-btn'
        );

        saveBtn.classList.add(
            'ca-save-top'
        );

        saveBtn.innerHTML =
            '⬇ Save Report / PDF';

        toolbar.appendChild(saveBtn);
    }


    if (printBtn) {

        printBtn.classList.remove(
            'report-print-btn'
        );

        printBtn.classList.add(
            'ca-print-top'
        );

        printBtn.innerHTML =
            '🖨 Print Report';

        toolbar.appendChild(printBtn);
    }


    /*
    =========================================================
    Remove empty Inspector Notes action wrapper if left behind
    =========================================================
    */
    document
        .querySelectorAll(
            '.report-top-actions'
        )
        .forEach(el => {

            if (
                !el.querySelector(
                    'a,button'
                )
            ) {
                el.remove();
            }
        });

});
</script>


<script id="ca-premium-report-v3-js">

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        ======================================================
        QR
        ======================================================
        */

        const qrTarget =
            document.getElementById(
                'ca-premium-qr-code'
            );

        if (
            qrTarget &&
            typeof QRCode !== 'undefined'
        ) {
            qrTarget.innerHTML = '';

            new QRCode(
                qrTarget,
                {
                    text: @json($publicReportUrl),
                    width:78,
                    height:78,
                    correctLevel:
                        QRCode.CorrectLevel.M
                }
            );
        }


        /*
        ======================================================
        HIDE OLD SAVE / PRINT BUTTONS
        ======================================================
        */

        Array.from(
            document.querySelectorAll(
                'a, button'
            )
        ).forEach(function (el) {

            if (
                el.closest(
                    '.ca-premium-actions'
                )
            ) {
                return;
            }

            const text =
                (el.textContent || '')
                .trim()
                .toLowerCase();

            if (
                text.includes(
                    'save report'
                )
                ||
                text ===
                    'print report'
            ) {

                /*
                 * Hide button itself, not entire notes card.
                 */
                el.classList.add(
                    'ca-premium-hide-old-actions'
                );
            }
        });

    }
);

</script>


<script id="ca-final-header-cleanup-js">

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /* =====================================================
           1. REMOVE / HIDE OLD DARK DUPLICATE HERO
        ===================================================== */

        const premiumShell =
            document.querySelector(
                '.ca-premium-report-shell'
            );

        Array.from(
            document.querySelectorAll(
                'div,section'
            )
        ).forEach(function (el) {

            if (
                el.closest(
                    '.ca-premium-report-shell'
                )
            ) {
                return;
            }

            const text =
                (el.textContent || '')
                .replace(/\s+/g, ' ')
                .trim();

            if (
                text.includes(
                    'CA HUBB VERIFIED INSPECTION'
                )
                &&
                text.includes('Report #')
                &&
                text.length < 500
            ) {

                /*
                 * Find the actual visual card, not a huge parent.
                 */
                let candidate = el;

                for (
                    let i = 0;
                    i < 4 && candidate;
                    i++
                ) {

                    const rect =
                        candidate.getBoundingClientRect();

                    if (
                        rect.width > 500 &&
                        rect.height > 120 &&
                        rect.height < 400
                    ) {
                        candidate.classList.add(
                            'ca-legacy-report-hero-hidden'
                        );
                        break;
                    }

                    candidate =
                        candidate.parentElement;
                }
            }
        });


        /* =====================================================
           2. BUILD FINAL SAVE + PRINT BAR
        ===================================================== */

        if (!premiumShell) {
            return;
        }

        /*
         * Remove earlier action bars completely.
         */
        document
            .querySelectorAll(
                '.ca-final-report-actions'
            )
            .forEach(el => el.remove());


        const actions =
            document.createElement('div');

        actions.className =
            'ca-final-report-actions';


        /*
         * Fresh Save/PDF link.
         * Does not depend on old button.
         */
        const save =
            document.createElement('a');

        save.href = @json(
            route(
                'car-inspection-reports.pdf',
                $report->verification_token
            )
        );
        save.target = '_blank';
        save.rel = 'noopener';
        save.target = '_blank';
        save.rel = 'noopener';

        save.className =
            'ca-final-save-btn';

        save.innerHTML =
            '⬇ Save Report / PDF';


        /*
         * Fresh Print button.
         */
        const print =
            document.createElement('button');

        print.type = 'button';

        print.className =
            'ca-final-print-btn';

        print.innerHTML =
            '🖨 Print Report';

        print.addEventListener(
            'click',
            function () {
                window.print();
            }
        );


        actions.appendChild(save);
        actions.appendChild(print);

        premiumShell.parentNode.insertBefore(
            actions,
            premiumShell
        );


        /* =====================================================
           3. HIDE OLD SAVE / PRINT CONTROLS ELSEWHERE
        ===================================================== */

        Array.from(
            document.querySelectorAll(
                'a,button'
            )
        ).forEach(function (el) {

            if (
                el.closest(
                    '.ca-final-report-actions'
                )
            ) {
                return;
            }

            const text =
                (el.textContent || '')
                .trim()
                .toLowerCase();

            if (
                text.includes(
                    'save report'
                )
                ||
                text === 'print report'
            ) {
                el.style.display =
                    'none';
            }
        });

    }
);

</script>


@if(!empty($pdfMode))
<script id="ca-pdf-auto-print">
window.addEventListener('load', function () {
    setTimeout(function () {
        window.print();
    }, 700);
});
</script>
@endif



@if(!empty($caAllEvidence))

<section class="ca-evidence-gallery-section">

    <div class="ca-evidence-gallery-header">
        <div>
            <h2>Inspection Evidence Gallery</h2>
            <p>
                Complete photographic evidence captured during
                this vehicle inspection.
            </p>
        </div>

        <span>
            {{ count($caAllEvidence) }}
            {{ count($caAllEvidence) === 1 ? 'Photo' : 'Photos' }}
        </span>
    </div>

    <div class="ca-evidence-gallery-grid">

        @foreach($caAllEvidence as $index => $evidence)

            <figure class="ca-evidence-gallery-card">

                <a
                    href="{{ function_exists('caReportImageUrl') ? caReportImageUrl($evidence['url']) : $evidence['url'] }}"
                    target="_blank"
                    rel="noopener"
                >
                    <img
                        src="{{ function_exists('caReportImageUrl') ? caReportImageUrl($evidence['url']) : $evidence['url'] }}"
                        alt="{{ $evidence['label'] ?? 'Inspection Evidence' }}"
                        loading="lazy"
                    >
                </a>

                <figcaption>
                    <strong>
                        Photo {{ $index + 1 }}
                    </strong>

                    <span>
                        {{ $evidence['label'] ?? 'Inspection Evidence' }}
                    </span>
                </figcaption>

            </figure>

        @endforeach

    </div>

</section>

@endif

<section class="ca-report-disclaimer" id="ca-report-disclaimer">

    <h3>Disclaimer</h3>

    <p>
        This CA HUBB vehicle inspection report reflects the condition
        of the vehicle observed at the date and time of inspection.
        Findings are based on the areas, systems and components that
        were accessible and reasonably inspectable during the service.
    </p>

    <p>
        The report is intended to assist the customer in understanding
        the vehicle's visible and testable condition. It is not a
        warranty, guarantee of future performance, mechanical life,
        ownership history, mileage authenticity, or freedom from
        hidden defects.
    </p>

    <p>
        Components or defects that are concealed, inaccessible,
        intermittent, recently repaired, electronically cleared,
        or not detectable through the inspection methods used may
        not appear in this report.
    </p>

    <p>
        Vehicle condition may change after inspection. Customers
        should use this report together with vehicle documents,
        ownership verification and any additional specialist checks
        they consider necessary before purchase.
    </p>

    <p>
        <strong>Report verification:</strong>
        Always use the QR code or live CA HUBB verification link
        to confirm that you are viewing the latest published version
        of this report.
    </p>

</section>


<script id="ca-live-report-actions-js">

document.addEventListener('DOMContentLoaded', function () {

    /*
    ========================================================
    CREATE LIVE REPORT ACTION BAR
    ========================================================
    */

    if (
        document.querySelector(
            '.ca-live-report-actions'
        )
    ) {
        return;
    }

    const actions =
        document.createElement('div');

    actions.className =
        'ca-live-report-actions';


    const save =
        document.createElement('a');

    save.href =
        @json(
            route(
                'car-inspection-reports.pdf',
                $report->verification_token
            )
        );

    save.target = '_blank';
    save.rel = 'noopener';
    save.className = 'ca-live-save';

    save.innerHTML =
        '⬇ Save Report / PDF';


    const print =
        document.createElement('button');

    print.type = 'button';
    print.className = 'ca-live-print';

    print.innerHTML =
        '🖨 Print Report';

    print.addEventListener(
        'click',
        function () {
            window.print();
        }
    );


    actions.appendChild(save);
    actions.appendChild(print);


    /*
    ========================================================
    PLACE BEFORE DETAILED INSPECTION
    ========================================================
    */

    let detailedSection = null;

    Array.from(
        document.querySelectorAll(
            'h1,h2,h3,h4,div'
        )
    ).some(function (el) {

        const text =
            (el.textContent || '')
            .replace(/\s+/g, ' ')
            .trim();

        if (text === 'Detailed Inspection') {
            detailedSection =
                el.closest(
                    'section,.card,div'
                ) || el;

            return true;
        }

        return false;
    });


    if (detailedSection) {

        detailedSection.parentNode.insertBefore(
            actions,
            detailedSection
        );

    } else {

        /*
         * fallback:
         * filter bar ke immediately baad
         */
        const filterBar =
            document.querySelector(
                '.report-filter-bar'
            );

        if (filterBar) {
            filterBar.parentNode.insertBefore(
                actions,
                filterBar.nextSibling
            );
        }
    }


    /*
    ========================================================
    HIDE OTHER DUPLICATE SAVE / PRINT BUTTONS
    ========================================================
    */

    Array.from(
        document.querySelectorAll(
            'a,button'
        )
    ).forEach(function (el) {

        if (
            el.closest(
                '.ca-live-report-actions'
            )
        ) {
            return;
        }

        const text =
            (el.textContent || '')
            .trim()
            .toLowerCase();

        if (
            text.includes('save report')
            ||
            text === 'print report'
        ) {
            el.style.display = 'none';
        }
    });

});

</script>


<script id="ca-actionbar-restore-top">
document.addEventListener('DOMContentLoaded', function () {

    const actions =
        document.querySelector('.ca-live-report-actions');

    const premium =
        document.querySelector('.ca-premium-report-shell');

    if (!actions || !premium) return;

    /*
     * Move existing Save/Print bar back to the very top,
     * immediately before premium report header.
     */
    premium.parentNode.insertBefore(
        actions,
        premium
    );

});
</script>


<script id="ca-remove-extra-print">
document.addEventListener('DOMContentLoaded', function () {

    const liveBar =
        document.querySelector('.ca-live-report-actions');

    const printButtons =
        Array.from(
            document.querySelectorAll('button,a')
        ).filter(el => {
            const text =
                (el.textContent || '')
                .trim()
                .toLowerCase();

            return text === 'print report';
        });

    printButtons.forEach(btn => {

        /*
         * Keep only the Print button inside
         * the main Save/Print action bar.
         */
        if (
            liveBar &&
            btn.closest('.ca-live-report-actions')
        ) {
            return;
        }

        btn.style.display = 'none';
    });

});
</script>


<script id="ca-final-disclaimer-print-cleanup-js">
document.addEventListener('DOMContentLoaded', function () {

    const mainBar =
        document.querySelector(
            '.ca-live-report-actions'
        );

    /*
    =========================================================
    KEEP ONLY ONE PRINT REPORT BUTTON
    =========================================================
    */

    const prints =
        Array.from(
            document.querySelectorAll(
                'a,button'
            )
        ).filter(function (el) {

            const text =
                (el.textContent || '')
                .trim()
                .toLowerCase();

            return text === 'print report';
        });


    prints.forEach(function (btn) {

        /*
         * Keep Print only if it belongs to our
         * Save Report / PDF + Print Report pair.
         */
        if (
            mainBar &&
            btn.closest('.ca-live-report-actions')
        ) {
            return;
        }

        btn.classList.add(
            'ca-extra-print-hidden'
        );

        btn.style.setProperty(
            'display',
            'none',
            'important'
        );

        /*
         * If old toolbar contains only this button,
         * hide its empty container too.
         */
        const parent =
            btn.parentElement;

        if (
            parent &&
            (
                parent.classList.contains(
                    'ca-final-report-actions'
                )
                ||
                parent.classList.contains(
                    'ca-report-top-toolbar'
                )
                ||
                parent.classList.contains(
                    'ca-premium-actions'
                )
            )
        ) {
            parent.style.setProperty(
                'display',
                'none',
                'important'
            );
        }
    });


    /*
    =========================================================
    DISCLAIMER ALIGN TO MAIN REPORT WIDTH
    =========================================================
    */

    const disclaimer =
        document.querySelector(
            '.ca-report-disclaimer'
        );

    const reference =
        document.querySelector(
            '.ca-premium-report-shell'
        );

    if (
        disclaimer &&
        reference
    ) {
        const rect =
            reference.getBoundingClientRect();

        disclaimer.style.maxWidth =
            rect.width + 'px';
    }

});
</script>


<script id="ca-report-images-only-fix">
(function () {

    function fixReportImageUrl(value) {

        if (!value) return value;

        try {

            const u = new URL(
                value,
                window.location.origin
            );

            const host =
                (u.hostname || '')
                .toLowerCase();

            /*
             * Any local-development address must use
             * the SAME host from which this report
             * is currently being viewed.
             */
            const localHost =
                host === '0.0.0.0' ||
                host === '127.0.0.1' ||
                host === 'localhost' ||
                host.startsWith('192.168.') ||
                host.startsWith('10.0.');

            if (localHost) {

                return (
                    window.location.origin +
                    u.pathname +
                    u.search +
                    u.hash
                );
            }

            return u.href;

        } catch (e) {

            if (
                typeof value === 'string' &&
                value.startsWith('/')
            ) {
                return (
                    window.location.origin +
                    value
                );
            }

            return value;
        }
    }


    function fixImage(img) {

        if (!img) return;

        const raw =
            img.getAttribute('src');

        if (!raw) return;

        const fixed =
            fixReportImageUrl(raw);

        if (
            fixed &&
            fixed !== raw
        ) {
            img.setAttribute(
                'src',
                fixed
            );
        }
    }


    function fixEvidenceData(el) {

        const raw =
            el.getAttribute('data-images');

        if (!raw) return;

        try {

            let list =
                JSON.parse(raw);

            if (!Array.isArray(list)) {
                return;
            }

            list = list.map(
                fixReportImageUrl
            );

            el.setAttribute(
                'data-images',
                JSON.stringify(list)
            );

        } catch (e) {}
    }


    function runImageFix(root) {

        root = root || document;

        /*
         * Existing report images.
         */
        if (
            root.nodeType === 1 &&
            root.matches &&
            root.matches('img')
        ) {
            fixImage(root);
        }

        if (root.querySelectorAll) {

            root
                .querySelectorAll('img')
                .forEach(fixImage);

            /*
             * Body map / item evidence arrays.
             */
            root
                .querySelectorAll('[data-images]')
                .forEach(fixEvidenceData);

            /*
             * Evidence links.
             */
            root
                .querySelectorAll('a[href]')
                .forEach(function (a) {

                    const raw =
                        a.getAttribute('href');

                    if (
                        !raw ||
                        !(
                            raw.includes('/storage/') ||
                            raw.includes('0.0.0.0') ||
                            raw.includes('127.0.0.1') ||
                            raw.includes('localhost') ||
                            raw.includes('192.168.')
                        )
                    ) {
                        return;
                    }

                    a.setAttribute(
                        'href',
                        fixReportImageUrl(raw)
                    );
                });
        }
    }


    document.addEventListener(
        'DOMContentLoaded',
        function () {

            /*
             * Fix all images already present.
             */
            runImageFix(document);


            /*
             * Some issue/body images are created by JS
             * after page load. Fix those too.
             */
            const observer =
                new MutationObserver(
                    function (mutations) {

                        mutations.forEach(
                            function (mutation) {

                                mutation
                                    .addedNodes
                                    .forEach(
                                        function (node) {

                                            if (
                                                node.nodeType === 1
                                            ) {
                                                runImageFix(node);
                                            }
                                        }
                                    );
                            }
                        );
                    }
                );

            observer.observe(
                document.body,
                {
                    childList: true,
                    subtree: true
                }
            );
        }
    );

})();
</script>

</body>
</html>
