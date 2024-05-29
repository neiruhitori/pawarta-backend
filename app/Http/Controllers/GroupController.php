<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::select('id', 'group_name')->get();
        return response()->json(['success' => true, 'data' => $groups], 200);
    }

    public function show($id)
    {
        $group = DB::table('groups')->where('id', $id)->get();
        return response()->json(['success' => true, 'data' => $group], 200);
    }

    public function store(Request $request)
    {
        DB::table('groups')->insert([
            'group_name' => $request->groupname,
        ]);
        return response()->json(['success' => true, 'data' => 'Group created successfully'], 201);
    }

    public function update(Request $request, $id)
    {
        $group = Group::findOrFail($id);

        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        DB::table('groups')->where('id', $id)->update([
            'group_name' => $request->groupname,
        ]);

        return response()->json(['success' => true, 'message' => 'Group updated successfully', 'data' => $group], 200);
    }

    public function destroy($id)
    {
        $group = Group::find($id);

        if (!$group) {
            return response()->json(['success' => false, 'message' => 'Group not found'], 404);
        }

        $group->delete();

        return response()->json(['success' => true, 'message' => 'Group deleted successfully'], 200);
    }
}

