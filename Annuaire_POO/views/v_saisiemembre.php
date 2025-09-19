<h2>Modifier un membre</h2>
<form method="post" action="index.php?uc=gerer&action=modifier">
    <input type="hidden" name="id" value="<?= $unMembre['id'] ?>">

    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" value="<?= $unMembre['nom'] ?>">
    </div>

    <div class="mb-3">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="prenom" name="prenom" value="<?= $unMembre['prenom'] ?>">
    </div>

    <button type="submit" class="btn btn-success">Enregistrer</button>
</form>
