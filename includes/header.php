<?php require_once (strpos($_SERVER['PHP_SELF'], '/pages/') !== false ? '../' : '') . 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Hospital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-link { display:flex; align-items:center; gap:12px; padding:11px 14px; border-radius:12px; font-size:0.875rem; transition:all 0.2s; color:rgba(255,255,255,0.7); }
        .nav-link:hover { background:rgba(255,255,255,0.1); color:#fff; }
        .nav-link.active { background:rgba(255,255,255,0.15); color:#fff; font-weight:600; }
        .card-hover { transition: transform 0.2s, box-shadow 0.2s; }
        .card-hover:hover { transform:translateY(-3px); box-shadow:0 12px 28px rgba(0,0,0,0.1); }
        .badge { display:inline-flex; align-items:center; padding:3px 12px; border-radius:999px; font-size:0.72rem; font-weight:600; letter-spacing:0.02em; }
        thead th { font-size:0.75rem; text-transform:uppercase; letter-spacing:0.05em; color:#94a3b8; font-weight:600; padding:12px 16px; }
        tbody td { padding:13px 16px; font-size:0.875rem; border-bottom:1px solid #f1f5f9; }
        tbody tr:last-child td { border-bottom:none; }
        tbody tr:hover td { background:#f8fafc; }
    </style>
</head>
<body class="bg-slate-100 text-gray-800">
