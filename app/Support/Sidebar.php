<?php

namespace App\Support;

class Sidebar
{
    public static function update(string $sidebar, string $key, array $data): void
    {
        $items = config("sidebar.$sidebar.items", []);

        if (array_key_exists($key, $items)) {
            $items = array_replace($items, [
                $key => $data,
            ]);
        } else {
            $items[$key] = $data;
        }

        config()->set("sidebar.$sidebar.items", $items);
    }

    public static function all(string $sidebar): array
    {
        return collect(config("sidebar.$sidebar.items", []))
            ->sortBy('order')
            ->toArray();
    }

}
