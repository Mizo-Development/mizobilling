<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PterodactylService;
use Illuminate\Http\Request;

class PterodactylController extends Controller
{
    public function settings()
    {
        $connected = false;
        $nodes = [];
        $nests = [];

        if (PterodactylService::isEnabled()) {
            $ptero = new PterodactylService();
            $connected = $ptero->testConnection();
            if ($connected) {
                $nodes = $ptero->listNodes();
                $nests = $ptero->listNests();
            }
        }

        return view('admin.pterodactyl.settings', compact('connected', 'nodes', 'nests'));
    }

    public function eggs(int $nestId)
    {
        if (!PterodactylService::isEnabled()) {
            return response()->json(['error' => 'Pterodactyl is not configured'], 400);
        }

        $ptero = new PterodactylService();
        $eggs = $ptero->listEggs($nestId);
        return response()->json($eggs);
    }

    public function testConnection()
    {
        if (!PterodactylService::isEnabled()) {
            return response()->json(['success' => false, 'message' => 'Pterodactyl is not configured. Set PTERODACTYL_URL and PTERODACTYL_API_KEY in .env']);
        }

        $ptero = new PterodactylService();
        $ok = $ptero->testConnection();

        return response()->json([
            'success' => $ok,
            'message' => $ok ? 'Connected to Pterodactyl successfully!' : 'Could not connect. Check your URL and API key.',
        ]);
    }
}
