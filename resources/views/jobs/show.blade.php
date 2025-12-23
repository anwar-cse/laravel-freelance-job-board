<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $job->title }} - Freelance Job Board</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 0 auto; padding: 20px; }
        .job-header { background: #f8f9fa; padding: 30px; border-radius: 8px; margin-bottom: 30px; }
        .job-title { font-size: 32px; font-weight: bold; margin-bottom: 15px; }
        .job-meta { color: #666; margin-bottom: 10px; }
        .job-budget { color: #28a745; font-weight: bold; font-size: 24px; margin-top: 15px; }
        .job-description { line-height: 1.6; margin-bottom: 30px; }
        .comments-section { border-top: 2px solid #ddd; padding-top: 30px; }
        .comment { background: #f8f9fa; padding: 15px; margin-bottom: 15px; border-radius: 5px; }
        .comment-author { font-weight: bold; color: #007bff; }
        .comment-date { color: #666; font-size: 14px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px; }
        .btn-secondary { background: #6c757d; color: white; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="job-header">
        <div class="job-title">{{ $job->title }}</div>
        <div class="job-meta">
            <strong>Posted by:</strong> {{ $job->user->name }}
        </div>
        <div class="job-meta">
            <strong>Posted on:</strong> {{ $job->created_at->format('M d, Y') }}
        </div>
        <div class="job-meta">
            <strong>Deadline:</strong> {{ $job->deadline->format('M d, Y') }}
        </div>
        <div class="job-budget">Budget: ${{ number_format($job->budget, 2) }}</div>
    </div>

    <h2>Job Description</h2>
    <div class="job-description">
        {{ $job->description }}
    </div>

    @if($job->comments->count() > 0)
        <div class="comments-section">
            <h2>Comments ({{ $job->comments->count() }})</h2>
            @foreach($job->comments as $comment)
                <div class="comment">
                    <div class="comment-author">{{ $comment->user->name }}</div>
                    <div class="comment-date">{{ $comment->created_at->diffForHumans() }}</div>
                    <p>{{ $comment->content }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <a href="{{ route('jobs.index') }}" class="btn btn-secondary">Back to Jobs</a>
</body>
</html>
