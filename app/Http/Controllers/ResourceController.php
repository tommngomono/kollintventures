<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * Show all resources
     */
    public function index(Request $request)
    {
        $query = Resource::where('is_published', true);

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $resources = $query->orderBy('created_at', 'desc')->paginate(12);

        $categories = Resource::where('is_published', true)
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('resources.index', compact('resources', 'categories'));
    }

    /**
     * Show specific resource
     */
    public function show(Resource $resource)
    {
        if (!$resource->is_published) {
            abort(404);
        }

        $relatedResources = Resource::where('is_published', true)
            ->where('id', '!=', $resource->id)
            ->where('category', $resource->category)
            ->take(3)
            ->get();

        return view('resources.show', compact('resource', 'relatedResources'));
    }
}
