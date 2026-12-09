<?php

class GameController
{
    private $artworks;
    private $games;

    public function __construct(ArtworkRepository $artworks, $games)
    {
        $this->artworks = $artworks;
        $this->games = $games;
    }

    public function index()
    {
        $previews = $this->artworks->random(count($this->games));

        $result = [];
        foreach ($this->games as $index => $game) {
            $game['preview_url'] = null;

            if (isset($previews[$index])) {
                $game['preview_url'] = uploadUrl($previews[$index]['image']);
            }

            $result[] = $game;
        }

        return $result;
    }

    public function round()
    {
        $rows = $this->artworks->random(1);

        if (count($rows) === 0) {
            return null;
        }
        return presentArtwork($rows[0]);
    }
}
