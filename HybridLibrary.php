<?php
require_once 'db.php';
require_once 'utils.php';

class HybridLibrary {
    private array $hash = ['title'=>[], 'author'=>[], 'genre'=>[]];
    private array $yearSorted = [];

    public function __construct(array $books) {
        $this->preprocess($books);
    }

    private function preprocess(array $books): void {
    foreach ($books as $b) {
        $b->titleNorm = Utils::normalize($b->title);
        $b->authorNorm = Utils::normalize($b->author);
        $b->genreNorm = Utils::normalize($b->genre);
        
        // Convert year to integer
        $b->year = (int)$b->year;

        foreach (['titleNorm','authorNorm','genreNorm'] as $f) {
            $key = $b->$f;
            $field = str_replace('Norm','',$f);
            $this->hash[$field][$key][] = $b;
        }
    }

    $this->yearSorted = $books;
    usort($this->yearSorted, fn($a,$b) => $a->year <=> $b->year);
}


    public function searchHash(string $field, string $query): array {
        $key = Utils::normalize($query);
        return $this->hash[$field][$key] ?? [];
    }

    public function searchYear(int $year): array {
    $low = 0;
    $high = count($this->yearSorted) - 1;
    $res = [];

    while ($low <= $high) {
        $mid = intdiv($low + $high, 2);
        $midYear = (int)$this->yearSorted[$mid]->year;

        if ($midYear === $year) {
            // find duplicates
            $left = $mid; 
            while($left>0 && (int)$this->yearSorted[$left-1]->year == $year) $left--;
            
            $right = $mid; 
            while($right<count($this->yearSorted)-1 && (int)$this->yearSorted[$right+1]->year == $year) $right++;
            
            $res = array_slice($this->yearSorted, $left, $right-$left+1);
            break;
        }
        ($midYear < $year) ? $low=$mid+1 : $high=$mid-1;
    }

    return $res;
}
}
