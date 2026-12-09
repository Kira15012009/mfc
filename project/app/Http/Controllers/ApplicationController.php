<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Applicant;
use App\Models\Department;
use App\Models\Service;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with(['applicant', 'department'])->latest()->get();
        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        $applicants = Applicant::all();
        $departments = Department::all();
        $services = Service::all();
        return view('applications.create', compact('applicants', 'departments', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'applicant_id' => 'required|exists:applicants,id',
            'department_id' => 'required|exists:departments,id',
            'status' => 'required',
            'services' => 'array', 
        ]);

        $application = Application::create($request->all());

        if ($request->has('services')) {
            $application->services()->sync($request->services);
        }

        return redirect()->route('applications.index')->with('success', 'Заявление создано');
    }

    public function edit(Application $application)
    {
        $applicants = Applicant::all();
        $departments = Department::all();
        $services = Service::all();
        $selectedServices = $application->services->pluck('id')->toArray();

        return view('applications.edit', compact('application', 'applicants', 'departments', 'services', 'selectedServices'));
    }

    public function update(Request $request, Application $application)
    {
        $request->validate([
            'applicant_id' => 'required|exists:applicants,id',
            'department_id' => 'required|exists:departments,id',
            'status' => 'required',
            'services' => 'array',
        ]);

        $application->update($request->all());

        if ($request->has('services')) {
            $application->services()->sync($request->services);
        } else {
            $application->services()->detach();
        }

        return redirect()->route('applications.index')->with('success', 'Заявление обновлено');
    }

    public function destroy(Application $application)
    {
        $application->delete();
        return redirect()->route('applications.index')->with('success', 'Заявление удалено');
    }
}