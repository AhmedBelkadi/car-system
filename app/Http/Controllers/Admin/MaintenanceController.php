<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Maintenance;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenances = Maintenance::with('car')->latest()->paginate(10);
        return view('admin.maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        $cars = Car::all();
        $statuses = Maintenance::getStatuses();
                return view('admin.maintenances.create', compact('cars', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'description' => 'required|string',
            'status' => 'required|string|in:' . implode(',', array_keys(Maintenance::getStatuses()))
        ]);

        Maintenance::create($validated);

        return redirect()->route('admin.maintenances.index')
            ->with('success', __('messages.maintenance_created'));
    }

    public function show(Maintenance $maintenance)
    {
        $maintenance->load('car');
        return view('admin.maintenances.show', compact('maintenance'));
    }

    public function edit(Maintenance $maintenance)
    {
        $cars = Car::all();
        $statuses = Maintenance::getStatuses();
        return view('admin.maintenances.edit', compact('maintenance', 'cars', 'statuses'));
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'date' => 'required|date',
            'cost' => 'required|numeric|min:0',
            'description' => 'required|string',
            'status' => 'required|string|in:' . implode(',', array_keys(Maintenance::getStatuses()))
        ]);

        $maintenance->update($validated);

        return redirect()->route('admin.maintenances.index')
            ->with('success', __('messages.updated_successfully', ['resource' => 'Maintenance record']));
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();

        return redirect()->route('admin.maintenances.index')
            ->with('success', __('messages.deleted_successfully', ['resource' => 'Maintenance record']));
    }
} 