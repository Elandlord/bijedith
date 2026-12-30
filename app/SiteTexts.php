<?php

namespace App;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class SiteTexts
{
    /** @var array<string, string>|null */
    private ?array $edited = null;

    public function get(string $key): string
    {
        return $this->edited()[$key] ?? config("texts.{$key}.default");
    }

    /** @return list<string> */
    public function paragraphs(string $key): array
    {
        return $this->split('/\R\s*\R/', $key);
    }

    /** @return list<string> */
    public function lines(string $key): array
    {
        return $this->split('/\R/', $key);
    }

    /** @param array<string, string|null> $texts */
    public function update(array $texts): void
    {
        DB::transaction(function () use ($texts) {
            foreach ($texts as $key => $value) {
                SiteText::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
            }
        });

        $this->edited = null;
    }

    /** @return array<string, string> */
    private function edited(): array
    {
        if ($this->edited !== null) {
            return $this->edited;
        }

        try {
            return $this->edited = SiteText::pluck('value', 'key')->all();
        } catch (QueryException $exception) {
            report($exception);

            return $this->edited = [];
        }
    }

    /** @return list<string> */
    private function split(string $pattern, string $key): array
    {
        $parts = array_map('trim', preg_split($pattern, $this->get($key)));

        return array_values(array_filter($parts, fn (string $part) => $part !== ''));
    }
}
