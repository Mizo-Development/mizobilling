<?php

namespace App\Http\Controllers;

use App\Extensions\ExtensionManager;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = $request->user()
            ->services()
            ->with('product.category')
            ->latest()
            ->get();

        $orders = $request->user()
            ->orders()
            ->with('product.category')
            ->whereIn('status', ['pending', 'active'])
            ->latest()
            ->get();

        return view('services', compact('services', 'orders'));
    }

    public function show(Request $request, Service $service)
    {
        abort_unless($service->user_id === $request->user()->id, 403);
        $service->load(['product.category']);

        $ext = ExtensionManager::forProduct($service->product);
        $serverInfo = null;
        if ($ext && $service->external_id) {
            $serverInfo = $ext->getServerInfo($service);
        }

        return view('service-show', compact('service', 'ext', 'serverInfo'));
    }
}
