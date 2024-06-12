<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Contact;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->query('user_id');

        if ($userId) {
            $groups = Group::where('user_id', $userId)
                ->select('id', 'group_name')
                ->get();
        } else {
            $groups = Group::select('id', 'group_name')->get();
        }

        return response()->json(['success' => true, 'data' => $groups], 200);
    }

    public function show($id)
    {
        $group = Group::with('contacts')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $group], 200);
    }

    public function store(Request $request)
    {
        $user = User::find($request->input('user_id'));
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $group = new Group;
        $group->group_name = $request->input('group_name');
        $group->user_id = $user->id;
        $group->save();

        if ($request->has('contacts')) {
            $group->contacts()->sync($request->contacts);
        }

        return response()->json(['success' => true, 'message' => 'Group created successfully', 'data' => $group], 201);
    }

    public function update(Request $request, $id)
    {
        $group = Group::findOrFail($id);

        $validated = $request->validate([
            'group_name' => 'required|string|max:255',
            'contact_id' => 'array',
            'contact_id.*' => 'exists:contacts,id',
        ]);

        $group->update(['group_name' => $request->group_name]);

        if (isset($validated['contact_id'])) {
            $group->contacts()->sync($validated['contact_id']);
        }

        return response()->json(['success' => true, 'message' => 'Group and contacts updated successfully']);
    }

    public function destroy($id)
    {
        $group = Group::find($id);

        if (!$group) {
            return response()->json(['success' => false, 'message' => 'Group not found'], 404);
        }

        $group->contacts()->detach();
        $group->delete();

        return response()->json(['success' => true, 'message' => 'Group deleted successfully'], 200);
    }

    public function getContacts($groupId)
    {
        $group = Group::with('contacts')->find($groupId);

        if (!$group) {
            return response()->json(['message' => 'Group not found'], 404);
        }

        return response()->json(['data' => $group->contacts], 200);
    }

    public function updateContacts(Request $request, $id)
    {
        $group = Group::findOrFail($id);

        $validated = $request->validate([
            'contact_id' => 'required|array',
            'contact_id.*' => 'exists:contacts,id',
        ]);

        $group->contacts()->sync($validated['contact_id']);

        return response()->json(['success' => true, 'message' => 'Contacts updated successfully']);
    }

    public function getGroupContacts($id)
    {
        $contacts = Contact::whereHas('groups', function($query) use ($id) {
            $query->where('group_id', $id);
        })->get();

        return response()->json(['success' => true, 'data' => $contacts]);
    }

    public function addContactToGroup(Request $request, $groupId)
    {
        $group = Group::findOrFail($groupId);
        $contact = Contact::findOrFail($request->contact_id);

        $group->contacts()->attach($contact);

        return response()->json(['message' => 'Contact added to group'], 200);
    }

    public function removeContactFromGroup($groupId, $contactId)
    {
        $group = Group::findOrFail($groupId);
        $contact = Contact::findOrFail($contactId);

        $group->contacts()->detach($contact);

        return response()->json(['message' => 'Contact removed from group'], 200);
    }

    public function bulkUpload(Request $request)
    {
        $data = $request->input('data');
        $userId = $request->input('user_id');
        
        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }
        
        $updatedGroups = [];
        
        foreach ($data as $groupData) {
            $group_name = $groupData['group_name'];
        
            if (empty($group_name)) {
                continue;
            }
        
            $group = Group::where('group_name', $group_name)
                ->where('user_id', $user->id)
                ->first();
        
            if (!$group) {
                $group = new Group;
                $group->group_name = $group_name;
                $group->user_id = $user->id;
                $group->save();
            } else {
            }
        
            $updatedGroups[] = $group;
        }
        
        return response()->json(['success' => true, 'data' => $updatedGroups], 200);
    }
}