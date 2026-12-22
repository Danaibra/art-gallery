<?php

class RecommendationController
{
    const MAX_LENGTH = 300;
    const LIMIT = 8;

    const INSTRUCTIONS = 'You are an art curator. From the catalogue, choose only the artworks (up to 8) that genuinely match the visitor wish in subject, mood, style, era, artist, or colours. Do not include unrelated artworks just to fill the list. Reply only with JSON in this exact form: {"ids": [1, 2], "reason": "One short friendly sentence explaining why these artworks match."}. If no artworks in the catalogue match the wish, return {"ids": [], "reason": "No artworks in our collection match your request."}. Use only ids from the catalogue.';

    private $artworks;
    private $gemini;

    public function __construct(ArtworkRepository $artworks, $gemini)
    {
        $this->artworks = $artworks;
        $this->gemini = $gemini;
    }

    public function create()
    {
        $wish = input('prompt');

        validateRequired([$wish], '(!) Please describe what you like first.');
        validateMaxLength($wish, self::MAX_LENGTH, 'Please keep your description under 300 characters.');

        $catalogue = $this->artworks->search(currentUserId());
        if (empty($catalogue)) {
            return [
                'artworks' => [],
                'reason' => 'No artworks in our collection match your request.',
            ];
        }

        $reply = $this->askGemini($this->buildPrompt($catalogue, $wish));

        $ids = [];
        $reason = '';
        $data = json_decode($reply, true);
        if (is_array($data)) {
            if (isset($data['ids']) && is_array($data['ids'])) {
                $ids = $data['ids'];
            }
            if (isset($data['reason']) && is_string($data['reason'])) {
                $reason = trim($data['reason']);
            }
        }

        $artworksById = [];
        foreach ($catalogue as $row) {
            $artworksById[(int) $row['id']] = $row;
        }

        // Keep only IDs that really exist in our database and skip duplicates (AI can make up IDs)
        $matches = [];
        foreach ($ids as $id) {
            $numericId = (int) $id;
            if ((is_int($id) || ctype_digit((string) $id)) && isset($artworksById[$numericId]) && count($matches) < self::LIMIT) {
                $matches[] = $artworksById[$numericId];
                unset($artworksById[$numericId]);
            }
        }

        if ($reason === '') {
            if (empty($matches)) {
                $reason = 'No artworks in our collection match your request.';
            } else {
                $reason = 'Recommended artworks matching your description:';
            }
        }

        return [
            'artworks' => presentList($matches, 'presentArtwork'),
            'reason' => $reason,
        ];
    }

    private function buildPrompt($catalogue, $wish)
    {
        $text = "Catalogue (id | title | painter | year | description):\n";

        foreach ($catalogue as $row) {
            // Shorten descriptions to 160 chars so the request to Gemini stays small and fast
            $description = preg_replace('/\s+/', ' ', (string) $row['description']);
            $description = mb_substr($description, 0, 160);

            $text .= $row['id'] . ' | ' . $row['title'] . ' | ' . $row['artist_name']
                . ' | ' . $row['year'] . ' | ' . $description . "\n";
        }

        $text .= "\nVisitor wish: " . $wish;
        return $text;
    }
    //created with ai assistance
    private function askGemini($prompt)
    {
        if (empty($this->gemini['key'])) {
            throw new HttpException('The AI service is not configured.', 503);
        }

        $model = !empty($this->gemini['model']) ? $this->gemini['model'] : 'gemini-3.1-flash-lite';
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent';

        // Ask Gemini to reply strictly in JSON with {ids: [...], reason: "..."}
        $body = [
            'systemInstruction' => [
                'parts' => [
                    ['text' => self::INSTRUCTIONS],
                ],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 2048,
                'responseMimeType' => 'application/json',
                'responseSchema' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'ids' => [
                            'type' => 'ARRAY',
                            'items' => ['type' => 'INTEGER'],
                        ],
                        'reason' => [
                            'type' => 'STRING',
                        ],
                    ],
                    'required' => ['ids', 'reason'],
                ],
            ],
        ];

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, 20);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'x-goog-api-key: ' . $this->gemini['key'],
        ]);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($body));

        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($response === false || $status !== 200) {
            throw new HttpException('The AI service is unavailable. Please try again.', 502);
        }

        // Skip any internal "thinking" blocks and read the actual JSON text reply
        $data = json_decode($response, true);
        $parts = $data['candidates'][0]['content']['parts'] ?? [];
        foreach ($parts as $part) {
            if (!empty($part['thought'])) {
                continue;
            }
            if (isset($part['text'])) {
                return $part['text'];
            }
        }

        return '';
    }
}
