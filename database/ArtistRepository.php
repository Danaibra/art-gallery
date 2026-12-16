<?php

class ArtistRepository
{
    // LEFT JOIN makes sure artists with 0 paintings are still included
    const SELECT = 'SELECT a.*, COUNT(w.id) AS works FROM artists a LEFT JOIN artworks w ON w.artist_id = a.id';

    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function all()
    {
        return $this->db->all(self::SELECT . ' GROUP BY a.id ORDER BY a.name');
    }

    public function popular($limit)
    {
        return $this->db->all(self::SELECT . ' GROUP BY a.id ORDER BY works DESC, a.name LIMIT ' . (int) $limit);
    }

    public function find($id)
    {
        return $this->db->one(self::SELECT . ' WHERE a.id = ? GROUP BY a.id', [$id]);
    }

    public function create($data)
    {
        $sql = "INSERT INTO artists (name, years, youtube_url, biography, photo, image_source_url, text_source_url, licence)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        return $this->db->insert($sql, [
            $data['name'],
            $data['years'],
            $data['youtube_url'],
            $data['biography'],
            $data['photo'],
            $data['image_source_url'],
            $data['text_source_url'],
            $data['licence'],
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE artists SET name = ?, years = ?, youtube_url = ?, biography = ?, photo = ?, image_source_url = ?, text_source_url = ?, licence = ?
                WHERE id = ?";

        $this->db->execute($sql, [
            $data['name'],
            $data['years'],
            $data['youtube_url'],
            $data['biography'],
            $data['photo'],
            $data['image_source_url'],
            $data['text_source_url'],
            $data['licence'],
            $id,
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM artists WHERE id = ?";
        $this->db->execute($sql, [$id]);
    }
}
