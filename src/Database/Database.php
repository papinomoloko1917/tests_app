<?php

declare(strict_types=1);

namespace App\Database;

use PDO;
use RuntimeException;

final class Database
{
    private string $host;
    private string $port;
    private string $dbname;
    private string $username;
    private string $password;

    public function __construct()
    {
        $this->host = $this->getENV('POSTGRES_CONTAINER_NAME');
        $this->port = $this->getENV('POSTGRES_PORT');
        $this->dbname = $this->getENV('POSTGRES_DB');
        $this->username = $this->getENV('POSTGRES_ROOT_USER');
        $this->password = $this->getENV('POSTGRES_ROOT_PASSWORD');
    }

    public function conn(): PDO
    {
        $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbname}";

        return new PDO(
            $dsn,
            $this->username,
            $this->password
        );
    }

    private function getENV(string $key): string
    {
        $value = getenv($key);
        if ($value === false) {
            throw new RuntimeException("Переменная {$key} не найдена в файле ENV");
        }
        return $value;
    }
}
