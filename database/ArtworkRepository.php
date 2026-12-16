<?php

class ArtworkRepository
{
    // Gets each painting, its artist name, and whether this user saved it as a favourite
    const SELECT = 'SELECT w.*, a.name AS artist_name, (f.user_id IS NOT NULL) AS is_favorite
        FROM artworks w
        JOIN artists a ON a.id = w.artist_id
        LEFT JOIN favorites f ON f.artwork_id = w.id AND f.user_id = ?';

    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function search($userId, $filters = [])
    {
        $conditions = [];
        $params = [$userId];

        if (!empty($filters['q'])) {
            $conditions[] = '(w.title LIKE ? OR a.name LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            $params[] = $like;
            $params[] = $like;
        }

        if (!empty($filters['artist_id'])) {
            $conditions[] = 'w.artist_id = ?';
            $params[] = $filters['artist_id'];
        }

        if (!empty($filters['favorites_only'])) {
            $conditions[] = 'f.user_id IS NOT NULL';
        }

        $where = '';
        if (count($conditions) > 0) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

        return $this->db->all(self::SELECT . $where . ' ORDER BY w.title', $params);
    }

    public function find($userId, $id)
    {
        return $this->db->one(self::SELECT . ' WHERE w.id = ?', [$userId, $id]);
    }

    public function random($limit)
    {
        return $this->db->all(self::SELECT . ' ORDER BY RAND() LIMIT ' . (int) $limit, [0]);
    }

    public function create($data)
    {
        $sql = "INSERT INTO artworks (title, artist_id, year, description, image, image_source_url, text_source_url, licence)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        return $this->db->insert($sql, [
            $data['title'],
            $data['artist_id'],
            $data['year'],
            $data['description'],
            $data['image'],
            $data['image_source_url'],
            $data['text_source_url'],
            $data['licence'],
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE artworks SET title = ?, artist_id = ?, year = ?, description = ?, image = ?, image_source_url = ?, text_source_url = ?, licence = ?
                WHERE id = ?";

        $this->db->execute($sql, [
            $data['title'],
            $data['artist_id'],
            $data['year'],
            $data['description'],
            $data['image'],
            $data['image_source_url'],
            $data['text_source_url'],
            $data['licence'],
            $id,
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM artworks WHERE id = ?";
        $this->db->execute($sql, [$id]);
    }
}
