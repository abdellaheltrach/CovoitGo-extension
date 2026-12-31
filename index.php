<?php require_once __DIR__ . "/includes/header.php" ?>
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
<?php require_once __DIR__ . "/includes/footer.php" ?>