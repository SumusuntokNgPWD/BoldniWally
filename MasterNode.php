<?php
class MasterNode {
    private array $bookBuckets = [];
    private int $bucketCount = 256;

    public function __construct() {
        $this->loadIndex();
    }

    private function loadIndex() {
        $jsonFile = __DIR__ . "/book_index.json";
        if (!file_exists($jsonFile)) {
            die("Index file not found. Run generate_index.php first.");
        }
        $this->bookBuckets = json_decode(file_get_contents($jsonFile), true);
    }

    // Substring search with type support and sorting
    public function searchByType(string $query, string $type = 'Title'): array {
        $start = microtime(true);
        $queryLower = strtolower($query);
        $results = [];

        // Collect matching books
        foreach ($this->bookBuckets as $bucket) {
            foreach ($bucket as $book) {
                $match = false;

                switch ($type) {
                    case 'Title':
                        if (str_contains(strtolower($book['title']), $queryLower)) $match = true;
                        break;
                    case 'Author':
                        if (str_contains(strtolower($book['author']), $queryLower)) $match = true;
                        break;
                    case 'Genre':
                        if (str_contains(strtolower($book['genre']), $queryLower)) $match = true;
                        break;
                    case 'Year':
                        if (strval($book['year']) === $query) $match = true;
                        break;
                }

                if ($match) $results[] = $book;
            }
        }

        // Sort results
        if (count($results) > 1) {
            if (in_array($type, ['Title','Author','Genre'])) {
                usort($results, fn($a,$b) => strcasecmp($a[strtolower($type)], $b[strtolower($type)]));
            } elseif ($type === 'Year') {
                usort($results, fn($a,$b) => intval($a['year']) <=> intval($b['year']));
            }
        }

        $perf = round((microtime(true) - $start) * 1000, 2) . ' ms';
        $results['performance'] = $perf;
        return $results;
    }
}
?>
