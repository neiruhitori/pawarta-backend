<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmailReport;
use App\Models\User;
use Carbon\Carbon;

class EmailReportController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->query('user_id');

        if ($userId) {
            $emailReport = EmailReport::select('id', 'message', 'email', 'name', 'status', 'timestamp', 'user_id')
                ->where('user_id', $userId)
                ->get();
        } else {
            $emailReport = EmailReport::select('id', 'message', 'email', 'name', 'status', 'timestamp', 'user_id')->get();
        }

        return response()->json(['success' => true, 'data' => $emailReport], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'reports' => 'required|array',
            'reports.*.message' => 'required|string',
            'reports.*.email' => 'required|string|email',
            'reports.*.name' => 'required|string',
            'reports.*.status' => 'required|string',
            'reports.*.user_id' => 'required|integer',
        ]);

        foreach ($request->reports as $report) {
            $cleanMessage = strip_tags($report['message']);
            EmailReport::create([
                'message' => $cleanMessage,
                'email' => $report['email'],
                'name' => $report['name'],
                'status' => $report['status'],
                'user_id' => $report['user_id'],
                'timestamp' => Carbon::now('Asia/Jakarta')->toDateTimeString(), // Menambahkan timestamp WIB
            ]);
        }

        return response()->json('Email reports created!');
    }


    public function show($id)
    {
        $emailReport = EmailReport::find($id);
        return response()->json($emailReport);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
            'email' => 'required|string|email',
            'name' => 'required|string',
            'status' => 'required|string',
            'user_id' => 'required|integer',
        ]);

        $cleanMessage = strip_tags($request->get('message'));

        $emailReport = EmailReport::find($id);
        $emailReport->message = $cleanMessage;
        $emailReport->email = $request->get('email');
        $emailReport->name = $request->get('name');
        $emailReport->status = $request->get('status');
        $emailReport->user_id = $request->get('user_id');

        $emailReport->save();

        return response()->json('Email report updated!');
    }

    public function destroy($id)
    {
        $emailReport = EmailReport::find($id);
        $emailReport->delete();

        return response()->json('Email report deleted!');
    }
}
