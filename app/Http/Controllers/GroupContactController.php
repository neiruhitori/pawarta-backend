<?php

namespace App\Http\Controllers;

use App\Models\GroupContact;
use Illuminate\Http\Request;
use App\Models\Group;

class GroupContactController extends Controller
{
    public function index()
    {
        return GroupContact::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',
            'contact_id' => 'required|exists:contacts,id',
        ]);

        $groupContact = GroupContact::create([
            'group_id' => $request->group_id,
            'contact_id' => $request->contact_id,
        ]);

        return response()->json($groupContact, 201);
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

