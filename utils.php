<?php
class Utils {
    public static function normalize(string $s): string {
        $s = strtolower($s);
        $s = preg_replace('/[^a-z0-9\s]/', '', $s);
        return trim(preg_replace('/\s+/', ' ', $s));
    }
}
