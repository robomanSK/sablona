# Návod na nastavenie databázy

## Kroky na vytvorenie databázy:

### Možnosť 1: PhpMyAdmin (najľahšie)

1. Otvor **phpMyAdmin** (zvyčajne na `http://localhost/phpmyadmin`)
2. Klikni na **"Nová"** alebo **"New"** v ľavom paneli
3. Zadaj meno databázy: `sablona_db`
4. Vyber charset: **utf8mb4**
5. Klikni **"Vytvoriť"** (Create)
6. Teraz na otvorení novo vytvorenej databázy:
   - Klikni na záložku **"SQL"**
   - Skopíruj obsah súboru `database.sql`
   - Vlož do textového poľa v phpMyAdmine
   - Klikni **"Vykonať"** (Execute)

### Možnosť 2: MySQL Command Line

1. Otvor príkazový riadok / terminál
2. Spusti MySQL:
   ```bash
   mysql -u root -p
   ```
   (ak máš heslo, zadaj ho; ak nie, stlač Enter)

3. Skopíruj a vlož obsah súboru `database.sql`:
   ```sql
   CREATE DATABASE IF NOT EXISTS `sablona_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE `sablona_db`;
   CREATE TABLE IF NOT EXISTS `qna_questions` (
     `id` INT AUTO_INCREMENT PRIMARY KEY,
     `question` VARCHAR(500) NOT NULL,
     `answer` TEXT NOT NULL,
     `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     INDEX idx_created_at (`created_at`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
   
   INSERT INTO `qna_questions` (`question`, `answer`) VALUES ...
   ```

4. Stlač Enter na spustenie

## Overenie vytvorenia databázy:

Po vytvorení databázy sa údaje zobrazia na stránke `http://localhost/sablona/qna.php`

Ak sa zobrazujú chyby:
- Skontroluj, že v `config.php` sú správne údaje (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`)
- Uisti sa, že MySQL server je spustený (XAMPP)
- Skontroluj oprávnenia MySQL užívateľa (root)

## Štruktúra databázy:

**Tabuľka: `qna_questions`**
| Stĺpec | Typ | Popis |
|--------|-----|-------|
| id | INT | Primárny kľúč, auto-increment |
| question | VARCHAR(500) | Otázka |
| answer | TEXT | Odpoveď |
| created_at | TIMESTAMP | Čas vytvorenia záznamu |

## Skúšanie na stránke:

Keď je databáza vytvorená a dáta sú vložené, návštev:
- **Stránka Q&A**: `http://localhost/sablona/qna.php`
- Otázky by sa mali zobrazovať z databázy
- Môžeš prepínať medzi **svetlým a tmavým režimom** cez ikonu mesiac/slnko v navigácii
