<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CovoitGo</title>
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
                <a href="recherche.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Rechercher</a>
                <a href="connexion.php" class="text-sm font-semibold hover:text-indigo-600 text-indigo-600">Connexion</a>
                <a href="inscription.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Inscription</a>
        </div>
        <div class="flex items-center gap-3"><a href="connexion.php" class="btn-light md:hidden">Connexion</a></div>
    </nav>
</header>

<main class="mx-auto max-w-5xl px-4 py-6">
<div class="mx-auto max-w-md">
<div class="card">
    <h1 class="mb-6 text-2xl font-extrabold">Content de vous revoir</h1>
    <form method="post" action="../traitements/connexion.php" class="space-y-4">
        <div><label for="email" class="lbl">Email</label><input id="email" name="email" type="email" class="field" required></div>
        <div><label for="password" class="lbl">Mot de passe</label><input id="password" name="password" type="password" class="field" required></div>
        <button type="submit" class="btn w-full">Se connecter</button>
    </form>
    <p class="mt-5 text-center text-sm text-slate-500">Pas encore de compte ? <a href="inscription.php" class="font-semibold text-indigo-600">S'inscrire</a></p>
</div></div>
</main>

<!-- ===== FOOTER (à mettre dans includes/footer.php) ===== -->
<footer class="mx-auto max-w-5xl px-4 pb-6 pt-2 text-center text-xs text-slate-400">CovoitGo · Covoiturage simple</footer>
<nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-slate-200 bg-white md:hidden">
    <a href="recherche.php" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">🔍</span>Rechercher</a>
    <a href="connexion.php" class="flex flex-col items-center py-2 text-xs font-semibold text-indigo-600"><span class="text-lg">🔑</span>Connexion</a>
    <a href="inscription.php" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">📝</span>Inscription</a>
</nav>
</body>
</html>
