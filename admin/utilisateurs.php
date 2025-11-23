<?php
session_start();
require_once "../includes/auth_admin.php";
require_once "../includes/db.php";
require_once "../includes/header.php";

// Récupérer tous les utilisateurs
$stmt = $pdo->query("SELECT id, nom, prenom, email, telephone, role FROM users ORDER BY id DESC");
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container" style="margin-top:40px;">
    <h2 style="color: var(--primary-color); font-family: 'Montserrat', sans-serif; text-align:center;">
        👥 Gestion des utilisateurs
    </h2>

    <!-- ✅ Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error">
            <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($utilisateurs)): ?>
                    <?php foreach ($utilisateurs as $user): ?>
                        <tr>
                            <td data-label="Nom"><?= htmlspecialchars($user['nom']); ?></td>
                            <td data-label="Prénom"><?= htmlspecialchars($user['prenom']); ?></td>
                            <td data-label="Email"><?= htmlspecialchars($user['email']); ?></td>
                            <td data-label="Téléphone"><?= htmlspecialchars($user['telephone']); ?></td>
                            <td data-label="Rôle"><?= htmlspecialchars($user['role']); ?></td>
                            <td data-label="Actions">
                                <!-- ✏️ Modifier -->
                                <a href="modifier_utilisateur.php?id=<?= $user['id']; ?>" class="action-btn btn-view">Modifier</a>
                                
                                <!-- 🗑️ Supprimer -->
                                <form method="post" action="supprimer_utilisateur.php" style="display:inline;" onsubmit="return confirm('⚠️ Supprimer cet utilisateur ?');">
                                    <input type="hidden" name="id" value="<?= $user['id']; ?>">
                                    <button type="submit" class="action-btn btn-send">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">Aucun utilisateur trouvé.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
