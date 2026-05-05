-- SQL skript na vytvorenie databazy sablona_db
-- Spustit v phpMyAdmine alebo cez MySQL command line

-- Vytvorenie databazy
CREATE DATABASE IF NOT EXISTS `sablona_db` 
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

USE `sablona_db`;

-- Vytvorenie tabulky qna_questions
CREATE TABLE IF NOT EXISTS `qna_questions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(500) NOT NULL,
  `answer` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_created_at (`created_at`)
) ENGINE=InnoDB 
  DEFAULT CHARSET=utf8mb4 
  COLLATE=utf8mb4_unicode_ci;

-- Vkladanie vzorových otazok a odpovedí
INSERT INTO `qna_questions` (`question`, `answer`) VALUES
(
  'Ako dlho trvá vytvorenie web stránky?',
  'Záleží od rozsahu projektu. Jednoduchá stránka trvá zvyčajne 1–2 týždne, komplexnejšie projekty môžu trvať aj niekoľko mesiacov.'
),
(
  'Aké technológie používate?',
  'Používame HTML, CSS, JavaScript a PHP. Podľa potreby aj ďalšie frameworky a knižnice.'
),
(
  'Poskytujete aj správu web stránky po odovzdaní?',
  'Áno, ponúkame dlhodobú správu, aktualizácie obsahu aj technickú podporu.'
),
(
  'Ako prebieha spolupráca?',
  'Začíname úvodným stretnutím, kde si ujasníme požiadavky. Následne pripravíme návrh, zapracujeme pripomienky a odovzdáme hotový projekt.'
);
