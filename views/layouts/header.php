<?php
$currentUser = $_SESSION['user'] ?? null;
$currentRoute = $_GET['route'] ?? 'dashboard';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Overview') ?> — <?= e(env('APP_NAME', 'flowerdhistoire.ktb')) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/editorial.css">
</head>
<body class="min-h-screen flex flex-col text-zinc-900">

    <!-- Top Navigation Bar (Clean & Glassmorphic) -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-zinc-200/90 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <!-- Brand + Studio Seal -->
                <a href="<?= e(url('dashboard')) ?>" class="flex items-center gap-2.5 group">
                    <span class="studio-seal text-[9px] font-bold px-1.5 py-0.5 leading-none">FDH</span>
                    <span class="font-extrabold text-lg tracking-tight text-zinc-900">
                        flowerdhistoire<span class="font-editorial-serif italic font-normal text-zinc-400 text-xl">.ktb</span>
                    </span>
                </a>

                <!-- Menu Navigasi Horizontal -->
                <div class="hidden md:flex items-center gap-1 text-xs font-mono-code uppercase tracking-wider">
                    <a href="<?= e(url('dashboard')) ?>"
                       class="px-3.5 py-2 rounded-lg transition <?= $currentRoute === 'dashboard' ? 'bg-zinc-900 text-white font-bold' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' ?>">
                        01. Overview
                    </a>
                    <a href="<?= e(url('products')) ?>"
                       class="px-3.5 py-2 rounded-lg transition <?= str_starts_with($currentRoute, 'product') ? 'bg-zinc-900 text-white font-bold' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' ?>">
                        02. Katalog
                    </a>
                    <a href="<?= e(url('orders')) ?>"
                       class="px-3.5 py-2 rounded-lg transition <?= str_starts_with($currentRoute, 'order') ? 'bg-zinc-900 text-white font-bold' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100' ?>">
                        03. Pesanan
                    </a>
                </div>
            </div>

            <!-- Profil & Logout -->
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block border-r border-zinc-200 pr-4">
                    <p class="text-xs font-bold text-zinc-900 leading-none"><?= e($currentUser['name'] ?? '') ?></p>
                    <p class="text-[10px] font-mono-code uppercase tracking-widest text-zinc-400 mt-1">
                        <?= e($currentUser['role'] ?? '') ?>
                    </p>
                </div>
                <a href="<?= e(url('logout')) ?>"
                   class="px-3.5 py-1.5 rounded-lg text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 hover:text-zinc-900 border border-zinc-200 hover:border-zinc-900 bg-white transition">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl w-full mx-auto px-5 sm:px-8 py-8">
        <?php if ($flash): ?>
            <div class="mb-6 p-3.5 rounded-xl text-xs border flex items-center gap-2.5 bg-white shadow-sm <?= $flash['type'] === 'error' ? 'border-red-300 text-red-800' : 'border-zinc-300 text-zinc-800' ?>">
                <span class="studio-seal text-[9px] font-bold px-1.5 py-0.5"><?= $flash['type'] === 'error' ? 'ERR' : 'OK' ?></span>
                <span><?= e($flash['message']) ?></span>
            </div>
        <?php endif; ?>