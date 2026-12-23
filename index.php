<?php
require_once __DIR__ . '/shared/sso_guard.php';
$ssoUser = sso_require_page_access();
$portalBaseUrl = sso_portal_url();
$portalHomeUrl = $portalBaseUrl . '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interval by Claflin</title>
<link rel="icon" type="image/svg+xml" href="favicon.svg?v=3">
<link rel="icon" type="image/x-icon" href="favicon.ico?v=3">
<link rel="icon" type="image/png" sizes="32x32" href="favicon-32.png?v=3">
<link rel="apple-touch-icon" sizes="192x192" href="favicon-192.png?v=3">
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<style>
:root{
  /* UI Design System Tokens */
  --color-primary: #05294B;
  --color-primary-hover: #031f3b;
  --color-navy: #05294B;
  --color-accent: #009CDE;
  --color-accent-hover: #007bb0;
  --color-success: #00A99D;
  --color-warning: #FFC20E;
  --color-error: #c62828;
  --text-main: #333333;
  --text-secondary: #5a6268;
  --text-muted: #868e96;
  --text-on-primary: #ffffff;
  --bg-app: #f8f9fa;
  --bg-card: #ffffff;
  --bg-input-focus: #f0f8ff;
  --bg-active: #f0f7ff;
  --bg-input-disabled: #e9ecef;
  --border-light: #dae0e5;
  --border-focus: #009CDE;

  --radius-sm: 4px;
  --radius-md: 8px;
  --radius-lg: 10px;
  --radius-xl: 12px;

  --shadow-sm: 0 1px 3px rgba(0,0,0,.05);
  --shadow-md: 0 4px 6px rgba(0,0,0,.07);
  --shadow-lg: 0 10px 15px rgba(0,0,0,.1);

  --transition-fast: 150ms ease-in-out;
  --transition-normal: 250ms ease-in-out;

  /* Legacy Variable Mapping to ensure compatibility */
  --navy: var(--color-primary);
  --navy2: var(--color-primary-hover);
  --navy-light: var(--bg-active);
  --gold: var(--color-accent);
  --gold2: var(--color-accent-hover);
  --gold-light: var(--bg-active);
  --surface: var(--bg-card);
  --bg: var(--bg-app);
  --border: var(--border-light);
  --ink: var(--text-main);
  --ink2: var(--text-secondary);
  --red: var(--color-error);
  --green: var(--color-success);
  --green-light: rgba(0, 169, 157, 0.1);
  --override: #d32f2f;
  --override-bg: rgba(211, 47, 47, 0.1);
  --override-border: rgba(211, 47, 47, 0.25);
  --amber: var(--color-warning);
  --amber-light: rgba(255, 194, 14, 0.12);
  --radius: var(--radius-xl);
  --shadow: var(--shadow-md);
  --shadow-lg: var(--shadow-lg);
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family: 'Open Sans', 'Segoe UI', sans-serif;background:var(--bg);color:var(--ink);min-height:100vh}
/* LOGIN */
#loginPage{min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--color-navy);position:relative;overflow:hidden;padding:40px 16px}
#loginPage::before{content:'';position:absolute;inset:0;pointer-events:none;background-image:url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M19,20h2 M20,19v2' stroke='rgba(255,255,255,0.08)' stroke-width='1.5'/%3E%3C/svg%3E")}
.login-card{background:#ffffff;border-radius:var(--radius-xl);padding:56px 48px;width:100%;max-width:540px;box-shadow:var(--shadow-lg);position:relative;z-index:1;animation:fadeUp .5s ease;transition:max-width 0.3s ease, padding 0.3s ease}
.login-card.landing{max-width:640px;padding:72px 64px}
@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
.login-logos{display:flex;align-items:center;justify-content:center;gap:20px;margin-bottom:32px;padding-bottom:28px;border-bottom:1px solid var(--border)}
.logo-claflin{width:100px;height:100px;border-radius:10px;object-fit:contain}
.logo-fp{width:68px;height:68px;border-radius:50%;object-fit:cover}
.logo-divider{width:1px;height:60px;background:var(--border)}
.login-title{font-size:1.85rem;color:var(--navy);text-align:center;margin-bottom:8px}
.login-sub{text-align:center;color:var(--ink2);font-size:.95rem;margin-bottom:36px;font-weight:300}
.fg-login{margin-bottom:24px}
.fg-login label{display:block;font-size:.8rem;text-transform:uppercase;letter-spacing:.09em;color:var(--ink2);font-weight:600;margin-bottom:10px}
.fg-login input{width:100%;padding:13px 16px;border:1.5px solid var(--border);border-radius:8px;font-family: 'Open Sans', 'Segoe UI', sans-serif;font-size:1.05rem;color:var(--ink);transition:border-color .15s;background:var(--bg)}
.fg-login input:focus{outline:none;border-color:var(--border-focus);box-shadow:0 0 0 4px rgba(0,156,222,.2);background:var(--bg-input-focus)}
.login-err{color:var(--red);font-size:.9rem;margin-bottom:14px;text-align:center;display:none}
.btn-login{width:100%;padding:13px 20px;font-size:0.95rem;background:var(--navy);color:white;border:none;border-radius:var(--radius-md);font-family:'Open Sans', sans-serif;font-weight:600;cursor:pointer;letter-spacing:.02em;transition:background .15s, transform 0.1s ease}
.btn-login:hover{background:var(--navy2)}
.btn-login:active{transform:scale(0.98)}
.login-card.landing .btn-login{padding:16px 24px;font-size:1.05rem}
.login-hint{text-align:center;color:var(--ink2);font-size:.85rem;margin-top:18px}
/* APP */
#app{display:block}
/* HEADER */
header{background:var(--navy);padding:0 36px;display:flex;align-items:center;justify-content:space-between;height:72px;box-shadow:0 2px 12px rgba(0,0,0,.2);position:sticky;top:0;z-index:50}
.header-brand{display:flex;align-items:center;gap:14px}
.header-logo-wrap{width:64px;height:64px;border-radius:50%;background:white;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 0 0 2px rgba(255,255,255,0.25)}
.header-logo-claflin{width:50px;height:50px;object-fit:contain;display:block}
.header-logo-fp{width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.25)}
.header-divider{width:1px;height:34px;background:rgba(255,255,255,.2)}
.header-title{color:white;font-size:1.05rem;line-height:1.2}
.header-subtitle{color:rgba(255,255,255,.45);font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;font-weight:300}
.header-right{display:flex;align-items:center;gap:12px}
.user-badge{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);padding:7px 14px;border-radius:999px;color:white;font-size:.83rem}
.user-dot{width:8px;height:8px;background:#4cdc84;border-radius:50%}
.bell-btn{position:relative;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);color:white;width:38px;height:38px;border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1.1rem;transition:background .14s}
.bell-btn:hover{background:rgba(255,255,255,.22)}
.bell-count{position:absolute;top:-5px;right:-5px;background:var(--red);color:white;font-size:.6rem;font-weight:700;padding:2px 5px;border-radius:99px;min-width:16px;text-align:center;display:none}
/* BUTTONS */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:8px 16px;border-radius:var(--radius-md);border:none;font-family: 'Open Sans', 'Segoe UI', sans-serif;font-size:.82rem;font-weight:600;cursor:pointer;transition:var(--transition-fast);letter-spacing:.02em;line-height:1.2}
.btn-gold{background:var(--navy);color:white}.btn-gold:hover{background:var(--navy2)}
.btn-ghost{background:rgba(255,255,255,.12);color:white;border:1px solid rgba(255,255,255,.22)}.btn-ghost:hover{background:rgba(255,255,255,.2)}
.btn-outline{background:transparent;color:var(--navy);border:1.5px solid var(--border)}.btn-outline:hover{background:var(--navy-light)}
.btn-danger{background:#c62828;color:white}.btn-danger:hover{background:#a31515}
.btn-sm{padding:6px 12px;font-size:.78rem}
.btn-navy{background:var(--navy);color:white}.btn-navy:hover{background:var(--navy2)}
.btn-green{background:var(--green);color:white}.btn-green:hover{background:#155f3a}
/* LAYOUT */
.main-layout{display:flex;min-height:calc(100vh - 72px)}
.content{flex:1;padding:28px 32px 60px;overflow-x:hidden}
/* MONTH TABS */
.month-nav{display:flex;gap:3px;flex-wrap:wrap;margin-bottom:24px;border-bottom:2px solid var(--border)}
.month-tab{padding:9px 14px;border:none;background:none;font-family: 'Open Sans', 'Segoe UI', sans-serif;font-size:.84rem;font-weight:500;color:var(--ink2);cursor:pointer;border-radius:7px 7px 0 0;transition:var(--transition-fast);margin-bottom:-2px;border-bottom:2px solid transparent}
.month-tab:hover{background:var(--navy-light);color:var(--navy)}
.month-tab.active{background:var(--navy);color:#ffffff;border-bottom:2px solid var(--navy);font-weight:700}
/* STATS */
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:22px}
.stat-card{background:white;border-radius:var(--radius);padding:18px 22px;box-shadow:var(--shadow);border:1px solid var(--border)}
.stat-label{font-size:.69rem;text-transform:uppercase;letter-spacing:.1em;color:var(--ink2);font-weight:600;margin-bottom:6px;display:flex;align-items:center;justify-content:space-between}
.stat-value{font-size:2.1rem;color:var(--ink);line-height:1}
.stat-value.warn{color:var(--red)}.stat-value.ok{color:var(--green)}
.progress-bar{height:4px;background:var(--border);border-radius:99px;overflow:hidden;margin-top:10px}
.progress-fill{height:100%;background:var(--navy2);border-radius:99px;transition:width .4s}
.progress-fill.warn{background:var(--red)}
.allotment-edit{display:flex;align-items:center;gap:6px;margin-top:6px}
.allotment-input{width:60px;padding:3px 7px;border:1.5px solid var(--border);border-radius:5px;font-size:1rem;color:var(--navy);text-align:center}
.allotment-input:focus{outline:none;border-color:var(--navy)}
.edit-allotment-btn{background:none;border:none;cursor:pointer;color:var(--ink2);font-size:.75rem;padding:2px 6px;border-radius:4px;transition:background .12s}
.edit-allotment-btn:hover{background:var(--navy-light);color:var(--navy)}
/* SECTION CARD */
.section-card{background:white;border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);margin-bottom:20px;overflow:hidden}
.section-header{padding:16px 22px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);background:#f8f9fb}
.section-title{font-size:1.05rem;color:var(--navy)}
/* TABLE */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.83rem}
thead th{background:#f2f5f9;padding:10px 13px;text-align:left;font-size:.68rem;text-transform:uppercase;letter-spacing:.08em;color:var(--ink2);font-weight:700;border-bottom:1px solid var(--border);white-space:nowrap}
tbody tr{border-bottom:1px solid var(--border);transition:background .1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:var(--navy-light)}
tbody td{padding:10px 13px;vertical-align:middle}
.td-project{font-weight:600;white-space:nowrap;color:var(--navy)}
.td-notes{color:var(--ink2);max-width:220px;font-size:.8rem;line-height:1.4}
.td-hours{font-size:1.05rem;color:var(--navy);text-align:center}
.td-rem{text-align:center;font-weight:500}
.td-center{text-align:center}
.override-cell{background:var(--override-bg)!important;border:1px solid var(--override-border);border-radius:5px;padding:4px 8px;color:var(--override);font-weight:700;display:inline-block;font-size:.85rem}
.override-indicator{font-size:.65rem;color:var(--override);font-weight:700;text-transform:uppercase;letter-spacing:.06em;display:block;margin-top:2px}
.pending-badge{background:var(--amber-light);color:var(--amber);font-size:.68rem;font-weight:700;padding:2px 7px;border-radius:4px;text-transform:uppercase;letter-spacing:.05em}
.edit-req-badge{background:#ede9fe;color:#5b21b6;font-size:.68rem;font-weight:700;padding:2px 7px;border-radius:4px;text-transform:uppercase;letter-spacing:.05em}
.diff-old{color:var(--red);text-decoration:line-through;font-size:.78rem;display:block;opacity:.8}
.diff-new{color:var(--green);font-size:.82rem;display:block;font-weight:600}
.row-actions{display:flex;gap:5px;justify-content:flex-end}
.empty-state td{text-align:center;padding:40px;color:var(--ink2);font-style:italic}
/* CALC PREVIEW */
.calc-preview{background:var(--navy-light);border:1px solid #c5d5e8;border-radius:8px;padding:14px 18px;margin-bottom:13px;display:none}
.calc-preview.show{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.calc-item{text-align:center}
.calc-item-label{font-size:.67rem;text-transform:uppercase;letter-spacing:.08em;color:var(--ink2);font-weight:700}
.calc-item-val{font-size:1.4rem;color:var(--navy);margin-top:3px}
.calc-item-val.override{color:var(--red)}
.calc-item-sub{font-size:.71rem;color:var(--ink2);margin-top:2px}
.calc-item-sub.override{color:var(--red);font-weight:700;text-transform:uppercase;letter-spacing:.05em}
/* ADD FORM */
.add-form{padding:22px;border-top:1px solid var(--border);background:var(--gold-light);display:none}
.add-form.open{display:block;animation:slideDown .2s ease}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.form-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:13px;margin-bottom:13px}
.form-grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:13px;margin-bottom:13px}
.fg{display:flex;flex-direction:column;gap:4px}
.fg.span-all{grid-column:1/-1}
.fg label{font-size:.69rem;text-transform:uppercase;letter-spacing:.09em;color:var(--ink2);font-weight:700}
.fg input,.fg textarea,.fg select{font-family: 'Open Sans', 'Segoe UI', sans-serif;font-size:.87rem;padding:9px 12px;border:1.5px solid var(--border);border-radius:var(--radius-md);background:white;color:var(--ink);transition:border-color .14s}
.fg input:focus,.fg textarea:focus{outline:none;border-color:var(--border-focus);box-shadow:0 0 0 4px rgba(0,156,222,.2);background:var(--bg-input-focus)}
.fg textarea{resize:vertical;min-height:64px}
.override-note{font-size:.75rem;color:var(--override);margin-top:2px}
.viewer-note{font-size:.78rem;color:var(--amber);background:var(--amber-light);padding:8px 12px;border-radius:6px;margin-bottom:14px}
.field-hint{font-size:.71rem;color:var(--green);margin-top:2px;font-weight:600}
.form-actions{display:flex;gap:10px;margin-top:6px}
.status-badge{display:inline-block;font-size:.72rem;font-weight:600;letter-spacing:.04em;text-transform:uppercase;white-space:nowrap;color:var(--text-main);background:rgba(0,0,0,0.06);padding:2px 7px;border-radius:4px}
/* NOTIFICATION PANEL */
.notif-panel{position:fixed;top:72px;right:0;width:360px;height:calc(100vh - 72px);background:white;border-left:1px solid var(--border);box-shadow:-4px 0 24px rgba(13,43,78,.12);display:flex;flex-direction:column;z-index:100;transform:translateX(100%);transition:transform .28s cubic-bezier(.4,0,.2,1)}
.notif-panel.open{transform:translateX(0)}
/* SETTINGS PANEL */
.settings-panel{position:fixed;top:72px;right:0;width:580px;height:calc(100vh - 72px);background:white;border-left:1px solid var(--border);box-shadow:-4px 0 24px rgba(13,43,78,.12);display:flex;flex-direction:column;z-index:100;transform:translateX(100%);transition:transform .28s cubic-bezier(.4,0,.2,1)}
.settings-panel.open{transform:translateX(0)}
.notif-panel-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;background:#f8f9fb}
.notif-panel-title{font-size:1rem;color:var(--navy)}
.notif-panel-actions{display:flex;gap:8px;align-items:center}
.close-notif-btn{background:none;border:none;cursor:pointer;color:var(--ink2);font-size:1.2rem;padding:2px 6px;border-radius:4px;transition:background .12s;line-height:1}
.close-notif-btn:hover{background:var(--navy-light)}
.notif-list{flex:1;overflow-y:auto}
.notif-item{padding:0;border-bottom:1px solid var(--border);animation:fadeIn .25s ease}
.notif-item-header{display:flex;align-items:center;gap:10px;padding:12px 18px;cursor:pointer;transition:background .12s}
.notif-item-header:hover{background:var(--navy-light)}
.notif-item.unread .notif-item-header{border-left:3px solid var(--navy);padding-left:15px}
.notif-item.unread.type-warning .notif-item-header{border-left-color:var(--red)}
.notif-item.unread.type-success .notif-item-header{border-left-color:var(--green)}
.notif-dot{width:9px;height:9px;border-radius:50%;flex-shrink:0}
.notif-dot.info{background:var(--navy)}.notif-dot.warning{background:var(--red)}.notif-dot.success{background:var(--green)}.notif-dot.pending{background:var(--amber)}
.notif-summary{flex:1;min-width:0}
.notif-title{font-size:.82rem;font-weight:600;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.notif-meta{font-size:.7rem;color:var(--ink2);margin-top:1px}
.notif-chevron{color:var(--ink2);font-size:.75rem;transition:transform .2s;flex-shrink:0}
.notif-item.expanded .notif-chevron{transform:rotate(90deg)}
.notif-detail{display:none;padding:14px 18px 16px;background:#fafbfc;border-top:1px solid var(--border)}
.notif-item.expanded .notif-detail{display:block;animation:slideDown .18s ease}
.notif-detail-msg{font-size:.83rem;color:var(--ink);line-height:1.5;margin-bottom:12px}
.notif-detail-actions{display:flex;gap:8px;flex-wrap:wrap}
.notif-read-btn{font-size:.74rem;padding:5px 11px}
/* SUCCESS MODAL */
.modal-success-icon{font-size:3.5rem;color:var(--green);display:block;text-align:center;margin-bottom:16px}
.modal-success-title{text-align:center;margin-bottom:8px}
.modal-success-text{text-align:center;color:var(--ink2);margin-bottom:24px}
/* EXPORT MODAL */
.modal-overlay,.export-modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;align-items:center;justify-content:center}
.modal-overlay.open,.export-modal-overlay.open{display:flex}
.modal{background:white;border-radius:var(--radius-xl);padding:30px;max-width:480px;width:90%;box-shadow:var(--shadow-lg);animation:fadeUp .25s ease}
.modal h2{font-size:1.25rem;margin-bottom:12px;color:var(--navy)}
.modal p{color:var(--ink2);font-size:.88rem}
.modal-actions{display:flex;gap:10px;margin-top:20px;justify-content:flex-end}
.export-modal{background:white;border-radius:var(--radius-xl);max-width:460px;width:90%;box-shadow:var(--shadow-lg);animation:fadeUp .25s ease;overflow:hidden}
.export-modal-hd{padding:20px 24px;background:var(--navy);color:white}
.export-modal-hd h2{font-size:1.2rem;margin-bottom:3px}
.export-modal-hd p{font-size:.78rem;opacity:.65}
.export-modal-body{padding:22px 24px}
.export-type-btns{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:20px}
.export-type-btn{padding:14px;border:2px solid var(--border);border-radius:10px;background:white;cursor:pointer;text-align:center;transition:all .15s;font-family: 'Open Sans', 'Segoe UI', sans-serif}
.export-type-btn:hover,.export-type-btn.selected{border-color:var(--navy);background:var(--navy-light)}
.export-type-icon{font-size:1.6rem;display:block;margin-bottom:5px}
.export-type-label{font-size:.82rem;font-weight:600;color:var(--navy)}
.export-type-sub{font-size:.72rem;color:var(--ink2);margin-top:2px}
.export-row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:18px}
.export-modal-actions{display:flex;gap:10px;justify-content:flex-end;padding-top:14px;border-top:1px solid var(--border)}
/* APPROVAL */
.approval-section{background:white;border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);margin-bottom:20px;overflow:hidden}
.approval-header{padding:14px 22px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);background:#fffbf0}
.pending-row td{background:#fffbf0}
@keyframes fadeIn{from{opacity:0;transform:translateX(10px)}to{opacity:1;transform:translateX(0)}}
@media(max-width:900px){.stats-row{grid-template-columns:1fr 1fr}.form-grid{grid-template-columns:1fr 1fr}.form-grid-3{grid-template-columns:1fr}.notif-panel{width:100%}.settings-panel{width:100%}.export-row{grid-template-columns:1fr}}

/* Global Filter Bar */
.filter-bar{display:flex;align-items:center;justify-content:flex-start;gap:20px;background:var(--surface);padding:14px 24px;border-bottom:1px solid var(--border);margin-bottom:20px;border-radius:var(--radius);box-shadow:var(--shadow)}
.filter-group{display:flex;align-items:center;gap:10px}
.filter-label{font-size:.8rem;font-weight:700;color:var(--navy);text-transform:uppercase;letter-spacing:.05em}
.filter-select{background:var(--surface);border:1.5px solid var(--border);border-radius:6px;padding:6px 12px;font-size:.9rem;color:var(--ink);cursor:pointer;min-width:200px}
.filter-select:focus{border-color:var(--navy);outline:none;box-shadow:0 0 0 3px rgba(27,79,114,0.1)}
@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
.spin-animation {
  animation: spin 1.5s linear infinite;
}
/* Styling for exceeded / warned hours remaining */
.exceeded, span.exceeded, td.exceeded, .td-rem.exceeded {
  color: var(--red) !important;
}
.warn, span.warn, td.warn, .td-rem.warn {
  color: var(--amber) !important;
}
/* Login loading indicator styles */
.login-loading-container {
  display: none;
  justify-content: center;
  align-items: center;
  padding: 10px 0;
  width: 100%;
}
.login-spinner {
  width: 32px;
  height: 32px;
  border: 4px solid var(--border-light);
  border-top: 4px solid var(--navy);
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
/* SUBSCRIPTION UI/UX ENHANCEMENTS */
.sub-badge {
  display: inline-flex;
  align-items: center;
  gap: 3px;
  font-size: 0.65rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  padding: 2px 6px;
  border-radius: var(--radius-sm);
  background: var(--green-light);
  color: var(--color-success);
  border: 1px solid rgba(0, 169, 157, 0.25);
  vertical-align: middle;
  white-space: nowrap;
}
.sub-stat-list {
  display: flex;
  flex-wrap: wrap;
  gap: 5px;
  margin-top: 4px;
}
.sub-stat-pill {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-size: 0.72rem;
  font-weight: 600;
  padding: 2px 7px;
  border-radius: var(--radius-sm);
  background: var(--green-light);
  color: var(--color-success);
  border: 1px solid rgba(0, 169, 157, 0.22);
  line-height: 1.3;
}
.sub-stat-pill.is-warn {
  background: var(--amber-light);
  color: #9a6700;
  border-color: rgba(255, 194, 14, 0.45);
}
.sub-stat-pill.is-exceeded {
  background: rgba(198, 40, 40, 0.1);
  color: var(--red);
  border-color: rgba(198, 40, 40, 0.28);
}
.sub-service-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  padding: 6px 8px;
  border-radius: var(--radius-sm);
  transition: background var(--transition-fast);
  cursor: pointer;
  font-size: 0.8rem;
  color: var(--ink);
  font-weight: 500;
  text-transform: none;
}
.sub-service-row:hover {
  background: var(--bg-app);
}
.sub-service-row.is-selected {
  background: var(--bg-active);
}
.sub-hours-wrap {
  display: none;
  align-items: center;
  gap: 5px;
  flex-shrink: 0;
}
.sub-hours-wrap.visible {
  display: inline-flex;
}
.sub-hours-input {
  width: 68px;
  padding: 3px 6px;
  font-size: 0.78rem;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  background: var(--bg-card);
  color: var(--ink);
  text-align: right;
}
.sub-hours-input:focus {
  outline: none;
  border-color: var(--border-focus);
  background: var(--bg-input-focus);
}
.sub-hours-unit {
  font-size: 0.7rem;
  color: var(--text-secondary);
  font-weight: 600;
  white-space: nowrap;
}
.sub-toggle-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 8px;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--bg-card);
  font-size: 0.74rem;
  font-weight: 600;
  color: var(--text-secondary);
  cursor: pointer;
  user-select: none;
  transition: all var(--transition-fast);
  white-space: nowrap;
}
.sub-toggle-pill.active {
  background: var(--green-light);
  border-color: rgba(0, 169, 157, 0.4);
  color: var(--color-success);
}
.sub-rem-line {
  font-size: 0.72rem;
  font-weight: 600;
  margin-top: 2px;
  color: var(--color-success);
}
.sub-rem-line.is-warn {
  color: #9a6700;
}
.sub-rem-line.is-exceeded {
  color: var(--red);
}
</style>
</head>
<body>

