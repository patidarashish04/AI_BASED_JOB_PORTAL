<?php
declare(strict_types=1);

/**
 * Base model. All models under app/models extend this for PDO access.
 */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
}
