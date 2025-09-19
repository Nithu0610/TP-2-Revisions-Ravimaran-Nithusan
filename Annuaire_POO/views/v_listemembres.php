<h2>Liste des membres</h2>
<table border="5" cellpadding="10">
    <tr><th>ID</th><th>Nom</th><th>Prénom</th><th></th></tr>
    <?php foreach ($les_membres as $membre) { ?>
        <tr>
            <td><?= $membre['id'] ?></td>
            <td><?= $membre['nom'] ?></td>
            <td><?= $membre['prenom'] ?></td>
            <td>
                <a href="index.php?uc=Gerer&action=supprimer&id=<?= $membre['id'] ?>"
                   onclick="return confirm('Supprimer ce membre ?');">Supprimer</a>
            </td>
        </tr>
    <?php } ?>
</table>
