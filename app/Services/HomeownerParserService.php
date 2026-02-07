<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class HomeownerParserService
{
    public function parseCSV(string $filePath): Collection
    {
        return Collection::make(array_map('str_getcsv', file($filePath)))
            ->skip(1)
            ->map(fn($row) => $this->parseHomeowner($row[0]))
            ->flatten(1)
            ->values();
    }

    public function parseHomeowner(string $name): Collection
    {
        $name = trim($name, " ,");

        if (preg_match('/^((?:Mr|Mrs|Ms|Dr|Prof)(?:\s*(?:and|&)\s*(?:Mr|Mrs|Ms|Dr|Prof))+) (.+)$/i', $name, $matches)) {
            $titles   = collect(preg_split('/\s*(?:and|&)\s*/i', $matches[1]));
            $fullName = $matches[2];

            return $titles
                ->map(fn ($title) => $this->parsePerson($title . ' ' . $fullName))
                ->filter()
                ->values();
        }

        return collect(
            preg_split('/\s+(?:and|&)\s+/i', $name)
        )
            ->map(fn ($person) => $this->parsePerson($person))
            ->filter()
            ->values();
    }

    protected function parsePerson(string $name): ?array
    {
        if (!preg_match('/^(Mr|Mrs|Ms|Dr|Prof|Mister)\s+(.+)$/i', trim($name), $matches)) {
            return null;
        }

        $title = Str::ucfirst(Str::lower($matches[1]));
        $rest  = trim($matches[2]);

        $parts = collect(preg_split('/\s+/', $rest));

        $first = $parts->first();
        $last  = $parts->last();

        if (preg_match('/^[A-Z]\.?$/', $first)) {
            return [
                'title'      => $title,
                'first_name' => null,
                'last_name'  => $last,
                'initial'    => Str::upper(str_replace('.', '', $first)),
            ];
        }

        return [
            'title'      => $title,
            'first_name' => $parts->count() > 1 ? $first : null,
            'last_name'  => $last,
            'initial'    => null,
        ];
    }
}
