<?php
$db  = 'C:/Users/PC/AppData/Roaming/easyclinique/database/database.sqlite';
$pdo = new PDO("sqlite:$db");
$now = date('Y-m-d H:i:s');

// Ajouter INPE dans la DB installée
$stmt = $pdo->prepare('INSERT OR IGNORE INTO clinic_settings (key,value,created_at,updated_at) VALUES (?,?,?,?)');
$stmt->execute(['clinic_inpe', '031128994', $now, $now]);

// Ajouter aussi dans la DB de développement
$db2  = 'e:/younes/easyclinique/database/database.sqlite';
$pdo2 = new PDO("sqlite:$db2");
$stmt2 = $pdo2->prepare('INSERT OR IGNORE INTO clinic_settings (key,value,created_at,updated_at) VALUES (?,?,?,?)');
$stmt2->execute(['clinic_inpe', '031128994', $now, $now]);

echo "INPE ajoute dans les deux bases.\n";
echo "Rows DB installee: " . $pdo->query('SELECT COUNT(*) FROM clinic_settings')->fetchColumn() . "\n";
