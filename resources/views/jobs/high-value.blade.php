<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>High Value Jobs - Freelance Job Board</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .nav { display: flex; justify-content: flex-end; gap: 15px; margin-bottom: 20px; padding: 10px; background: #f8f9fa; border-radius: 5px; }
        .nav a { text-decoration: none; color: #007bff; }
        .nav form { margin: 0; }
        .nav button { background: none; border: none; color: #dc3545; cursor: pointer; font-size: 14px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .badge { background: #ffc107; color: #000; padding: 5px 10px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .job-card { border: 2px solid #ffc107; padding: 20px; margin-bottom: 20px; border-radius: 8px; background: #fffef7; }
        .job-title { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .job-meta { color: #666; font-size: 14px; margin-bottom: 10px; }
        .job-budget { color: #28a745; font-weight: bold; font-size: 20px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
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
        <h1>💰 High Value Jobs (Budget &gt; $1000)</h1>
        <div>
            <a href="{{ route('jobs.index') }}" class="btn btn-secondary" style="margin-right: 10px;">All Jobs</a>
            <a href="{{ route('jobs.create') }}" class="btn btn-success">Post a Job</a>
        </div>
    </div>

    

    @forelse($jobs as $job)
        <div class="job-card">
            <div>
                <span class="badge">HIGH VALUE</span>
                <div class="job-title">{{ $job->title }}</div>
            </div>
            <div class="job-meta">
                Posted by: <strong>{{ $job->user->name }}</strong> |
                Deadline: <strong>{{ $job->deadline->format('M d, Y') }}</strong>
            </div>
            <div class="job-meta">{{ Str::limit($job->description, 200) }}</div>
            <div class="job-budget">Budget: ${{ number_format($job->budget, 2) }}</div>
            <a href="{{ route('jobs.show', $job) }}" class="btn btn-primary">View Details</a>
        </div>
    @empty
        <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 8px;">
            <h3>No High Value Jobs Available</h3>
            <p>There are currently no jobs with budget over $1000.</p>
            <a href="{{ route('jobs.index') }}" class="btn btn-primary">View All Jobs</a>
        </div>
    @endforelse

    @if($jobs->hasPages())
        <div style="margin-top: 30px;">
            {{ $jobs->links() }}
        </div>
    @endif
</body>
</html>
