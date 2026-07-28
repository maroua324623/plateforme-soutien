<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Level;

class LevelController extends Controller
{
    public function streams(Level $level)
    {
        // Spécifier clairement les colonnes avec le nom de la table
        $streams = $level->streams()->select('streams.id', 'streams.name')->get();

        return response()->json([
            'has_streams' => $level->has_streams,
            'streams' => $streams,
        ]);
    }
}
