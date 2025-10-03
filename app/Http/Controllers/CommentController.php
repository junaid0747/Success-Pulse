<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'model_type' => 'required|string',
            'model_id' => 'required|integer',
            'content' => 'required|string',
        ]);

        // Determine the model dynamically
        $modelClass = $request->model_type;
        if (!class_exists($modelClass)) {
            return back()->with('error', 'Invalid model type.');
        }

        $model = $modelClass::find($request->model_id);
        if (!$model) {
            return back()->with('error', 'Model not found.');
        }

        $model->comments()->create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return back()->with('success', 'Comment added!');
    }
}
