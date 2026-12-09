<?php

class ArtistController
{
    const POPULAR_COUNT = 4;

    private $artists;

    public function __construct(ArtistRepository $artists)
    {
        $this->artists = $artists;
    }

    public function index()
    {
        return presentList($this->artists->all(), 'presentArtist');
    }

    public function popular()
    {
        $rows = $this->artists->popular(self::POPULAR_COUNT);
        return presentList($rows, 'presentArtist');
    }

    public function show()
    {
        $artist = $this->artists->find(inputInt('id'));

        if ($artist === null) {
            throw new HttpException('Artist not found.', 404);
        }

        return presentArtist($artist);
    }
}
