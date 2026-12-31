<?php require_once __DIR__ . "/../includes/header.php" ?>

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
<?php require_once __DIR__ . "/../includes/footer.php" ?>
