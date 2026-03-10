<?php

namespace App\Http\Controllers\Admin;

use App\Extensions\ExtensionManager;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['user', 'product.category'])->latest()->get();
        return view('admin.services.index', compact('services'));
    }

    public function show(Service $service)
    {
        $service->load(['user', 'product.category']);

        $ext = ExtensionManager::forProduct($service->product);
        $serverInfo = null;
        if ($ext && $service->external_id) {
            $serverInfo = $ext->getServerInfo($service);
        }

        return view('admin.services.show', compact('service', 'ext', 'serverInfo'));
    }

    public function update(Request $request, Service $service)
    {
        $action = $request->input('action');
        $oldStatus = $service->status;
        $ext = ExtensionManager::forProduct($service->product);
        $hasExt = $ext && $service->external_id;

        switch ($action) {
            case 'activate':
                $service->update(['status' => 'active']);
                if ($hasExt) $this->extAction(fn() => $ext->unsuspend($service), $ext->getName());
                $msg = 'Service activated.';
                break;

            case 'suspend':
                $request->validate(['suspend_reason' => 'required|string']);
                $service->update([
                    'status' => 'suspended',
                    'suspend_reason' => $request->suspend_reason,
                ]);
                if ($hasExt) $this->extAction(fn() => $ext->suspend($service), $ext->getName());
                $msg = 'Service suspended.';
                break;

            case 'unsuspend':
                $service->update(['status' => 'active', 'suspend_reason' => null]);
                if ($hasExt) $this->extAction(fn() => $ext->unsuspend($service), $ext->getName());
                $msg = 'Service unsuspended.';
                break;

            case 'terminate':
                $service->update(['status' => 'terminated']);
                if ($hasExt) $this->extAction(fn() => $ext->terminate($service), $ext->getName());
                $msg = 'Service terminated.';
                break;

            case 'update_details':
                $service->update($request->validate([
                    'hostname' => 'nullable|max:255',
                    'ip_address' => 'nullable|max:45',
                    'username' => 'nullable|max:100',
                    'password' => 'nullable|max:255',
                ]));
                $msg = 'Service details updated.';
                break;

            default:
                return back()->with('error', 'Unknown action.');
        }

        AuditLog::log("service.{$action}", $service, [
            'old_status' => $oldStatus,
            'new_status' => $service->status,
        ]);

        return back()->with('success', $msg);
    }

    protected function extAction(callable $callback, string $extName): void
    {
        try {
            $callback();
        } catch (\Exception $e) {
            Log::error("{$extName} action failed: " . $e->getMessage());
            session()->flash('error', "{$extName}: " . $e->getMessage());
        }
    }
}
