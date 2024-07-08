<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->query('user_id');

        if ($userId) {
            $contacts = Contact::select('id', 'name', 'phone', 'email')
                ->where('user_id', $userId)
                ->get();
        } else {
            $contacts = Contact::select('id', 'name', 'phone', 'email')->get();
        }

        return response()->json(['success' => true, 'data' => $contacts], 200);
    }

    public function show($id)
    {
        $contact = DB::table('contacts')->where('id', $id)->get();
        return response()->json(['success' => true, 'data' => $contact], 200);
    }

    public function store(Request $request)
    {
        $user = User::find($request->input('user_id'));
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $contact = new Contact;
        $contact->name = $request->input('name');
        $contact->phone = $request->input('phone');
        $contact->email = $request->input('email');
        $contact->user_id = $user->id;
        $contact->save();

        return response()->json(['data' => $contact], 201);
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
        ]);

        DB::table('contacts')->where('id', $id)->update([
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'],
            'email' => $validatedData['email'],
        ]);

        return response()->json([
            'data' => $contact,
            'message' => 'Contact updated successfully',
        ]);
    }

    public function destroy($id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json(['success' => false, 'message' => 'Contact not found'], 404);
        }
        $contact->delete();
        return response()->json(['success' => true, 'message' => 'Contact deleted successfully']);
    }

    public function bulkUpload(Request $request)
    {
        $data = $request->input('data');
        $userId = $request->input('user_id');

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $createdContacts = [];
        $createdGroups = [];

        foreach ($data as $item) {
            if (isset($item['name']) && isset($item['phone']) && isset($item['email'])) {
                // Processing contacts
                $contact = new Contact;
                $contact->name = $item['name'];
                $contact->phone = $item['phone'];
                $contact->email = $item['email'];
                $contact->user_id = $user->id;
                $contact->save();

                $createdContacts[] = $contact;
            } elseif (isset($item['group_name']) && isset($item['contact_ids'])) {
                $group = new Group;
                $group->name = $item['group_name'];
                $group->user_id = $user->id;
                $group->save();

                $contactIds = explode(',', $item['contact_ids']);
                $group->contacts()->attach($contactIds);

                $createdGroups[] = $group;
            }
        }

        return response()->json([
            'success' => true,
            'contacts' => $createdContacts,
            'groups' => $createdGroups
        ], 201);
    }

}
