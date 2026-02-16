<?php

// Charge l'autoload de Composer
require __DIR__ . '/vendor/autoload.php';

// Import des classes Intervention
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

// Création du gestionnaire d’images avec le driver GD
$manager = new ImageManager(new Driver());

// Dossier des images principales
$uploadDir = __DIR__ . '/uploads/';

// Dossier des miniatures
$thumbDir  = __DIR__ . '/uploads/thumbs/';

// Tableau pour stocker les chemins des images uploadées
$uploadedImages = [];

// 🔥 Limite à 100 images maximum
$files = array_slice($_FILES['images']['name'], 0, 100);

// Boucle sur chaque image
foreach ($files as $key => $value) {

    // Vérifie qu’il n’y a pas d’erreur d’upload
    if ($_FILES['images']['error'][$key] === 0) {

        // Chemin temporaire du fichier
        $tmpName = $_FILES['images']['tmp_name'][$key];

        // Génère un nom unique
        $newName = uniqid() . '.jpg';

        // Lecture de l’image
        $image = $manager->read($tmpName);

        // --- IMAGE PRINCIPALE ---
        $image->scale(width: 1000); // Redimensionne largeur max 1000px
        $image->save($uploadDir . $newName, quality: 85);

        // --- THUMBNAIL ---
        $thumb = $manager->read($tmpName);
        $thumb->scale(width: 250); // Miniature 250px
        $thumb->save($thumbDir . $newName, quality: 80);

        // Stocke le chemin relatif
        $uploadedImages[] = 'uploads/' . $newName;

        echo "Upload OK : " . $newName . "<br>";
    }
}

// Affiche le tableau final
echo "<pre>";
print_r($uploadedImages);
echo "</pre>";
