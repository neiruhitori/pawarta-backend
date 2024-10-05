<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->query('user_id');

        if ($userId) {
            $reports = Report::select('id', 'message', 'telephone', 'name', 'status', 'timestamp', 'user_id')
                ->where('user_id', $userId)
                ->get();
        } else {
            $reports = Report::select('id', 'message', 'telephone', 'name', 'status', 'timestamp', 'user_id')->get();
        }

        return response()->json(['success' => true, 'data' => $reports], 200);
    }

    public function store(Request $request)
    {
        $reports = $request->json()->all();

        if (!is_array($reports)) {
            return response()->json(['error' => 'Invalid data format'], 400);
        }

        foreach ($reports as $report) {
            $report['timestamp'] = Carbon::now('Asia/Jakarta')->toDateTimeString();
            Report::create($report);
        }

        return response()->json(['message' => 'Reports received successfully'], 201);
    }

    public function show($id)
    {
        $report = Report::findOrFail($id);
        return response()->json($report);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'message' => 'sometimes|required|string',
            'telephone' => 'sometimes|required|string|max:15',
            'name' => 'sometimes|required|string|max:255',
            'status' => 'sometimes|required|string|max:50',
            'user_id' => 'sometimes|required|integer|exists:users,id',
        ]);

        $report = Report::findOrFail($id);
        $report->update($validatedData);
        return response()->json($report);
    }

    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();
        return response()->json(null, 204);
    }
}
