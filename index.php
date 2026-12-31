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
        <a href="index.php" class="text-xl font-extrabold text-indigo-600">CovoitGo</a>
        <div class="hidden items-center gap-6 md:flex">
            <!-- PHP : ces liens viendront de la méthode getMenu() du profil connecté -->
                <a href="pages/recherche.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Rechercher</a>
                <a href="pages/connexion.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Connexion</a>
                <a href="pages/inscription.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Inscription</a>
        </div>
        <div class="flex items-center gap-3"><a href="pages/connexion.php" class="btn-light md:hidden">Connexion</a></div>
    </nav>
</header>

<main class="mx-auto max-w-5xl px-4 py-6">
<section class="mb-8 rounded-3xl bg-gradient-to-br from-indigo-600 to-sky-500 p-6 text-white shadow-lg sm:p-10">
    <h1 class="text-3xl font-extrabold sm:text-4xl">Voyagez ensemble, dépensez moins</h1>
    <p class="mt-2 max-w-xl text-indigo-100">Trouvez un trajet entre deux villes ou publiez le vôtre en quelques secondes.</p>
    <form method="get" action="pages/recherche.php" class="mt-6 grid gap-3 sm:grid-cols-3">
        <input name="from" type="text" class="field" placeholder="Départ (ex. Casablanca)" aria-label="Ville de départ">
        <input name="to" type="text" class="field" placeholder="Arrivée (ex. Marrakech)" aria-label="Ville d'arrivée">
        <button type="submit" class="btn bg-slate-900 hover:bg-slate-800">Rechercher</button>
    </form>
</section>
<h2 class="mb-4 text-xl font-bold">Comment ça marche</h2>
<div class="grid gap-4 sm:grid-cols-3">
    <div class="card"><p class="text-3xl">🔍</p><h3 class="mt-2 font-bold">Recherchez</h3><p class="mt-1 text-sm text-slate-500">Choisissez la ville de départ et d'arrivée.</p></div>
    <div class="card"><p class="text-3xl">🎫</p><h3 class="mt-2 font-bold">Réservez</h3><p class="mt-1 text-sm text-slate-500">Prenez une ou plusieurs places, le conducteur confirme.</p></div>
    <div class="card"><p class="text-3xl">🚗</p><h3 class="mt-2 font-bold">Voyagez</h3><p class="mt-1 text-sm text-slate-500">Retrouvez votre conducteur et partagez les frais.</p></div>
</div>
<div class="card mt-6 text-center">
    <h2 class="text-lg font-bold">Vous avez une voiture ?</h2>
    <p class="mt-1 text-sm text-slate-500">Créez un compte conducteur et publiez vos trajets.</p>
    <a href="pages/inscription.php" class="btn mt-4">Créer un compte</a>
</div>
</main>

<!-- ===== FOOTER (à mettre dans includes/footer.php) ===== -->
<footer class="mx-auto max-w-5xl px-4 pb-6 pt-2 text-center text-xs text-slate-400">CovoitGo · Covoiturage simple</footer>
<nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-slate-200 bg-white md:hidden">
    <a href="pages/recherche.php" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">🔍</span>Rechercher</a>
    <a href="pages/connexion.php" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">🔑</span>Connexion</a>
    <a href="pages/inscription.php" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">📝</span>Inscription</a>
</nav>
</body>
</html>