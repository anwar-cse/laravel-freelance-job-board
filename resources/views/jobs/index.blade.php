<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs - Freelance Job Board</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .nav { display: flex; justify-content: flex-end; gap: 15px; margin-bottom: 20px; padding: 10px; background: #f8f9fa; border-radius: 5px; }
        .nav a { text-decoration: none; color: #007bff; }
        .nav form { margin: 0; }
        .nav button { background: none; border: none; color: #dc3545; cursor: pointer; font-size: 14px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .job-card { border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .job-title { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .job-meta { color: #666; font-size: 14px; margin-bottom: 10px; }
        .job-budget { color: #28a745; font-weight: bold; font-size: 18px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="nav">
        @auth
            <span>Welcome, {{ auth()->user()->name }}</span>
            <a href="{{ route('profile.edit') }}">Edit Profile</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
    <div class="header">
        <h1>Freelance Jobs</h1>
        <div>
            <a href="{{ route('jobs.index') }}" class="btn btn-primary" style="margin-right: 10px;">All Jobs</a>
            <a href="{{ route('jobs.high-value') }}" class="btn btn-primary" style="margin-right: 10px;">High Value Jobs ($1000+)</a>
            <a href="{{ route('jobs.create') }}" class="btn btn-success">Post a Job</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @forelse($jobs as $job)
        <div class="job-card">
            <div class="job-title">{{ $job->title }}</div>
            <div class="job-meta">
                Posted by: <strong>{{ $job->user->name }}</strong> |
                Deadline: <strong>{{ $job->deadline->format('M d, Y') }}</strong>
            </div>
            <div class="job-meta">{{ Str::limit($job->description, 200) }}</div>
            <div class="job-budget">Budget: ${{ number_format($job->budget, 2) }}</div>
            <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary">View Details</a>
        </div>
    @empty
        <p>No jobs posted yet. <a href="{{ route('jobs.create') }}">Be the first to post!</a></p>
    @endforelse

    @if($jobs->hasPages())
        <div style="margin-top: 30px;">
            {{ $jobs->links() }}
        </div>
    @endif
</body>
</html>
