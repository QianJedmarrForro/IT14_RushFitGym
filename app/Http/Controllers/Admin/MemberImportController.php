<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MemberCsvImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class MemberImportController extends Controller
{
    public function create(): View
    {
        return view('admin.member-import');
    }

    public function store(Request $request, MemberCsvImporter $importer): Response|RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:2048', 'mimes:csv,txt'],
        ], [
            'file.mimes' => 'Please upload a CSV file.',
            'file.max' => 'The CSV file must be 2 MB or smaller.',
        ]);

        if (! $importer->hasExpectedHeaders($validated['file'])) {
            return back()->withErrors(['file' => 'The CSV headers do not match the required import format.']);
        }

        $result = $importer->import($validated['file']);

        return response()->view('admin.member-import', $result)->header('Cache-Control', 'no-store, private');
    }
}
