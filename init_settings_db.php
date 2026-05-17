<?php
$db = 'C:/Users/PC/AppData/Roaming/easyclinique/database/database.sqlite';
$pdo = new PDO("sqlite:$db");

$pdo->exec('CREATE TABLE IF NOT EXISTS clinic_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    key TEXT UNIQUE,
    value TEXT,
    created_at TEXT,
    updated_at TEXT
)');

$now = date('Y-m-d H:i:s');
$defaults = [
    ['doctor_name_fr',  'Dr. Ala-eddine MOUQLA'],
    ['doctor_title_fr', 'MEDECIN GENERALISTE'],
    ['doctor_qual1_fr', 'Laureat de la faculte de medecine et de pharmacie RABAT'],
    ['doctor_qual2_fr', 'D.I.U Maladies sexuellement transmissibles'],
    ['doctor_qual3_fr', 'Agree pour la visite du permis de conduire'],
    ['doctor_qual4_fr', 'Ex medecin colonel des Forces armees royales'],
    ['clinic_city',     'Oujda'],
    ['clinic_address',  'Lazaret , Boulevard Ennarjis n 29, en face cafe Abdou , Oujda'],
    ['clinic_phone_fix','0536740210'],
    ['clinic_phone_gsm','0624622704'],
];

foreach ($defaults as $r) {
    $stmt = $pdo->prepare('INSERT OR IGNORE INTO clinic_settings (key,value,created_at,updated_at) VALUES (?,?,?,?)');
    $stmt->execute([$r[0], $r[1], $now, $now]);
}

echo "Table clinic_settings creee et donnees inserees avec succes.\n";
echo "Rows: " . $pdo->query('SELECT COUNT(*) FROM clinic_settings')->fetchColumn() . "\n";
