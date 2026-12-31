<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes trajets - CovoitGo</title>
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
                <a href="mes_trajets.php" class="text-sm font-semibold hover:text-indigo-600 text-indigo-600">Mes trajets</a>
                <a href="mes_trajets.php#publier" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Publier</a>
                <a href="mes_reservations.php" class="text-sm font-semibold hover:text-indigo-600 text-slate-600">Réservations</a>
        </div>
        <div class="flex items-center gap-3"><form method="post" action="../traitements/deconnexion.php"><button type="submit" class="btn-light">Déconnexion</button></form></div>
    </nav>
</header>

<main class="mx-auto max-w-5xl px-4 py-6">
<section id="publier" class="card mb-8">
    <h1 class="mb-4 text-2xl font-extrabold">Publier un trajet</h1>
    <!-- PHP : en modification (?edit=1), op = "modifier", trip_id et les champs sont préremplis -->
    <form method="post" action="../traitements/trajet.php" class="space-y-4">
        <input type="hidden" name="op" value="ajouter">
        <input type="hidden" name="trip_id" value="">
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label for="city_from" class="lbl">Ville de départ</label><input id="city_from" name="city_from" type="text" maxlength="30" class="field" required></div>
            <div><label for="city_to" class="lbl">Ville d'arrivée</label><input id="city_to" name="city_to" type="text" maxlength="30" class="field" required></div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label for="trip_date" class="lbl">Date</label><input id="trip_date" name="trip_date" type="date" class="field" required></div>
            <div><label for="trip_time" class="lbl">Heure</label><input id="trip_time" name="trip_time" type="time" class="field" required></div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label for="price" class="lbl">Prix par place (DH)</label><input id="price" name="price" type="number" step="0.01" min="0.01" class="field" required></div>
            <div><label for="seats" class="lbl">Places disponibles</label><input id="seats" name="seats" type="number" min="1" max="8" class="field" required></div>
        </div>
        <button type="submit" class="btn w-full">Publier</button>
    </form>
</section>
<h2 class="mb-4 text-xl font-bold">Mes trajets publiés</h2>
<!-- PHP : une carte par trajet du conducteur (boucle foreach) -->
<div class="grid gap-4 sm:grid-cols-2">
<article class="card">
    <div class="flex items-start justify-between gap-3">
        <div><p class="text-lg font-bold">Casablanca <span class="text-indigo-500">&rarr;</span> Marrakech</p><p class="text-sm text-slate-500">2027-01-03 à 08:30 · 80 DH</p></div>
        <span class="badge bg-indigo-100 text-indigo-700">3/3</span>
    </div>
    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200"><div class="h-full rounded-full bg-indigo-500" style="width: 100%"></div></div>
    <p class="mt-1 text-xs text-slate-500">3 place(s) réservée(s) sur 3</p>
    <div class="mt-4 grid grid-cols-2 gap-3">
        <a href="mes_trajets.php?edit=1" class="btn-light">Modifier</a>
        <form method="post" action="../traitements/trajet.php" class="contents">
            <input type="hidden" name="op" value="supprimer">
            <input type="hidden" name="trip_id" value="1">
            <button type="submit" class="btn-light text-red-600">Supprimer</button>
        </form>
    </div>
</article>
<article class="card">
    <div class="flex items-start justify-between gap-3">
        <div><p class="text-lg font-bold">Casablanca <span class="text-indigo-500">&rarr;</span> Rabat</p><p class="text-sm text-slate-500">2027-01-05 à 07:30 · 40 DH</p></div>
        <span class="badge bg-indigo-100 text-indigo-700">1/4</span>
    </div>
    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200"><div class="h-full rounded-full bg-indigo-500" style="width: 25%"></div></div>
    <p class="mt-1 text-xs text-slate-500">1 place(s) réservée(s) sur 4</p>
    <div class="mt-4 grid grid-cols-2 gap-3">
        <a href="mes_trajets.php?edit=2" class="btn-light">Modifier</a>
        <form method="post" action="../traitements/trajet.php" class="contents">
            <input type="hidden" name="op" value="supprimer">
            <input type="hidden" name="trip_id" value="2">
            <button type="submit" class="btn-light text-red-600">Supprimer</button>
        </form>
    </div>
</article>
<article class="card">
    <div class="flex items-start justify-between gap-3">
        <div><p class="text-lg font-bold">Marrakech <span class="text-indigo-500">&rarr;</span> Agadir</p><p class="text-sm text-slate-500">2027-01-10 à 10:00 · 100 DH</p></div>
        <span class="badge bg-indigo-100 text-indigo-700">1/2</span>
    </div>
    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200"><div class="h-full rounded-full bg-indigo-500" style="width: 50%"></div></div>
    <p class="mt-1 text-xs text-slate-500">1 place(s) réservée(s) sur 2</p>
    <div class="mt-4 grid grid-cols-2 gap-3">
        <a href="mes_trajets.php?edit=5" class="btn-light">Modifier</a>
        <form method="post" action="../traitements/trajet.php" class="contents">
            <input type="hidden" name="op" value="supprimer">
            <input type="hidden" name="trip_id" value="5">
            <button type="submit" class="btn-light text-red-600">Supprimer</button>
        </form>
    </div>
</article>
</div>
</main>

<!-- ===== FOOTER (à mettre dans includes/footer.php) ===== -->
<footer class="mx-auto max-w-5xl px-4 pb-6 pt-2 text-center text-xs text-slate-400">CovoitGo · Covoiturage simple</footer>
<nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-3 border-t border-slate-200 bg-white md:hidden">
    <a href="mes_trajets.php" class="flex flex-col items-center py-2 text-xs font-semibold text-indigo-600"><span class="text-lg">🚗</span>Mes trajets</a>
    <a href="mes_trajets.php#publier" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">➕</span>Publier</a>
    <a href="mes_reservations.php" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">📥</span>Réservations</a>
</nav>
</body>
</html>
