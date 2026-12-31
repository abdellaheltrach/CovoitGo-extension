<?php require_once __DIR__ . "/../includes/header.php" ?>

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
<?php require_once __DIR__ . "/../includes/footer.php" ?>
