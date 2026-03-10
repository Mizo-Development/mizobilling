<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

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
        return view('admin.services.show', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $action = $request->input('action');

        switch ($action) {
            case 'activate':
                $service->update(['status' => 'active']);
                $msg = 'Service activated.';
                break;
            case 'suspend':
                $request->validate(['suspend_reason' => 'required|string']);
                $service->update([
                    'status' => 'suspended',
                    'suspend_reason' => $request->suspend_reason,
                ]);
                $msg = 'Service suspended.';
                break;
            case 'unsuspend':
                $service->update(['status' => 'active', 'suspend_reason' => null]);
                $msg = 'Service unsuspended.';
                break;
            case 'terminate':
                $service->update(['status' => 'terminated']);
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
}