<!-- MAIN APP -->
<div id="app">
  <header>
    <div class="header-brand">
      <div class="header-logo-wrap">
        <img class="header-logo-claflin" src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjM3IDIwIDk1MCA5NTAiIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPg0KICA8IS0tIENsb2NrIE91dGVyIFJpbmcgLS0+DQogIDxjaXJjbGUgY3g9IjUxMiIgY3k9IjIwMCIgcj0iMTUwIiBmaWxsPSIjMDUyOTRCIiAvPg0KICANCiAgPCEtLSBDbG9jayBGYWNlIC0tPg0KICA8Y2lyY2xlIGN4PSI1MTIiIGN5PSIyMDAiIHI9IjEyMCIgZmlsbD0iI0ZGRkZGRiIgLz4NCiAgDQogIDwhLS0gQ2xvY2sgVGlja3MgLS0+DQogIDxnIHN0cm9rZT0iIzA1Mjk0QiIgc3Ryb2tlLXdpZHRoPSIxMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIj4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIC8+DQogICAgPGxpbmUgeDE9IjUxMiIgeTE9Ijg4IiB4Mj0iNTEyIiB5Mj0iMTA4IiB0cmFuc2Zvcm09InJvdGF0ZSgzMCwgNTEyLCAyMDApIiAvPg0KICAgIDxsaW5lIHgxPSI1MTIiIHkxPSI4OCIgeDI9IjUxMiIgeTI9IjEwOCIgdHJhbnNmb3JtPSJyb3RhdGUoNjAsIDUxMiwgMjAwKSIgLz4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIHRyYW5zZm9ybT0icm90YXRlKDkwLCA1MTIsIDIwMCkiIC8+DQogICAgPGxpbmUgeDE9IjUxMiIgeTE9Ijg4IiB4Mj0iNTEyIiB5Mj0iMTA4IiB0cmFuc2Zvcm09InJvdGF0ZSgxMjAsIDUxMiwgMjAwKSIgLz4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIHRyYW5zZm9ybT0icm90YXRlKDE1MCwgNTEyLCAyMDApIiAvPg0KICAgIDxsaW5lIHgxPSI1MTIiIHkxPSI4OCIgeDI9IjUxMiIgeTI9IjEwOCIgdHJhbnNmb3JtPSJyb3RhdGUoMTgwLCA1MTIsIDIwMCkiIC8+DQogICAgPGxpbmUgeDE9IjUxMiIgeTE9Ijg4IiB4Mj0iNTEyIiB5Mj0iMTA4IiB0cmFuc2Zvcm09InJvdGF0ZSgyMTAsIDUxMiwgMjAwKSIgLz4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIHRyYW5zZm9ybT0icm90YXRlKDI0MCwgNTEyLCAyMDApIiAvPg0KICAgIDxsaW5lIHgxPSI1MTIiIHkxPSI4OCIgeDI9IjUxMiIgeTI9IjEwOCIgdHJhbnNmb3JtPSJyb3RhdGUoMjcwLCA1MTIsIDIwMCkiIC8+DQogICAgPGxpbmUgeDE9IjUxMiIgeTE9Ijg4IiB4Mj0iNTEyIiB5Mj0iMTA4IiB0cmFuc2Zvcm09InJvdGF0ZSgzMDAsIDUxMiwgMjAwKSIgLz4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIHRyYW5zZm9ybT0icm90YXRlKDMzMCwgNTEyLCAyMDApIiAvPg0KICA8L2c+DQogIA0KICA8IS0tIENsb2NrIEhhbmRzIC0tPg0KICA8IS0tIEhvdXIgaGFuZCBwb2ludGluZyB0byAxMCBvJ2Nsb2NrIC0tPg0KICA8bGluZSB4MT0iNTEyIiB5MT0iMjAwIiB4Mj0iNTEyIiB5Mj0iMTM1IiBzdHJva2U9IiMwNTI5NEIiIHN0cm9rZS13aWR0aD0iMTYiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgdHJhbnNmb3JtPSJyb3RhdGUoLTYwLCA1MTIsIDIwMCkiIC8+DQogIDwhLS0gTWludXRlIGhhbmQgcG9pbnRpbmcgdG8gMiBvJ2Nsb2NrIC0tPg0KICA8bGluZSB4MT0iNTEyIiB5MT0iMjAwIiB4Mj0iNTEyIiB5Mj0iMTEwIiBzdHJva2U9IiMwNTI5NEIiIHN0cm9rZS13aWR0aD0iMTIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgdHJhbnNmb3JtPSJyb3RhdGUoNjAsIDUxMiwgMjAwKSIgLz4NCiAgDQogIDwhLS0gQ2VudGVyIENhcCAtLT4NCiAgPGNpcmNsZSBjeD0iNTEyIiBjeT0iMjAwIiByPSIxNSIgZmlsbD0iIzA1Mjk0QiIgLz4NCiAgDQogIDwhLS0gU2xhYiBTZXJpZiAnaScgQm9keSAtLT4NCiAgPCEtLSBTdGVtIC0tPg0KICA8cmVjdCB4PSI0MDIiIHk9IjQxMCIgd2lkdGg9IjIyMCIgaGVpZ2h0PSI0NjAiIGZpbGw9IiMwNTI5NEIiIC8+DQogIDwhLS0gVG9wIExlZnQgU2VyaWYgRmxhZyAtLT4NCiAgPHJlY3QgeD0iMjgyIiB5PSI0MTAiIHdpZHRoPSIxMjAiIGhlaWdodD0iNzAiIGZpbGw9IiMwNTI5NEIiIC8+DQogIDwhLS0gQm90dG9tIFNlcmlmIEJhc2UgLS0+DQogIDxyZWN0IHg9IjIzMiIgeT0iODcwIiB3aWR0aD0iNTYwIiBoZWlnaHQ9IjcwIiBmaWxsPSIjMDUyOTRCIiAvPg0KPC9zdmc+DQo=" alt="Interval">
      </div>
      <div style="margin-left:4px">
        <div class="header-title">Interval</div>
        <div class="header-subtitle">By Claflin A.L.M</div>
      </div>
    </div><div class="header-right">
      <div class="user-badge"><div class="user-dot"></div><span id="userLabel"><?= htmlspecialchars($ssoUser['display'] ?? '—', ENT_QUOTES, 'UTF-8') ?></span></div>
      <a class="btn btn-ghost btn-sm" href="<?= htmlspecialchars($portalHomeUrl, ENT_QUOTES, 'UTF-8') ?>" style="text-decoration:none;" title="Return to Claflin Portal">Portal</a>
      <button class="btn btn-ghost btn-sm" id="refreshBtn" onclick="init()" title="Refresh data from server"><svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 4px;"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>Refresh</button>
      <button class="btn btn-ghost btn-sm" onclick="openExportModal()"><svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 4px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>Export</button>
      <button class="bell-btn" onclick="toggleNotifPanel()" title="Notifications"><svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle;"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg><span class="bell-count" id="bellCount">0</span></button>
      <button id="adminSettingsBtn" class="bell-btn" style="display:none;" onclick="toggleAdminSettingsPanel()" title="Admin Settings">
        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle;">
          <circle cx="12" cy="12" r="3"></circle>
          <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
        <span class="bell-count" id="lockoutCount">0</span>
      </button>
      <button id="helpBtn" class="bell-btn" style="display:none;" onclick="openHelpModal()" title="Help & Support">
        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle;">
          <circle cx="12" cy="12" r="10"></circle>
          <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
          <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
      </button>
      <button class="btn btn-ghost btn-sm" onclick="doLogout()">Sign Out</button>
    </div>
  </header>

  <div class="filter-bar">
    <div class="filter-group">
      <span class="filter-label">Project View:</span>
      <select id="uiProjectFilter" onchange="onProjectFilterChange()" class="filter-select">
        <option value="">All Projects</option>
      </select>
    </div>
    <div class="filter-group">
      <span class="filter-label">Sort Date:</span>
      <select id="uiDateSort" onchange="onDateSortChange()" class="filter-select" style="min-width: 160px;">
        <option value="desc">Newest First</option>
        <option value="asc">Oldest First</option>
      </select>
    </div>
    <div id="filterBarCreateProjectContainer" class="filter-group" style="margin-left: auto; display: none;">
      <button class="btn btn-navy" id="monthNavCreateProjectBtn" onclick="openCreateProjectModal()" style="font-size: 0.85rem; padding: 7px 16px; border-radius: 6px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">Create Project</button>
    </div>
  </div>

  <!-- NOTIFICATION PANEL -->
  <aside class="notif-panel" id="notifPanel">
    <div class="notif-panel-header">
      <span class="notif-panel-title">Notifications</span>
      <div class="notif-panel-actions">
        <button class="btn btn-outline btn-sm" onclick="markAllRead()" style="font-size:.72rem;padding:4px 10px">Mark all read</button>
        <button class="btn btn-danger btn-sm" onclick="clearAllNotifs()" style="font-size:.72rem;padding:4px 10px; display: inline-flex; align-items: center; gap: 4px;" title="Clear all notifications"><svg viewBox="0 0 24 24" width="13" height="13" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>Clear</button>
        <button class="close-notif-btn" onclick="toggleNotifPanel()">✕</button>
      </div>
    </div>
    <div class="notif-list" id="notifList">
      <div style="padding:32px 20px;text-align:center;color:var(--ink2);font-size:.85rem">No notifications yet.</div>
    </div>
  </aside>

  <!-- ADMIN SETTINGS PANEL -->
  <aside class="settings-panel" id="adminSettingsPanel">
    <div id="adminSettingsMainView" style="display: flex; flex-direction: column; height: 100%; width: 100%;">
      <div class="notif-panel-header" style="background:#f0f4f8; border-bottom:1.5px solid var(--border); display: flex; align-items: center; justify-content: space-between;">
        <span class="notif-panel-title" style="font-weight:700; color:var(--navy);">Admin Settings</span>
        <div class="notif-panel-actions">
          <button class="close-notif-btn" onclick="toggleAdminSettingsPanel()">✕</button>
        </div>
      </div>
      <div class="notif-list" style="padding:22px 16px; overflow-y:auto; flex: 1;">
        <!-- Help Reports Section -->
        <div id="adminReportManagerSection" style="display:none;">
          <h3 style="font-size:0.9rem; color:var(--navy); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:12px; font-weight:700;">
            Help Reports
          </h3>
          <p style="font-size:0.8rem; color:var(--text-secondary); margin-bottom:15px;">
            The following help requests or reports have been submitted by users. You can mark them as Resolved.
          </p>
          <div class="table-wrap" style="border:1px solid var(--border); border-radius:var(--radius-md); overflow:hidden;">
            <table style="width:100%; border-collapse:collapse; table-layout:fixed;">
              <thead>
                <tr style="background:#f8f9fa;">
                  <th style="padding:10px 6px; text-align:left; font-size:0.7rem; letter-spacing:0.03em; width:22%;">User</th>
                  <th style="padding:10px 6px; text-align:center; font-size:0.7rem; letter-spacing:0.03em; width:25%;">Date/Time</th>
                  <th style="padding:10px 6px; text-align:left; font-size:0.7rem; letter-spacing:0.03em; width:35%;">Details</th>
                  <th style="padding:10px 6px; text-align:center; font-size:0.7rem; letter-spacing:0.03em; width:18%;">Actions</th>
                </tr>
              </thead>
              <tbody id="adminReportTableBody">
                <!-- Dynamic Rows -->
              </tbody>
            </table>
          </div>
        </div>
        <!-- Placeholder when no help reports -->
        <div id="noAdminReportsPlaceholder" style="padding:24px 20px;text-align:center;color:var(--ink2);font-size:.85rem;display:none;">
          No pending help reports.
        </div>

        <!-- Manage Offered Services Section -->
        <div style="border-top: 1.5px solid var(--border); padding-top: 20px; margin-top: 20px;">
          <h3 style="font-size:0.9rem; color:var(--navy); text-transform:uppercase; letter-spacing:0.05em; margin-bottom:12px; font-weight:700;">
            Manage Offered Services
          </h3>
          <p style="font-size:0.8rem; color:var(--text-secondary); margin-bottom:16px;">
            Add or remove services offered to clients. Added services will appear as selectable checkboxes on projects.
          </p>
          
          <div style="background:#f8f9fa; border: 1.5px solid var(--border); border-radius: var(--radius-md); padding: 16px; margin-bottom: 20px;">
            <div class="fg-login" style="margin-bottom: 14px; display: flex; gap: 8px; align-items: flex-end;">
              <div style="flex: 1; margin-bottom: 0;">
                <label style="font-size: 0.72rem; margin-bottom: 6px; font-weight: 700; color: var(--text-secondary); display: block; text-transform: uppercase; letter-spacing: .09em;">New Service Name</label>
                <input type="text" id="advNewService" placeholder="e.g. Cybersecurity" style="width: 100%; padding: 8px 12px; border: 1.5px solid var(--border); border-radius: 6px; background: white; color: var(--ink); font-size: 0.9rem; font-family: inherit; box-sizing: border-box;">
              </div>
              <div style="display: flex; flex-direction: column; justify-content: flex-end; height: 38px;">
                <label class="sub-toggle-pill" id="advNewServiceIsSubLabel" title="Enable to track monthly recurring subscription hours separately per project" style="height: 38px; margin-bottom: 0;">
                  <input type="checkbox" id="advNewServiceIsSub" style="cursor: pointer;" onchange="document.getElementById('advNewServiceIsSubLabel').classList.toggle('active', this.checked)"> Subscription
                </label>
              </div>
              <button class="btn btn-navy" onclick="addServiceAdmin()" style="padding: 0 14px; font-size: 0.85rem; font-weight: 600; border-radius: 6px; cursor: pointer; height: 38px; display: flex; align-items: center; justify-content: center;">Add</button>
            </div>
            
            <label style="font-size: 0.72rem; margin-bottom: 6px; font-weight: 700; color: var(--text-secondary); display: block; text-transform: uppercase; letter-spacing: .09em;">Registered Services</label>
            <div id="advServicesList" style="display: flex; flex-direction: column; gap: 8px; max-height: 200px; overflow-y: auto; background: white; border: 1.5px solid var(--border); border-radius: 6px; padding: 10px;">
              <!-- Dynamic list of services with Delete button -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </aside>


  <div class="main-layout">
    <main class="content">
      <nav class="month-nav" id="monthNav"></nav>

      <!-- Stats -->
      <div class="stats-row">
        <div class="stat-card">
          <div class="stat-label">Projects <button class="btn btn-outline btn-sm" id="editAllotBtn" onclick="onEditProjectsClick()" title="Edit Projects" style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; font-size: 0.72rem; font-weight: 600; text-transform: none; height: auto;"><svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle;"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>Edit</button></div>
          <div id="allotmentDisplay">
            <div class="stat-value" id="statAllotment">0</div>
            <div style="font-size:.72rem;color:var(--ink2);margin-top:4px">hrs / month</div>
          </div>

        </div>
        <div class="stat-card">
          <div class="stat-label">Total Staff Hours Used</div>
          <div class="stat-value" id="statUsed">0</div>
          <div class="progress-bar"><div class="progress-fill" id="progressFill" style="width:0%"></div></div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Hours Remaining</div>
          <div class="stat-value ok" id="statRemaining">0</div>
        </div>
      </div>

      <!-- Pending Approvals section removed: all entries go directly to DB as approved -->

    <!-- Time Log -->
    <div class="section-card">
      <div class="section-header" style="display:flex; justify-content: space-between; align-items: center; gap: 15px;">
        <span class="section-title">Time Log</span>
        <button class="btn btn-navy btn-sm" id="toggleAddBtn" onclick="toggleAddForm()">+ Add Entry</button>
      </div>

        <div class="add-form" id="addForm">
          <div id="viewerFormNote" class="viewer-note" style="display:none"></div>
          <div class="form-grid" style="grid-template-columns: repeat(5, 1fr);">
            <div class="fg">
              <label>Project</label>
              <select id="fProject" class="filter-select" onchange="onProjectSelectChange()" style="min-width:0; width:100%">
                <option value="">— Select Project —</option>
              </select>
            </div>
            <div class="fg">
              <label>Service</label>
              <select id="fService" class="filter-select" style="min-width:0; width:100%">
                <option value="">— Select Service —</option>
              </select>
            </div>
            <div class="fg"><label>Date</label><input type="date" id="fDate"></div>
            <div class="fg"><label>Check In</label><input type="time" id="fCheckIn" oninput="onTimeChange()"></div>
            <div class="fg"><label>Check Out</label><input type="time" id="fCheckOut" oninput="onTimeChange()"></div>
          </div>
          <div class="form-grid-3">
            <div class="fg">
              <label>Staff Attended <span style="font-weight:300;text-transform:none;font-size:.75em">(comma-separated)</span></label>
              <input type="text" id="fStaff" placeholder="e.g. TS,SP,LG,EP" oninput="onStaffChange()">
              <span class="field-hint" id="staffCountHint"></span>
            </div>
            <div class="fg"><label>Client Contact</label><input type="text" id="fClient" placeholder="e.g. Nazik Fernandes - Thrive"></div>
            <div class="fg">
              <label>Project Status</label>
              <select id="fStatus">
                <option value="">— Select Status —</option>
                <option value="Planned">Planned</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
                <option value="On Hold">On Hold</option>
                <option value="Cancelled">Cancelled</option>
              </select>
            </div>
          </div>
          <div class="form-grid-3">
            <div class="fg" id="hoursField">
              <label>Hours Override <span style="font-weight:300;text-transform:none;font-size:.75em">(optional)</span></label>
              <input type="number" id="fHours" step="0.25" min="0" placeholder="Auto-calculated" oninput="onHoursInput()">
              <span class="override-note" id="overrideNote" style="display:none">Manual override — will be highlighted red</span>
            </div>
          </div>

          <!-- Live Calculation Preview -->
          <div class="calc-preview" id="calcPreview">
            <div class="calc-item">
              <div class="calc-item-label">Slot Duration</div>
              <div class="calc-item-val" id="cpDuration">—</div>
              <div class="calc-item-sub" id="cpDurationSub">hrs per slot</div>
            </div>
            <div class="calc-item">
              <div class="calc-item-label">Staff Count</div>
              <div class="calc-item-val" id="cpStaff">—</div>
              <div class="calc-item-sub">members</div>
            </div>
            <div class="calc-item">
              <div class="calc-item-label">Total Staff Hours</div>
              <div class="calc-item-val" id="cpTotal">—</div>
              <div class="calc-item-sub" id="cpTotalSub">collective hrs</div>
            </div>
          </div>

          <div class="form-grid-3" style="margin-top:13px">
            <div class="fg span-all"><label>Work Details / Notes</label><textarea id="fNotes" placeholder="Describe the work performed..."></textarea></div>
          </div>
          <div class="form-actions">
            <button class="btn btn-navy" id="saveEntryBtn" onclick="addEntry()">Save Entry</button>
            <button class="btn btn-outline" onclick="toggleAddForm()">Cancel</button>
          </div>
        </div>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Project</th><th>Services</th><th>Date</th><th class="td-center">Check In</th><th class="td-center">Check Out</th>
                <th>Staff</th><th class="td-center"># Staff</th><th class="td-center">Slot Duration</th><th class="td-center">Total Staff Hrs</th>
                <th class="td-center">Status</th><th class="td-center">Hrs Remaining</th><th>Notes</th><th></th>
              </tr>
            </thead>
            <tbody id="logBody"></tbody>
          </table>
        </div>
      </div>
      

    </main>
  </div>
</div>

<!-- Success Modal -->
<div class="modal-overlay" id="successModal">
  <div class="modal" style="text-align:center; max-width:380px; position:relative">
    <button class="close-notif-btn" style="position:absolute; top:15px; right:15px; font-size:1.5rem" onclick="closeSuccessModal()">✕</button>
    <div style="margin-bottom:15px; display:flex; justify-content:center;">
      <svg viewBox="0 0 24 24" width="60" height="60" stroke="var(--color-success)" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    </div>
    <h2 style="margin-bottom:8px; color:var(--navy)">Entry Submitted</h2>
    <p>Your time entry has been successfully logged.</p>
    <div class="modal-actions" style="justify-content:center; margin-top:25px">
      <button class="btn btn-navy" onclick="closeSuccessModal()">Close</button>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <h2>Delete Entry?</h2>
    <p>This will permanently remove this entry from <strong id="deleteMonthLabel"></strong>. This action cannot be undone.</p>
    <div class="modal-actions">
      <button class="btn btn-outline" onclick="closeDeleteModal()">Cancel</button>
      <button class="btn btn-danger" onclick="confirmDelete()">Delete Entry</button>
    </div>
  </div>
