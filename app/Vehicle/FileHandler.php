<?php
namespace App\Vehicle;

trait FileHandler {
    public function saveToFile($filename, $data) {
        file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function loadFromFile($filename) {
        if (file_exists($filename)) {
            return json_decode(file_get_contents($filename), true);
        }
        return [];
    }
}
