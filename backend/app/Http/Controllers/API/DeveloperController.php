<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Developer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DeveloperController extends Controller
{
    public function index()
    {
        $developers = Developer::withCount(['activities', 'devices'])
            ->with(['devices', 'activities' => function($query) {
                $query->orderBy('created_at', 'desc')->limit(5);
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($developers);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:developers',
            'gitlab_user_id' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        $developer = Developer::create($request->all());

        return response()->json([
            'success' => true,
            'developer' => $developer,
            'message' => 'Developer created successfully'
        ]);
    }

    public function show($id)
    {
        $developer = Developer::with(['activities', 'devices'])
            ->withCount(['activities', 'devices'])
            ->findOrFail($id);

        return response()->json($developer);
    }

    public function update(Request $request, $id)
    {
        $developer = Developer::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:developers,email,' . $id,
            'gitlab_user_id' => 'nullable|string',
            'is_active' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'messages' => $validator->errors()
            ], 422);
        }

        $developer->update($request->all());

        return response()->json([
            'success' => true,
            'developer' => $developer,
            'message' => 'Developer updated successfully'
        ]);
    }
}