</div>

<!-- Allotment Edit Modal -->
<div class="modal-overlay" id="allotmentEditModal">
  <div class="modal" id="allotmentEditModalContent" style="max-width: 500px; max-height: 90vh; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; position: relative;">
    <button class="close-notif-btn" style="position: absolute; top: 15px; right: 15px; font-size: 1.5rem;" onclick="toggleAllotmentEdit()">✕</button>
    <h2 id="allotmentEditModalHeader" style="color: var(--navy); border-bottom: 2px solid var(--border); padding-bottom: 8px; margin-bottom: 5px; cursor: move; user-select: none;">Project Manager</h2>

    <!-- Edit Monthly Allotments Section -->
    <div>
      <h3 style="font-size: 0.85rem; color: var(--navy); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px; font-weight: 700; border-bottom: 1.5px solid var(--border); padding-bottom: 5px;">
        Adjust Monthly Allotments (<span id="allotmentModalMonthLabel"></span>)
      </h3>
      <div id="allotmentInputsContainer" style="display: flex; flex-direction: column; gap: 10px; max-height: 200px; overflow-y: auto; padding-right: 5px;"></div>
    </div>

    <!-- Footer Actions -->
    <div class="modal-actions" style="border-top: 1.5px solid var(--border); padding-top: 15px; margin-top: 5px;">
      <button class="btn btn-outline" onclick="toggleAllotmentEdit()">Cancel</button>
      <button class="btn btn-navy" onclick="saveAllotment()">Save All Allotments</button>
    </div>
  </div>
</div>

<!-- Create Project Modal -->
<div class="modal-overlay" id="createProjectModal">
  <div class="modal" style="max-width: 500px; max-height: 90vh; overflow-y: auto; position: relative;">
    <button class="close-notif-btn" style="position: absolute; top: 15px; right: 15px; font-size: 1.5rem;" onclick="closeCreateProjectModal()">✕</button>
    <h2 style="color: var(--navy); border-bottom: 2px solid var(--border); padding-bottom: 8px; margin-bottom: 15px;">Create New Project</h2>
    
    <div style="display: flex; flex-direction: column; gap: 12px;">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
        <div class="fg" style="gap: 2px;">
          <label style="font-size: 0.65rem;">Project Name</label>
          <input type="text" id="cpProjectName" style="padding: 7px 10px; font-size: 0.8rem;" required>
        </div>
        <div class="fg" style="gap: 2px;">
          <label style="font-size: 0.65rem;">Customer Name</label>
          <input type="text" id="cpCustomer" style="padding: 7px 10px; font-size: 0.8rem;" required>
        </div>
      </div>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
        <div class="fg" style="gap: 2px;">
          <label style="font-size: 0.65rem;">Duration (Months)</label>
          <input type="number" id="cpDuration" value="1" min="1" max="12" style="padding: 7px 10px; font-size: 0.8rem;" required>
        </div>
        <div class="fg" style="gap: 2px;">
          <label style="font-size: 0.65rem;">Monthly Allotment (Hours)</label>
          <input type="number" id="cpAllotment" value="30" min="0" step="0.5" style="padding: 7px 10px; font-size: 0.8rem;" required>
        </div>
      </div>
      <div class="fg" style="gap: 2px;">
        <label style="font-size: 0.65rem;">Assigned Users (comma-separated)</label>
        <input type="text" id="cpAssigned" style="padding: 7px 10px; font-size: 0.8rem;" required>
      </div>
      <div class="fg" style="gap: 2px; margin-top: 5px;">
        <label style="font-size: 0.65rem;">Offered Services</label>
        <div id="cpServicesContainer" style="display: flex; flex-direction: column; gap: 8px; background: white; border: 1.5px solid var(--border); border-radius: 8px; padding: 10px; margin-top: 2px; max-height: 180px; overflow-y: auto;">
          <!-- Checkboxes generated dynamically -->
        </div>
      </div>
    </div>
    
    <div class="modal-actions" style="border-top: 1.5px solid var(--border); padding-top: 15px; margin-top: 15px; justify-content: flex-end; gap: 10px;">
      <button class="btn btn-outline" onclick="closeCreateProjectModal()">Cancel</button>
      <button class="btn btn-navy" onclick="submitCreateProject()">Create Project</button>
    </div>
  </div>
</div>

<!-- Admin Project Manager Modal -->
<div class="modal-overlay" id="adminProjectManagerModal">
  <div class="modal" id="adminProjectManagerModalContent" style="max-width: 850px; width: 95%; max-height: 90vh; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; position: relative; padding: 25px 30px;">
    <button class="close-notif-btn" style="position: absolute; top: 15px; right: 15px; font-size: 1.5rem;" onclick="closeAdminProjectManagerModal()">✕</button>
    <h2 id="adminProjectManagerModalHeader" style="color: var(--navy); border-bottom: 2px solid var(--border); padding-bottom: 8px; margin-bottom: 5px; cursor: move; user-select: none;">Project Manager</h2>
    
    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
      <!-- Left Panel: List & Search -->
      <div style="flex: 1; min-width: 300px; display: flex; flex-direction: column; gap: 10px;">
        <div class="fg" style="gap: 2px;">
          <input type="text" id="apmSearch" placeholder="Search projects by name or user..." oninput="filterAdminProjects()" style="width:100%; padding: 8px 12px; border: 1.5px solid var(--border); border-radius: var(--radius-md); font-size: 0.85rem;">
        </div>
        <div id="apmProjectsList" style="display: flex; flex-direction: column; gap: 10px; max-height: 400px; overflow-y: auto; padding-right: 5px;">
          <!-- Project Cards dynamic content -->
        </div>
      </div>
      
      <!-- Right Panel: Edit Details Form -->
      <div id="apmEditPanel" style="flex: 1.2; min-width: 350px; border: 1.5px solid var(--border); border-radius: 8px; padding: 18px; background: #fafafa;">
        <div id="apmEditPlaceholder" style="height: 100%; min-height: 250px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 0.85rem; border: 1.5px dashed var(--border); border-radius: 6px; padding: 20px; text-align: center;">
          Select a project card from the list to edit its details.
        </div>
        
        <div id="apmEditForm" style="display: none; flex-direction: column; gap: 12px;">
          <h3 style="font-size: 0.9rem; color: var(--navy); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 5px; font-weight: 700; border-bottom: 1.5px solid var(--border); padding-bottom: 5px;">Edit Project Details</h3>
          
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <div class="fg" style="gap: 2px;">
              <label style="font-size: 0.65rem;">Project Name</label>
              <input type="text" id="apmProjName" style="padding: 7px 10px; font-size: 0.8rem;" required>
            </div>
            <div class="fg" style="gap: 2px;">
              <label style="font-size: 0.65rem;">Customer Name</label>
              <input type="text" id="apmCustomer" style="padding: 7px 10px; font-size: 0.8rem;" required>
            </div>
          </div>
          
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <div class="fg" style="gap: 2px;">
              <label style="font-size: 0.65rem;">Monthly Allotment (Hours)</label>
              <input type="number" id="apmAllotment" min="0" step="0.5" style="padding: 7px 10px; font-size: 0.8rem;" required>
            </div>
            <div class="fg" style="gap: 2px;">
              <label style="font-size: 0.65rem;">Assigned Users</label>
              <input type="text" id="apmAssigned" style="padding: 7px 10px; font-size: 0.8rem;" placeholder="user1, user2..." required>
            </div>
          </div>
          
          <div class="fg" style="gap: 2px;">
            <label style="font-size: 0.65rem;">Offered Services</label>
            <div id="apmServicesContainer" style="display: flex; flex-direction: column; gap: 8px; background: white; border: 1.5px solid var(--border); border-radius: 8px; padding: 10px; margin-top: 2px; max-height: 180px; overflow-y: auto;">
              <!-- Checkboxes generated dynamically -->
            </div>
          </div>
          
          <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; border-top: 1.5px solid var(--border); padding-top: 15px; gap: 10px;">
            <button class="btn btn-danger" onclick="deleteAdminProject()" style="padding: 6px 14px; font-size: 0.75rem;">Delete Project</button>
            <button class="btn btn-navy" onclick="saveAdminProject()" style="padding: 6px 14px; font-size: 0.75rem; min-width: 100px;">Save Changes</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Help / Report Issue Modal -->
<div class="modal-overlay" id="helpModal">
  <div class="modal" id="helpModalContent" style="max-width: 500px; max-height: 90vh; overflow-y: auto; position: relative;">
    <button class="close-notif-btn" style="position: absolute; top: 15px; right: 15px; font-size: 1.5rem;" onclick="closeHelpModal()">✕</button>
    
    <!-- Form Content -->
    <div id="helpFormContent">
      <h2 style="color: var(--navy); border-bottom: 2px solid var(--border); padding-bottom: 8px; margin-bottom: 15px;">Help & Support</h2>
      <p style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 15px;">
        Request assistance from an administrator or report an issue. Please describe the details below.
      </p>
      <div class="fg" style="gap: 5px; display: flex; flex-direction: column;">
        <label style="font-size: 0.75rem; font-weight: 600; color: var(--navy);">Description of Issue</label>
        <textarea id="helpDetails" placeholder="Type the details of your report here..." style="width: 100%; min-height: 120px; padding: 10px; border: 1.5px solid var(--border); border-radius: var(--radius-md); font-family: inherit; font-size: 0.85rem; resize: vertical; box-sizing: border-box;" required></textarea>
      </div>
      <div class="modal-actions" style="border-top: 1.5px solid var(--border); padding-top: 15px; margin-top: 15px; justify-content: flex-end; gap: 10px;">
        <button class="btn btn-outline" onclick="closeHelpModal()">Cancel</button>
        <button class="btn btn-navy" onclick="submitHelpReport()">Submit Report</button>
      </div>
    </div>

    <!-- Success Content -->
    <div id="helpSuccessContent" style="display: none; padding: 10px 0;">
      <div style="margin-bottom:15px; display:flex; justify-content:center;"><svg viewBox="0 0 24 24" width="60" height="60" stroke="var(--color-success)" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></div>
      <h2 class="modal-success-title">Report Submitted</h2>
      <p class="modal-success-text">An admin will look into the matter as soon as possible.</p>
      <div class="modal-actions" style="justify-content: center; margin-top: 24px;">
        <button class="btn btn-navy" onclick="closeHelpModal()">Close</button>
      </div>
    </div>
  </div>
</div>


<!-- Request Change Modal -->
<div class="modal-overlay" id="requestChangeModal">
  <div class="modal" style="max-width: 480px; position: relative;">
    <button class="close-notif-btn" style="position: absolute; top: 15px; right: 15px; font-size: 1.5rem;" onclick="closeRequestChangeModal()">✕</button>
    <h2 style="color: var(--navy); border-bottom: 2px solid var(--border); padding-bottom: 8px; margin-bottom: 15px;">Request Project Change</h2>
    <h3 id="rcProjectNameLabel" style="font-size: 1rem; color: var(--navy); margin-bottom: 20px; font-weight: 600;">Project: —</h3>
    
    <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 20px;">
      <div style="display: flex; align-items: center; gap: 10px;">
        <input type="radio" id="optDelete" name="requestType" value="Delete Project" checked onchange="onRequestTypeChange()">
        <label for="optDelete" style="width: 120px; font-size: 0.85rem; font-weight: 600; text-transform: none; margin-bottom: 0;">Delete Project</label>
        <input type="text" id="detailsDelete" placeholder="Reason/details for deletion..." style="flex: 1; padding: 6px 10px; font-size: 0.8rem; border: 1.5px solid var(--border); border-radius: 5px;">
      </div>
      
      <div style="display: flex; align-items: center; gap: 10px;">
        <input type="radio" id="optService" name="requestType" value="Add Service" onchange="onRequestTypeChange()">
        <label for="optService" style="width: 120px; font-size: 0.85rem; font-weight: 600; text-transform: none; margin-bottom: 0;">Add Service</label>
        <input type="text" id="detailsService" placeholder="Specify service(s) to add..." style="flex: 1; padding: 6px 10px; font-size: 0.8rem; border: 1.5px solid var(--border); border-radius: 5px;" disabled>
      </div>
      
      <div style="display: flex; align-items: center; gap: 10px;">
        <input type="radio" id="optAssignment" name="requestType" value="Add Assignment" onchange="onRequestTypeChange()">
        <label for="optAssignment" style="width: 120px; font-size: 0.85rem; font-weight: 600; text-transform: none; margin-bottom: 0;">Add Assignment</label>
        <input type="text" id="detailsAssignment" placeholder="Specify user(s) to assign..." style="flex: 1; padding: 6px 10px; font-size: 0.8rem; border: 1.5px solid var(--border); border-radius: 5px;" disabled>
      </div>
      
      <div style="display: flex; align-items: center; gap: 10px;">
        <input type="radio" id="optOther" name="requestType" value="Other" onchange="onRequestTypeChange()">
        <label for="optOther" style="width: 120px; font-size: 0.85rem; font-weight: 600; text-transform: none; margin-bottom: 0;">Other</label>
        <input type="text" id="detailsOther" placeholder="Describe your request..." style="flex: 1; padding: 6px 10px; font-size: 0.8rem; border: 1.5px solid var(--border); border-radius: 5px;" disabled>
      </div>
    </div>
    
    <div class="modal-actions" style="border-top: 1.5px solid var(--border); padding-top: 15px;">
      <button class="btn btn-outline" onclick="closeRequestChangeModal()">Cancel</button>
      <button class="btn btn-navy" onclick="submitRequestChange()">Submit to Admin</button>
    </div>
  </div>
</div>


<!-- Export Modal -->
<div class="export-modal-overlay" id="exportModal">
  <div class="export-modal">
    <div class="export-modal-hd">
      <h2>Export Time Log</h2>
      <p>Select format and optional filter by month / year</p>
    </div>
    <div class="export-modal-body">
      <div style="font-size:.72rem;text-transform:uppercase;letter-spacing:.09em;color:var(--ink2);font-weight:700;margin-bottom:10px">File Format</div>
      <div class="export-type-btns">
        <button class="export-type-btn selected" id="exportBtnCSV" onclick="selectExportType('csv')">
          <svg viewBox="0 0 24 24" width="28" height="28" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 5px; display: block;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="3" x2="9" y2="21"></line><line x1="15" y1="3" x2="15" y2="21"></line><line x1="3" y1="9" x2="21" y2="9"></line><line x1="3" y1="15" x2="21" y2="15"></line></svg>
          <div class="export-type-label">CSV</div>
          <div class="export-type-sub">Universal format</div>
        </button>
        <button class="export-type-btn" id="exportBtnPDF" onclick="selectExportType('pdf')">
          <svg viewBox="0 0 24 24" width="28" height="28" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 5px; display: block;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
          <div class="export-type-label">PDF</div>
          <div class="export-type-sub">Printable report</div>
        </button>
      </div>
      <div class="export-row">
        <div class="fg">
          <label>Filter by Month</label>
          <select id="exportMonth" style="width:100%">
            <option value="">All Months</option>
          </select>
        </div>
        <div class="fg">
          <label>Filter by Project</label>
          <select id="exportProject" style="width:100%">
            <option value="">All Projects</option>
          </select>
        </div>
        <div class="fg">
          <label>Filter by Service</label>
          <select id="exportService" style="width:100%">
            <option value="">All Services</option>
          </select>
        </div>
      </div>
      <div class="export-modal-actions">
        <button class="btn btn-outline" onclick="closeExportModal()">Cancel</button>
        <button class="btn btn-navy" onclick="runExport()"><svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 4px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>Download</button>
      </div>
    </div>
  </div>
</div>

<!-- Custom Alert Modal -->
<div class="modal-overlay" id="customAlertModal" style="z-index: 300;">
  <div class="modal" style="max-width: 380px; text-align: center; position: relative;">
    <div id="customAlertIcon" style="margin-bottom: 15px; display: flex; justify-content: center;"></div>
    <h2 id="customAlertTitle" style="margin-bottom: 8px; color: var(--navy);">Notification</h2>
    <p id="customAlertMessage" style="color: var(--text-secondary); font-size: 0.88rem; line-height: 1.5; margin-bottom: 20px;"></p>
    <div class="modal-actions" style="justify-content: center;">
      <button class="btn btn-navy" id="customAlertBtn" style="min-width: 100px;">OK</button>
    </div>
  </div>
</div>

<!-- Custom Confirm Modal -->
<div class="modal-overlay" id="customConfirmModal" style="z-index: 300;">
  <div class="modal" style="max-width: 380px; position: relative;">
    <h2 id="customConfirmTitle" style="color: var(--navy); margin-bottom: 10px;">Confirm Action</h2>
    <p id="customConfirmMessage" style="color: var(--text-secondary); font-size: 0.88rem; line-height: 1.5; margin-bottom: 20px;"></p>
    <div class="modal-actions">
      <button class="btn btn-outline" id="customConfirmCancelBtn">Cancel</button>
      <button class="btn btn-danger" id="customConfirmOkBtn">Confirm</button>
    </div>
  </div>
</div>

<script>
// ═══════════════════════════════════════════════════
//  PORTAL SSO CONFIG & FETCH GUARD
// ═══════════════════════════════════════════════════
const PORTAL_URL = <?= json_encode($portalBaseUrl, JSON_UNESCAPED_SLASHES) ?>;

function redirectToPortalLogin(explicitUrl) {
  window.location.href = explicitUrl || (PORTAL_URL + '/login/?return=' + encodeURIComponent(window.location.href));
}

(function installSsoFetchInterceptor() {
  const nativeFetch = window.fetch.bind(window);
  window.fetch = async function(input, init) {
    const res = await nativeFetch(input, init);
    const urlStr = typeof input === 'string' ? input : (input && input.url ? input.url : '');
    if (urlStr.includes('api/') && !urlStr.includes('api/logout.php')) {
      if (res.status === 401) {
        redirectToPortalLogin();
      } else if (res.status === 403) {
        try {
          const body = await res.clone().json();
          if (body && body.code === 'NO_ACCESS') {
            window.location.reload();
          }
        } catch (e) {}
      }
    }
    return res;
  };
})();

// ═══════════════════════════════════════════════════
//  STATE
// ═══════════════════════════════════════════════════
const MONTHS=['January','February','March','April','May','June','July','August','September','October','November','December'];
let PROJECTS=[];
let PROJECTS_META={};
let SERVICES=[];

// Force EST/EDT for logic
function getESTDate() {
  return new Date(new Date().toLocaleString("en-US", {timeZone: "America/New_York"}));
}

let currentMonth=MONTHS[getESTDate().getMonth()],currentUser=null,state={},notifications=[],pending=[],
    deleteTarget=null,editingId=null,isHoursOverride=false,notifPanelOpen=false,adminSettingsPanelOpen=false,exportType='xlsx',
    expandedNotifId=null;

