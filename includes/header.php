<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - CovoitGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer components {
            .field { @apply w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-slate-800 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-100; }
            .lbl { @apply mb-1.5 block text-sm font-semibold text-slate-700; }
            .btn { @apply inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-indigo-700 active:scale-95; }
            .btn-light { @apply inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 active:scale-95; }
            .card { @apply rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200; }
            .badge { @apply inline-block rounded-full px-3 py-1 text-xs font-semibold; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 pb-20 text-slate-800 md:pb-0">

<!-- ===== HEADER (à mettre dans includes/header.php) ===== -->
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
        <a href="../index.php" class="text-xl font-extrabold text-indigo-600">CovoitGo</a>
        <div class="hidden items-center gap-6 md:flex">
            <!-- PHP : ces liens viendront de la méthode getMenu() du profil connecté -->
                <a href="../pages/recherche.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Rechercher</a>
                <a href="../pages/connexion.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Connexion</a>
                <a href="../pages/inscription.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Inscription</a>
        </div>
        <div class="flex items-center gap-3"><a href="pages/connexion.php" class="btn-light md:hidden">Connexion</a></div>
    </nav>
</header>

<main class="mx-auto max-w-5xl px-4 py-6">