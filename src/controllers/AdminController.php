<?php

class AdminController
{
    private $artworks;
    private $artists;
    private $uploadSettings;

    public function __construct(ArtworkRepository $artworks, ArtistRepository $artists, $uploadSettings)
    {
        $this->artworks = $artworks;
        $this->artists = $artists;
        $this->uploadSettings = $uploadSettings;
    }

    public function saveArtwork()
    {
        // If id > 0 we are editing an existing artwork; if 0 we are creating a new one
        $id = inputInt('id');
        $existing = null;
        if ($id > 0) {
            $existing = $this->findArtworkOrFail($id);
        }

        $title = input('title');
        $artistId = inputInt('artist_id');
        $year = input('year');
        $imageSourceUrl = input('image_source_url');
        $textSourceUrl = input('text_source_url');
        $licence = input('licence');
        $file = uploadedFile('image');

        // New artwork needs an uploaded image; editing can keep the old image
        $hasImage = ($existing !== null) || ($file !== null);
        validateRequired([$title, $artistId, $hasImage]);
        validateYear($year);
        validateOptionalUrl($imageSourceUrl);
        validateOptionalUrl($textSourceUrl);

        $image = '';
        if ($existing !== null) {
            $image = $existing['image'];
        }
        if ($file !== null) {
            $image = saveImage($file, $this->uploadSettings);
        }

        $yearValue = null;
        if ($year !== '') {
            $yearValue = (int) $year;
        }

        $data = [
            'title' => $title,
            'artist_id' => $artistId,
            'year' => $yearValue,
            'description' => input('description'),
            'image' => $image,
            'image_source_url' => $imageSourceUrl !== '' ? $imageSourceUrl : null,
            'text_source_url' => $textSourceUrl !== '' ? $textSourceUrl : null,
            'licence' => $licence !== '' ? $licence : null,
        ];

        if ($existing === null) {
            $this->artworks->create($data);
        } else {
            $this->artworks->update($id, $data);

            // Delete the old image file only after the database update worked
            if ($file !== null) {
                deleteImage($existing['image'], $this->uploadSettings);
            }
        }

        return ['saved' => true];
    }

    public function deleteArtwork()
    {
        $artwork = $this->findArtworkOrFail(inputInt('id'));

        $this->artworks->delete($artwork['id']);
        deleteImage($artwork['image'], $this->uploadSettings);

        return ['deleted' => true];
    }

    public function saveArtist()
    {
        // If id > 0 we are editing an existing artwork; if 0 we are creating a new one
        $id = inputInt('id');
        $existing = null;
        if ($id > 0) {
            $existing = $this->findArtistOrFail($id);
        }

        $name = input('name');
        $youtube = input('youtube_url');
        $imageSourceUrl = input('image_source_url');
        $textSourceUrl = input('text_source_url');
        $licence = input('licence');
        $file = uploadedFile('photo');

        validateRequired([$name]);
        validateYoutube($youtube);
        validateOptionalUrl($imageSourceUrl);
        validateOptionalUrl($textSourceUrl);

        $photo = null;
        if ($existing !== null) {
            $photo = $existing['photo'];
        }
        if ($file !== null) {
            $photo = saveImage($file, $this->uploadSettings);
        }

        $years = input('years');
        if ($years === '') {
            $years = null;
        }

        if ($youtube === '') {
            $youtube = null;
        }

        $biography = input('biography');
        if ($biography === '') {
            $biography = null;
        }

        $data = [
            'name' => $name,
            'years' => $years,
            'youtube_url' => $youtube,
            'biography' => $biography,
            'photo' => $photo,
            'image_source_url' => $imageSourceUrl !== '' ? $imageSourceUrl : null,
            'text_source_url' => $textSourceUrl !== '' ? $textSourceUrl : null,
            'licence' => $licence !== '' ? $licence : null,
        ];

        if ($existing === null) {
            $this->artists->create($data);
        } else {
            $this->artists->update($id, $data);

            if ($file !== null) {
                deleteImage($existing['photo'], $this->uploadSettings);
            }
        }

        return ['saved' => true];
    }

    public function deleteArtist()
    {
        $artist = $this->findArtistOrFail(inputInt('id'));

        // MySQL deletes the artist's paintings automatically, so we delete their image files here first
        $paintings = $this->artworks->search(0, ['artist_id' => $artist['id']]);
        foreach ($paintings as $painting) {
            deleteImage($painting['image'], $this->uploadSettings);
        }

        $this->artists->delete($artist['id']);
        deleteImage($artist['photo'], $this->uploadSettings);

        return ['deleted' => true];
    }

    private function findArtworkOrFail($id)
    {
        $artwork = $this->artworks->find(0, $id);
        if ($artwork === null) {
            throw new HttpException('Artwork not found.', 404);
        }
        return $artwork;
    }

    private function findArtistOrFail($id)
    {
        $artist = $this->artists->find($id);
        if ($artist === null) {
            throw new HttpException('Artist not found.', 404);
        }
        return $artist;
    }
}