// ═══════════════════════════════════════════════════
//  HELPERS
// ═══════════════════════════════════════════════════
function uid(){return Math.random().toString(36).slice(2,10)}
function now(){return getESTDate().toLocaleString('en-US',{month:'short',day:'numeric',hour:'numeric',minute:'2-digit'})}
function esc(s){return s?String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;'):''}
function fmtH(h){return(h===null||h===undefined)?'—':(h%1===0?h:(+h).toFixed(2))}

function showAlert(message, title = "Notification", type = "info") {
  return new Promise((resolve) => {
    const modal = document.getElementById('customAlertModal');
    const titleEl = document.getElementById('customAlertTitle');
    const msgEl = document.getElementById('customAlertMessage');
    const btn = document.getElementById('customAlertBtn');
    const iconEl = document.getElementById('customAlertIcon');

    titleEl.textContent = title;
    msgEl.textContent = message;

    if (type === "error") {
      iconEl.innerHTML = `<svg viewBox="0 0 24 24" width="55" height="55" stroke="var(--color-error)" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>`;
    } else if (type === "success") {
      iconEl.innerHTML = `<svg viewBox="0 0 24 24" width="55" height="55" stroke="var(--color-success)" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`;
    } else {
      iconEl.innerHTML = `<svg viewBox="0 0 24 24" width="55" height="55" stroke="var(--color-primary)" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>`;
    }

    modal.classList.add('open');

    btn.onclick = () => {
      modal.classList.remove('open');
      resolve();
    };
  });
}

function showConfirm(message, title = "Confirm Action") {
  return new Promise((resolve) => {
    const modal = document.getElementById('customConfirmModal');
    const titleEl = document.getElementById('customConfirmTitle');
    const msgEl = document.getElementById('customConfirmMessage');
    const okBtn = document.getElementById('customConfirmOkBtn');
    const cancelBtn = document.getElementById('customConfirmCancelBtn');

    titleEl.textContent = title;
    msgEl.textContent = message;
    modal.classList.add('open');

    okBtn.onclick = () => {
      modal.classList.remove('open');
      resolve(true);
    };

    cancelBtn.onclick = () => {
      modal.classList.remove('open');
      resolve(false);
    };
  });
}

// 24h "HH:MM" → "h:MM AM/PM"
function fmt12(t){
  if(!t)return'—';
  const[hS,mS]=t.split(':');
  let h=parseInt(hS,10),m=parseInt(mS,10);
  const ap=h>=12?'PM':'AM';
  h=h%12||12;
  return`${h}:${String(m).padStart(2,'0')} ${ap}`;
}

function fmtDate(d){
  if(!d)return'—';
  const[y,mo,day]=d.split('-');
  return['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'][parseInt(mo)-1]+' '+parseInt(day)+', '+y;
}

// Count comma-separated staff tokens (each = 1 person)
function countStaff(s){
  if(!s||!s.trim())return 0;
  return s.split(',').map(x=>x.trim()).filter(x=>x.length>0).length;
}

function calcDuration(e){
  if(e.checkIn&&e.checkOut){
    const[h1,m1]=e.checkIn.split(':').map(Number);
    const[h2,m2]=e.checkOut.split(':').map(Number);
    const d=Math.round(((h2*60+m2)-(h1*60+m1))/60*100)/100;
    return d>=0?d:0;
  }
  return 0;
}

function calcHours(e){
  const sc = countStaff(e.staff);
  // hoursOverride now stores the overridden slot duration
  const baseDur = (e.hoursOverride !== null && e.hoursOverride !== undefined && e.hoursOverride > 0) 
                 ? parseFloat(e.hoursOverride) 
                 : calcDuration(e);
  const total = (sc > 0) ? baseDur * sc : baseDur;
  return Math.round(total * 100) / 100;
}

function getActiveProjectsForMonth(m) {
  const md = state[m] || {allotments:{},entries:[]};
  const list = Object.keys(md.allotments || {}).filter(p => {
    const meta = PROJECTS_META[p];
    return meta && meta.active === true && !meta.completed;
  });
  const unique = [...new Set(list.map(p => String(p).trim()).filter(p => p.length > 0))];
  unique.sort((a,b) => a.toLowerCase().localeCompare(b.toLowerCase()));
  return unique;
}

// ═══════════════════════════════════════════════════
//  AUTH (CLAFLIN PORTAL SSO)
// ═══════════════════════════════════════════════════
async function doLogout(){
  let redirectUrl = PORTAL_URL + '/login/';
  try {
    const res = await fetch('api/logout.php', { method: 'POST', headers: { 'Content-Type': 'application/json' } });
    const data = await res.json();
    if (data && data.redirect) {
      redirectUrl = data.redirect;
    }
  } catch (e) {}
  currentUser = null;
  window.location.href = redirectUrl;
}

async function checkSession() {
  try {
    const res = await fetch('api/check_session.php?_=' + Date.now(), { cache: 'no-store' });
    if (res.status === 401) {
      redirectToPortalLogin();
      return;
    }
    const data = await res.json();
    if (res.status === 403 && data && data.code === 'NO_ACCESS') {
      window.location.reload();
      return;
    }
    if (data.success && data.user) {
      currentUser = data.user;
      document.getElementById('app').style.display = 'block';
      document.getElementById('userLabel').textContent = currentUser.display;
      const isPrivileged = currentUser.role === 'Admin' || currentUser.role === 'Supervisor' || currentUser.role === 'C-Suite';
      document.getElementById('editAllotBtn').style.display = isPrivileged ? '' : 'none';
      const isViewer = currentUser.role === 'Viewer' || currentUser.role === 'viewer';
      document.getElementById('toggleAddBtn').style.display = isViewer ? 'none' : '';
      const isAdmin = currentUser.role === 'Admin';
      document.getElementById('adminSettingsBtn').style.display = isAdmin ? 'inline-block' : 'none';
      document.getElementById('helpBtn').style.display = isAdmin ? 'none' : 'inline-block';
      await init();
    } else {
      redirectToPortalLogin(data && data.redirect ? data.redirect : null);
    }
  } catch (e) {
    console.error('Session check failed:', e);
  }
}

// ═══════════════════════════════════════════════════
//  INIT & SAVE
// ═══════════════════════════════════════════════════
function updateProjectUI() {
  const opStr = (p) => {
    const cust = PROJECTS_META[p] && PROJECTS_META[p].customer ? ` (${PROJECTS_META[p].customer})` : '';
    return `<option value="${esc(p)}">${esc(p)}${esc(cust)}</option>`;
  };
  const isAdmin = currentUser && (currentUser.role === 'Admin' || currentUser.role === 'admin' || currentUser.role === 'C-Suite');
  const monthProjects = getActiveProjectsForMonth(currentMonth);
  const dropdownProjects = (isAdmin ? PROJECTS : monthProjects).filter(p => PROJECTS_META[p] && PROJECTS_META[p].active === true && !PROJECTS_META[p].completed);
  
  const editingEntry = editingId ? (state[currentMonth]?.entries || []).find(x=>String(x.id)===String(editingId)) : null;
  const editingProject = editingEntry ? editingEntry.project : '';

  const fProject = document.getElementById('fProject');
  if (fProject) {
    const fProjectVal = fProject.value || editingProject;
    let listToUse = [...dropdownProjects];
    if (fProjectVal && !listToUse.includes(fProjectVal)) {
      listToUse.push(fProjectVal);
      listToUse.sort((a,b) => a.toLowerCase().localeCompare(b.toLowerCase()));
    }
    fProject.innerHTML = '<option value="">— Select Project —</option>' + listToUse.map(opStr).join('');
    fProject.value = fProjectVal;
    onProjectSelectChange();
  }

  const uiProjectFilter = document.getElementById('uiProjectFilter');
  if (uiProjectFilter) {
    const uiProjectFilterVal = uiProjectFilter.value;
    let listToUse = [...dropdownProjects];
    if (uiProjectFilterVal && !listToUse.includes(uiProjectFilterVal)) {
      listToUse.push(uiProjectFilterVal);
      listToUse.sort((a,b) => a.toLowerCase().localeCompare(b.toLowerCase()));
    }
    uiProjectFilter.innerHTML = '<option value="">All Projects</option>' + listToUse.map(opStr).join('');
    uiProjectFilter.value = uiProjectFilterVal;
  }

  const exportProject = document.getElementById('exportProject');
  if (exportProject) {
    const exportProjectVal = exportProject.value;
    let listToUse = [...dropdownProjects];
    if (exportProjectVal && !listToUse.includes(exportProjectVal)) {
      listToUse.push(exportProjectVal);
      listToUse.sort((a,b) => a.toLowerCase().localeCompare(b.toLowerCase()));
    }
    exportProject.innerHTML = '<option value="">All Projects</option>' + listToUse.map(opStr).join('');
    exportProject.value = exportProjectVal;
  }
}

async function init(){
  const rBtn = document.getElementById('refreshBtn');
  if(rBtn) { rBtn.innerHTML = '<svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 4px;" class="spin-animation"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="6.83" y1="17.17" x2="9.66" y2="14.34"></line><line x1="14.34" y1="9.66" x2="17.17" y2="6.83"></line></svg>Refreshing...'; rBtn.disabled = true; }
  state = {};
  pending = [];
  try {
    const res = await fetch('api/get_entries.php?_=' + Date.now(), { cache: 'no-store' });
    const text = await res.text();
    let data;
    try {
      data = JSON.parse(text);
    } catch(err) {
      console.error("API payload is not valid JSON:", text.substring(0, 500));
      data = {entries:[],pending:[],allotments:{}};
    }
    
    PROJECTS_META = data.projectsMeta || {};
    PROJECTS = data.projects || [];
    SERVICES = data.services || [];
    SERVICES.sort((a, b) => (a.service || '').toLowerCase().localeCompare((b.service || '').toLowerCase()));
    renderServicesCheckboxes();
    PROJECTS = (PROJECTS || []).map(p => String(p).trim()).filter(p => p.length > 0);
    PROJECTS = [...new Set(PROJECTS)];
    PROJECTS.sort((a,b) => a.toLowerCase().localeCompare(b.toLowerCase()));
    updateProjectUI();

    MONTHS.forEach(m=>{
      state[m]={allotments:{},entries:[]};
      let monthData = null;
      if (data.allotments) {
        const key = Object.keys(data.allotments).find(k => k.toLowerCase() === m.toLowerCase());
        if (key) monthData = data.allotments[key];
      }
      if (monthData) {
        Object.keys(monthData).forEach(pName => {
          state[m].allotments[pName] = parseFloat(monthData[pName]);
        });
      }
    });

    const est = getESTDate();
    const currentYear = est.getFullYear();

    if(data.entries) {
      data.entries.forEach(e => {
        let eMonth = currentMonth;
        if(e.date) {
            const dp = e.date.split('-'); // YYYY-MM-DD
            if(dp.length===3) {
              const y = parseInt(dp[0], 10);
              const mIdx = parseInt(dp[1], 10) - 1;
              // Only project to the correct month if it's the current year in log scope
              // (App currently doesn't have a year selector, so we default to matching month name)
              eMonth = MONTHS[mIdx] || currentMonth;
            }
        }
        e.hoursOverride = (e.hoursOverride !== null && e.hoursOverride !== undefined && e.hoursOverride !== '' && e.hoursOverride !== false) ? parseFloat(e.hoursOverride) : null;
        if(!state[eMonth]) state[eMonth]={allotments:{},entries:[]};
        state[eMonth].entries.push(e);
      });
    }
    pending = data.pending || [];
    pending.forEach(p => {
        let pMonth = p.month || currentMonth;
        if(p.date) {
            const dp = p.date.split('-');
            if(dp.length===3) {
              pMonth = MONTHS[parseInt(dp[1], 10)-1] || pMonth;
              p.month = pMonth;
            }
        }
        p.hoursOverride = (p.hoursOverride !== null && p.hoursOverride !== undefined && p.hoursOverride !== '' && p.hoursOverride !== false) ? parseFloat(p.hoursOverride) : null;
    });

    let cleared = [];
    try {
      const saved = localStorage.getItem('mss2026_cleared_notifs');
      if(saved) cleared = JSON.parse(saved);
    } catch(err){}
    if(!Array.isArray(cleared)) cleared = [];
    notifications = data.notifications || [];
    notifications = notifications.filter(n => n && n.id && !cleared.includes(n.id));

  } catch(e) {
    console.error('Failed to GET from API', e);
  }

  if(state[currentMonth] === undefined) {
    currentMonth = MONTHS[getESTDate().getMonth()];
  }

  buildTabs();renderMonth();renderNotifications();renderPending();await loadLockouts();

  if(rBtn) { rBtn.innerHTML = '<svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display: inline-block; vertical-align: middle; margin-right: 4px;"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>Refresh'; rBtn.disabled = false; }
}

function onProjectFilterChange(){ renderMonth(); }
function onDateSortChange(){ renderMonth(); }

function save(){}
// ═══════════════════════════════════════════════════
//  NOTIFICATIONS
// ═══════════════════════════════════════════════════
function toggleNotifPanel(){
  notifPanelOpen=!notifPanelOpen;
  document.getElementById('notifPanel').classList.toggle('open',notifPanelOpen);
  if(notifPanelOpen && adminSettingsPanelOpen) {
    adminSettingsPanelOpen = false;
    document.getElementById('adminSettingsPanel').classList.remove('open');
  }
}
function toggleAdminSettingsPanel(){
  adminSettingsPanelOpen=!adminSettingsPanelOpen;
  document.getElementById('adminSettingsPanel').classList.toggle('open',adminSettingsPanelOpen);
  if(adminSettingsPanelOpen && notifPanelOpen) {
    notifPanelOpen = false;
    document.getElementById('notifPanel').classList.remove('open');
  }
  if (adminSettingsPanelOpen) {
    renderAdminServicesList();
    loadLockouts();
  }
}

function renderServicesCheckboxes() {
  const buildServiceList = (container, prefix) => {
    if (!container) return;
    container.innerHTML = '';
    if (SERVICES.length === 0) {
      container.innerHTML = '<span style="font-size:0.75rem; color:var(--text-muted); grid-column: 1/-1;">No services registered</span>';
      return;
    }

    SERVICES.forEach(s => {
      const label = document.createElement('label');
      label.className = 'sub-service-row';

      const leftSpan = document.createElement('span');
      leftSpan.style.cssText = 'display: inline-flex; align-items: center; gap: 7px; min-width: 0;';

      const input = document.createElement('input');
      input.type = 'checkbox';
      input.name = prefix + 'Services';
      input.value = s.service;
      input.style.cursor = 'pointer';
      leftSpan.appendChild(input);

      const nameSpan = document.createElement('span');
      nameSpan.textContent = s.service;
      leftSpan.appendChild(nameSpan);

      if (s.is_subscription) {
        const badge = document.createElement('span');
        badge.className = 'sub-badge';
        badge.textContent = 'Sub';
        badge.title = 'Monthly subscription service — set a monthly hour cap when selected';
        leftSpan.appendChild(badge);
      }
      label.appendChild(leftSpan);

      if (s.is_subscription) {
        const hoursWrap = document.createElement('span');
        hoursWrap.className = 'sub-hours-wrap';
        hoursWrap.onclick = (ev) => ev.stopPropagation();

        const allotInput = document.createElement('input');
        allotInput.type = 'number';
        allotInput.className = 'sub-hours-input';
        allotInput.name = prefix + 'ServicesAllotment_' + s.service.replace(/\s+/g, '_');
        allotInput.placeholder = '0';
        allotInput.min = '0';
        allotInput.step = '0.5';
        allotInput.disabled = true;
        allotInput.title = 'Monthly subscription hours allotted for ' + s.service;

        const unitSpan = document.createElement('span');
        unitSpan.className = 'sub-hours-unit';
        unitSpan.textContent = 'hrs/mo';

        hoursWrap.appendChild(allotInput);
        hoursWrap.appendChild(unitSpan);
        label.appendChild(hoursWrap);

        input.onchange = () => {
          label.classList.toggle('is-selected', input.checked);
          hoursWrap.classList.toggle('visible', input.checked);
          allotInput.disabled = !input.checked;
          if (!input.checked) {
            allotInput.value = '';
          } else {
            allotInput.focus();
          }
        };
      } else {
        input.onchange = () => {
          label.classList.toggle('is-selected', input.checked);
        };
      }

      container.appendChild(label);
    });
  };

  buildServiceList(document.getElementById('cpServicesContainer'), 'cp');
  buildServiceList(document.getElementById('apmServicesContainer'), 'apm');
}

function renderAdminServicesList() {
  const container = document.getElementById('advServicesList');
  if (!container) return;
  container.innerHTML = '';
  
  if (SERVICES.length === 0) {
    container.innerHTML = '<span style="font-size:0.8rem; color:var(--text-muted); text-align:center; padding:10px 0;">No services registered</span>';
    return;
  }
  
  SERVICES.forEach(s => {
    const item = document.createElement('div');
    item.style.cssText = 'display: flex; align-items: center; justify-content: space-between; font-size: 0.85rem; padding: 7px 8px; border-bottom: 1px solid var(--border); gap: 8px;';
    
    const leftDiv = document.createElement('div');
    leftDiv.style.cssText = 'display: flex; align-items: center; gap: 10px; flex-wrap: wrap;';

    const nameSpan = document.createElement('span');
    nameSpan.textContent = s.service;
    nameSpan.style.fontWeight = '600';
    nameSpan.style.color = 'var(--navy)';
    leftDiv.appendChild(nameSpan);

    // Clear Subscription pill toggle
    const subLabel = document.createElement('label');
    subLabel.className = 'sub-toggle-pill' + (s.is_subscription ? ' active' : '');
    subLabel.title = 'When enabled, this service tracks monthly recurring subscription hours separately per project';
    const subInput = document.createElement('input');
    subInput.type = 'checkbox';
    subInput.checked = !!s.is_subscription;
    subInput.style.cursor = 'pointer';
    subInput.onchange = () => {
      subLabel.classList.toggle('active', subInput.checked);
      toggleServiceSubscription(s.id, subInput.checked);
    };
    subLabel.appendChild(subInput);
    subLabel.appendChild(document.createTextNode('Subscription'));
    leftDiv.appendChild(subLabel);
    
    const delBtn = document.createElement('button');
    delBtn.className = 'btn btn-danger btn-sm';
    delBtn.style.cssText = 'padding: 3px 8px; font-size: 0.72rem; border-radius: 4px;';
    delBtn.textContent = 'Remove';
    delBtn.onclick = () => deleteServiceAdmin(s.id, s.service);
    
    item.appendChild(leftDiv);
    item.appendChild(delBtn);
    container.appendChild(item);
  });
}

async function toggleServiceSubscription(id, isSubscription) {
  try {
    const res = await fetch('api/admin_services.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'update_subscription', id: id, is_subscription: isSubscription ? 1 : 0 })
    });
    const d = await res.json();
    if (d.success) {
      pushNotif('success', 'Subscription Updated', 'Service subscription status updated successfully.', null);
      await init();
    } else {
      await showAlert("Error: " + (d.message || "Unknown error"), "Update Error", "error");
    }
  } catch(e) {
    await showAlert("Network error while updating service.", "Connection Error", "error");
  }
}

async function addServiceAdmin() {
  const input = document.getElementById('advNewService');
  const isSubInput = document.getElementById('advNewServiceIsSub');
  if (!input) return;
  const val = input.value.trim();
  if (!val) {
    await showAlert("Please enter a service name.", "Validation Error", "error");
    return;
  }
  const isSub = isSubInput ? (isSubInput.checked ? 1 : 0) : 0;
  
  try {
    const res = await fetch('api/admin_services.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'create', service: val, is_subscription: isSub })
    });
    const data = await res.json();
    if (data.success) {
      input.value = '';
      if (isSubInput) {
        isSubInput.checked = false;
        const subLbl = document.getElementById('advNewServiceIsSubLabel');
        if (subLbl) subLbl.classList.remove('active');
      }
      pushNotif('success', 'Service Created', `"${val}" has been added as a service.`, null);
      await init();
      renderAdminServicesList();
    } else {
      await showAlert(data.message || "Failed to create service.", "Service Creation Error", "error");
    }
  } catch (e) {
    await showAlert("Network error while adding service.", "Connection Error", "error");
  }
}

async function deleteServiceAdmin(id, serviceName) {
  const confirmed = await showConfirm(`Are you sure you want to delete the service "${serviceName}"? This will not affect existing projects, but it will be removed as an option for new/edited projects.`, "Remove Service");
  if (!confirmed) return;
  
  try {
    const res = await fetch('api/admin_services.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'delete', id: id })
    });
    const data = await res.json();
    if (data.success) {
      pushNotif('success', 'Service Removed', `"${serviceName}" has been removed.`, null);
      await init();
      renderAdminServicesList();
    } else {
      await showAlert(data.message || "Failed to delete service.", "Service Removal Error", "error");
    }
  } catch (e) {
    await showAlert("Network error while removing service.", "Connection Error", "error");
  }
}

async function pushNotif(type,title,msg,month){
  const tempId = 'temp_' + Math.random().toString(36).substr(2, 9);
  const time = now();
  const notif = {id:tempId,type,title,msg,time,read:false,completed:false,month};
  notifications.unshift(notif);
  if(notifications.length>100)notifications=notifications.slice(0,100);
  renderNotifications();
  
  try {
    const response = await fetch('api/save_notification.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({type,title,msg,month})
    });
    const result = await response.json();
    if (result.success && result.id) {
      notif.id = result.id;
      renderNotifications();
    }
  } catch(e) {
    console.error('Failed to save notification to database', e);
  }
}
function renderNotifications(){
  const list=document.getElementById('notifList');
  const unread=notifications.filter(n=>!n.read).length;
  const bc=document.getElementById('bellCount');
  bc.textContent=unread;bc.style.display=unread?'inline-block':'none';
  
  list.innerHTML='';
  if(!notifications.length){
    const emptyDiv = document.createElement('div');
    emptyDiv.style.padding = '32px 20px';
    emptyDiv.style.textAlign = 'center';
    emptyDiv.style.color = 'var(--ink2)';
    emptyDiv.style.fontSize = '.85rem';
    emptyDiv.textContent = 'No notifications.';
    list.appendChild(emptyDiv);
    return;
  }
  
  notifications.forEach(n => {
    const label=n.type==='warning'?'Warning':n.type==='success'?'Success':n.type==='pending'?'Pending':'Info';
    
    const item = document.createElement('div');
    item.className = `notif-item ${n.read?'':'unread'} type-${n.type}` + (n.id === expandedNotifId ? ' expanded' : '');
    item.id = `notif-${n.id}`;
    
    const header = document.createElement('div');
    header.className = 'notif-item-header';
    header.addEventListener('click', () => toggleNotifDetail(n.id));
    
    const dot = document.createElement('div');
    dot.className = `notif-dot ${n.type}`;
    header.appendChild(dot);
    
    const summary = document.createElement('div');
    summary.className = 'notif-summary';
    
    const titleDiv = document.createElement('div');
    titleDiv.className = 'notif-title';
    titleDiv.textContent = n.title;
    if (n.completed) {
      const doneTag = document.createElement('span');
      doneTag.style.fontSize = '.68rem';
      doneTag.style.color = 'var(--green)';
      doneTag.style.fontWeight = '700';
      doneTag.style.marginLeft = '6px';
      doneTag.textContent = '✓ Done';
      titleDiv.appendChild(doneTag);
    }
    summary.appendChild(titleDiv);
    
    const metaDiv = document.createElement('div');
    metaDiv.className = 'notif-meta';
    metaDiv.textContent = `${label} · ${n.time}${n.month?' · '+n.month:''}`;
    summary.appendChild(metaDiv);
    
    header.appendChild(summary);
    
    const chevron = document.createElement('span');
    chevron.className = 'notif-chevron';
    chevron.textContent = '›';
    header.appendChild(chevron);
    
    item.appendChild(header);
    
    const detail = document.createElement('div');
    detail.className = 'notif-detail';
    detail.id = `detail-${n.id}`;
    
    const msgDiv = document.createElement('div');
    msgDiv.className = 'notif-detail-msg';
    msgDiv.textContent = n.msg;
    detail.appendChild(msgDiv);
    
    const actionsDiv = document.createElement('div');
    actionsDiv.className = 'notif-detail-actions';
    
    if (!n.read) {
      const readBtn = document.createElement('button');
      readBtn.className = 'btn btn-outline btn-sm notif-read-btn';
      readBtn.textContent = 'Mark as read';
      readBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        markRead(n.id);
      });
      actionsDiv.appendChild(readBtn);
    } else {
      const unreadBtn = document.createElement('button');
      unreadBtn.className = 'btn btn-outline btn-sm notif-read-btn';
      unreadBtn.textContent = 'Mark as unread';
      unreadBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        markUnread(n.id);
      });
      actionsDiv.appendChild(unreadBtn);
    }
    
    detail.appendChild(actionsDiv);
    item.appendChild(detail);
    list.appendChild(item);
  });
}
function toggleNotifDetail(id){
  const was = (expandedNotifId === id);
  if (was) {
    expandedNotifId = null;
  } else {
    expandedNotifId = id;
    const n = notifications.find(x => x.id === id);
    if (n && !n.read) {
      markRead(id);
      return;
    }
  }
  renderNotifications();
}
async function markRead(id){
  const n=notifications.find(x=>x.id===id);
  if(n){
    n.read=true;
    renderNotifications();
    try {
      await fetch('api/update_notification.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, action: 'read' })
      });
    } catch(e) {
      console.error('Failed to update notification in database', e);
    }
  }
}
async function markUnread(id){
  const n=notifications.find(x=>x.id===id);
  if(n){
    n.read=false;
    renderNotifications();
    try {
      await fetch('api/update_notification.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, action: 'unread' })
      });
    } catch(e) {
      console.error('Failed to update notification in database', e);
    }
  }
}
async function markCompleted(id){
  const n=notifications.find(x=>x.id===id);
  if(n){
    n.read=true;
    n.completed=true;
    renderNotifications();
    try {
      await fetch('api/update_notification.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, action: 'complete' })
      });
    } catch(e) {
      console.error('Failed to update notification in database', e);
    }
  }
}
async function markAllRead(){
  notifications.forEach(n=>n.read=true);
  renderNotifications();
  for (const n of notifications) {
    try {
      await fetch('api/update_notification.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: n.id, action: 'read' })
      });
    } catch(e) {}
  }
}
async function clearAllNotifs(){
  if(notifications.length===0)return;
  const confirmed = await showConfirm('Clear all notifications? This cannot be undone.', 'Clear Notifications');
  if(!confirmed) return;
  
  let cleared = [];
  try {
    const saved = localStorage.getItem('mss2026_cleared_notifs');
    if(saved) cleared = JSON.parse(saved);
  } catch(e){}
  if(!Array.isArray(cleared)) cleared = [];
  
  notifications.forEach(n => {
    if(n && n.id && !cleared.includes(n.id)) cleared.push(n.id);
  });
  
  try {
    localStorage.setItem('mss2026_cleared_notifs', JSON.stringify(cleared));
  } catch(e){}
  
  notifications=[];
  renderNotifications();
}

