<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\ISP;
use Illuminate\Http\Request;

class ISPController extends Controller
{
    public function index(Request $request)
    {
        $query = ISP::with('country')->withCount('resources');

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('status')) {
            $status = $request->status === 'active';
            $query->where('is_active', $status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $isps = $query->orderBy('name')->paginate(10)->withQueryString();
        $countries = Country::orderBy('name')->get();

        return view('isps.index', compact('isps', 'countries'));
    }

    public function create()
    {
        $countries = Country::orderBy('name')->get();
        return view('isps.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'country_id' => ['required', 'exists:countries,id'],
            'name' => ['required', 'string', 'max:255', 'unique:isps,name'],
            'description' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        $isp = ISP::create($validated);

        return redirect()->route('isps.show', $isp)
            ->with('success', "ISP '{$isp->name}' created successfully!");
    }

    public function show(ISP $isp)
    {
        $isp->load('country', 'resources');
        
        $resourcesGrouped = $isp->resources->groupBy('type');

        return view('isps.show', compact('isp', 'resourcesGrouped'));
    }

    public function edit(ISP $isp)
    {
        $countries = Country::orderBy('name')->get();
        return view('isps.edit', compact('isp', 'countries'));
    }

    public function update(Request $request, ISP $isp)
    {
        $validated = $request->validate([
            'country_id' => ['required', 'exists:countries,id'],
            'name' => ['required', 'string', 'max:255', 'unique:isps,name,' . $isp->id],
            'description' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        $isp->update($validated);

        return redirect()->route('isps.show', $isp)
            ->with('success', "ISP '{$isp->name}' updated successfully!");
    }

    public function toggleStatus(ISP $isp)
    {
        $isp->update(['is_active' => !$isp->is_active]);
        $statusText = $isp->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "ISP '{$isp->name}' has been {$statusText}.");
    }

    public function destroy(ISP $isp)
    {
        $name = $isp->name;
        $isp->delete();

        return redirect()->route('isps.index')
            ->with('success', "ISP '{$name}' deleted successfully.");
    }
}
