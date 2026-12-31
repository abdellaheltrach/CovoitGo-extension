<?php require_once __DIR__ . "/../includes/header.php" ?>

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
<?php require_once __DIR__ . "/../includes/footer.php" ?>
