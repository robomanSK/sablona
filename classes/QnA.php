<?php
/**
 * Trieda QnA - Questions and Answers
 * Sprava otazok a odpovedí z databazy
 * 
 * Namespace: App\Classes
 * Extends: Database
 */

namespace App\Classes;

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Database.php';

class QnA extends Database {
    private string $tableName = 'qna_questions';
    private ?array $questions = null;

    /**
     * Konstruktor - inicializuje instanciu Database
     */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Nacita vsetky otazky a odpovede z databazy
     */
    public function loadQuestions(): bool {
        try {
            $connection = $this->getConnection();
            
            if ($connection === null) {
                trigger_error('Databaza nie je dostupna', E_USER_WARNING);
                return false;
            }

            $sql = "SELECT id, question, answer FROM {$this->tableName} ORDER BY id ASC";
            $this->questions = $this->fetchAll($sql);

            if (empty($this->questions)) {
                trigger_error('Ziadne otazky v databaze', E_USER_NOTICE);
                return false;
            }

            return true;
        } catch (Throwable $e) {
            trigger_error('Chyba pri nacitavani otazok: ' . $e->getMessage(), E_USER_WARNING);
            return false;
        }
    }

    /**
     * Vrati nacitane otazky a odpovede
     */
    public function getQuestions(): ?array {
        return $this->questions;
    }

    /**
     * Vrati jednu otazku s odpovedou podľa ID
     */
    public function getQuestionById(int $id): ?array {
        if ($this->questions === null) {
            $this->loadQuestions();
        }

        foreach ($this->questions as $question) {
            if ($question['id'] == $id) {
                return $question;
            }
        }

        return null;
    }

    /**
     * Pridat novu otazku do databazy
     */
    public function addQuestion(string $question, string $answer): bool {
        try {
            $connection = $this->getConnection();
            
            if ($connection === null) {
                trigger_error('Databaza nie je dostupna', E_USER_WARNING);
                return false;
            }

            $stmt = $this->prepare("INSERT INTO {$this->tableName} (question, answer) VALUES (?, ?)");
            
            if ($stmt === null) {
                trigger_error('Chyba pri priprave query: ' . $this->getLastError(), E_USER_WARNING);
                return false;
            }

            $stmt->bind_param('ss', $question, $answer);
            
            if (!$stmt->execute()) {
                trigger_error('Chyba pri vkladani: ' . $stmt->error, E_USER_WARNING);
                $stmt->close();
                return false;
            }

            $stmt->close();
            
            // Reset cache
            $this->questions = null;
            
            return true;
        } catch (Throwable $e) {
            trigger_error('Vynimka pri pridavani otazky: ' . $e->getMessage(), E_USER_WARNING);
            return false;
        }
    }

    /**
     * Aktualizuj existujucu otazku
     */
    public function updateQuestion(int $id, string $question, string $answer): bool {
        try {
            $connection = $this->getConnection();
            
            if ($connection === null) {
                trigger_error('Databaza nie je dostupna', E_USER_WARNING);
                return false;
            }

            $stmt = $this->prepare("UPDATE {$this->tableName} SET question = ?, answer = ? WHERE id = ?");
            
            if ($stmt === null) {
                trigger_error('Chyba pri priprave query: ' . $this->getLastError(), E_USER_WARNING);
                return false;
            }

            $stmt->bind_param('ssi', $question, $answer, $id);
            
            if (!$stmt->execute()) {
                trigger_error('Chyba pri aktualizacii: ' . $stmt->error, E_USER_WARNING);
                $stmt->close();
                return false;
            }

            $stmt->close();
            
            // Reset cache
            $this->questions = null;
            
            return true;
        } catch (Throwable $e) {
            trigger_error('Vynimka pri aktalizacii otazky: ' . $e->getMessage(), E_USER_WARNING);
            return false;
        }
    }

    /**
     * Zmaz otazku z databazy
     */
    public function deleteQuestion(int $id): bool {
        try {
            $connection = $this->getConnection();
            
            if ($connection === null) {
                trigger_error('Databaza nie je dostupna', E_USER_WARNING);
                return false;
            }

            $stmt = $this->prepare("DELETE FROM {$this->tableName} WHERE id = ?");
            
            if ($stmt === null) {
                trigger_error('Chyba pri priprave query: ' . $this->getLastError(), E_USER_WARNING);
                return false;
            }

            $stmt->bind_param('i', $id);
            
            if (!$stmt->execute()) {
                trigger_error('Chyba pri mazani: ' . $stmt->error, E_USER_WARNING);
                $stmt->close();
                return false;
            }

            $stmt->close();
            
            // Reset cache
            $this->questions = null;
            
            return true;
        } catch (Throwable $e) {
            trigger_error('Vynimka pri mazani otazky: ' . $e->getMessage(), E_USER_WARNING);
            return false;
        }
    }

    /**
     * Vrati pocet otazok
     */
    public function getQuestionsCount(): int {
        if ($this->questions === null) {
            $this->loadQuestions();
        }

        return is_array($this->questions) ? count($this->questions) : 0;
    }
}
?>
