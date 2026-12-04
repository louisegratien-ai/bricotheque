<?php
// Mon profil (O3) : modifier son pseudo, son e-mail ou son mot de passe.
// Le mot de passe actuel est demandé pour enregistrer. Laisser le nouveau vide permet de garder l'ancien.
require __DIR__ . '/../../inc/fonction.php';
exiger_connexion();
$titre = 'Mon profil';
$metaDescription = "Modification du pseudo, de l'e-mail et du mot de passe d'un compte La Bricothèque.";

$membre = requete('SELECT * FROM membres WHERE id = ?', [user()['id']])->fetch();
// Valeurs par défaut : celles de la base (déjà échappées à l'entrée)
$pseudo = $membre['pseudo'];
$email  = $membre['email'];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    // Échappement à l'entrée (méthode du projet), comme dans l'inscription et la connexion
    $pseudo   = trim(e($_POST['pseudo'] ?? ''));
    $email    = trim(e($_POST['email'] ?? ''));
    // Pas de trim() sur le mot de passe, comme à l'inscription et à la connexion
    $nouveau  = e($_POST['mdp'] ?? '');
    $nouveau2 = e($_POST['mdp2'] ?? '');

    // Vérifie le mot de passe actuel (comparé au hash enregistré)
    if (!password_verify(e($_POST['ancien'] ?? ''), $membre['mdp'])) {
        $erreurs['ancien'] = 'Ton mot de passe actuel est incorrect.';
    }
    $erreurs += erreurs_compte($pseudo, $email, $nouveau, $nouveau2, (int) $membre['id'], false);

    if (!$erreurs) {
        $hash = $nouveau !== '' ? password_hash($nouveau, PASSWORD_DEFAULT) : $membre['mdp'];
        requete('UPDATE membres SET pseudo = ?, email = ?, mdp = ? WHERE id = ?', [$pseudo, $email, $hash, $membre['id']]);
        connecter(['id' => $membre['id'], 'pseudo' => $pseudo, 'est_benevole' => $membre['est_benevole']]);
        flash('Ton profil a été mis à jour.');
        redirect(url('page/membre/profil.php'));
    }
}

require __DIR__ . '/../../inc/header.php';
?>
<section class="carte formulaire">
    <h1>Mon profil</h1>
    <p class="aide">Membre depuis le <?= date_fr($membre['date_inscription']) ?></p>
    <?php if ($erreurs): ?>
        <p class="alerte alerte-erreur">Le formulaire contient des erreurs. Corrige les champs indiqués en rouge.</p>
    <?php endif; ?>

    <form method="post" novalidate>
        <?= csrf_champ() ?>
        <label for="pseudo">Pseudo</label>
        <input type="text" id="pseudo" name="pseudo" value="<?= $pseudo ?>" class="<?= classe_champ($erreurs, 'pseudo') ?>">
        <?= erreur_champ($erreurs, 'pseudo') ?>

        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= $email ?>" class="<?= classe_champ($erreurs, 'email') ?>">
        <?= erreur_champ($erreurs, 'email') ?>

        <fieldset>
            <legend>Changer de mot de passe <small>(laisser vide pour le garder)</small></legend>
            <label for="mdp">Nouveau mot de passe</label>
            <input type="password" id="mdp" name="mdp" class="<?= classe_champ($erreurs, 'mdp') ?>">
            <?= erreur_champ($erreurs, 'mdp') ?>
            <label for="mdp2">Confirmer le nouveau mot de passe</label>
            <input type="password" id="mdp2" name="mdp2" class="<?= classe_champ($erreurs, 'mdp2') ?>">
            <?= erreur_champ($erreurs, 'mdp2') ?>
        </fieldset>

        <label for="ancien">Mot de passe actuel <small>(obligatoire pour enregistrer)</small></label>
        <input type="password" id="ancien" name="ancien" class="<?= classe_champ($erreurs, 'ancien') ?>" required>
        <?= erreur_champ($erreurs, 'ancien') ?>

        <button class="btn btn-large">Enregistrer</button>
    </form>
</section>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
