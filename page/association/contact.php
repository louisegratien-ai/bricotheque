<?php
// Page contact (en plus du cahier des charges) : coordonnées et formulaire. Les messages sont enregistrés
// dans la table messages, que les bénévoles lisent dans admin/messages.php.
require __DIR__ . '/../../inc/fonction.php';
$titre = 'Contact';
$metaDescription = 'Contacter La Bricothèque : adresse du local à Rouen, horaires des permanences, téléphone et formulaire de contact.';


$moi = user() ? requete('SELECT pseudo, email FROM membres WHERE id = ?', [user()['id']])->fetch() : null;
// Valeurs par défaut : celles du membre connecté (déjà échappées en base)
$nom     = $moi['pseudo'] ?? '';
$email   = $moi['email'] ?? '';
$sujet   = '';
$message = '';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();

    // Champ piège invisible : un humain le laisse vide, un robot le remplit, et son message est ignoré
    if (($_POST['site_web'] ?? '') !== '') {
        redirect(url('page/association/contact.php'));
    }

    // Échappement à l'entrée (méthode du projet)
    $nom     = trim(e($_POST['nom'] ?? ''));
    $email   = trim(e($_POST['email'] ?? ''));
    $sujet   = trim(e($_POST['sujet'] ?? ''));
    $message = trim(e($_POST['message'] ?? ''));

    if ($nom === '') {
        $erreurs['nom'] = 'Indique ton nom.';
    } elseif (mb_strlen($nom) > 80) {
        $erreurs['nom'] = 'Le nom ne doit pas dépasser 80 caractères.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Indique une adresse e-mail valide pour qu'un bénévole puisse te répondre.";
    }
    if ($sujet === '') {
        $erreurs['sujet'] = 'Indique le sujet de ton message.';
    } elseif (mb_strlen($sujet) > 120) {
        $erreurs['sujet'] = 'Le sujet ne doit pas dépasser 120 caractères.';
    }
    if (mb_strlen($message) < 10) {
        $erreurs['message'] = 'Ton message doit contenir au moins 10 caractères.';
    } elseif (mb_strlen($message) > 3000) {
        $erreurs['message'] = 'Ton message ne doit pas dépasser 3000 caractères.';
    }

    if (!$erreurs) {
        requete('INSERT INTO messages (membres_id, nom, email, sujet, contenu, date_envoi, traite) VALUES (?, ?, ?, ?, ?, ?, 0)',
                [user()['id'] ?? null, $nom, $email, $sujet, $message, date('Y-m-d H:i:s')]);
        flash("Merci ! Ton message a bien été envoyé. Un bénévole te répondra par e-mail.");
        redirect(url('page/association/contact.php'));
    }
}

require __DIR__ . '/../../inc/header.php';
?>
<h1>Nous contacter</h1>

<div class="page-contact">
    <section class="carte coordonnees">
        <h2>Coordonnées</h2>
        <ul class="infos">
            <li><strong>Local :</strong> <?= e(ASSO_ADRESSE) ?></li>
            <li><strong>Permanences :</strong> <?= e(ASSO_HORAIRES) ?></li>
            <li><strong>Téléphone :</strong> <a href="tel:<?= e(str_replace(' ', '', ASSO_TEL)) ?>"><?= e(ASSO_TEL) ?></a>
                <br><small>(<?= e(ASSO_TEL_NOTE) ?>)</small></li>
            <li><strong>E-mail :</strong> <a href="mailto:<?= e(ASSO_EMAIL) ?>"><?= e(ASSO_EMAIL) ?></a></li>
            <li><strong>Instagram :</strong>
                <a href="https://www.instagram.com/<?= e(ASSO_INSTAGRAM) ?>/" rel="noopener" target="_blank">@<?= e(ASSO_INSTAGRAM) ?></a></li>
        </ul>
        <h3>Adhésion</h3>
        <p><?= e(ASSO_COTISATION_INFO) ?> Pas de paiement sur le site.</p>
    </section>

    <section class="carte">
        <h2>Écrire aux bénévoles</h2>
        <?php if ($erreurs): ?>
            <p class="alerte alerte-erreur">Le formulaire contient des erreurs. Corrige les champs indiqués en rouge.</p>
        <?php endif; ?>
        <form method="post" novalidate>
            <?= csrf_champ() ?>
            <div class="piege" aria-hidden="true">
                <label for="site_web">Ne pas remplir ce champ</label>
                <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
            </div>

            <div class="ligne-champs">
                <div>
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" maxlength="80" value="<?= $nom ?>" class="<?= classe_champ($erreurs, 'nom') ?>">
                    <?= erreur_champ($erreurs, 'nom') ?>
                </div>
                <div>
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?= $email ?>" class="<?= classe_champ($erreurs, 'email') ?>">
                    <?= erreur_champ($erreurs, 'email') ?>
                </div>
            </div>

            <label for="sujet">Sujet</label>
            <input type="text" id="sujet" name="sujet" maxlength="120" value="<?= $sujet ?>" class="<?= classe_champ($erreurs, 'sujet') ?>">
            <?= erreur_champ($erreurs, 'sujet') ?>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" maxlength="3000" class="<?= classe_champ($erreurs, 'message') ?>"><?= $message ?></textarea>
            <?= erreur_champ($erreurs, 'message') ?>

            <button class="btn btn-large">Envoyer</button>
        </form>
    </section>
</div>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
