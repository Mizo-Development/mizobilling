<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\PterodactylService;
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

        $pteroServer = null;
        if ($service->pterodactyl_server_id && PterodactylService::isEnabled()) {
            try {
                $ptero = new PterodactylService();
                $pteroServer = $ptero->getServer($service->pterodactyl_server_id);
            } catch (\Exception $e) {
                $pteroServer = ['error' => $e->getMessage()];
            }
        }

        return view('admin.services.show', compact('service', 'pteroServer'));
    }

    public function update(Request $request, Service $service)
    {
        $action = $request->input('action');
        $pteroEnabled = PterodactylService::isEnabled() && $service->pterodactyl_server_id;

        switch ($action) {
            case 'activate':
                $service->update(['status' => 'active']);
                if ($pteroEnabled) {
                    $this->pteroAction(fn($p) => $p->unsuspendServer($service->pterodactyl_server_id));
                }
                $msg = 'Service activated.';
                break;

            case 'suspend':
                $request->validate(['suspend_reason' => 'required|string']);
                $service->update([
                    'status' => 'suspended',
                    'suspend_reason' => $request->suspend_reason,
                ]);
                if ($pteroEnabled) {
                    $this->pteroAction(fn($p) => $p->suspendServer($service->pterodactyl_server_id));
                }
                $msg = 'Service suspended.';
                break;

            case 'unsuspend':
                $service->update(['status' => 'active', 'suspend_reason' => null]);
                if ($pteroEnabled) {
                    $this->pteroAction(fn($p) => $p->unsuspendServer($service->pterodactyl_server_id));
                }
                $msg = 'Service unsuspended.';
                break;

            case 'terminate':
                $service->update(['status' => 'terminated']);
                if ($pteroEnabled) {
                    $this->pteroAction(fn($p) => $p->deleteServer($service->pterodactyl_server_id));
                }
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

        return back()->with('success', $msg);
    }

    protected function pteroAction(callable $callback): void
    {
        try {
            $ptero = new PterodactylService();
            $callback($ptero);
        } catch (\Exception $e) {
            Log::error('Pterodactyl action failed: ' . $e->getMessage());
            session()->flash('error', 'Pterodactyl: ' . $e->getMessage());
        }
    }
}
