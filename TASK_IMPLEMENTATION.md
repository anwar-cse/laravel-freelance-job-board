# Freelance Job Board - Task Implementation

This document describes the implementation of three key features for the Freelance Job Board application.

## 1. Polymorphic Relationships

### Comment Model
The `Comment` model implements polymorphic relationships, allowing comments to belong to either a `Job` or a `User` (Profile).

**Files:**
- [app/Models/Comment.php](app/Models/Comment.php)
- [database/migrations/2025_12_23_060252_create_comments_table.php](database/migrations/2025_12_23_060252_create_comments_table.php)

**Key Features:**
- Uses `morphTo()` relationship for the commentable parent
- Can be attached to any model using `morphMany()`
- Migration includes `morphs('commentable')` which creates:
  - `commentable_id` (references the parent ID)
  - `commentable_type` (stores the parent model class name)

**Usage Examples:**

```php
// Add a comment to a Job
$job = Job::find(1);
$job->comments()->create([
    'user_id' => auth()->id(),
    'content' => 'This is a great job opportunity!'
]);

// Add a comment to a User's profile
$user = User::find(1);
$user->comments()->create([
    'user_id' => auth()->id(),
    'content' => 'Great freelancer to work with!'
]);

// Retrieve all comments for a job
$jobComments = Job::find(1)->comments;

// Get what the comment belongs to
$comment = Comment::find(1);
$parent = $comment->commentable; // Returns Job or User instance
```

## 2. Form Request Validation

### StoreJobRequest Class
Custom form request class for job validation with specific business rules.

**File:** [app/Http/Requests/StoreJobRequest.php](app/Http/Requests/StoreJobRequest.php)

**Validation Rules:**
- `title`: Required, string, max 255 characters
- `description`: Required, string
- `budget`: Required, numeric, minimum value of 50
- `deadline`: Required, date, must be after today

**Usage in Controller:**

```php
use App\Http\Requests\StoreJobRequest;

public function store(StoreJobRequest $request)
{
    // Validation is automatic - only validated data gets here
    $job = auth()->user()->jobs()->create($request->validated());
    
    return redirect()->route('jobs.show', $job)
        ->with('success', 'Job posted successfully!');
}
```

**Validation Error Messages:**
- Budget below 50: "The budget must be at least $50."
- Past deadline: "The deadline must be a date in the future."

## 3. Middleware Implementation

### EnsureProfileIsComplete Middleware
Middleware that prevents users from posting jobs if they haven't completed their profile (bio field).

**File:** [app/Http/Middleware/EnsureProfileIsComplete.php](app/Http/Middleware/EnsureProfileIsComplete.php)

**Registration:** [bootstrap/app.php](bootstrap/app.php)
- Registered as `ensure.profile.complete` alias

**Functionality:**
- Checks if the authenticated user has filled out their bio
- Redirects to profile edit page if bio is empty
- Shows warning message to complete profile
- Allows request to proceed if profile is complete

**Usage in Routes:**

```php
Route::middleware(['auth', 'ensure.profile.complete'])->group(function () {
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
});
```

## Database Schema

### Users Table (updated)
```sql
- id
- name
- email
- password
- bio (TEXT, nullable) -- NEW FIELD
- timestamps
```

### Jobs Table
```sql
- id
- user_id (foreign key to users)
- title
- description
- budget (decimal 10,2)
- deadline (date)
- timestamps
```

### Comments Table
```sql
- id
- content (text)
- user_id (foreign key to users)
- commentable_id (polymorphic relation)
- commentable_type (polymorphic relation)
- timestamps
```

## Model Relationships

### User Model
```php
public function jobs(): HasMany
public function comments(): MorphMany // Comments on user's profile
```

### Job Model
```php
public function user(): BelongsTo
public function comments(): MorphMany // Comments on the job
```

### Comment Model
```php
public function user(): BelongsTo
public function commentable(): MorphTo // Job or User
```

## Running Migrations

To set up the database tables, run:

```bash
php artisan migrate
```

## Testing the Implementation

1. **Test Polymorphic Comments:**
   ```php
   // In tinker or controller
   $job = Job::first();
   $job->comments()->create([
       'user_id' => 1,
       'content' => 'Test comment on job'
   ]);
   
   $user = User::first();
   $user->comments()->create([
       'user_id' => 2,
       'content' => 'Test comment on profile'
   ]);
   ```

2. **Test Form Validation:**
   - Try submitting a job with budget < 50 (should fail)
   - Try submitting a job with past deadline (should fail)
   - Try submitting with valid data (should succeed)

3. **Test Middleware:**
   - Create a user without bio
   - Try to access `/jobs/create` (should redirect to profile edit)
   - Add bio to user
   - Try to access `/jobs/create` again (should succeed)

## Example Controller Implementation

See [app/Http/Controllers/JobController.php](app/Http/Controllers/JobController.php) for a complete implementation demonstrating:
- Usage of StoreJobRequest for automatic validation
- Eager loading of polymorphic relationships
- Creating jobs through user relationship

## Routes Configuration

See [routes/web.php](routes/web.php) for route definitions with middleware applied.
