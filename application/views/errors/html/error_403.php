<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$home_url = '/';
if (function_exists('config_item') && config_item('base_url')) {
    $home_url = rtrim(config_item('base_url'), '/') . '/';
} elseif (!empty($_SERVER['SCRIPT_NAME'])) {
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $home_url = ($dir === '/' || $dir === '.') ? '/' : rtrim($dir, '/') . '/';
}
$detail_msg = isset($message) && $message !== ''
    ? $message
    : 'Anda tidak memiliki hak akses atau izin yang diperlukan untuk membuka halaman atau menjalankan tindakan ini.';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>403 — Akses Ditolak | BATAKUN</title>
<meta name="theme-color" content="#344E41">
<style>
  :root {
    --bg: #F7F9FC;
    --surface: #FFFFFF;
    --sage: #A3B18A;
    --deep-sage: #344E41;
    --soft-blue: #5885B5;
    --deep-blue: #31577D;
    --warn: #D97706;
    --text: #1E293B;
    --muted: #64748B;
    --border: #E2E8F0;
  }
  [data-theme="dark"] {
    --bg: #0F172A;
    --surface: #1A232D;
    --text: #F1F5F9;
    --muted: #94A3B8;
    --border: #2B3948;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    min-height: 100vh;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    background: radial-gradient(circle at 15% 20%, rgba(217,119,6,.14), transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(88,133,181,.22), transparent 45%),
                var(--bg);
    color: var(--text);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    overflow: hidden;
  }
  .wrap {
    position: relative;
    max-width: 560px;
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 44px 32px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(15, 23, 42, .10);
    animation: cardIn .55s cubic-bezier(.22,1,.36,1) both;
  }
  .orbit-box {
    position: relative;
    width: 170px;
    height: 170px;
    margin: 0 auto 22px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .orbit-ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 2px dashed rgba(217,119,6,.45);
    animation: spinSlow 16s linear infinite;
  }
  .orbit-ring-2 {
    position: absolute;
    inset: 16px;
    border-radius: 50%;
    border: 2px solid rgba(88,133,181,.35);
    animation: pulseRing 3.2s ease-in-out infinite;
  }
  .orbit-dot {
    position: absolute;
    top: -5px;
    left: 50%;
    width: 10px;
    height: 10px;
    margin-left: -5px;
    border-radius: 50%;
    background: var(--warn);
    box-shadow: 0 0 12px rgba(217,119,6,.7);
  }
  .code-403 {
    font-size: 3.3rem;
    font-weight: 900;
    letter-spacing: -0.04em;
    background: linear-gradient(135deg, var(--warn), var(--deep-blue));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: floatY 3.6s ease-in-out infinite;
  }
  [data-theme="dark"] .code-403 {
    background: linear-gradient(135deg, #FCD34D, #93C5FD);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .badge {
    display: inline-block;
    font-size: .74rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(217,119,6,.14);
    color: var(--warn);
    margin-bottom: 12px;
    animation: fadeUp .5s .1s cubic-bezier(.22,1,.36,1) both;
  }
  h1 {
    font-size: 1.55rem;
    font-weight: 800;
    margin-bottom: 10px;
    animation: fadeUp .5s .18s cubic-bezier(.22,1,.36,1) both;
  }
  p {
    font-size: .95rem;
    line-height: 1.6;
    color: var(--muted);
    margin-bottom: 26px;
    animation: fadeUp .5s .25s cubic-bezier(.22,1,.36,1) both;
  }
  .actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    animation: fadeUp .5s .32s cubic-bezier(.22,1,.36,1) both;
  }
  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 11px 20px;
    border-radius: 12px;
    font-size: .9rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid var(--border);
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
  }
  .btn:hover { transform: translateY(-2px); }
  .btn:active { transform: scale(.98); }
  .btn-primary {
    background: linear-gradient(135deg, var(--deep-sage), var(--deep-blue));
    color: #FFFFFF;
    border-color: transparent;
    box-shadow: 0 8px 20px rgba(49,87,125,.22);
  }
  .btn-ghost {
    background: transparent;
    color: var(--text);
  }
  @keyframes cardIn { from { opacity: 0; transform: translateY(20px) scale(.97); } to { opacity: 1; transform: translateY(0) scale(1); } }
  @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
  @keyframes floatY { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
  @keyframes spinSlow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
  @keyframes pulseRing { 0%, 100% { transform: scale(.96); opacity: .7; } 50% { transform: scale(1.04); opacity: 1; } }
  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation: none !important; transition: none !important; }
  }
</style>
<script>
  try {
    var t = localStorage.getItem('btk-theme') || localStorage.getItem('btk_theme');
    if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.setAttribute('data-theme', 'dark');
    }
  } catch (e) {}
</script>
</head>
<body>
  <div class="wrap">
    <div class="orbit-box" aria-hidden="true">
      <div class="orbit-ring"><span class="orbit-dot"></span></div>
      <div class="orbit-ring-2"></div>
      <div class="code-403">403</div>
    </div>
    <span class="badge">Akses Ditolak</span>
    <h1>Izin Tidak Mencukupi</h1>
    <p><?= htmlspecialchars($detail_msg, ENT_QUOTES, 'UTF-8') ?></p>
    <div class="actions">
      <a href="<?= htmlspecialchars($home_url, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary">Kembali ke Beranda</a>
      <button type="button" onclick="history.back()" class="btn btn-ghost">Halaman Sebelumnya</button>
    </div>
  </div>
</body>
</html>
