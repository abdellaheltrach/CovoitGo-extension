<?php require_once __DIR__ . "/../includes/header.php" ?>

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
<?php require_once __DIR__ . "/../includes/footer.php" ?>
