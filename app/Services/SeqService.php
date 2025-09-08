<?php
namespace App\Services;

use MongoDB\Client;
use MongoDB\Operation\FindOneAndUpdate;

class SeqService {
    public function __construct(private Client $mongo) {}

    public function next(string $key, int $pad = 6): string {
        $db = env('MONGO_DB','24animez');
        $col = $this->mongo->selectDatabase($db)->selectCollection('counters');
        $doc = $col->findOneAndUpdate(
            ['_id' => $key],
            ['$inc' => ['seq' => 1]],
            ['upsert' => true, 'returnDocument' => FindOneAndUpdate::RETURN_DOCUMENT_AFTER]
        );
        return str_pad((string)$doc['seq'], $pad, '0', STR_PAD_LEFT);
    }
}
