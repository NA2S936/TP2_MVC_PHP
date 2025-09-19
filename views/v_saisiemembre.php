<h2>Modifier un membre</h2>
<form method="post" action="index.php?action=update" class="mt-4">
    <input type="hidden" name="id" value="<?= htmlspecialchars($unMembre['id']) ?>">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($unMembre['nom']) ?>" required>
    </div>
    <div class="mb-3">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($unMembre['prenom']) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
</form>
