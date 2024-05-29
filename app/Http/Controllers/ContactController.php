<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::select('id', 'name', 'phone', 'email')->get();
        return response()->json(['success' => true, 'data' => $contacts], 200);
    }

    public function show($id)
    {
        $contact = DB::table('contacts')->where('id', $id)->get();
        return response()->json(['success' => true, 'data' => $contact], 200);
    }

    public function store(Request $request)
    {
        DB::table('contacts')->insert([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);
        return response()->json(['success' => true, 'data' => 'Contact created successfully'], 201);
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
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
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
}
