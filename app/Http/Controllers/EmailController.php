<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Group;
use App\Models\ContactGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendEmail;

class EmailController extends Controller
{
    // Fetch all contacts
    public function fetchContacts($userId)
    {
        $contacts = Contact::where('user_id', $userId)->get();
        return response()->json(['data' => $contacts]);
    }

    // Fetch all groups
    public function fetchGroups($userId)
    {
        $groups = Group::where('user_id', $userId)->with('contacts')->get();
        return response()->json(['data' => $groups]);
    }

    // Fetch contacts by group id
    public function fetchGroupContacts($groupId)
    {
        $groupContacts = ContactGroup::where('group_id', $groupId)->with('contact')->get();
        return response()->json(['data' => $groupContacts]);
    }

    public function sendEmail(Request $request)
    {
        $contacts = $request->input('contacts', []);

        try {
            foreach ($contacts as $contact) {
                $toEmail = $contact['email'];
                $message = $contact['message']; // Pesan dalam format HTML
                $subject = "Pawarta"; // Ganti dengan subjek yang sesuai

                Mail::to($toEmail)->send(new SendEmail($subject, $message));
            }

            return response()->json(['status' => true, 'message' => 'Emails sent successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to send emails: ' . $e->getMessage()]);
        }
    }
}
