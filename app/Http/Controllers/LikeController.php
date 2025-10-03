<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggleLike(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        $modelType = $request->input('model_type');
        $modelId = $request->input('model_id');

        $model = $modelType::find($modelId);
        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Model not found'], 404);
        }

        $existingLike = $model->allLikes()->where('user_id', $user->id)->first();

        if ($existingLike) {
            $existingLike->delete();
            $status = "unliked";
        } else {
            $model->allLikes()->create(['user_id' => $user->id]);
            $status = "liked";
        }

        return response()->json([
            'status' => $status,
            'total_likes' => $model->allLikes()->count()
        ]);
    }

}
