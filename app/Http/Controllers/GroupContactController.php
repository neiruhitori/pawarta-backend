<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Group;

class GroupContactController extends Controller
{
    public function index()
    {
        $groupContacts = DB::table('contact_group')->get();
        return response()->json($groupContacts);
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',
            'contact_id' => 'required|exists:contacts,id',
        ]);

        $groupContactId = DB::table('contact_group')->insertGetId([
            'group_id' => $request->group_id,
            'contact_id' => $request->contact_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['id' => $groupContactId], 201);
    }

    public function getContacts($groupId)
    {
        $group = Group::with('contacts')->find($groupId);

        if (!$group) {
            return response()->json(['message' => 'Group not found'], 404);
        }

        return response()->json(['data' => $group->contacts], 200);
    }
}
