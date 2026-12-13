<?php $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= e(env('APP_NAME', 'flowerdhistoire.ktb')) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/editorial.css?v=2">
</head>
<body class="min-h-screen bg-zinc-200/70 flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-4xl bg-white border border-zinc-300 grid grid-cols-1 md:grid-cols-12 overflow-hidden shadow-sm">
        
        <!-- Panel Kiri: Cover Editorial Monochrome -->
        <div class="md:col-span-6 editorial-mesh-dark text-white p-8 sm:p-10 flex flex-col justify-between relative min-h-[280px] md:min-h-[520px]">
            <div class="flex items-center justify-between text-[11px] font-mono-code tracking-widest uppercase text-zinc-900/80">
                <span>01 / SYSTEM ACCESS</span>
                <span><?= date('Y') ?></span>
            </div>

            <div class="my-8 relative z-10">
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tighter leading-[0.95] text-white drop-shadow-sm">
                    Flower<br>d'Histoire.
                </h1>
                <div class="w-12 h-3 dot-matrix text-white/80 mt-5"></div>
            </div>

            <div class="relative z-10 flex items-end justify-between border-t border-white/25 pt-4">
                <div>
                    <p class="text-xs font-medium text-zinc-100">Order & Catalog Management</p>
                    <p class="text-[11px] font-mono-code text-zinc-200/80 mt-0.5">flowerdhistoire.ktb</p>
                </div>
                <span class="text-[10px] font-mono-code uppercase tracking-widest px-2 py-1 border border-white/40 text-white">
                    Internal
                </span>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="md:col-span-6 editorial-mesh-light p-8 sm:p-10 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-[11px] font-mono-code text-zinc-400 uppercase tracking-wider mb-8">
                    <span>Authentication</span>
                    <span>— KTB</span>
                </div>

                <h2 class="text-2xl font-bold tracking-tight text-zinc-900">Masuk ke Sistem</h2>
                <p class="text-xs text-zinc-500 mt-1 mb-6">Gunakan akun Admin atau Staf untuk mengelola pesanan.</p>

                <?php if ($flash): ?>
                    <div class="mb-5 p-3 text-xs border <?= $flash['type'] === 'error' ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-zinc-100 text-zinc-900 border-zinc-400' ?>">
                        <span class="font-mono-code uppercase font-bold mr-1">[<?= $flash['type'] === 'error' ? 'ALERT' : 'OK' ?>]</span>
                        <?= e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= e(url('login-process')) ?>" method="POST" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div>
                        <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Username</label>
                        <input type="text" name="username" required autocomplete="username"
                               placeholder="admin / staf"
                               class="w-full px-3.5 py-2.5 bg-white border border-zinc-300 text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:border-zinc-900 transition">
                    </div>
                    <div>
                        <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Password</label>
                        <input type="password" name="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 bg-white border border-zinc-300 text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:border-zinc-900 transition">
                    </div>
                    <button type="submit"
                            class="w-full py-3 px-4 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-mono-code uppercase tracking-widest transition mt-2">
                        Sign In &rarr;
                    </button>
                </form>
            </div>

            <div class="mt-8 pt-4 border-t border-zinc-200 text-[11px] font-mono-code text-zinc-500 flex justify-between">
                <span>ADMIN: <strong class="text-zinc-900">admin / admin123</strong></span>
                <span>STAF: <strong class="text-zinc-900">staf / staf123</strong></span>
            </div>
        </div>
    </div>
</body>
</html>