// ═══════════════════════════════════════════════════
//  TABS
// ═══════════════════════════════════════════════════
function buildTabs(){
  const nav=document.getElementById('monthNav');nav.innerHTML='';
  MONTHS.forEach(m=>{
    if(!state[m]) {
      state[m]={allotments:{},entries:[]};
    }
    const btn=document.createElement('button');
    btn.className='month-tab'+(m===currentMonth?' active':'');
    btn.textContent=m;
    btn.onclick=()=>{currentMonth=m;buildTabs();renderMonth();renderPending();};
    nav.appendChild(btn);
  });
  
  const cpContainer = document.getElementById('filterBarCreateProjectContainer');
  if (cpContainer) {
    if (currentUser && (currentUser.role === 'Admin' || currentUser.role === 'Supervisor' || currentUser.role === 'C-Suite')) {
      cpContainer.style.display = 'flex';
    } else {
      cpContainer.style.display = 'none';
    }
  }
}

// ═══════════════════════════════════════════════════
//  RENDER MONTH
// ═══════════════════════════════════════════════════
function statusBadge(s){
  if(!s) {
    const span = document.createElement('span');
    span.style.color = 'var(--ink2)';
    span.style.fontSize = '.78rem';
    span.textContent = '—';
    return span;
  }
  const map={'Planned':'planned','In Progress':'inprogress','Completed':'completed','On Hold':'onhold','Cancelled':'cancelled'};
  const cls=map[s]||'planned';
  const span = document.createElement('span');
  span.className = `status-badge status-${cls}`;
  span.textContent = s;
  return span;
}
function renderMonth(){
  updateProjectUI();
  const md=state[currentMonth]||{allotments:{},entries:[]};
  const pf=document.getElementById('uiProjectFilter').value;
  let entries=[...(md.entries||[])];
  if(pf)entries=entries.filter(e=>e.project===pf);
  const sortDir = document.getElementById('uiDateSort')?.value || 'desc';
  entries.sort((a, b) => {
    const dateA = a.date || '';
    const dateB = b.date || '';
    if (dateA !== dateB) {
      return sortDir === 'asc' ? dateA.localeCompare(dateB) : dateB.localeCompare(dateA);
    }
    const timeA = a.checkIn || '';
    const timeB = b.checkIn || '';
    if (timeA !== timeB) {
      return sortDir === 'asc' ? timeA.localeCompare(timeB) : timeB.localeCompare(timeA);
    }
    return sortDir === 'asc'
      ? parseInt(a.id, 10) - parseInt(b.id, 10)
      : parseInt(b.id, 10) - parseInt(a.id, 10);
  });

  const monthProjects = getActiveProjectsForMonth(currentMonth);
  const statsList = pf ? [pf] : monthProjects;
  
  let totalAllotment=0, totalUsed=0;
  let allotHtml='', usedHtml='', remHtml='';

  if (statsList.length === 0) {
    allotHtml = `<div style="font-size: 0.85rem; color: var(--ink2); font-style: italic; padding: 5px 0;">No projects have been assigned</div>`;
    usedHtml = `<div style="font-size: 0.85rem; color: var(--ink2); font-style: italic; padding: 5px 0;">—</div>`;
    remHtml = `<div style="font-size: 0.85rem; color: var(--ink2); font-style: italic; padding: 5px 0;">—</div>`;
  } else {
    statsList.forEach(pName => {
      const pAllot = md.allotments[pName] || 0;
      const pUsed = md.entries.filter(e=>e.project===pName).reduce((s,e)=>s+calcHours(e),0);
      const pRem = pAllot - pUsed;
      totalAllotment += pAllot;
      totalUsed += pUsed;

      // Calculate subscription allotments, usage, and remaining for this project by service name
      const subDetails = [];
      let pSubAllot = 0;
      const meta = PROJECTS_META[pName] || {};
      const subscriptionHours = meta.subscription_hours || '';
      if (subscriptionHours) {
        subscriptionHours.split(',').forEach(part => {
          const subparts = part.trim().split('_');
          if (subparts.length >= 2) {
            const hours = parseFloat(subparts.pop());
            const service = subparts.join('_');
            
            pSubAllot += hours;
            
            const used = md.entries.filter(e => {
              if (e.project !== pName) return false;
              const entryServices = (e.services || '').split(',').map(x => x.trim());
              return entryServices.includes(service);
            }).reduce((s, e) => s + calcHours(e), 0);
            
            subDetails.push({
              service,
              allotment: hours,
              used,
              remaining: hours - used
            });
          }
        });
      }

      const isSingle = statsList.length === 1;
      const rowWrapStyle = isSingle
        ? 'margin-bottom:4px;'
        : 'margin-bottom:6px; border-bottom:1px solid #f0f0f0; padding-bottom:5px;';
      const rowStyle = isSingle
        ? 'display:flex; justify-content:space-between; align-items:baseline; font-size:1.5rem; font-weight:700;'
        : 'display:flex; justify-content:space-between; align-items:baseline; font-size:0.86rem;';
      const cust = PROJECTS_META[pName] && PROJECTS_META[pName].customer ? ` (${PROJECTS_META[pName].customer})` : '';
      const label = `<span>${esc(pName)}${esc(cust)}</span>`;

      const buildSubPills = (mode) => {
        if (pSubAllot <= 0 || subDetails.length === 0) return '';
        const pills = subDetails.map(d => {
          let cls = 'sub-stat-pill';
          let valText = '';
          if (mode === 'allot') {
            valText = `${fmtH(d.allotment)} hrs`;
          } else if (mode === 'used') {
            valText = `${fmtH(d.used)} / ${fmtH(d.allotment)} hrs`;
            if (d.remaining < 0) cls += ' is-exceeded';
            else if (d.allotment > 0 && d.remaining <= Math.max(2, d.allotment * 0.2)) cls += ' is-warn';
          } else {
            valText = `${fmtH(d.remaining)} left`;
            if (d.remaining < 0) cls += ' is-exceeded';
            else if (d.allotment > 0 && d.remaining <= Math.max(2, d.allotment * 0.2)) cls += ' is-warn';
          }
          return `<span class="${cls}" title="${esc(d.service)} monthly subscription">${esc(d.service)}: ${valText}</span>`;
        }).join('');
        return `<div class="sub-stat-list">${pills}</div>`;
      };

      allotHtml += `<div style="${rowWrapStyle}"><div style="${rowStyle}">${label}<span>${pAllot}</span></div>${buildSubPills('allot')}</div>`;
      usedHtml += `<div style="${rowWrapStyle}"><div style="${rowStyle}">${label}<span>${fmtH(pUsed)}</span></div>${buildSubPills('used')}</div>`;
      remHtml += `<div style="${rowWrapStyle}"><div style="${rowStyle}">${label}<span class="${pRem < 0 ? 'exceeded' : (pRem < 5 ? 'warn' : '')}">${fmtH(pRem)}</span></div>${buildSubPills('rem')}</div>`;
    });
  }

  document.getElementById('statAllotment').innerHTML = allotHtml;
  document.getElementById('statUsed').innerHTML = usedHtml;
  document.getElementById('statRemaining').innerHTML = remHtml;
  
  const pct = totalAllotment > 0 ? Math.min(100, (totalUsed / totalAllotment) * 100) : 0;
  const fill = document.getElementById('progressFill');
  fill.style.width = pct + '%';
  fill.className = 'progress-fill' + (pct > 85 ? ' warn' : '');

  const body=document.getElementById('logBody');body.innerHTML='';

  // Calculate running balances per project for the month
  let projectBalances = {};
  let subProjectBalances = {};
  
  PROJECTS.forEach(p => {
    subProjectBalances[p] = {};
    const meta = PROJECTS_META[p] || {};
    const subscriptionHours = meta.subscription_hours || '';
    if (subscriptionHours) {
      subscriptionHours.split(',').forEach(part => {
        const subparts = part.trim().split('_');
        if (subparts.length >= 2) {
          const hours = parseFloat(subparts.pop());
          const service = subparts.join('_');
          subProjectBalances[p][service] = hours;
        }
      });
    }
  });

  if (sortDir === 'desc') {
    PROJECTS.forEach(p => {
      projectBalances[p] = md.entries.filter(e => e.project === p).reduce((s, e) => s + calcHours(e), 0);
      for (const service in subProjectBalances[p]) {
        const subUsedThisMonth = md.entries.filter(e => e.project === p && (e.services || '').trim() === service).reduce((s, e) => s + calcHours(e), 0);
        subProjectBalances[p][service] = subProjectBalances[p][service] - subUsedThisMonth;
      }
    });
  } else {
    PROJECTS.forEach(p => {
      projectBalances[p] = 0;
    });
  }

  entries.forEach(e=>{
    const over = (e.hoursOverride !== null && e.hoursOverride !== undefined && e.hoursOverride > 0) ? parseFloat(e.hoursOverride) : null;
    const dur=calcDuration(e);
    const baseDur = over || dur;
    const sc=countStaff(e.staff);
    const h=calcHours(e);
    
    const pAllot = md.allotments[e.project] !== undefined ? md.allotments[e.project] : 0;
    let rem;
    if (sortDir === 'desc') {
      rem = pAllot - projectBalances[e.project];
      projectBalances[e.project] -= h;
    } else {
      projectBalances[e.project] += h;
      rem = pAllot - projectBalances[e.project];
    }

    const entryService = (e.services || '').trim();
    let subRem = null;
    if (subProjectBalances[e.project] && subProjectBalances[e.project][entryService] !== undefined) {
      if (sortDir === 'desc') {
        subRem = subProjectBalances[e.project][entryService];
        subProjectBalances[e.project][entryService] += h;
      } else {
        subProjectBalances[e.project][entryService] -= h;
        subRem = subProjectBalances[e.project][entryService];
      }
    }

    const tr=document.createElement('tr');
    
    const tdProject = document.createElement('td');
    tdProject.className = 'td-project';
    const cust = PROJECTS_META[e.project] && PROJECTS_META[e.project].customer ? ` (${PROJECTS_META[e.project].customer})` : '';
    tdProject.textContent = `${e.project}${cust}`;
    tr.appendChild(tdProject);
    
    const tdServices = document.createElement('td');
    const entryServices = (e.services || '').split(',').map(x => x.trim());
    const hasSubService = entryServices.some(sName => {
      const sObj = SERVICES.find(x => x.service === sName);
      return sObj && !!sObj.is_subscription;
    });
    if (hasSubService) {
      tdServices.innerHTML = `${esc(e.services || '')} <span class="sub-badge" title="Counts toward monthly subscription hours" style="margin-left: 4px;">Sub</span>`;
    } else {
      tdServices.textContent = e.services || '—';
    }
    tr.appendChild(tdServices);
    
    const tdDate = document.createElement('td');
    tdDate.style.whiteSpace = 'nowrap';
    tdDate.textContent = fmtDate(e.date);
    tr.appendChild(tdDate);
    
    const tdCheckIn = document.createElement('td');
    tdCheckIn.className = 'td-center';
    tdCheckIn.textContent = fmt12(e.checkIn);
    tr.appendChild(tdCheckIn);
    
    const tdCheckOut = document.createElement('td');
    tdCheckOut.className = 'td-center';
    tdCheckOut.textContent = fmt12(e.checkOut);
    tr.appendChild(tdCheckOut);
    
    const tdStaff = document.createElement('td');
    tdStaff.textContent = e.staff;
    tr.appendChild(tdStaff);
    
    const tdStaffCount = document.createElement('td');
    tdStaffCount.className = 'td-center';
    tdStaffCount.textContent = sc || '—';
    tr.appendChild(tdStaffCount);
    
    const tdHours = document.createElement('td');
    tdHours.className = 'td-hours td-center';
    if (over !== null) {
      const overSpan = document.createElement('span');
      overSpan.className = 'override-cell';
      overSpan.textContent = fmtH(over);
      tdHours.appendChild(overSpan);
      
      const indicatorSpan = document.createElement('span');
      indicatorSpan.className = 'override-indicator';
      indicatorSpan.textContent = ' overridden';
      tdHours.appendChild(indicatorSpan);
    } else {
      tdHours.textContent = fmtH(dur);
    }
    tr.appendChild(tdHours);
    
    const tdTotalHours = document.createElement('td');
    tdTotalHours.className = 'td-hours td-center';
    tdTotalHours.style.color = 'var(--navy2)';
    tdTotalHours.style.fontSize = '0.95rem';
    
    let hoursHtml = fmtH(h);
    if (subRem !== null) {
      tdTotalHours.style.color = 'var(--green)';
      tdTotalHours.style.fontWeight = '700';
      hoursHtml = `${fmtH(h)}<div style="font-size:0.65rem; font-weight:600; color:var(--color-success); text-transform:uppercase; letter-spacing:0.04em;">Sub</div>`;
    }
    
    if (over !== null) {
      tdTotalHours.innerHTML = hoursHtml + `<div style="font-size: .65rem; opacity: .7; font-weight: normal; color: var(--ink2);">(${fmtH(over)} x ${sc})</div>`;
    } else {
      tdTotalHours.innerHTML = hoursHtml;
    }
    tr.appendChild(tdTotalHours);
    
    const tdStatus = document.createElement('td');
    tdStatus.className = 'td-center';
    tdStatus.appendChild(statusBadge(e.status));
    tr.appendChild(tdStatus);
    
    const tdRem = document.createElement('td');
    tdRem.className = 'td-rem' + (rem < 0 ? ' exceeded' : (rem < 5 ? ' warn' : ''));
    if (subRem !== null) {
      const subStateClass = subRem < 0 ? ' is-exceeded' : (subRem < 2 ? ' is-warn' : '');
      tdRem.innerHTML = `${fmtH(rem)}<div class="sub-rem-line${subStateClass}" title="${esc(entryService)} subscription hours remaining this month">${esc(entryService)}: ${fmtH(subRem)} left</div>`;
    } else {
      tdRem.textContent = fmtH(rem);
    }
    tr.appendChild(tdRem);
    
    const tdNotes = document.createElement('td');
    tdNotes.className = 'td-notes';
    tdNotes.textContent = e.notes;
    tr.appendChild(tdNotes);
    
    const tdActions = document.createElement('td');
    const actionsDiv = document.createElement('div');
    actionsDiv.className = 'row-actions';
    
    const isViewer = currentUser && (currentUser.role === 'Viewer' || currentUser.role === 'viewer');
    const isEmployee = currentUser && (currentUser.role === 'Employee' || currentUser.role === 'employee');
    const isOwner = currentUser && e.submitted_by === currentUser.username;
    
    // Admins and Supervisors can edit/delete everything.
    // Employees can edit/delete only if they are the creator.
    const canEditDelete = !isViewer && (!isEmployee || isOwner);
    
    if (canEditDelete) {
      const editBtn = document.createElement('button');
      editBtn.className = 'btn btn-outline btn-sm';
      editBtn.textContent = 'Edit';
      editBtn.addEventListener('click', () => editEntry(e.id));
      actionsDiv.appendChild(editBtn);
      
      const delBtn = document.createElement('button');
      delBtn.className = 'btn btn-danger btn-sm';
      delBtn.textContent = '✕';
      delBtn.addEventListener('click', () => openDeleteModal(e.id));
      actionsDiv.appendChild(delBtn);
    }
    
    tdActions.appendChild(actionsDiv);
    tr.appendChild(tdActions);
    
    body.appendChild(tr);
  });
  if(!entries.length){
    const tr=document.createElement('tr');
    tr.className='empty-state';
    const td=document.createElement('td');
    td.colSpan = 13;
    td.textContent = `No entries for ${currentMonth}. Click "+ Add Entry" to log time.`;
    tr.appendChild(td);
    body.appendChild(tr);
  }
}

// ═══════════════════════════════════════════════════
//  PENDING APPROVALS
// ═══════════════════════════════════════════════════
function renderPending(){
  // Pending approvals removed — all entries are saved directly as Approved.
  // This function is kept as a no-op for compatibility.
}
async function approveEntry(id){
  try {
    const res = await fetch('api/update_entry.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'approve', id: parseInt(id,10) })
    });
    const d = await res.json();
    if(d.status === 'success') {
      const idx=pending.findIndex(p=>String(p.id)===String(id));
      if(idx!==-1) {
        const entry=pending[idx];
        pushNotif('success', entry.originalId ? 'Edit Approved' : 'Entry Approved', `"${entry.project}" was approved.`, entry.month);
        save();
      }
      await init();
    } else {
      await showAlert('Error approving entry', 'Action Error', 'error');
    }
  } catch(e) {
    await showAlert('Network error', 'Connection Error', 'error');
  }
}
async function rejectEntry(id){
  try {
    const res = await fetch('api/update_entry.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'reject', id: parseInt(id,10) })
    });
    const d = await res.json();
    if(d.status === 'success') {
      const idx=pending.findIndex(p=>String(p.id)===String(id));
      if(idx!==-1) {
        const entry=pending[idx];
        pushNotif('warning', entry.originalId ? 'Edit Rejected' : 'Entry Rejected', `"${entry.project}" was rejected.`, entry.month);
        save();
      }
      await init();
    } else {
      await showAlert('Error rejecting entry', 'Action Error', 'error');
    }
  } catch(e) {
    await showAlert('Network error', 'Connection Error', 'error');
  }
}

// ═══════════════════════════════════════════════════
//  ALLOTMENT EDITOR
// ═══════════════════════════════════════════════════
function toggleAllotmentEdit(){
  if(currentUser&&currentUser.role!=='Admin'&&currentUser.role!=='Supervisor'&&currentUser.role!=='C-Suite')return;
  const modal = document.getElementById('allotmentEditModal');
  const show = !modal.classList.contains('open');
  if(show){
    modal.classList.add('open');
    const content = document.getElementById('allotmentEditModalContent');
    if (content && typeof content.resetDrag === 'function') content.resetDrag();
    document.getElementById('allotmentModalMonthLabel').textContent = currentMonth;
    
    const container = document.getElementById('allotmentInputsContainer');
    container.innerHTML = '';
    PROJECTS.filter(p => PROJECTS_META[p] && PROJECTS_META[p].active === true).forEach(p => {
      const div = document.createElement('div');
      div.style.display = 'flex';
      div.style.alignItems = 'center';
      div.style.justifyContent = 'space-between';
      div.style.fontSize = '0.85rem';
      
      const span = document.createElement('span');
      span.style.color = 'var(--navy)';
      span.style.fontWeight = '600';
      span.style.textAlign = 'left';
      span.style.flex = '1';
      span.style.marginRight = '10px';
      span.style.display = 'inline-flex';
      span.style.alignItems = 'center';
      span.style.gap = '8px';
      
      const cust = PROJECTS_META[p] && PROJECTS_META[p].customer ? ` (${PROJECTS_META[p].customer})` : '';
      const textNode = document.createTextNode(`${p}${cust}`);
      span.appendChild(textNode);
      
      if (currentUser && (currentUser.role === 'Supervisor' || currentUser.role === 'C-Suite')) {
        const reqBtn = document.createElement('button');
        reqBtn.textContent = '+';
        reqBtn.title = 'Request project change from admin';
        reqBtn.style.background = 'none';
        reqBtn.style.border = '1px solid var(--navy)';
        reqBtn.style.borderRadius = '50%';
        reqBtn.style.width = '20px';
        reqBtn.style.height = '20px';
        reqBtn.style.padding = '0';
        reqBtn.style.margin = '0 0 0 8px';
        reqBtn.style.color = 'var(--navy)';
        reqBtn.style.fontSize = '1.1rem';
        reqBtn.style.fontWeight = '800';
        reqBtn.style.lineHeight = '1';
        reqBtn.style.cursor = 'pointer';
        reqBtn.style.display = 'inline-flex';
        reqBtn.style.alignItems = 'center';
        reqBtn.style.justifyContent = 'center';
        reqBtn.style.verticalAlign = 'middle';
        reqBtn.style.transition = 'all var(--transition-fast)';
        reqBtn.onmouseover = () => {
          reqBtn.style.background = 'var(--navy)';
          reqBtn.style.color = '#ffffff';
        };
        reqBtn.onmouseout = () => {
          reqBtn.style.background = 'none';
          reqBtn.style.color = 'var(--navy)';
        };
        reqBtn.onclick = (e) => {
          e.preventDefault();
          openRequestChangeModal(p);
        };
        span.appendChild(reqBtn);
      }
      
      const input = document.createElement('input');
      input.className = 'allotment-input';
      input.type = 'number';
      input.id = 'allotmentInput_' + p.replace(/\s+/g,'_');
      input.min = '0';
      input.max = '999';
      input.step = '0.5';
      input.style.width = '70px';
      input.style.padding = '4px 8px';
      input.style.border = '1.5px solid var(--border)';
      input.style.borderRadius = '5px';
      input.style.textAlign = 'center';
      input.value = state[currentMonth].allotments[p] !== undefined ? state[currentMonth].allotments[p] : 0;
      
      div.appendChild(span);
      div.appendChild(input);
      container.appendChild(div);
    });
  } else {
    modal.classList.remove('open');
  }
}
async function saveAllotment(){
  let changed = [];
  let newValues = {};

  PROJECTS.filter(p => PROJECTS_META[p] && PROJECTS_META[p].active === true).forEach(p => {
    const el = document.getElementById('allotmentInput_' + p.replace(/\s+/g,'_'));
    if(!el) return;
    const val = parseFloat(el.value);
    if(isNaN(val)||val<0) return;
    const old = (state[currentMonth].allotments && state[currentMonth].allotments[p] !== undefined)
                ? state[currentMonth].allotments[p] : 0;
    newValues[p] = val;
    if(val !== old) {
      changed.push(`${p}: ${old}→${val}`);
    }
  });

  try {
    const res = await fetch('api/save_allotment.php', {
      method: 'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({month: currentMonth, allotments: newValues, updated_by: currentUser.username})
    });
    const d = await res.json();
    if(!d.success) {
      await showAlert('Failed to save allotments: ' + (d.message || 'Unknown error'), 'Save Error', 'error');
      return;
    }
    // Update local state immediately so UI reflects the change before init() returns
    if(!state[currentMonth].allotments) state[currentMonth].allotments = {};
    Object.assign(state[currentMonth].allotments, newValues);

    if(changed.length > 0) {
      pushNotif('info','Allotments Updated',`${currentMonth} allotments updated: ` + changed.join(', '),currentMonth);
      save(); // persist notifs
    }
    await init();
  } catch(e) {
    await showAlert("Network error while saving allotments: " + e.message, 'Connection Error', 'error');
  }
  toggleAllotmentEdit();
}

