<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes réservations - CovoitGo</title>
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
                <a href="mes_reservations.php" class="text-sm font-semibold hover:text-indigo-600 text-indigo-600">Mes réservations</a>
        </div>
        <div class="flex items-center gap-3"><form method="post" action="../traitements/deconnexion.php"><button type="submit" class="btn-light">Déconnexion</button></form></div>
    </nav>
</header>

<main class="mx-auto max-w-5xl px-4 py-6">
<!-- PHP : un passager voit la partie 1, un conducteur voit la partie 2 (même page, résultat différent selon le profil) -->

<!-- ===== Partie 1 : passager ===== -->
<section class="mb-12">
    <h1 class="mb-4 text-2xl font-extrabold">Mes réservations</h1>
    <div class="space-y-4">
    <article class="card flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-lg font-bold">Casablanca <span class="text-indigo-500">&rarr;</span> Marrakech</p><p class="text-sm text-slate-500">03 janv. 2027 · Conducteur : Youssef Amrani · 2 place(s)</p></div>
        <span class="badge bg-green-100 text-green-800">Confirmée</span>
    </article>
<article class="card flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-lg font-bold">Fès <span class="text-indigo-500">&rarr;</span> Casablanca</p><p class="text-sm text-slate-500">06 janv. 2027 · Conducteur : Nadia Fassi · 2 place(s)</p></div>
        <span class="badge bg-amber-100 text-amber-800">En attente</span>
    </article>
<article class="card flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-lg font-bold">Rabat <span class="text-indigo-500">&rarr;</span> Tanger</p><p class="text-sm text-slate-500">09 janv. 2027 · Conducteur : Nadia Fassi · 1 place(s)</p></div>
        <span class="badge bg-red-100 text-red-800">Refusée</span>
    </article>
    </div>
</section>

<!-- ===== Partie 2 : conducteur ===== -->
<section>
    <h2 class="mb-4 text-2xl font-extrabold">Réservations reçues</h2>
    <div class="space-y-4">
    <article class="card flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-lg font-bold">Omar Tazi</p><p class="text-sm text-slate-500">Casablanca &rarr; Marrakech · 03 janv. 2027 · 1 place(s)</p>
        <a href="tel:0645678901" class="text-sm font-semibold text-indigo-600">📞 0645678901</a></div>
        <span class="badge bg-amber-100 text-amber-800">En attente</span>
        <div class="grid w-full grid-cols-2 gap-3 sm:w-auto">
            <form method="post" action="../traitements/reservation.php">
                <input type="hidden" name="op" value="confirmer"><input type="hidden" name="reservation_id" value="1">
                <button type="submit" class="btn !py-2.5 w-full">Confirmer</button></form>
            <form method="post" action="../traitements/reservation.php">
                <input type="hidden" name="op" value="refuser"><input type="hidden" name="reservation_id" value="1">
                <button type="submit" class="btn-light w-full text-red-600">Refuser</button></form>
        </div>
    </article>
<article class="card flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-lg font-bold">Karim Benali</p><p class="text-sm text-slate-500">Casablanca &rarr; Rabat · 05 janv. 2027 · 2 place(s)</p>
        <a href="tel:0656789012" class="text-sm font-semibold text-indigo-600">📞 0656789012</a></div>
        <span class="badge bg-amber-100 text-amber-800">En attente</span>
        <div class="grid w-full grid-cols-2 gap-3 sm:w-auto">
            <form method="post" action="../traitements/reservation.php">
                <input type="hidden" name="op" value="confirmer"><input type="hidden" name="reservation_id" value="2">
                <button type="submit" class="btn !py-2.5 w-full">Confirmer</button></form>
            <form method="post" action="../traitements/reservation.php">
                <input type="hidden" name="op" value="refuser"><input type="hidden" name="reservation_id" value="2">
                <button type="submit" class="btn-light w-full text-red-600">Refuser</button></form>
        </div>
    </article>
<article class="card flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-lg font-bold">Salma Idrissi</p><p class="text-sm text-slate-500">Casablanca &rarr; Marrakech · 03 janv. 2027 · 2 place(s)</p>
        <a href="tel:0634567890" class="text-sm font-semibold text-indigo-600">📞 0634567890</a></div>
        <span class="badge bg-green-100 text-green-800">Confirmée</span>
        
    </article>
<article class="card flex flex-wrap items-center justify-between gap-3">
        <div><p class="text-lg font-bold">Omar Tazi</p><p class="text-sm text-slate-500">Marrakech &rarr; Agadir · 10 janv. 2027 · 1 place(s)</p>
        <a href="tel:0645678901" class="text-sm font-semibold text-indigo-600">📞 0645678901</a></div>
        <span class="badge bg-red-100 text-red-800">Refusée</span>
        
    </article>
    </div>
</section>
</main>

<!-- ===== FOOTER (à mettre dans includes/footer.php) ===== -->
<footer class="mx-auto max-w-5xl px-4 pb-6 pt-2 text-center text-xs text-slate-400">CovoitGo · Covoiturage simple</footer>
<nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 border-t border-slate-200 bg-white md:hidden">
    <a href="recherche.php" class="flex flex-col items-center py-2 text-xs font-semibold text-slate-600"><span class="text-lg">🔍</span>Rechercher</a>
    <a href="mes_reservations.php" class="flex flex-col items-center py-2 text-xs font-semibold text-indigo-600"><span class="text-lg">🎫</span>Mes réservations</a>
</nav>
</body>
</html>
