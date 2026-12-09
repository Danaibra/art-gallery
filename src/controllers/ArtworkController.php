<?php

class ArtworkController
{
    private $artworks;

    public function __construct(ArtworkRepository $artworks)
    {
        $this->artworks = $artworks;
    }

    public function index()
    {
        $rows = $this->artworks->search(currentUserId(), [
            'q' => input('q'),
            'artist_id' => inputInt('artist_id'),
        ]);

        return presentList($rows, 'presentArtwork');
    }

    public function show()
    {
        $artwork = $this->artworks->find(currentUserId(), inputInt('id'));

        if ($artwork === null) {
            throw new HttpException('Artwork not found.', 404);
        }

        return presentArtwork($artwork);
    }
}