// ═══════════════════════════════════════════════════
//  FORM
// ═══════════════════════════════════════════════════
function toggleAddForm(){
  const form=document.getElementById('addForm');
  const open=form.classList.toggle('open');
  document.getElementById('toggleAddBtn').textContent=open?'✕ Close':'+ Add Entry';
  if(open){
    if(!editingId) {
      clearForm();
      const curProj=document.getElementById('uiProjectFilter').value;
      if(curProj&&curProj!=='NEW_PROJECT') {
        document.getElementById('fProject').value=curProj;
        onProjectSelectChange();
      }
      const vn=document.getElementById('viewerFormNote'),hf=document.getElementById('hoursField');
      // All roles save directly — no pending approval workflow
      vn.style.display='none';
      document.getElementById('saveEntryBtn').textContent='Save Entry';
      hf.style.display='';
    }
  } else {
    clearForm();
  }
}
function clearForm(){
  editingId=null;isHoursOverride=false;
  ['fProject','fService','fDate','fCheckIn','fCheckOut','fStaff','fClient','fNotes'].forEach(id=>document.getElementById(id).value='');
  onProjectSelectChange();
  document.getElementById('fHours').value='';
  document.getElementById('fStatus').value='';
  document.getElementById('overrideNote').style.display='none';
  document.getElementById('staffCountHint').textContent='';
  document.getElementById('calcPreview').classList.remove('show');
  const durValEl=document.getElementById('cpDuration'), durSubEl=document.getElementById('cpDurationSub');
  const totValEl=document.getElementById('cpTotal'), totSubEl=document.getElementById('cpTotalSub');
  if(durValEl){
    durValEl.classList.remove('override');
    durSubEl.textContent='hrs per slot';
    durSubEl.classList.remove('override');
    totValEl.style.color='';
    totValEl.style.fontWeight='';
    totSubEl.textContent='collective hrs';
  }
}
function onProjectSelectChange() {
  const fProject = document.getElementById('fProject');
  const fService = document.getElementById('fService');
  if (!fProject || !fService) return;
  const pName = fProject.value;
  
  const curServiceVal = fService.value;
  fService.innerHTML = '<option value="">— Select Service —</option>';
  
  let servicesList = [];
  if (pName && PROJECTS_META[pName] && PROJECTS_META[pName].services) {
    servicesList = PROJECTS_META[pName].services.split(',').map(s => s.trim()).filter(s => s.length > 0);
  }
  
  // Fall back to all registered services if no project is selected,
  // or if none are specified for the project
  if (servicesList.length === 0 && typeof SERVICES !== 'undefined' && SERVICES) {
    servicesList = SERVICES.map(s => s.service).filter(s => s && s.trim().length > 0);
  }
  
  // Build subscription remaining lookup for the selected project in the current month
  const subCaps = {};
  if (pName && PROJECTS_META[pName] && PROJECTS_META[pName].subscription_hours) {
    PROJECTS_META[pName].subscription_hours.split(',').forEach(part => {
      const subparts = part.trim().split('_');
      if (subparts.length >= 2) {
        const hrs = parseFloat(subparts.pop());
        const svc = subparts.join('_');
        if (!isNaN(hrs)) subCaps[svc] = hrs;
      }
    });
  }
  const monthEntries = (state[currentMonth] && state[currentMonth].entries) ? state[currentMonth].entries : [];

  servicesList.forEach(s => {
    const opt = document.createElement('option');
    opt.value = s;
    const sObj = (typeof SERVICES !== 'undefined' && SERVICES) ? SERVICES.find(x => x.service === s) : null;
    if (sObj && sObj.is_subscription) {
      if (pName && subCaps[s] !== undefined) {
        const used = monthEntries
          .filter(e => e.project === pName && (e.services || '').split(',').map(x => x.trim()).includes(s))
          .reduce((sum, e) => sum + calcHours(e), 0);
        const left = subCaps[s] - used;
        opt.textContent = `${s} — Subscription (${fmtH(left)} / ${fmtH(subCaps[s])} hrs left)`;
      } else {
        opt.textContent = `${s} — Subscription`;
      }
    } else {
      opt.textContent = s;
    }
    fService.appendChild(opt);
  });
  
  if (curServiceVal) {
    fService.value = curServiceVal;
  }
}
function onTimeChange(){if(!isHoursOverride)autoCalcHours();updateCalcPreview();}
function onStaffChange(){
  const staff=document.getElementById('fStaff').value;
  const cnt=countStaff(staff);
  document.getElementById('staffCountHint').textContent=cnt>0?`${cnt} staff member${cnt===1?'':'s'} detected`:'';
  if(!isHoursOverride)autoCalcHours();
  updateCalcPreview();
}
function autoCalcHours(){
  const ci=document.getElementById('fCheckIn').value,co=document.getElementById('fCheckOut').value;
  if(ci&&co){
    const[h1,m1]=ci.split(':').map(Number),[h2,m2]=co.split(':').map(Number);
    const d=Math.round(((h2*60+m2)-(h1*60+m1))/60*100)/100;
    document.getElementById('fHours').value=d>=0?d:'';
  }
}
function onHoursInput(){
  const ci=document.getElementById('fCheckIn').value,co=document.getElementById('fCheckOut').value,hv=document.getElementById('fHours').value;
  if(ci&&co&&hv!==''){
    const[h1,m1]=ci.split(':').map(Number),[h2,m2]=co.split(':').map(Number);
    const auto=Math.round(((h2*60+m2)-(h1*60+m1))/60*100)/100;
    isHoursOverride=parseFloat(hv)!==auto;
  }else{isHoursOverride=false;}
  document.getElementById('overrideNote').style.display=isHoursOverride?'inline':'none';
  updateCalcPreview();
}
function updateCalcPreview(){
  const ci=document.getElementById('fCheckIn').value,co=document.getElementById('fCheckOut').value;
  const staff=document.getElementById('fStaff').value;
  const cnt=countStaff(staff);
  const preview=document.getElementById('calcPreview');
  if(!ci||!co){preview.classList.remove('show');return;}
  const[h1,m1]=ci.split(':').map(Number),[h2,m2]=co.split(':').map(Number);
  const dur=Math.round(((h2*60+m2)-(h1*60+m1))/60*100)/100;
  if(dur<=0){preview.classList.remove('show');return;}
  const hRaw=document.getElementById('fHours').value;
  const hVal=hRaw!==''?parseFloat(hRaw):dur;
  
  const finalDur = isHoursOverride ? hVal : dur;
  const finalTot = cnt > 0 ? Math.round(finalDur * cnt * 100) / 100 : finalDur;
  
  const durValEl=document.getElementById('cpDuration'), durSubEl=document.getElementById('cpDurationSub');
  const totValEl=document.getElementById('cpTotal'), totSubEl=document.getElementById('cpTotalSub');

  durValEl.textContent=fmtH(finalDur);
  document.getElementById('cpStaff').textContent=cnt>0?cnt:'—';
  totValEl.textContent=fmtH(finalTot);

  if(isHoursOverride){
    durValEl.classList.add('override');
    durSubEl.textContent='override';
    durSubEl.classList.add('override');
    totValEl.style.color='var(--red)';
    totValEl.style.fontWeight='700';
    totSubEl.textContent='manual total';
  }else{
    durValEl.classList.remove('override');
    durSubEl.textContent='hrs per slot';
    durSubEl.classList.remove('override');
    totValEl.style.color='';
    totValEl.style.fontWeight='';
    totSubEl.textContent='collective hrs';
  }
  preview.classList.add('show');
}
async function addEntry(){
  const project=document.getElementById('fProject').value.trim();
  const date=document.getElementById('fDate').value;
  const checkIn=document.getElementById('fCheckIn').value;
  const checkOut=document.getElementById('fCheckOut').value;
  const staff=document.getElementById('fStaff').value.trim();
  const client=document.getElementById('fClient').value.trim();
  const status=document.getElementById('fStatus').value;
  const hRaw=document.getElementById('fHours').value;
  const hours=hRaw!==''?parseFloat(hRaw):null;
  const notes=document.getElementById('fNotes').value.trim();
  const service=document.getElementById('fService').value || '';
  if(!project){await showAlert('Please select a project.', 'Validation Error', 'error');return;}
  if(document.getElementById('fService').options.length > 1 && !service){await showAlert('Please select a service.', 'Validation Error', 'error');return;}
  if(!date){await showAlert('Please select a date.', 'Validation Error', 'error');return;}

  const entryId = editingId || uid();
  const isAdminEdit = editingId && currentUser.role === 'Admin';
  
  const payload = {
    id: editingId || null, project, date, checkIn, checkOut, staff, client, status, 
    hoursOverride: isHoursOverride ? (hRaw!==''?parseFloat(hRaw):null) : null, 
    notes,
    services: service,
    action: editingId ? 'update' : 'create',
    submittedBy: currentUser.username
  };

  try {
    const res = await fetch('api/save_entry.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const d = await res.json();
    if(d.success) {
      pushNotif('success', editingId ? 'Entry Updated' : 'Entry Added', `"${project}" has been saved.`, null);
      if(isHoursOverride) pushNotif('warning','Hours Overridden',`Hours for "${project}" were manually set to ${hours}h.`, null);
      await init();
      
      const dp = date.split('-');
      if(dp.length===3) {
         currentMonth = MONTHS[parseInt(dp[1], 10) - 1];
         buildTabs();
         renderMonth();
      }

      toggleAddForm();
      showSuccessModal();
    } else {
      await showAlert('Error saving entry: ' + (d.message || 'Unknown error'), 'Save Error', 'error');
      if(d.error) console.error(d.error);
    }
  } catch(e) {
    await showAlert('Communication error while saving entry.', 'Connection Error', 'error');
  }
}
function showSuccessModal(){
  document.getElementById('successModal').classList.add('open');
}
function closeSuccessModal(){
  document.getElementById('successModal').classList.remove('open');
}
function editEntry(id){
  const e=state[currentMonth].entries.find(x=>String(x.id)===String(id));if(!e)return;
  const isEmployee = currentUser && (currentUser.role === 'Employee' || currentUser.role === 'employee');
  if (isEmployee && e.submitted_by !== currentUser.username) {
    showAlert("You can only edit your own entries.", "Permission Denied", "error");
    return;
  }
  editingId=id;isHoursOverride=e.hoursOverride !== null && e.hoursOverride !== undefined && e.hoursOverride > 0;
  // Populate form fields
  document.getElementById('fProject').value=e.project;
  onProjectSelectChange();
  document.getElementById('fService').value=e.services||'';
  document.getElementById('fDate').value=e.date;
  document.getElementById('fCheckIn').value=e.checkIn||'';
  document.getElementById('fCheckOut').value=e.checkOut||'';
  document.getElementById('fStaff').value=e.staff||'';
  document.getElementById('fClient').value=e.client||'';
  document.getElementById('fStatus').value=e.status||'';
  document.getElementById('fHours').value=e.hoursOverride!==null&&e.hoursOverride!==undefined?e.hoursOverride:'';
  document.getElementById('fNotes').value=e.notes||'';
  document.getElementById('overrideNote').style.display=isHoursOverride?'inline':'none';
  // Configure form for role
  const vn=document.getElementById('viewerFormNote');
  const hf=document.getElementById('hoursField');
  // All roles edit directly — no pending approval workflow
  vn.style.display='none';
  document.getElementById('saveEntryBtn').textContent='Save Changes';
  hf.style.display='';
  onStaffChange();updateCalcPreview();
  const form=document.getElementById('addForm');form.classList.add('open');
  document.getElementById('toggleAddBtn').textContent='✕ Close';
  form.scrollIntoView({behavior:'smooth',block:'nearest'});
}

// ═══════════════════════════════════════════════════
//  DELETE
// ═══════════════════════════════════════════════════
function openDeleteModal(id){deleteTarget=id;document.getElementById('deleteMonthLabel').textContent=currentMonth;document.getElementById('deleteModal').classList.add('open');}
function closeDeleteModal(){deleteTarget=null;document.getElementById('deleteModal').classList.remove('open');}
async function confirmDelete(){
  if(!deleteTarget)return;
  
  const idToDel = deleteTarget;
  const e=state[currentMonth].entries.find(x=>String(x.id)===String(idToDel));
  
  const isEmployee = currentUser && (currentUser.role === 'Employee' || currentUser.role === 'employee');
  if (e && isEmployee && e.submitted_by !== currentUser.username) {
    await showAlert("You can only delete your own entries.", "Permission Denied", "error");
    closeDeleteModal();
    return;
  }
  
  const name=e?e.project:'Entry';
  try {
    const res = await fetch('api/update_entry.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'delete', id: parseInt(idToDel,10) })
    });
    const d = await res.json();
    if(d.status === 'success') {
      if(d.affected > 0) {
        pushNotif('warning','Entry Deleted',`"${name}" was deleted from ${currentMonth}.`,currentMonth);
        save();
        closeDeleteModal();
        await init();
      } else {
        await showAlert('Record not found. The item may have already been deleted.', 'Delete Warning', 'error');
        closeDeleteModal();
        await init();
      }
    } else {
      await showAlert('Error: ' + (d.message || 'Unknown server error.'), 'Delete Error', 'error');
    }
  } catch(err) {
    console.error('Delete Error:', err);
    await showAlert('Network error while deleting entry.', 'Connection Error', 'error');
  }
}

// ═══════════════════════════════════════════════════
//  EXPORT
// ═══════════════════════════════════════════════════
function openExportModal(){
  document.getElementById('exportModal').classList.add('open');
  exportType='csv';
  selectExportType('csv');
  // Populate month dropdown
  const mSel = document.getElementById('exportMonth');
  if(mSel) {
    mSel.innerHTML = '<option value="">All Months</option>' + MONTHS.map(m => `<option value="${m}"${m===currentMonth?' selected':''}>${m}</option>`).join('');
  }
  // Populate service dropdown
  const sSel = document.getElementById('exportService');
  if(sSel) {
    sSel.innerHTML = '<option value="">All Services</option>' + SERVICES.map(s => `<option value="${esc(s.service)}">${esc(s.service)}</option>`).join('');
  }
}
function closeExportModal(){document.getElementById('exportModal').classList.remove('open');}
function selectExportType(t){
  exportType=t;
  const btnCSV = document.getElementById('exportBtnCSV');
  const btnPDF = document.getElementById('exportBtnPDF');
  if(btnCSV) btnCSV.classList.toggle('selected',t==='csv');
  if(btnPDF) btnPDF.classList.toggle('selected',t==='pdf');
}
function getFilteredData(){
  const sp = document.getElementById('exportProject').value;
  const sm = document.getElementById('exportMonth')?.value || '';
  const ss = document.getElementById('exportService')?.value || '';
  const months = sm ? [sm] : MONTHS;
  return months.map(m=>{
    let elist=[...(state[m]?.entries||[])];
    if(sp) elist=elist.filter(e=>e.project===sp);
    if(ss) {
      elist=elist.filter(e=>{
        const entryServices = (e.services || '').split(',').map(x=>x.trim());
        if (entryServices.includes(ss)) return true;
        const projServices = (PROJECTS_META[e.project]?.services || '').split(',').map(x=>x.trim());
        return projServices.includes(ss);
      });
    }
    elist.sort((a,b)=>{
      if (!sp) {
        const serviceA = (a.services || '').trim();
        const serviceB = (b.services || '').trim();
        if(serviceA !== serviceB) return serviceA.localeCompare(serviceB);
      }
      if(a.project !== b.project) return a.project.localeCompare(b.project);
      return new Date(a.date) - new Date(b.date);
    });

    // Calculate running subscription remaining balances for this month (resets each month)
    const subHoursRemaining = {}; // project -> { serviceName -> remainingHours }
    PROJECTS.forEach(p => {
      const meta = PROJECTS_META[p] || {};
      subHoursRemaining[p] = {};
      const subscriptionHours = meta.subscription_hours || '';
      if (subscriptionHours) {
        subscriptionHours.split(',').forEach(part => {
          const subparts = part.trim().split('_');
          if (subparts.length >= 2) {
            const hours = parseFloat(subparts.pop());
            const service = subparts.join('_');
            subHoursRemaining[p][service] = hours;
          }
        });
      }
    });

    elist.forEach(e => {
      const pName = e.project || '';
      const entryService = (e.services || '').trim();
      const billed = calcHours(e);
      
      let subValStr = '—';
      if (subHoursRemaining[pName] && subHoursRemaining[pName][entryService] !== undefined) {
        subHoursRemaining[pName][entryService] -= billed;
        subValStr = subHoursRemaining[pName][entryService].toFixed(2);
      }
      e.subRemaining = subValStr;
    });

    const allotments = state[m]?.allotments || {};
    const activeProjects = sp ? [sp] : getActiveProjectsForMonth(m);
    const allotment = activeProjects.reduce((s,p)=>s+(allotments[p] !== undefined ? allotments[p] : 0),0);
    return{month:m,allotment,allotments,entries:elist};
  });
}
function runExport(){
  if(exportType==='xlsx')exportToXLSX();
  else if(exportType==='csv')exportToCSV();
  else exportToPDF();
  closeExportModal();
}

