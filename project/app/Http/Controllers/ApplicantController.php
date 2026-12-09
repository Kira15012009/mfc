<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    public function index()
    {
        $applicants = Applicant::latest()->get();
        return view('applicants.index', compact('applicants'));
    }

    public function create()
    {
        return view('applicants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'role' => 'required',
        ]);

        Applicant::create($request->all());

        return redirect()->route('applicants.index')->with('success', 'Заявитель добавлен');
    }

    public function edit(Applicant $applicant)
    {
        return view('applicants.edit', compact('applicant'));
    }

    public function update(Request $request, Applicant $applicant)
    {
        $request->validate([
            'full_name' => 'required',
            'role' => 'required',
        ]);

        $applicant->update($request->all());

        return redirect()->route('applicants.index')->with('success', 'Заявитель обновлен');
    }

    public function destroy(Applicant $applicant)
    {
        $applicant->delete();
        return redirect()->route('applicants.index')->with('success', 'Заявитель удален');
    }
}