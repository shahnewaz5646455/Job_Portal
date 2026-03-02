<?php

namespace App\Http\Controllers;

use App\Models\Jobs;
use Illuminate\Http\Request;

class BackendController extends Controller
{
    public function adminHome()
    {
        return view('backend.adminhome');
    }
    public function addJob()
    {
        return view('backend.addJob');
    }


    public function store(Request $request)
    {
        // 1. Validation: Ensure all required fields are present and correct
        $validatedData = $request->validate([
            'title'          => 'required|string|max:255',
            'company_name'   => 'required|string|max:255',
            'location'       => 'required|string|max:255',
            'category'       => 'required|string',
            'job_type'       => 'required|in:Full-time,Part-time,Remote,Contract',
            'salary_range'   => 'nullable|string|max:100',
            'description'    => 'required|string',
            'requirements'   => 'required|string',
            'contact_email'  => 'required|email|max:255',
        ]);

        // 2. Create the Job record in the database
        // This uses the $fillable array we added to the Job Model earlier
        Jobs::create($validatedData);

        // 3. Redirect back with a success message
        return redirect()->route('admin.addJob')->with('success', 'Job posted successfully!');
    }

    public function allJobs()
    {
        // Fetch all jobs from the database, ordered by newest first
        $jobs = Jobs::latest()->get();

        // Return the view and pass the $jobs variable to it
        return view('backend.allJobs', compact('jobs'));
    }

    public function updateJob(Request $request, $id)
    {
        // 1. Find the job or fail with a 404 error if not found
        $job = Jobs::findOrFail($id);

        // 2. Validate the incoming data
        $validatedData = $request->validate([
            'title'        => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'location'     => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:100',
            'description'  => 'required|string',
        ]);

        // 3. Update the database record
        $job->update($validatedData);

        // 4. Redirect back to the list with a success message
        return redirect()->route('jobs.all')->with('success', 'Job updated successfully!');
    }
}
