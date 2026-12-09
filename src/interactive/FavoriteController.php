<?php

class FavoriteController
{
    private $favorites;
    private $artworks;

    public function __construct(FavoriteRepository $favorites, ArtworkRepository $artworks)
    {
        $this->favorites = $favorites;
        $this->artworks = $artworks;
    }

    public function index()
    {
        $rows = $this->artworks->search(currentUserId(), ['favorites_only' => true]);
        return presentList($rows, 'presentArtwork');
    }

    public function toggle()
    {
        $userId = currentUserId();
        $artworkId = inputInt('artwork_id');

        if ($this->artworks->find($userId, $artworkId) === null) {
            throw new HttpException('Artwork not found.', 404);
        }

        $isFavorite = false;
        if ($this->favorites->has($userId, $artworkId)) {
            $this->favorites->remove($userId, $artworkId);
        } else {
            $this->favorites->add($userId, $artworkId);
            $isFavorite = true;
        }

        return [
            'favorite' => $isFavorite,
            'count' => $this->favorites->count($userId),
        ];
    }
}
