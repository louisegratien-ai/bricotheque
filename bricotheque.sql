-- =====================================================================
-- La Bricothèque : base de données complète (structure et données de test)
-- Structure : modèle MySQL Workbench, lot 2 compris (adhésions, entretiens, ateliers, état au retour).
-- À importer dans phpMyAdmin (onglet Importer), sans base `bricotheque` existante.
-- Comptes de test, mot de passe Brico2026 : marc@exemple.fr (bénévole),
-- camille@, yanis@, lucie@ et hugo@exemple.fr (membres).
-- =====================================================================

SET NAMES utf8mb4;

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema bricotheque
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema bricotheque
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `bricotheque` DEFAULT CHARACTER SET utf8 ;
USE `bricotheque` ;

-- -----------------------------------------------------
-- Table `bricotheque`.`membres`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`membres` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `pseudo` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `mdp` VARCHAR(255) NOT NULL,
  `est_benevole` TINYINT NOT NULL DEFAULT 0,
  `date_inscription` DATE NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `pseudo_UNIQUE` (`pseudo` ASC),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`categories`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`categories` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `nom_UNIQUE` (`nom` ASC))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`outils`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`outils` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(255) NOT NULL,
  `photo` VARCHAR(255) NULL,
  `description` LONGTEXT NULL,
  `etat` ENUM('neuf', 'bon', 'usé') NULL,
  `date_ajout` DATE NULL,
  `categories_id` INT NOT NULL,
  `retirer` TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `fk_outils_ccategories_idx` (`categories_id` ASC),
  CONSTRAINT `fk_outils_ccategories`
    FOREIGN KEY (`categories_id`)
    REFERENCES `bricotheque`.`categories` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`emprunts`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`emprunts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `date_demande` DATE NOT NULL,
  `date_debut` DATE NULL,
  `date_retour_prevue` DATE NULL,
  `date_retour_reel` DATE NULL,
  `statut` ENUM('en_attente', 'en_cours', 'rendu', 'annule') NULL,
  `membres_id` INT NOT NULL,
  `outils_id` INT NOT NULL,
  `etat_retour` ENUM('identique', 'abime', 'incomplet') NULL,
  `commentaire` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_emprunts_mebres1_idx` (`membres_id` ASC),
  INDEX `fk_emprunts_outils1_idx` (`outils_id` ASC),
  CONSTRAINT `fk_emprunts_mebres1`
    FOREIGN KEY (`membres_id`)
    REFERENCES `bricotheque`.`membres` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_emprunts_outils1`
    FOREIGN KEY (`outils_id`)
    REFERENCES `bricotheque`.`outils` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`avis`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`avis` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `note` TINYINT NOT NULL,
  `commentaire` LONGTEXT NULL,
  `emprunts_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_avis_emprunts1_idx` (`emprunts_id` ASC),
  CONSTRAINT `fk_avis_emprunts1`
    FOREIGN KEY (`emprunts_id`)
    REFERENCES `bricotheque`.`emprunts` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`adhesions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`adhesions` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `annee` INT NOT NULL,
  `montant` DECIMAL(6,2) NOT NULL,
  `moyen` ENUM('cheque', 'especes') NOT NULL,
  `membres_id` INT NOT NULL,
  `date_paiement` DATE NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_adhesions_membres1_idx` (`membres_id` ASC),
  UNIQUE INDEX `membre_annee` (`annee` ASC, `membres_id` ASC),
  CONSTRAINT `fk_adhesions_membres1`
    FOREIGN KEY (`membres_id`)
    REFERENCES `bricotheque`.`membres` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`ateliers`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`ateliers` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `titre` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `date_heure` DATETIME NOT NULL,
  `duree` INT NOT NULL,
  `nb_place` INT NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`inscriptions`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`inscriptions` (
  `ateliers_id` INT NOT NULL,
  `membres_id` INT NOT NULL,
  `viens` TINYINT NOT NULL DEFAULT 1,
  `venu` TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`ateliers_id`, `membres_id`),
  INDEX `fk_ateliers_has_membres_membres1_idx` (`membres_id` ASC),
  INDEX `fk_ateliers_has_membres_ateliers1_idx` (`ateliers_id` ASC),
  CONSTRAINT `fk_ateliers_has_membres_ateliers1`
    FOREIGN KEY (`ateliers_id`)
    REFERENCES `bricotheque`.`ateliers` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_ateliers_has_membres_membres1`
    FOREIGN KEY (`membres_id`)
    REFERENCES `bricotheque`.`membres` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`entretiens`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`entretiens` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `date` DATE NOT NULL,
  `tache` VARCHAR(255) NOT NULL,
  `cout` DECIMAL(6,2) NULL,
  `outils_id` INT NOT NULL,
  `fini` TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `fk_entretiens_outils1_idx` (`outils_id` ASC),
  CONSTRAINT `fk_entretiens_outils1`
    FOREIGN KEY (`outils_id`)
    REFERENCES `bricotheque`.`outils` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `bricotheque`.`messages`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `bricotheque`.`messages` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `sujet` VARCHAR(255) NOT NULL,
  `contenu` LONGTEXT NOT NULL,
  `date_envoi` DATETIME NOT NULL,
  `traite` TINYINT NOT NULL DEFAULT 0,
  `membres_id` INT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_messages_membres1_idx` (`membres_id` ASC),
  CONSTRAINT `fk_messages_membres1`
    FOREIGN KEY (`membres_id`)
    REFERENCES `bricotheque`.`membres` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

-- -----------------------------------------------------
-- Données de test
-- -----------------------------------------------------

INSERT INTO `categories` (`id`, `nom`) VALUES
(8, 'Échelles et escabeaux'),
(4, 'Jardin'),
(6, 'Mesure'),
(7, 'Nettoyage'),
(5, 'Peinture'),
(1, 'Perçage'),
(3, 'Ponçage'),
(2, 'Sciage');

INSERT INTO `membres` (`id`, `pseudo`, `email`, `mdp`, `est_benevole`, `date_inscription`) VALUES
(1, 'Marc', 'marc@exemple.fr', '$2y$10$2WtW8r65jferwiaq1cKJ4eNeGtpbMgYyue01JL.3hPLI3GrbcGy1G', 1, '2026-05-18'),
(2, 'Camille', 'camille@exemple.fr', '$2y$10$2WtW8r65jferwiaq1cKJ4eNeGtpbMgYyue01JL.3hPLI3GrbcGy1G', 0, '2026-09-05'),
(3, 'Yanis', 'yanis@exemple.fr', '$2y$10$2WtW8r65jferwiaq1cKJ4eNeGtpbMgYyue01JL.3hPLI3GrbcGy1G', 0, '2026-10-20'),
(4, 'Lucie', 'lucie@exemple.fr', '$2y$10$2WtW8r65jferwiaq1cKJ4eNeGtpbMgYyue01JL.3hPLI3GrbcGy1G', 0, '2026-12-02'),
(5, 'Hugo', 'hugo@exemple.fr', '$2y$10$2WtW8r65jferwiaq1cKJ4eNeGtpbMgYyue01JL.3hPLI3GrbcGy1G', 0, '2026-12-09');

INSERT INTO `outils` (`id`, `nom`, `photo`, `description`, `etat`, `date_ajout`, `categories_id`, `retirer`) VALUES
(1, 'Perceuse-visseuse sans fil', 'perceuse-visseuse-sans-fil.jpg', 'Perceuse-visseuse 18 V livrée avec 2 batteries, un chargeur et un coffret d&#039;embouts. Idéale pour monter des meubles et percer le bois ou le métal.', 'bon', '2026-11-22', 1, 0),
(2, 'Perceuse-visseuse à percussion', 'perceuse-visseuse-a-percussion.jpg', 'Perceuse-visseuse 18 V avec fonction percussion pour percer la brique et le parpaing. Batterie et chargeur fournis.', 'neuf', '2026-11-15', 1, 0),
(3, 'Perceuse filaire', 'perceuse-filaire.jpg', 'Perceuse filaire 600 W, simple et robuste, pour le perçage bois et métal. Câble de 3 m.', 'bon', '2026-11-08', 1, 0),
(4, 'Perceuse à percussion', 'perceuse-a-percussion.jpg', 'Perceuse à percussion 750 W avec poignée latérale et butée de profondeur. Pour fixer étagères et tringles dans le mur.', 'usé', '2026-11-01', 1, 0),
(5, 'Perforateur SDS+', 'perforateur-sds.jpg', 'Perforateur 800 W pour percer le béton. Livré avec 3 forets SDS+ et un burin.', 'bon', '2026-10-25', 1, 0),
(6, 'Perforateur-burineur filaire', 'perforateur-burineur-filaire.jpg', 'Perforateur 1100 W avec mode burinage pour décoller du carrelage ou saigner un mur.', 'bon', '2026-10-18', 1, 0),
(7, 'Perceuse d&#039;angle', 'perceuse-d-angle.jpg', 'Perceuse compacte à tête coudée pour percer et visser dans les espaces étroits (entre deux montants, dans un meuble).', 'neuf', '2026-10-11', 1, 0),
(8, 'Perceuse à colonne', 'perceuse-a-colonne.jpg', 'Perceuse d&#039;établi 500 W pour des perçages parfaitement droits. Lourde : prévoir une voiture pour le transport.', 'bon', '2026-12-03', 1, 0),
(9, 'Support de perçage', 'support-de-percage.jpg', 'Support vertical qui transforme une perceuse portative en perceuse à colonne. Perceuse fournie.', 'bon', '2026-09-27', 1, 0),
(10, 'Visseuse à chocs', 'visseuse-a-choc.jpg', 'Visseuse à chocs 18 V pour visser de longues vis dans le bois de charpente ou de terrasse.', 'bon', '2026-09-20', 1, 0),
(11, 'Visseuse à chocs compacte', 'visseuse-a-choc-compacte.jpg', 'Version légère et compacte de la visseuse à chocs, pratique en hauteur. Batterie et chargeur fournis.', 'neuf', '2026-09-13', 1, 0),
(12, 'Outil rotatif multifonction', 'outil-rotatif-multifonction.jpg', 'Mini-outil avec plus de 30 accessoires : découpe, gravure, ponçage et polissage de précision.', 'bon', '2026-09-06', 1, 0),
(13, 'Scie circulaire', 'scie-circulaire.jpg', 'Scie circulaire 1200 W, lame de 190 mm et guide parallèle. Pour débiter panneaux et planches.', 'bon', '2026-08-30', 2, 0),
(14, 'Scie sauteuse', 'scie-sauteuse.jpg', 'Scie sauteuse pendulaire avec lames bois et métal, pour les découpes droites ou courbes.', 'neuf', '2026-08-23', 2, 0),
(15, 'Scie sabre', 'scie-sabre.jpg', 'Scie sabre 900 W pour la démolition et l&#039;élagage : coupe bois, métal et PVC.', 'bon', '2026-08-16', 2, 0),
(16, 'Scie à onglet électrique', 'scie-a-onglet-electrique.jpg', 'Scie à onglet radiale 1500 W pour des coupes d&#039;angle précises : plinthes, lames de terrasse, moulures.', 'bon', '2026-08-09', 2, 0),
(17, 'Boîte à onglet avec scie', 'boite-a-onglet-avec-scie.jpg', 'Boîte à onglet manuelle et sa scie, pour couper baguettes et moulures à 45° ou 90°.', 'usé', '2026-08-02', 2, 0),
(18, 'Scie égoïne', 'scie-egoine.jpg', 'Scie égoïne 50 cm à denture trempée pour les coupes courantes dans le bois.', 'bon', '2026-07-26', 2, 0),
(19, 'Scie japonaise', 'scie-japonaise.jpg', 'Scie à coupe tirante très fine pour les assemblages et les coupes affleurantes.', 'neuf', '2026-07-19', 2, 0),
(20, 'Scie à métaux', 'scie-a-metaux.jpg', 'Monture de scie à métaux avec lame de rechange, pour tubes, tiges filetées et profilés.', 'bon', '2026-07-12', 2, 0),
(21, 'Scie à bûches', 'scie-a-buches.jpg', 'Scie à archet de 60 cm pour couper le bois de chauffage et les grosses branches.', 'bon', '2026-07-05', 2, 0),
(22, 'Scie à chantourner', 'scie-a-chantourner.jpg', 'Scie à main pour découper des formes et des courbes fines dans le bois mince ou le contreplaqué.', 'bon', '2026-06-28', 2, 0),
(23, 'Ponceuse excentrique', 'ponceuse-excentrique.jpg', 'Ponceuse 125 mm avec aspiration des poussières, pour un ponçage fin sans traces.', 'bon', '2026-06-21', 3, 0),
(24, 'Ponceuse à bande', 'ponceuse-a-bande.jpg', 'Ponceuse à bande 75 mm pour dégrossir rapidement les grandes surfaces : portes, plateaux, parquet.', 'usé', '2026-06-14', 3, 0),
(25, 'Ponceuse triangulaire', 'ponceuse-triangulaire.jpg', 'Ponceuse de détail à semelle triangulaire pour les angles et recoins.', 'bon', '2026-11-24', 3, 0),
(26, 'Cale à poncer', 'cale-a-poncer.jpg', 'Cale à main pour poncer à la main avec du papier abrasif, sur surfaces planes.', 'bon', '2026-11-17', 3, 0),
(27, 'Disques à lamelles (lot)', 'disques-a-lamelles-lot.jpg', 'Lot de disques à lamelles 125 mm pour meuleuse : décapage et ébavurage du métal.', 'neuf', '2026-11-10', 3, 0),
(28, 'Éponges abrasives (lot)', 'eponges-abrasives-lot.jpg', 'Lot d&#039;éponges abrasives grain moyen et fin pour poncer les moulures et les enduits.', 'neuf', '2026-11-03', 3, 0),
(29, 'Papier abrasif (assortiment)', 'papier-abrasif-assortiment.jpg', 'Assortiment de feuilles abrasives grains 80 à 240.', 'neuf', '2026-10-27', 3, 0),
(30, 'Rouleau abrasif', 'rouleau-abrasif.jpg', 'Rouleau de toile abrasive à découper selon les besoins.', 'neuf', '2026-10-20', 3, 0),
(31, 'Cisaille à haie', 'cisaille-a-haie.jpg', 'Cisaille manuelle à lames ondulées pour tailler haies et arbustes.', 'bon', '2026-10-13', 4, 0),
(32, 'Cisaille à gazon', 'cisaille-a-gazon.jpg', 'Cisaille pour les bordures de pelouse et les zones où la tondeuse ne passe pas.', 'bon', '2026-10-06', 4, 0),
(33, 'Coupe-branches', 'coupe-branches.jpg', 'Coupe-branches à bras longs pour des branches jusqu&#039;à 4 cm de diamètre.', 'bon', '2026-09-29', 4, 0),
(34, 'Sécateur', 'secateur.jpg', 'Sécateur à lames franches pour la taille des rosiers, arbustes et fruitiers.', 'neuf', '2026-09-22', 4, 0),
(35, 'Scie d&#039;élagage pliante', 'scie-d-elagage-pliante.jpg', 'Scie pliante à denture japonaise pour couper les branches vertes.', 'bon', '2026-09-15', 4, 0),
(36, 'Bêche', 'beche.jpg', 'Bêche en acier pour retourner la terre du potager.', 'bon', '2026-09-08', 4, 0),
(37, 'Pelle', 'pelle.jpg', 'Pelle ronde pour creuser, déplacer de la terre ou du sable.', 'usé', '2026-09-01', 4, 0),
(38, 'Fourche à bêcher', 'fourche-a-becher.jpg', 'Fourche à 4 dents pour aérer une terre lourde et récolter les pommes de terre.', 'bon', '2026-08-25', 4, 0),
(39, 'Râteau', 'rateau.jpg', 'Râteau 14 dents pour niveler la terre et préparer les semis.', 'bon', '2026-08-18', 4, 0),
(40, 'Balai à feuilles', 'balai-a-feuilles.jpg', 'Balai à gazon à dents souples pour ramasser feuilles mortes et mousse.', 'bon', '2026-08-11', 4, 0),
(41, 'Binette', 'binette.jpg', 'Binette pour désherber et ameublir la terre entre les rangs.', 'bon', '2026-08-04', 4, 0),
(42, 'Serfouette', 'serfouette.jpg', 'Serfouette lame et fourche pour biner, sarcler et tracer les sillons.', 'usé', '2026-07-28', 4, 0),
(43, 'Cultivateur', 'cultivateur.jpg', 'Cultivateur à 3 dents pour griffer et aérer la terre en surface.', 'bon', '2026-07-21', 4, 0),
(44, 'Griffe de jardin', 'griffe-de-jardin.jpg', 'Griffe à manche long pour émietter la terre et arracher les mauvaises herbes.', 'bon', '2026-07-14', 4, 0),
(45, 'Fourchette à main', 'fourchette-a-main.jpg', 'Petite fourche à main pour les jardinières et les massifs.', 'neuf', '2026-07-07', 4, 0),
(46, 'Transplantoir', 'transplantoir.jpg', 'Petite pelle à main pour planter et repiquer fleurs et légumes.', 'neuf', '2026-06-30', 4, 0),
(47, 'Plantoir à bulbes gradué', 'plantoir-a-bulbes-gradue.jpg', 'Plantoir gradué pour planter les bulbes à la bonne profondeur.', 'bon', '2026-06-23', 4, 0),
(48, 'Agenouilloir', 'agenouilloir.jpg', 'Coussin en mousse épaisse pour jardiner à genoux sans se faire mal.', 'bon', '2026-06-16', 4, 0),
(49, 'Arrosoir 10 L', 'arrosoir-10-l.jpg', 'Arrosoir 10 litres avec pomme d&#039;arrosage amovible.', 'bon', '2026-11-26', 4, 0),
(50, 'Brouette', 'brouette.jpg', 'Brouette 100 litres à roue gonflable pour transporter terre, gravats et déchets verts.', 'usé', '2026-11-19', 4, 0),
(51, 'Pistolet à peinture électrique', 'pistolet-a-peinture-electrique.jpg', 'Pistolet 600 W pour peintures, lasures et vernis. Idéal pour clôtures et volets.', 'neuf', '2026-12-02', 5, 0),
(52, 'Rouleau à peinture', 'rouleau-a-peinture.jpg', 'Rouleau 180 mm à poils moyens pour murs et plafonds. Manchon lavé après chaque prêt.', 'bon', '2026-11-05', 5, 0),
(53, 'Bac à peinture', 'bac-a-peinture.jpg', 'Bac avec grille d&#039;essorage pour rouleaux jusqu&#039;à 250 mm.', 'bon', '2026-10-29', 5, 0),
(54, 'Perche télescopique', 'perche-telescopique.jpg', 'Perche de 1 à 2 m qui se visse sur le rouleau pour peindre les plafonds sans escabeau.', 'bon', '2026-10-22', 5, 0),
(55, 'Brosse large', 'brosse-large.jpg', 'Brosse plate de 100 mm pour les grandes surfaces, lasures et colles.', 'usé', '2026-10-15', 5, 0),
(56, 'Pinceau plat', 'pinceau-plat.jpg', 'Pinceau plat de 50 mm pour boiseries, portes et fenêtres.', 'bon', '2026-10-08', 5, 0),
(57, 'Pinceau à réchampir', 'pinceau-a-rechampir.jpg', 'Pinceau fin à bout biseauté pour les finitions le long des angles et des plinthes.', 'neuf', '2026-10-01', 5, 0),
(58, 'Spatule à enduire', 'spatule-a-enduire.jpg', 'Couteau à enduire inox de 100 mm pour reboucher les trous et lisser l&#039;enduit.', 'bon', '2026-09-24', 5, 0),
(59, 'Malaxeur à peinture', 'malaxeur-a-peinture.jpg', 'Fouet mélangeur à monter sur une perceuse pour peinture, enduit et colle.', 'bon', '2026-09-17', 5, 0),
(60, 'Télémètre laser', 'telemetre-laser.jpg', 'Mesure les distances jusqu&#039;à 40 m et calcule surfaces et volumes.', 'neuf', '2026-09-10', 6, 0),
(61, 'Mètre ruban 5 m', 'metre-ruban-5-m.jpg', 'Mètre ruban 5 m avec blocage et crochet magnétique.', 'bon', '2026-09-03', 6, 0),
(62, 'Niveau à bulle 60 cm', 'niveau-a-bulle-60-cm.jpg', 'Niveau aluminium 60 cm avec 3 fioles : horizontal, vertical et 45°.', 'bon', '2026-08-27', 6, 0),
(63, 'Équerre de menuisier', 'equerre-de-menuisier.jpg', 'Équerre à chapeau 30 cm pour tracer et vérifier les angles droits.', 'bon', '2026-08-20', 6, 0),
(64, 'Pied à coulisse', 'pied-a-coulisse.jpg', 'Pied à coulisse 150 mm, précision au dixième de millimètre.', 'neuf', '2026-08-13', 6, 0),
(65, 'Cordeau traceur', 'cordeau-traceur.jpg', 'Cordeau de 30 m avec poudre bleue pour tracer de longues lignes droites.', 'bon', '2026-08-06', 6, 0),
(66, 'Roue de mesure', 'roue-de-mesure.jpg', 'Odomètre à roue pour mesurer les grandes distances : jardin, clôture, allée.', 'bon', '2026-07-30', 6, 0),
(67, 'Nettoyeur haute pression', 'nettoyeur-haute-pression.jpg', 'Nettoyeur 130 bars avec enrouleur, lance et brosse pour terrasses, façades et véhicules.', 'bon', '2026-12-04', 7, 0),
(68, 'Nettoyeur vapeur', 'nettoyeur-vapeur.jpg', 'Nettoyeur vapeur pour carrelage, joints et sols, sans produit chimique.', 'bon', '2026-07-16', 7, 0),
(69, 'Aspirateur de chantier', 'aspirateur-de-chantier.jpg', 'Aspirateur eau et poussière, idéal après des travaux de perçage ou de ponçage.', 'usé', '2026-07-09', 7, 0),
(70, 'Balai-brosse', 'balai-brosse.jpg', 'Balai-brosse à poils durs pour lessiver terrasses et sols extérieurs.', 'bon', '2026-07-02', 7, 0),
(71, 'Raclette à vitres', 'raclette-a-vitres.jpg', 'Raclette 35 cm pour vitres, baies vitrées et parois de douche.', 'neuf', '2026-06-25', 7, 0),
(72, 'Seau essoreur à roulettes', 'seau-essoreur-a-roulettes.jpg', 'Seau de lavage 25 L avec presse essoreuse, monté sur roulettes.', 'bon', '2026-06-18', 7, 0),
(73, 'Échelle télescopique 3,8 m', 'echelle-telescopique-3-8-m.jpg', 'Échelle aluminium télescopique, très compacte une fois repliée. Charge max 150 kg.', 'bon', '2026-11-28', 8, 0),
(74, 'Échelle articulée multiposition', 'echelle-articulee-multiposition.jpg', 'Échelle 4×4 marches utilisable en escabeau, en échelle droite ou en plateforme.', 'bon', '2026-11-21', 8, 0),
(75, 'Échelle coulissante 2 plans', 'echelle-coulissante-2-plans.jpg', 'Échelle coulissante aluminium, jusqu&#039;à 6 m déployée. Pour gouttières et façades.', 'usé', '2026-11-14', 8, 0),
(76, 'Échelle simple 3 m', 'echelle-simple-3-m.jpg', 'Échelle droite légère de 3 m pour les petits travaux en hauteur.', 'bon', '2026-11-07', 8, 0),
(77, 'Échelle de toit', 'echelle-de-toit.jpg', 'Échelle à crochets à poser sur la toiture pour accéder aux tuiles et à la cheminée.', 'bon', '2026-10-31', 8, 0),
(78, 'Escabeau 5 marches', 'escabeau-5-marches.jpg', 'Escabeau aluminium 5 marches avec plateforme et tablette porte-outils.', 'bon', '2026-10-24', 8, 0),
(79, 'Escabeau 3 marches', 'escabeau-3-marches.jpg', 'Escabeau pliant 3 marches antidérapantes, stable et léger.', 'neuf', '2026-10-17', 8, 0),
(80, 'Marchepied 2 marches', 'marchepied-2-marches.jpg', 'Petit marchepied pliant pour atteindre les placards et étagères hautes.', 'bon', '2026-10-10', 8, 0),
(81, 'Décapeur thermique', NULL, 'Décapeur 2000 W (retiré car hors service).', 'usé', '2026-02-07', 5, 1),
(82, 'Tronçonneuse', 'c450908917b7e1e3.jpg', 'Tronçonneuse thermique pour l&#039;élagage et la coupe du bois de chauffage. Gants et lunettes de protection indispensables.', 'neuf', '2026-12-04', 4, 0);

INSERT INTO `emprunts` (`id`, `date_demande`, `date_debut`, `date_retour_prevue`, `date_retour_reel`, `statut`, `membres_id`, `outils_id`) VALUES
(1, '2026-11-12', '2026-11-14', '2026-11-21', NULL, 'en_cours', 2, 5),
(2, '2026-11-23', '2026-11-25', '2026-12-05', NULL, 'en_cours', 3, 31),
(3, '2026-12-03', '2026-12-05', '2026-12-12', NULL, 'en_attente', 3, 1),
(4, '2026-10-15', '2026-10-17', '2026-10-28', '2026-10-28', 'rendu', 2, 23),
(5, '2026-11-05', '2026-11-07', '2026-11-11', '2026-11-11', 'rendu', 3, 60),
(6, '2026-11-16', '2026-11-18', '2026-11-21', NULL, 'annule', 3, 13),
(7, '2026-08-20', '2026-08-22', '2026-08-29', '2026-08-29', 'rendu', 2, 81),
(8, '2026-09-30', '2026-10-03', '2026-10-07', '2026-10-07', 'rendu', 3, 67),
(9, '2026-12-04', '2027-01-13', '2027-01-23', NULL, 'en_attente', 4, 50);

INSERT INTO `avis` (`id`, `note`, `commentaire`, `emprunts_id`) VALUES
(1, 5, 'Très efficace, j&#039;ai poncé tout mon parquet en un week-end.', 4),
(2, 4, 'Pratique et précis, bien plus rapide qu&#039;un mètre ruban.', 5),
(3, 5, 'Ma terrasse est comme neuve. Super service !', 8);

INSERT INTO `messages` (`id`, `nom`, `email`, `sujet`, `contenu`, `date_envoi`, `traite`, `membres_id`) VALUES
(1, 'Sophie Martin', 'sophie.martin@exemple.fr', 'Don de matériel', 'Bonjour, je déménage et j&#039;ai une scie sauteuse et une ponceuse en bon état. Est-ce que l&#039;association accepte les dons ? Merci !', '2026-12-02 10:37:06', 0, NULL),
(2, 'Yanis', 'yanis@exemple.fr', 'Prolonger mon emprunt ?', 'Bonjour, est-il possible de garder la cisaille à haie une semaine de plus ? Personne d&#039;autre ne l&#039;a réservée. Merci.', '2026-12-04 05:37:06', 0, 3),
(3, 'Camille', 'camille@exemple.fr', 'Horaires des fêtes', 'Bonjour, le local sera-t-il ouvert pendant les vacances de Noël ?', '2026-11-14 10:37:06', 1, 2);

-- L1 : cotisations 2026 de Marc, Camille, Yanis et Lucie ; 2027 déjà réglée par Marc et Lucie.
-- Hugo n'a pas réglé sa cotisation : il peut consulter le catalogue mais pas réserver.
INSERT INTO `adhesions` (`id`, `annee`, `montant`, `moyen`, `membres_id`, `date_paiement`) VALUES
(1, 2026, 15.00, 'cheque', 1, '2026-05-20'),
(2, 2026, 15.00, 'especes', 2, '2026-09-05'),
(3, 2026, 15.00, 'cheque', 3, '2026-10-21'),
(4, 2026, 15.00, 'especes', 4, '2026-12-02'),
(5, 2027, 15.00, 'especes', 1, '2026-12-09'),
(6, 2027, 15.00, 'cheque', 4, '2026-12-09');

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
