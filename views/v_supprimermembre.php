<h2>Supprimer un membre</h2>
<form method="post" action="index.php?uc=gerer&action=delete" class="mt-4">
    <div class="mb-3">
        <label for="id" class="form-label">Choisir le membre à supprimer</label>
        <select class="form-select" id="id" name="id" required>
            <?php foreach ($les_membres as $un_membre) : ?>
                <option value="<?=$un_membre['id']?>"><?=$un_membre['nom']." ".$un_membre['prenom'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-danger">Valider</button>
</form>
