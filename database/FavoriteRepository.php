<?php

class FavoriteRepository
{
    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function has($userId, $artworkId)
    {
        $sql = "SELECT 1 FROM favorites WHERE user_id = ? AND artwork_id = ?";
        $row = $this->db->one($sql, [$userId, $artworkId]);

        if ($row === null) {
            return false;
        }
        return true;
    }

    public function add($userId, $artworkId)
    {
        // INSERT IGNORE skips duplicates if the user double-clicks the heart
        $sql = "INSERT IGNORE INTO favorites (user_id, artwork_id) VALUES (?, ?)";
        $this->db->execute($sql, [$userId, $artworkId]);
    }

    public function remove($userId, $artworkId)
    {
        $sql = "DELETE FROM favorites WHERE user_id = ? AND artwork_id = ?";
        $this->db->execute($sql, [$userId, $artworkId]);
    }

    public function count($userId)
    {
        $sql = "SELECT COUNT(*) AS total FROM favorites WHERE user_id = ?";
        $row = $this->db->one($sql, [$userId]);
        return (int) $row['total'];
    }
}
