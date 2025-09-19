<h2>Ajouter un nouveau membre</h2>
<form method="post" action="index.php?action=ajouter" class="mt-4">
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" required>
    </div>
    <div class="mb-3">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="prenom" name="prenom" required>
    </div>
    <button type="submit" class="btn btn-primary">Valider</button>
</form>
