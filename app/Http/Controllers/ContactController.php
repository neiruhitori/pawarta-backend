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
    
        foreach ($data as $contactData) {
            $csvData = explode(',', $contactData['name,phone,email']);
    
            if (count($csvData) < 3) {
                continue;
            }
    
            list($name, $phone, $email) = $csvData;
    
            if (empty($name) || empty($phone) || empty($email)) {
                continue;
            }
    
            $contact = new Contact;
            $contact->name = $name;
            $contact->phone = $phone;
            $contact->email = $email;
            $contact->user_id = $user->id;
            $contact->save();
    
            $createdContacts[] = $contact;
        }
    
        return response()->json(['success' => true, 'data' => $createdContacts], 201);
    }
}
