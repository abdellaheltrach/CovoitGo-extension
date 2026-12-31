<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche de trajets - CovoitGo</title>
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
                <a href="recherche.php" class="text-sm font-semibold hover:text-indigo-600 text-indigo-600">Rechercher</a>
                <a href="mes_reservations.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Mes réservations</a>
        </div>
        <div class="flex items-center gap-3"><form method="post" action="../traitements/deconnexion.php"><button type="submit" class="btn-light">Déconnexion</button></form></div>
    </nav>
</header>

<main class="mx-auto max-w-5xl px-4 py-6">
<h1 class="mb-4 text-2xl font-extrabold">Rechercher un trajet</h1>
<form method="get" action="recherche.php" class="card mb-6 grid gap-3 sm:grid-cols-3 sm:items-end">
    <div><label for="from" class="lbl">Ville de départ</label><input id="from" name="from" type="text" class="field" placeholder="Casablanca"></div>
    <div><label for="to" class="lbl">Ville d'arrivée</label><input id="to" name="to" type="text" class="field" placeholder="Marrakech"></div>
    <button type="submit" class="btn">Rechercher</button>
</form>
<!-- PHP : une carte par trajet trouvé (boucle foreach), ou "Aucun trajet trouvé." si la liste est vide -->
<div class="grid gap-4 sm:grid-cols-2">
<article class="card">
    <div class="flex items-start justify-between gap-3">
        <p class="text-lg font-bold">Casablanca <span class="text-indigo-500">&rarr;</span> Marrakech</p>
        <p class="whitespace-nowrap text-lg font-extrabold text-indigo-600">80 DH</p>
    </div>
    <p class="mt-1 text-sm text-slate-500">03 janv. 2027 à 08:30</p>
    <div class="mt-3 flex items-center justify-between text-sm"><span class="text-slate-600">🚗 Youssef Amrani</span><span class="badge bg-slate-200 text-slate-600">Complet</span></div>
    <button type="button" class="btn mt-4 w-full disabled:cursor-not-allowed disabled:bg-slate-300" disabled>Complet</button>
</article>
<article class="card">
    <div class="flex items-start justify-between gap-3">
        <p class="text-lg font-bold">Casablanca <span class="text-indigo-500">&rarr;</span> Rabat</p>
        <p class="whitespace-nowrap text-lg font-extrabold text-indigo-600">40 DH</p>
    </div>
    <p class="mt-1 text-sm text-slate-500">05 janv. 2027 à 07:30</p>
    <div class="mt-3 flex items-center justify-between text-sm"><span class="text-slate-600">🚗 Youssef Amrani</span><span class="badge bg-emerald-100 text-emerald-700">3 place(s)</span></div>
    <!-- visible seulement pour un passager connecté -->
    <form method="post" action="../traitements/reservation.php" class="mt-4 flex items-end gap-3">
        <input type="hidden" name="op" value="reserver">
        <input type="hidden" name="trip_id" value="2">
        <div class="w-24"><label for="seats-2" class="lbl">Places</label><input id="seats-2" name="seats" type="number" min="1" max="3" value="1" class="field"></div>
        <button type="submit" class="btn flex-1">Réserver</button>
    </form>
</article>
<article class="card">
    <div class="flex items-start justify-between gap-3">
        <p class="text-lg font-bold">Fès <span class="text-indigo-500">&rarr;</span> Casablanca</p>
        <p class="whitespace-nowrap text-lg font-extrabold text-indigo-600">90 DH</p>
    </div>
    <p class="mt-1 text-sm text-slate-500">06 janv. 2027 à 14:00</p>
    <div class="mt-3 flex items-center justify-between text-sm"><span class="text-slate-600">🚗 Nadia Fassi</span><span class="badge bg-emerald-100 text-emerald-700">2 place(s)</span></div>
    <!-- visible seulement pour un passager connecté -->
    <form method="post" action="../traitements/reservation.php" class="mt-4 flex items-end gap-3">
        <input type="hidden" name="op" value="reserver">
        <input type="hidden" name="trip_id" value="3">
        <div class="w-24"><label for="seats-3" class="lbl">Places</label><input id="seats-3" name="seats" type="number" min="1" max="2" value="1" class="field"></div>
        <button type="submit" class="btn flex-1">Réserver</button>
    </form>
</article>
<article class="card">
    <div class="flex items-start justify-between gap-3">
        <p class="text-lg font-bold">Rabat <span class="text-indigo-500">&rarr;</span> Tanger</p>
        <p class="whitespace-nowrap text-lg font-extrabold text-indigo-600">70 DH</p>
    </div>
    <p class="mt-1 text-sm text-slate-500">09 janv. 2027 à 09:00</p>
    <div class="mt-3 flex items-center justify-between text-sm"><span class="text-slate-600">🚗 Nadia Fassi</span><span class="badge bg-emerald-100 text-emerald-700">3 place(s)</span></div>
    <!-- visible seulement pour un passager connecté -->
    <form method="post" action="../traitements/reservation.php" class="mt-4 flex items-end gap-3">
        <input type="hidden" name="op" value="reserver">
        <input type="hidden" name="trip_id" value="4">
        <div class="w-24"><label for="seats-4" class="lbl">Places</label><input id="seats-4" name="seats" type="number" min="1" max="3" value="1" class="field"></div>
        <button type="submit" class="btn flex-1">Réserver</button>
    </form>
</article>
</div>
</main>

<!-- ===== FOOTER (à mettre dans includes/footer.php) ===== -->
<footer class="mx-auto max-w-5xl px-4 pb-6 pt-2 text-center text-xs text-slate-400">CovoitGo · Covoiturage simple</footer>
<nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 border-t border-slate-200 bg-white md:hidden">
    <a href="recherche.php" class="flex flex-col items-center py-2 text-xs font-semibold text-indigo-600"><span class="text-lg">🔍</span>Rechercher</a>
    <a href="mes_reservations.php" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">🎫</span>Mes réservations</a>
</nav>
</body>
</html>
