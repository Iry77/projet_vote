<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['nom']) ?></td>
                <td><?= htmlspecialchars($user['prenom'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($user['email'] ?? 'N/A') ?></td>
                <td>
                    <form action="routeur.php?controleur=controleurRole&action=changerRoleUtilisateur" method="post">
                        <input type="hidden" name="idUtilisateur" value="<?= htmlspecialchars($user['idUtilisateur']) ?>">

                        <input type="hidden" name="idGroupe" value="<?= htmlspecialchars($idGroupe) ?>">

                        <select name="idRole">
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= htmlspecialchars($role->getIdRole()) ?>" 
                                    <?= $role->getIdRole() == $user['idRole'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($role->getNomRole()) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                </td>
                <td>
                    <button type="submit">Modifier</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>