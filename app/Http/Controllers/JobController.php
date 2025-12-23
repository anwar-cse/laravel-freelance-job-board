<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobRequest;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with('user')->latest();

        if ($request->get('filter') === 'high-value') {
            $query->highValue();
        }

        $jobs = $query->paginate(10);
        return view('jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function store(StoreJobRequest $request)
    {
        $job = auth()->user()->jobs()->create($request->validated());

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Job posted successfully!');
    }

    public function show(Job $job)
    {
        $job->load('user', 'comments.user');
        return view('jobs.show', compact('job'));
    }

    public function highValue()
    {
        $jobs = Job::with('user')->highValue()->latest()->paginate(10);
        return view('jobs.high-value', compact('jobs'));
    }
}
