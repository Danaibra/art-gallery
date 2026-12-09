<?php

class Database
{
    private $settings;
    private $pdo = null;

    public function __construct($settings)
    {
        $this->settings = $settings;
    }

    public function all($sql, $params = [])
    {
        $statement = $this->run($sql, $params);
        return $statement->fetchAll();
    }

    public function one($sql, $params = [])
    {
        $statement = $this->run($sql, $params);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }
        return $row;
    }

    public function execute($sql, $params = [])
    {
        $statement = $this->run($sql, $params);
        return $statement->rowCount();
    }

    public function insert($sql, $params = [])
    {
        $this->run($sql, $params);
        return (int) $this->connection()->lastInsertId();
    }

    private function run($sql, $params)
    {
        $statement = $this->connection()->prepare($sql);
        $statement->execute($params);
        return $statement;
    }

    // Connects to MySQL only when the first query runs. Prepared statements protect against SQL injection.
    private function connection()
    {
        if ($this->pdo === null) {
            // Use unix_socket for Google Cloud SQL (/cloudsql/...), otherwise normal TCP host
            $hostPart = strpos($this->settings['host'], '/') === 0
                ? 'unix_socket=' . $this->settings['host']
                : 'host=' . $this->settings['host'];

            $dsn = 'mysql:' . $hostPart
                . ';dbname=' . $this->settings['name']
                . ';charset=' . $this->settings['charset'];

            $this->pdo = new PDO($dsn, $this->settings['user'], $this->settings['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return $this->pdo;
    }
}
