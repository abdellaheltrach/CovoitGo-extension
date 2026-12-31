<?php require_once __DIR__ . "/../includes/header.php" ?>

<div class="mx-auto max-w-md">
<div class="card">
    <h1 class="mb-1 text-2xl font-extrabold">Créer un compte</h1>
    <p class="mb-6 text-sm text-slate-500">Choisissez votre profil, il ne pourra pas changer.</p>
    <form method="post" action="../traitements/inscription.php" class="space-y-4">
        <fieldset>
            <legend class="lbl">Je suis</legend>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="passager" class="peer sr-only" checked>
                    <div class="rounded-xl border-2 border-slate-200 p-4 text-center transition peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-focus-visible:ring-4 peer-focus-visible:ring-indigo-100">
                        <span class="text-2xl">🧳</span><p class="font-semibold">Passager</p><p class="text-xs text-slate-500">Je réserve des places</p>
                    </div></label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="conducteur" class="peer sr-only" >
                    <div class="rounded-xl border-2 border-slate-200 p-4 text-center transition peer-checked:border-indigo-600 peer-checked:bg-indigo-50 peer-focus-visible:ring-4 peer-focus-visible:ring-indigo-100">
                        <span class="text-2xl">🚗</span><p class="font-semibold">Conducteur</p><p class="text-xs text-slate-500">Je publie des trajets</p>
                    </div></label>
            </div>
        </fieldset>
        <div><label for="name" class="lbl">Nom complet</label><input id="name" name="name" type="text" maxlength="50" class="field" required></div>
        <div><label for="email" class="lbl">Email</label><input id="email" name="email" type="email" maxlength="100" class="field" required></div>
        <div><label for="phone" class="lbl">Téléphone</label><input id="phone" name="phone" type="tel" pattern="[0-9+ ]{8,15}" title="8 à 15 chiffres" placeholder="0612345678" class="field" required></div>
        <div><label for="password" class="lbl">Mot de passe</label><input id="password" name="password" type="password" minlength="6" class="field" required>
            <p class="mt-1 text-xs text-slate-500">6 caractères minimum.</p></div>
        <button type="submit" class="btn w-full">S'inscrire</button>
    </form>
    <p class="mt-5 text-center text-sm text-slate-500">Déjà inscrit ? <a href="connexion.php" class="font-semibold text-indigo-600">Se connecter</a></p>
</div></div>
<?php require_once __DIR__ . "/../includes/footer.php" ?>