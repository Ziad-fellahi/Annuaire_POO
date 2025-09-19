<h1>Modifier un membre</h1>

<form action="index.php?uc=Gerer&action=updatemembre" method="post">
    <input type="hidden" name="id" value="<?= $unMembre['id'] ?>">

    <label for="nom">Nom :</label>
    <input type="text" name="nom" id="nom" value="<?= $unMembre['nom'] ?>" required>

    <label for="prenom">Prénom :</label>
    <input type="text" name="prenom" id="prenom" value="<?= $unMembre['prenom'] ?>" required>

    <input type="submit" value="Valider">
</form>
aa