function exportToCSV() {
  const data = getFilteredData();
  const sp = document.getElementById('exportProject').value;
  const sm = document.getElementById('exportMonth')?.value || '';
  const ss = document.getElementById('exportService')?.value || '';
  const dateStr = new Date().toISOString().split('T')[0];
  let fn = sm ? `Interval_${sm}_2026` : `Interval_2026`;
  if(sp) fn += `_${sp}`;
  if(ss) fn += `_${ss.replace(/\s+/g, '_')}`;
  fn += `_${dateStr}.csv`;

  const headers = ["Project", "Services", "Date", "Check In", "Check Out", "Staff", "# Staff", "Client", "Duration", "Hours Allotted", "Subscription Hours Used", "Total Hours Used", "Status", "Notes"];
  let csv = headers.join(",") + "\n";

  data.forEach(m => {
    m.entries.forEach(e => {
      const pAllot = m.allotments[e.project] !== undefined ? m.allotments[e.project] : 0;
      
      const entryServices = (e.services || '').split(',').map(x => x.trim());
      const isSub = entryServices.some(sName => {
        const sObj = SERVICES.find(x => x.service === sName);
        return sObj && !!sObj.is_subscription;
      });
      
      const billedHours = calcHours(e);
      const subHoursUsed = isSub ? billedHours : 0.00;

      const row = [
        e.project || "",
        e.services || "",
        e.date || "",
        fmt12(e.checkIn),
        fmt12(e.checkOut),
        e.staff || "",
        countStaff(e.staff),
        e.client || "",
        calcDuration(e).toFixed(2),
        pAllot.toFixed(2),
        subHoursUsed.toFixed(2),
        billedHours.toFixed(2),
        e.status || "",
        (e.notes || "").replace(/"/g, '""')
      ];
      csv += row.map(v => `"${v}"`).join(",") + "\n";
    });
  });

  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = fn;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
  pushNotif('success', 'CSV Exported', `"${fn}" has been downloaded.`, null);
}

function exportToXLSX(){
  const sp = document.getElementById('exportProject').value;
  const sm = document.getElementById('exportMonth')?.value || '';
  const ss = document.getElementById('exportService')?.value || '';
  const dateStr = new Date().toISOString().split('T')[0];
  let fn = sm ? `Interval_${sm}_2026` : `Interval_2026`;
  if(sp) fn += `_${sp}`;
  if(ss) fn += `_${ss.replace(/\s+/g, '_')}`;
  fn += `_${dateStr}`;
  if(!fn.endsWith('.xlsx'))fn+='.xlsx';
  const CLAFLIN_B64 = 'iVBORw0KGgoAAAANSUhEUgAAAMAAAADACAYAAABS3GwHAAACOklEQVR4nOzaMRECURAFweUADYTEWEEJErBNQkZ9DJyCm+70xVO1wW4DYdtAmABIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIuwwc3eN5v/62294kAA7vPPOe83rtbU4g0gRAmgBIEwBpAiBNAKQJgDQBkCYA0gRAmgBIEwBpnuE4vNOa75r12d0GwpxApAmANAGQJgDSBEDaHwAA//+FneC7AAAABklEQVQDABhcCf1Up/YiAAAAAElFTkSuQmCC';

  const months_payload=getFilteredData().map(({month,allotment,allotments,entries})=>{
    entries=entries||[];
    let projectRunning={};
    const elist=entries.map(e=>{
      const dur=calcDuration(e),sc=countStaff(e.staff),billed=calcHours(e);
      const pName = e.project||'';
      if(!projectRunning[pName]) projectRunning[pName]=0;
      projectRunning[pName]+=billed;
      const pAllot = allotments && allotments[pName] !== undefined ? allotments[pName] : 0;
      return{
        project:pName,date:e.date||'',
        checkIn:fmt12(e.checkIn),checkOut:fmt12(e.checkOut),
        staff:e.staff||'',numStaff:sc,client:e.client||'',
        duration:dur,billedHours:billed,
        hoursRemaining:+(pAllot-projectRunning[pName]).toFixed(2),
        subscriptionAllotment:e.subRemaining || '—',
        status:e.status||'',notes:e.notes||''
      };
    });
    return{month,allotment,entries:elist};
  });

  const payload={logo_b64:CLAFLIN_B64,filename:fn,months:months_payload};

  // ── Try Python server first ─────────────────────────
  fetch('http://localhost:8766/generate?cb='+Date.now(),{
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify(payload)
  })
  .then(r=>{
    if(!r.ok)throw new Error('Server error '+r.status);
    return r.blob();
  })
  .then(blob=>{
    // Force correct MIME type so Chrome respects the .xlsx extension
    const xlsxBlob=new Blob([blob],{type:'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'});
    const safeFn=fn.endsWith('.xlsx')?fn:fn+'.xlsx';
    const url=URL.createObjectURL(xlsxBlob);
    const a=document.createElement('a');
    a.href=url;a.download=safeFn;document.body.appendChild(a);a.click();document.body.removeChild(a);
    setTimeout(()=>URL.revokeObjectURL(url),2000);
    pushNotif('success','Excel Exported',`"${safeFn}" downloaded with logo and full formatting (server mode).`,null);
  })
  .catch(()=>{
    // ── SheetJS fallback (no logo, but styled) ──────────
    _exportXLSX_SheetJS(fn,months_payload);
  });
}

function _exportXLSX_SheetJS(fn,months_payload){
  const TEAL="008080",WHT="FFFFFF",ALT1="D5E8F0",ALT2="FFFFFF",GRN="A9DFBF",RED="F5B7B1",AMB="FAD7A0",BLK="000000";
  const hdrFont={name:"Calibri",bold:true,sz:10,color:{rgb:WHT}};
  const hdrFill={patternType:"solid",fgColor:{rgb:TEAL}};
  const hdrAlign={horizontal:"center",vertical:"center",wrapText:true};
  const hdrBorder={top:{style:"thin",color:{rgb:WHT}},bottom:{style:"thin",color:{rgb:WHT}},left:{style:"thin",color:{rgb:WHT}},right:{style:"thin",color:{rgb:WHT}}};
  const datBorder={top:{style:"thin",color:{rgb:"CCCCCC"}},bottom:{style:"thin",color:{rgb:"CCCCCC"}},left:{style:"thin",color:{rgb:"CCCCCC"}},right:{style:"thin",color:{rgb:"CCCCCC"}}};
  function hc(v){return{v,t:'s',s:{font:hdrFont,fill:hdrFill,alignment:hdrAlign,border:hdrBorder}};}
  function dc(v,ri,al,nf,bold,fillOverride){
    const fg=fillOverride||(ri%2===0?ALT1:ALT2);
    const s={font:{name:"Calibri",sz:10,bold:!!bold,color:{rgb:BLK}},fill:{patternType:"solid",fgColor:{rgb:fg}},alignment:{horizontal:al||"left",vertical:"center",wrapText:true},border:datBorder};
    if(nf)s.numFmt=nf;
    const t=typeof v==='number'?'n':v instanceof Date?'d':'s';
    return{v,t,s};
  }
  function hrsRemFill(v){return v<0?RED:GRN;}
  function statusFill(s){return null;}
  function lc(v,sz,bold,col,al,nf){
    const s={font:{name:"Calibri",sz:sz||10,bold:!!bold,color:{rgb:col||BLK}},alignment:{horizontal:al||"left",vertical:"center"}};
    if(nf)s.numFmt=nf;
    return{v,t:typeof v==='number'?'n':'s',s};
  }
  const wb={SheetNames:[],Sheets:{}};
  months_payload.forEach(({month,allotment,entries})=>{
    const totB=entries.reduce((s,e)=>s+(+e.billedHours||0),0);
    const remT=allotment-totB;
    const ws={};
    function SC(r,c,cell){ws[XLSX.utils.encode_cell({r,c})]=cell;}
    ws['!cols']=[{wch:16},{wch:11},{wch:10},{wch:11},{wch:20},{wch:14},{wch:22},{wch:17},{wch:13},{wch:18},{wch:16},{wch:16},{wch:50}];
    ws['!rows']=[{hpt:20},{hpt:26},{hpt:20},{hpt:10},{hpt:32}];
    // Stats
    SC(0,8,lc("Monthly Allotment:",10,true,"1B4F72","right"));
    SC(0,9,{v:allotment,t:'n',s:{font:{name:"Calibri",sz:11,bold:true,color:{rgb:BLK}},alignment:{horizontal:"center",vertical:"center"},numFmt:"0.00"}});
    SC(1,3,{v:"BY CLAFLIN A.L.M",t:'s',s:{font:{name:"Calibri",sz:16,bold:true,color:{rgb:"1B4F72"}},alignment:{horizontal:"center",vertical:"center"}}});
    SC(1,8,lc("TOTAL HOURS USED:",10,true,"1B4F72","right"));
    SC(1,9,{v:totB,t:'n',s:{font:{name:"Calibri",sz:11,bold:true,color:{rgb:BLK}},alignment:{horizontal:"center",vertical:"center"},numFmt:"0.00"}});
    SC(2,8,lc("REMAINING:",10,true,"1B4F72","right"));
    SC(2,9,{v:remT,t:'n',s:{font:{name:"Calibri",sz:11,bold:true,color:{rgb:BLK}},fill:{patternType:"solid",fgColor:{rgb:remT<0?RED:GRN}},alignment:{horizontal:"center",vertical:"center"},numFmt:"0.00"}});
    // Col headers (13 cols)
    ["Project","Date","Check In","Check Out","Staff Attended","Number of Staff","Client Contact","Session Duration","Billed Hours","Subscription Allotment","Hours Remaining","Status","Work Details/Notes"]
      .forEach((h,i)=>SC(4,i,hc(h)));
    // Data
    entries.forEach((e,idx)=>{
      const rn=5+idx,ri=idx;
      const rem=e.hoursRemaining !== undefined ? e.hoursRemaining : 0;
      let dv=e.date;
      try{const p=e.date.split('/');if(p.length===3)dv=new Date(+p[2],+p[0]-1,+p[1]);}catch(x){}
      SC(rn,0,dc(e.project||'',ri,"center"));
      SC(rn,1,{v:dv,t:'d',s:{...dc('',ri,"center","M/D/YYYY").s}});
      SC(rn,2,dc(e.checkIn||'',ri,"center"));
      SC(rn,3,dc(e.checkOut||'',ri,"center"));
      SC(rn,4,dc(e.staff||'',ri,"center"));
      SC(rn,5,dc(+e.numStaff||0,ri,"center","0"));
      SC(rn,6,dc(e.client||'',ri,"center"));
      SC(rn,7,dc(+e.duration||0,ri,"center","0.00"));
      SC(rn,8,dc(+e.billedHours||0,ri,"center","0.00"));
      SC(rn,9,dc(e.subscriptionAllotment||'—',ri,"center"));
      SC(rn,10,dc(rem,ri,"center","0.00",true,hrsRemFill(rem)));
      SC(rn,11,dc(e.status||'',ri,"center",null,false,statusFill(e.status)));
      SC(rn,12,dc(e.notes||'',ri,"left"));
      ws['!rows'].push({hpt:32});
    });
    ws['!merges']=[{s:{r:1,c:3},e:{r:1,c:7}}];
    ws['!ref']=XLSX.utils.encode_range({s:{r:0,c:0},e:{r:4+Math.max(entries.length,1),c:12}});
    wb.SheetNames.push(month);wb.Sheets[month]=ws;
  });
  const safeFn2=fn.endsWith('.xlsx')?fn:fn+'.xlsx';
  XLSX.writeFile(wb,safeFn2,{cellStyles:true,bookType:'xlsx'});
  pushNotif('success','Excel Exported',`"${safeFn2}" downloaded (styled, no logo — run xlsx_server.py for logo version).`,null);
}

async function exportToPDF(){
  const CLAFLIN_LOGO = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjM3IDIwIDk1MCA5NTAiIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPg0KICA8IS0tIENsb2NrIE91dGVyIFJpbmcgLS0+DQogIDxjaXJjbGUgY3g9IjUxMiIgY3k9IjIwMCIgcj0iMTUwIiBmaWxsPSIjMDUyOTRCIiAvPg0KICANCiAgPCEtLSBDbG9jayBGYWNlIC0tPg0KICA8Y2lyY2xlIGN4PSI1MTIiIGN5PSIyMDAiIHI9IjEyMCIgZmlsbD0iI0ZGRkZGRiIgLz4NCiAgDQogIDwhLS0gQ2xvY2sgVGlja3MgLS0+DQogIDxnIHN0cm9rZT0iIzA1Mjk0QiIgc3Ryb2tlLXdpZHRoPSIxMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIj4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIC8+DQogICAgPGxpbmUgeDE9IjUxMiIgeTE9Ijg4IiB4Mj0iNTEyIiB5Mj0iMTA4IiB0cmFuc2Zvcm09InJvdGF0ZSgzMCwgNTEyLCAyMDApIiAvPg0KICAgIDxsaW5lIHgxPSI1MTIiIHkxPSI4OCIgeDI9IjUxMiIgeTI9IjEwOCIgdHJhbnNmb3JtPSJyb3RhdGUoNjAsIDUxMiwgMjAwKSIgLz4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIHRyYW5zZm9ybT0icm90YXRlKDkwLCA1MTIsIDIwMCkiIC8+DQogICAgPGxpbmUgeDE9IjUxMiIgeTE9Ijg4IiB4Mj0iNTEyIiB5Mj0iMTA4IiB0cmFuc2Zvcm09InJvdGF0ZSgxMjAsIDUxMiwgMjAwKSIgLz4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIHRyYW5zZm9ybT0icm90YXRlKDE1MCwgNTEyLCAyMDApIiAvPg0KICAgIDxsaW5lIHgxPSI1MTIiIHkxPSI4OCIgeDI9IjUxMiIgeTI9IjEwOCIgdHJhbnNmb3JtPSJyb3RhdGUoMTgwLCA1MTIsIDIwMCkiIC8+DQogICAgPGxpbmUgeDE9IjUxMiIgeTE9Ijg4IiB4Mj0iNTEyIiB5Mj0iMTA4IiB0cmFuc2Zvcm09InJvdGF0ZSgyMTAsIDUxMiwgMjAwKSIgLz4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIHRyYW5zZm9ybT0icm90YXRlKDI0MCwgNTEyLCAyMDApIiAvPg0KICAgIDxsaW5lIHgxPSI1MTIiIHkxPSI4OCIgeDI9IjUxMiIgeTI9IjEwOCIgdHJhbnNmb3JtPSJyb3RhdGUoMjcwLCA1MTIsIDIwMCkiIC8+DQogICAgPGxpbmUgeDE9IjUxMiIgeTE9Ijg4IiB4Mj0iNTEyIiB5Mj0iMTA4IiB0cmFuc2Zvcm09InJvdGF0ZSgzMDAsIDUxMiwgMjAwKSIgLz4NCiAgICA8bGluZSB4MT0iNTEyIiB5MT0iODgiIHgyPSI1MTIiIHkyPSIxMDgiIHRyYW5zZm9ybT0icm90YXRlKDMzMCwgNTEyLCAyMDApIiAvPg0KICA8L2c+DQogIA0KICA8IS0tIENsb2NrIEhhbmRzIC0tPg0KICA8IS0tIEhvdXIgaGFuZCBwb2ludGluZyB0byAxMCBvJ2Nsb2NrIC0tPg0KICA8bGluZSB4MT0iNTEyIiB5MT0iMjAwIiB4Mj0iNTEyIiB5Mj0iMTM1IiBzdHJva2U9IiMwNTI5NEIiIHN0cm9rZS13aWR0aD0iMTYiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgdHJhbnNmb3JtPSJyb3RhdGUoLTYwLCA1MTIsIDIwMCkiIC8+DQogIDwhLS0gTWludXRlIGhhbmQgcG9pbnRpbmcgdG8gMiBvJ2Nsb2NrIC0tPg0KICA8bGluZSB4MT0iNTEyIiB5MT0iMjAwIiB4Mj0iNTEyIiB5Mj0iMTEwIiBzdHJva2U9IiMwNTI5NEIiIHN0cm9rZS13aWR0aD0iMTIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgdHJhbnNmb3JtPSJyb3RhdGUoNjAsIDUxMiwgMjAwKSIgLz4NCiAgDQogIDwhLS0gQ2VudGVyIENhcCAtLT4NCiAgPGNpcmNsZSBjeD0iNTEyIiBjeT0iMjAwIiByPSIxNSIgZmlsbD0iIzA1Mjk0QiIgLz4NCiAgDQogIDwhLS0gU2xhYiBTZXJpZiAnaScgQm9keSAtLT4NCiAgPCEtLSBTdGVtIC0tPg0KICA8cmVjdCB4PSI0MDIiIHk9IjQxMCIgd2lkdGg9IjIyMCIgaGVpZ2h0PSI0NjAiIGZpbGw9IiMwNTI5NEIiIC8+DQogIDwhLS0gVG9wIExlZnQgU2VyaWYgRmxhZyAtLT4NCiAgPHJlY3QgeD0iMjgyIiB5PSI0MTAiIHdpZHRoPSIxMjAiIGhlaWdodD0iNzAiIGZpbGw9IiMwNTI5NEIiIC8+DQogIDwhLS0gQm90dG9tIFNlcmlmIEJhc2UgLS0+DQogIDxyZWN0IHg9IjIzMiIgeT0iODcwIiB3aWR0aD0iNTYwIiBoZWlnaHQ9IjcwIiBmaWxsPSIjMDUyOTRCIiAvPg0KPC9zdmc+DQo=';
  const data=getFilteredData();
  const sm = document.getElementById('exportMonth')?.value || '';
  const ss = document.getElementById('exportService')?.value || '';
  const title='By Claflin A.L.M' + (sm ? ` — ${sm}` : ' — Full Report') + (ss ? ` — ${ss}` : '');
  let html=`<!DOCTYPE html><html><head><title>${title}</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Calibri,Arial,sans-serif;color:#12233a;font-size:10pt;background:white}
.page{padding:20px 24px 30px}
.top-header{display:flex;align-items:flex-start;margin-bottom:10px;padding-bottom:10px;border-bottom:2px solid #1B4F72}
.logo-wrap{width:88px;flex-shrink:0;margin-right:18px}
.logo-wrap img{width:80px;height:72px;object-fit:contain}
.title-block{flex:1}
.title-block h1{font-size:17pt;font-weight:bold;color:#1B4F72;margin-bottom:2px;letter-spacing:.01em}
.title-block .sub{font-size:8pt;color:#5a6a7a;margin-top:3px}
.stats-block{min-width:190px;text-align:right}
.stats-block table{margin-left:auto;border-collapse:collapse;font-size:9pt}
.stats-block .lbl{font-weight:bold;color:#1B4F72;text-align:right;padding:2px 6px;font-size:8pt;letter-spacing:.04em}
.stats-block .val{font-weight:bold;text-align:center;padding:2px 10px;min-width:55px}
.stats-block .val.green{background:#A9DFBF;border-radius:3px}
.stats-block .val.red{background:#FADBD8;color:#c0392b;border-radius:3px}
.month-block{margin-bottom:28px;page-break-inside:avoid}
.month-title{font-size:11pt;font-weight:bold;color:#1B4F72;border-bottom:1px solid #1B4F72;padding-bottom:3px;margin-bottom:8px;margin-top:16px}
table.data{width:100%;border-collapse:collapse;font-size:8pt}
table.data th{background:#1B4F72;color:white;padding:5px 7px;text-align:center;font-weight:bold;font-size:7.5pt;border:1px solid white;white-space:nowrap}
table.data th.left{text-align:left}
table.data td{padding:5px 7px;border:1px solid #ccc;vertical-align:top}
table.data tr.alt td{background:#D5E8F0}
table.data tr.wht td{background:#FFFFFF}
table.data td.ctr{text-align:center}
table.data td.grn{background:#A9DFBF;font-weight:bold;text-align:center}
table.data td.ovr{color:#e74c3c;font-weight:700;text-align:center}
table.data td.exceeded-rem{background:#FADBD8;color:#c0392b;font-weight:bold;text-align:center}
table.data td.notes{font-size:7.5pt}
.empty{text-align:center;color:#888;font-style:italic;padding:14px}
@media print{.page{padding:10px 14px}body{font-size:9pt}.month-block{page-break-inside:avoid}}
</style></head><body><div class="page">`;

  // Top header (once, or per month page)
  data.forEach(({month,allotment,allotments,entries},mIdx)=>{
    entries=entries||[];
    allotment=(allotment!==undefined&&allotment!==null)?allotment:0;
    const tu=entries.reduce((s,e)=>s+calcHours(e),0);
    const re=allotment-tu;
    html+=`<div class="month-block">
    <div class="top-header">
      <div class="logo-wrap"><img src="${CLAFLIN_LOGO}" alt="Interval Logo"></div>
      <div class="title-block">
        <h1>BY CLAFLIN A.L.M</h1>
        <div class="sub">Month: ${month} &nbsp;·&nbsp; Generated: ${getESTDate().toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'})}</div>
      </div>
      <div class="stats-block"><table>
        <tr><td class="lbl">Monthly Allotment:</td><td class="val">${allotment}</td></tr>
        <tr><td class="lbl">TOTAL HOURS USED:</td><td class="val">${(+tu).toFixed(2)}</td></tr>
        <tr><td class="lbl">REMAINING:</td><td class="val ${re < 0 ? 'red' : 'green'}">${(+re).toFixed(2)}</td></tr>
      </table></div>
    </div>
    <table class="data"><thead><tr>
      <th class="left">Project</th><th>Services</th><th>Date</th><th>Check In</th><th>Check Out</th>
      <th>Staff Attended</th><th>Number<br>of Staff</th><th>Client Contact</th>
      <th>Session<br>Duration</th><th>Billed<br>Hours</th><th>Subscription<br>Allotment</th><th>Status</th><th>Hours<br>Remaining</th>
      <th class="left">Work Details/Notes</th>
    </tr></thead><tbody>`;
    if(!entries.length){html+=`<tr><td colspan="14" class="empty">No entries for ${month}</td></tr>`;}
    else{
      let projectRunning = {};
      entries.forEach((e,i)=>{
        const dur=calcDuration(e),sc=countStaff(e.staff),h=calcHours(e);
        const pName = e.project || '';
        if(!projectRunning[pName]) projectRunning[pName] = 0;
        projectRunning[pName] += h;
        const pAllot = allotments && allotments[pName] !== undefined ? allotments[pName] : 0;
        const r = pAllot - projectRunning[pName];
        const rc=i%2===0?'alt':'wht';
        const dc=e.hoursOverride?' ovr':'';
        const statusMap={'Planned':'#05294B','In Progress':'#92400e','Completed':'#065f46','On Hold':'#9d174d','Cancelled':'#991b1b'};
        const statusBg={'Planned':'#e8eef6','In Progress':'#fef3c7','Completed':'#d1fae5','On Hold':'#fce7f3','Cancelled':'#fee2e2'};
        const sc2=e.status||'';
        const stStyle=sc2?`background:${statusBg[sc2]||'#f3f4f6'};color:${statusMap[sc2]||'#333'};padding:2px 7px;border-radius:10px;font-size:7pt;font-weight:700;white-space:nowrap;text-transform:uppercase;letter-spacing:.04em`:'color:#888';
        const cust = PROJECTS_META[pName] && PROJECTS_META[pName].customer ? ` (${PROJECTS_META[pName].customer})` : '';
        html+=`<tr class="${rc}">
          <td><strong>${esc(pName)}${esc(cust)}</strong></td>
          <td>${esc(e.services || '—')}</td>
          <td class="ctr">${fmtDate(e.date)}</td>
          <td class="ctr">${fmt12(e.checkIn)}</td>
          <td class="ctr">${fmt12(e.checkOut)}</td>
          <td class="ctr">${esc(e.staff)}</td>
          <td class="ctr">${sc||'—'}</td>
          <td>${esc(e.client)}</td>
          <td class="ctr${dc}">${(+dur).toFixed(2)}</td>
          <td class="ctr">${(+h).toFixed(2)}</td>
          <td class="ctr">${esc(e.subRemaining || '—')}</td>
          <td class="ctr"><span style="${stStyle}">${esc(sc2)||'—'}</span></td>
          <td class="${r < 0 ? 'exceeded-rem' : 'grn'}">${(+r).toFixed(2)}</td>
          <td class="notes">${esc(e.notes)}</td>
        </tr>`;
      });
    }
    html+=`</tbody></table></div>`;
    if(mIdx<data.length-1)html+=`<div style="page-break-after:always"></div>`;
  });
  html+=`</div></body></html>`;
  const w=window.open('','_blank','width=1100,height=800');
  if(!w){await showAlert('Please allow popups to generate PDF.', 'PDF Export Error', 'error');return;}
  w.document.write(html);w.document.close();
  setTimeout(()=>{w.focus();w.print();},500);
  pushNotif('success','PDF Exported','PDF print dialog opened with logo and full formatting.',null);
}

let selectedAdminProject = '';

function onEditProjectsClick() {
  if (currentUser && (currentUser.role === 'Admin' || currentUser.role === 'Supervisor' || currentUser.role === 'C-Suite')) {
    openAdminProjectManagerModal();
  }
}

function openAdminProjectManagerModal() {
  selectedAdminProject = '';
  document.getElementById('apmSearch').value = '';
  
  // Hide form, show placeholder
  document.getElementById('apmEditForm').style.display = 'none';
  document.getElementById('apmEditPlaceholder').style.display = 'flex';
  
  document.getElementById('adminProjectManagerModal').classList.add('open');
  const content = document.getElementById('adminProjectManagerModalContent');
  if (content && typeof content.resetDrag === 'function') content.resetDrag();
  renderAdminProjectCards();
}

function closeAdminProjectManagerModal() {
  document.getElementById('adminProjectManagerModal').classList.remove('open');
}

function renderAdminProjectCards() {
  const list = document.getElementById('apmProjectsList');
  list.innerHTML = '';
  const searchVal = document.getElementById('apmSearch').value.toLowerCase().trim();
  
  PROJECTS.filter(p => PROJECTS_META[p] && PROJECTS_META[p].active === true).forEach(p => {
    const meta = PROJECTS_META[p] || {};
    const cust = meta.customer || '';
    const createdBy = meta.created_by || 'System';
    const assigned = meta.assigned || '';
    
    // Search filter by project name or assigned user
    const matchesName = p.toLowerCase().includes(searchVal);
    const matchesUser = assigned.toLowerCase().includes(searchVal);
    
    if (searchVal && !matchesName && !matchesUser) {
      return;
    }
    
    const card = document.createElement('div');
    card.style.background = '#f8f9fa';
    card.style.border = (selectedAdminProject === p) ? '2px solid var(--navy)' : '1.5px solid var(--border)';
    card.style.borderRadius = 'var(--radius-md)';
    card.style.padding = '12px';
    card.style.cursor = 'pointer';
    card.style.transition = 'all 0.15s ease';
    
    if (selectedAdminProject === p) {
      card.style.boxShadow = '0 2px 8px rgba(5,41,75,0.15)';
    }
    
    card.onmouseover = () => {
      if (selectedAdminProject !== p) {
        card.style.background = 'var(--navy-light)';
        card.style.borderColor = 'var(--navy)';
      }
    };
    card.onmouseout = () => {
      if (selectedAdminProject !== p) {
        card.style.background = '#f8f9fa';
        card.style.borderColor = 'var(--border)';
      }
    };
    
    card.onclick = () => selectAdminProject(p);
    
    card.innerHTML = `
      <div style="font-weight:700; color:var(--navy); font-size:0.85rem; margin-bottom: 4px; word-break: break-all;">${esc(p)}</div>
      <div style="font-size:0.75rem; color:var(--text-secondary); margin-bottom: 2px;">Customer: ${esc(cust || '—')}</div>
      <div style="font-size:0.75rem; color:var(--text-muted);">Created by: ${esc(createdBy)}</div>
      <div style="margin-top: 8px; border-top: 1.5px solid var(--border); padding-top: 6px; display: flex; align-items: center; justify-content: space-between;">
        <label style="font-size:0.7rem; font-weight:normal; display:flex; align-items:center; gap:4px; margin:0; cursor:pointer;" onclick="event.stopPropagation();">
          <input type="checkbox" name="apmProjectCompleted" value="${esc(p)}" ${meta.completed ? 'checked' : ''} onchange="toggleProjectCompleted('${esc(p)}', this.checked)">
          Completed
        </label>
      </div>
    `;
    
    list.appendChild(card);
  });
}

async function toggleProjectCompleted(p, completed) {
  try {
    const res = await fetch('api/admin_update_project.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: 'toggle_completed',
        originalName: p,
        completed: completed ? 1 : 0
      })
    });
    const d = await res.json();
    if (d.success) {
      pushNotif('success', 'Status Updated', `Project "${p}" marked as ${completed ? 'completed' : 'active'}.`, null);
      if (PROJECTS_META[p]) {
        PROJECTS_META[p].completed = completed ? 1 : 0;
      }
      if (selectedAdminProject === p) {
        selectAdminProject(p);
      } else {
        renderAdminProjectCards();
      }
      updateProjectUI();
    } else {
      await showAlert(d.error || 'Failed to update status.', 'Error', 'error');
      renderAdminProjectCards();
    }
  } catch (err) {
    await showAlert('A network error occurred.', 'Error', 'error');
    renderAdminProjectCards();
  }
}

