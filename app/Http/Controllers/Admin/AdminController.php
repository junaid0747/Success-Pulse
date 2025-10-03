<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Interview;
use App\Models\RelatedItem;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.index');
    }

    public function relateItems(Request $request) {

        $validated = $request->validate([
            'parent_model' => 'required|string',
            'child_model' => 'required|string',
            'parent_id' => 'required|string',
            'child_ids' => 'array|required',
            'child_ids.*' => 'integer',
        ]);

        $parentModel = "App\\Models\\" . ucfirst($validated['parent_model']);
        $childModel = "App\\Models\\" . ucfirst($validated['child_model']);

        if (!class_exists($parentModel) || !class_exists($childModel)) {
            return redirect()->back()->with('error', 'Invalid models provided.');
        }

        $parent = $parentModel::find($request->parent_id);

        if (!$parent) {
            return redirect()->back()->with('error', 'Parent not found.');
        }

        $existingRelatedIds = RelatedItem::where([
            'parent_type' => $parentModel,
            'parent_id' => $parent->id,
            'related_type' => $childModel,
        ])->pluck('related_id')->toArray();

        $newChildIds = $validated['child_ids'];

        foreach ($newChildIds as $childId) {
            $child = $childModel::find($childId);
            if ($child) {
                $parent->attachRelated($child);
            }
        }

        $toDelete = array_diff($existingRelatedIds, $newChildIds);

        RelatedItem::where('parent_type', $parentModel)
            ->where('parent_id', $parent->id)
            ->where('related_type', $childModel)
            ->whereIn('related_id', $toDelete)
            ->delete();

        return redirect()->back()->with('success', ucfirst($validated['child_model']) . ' related successfully!');
    }

    public function uploadImage(Request $request)
    {
        // Validate image
        $request->validate([
            'file' => 'required|image|max:2048'
        ]);

        // Store image in the public directory
        $image = $request->file('file');
        $imagePath = $image->store('images', 'public');

        // Return image URL
        return response()->json([
            'location' => asset('storage/' . $imagePath)
        ]);
    }
}
