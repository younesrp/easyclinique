<?php
// Copier l'image de l'en-tête arabe dans le dossier public
$src  = 'C:/Users/PC/.gemini/antigravity/brain/6baaa323-d446-429e-ad67-f905ef6ae43e/arabic_header_1778903743715.png';
$dest = __DIR__ . '/public/images/arabic_header.png';

if (!is_dir(__DIR__ . '/public/images')) {
    mkdir(__DIR__ . '/public/images', 0755, true);
}

if (copy($src, $dest)) {
    echo "Copié vers : $dest\n";
} else {
    echo "ERREUR lors de la copie\n";
}

// Copier aussi vers l'app installée
$destInstalled = 'C:/Users/PC/AppData/Local/Programs/easyclinique/resources/app.asar.unpacked/resources/app/public/images/arabic_header.png';
$dirInstalled  = dirname($destInstalled);

if (!is_dir($dirInstalled)) {
    mkdir($dirInstalled, 0755, true);
}

if (copy($src, $destInstalled)) {
    echo "Copié vers l'app installée : $destInstalled\n";
} else {
    echo "ERREUR copie app installée\n";
}