function filterAdminProjects() {
  renderAdminProjectCards();
}

function selectAdminProject(p) {
  selectedAdminProject = p;
  renderAdminProjectCards();
  
  const meta = PROJECTS_META[p] || {};
  const isCompleted = !!meta.completed;
  document.getElementById('apmProjName').value = p;
  document.getElementById('apmCustomer').value = meta.customer || '';
  document.getElementById('apmAllotment').value = meta.allotment !== undefined ? meta.allotment : 30;
  document.getElementById('apmAssigned').value = meta.assigned || '';
  
  const services = meta.services || '';
  const servicesList = services.split(',').map(s => s.trim());
  let serviceAllotmentsMap = {};
  const subscriptionHours = meta.subscription_hours || '';
  if (subscriptionHours) {
    subscriptionHours.split(',').forEach(part => {
      const subparts = part.trim().split('_');
      if (subparts.length >= 2) {
        const hours = parseFloat(subparts.pop());
        const service = subparts.join('_');
        serviceAllotmentsMap[service] = hours;
      }
    });
  }

  document.querySelectorAll('input[name="apmServices"]').forEach(cb => {
    const isChecked = servicesList.includes(cb.value);
    cb.checked = isChecked;
    cb.disabled = isCompleted;
    const row = cb.closest('.sub-service-row');
    if (row) row.classList.toggle('is-selected', isChecked);
    
    const allotInput = document.getElementsByName('apmServicesAllotment_' + cb.value.replace(/\s+/g, '_'))[0];
    if (allotInput) {
      allotInput.disabled = isCompleted || !isChecked;
      allotInput.value = isChecked ? (serviceAllotmentsMap[cb.value] !== undefined ? serviceAllotmentsMap[cb.value] : '') : '';
      const wrap = allotInput.closest('.sub-hours-wrap');
      if (wrap) wrap.classList.toggle('visible', isChecked);
    }
  });
  
  document.getElementById('apmProjName').disabled = isCompleted;
  document.getElementById('apmCustomer').disabled = isCompleted;
  document.getElementById('apmAllotment').disabled = isCompleted;
  document.getElementById('apmAssigned').disabled = isCompleted;

  const saveBtn = document.querySelector('#apmEditForm button.btn-navy');
  if (saveBtn) {
    saveBtn.disabled = isCompleted;
    saveBtn.style.opacity = isCompleted ? '0.5' : '1';
    saveBtn.style.cursor = isCompleted ? 'not-allowed' : 'pointer';
  }

  let banner = document.getElementById('apmCompletedBanner');
  if (isCompleted) {
    if (!banner) {
      banner = document.createElement('div');
      banner.id = 'apmCompletedBanner';
      banner.style.cssText = 'background: #fee2e2; color: #991b1b; padding: 10px; border-radius: var(--radius-md); font-size: 0.75rem; font-weight: bold; text-align: center; margin-bottom: 12px;';
      banner.textContent = 'This project is marked as Completed. Uncheck "Completed" on the card to edit its properties or assign allotments.';
      const form = document.getElementById('apmEditForm');
      form.insertBefore(banner, form.firstChild);
    }
  } else {
    if (banner) banner.remove();
  }

  document.getElementById('apmEditPlaceholder').style.display = 'none';
  document.getElementById('apmEditForm').style.display = 'flex';
}

async function saveAdminProject() {
  if (!selectedAdminProject) return;
  const name = document.getElementById('apmProjName').value.trim();
  const customer = document.getElementById('apmCustomer').value.trim();
  const allotment = parseFloat(document.getElementById('apmAllotment').value);
  const assigned = document.getElementById('apmAssigned').value.trim();
  
  const servicesChecked = [];
  const serviceAllotments = {};
  document.querySelectorAll('input[name="apmServices"]:checked').forEach(cb => {
    servicesChecked.push(cb.value);
    const allotInput = document.getElementsByName('apmServicesAllotment_' + cb.value.replace(/\s+/g, '_'))[0];
    if (allotInput && allotInput.value) {
      serviceAllotments[cb.value] = parseFloat(allotInput.value);
    }
  });
  
  if (!name || !customer || isNaN(allotment) || !assigned) {
    await showAlert("Please fill out all required fields.", "Validation Error", "error");
    return;
  }
  
  try {
    const res = await fetch('api/admin_update_project.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: 'update',
        originalName: selectedAdminProject,
        name: name,
        customer: customer,
        allotment: allotment,
        assigned: assigned,
        services: servicesChecked,
        service_allotments: serviceAllotments,
        month: currentMonth
      })
    });
    const d = await res.json();
    if (d.success) {
      pushNotif('success', 'Project Updated', `"${name}" details updated successfully.`, null);
      
      // Update local state immediately for the active month
      if (!state[currentMonth]) {
        state[currentMonth] = { allotments: {}, entries: [] };
      }
      if (!state[currentMonth].allotments) {
        state[currentMonth].allotments = {};
      }
      state[currentMonth].allotments[name] = allotment;
      
      // Clean up old name if renamed
      if (selectedAdminProject !== name && state[currentMonth].allotments[selectedAdminProject] !== undefined) {
        delete state[currentMonth].allotments[selectedAdminProject];
      }

      selectedAdminProject = name;
      await init();
      renderAdminProjectCards();
      selectAdminProject(name);
    } else {
      await showAlert("Error: " + (d.message || "Unknown error"), "Project Update Error", "error");
    }
  } catch (e) {
    await showAlert("Network error while updating project.", "Connection Error", "error");
  }
}

async function deleteAdminProject() {
  if (!selectedAdminProject) return;
  const confirmed = await showConfirm(`Are you sure you want to permanently delete "${selectedAdminProject}"? This will remove all of its allotments, but logged time entries will be preserved.`, "Delete Project");
  if (!confirmed) return;
  
  try {
    const res = await fetch('api/admin_update_project.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: 'delete',
        originalName: selectedAdminProject
      })
    });
    const d = await res.json();
    if (d.success) {
      pushNotif('success', 'Project Deleted', `"${selectedAdminProject}" has been deleted.`, null);
      selectedAdminProject = '';
      document.getElementById('apmEditForm').style.display = 'none';
      document.getElementById('apmEditPlaceholder').style.display = 'flex';
      await init();
      renderAdminProjectCards();
    } else {
      await showAlert("Error: " + (d.message || "Unknown error"), "Project Deletion Error", "error");
    }
  } catch (e) {
    await showAlert("Network error while deleting project.", "Connection Error", "error");
  }
}

function openCreateProjectModal(){
  const modal = document.getElementById('createProjectModal');
  modal.classList.add('open');
  // Reset fields
  document.getElementById('cpProjectName').value = '';
  document.getElementById('cpCustomer').value = '';
  document.getElementById('cpDuration').value = '1';
  document.getElementById('cpAllotment').value = '30';
  document.getElementById('cpAssigned').value = '';
  document.querySelectorAll('input[name="cpServices"]').forEach(cb => {
    cb.checked = false;
    const row = cb.closest('.sub-service-row');
    if (row) row.classList.remove('is-selected');
    const allotInput = document.getElementsByName('cpServicesAllotment_' + cb.value.replace(/\s+/g, '_'))[0];
    if (allotInput) {
      allotInput.value = '';
      allotInput.disabled = true;
      const wrap = allotInput.closest('.sub-hours-wrap');
      if (wrap) wrap.classList.remove('visible');
    }
  });
}
function closeCreateProjectModal(){
  document.getElementById('createProjectModal').classList.remove('open');
}
async function submitCreateProject(){
  const projectName = document.getElementById('cpProjectName').value.trim();
  const customer = document.getElementById('cpCustomer').value.trim();
  const duration = parseInt(document.getElementById('cpDuration').value, 10);
  const allotment = parseFloat(document.getElementById('cpAllotment').value);
  const assigned = document.getElementById('cpAssigned').value.trim();
  
  const servicesChecked = [];
  const serviceAllotments = {};
  document.querySelectorAll('input[name="cpServices"]:checked').forEach(cb => {
    servicesChecked.push(cb.value);
    const allotInput = document.getElementsByName('cpServicesAllotment_' + cb.value.replace(/\s+/g, '_'))[0];
    if (allotInput && allotInput.value) {
      serviceAllotments[cb.value] = parseFloat(allotInput.value);
    }
  });
  if(!projectName || !customer || isNaN(duration) || duration < 1 || isNaN(allotment) || !assigned){
    await showAlert("Please fill out all required fields.", "Validation Error", "error");
    return;
  }
  try {
    const res = await fetch('api/create_project.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        projectName, customer, duration, allotment, assigned, startMonth: currentMonth, 
        services: servicesChecked, service_allotments: serviceAllotments
      })
    });
    const d = await res.json();
    if(d.success) {
      pushNotif('success', 'Project Created', `"${projectName}" created for ${duration} months.`, null);
      save();
      closeCreateProjectModal();
      await init();
    } else {
      await showAlert("Error: " + (d.message || "Unknown error"), "Project Creation Error", "error");
    }
  } catch(e) {
    await showAlert("Network error while creating project.", "Connection Error", "error");
  }
}

let requestChangeProject = '';

function openRequestChangeModal(pName) {
  requestChangeProject = pName;
  document.getElementById('rcProjectNameLabel').textContent = `Project: ${pName}`;
  document.getElementById('optDelete').checked = true;
  
  // Reset fields
  ['detailsDelete', 'detailsService', 'detailsAssignment', 'detailsOther'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      el.value = '';
      el.disabled = (id !== 'detailsDelete');
    }
  });
  
  document.getElementById('requestChangeModal').classList.add('open');
}

function closeRequestChangeModal() {
  document.getElementById('requestChangeModal').classList.remove('open');
}

function onRequestTypeChange() {
  const selectedRadio = document.querySelector('input[name="requestType"]:checked');
  if (!selectedRadio) return;
  const selectedRadioId = selectedRadio.id;
  const activeInputId = selectedRadioId === 'optDelete' ? 'detailsDelete' :
                        selectedRadioId === 'optService' ? 'detailsService' :
                        selectedRadioId === 'optAssignment' ? 'detailsAssignment' : 'detailsOther';
  
  ['detailsDelete', 'detailsService', 'detailsAssignment', 'detailsOther'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      el.disabled = (id !== activeInputId);
    }
  });
}

async function submitRequestChange() {
  const selectedRadio = document.querySelector('input[name="requestType"]:checked');
  if (!selectedRadio) return;
  const requestType = selectedRadio.value;
  
  const activeInputId = selectedRadio.id === 'optDelete' ? 'detailsDelete' :
                        selectedRadio.id === 'optService' ? 'detailsService' :
                        selectedRadio.id === 'optAssignment' ? 'detailsAssignment' : 'detailsOther';
  
  const details = document.getElementById(activeInputId).value.trim();
  
  if (!details) {
    await showAlert("Please provide details for the request.", "Validation Error", "error");
    return;
  }
  
  try {
    const res = await fetch('api/request_project_change.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        project: requestChangeProject,
        requestType: requestType,
        details: details
      })
    });
    const d = await res.json();
    if (d.success) {
      pushNotif('info', 'Request Submitted', `Change request for "${requestChangeProject}" has been sent to administrators.`, null);
      closeRequestChangeModal();
    } else {
      await showAlert("Error: " + (d.message || "Unknown error"), "Request Submission Error", "error");
    }
  } catch(e) {
    await showAlert("Network error while submitting request.", "Connection Error", "error");
  }
}

async function loadLockouts() {
  const btn = document.getElementById('adminSettingsBtn');
  const lc = document.getElementById('lockoutCount');
  if (!currentUser || currentUser.role !== 'Admin') {
    if (btn) btn.style.display = 'none';
    if (lc) lc.style.display = 'none';
    if (adminSettingsPanelOpen) {
      adminSettingsPanelOpen = false;
      document.getElementById('adminSettingsPanel').classList.remove('open');
    }
    return;
  }
  if (btn) btn.style.display = 'inline-block';
  renderAdminServicesList();

  try {
    const reportRes = await fetch('api/admin_reports.php?_=' + Date.now(), { cache: 'no-store' });
    const reportData = await reportRes.json();

    let totalPendingReports = 0;

    if (reportData.success) {
      const allReports = reportData.reports || [];
      const pendingReports = allReports.filter(r => r.status === 'Pending');
      totalPendingReports = pendingReports.length;

      const repSection = document.getElementById('adminReportManagerSection');
      const repPlaceholder = document.getElementById('noAdminReportsPlaceholder');
      const repTbody = document.getElementById('adminReportTableBody');

      if (pendingReports.length > 0) {
        repTbody.innerHTML = '';
        pendingReports.forEach(r => {
          const tr = document.createElement('tr');

          const tdUser = document.createElement('td');
          tdUser.style.padding = '10px 6px';
          tdUser.style.textAlign = 'left';
          tdUser.style.fontWeight = '600';
          tdUser.style.whiteSpace = 'normal';
          tdUser.style.overflowWrap = 'break-word';
          tdUser.style.wordBreak = 'normal';
          tdUser.textContent = r.username || '—';
          tr.appendChild(tdUser);

          const tdTime = document.createElement('td');
          tdTime.style.padding = '10px 6px';
          tdTime.style.textAlign = 'center';
          tdTime.style.fontSize = '0.75rem';
          tdTime.style.whiteSpace = 'normal';
          tdTime.textContent = r.created_at || '—';
          tr.appendChild(tdTime);

          const tdDetails = document.createElement('td');
          tdDetails.style.padding = '10px 6px';
          tdDetails.style.textAlign = 'left';
          tdDetails.style.fontSize = '0.75rem';
          tdDetails.style.whiteSpace = 'normal';
          tdDetails.style.overflowWrap = 'break-word';
          tdDetails.style.wordBreak = 'normal';
          tdDetails.textContent = r.details || '—';
          tdDetails.title = r.details || '';
          tr.appendChild(tdDetails);

          const tdActions = document.createElement('td');
          tdActions.style.padding = '10px 6px';
          tdActions.style.textAlign = 'center';
          tdActions.style.whiteSpace = 'nowrap';

          const btnResolve = document.createElement('button');
          btnResolve.className = 'btn btn-navy btn-sm';
          btnResolve.textContent = 'Resolve';
          btnResolve.style.padding = '3px 8px';
          btnResolve.style.fontSize = '0.72rem';
          btnResolve.addEventListener('click', () => resolveHelpReport(r.id));

          tdActions.appendChild(btnResolve);
          tr.appendChild(tdActions);

          repTbody.appendChild(tr);
        });
        if (repSection) repSection.style.display = 'block';
        if (repPlaceholder) repPlaceholder.style.display = 'none';
      } else {
        if (repSection) repSection.style.display = 'none';
        if (repPlaceholder) repPlaceholder.style.display = 'block';
      }
    }

    // Update Settings gear badge count (pending Help Reports only)
    if (lc) {
      lc.textContent = totalPendingReports;
      lc.style.display = totalPendingReports > 0 ? 'inline-block' : 'none';
    }
  } catch (err) {
    console.error('Failed to load settings data:', err);
  }
}

function openHelpModal() {
  document.getElementById('helpDetails').value = '';
  document.getElementById('helpFormContent').style.display = 'block';
  document.getElementById('helpSuccessContent').style.display = 'none';
  document.getElementById('helpModal').classList.add('open');
}

function closeHelpModal() {
  document.getElementById('helpModal').classList.remove('open');
}

async function submitHelpReport() {
  const details = document.getElementById('helpDetails').value.trim();
  if (!details) {
    await showAlert('Please explain what you need to report.', 'Required Field', 'warning');
    return;
  }
  
  try {
    const res = await fetch('api/submit_help_report.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ details })
    });
    const d = await res.json();
    if (d.success) {
      document.getElementById('helpFormContent').style.display = 'none';
      document.getElementById('helpSuccessContent').style.display = 'block';
    } else {
      await showAlert("Error: " + (d.message || "Unknown error"), "Submission Error", "error");
    }
  } catch(e) {
    await showAlert("Network error while submitting help report.", "Connection Error", "error");
  }
}

async function resolveHelpReport(id) {
  const confirmed = await showConfirm(`Are you sure you want to mark this report as Resolved?`, `Resolve Report`);
  if (!confirmed) return;
  
  try {
    const res = await fetch('api/admin_reports.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, status: 'Resolved' })
    });
    const d = await res.json();
    if (d.success) {
      pushNotif('success', `Report Resolved`, `Help report has been successfully marked as resolved.`, null);
      await loadLockouts();
    } else {
      await showAlert("Error: " + (d.message || "Unknown error"), "Action Error", "error");
    }
  } catch (err) {
    console.error('Failed to update report:', err);
    await showAlert('Network error while processing request.', 'Connection Error', 'error');
  }
}

// Make Project Manager modals draggable
function initDraggableModals() {
  const allotmentContent = document.getElementById('allotmentEditModalContent');
  const allotmentHeader = document.getElementById('allotmentEditModalHeader');
  if (allotmentContent && allotmentHeader) {
    makeElementDraggable(allotmentContent, allotmentHeader);
  }

  const adminContent = document.getElementById('adminProjectManagerModalContent');
  const adminHeader = document.getElementById('adminProjectManagerModalHeader');
  if (adminContent && adminHeader) {
    makeElementDraggable(adminContent, adminHeader);
  }
}

function makeElementDraggable(elmnt, dragHandle) {
  let offsetX = 0, offsetY = 0;
  let startX = 0, startY = 0;

  dragHandle.addEventListener('pointerdown', dragMouseDown);

  function dragMouseDown(e) {
    if (e.button !== 0) return;
    if (e.target.tagName === 'BUTTON' || e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;

    e.preventDefault();
    dragHandle.setPointerCapture(e.pointerId);

    startX = e.clientX;
    startY = e.clientY;

    dragHandle.addEventListener('pointermove', elementDrag);
    dragHandle.addEventListener('pointerup', closeDragElement);
    dragHandle.addEventListener('pointercancel', closeDragElement);
  }

  function elementDrag(e) {
    e.preventDefault();
    const dx = e.clientX - startX;
    const dy = e.clientY - startY;

    startX = e.clientX;
    startY = e.clientY;

    offsetX += dx;
    offsetY += dy;

    elmnt.style.transform = `translate(${offsetX}px, ${offsetY}px)`;
  }

  function closeDragElement(e) {
    try {
      dragHandle.releasePointerCapture(e.pointerId);
    } catch (err) {}
    dragHandle.removeEventListener('pointermove', elementDrag);
    dragHandle.removeEventListener('pointerup', closeDragElement);
    dragHandle.removeEventListener('pointercancel', closeDragElement);
  }

  elmnt.resetDrag = function() {
    offsetX = 0;
    offsetY = 0;
    elmnt.style.transform = 'none';
  };
}

initDraggableModals();

// Initialize authenticated Interval session via Claflin Portal SSO
checkSession();

</script>
</body>
</html>
