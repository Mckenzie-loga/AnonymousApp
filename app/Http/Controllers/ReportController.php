<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class ReportController extends Controller
{
   public function index() {
        $reports = Report::latest()->get(); // fetch all reports
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Save report
        Report::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending', // default status
        ]);

        return redirect()->route('dashboard')->with('success', 'Report submitted successfully!');
    }
}
