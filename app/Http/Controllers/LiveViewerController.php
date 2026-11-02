<?php

namespace App\Http\Controllers;

use App\Models\Painting;
use App\Models\LiveViewer;
use Illuminate\Http\Request;

class LiveViewerController extends Controller
{
    public function update(Request $request, Painting $painting)
    {
        abort_unless($painting->status === 'published', 404);

        $visitorHash = hash('sha256', $request->session()->getId());

        LiveViewer::updateOrCreate(
            [
                'painting_id' => $painting->id,
                'visitor_hash' => $visitorHash,
            ],
            [
                'last_seen' => now(),
            ]
        );

        LiveViewer::where('last_seen', '<', now()->subMinutes(2))->delete();

        $count = LiveViewer::where('painting_id', $painting->id)
            ->where('last_seen', '>=', now()->subMinutes(2))
            ->count();

        return response()->json([
            'active_viewers' => $count,
        ]);
    }
}