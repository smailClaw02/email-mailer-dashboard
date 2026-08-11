<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\ISP;
use App\Models\Resource;
use App\Models\ResourceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Resource::with('isp.country');

        if ($request->filled('isp_id')) {
            $query->where('isp_id', $request->isp_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('tag')) {
            $query->where('tags', 'LIKE', "%{$request->tag}%");
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%")
                  ->orWhere('tags', 'LIKE', "%{$search}%");
            });
        }

        $resources = $query->latest()->paginate(12)->withQueryString();

        $isps = ISP::with('country')->orderBy('name')->get();
        $resourceTypes = [
            'header' => 'Email Header',
            'body' => 'Email Body',
            'return_path' => 'Return Path',
            'note' => 'Behavior Note',
        ];

        // Gather unique tags across resources for filter pill bar
        $allTagsRaw = Resource::pluck('tags')->filter()->implode(',');
        $uniqueTags = array_unique(array_filter(array_map('trim', explode(',', $allTagsRaw))));
        sort($uniqueTags);

        return view('resources.index', compact('resources', 'isps', 'resourceTypes', 'uniqueTags'));
    }

    public function create(Request $request)
    {
        $isps = ISP::with('country')->where('is_active', true)->orderBy('name')->get();
        $selectedIspId = $request->query('isp_id');
        $selectedType = $request->query('type');

        return view('resources.create', compact('isps', 'selectedIspId', 'selectedType'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isp_id' => ['required', 'exists:isps,id'],
            'type' => ['required', 'in:header,body,return_path,note'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'tags' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['version'] = 1;

        $resource = Resource::create($validated);

        // Store initial version snapshot
        ResourceHistory::create([
            'resource_id' => $resource->id,
            'version' => 1,
            'title' => $resource->title,
            'content' => $resource->content,
            'tags' => $resource->tags,
            'changed_by' => Auth::user()->name ?? 'Operator',
            'created_at' => now(),
        ]);

        return redirect()->route('resources.show', $resource)
            ->with('success', "Resource '{$resource->title}' created successfully!");
    }

    public function show(Resource $resource)
    {
        $resource->load('isp.country', 'histories');

        return view('resources.show', compact('resource'));
    }

    public function edit(Resource $resource)
    {
        $isps = ISP::with('country')->orderBy('name')->get();

        return view('resources.edit', compact('resource', 'isps'));
    }

    public function update(Request $request, Resource $resource)
    {
        $validated = $request->validate([
            'isp_id' => ['required', 'exists:isps,id'],
            'type' => ['required', 'in:header,body,return_path,note'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'tags' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        $contentChanged = ($resource->content !== $validated['content']) || 
                         ($resource->title !== $validated['title']) || 
                         ($resource->tags !== $validated['tags']);

        if ($contentChanged) {
            $newVersion = $resource->version + 1;
            $validated['version'] = $newVersion;

            $resource->update($validated);

            // Store version history snapshot
            ResourceHistory::create([
                'resource_id' => $resource->id,
                'version' => $newVersion,
                'title' => $resource->title,
                'content' => $resource->content,
                'tags' => $resource->tags,
                'changed_by' => Auth::user()->name ?? 'Operator',
                'created_at' => now(),
            ]);

            $message = "Resource updated to version {$newVersion}!";
        } else {
            $resource->update($validated);
            $message = "Resource updated successfully.";
        }

        return redirect()->route('resources.show', $resource)->with('success', $message);
    }

    public function rollback(Request $request, Resource $resource, ResourceHistory $history)
    {
        if ($history->resource_id !== $resource->id) {
            return back()->withErrors('Invalid version history snapshot for this resource.');
        }

        $newVersion = $resource->version + 1;

        $resource->update([
            'title' => $history->title,
            'content' => $history->content,
            'tags' => $history->tags,
            'version' => $newVersion,
        ]);

        ResourceHistory::create([
            'resource_id' => $resource->id,
            'version' => $newVersion,
            'title' => $history->title,
            'content' => $history->content,
            'tags' => $history->tags,
            'changed_by' => (Auth::user()->name ?? 'Operator') . " (Rollback to v{$history->version})",
            'created_at' => now(),
        ]);

        return redirect()->route('resources.show', $resource)
            ->with('success', "Rolled back resource content from v{$history->version} into new version v{$newVersion}!");
    }

    public function export(Request $request)
    {
        $format = $request->query('format', 'json');

        $query = Resource::with('isp.country');

        if ($request->filled('isp_id')) {
            $query->where('isp_id', $request->isp_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $resources = $query->latest()->get();

        if ($format === 'csv') {
            $filename = "email_resources_export_" . date('Y-m-d_H-i-s') . ".csv";
            $headers = [
                "Content-type" => "text/csv",
                "Content-Disposition" => "attachment; filename={$filename}",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
                "Expires" => "0"
            ];

            $callback = function () use ($resources) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['ID', 'Type', 'Title', 'ISP', 'Country', 'Version', 'Tags', 'Content', 'Status', 'Updated At']);

                foreach ($resources as $res) {
                    fputcsv($file, [
                        $res->id,
                        $res->type,
                        $res->title,
                        $res->isp->name ?? 'N/A',
                        $res->isp->country->name ?? 'N/A',
                        $res->version,
                        $res->tags,
                        $res->content,
                        $res->is_active ? 'Active' : 'Inactive',
                        $res->updated_at->toIso8601String(),
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // Default JSON export
        $filename = "email_resources_export_" . date('Y-m-d_H-i-s') . ".json";
        $data = $resources->map(function ($res) {
            return [
                'id' => $res->id,
                'type' => $res->type,
                'title' => $res->title,
                'isp' => $res->isp->name ?? null,
                'country' => $res->isp->country->name ?? null,
                'version' => $res->version,
                'tags' => $res->tag_array,
                'content' => $res->content,
                'is_active' => $res->is_active,
                'updated_at' => $res->updated_at,
            ];
        });

        return response()->json($data, 200, [
            'Content-Disposition' => "attachment; filename={$filename}"
        ]);
    }

    public function destroy(Resource $resource)
    {
        $title = $resource->title;
        $resource->delete();

        return redirect()->route('resources.index')
            ->with('success', "Resource '{$title}' deleted successfully.");
    }
}
