<?php
/**
 * Setup skript na vytvorenie databázy
 * Spusti sa jednorazovo na nastavenie aplikácie
 */

require_once __DIR__ . '/config.php';

// Pripoj bez špecifikácie databázy
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die("Chyba pripojenia: " . $conn->connect_error);
}

$conn->set_charset(DB_CHARSET);

echo "<h2>Nastavovanie databázy...</h2>";

// 1. Vytvorenie databázy
$sqlCreateDb = "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` 
               CHARACTER SET " . DB_CHARSET . " 
               COLLATE utf8mb4_unicode_ci";

if ($conn->query($sqlCreateDb) === TRUE) {
    echo "✓ Databáza '" . DB_NAME . "' bola vytvorená/existuje.<br>";
} else {
    die("✗ Chyba pri tvorbe databázy: " . $conn->error);
}

// 2. Vyberi databázu
if (!$conn->select_db(DB_NAME)) {
    die("✗ Chyba pri výbere databázy: " . $conn->error);
}

// 3. Vytvorenie tabuľky qna_questions
$sqlCreateTable = "CREATE TABLE IF NOT EXISTS `qna_questions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(500) NOT NULL,
  `answer` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_created_at (`created_at`)
) ENGINE=InnoDB 
  DEFAULT CHARSET=" . DB_CHARSET . " 
  COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sqlCreateTable) === TRUE) {
    echo "✓ Tabuľka 'qna_questions' bola vytvorená/existuje.<br>";
} else {
    die("✗ Chyba pri tvorbe tabuľky: " . $conn->error);
}

// 4. Vloženie vzorových otázok (ak tabuľka je prázdna)
$checkData = $conn->query("SELECT COUNT(*) as count FROM `qna_questions`");
$row = $checkData->fetch_assoc();

if ($row['count'] == 0) {
    $questions = [
        [
            'question' => 'Ako dlho trvá vytvorenie web stránky?',
            'answer' => 'Záleží od rozsahu projektu. Jednoduchá stránka trvá zvyčajne 1–2 týždne, komplexnejšie projekty môžu trvať aj niekoľko mesiacov.'
        ],
        [
            'question' => 'Aké technológie používate?',
            'answer' => 'Používame HTML, CSS, JavaScript a PHP. Podľa potreby aj ďalšie frameworky a knižnice.'
        ],
        [
            'question' => 'Poskytujete aj správu web stránky po odovzdaní?',
            'answer' => 'Áno, ponúkame dlhodobú správu, aktualizácie obsahu aj technickú podporu.'
        ],
        [
            'question' => 'Ako prebieha spolupráca?',
            'answer' => 'Začíname úvodným stretnutím, kde si ujasníme požiadavky. Následne pripravíme návrh, zapracujeme pripomienky a odovzdáme hotový projekt.'
        ]
    ];

    foreach ($questions as $q) {
        $question = $conn->real_escape_string($q['question']);
        $answer = $conn->real_escape_string($q['answer']);
        
        $sqlInsert = "INSERT INTO `qna_questions` (`question`, `answer`) 
                      VALUES ('$question', '$answer')";
        
        if (!$conn->query($sqlInsert)) {
            die("✗ Chyba pri vkladaní: " . $conn->error);
        }
    }
    echo "✓ Vzorové otázky boli vložené.<br>";
} else {
    echo "✓ Tabuľka už obsahuje údaje (" . $row['count'] . " otázok).<br>";
}

$conn->close();

echo "<br><h3 style='color: green;'>✓ Nastavenie bolo úspešne dokončené!</h3>";
echo "<p><a href='qna.php'>Prejít na Q&A stránku →</a></p>";
?>
