<?php

namespace App\Http\Controllers\Admin;

use App\Extensions\ExtensionManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExtensionController extends Controller
{
    public function index()
    {
        $extensions = ExtensionManager::all();
        return view('admin.extensions.index', compact('extensions'));
    }

    public function show(string $id)
    {
        $ext = ExtensionManager::get($id);
        if (!$ext) abort(404);

        $connected = false;
        $extraData = [];

        if ($ext->isConfigured()) {
            $result = $ext->testConnection();
            $connected = $result['success'] ?? false;
            if ($connected) {
                $extraData = $ext->apiHandler('nodes') ? ['nodes' => $ext->apiHandler('nodes'), 'nests' => $ext->apiHandler('nests')] : [];
            }
        }

        return view('admin.extensions.show', compact('ext', 'connected', 'extraData'));
    }

    public function save(Request $request, string $id)
    {
        $ext = ExtensionManager::get($id);
        if (!$ext) abort(404);

        $ext->saveSettings($request->all());

        return redirect()->route('admin.extensions.show', $id)->with('success', "{$ext->getName()} settings saved.");
    }

    public function test(string $id)
    {
        $ext = ExtensionManager::get($id);
        if (!$ext) return response()->json(['success' => false, 'message' => 'Extension not found']);

        return response()->json($ext->testConnection());
    }

    public function api(Request $request, string $id)
    {
        $ext = ExtensionManager::get($id);
        if (!$ext || !$ext->isConfigured()) {
            return response()->json(['error' => 'Extension not available'], 400);
        }

        $action = $request->query('action', '');
        $result = $ext->apiHandler($action, $request->query());

        return response()->json($result);
    }

    public function productConfig(Request $request, string $id)
    {
        $ext = ExtensionManager::get($id);
        if (!$ext) return '';

        $product = null;
        if ($productId = $request->query('product_id')) {
            $product = \App\Models\Product::find($productId);
        }

        $config = $product?->extension_config ?? [];
        $extData = $ext->getProductConfigData($product);

        return view($ext->getProductConfigView($product), compact('ext', 'config', 'extData', 'product'));
    }
}
