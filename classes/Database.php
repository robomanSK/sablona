<?php
/**
 * Trieda Database
 * Sprava pripojenia a operacii s MySQL databazou
 */

namespace App\Classes;

require_once __DIR__ . '/../config.php';

class Database {
    private static ?Database $instance = null;
    private ?\mysqli $connection = null;
    private string $lastError = '';

    /**
     * Konstruktor - protected aby ho mohli volať dedené triedy
     */
    protected function __construct() {
        // Nepripájame sa hneď, len neskôr keď je to potrebné
    }

    /**
     * Singleton pattern - vrati jedinu instanciu triedy
     */
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Pripoji sa k databaze
     */
    private function connect(): bool {
        try {
            $this->connection = new \mysqli(
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME
            );

            // Skontroluj pripojenie
            if ($this->connection->connect_error) {
                $this->handleError('Chyba pripojenia: ' . $this->connection->connect_error);
                return false;
            }

            // Nastav charset
            if (!$this->connection->set_charset(DB_CHARSET)) {
                $this->handleError('Chyba pri nastaveni charset: ' . $this->connection->error);
                return false;
            }

            return true;
        } catch (Throwable $e) {
            $this->handleError('Vynimka pri pripojeni: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Vrati pripojenie
     */
    public function getConnection(): ?\mysqli {
        if ($this->connection === null) {
            $this->connect();
        }
        return $this->connection;
    }

    /**
     * Vykonaj SELECT query
     */
    public function query(string $sql): bool {
        if ($this->connection === null) {
            $this->handleError('Pripojenie nie je dostupne');
            return false;
        }

        if ($this->connection->query($sql) === false) {
            $this->handleError('Query chyba: ' . $this->connection->error);
            return false;
        }

        return true;
    }

    /**
     * Vrati vysledky query ako pole asociativnych polí
     */
    public function fetchAll(string $sql): array {
        if ($this->connection === null) {
            $this->handleError('Pripojenie nie je dostupne');
            return [];
        }

        $result = $this->connection->query($sql);
        
        if ($result === false) {
            $this->handleError('Query chyba: ' . $this->connection->error);
            return [];
        }

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Vrati jeden riadok z query
     */
    public function fetch(string $sql): ?array {
        if ($this->connection === null) {
            $this->handleError('Pripojenie nie je dostupne');
            return null;
        }

        $result = $this->connection->query($sql);
        
        if ($result === false) {
            $this->handleError('Query chyba: ' . $this->connection->error);
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Vrati jeden stlpec z query
     */
    public function fetchOne(string $sql) {
        $row = $this->fetch($sql);
        if ($row === null) {
            return null;
        }
        return reset($row);
    }

    /**
     * Pripravi prepared statement
     */
    public function prepare(string $sql): ?\mysqli_stmt {
        if ($this->connection === null) {
            $this->handleError('Pripojenie nie je dostupne');
            return null;
        }

        $stmt = $this->connection->prepare($sql);
        
        if ($stmt === false) {
            $this->handleError('Prepare chyba: ' . $this->connection->error);
            return null;
        }

        return $stmt;
    }

    /**
     * Vrati poslednu chybu
     */
    public function getLastError(): string {
        return $this->lastError;
    }

    /**
     * Spracuj chybu
     */
    private function handleError(string $message): void {
        $this->lastError = $message;
        
        if (DISPLAY_ERRORS) {
            error_log('Database Error: ' . $message);
        }
    }

    /**
     * Zatvor pripojenie
     */
    public function close(): void {
        if ($this->connection !== null) {
            $this->connection->close();
            $this->connection = null;
        }
    }

    /**
     * Destruktor - zatvor pripojenie
     */
    public function __destruct() {
        $this->close();
    }
}
?>
