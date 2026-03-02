@extends('backend.layouts.dashboard')

@section('title','add job')

<style>
    .form-header h2 {
    font-size: 1.75rem;
    color: var(--text-main);
    margin: 0;
}

.form-header p {
    color: var(--text-label);
    margin-top: 5px;
}

/* Grid Layout */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
}

.full-width {
    grid-column: span 2;
}

/* Inputs & Labels */
label {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--text-label);
    margin-bottom: 8px;
}

input, select, textarea {
    padding: 12px 16px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    outline: none;
}

input:focus, select:focus, textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
}

/* Buttons */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 30px;
}

.btn-primary {
    background: black;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
}

.btn-secondary {
    background: rgb(55, 103, 103);
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.error {
    color: #ef4444;
    font-size: 0.75rem;
    margin-top: 5px;
}

/* Responsive */
@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .full-width { grid-column: span 1; }
}
</style>

@section('content')
<section class="form-container">
    <div class="form-header">
        <h2>Post a New Job</h2>
        <p>Fill in the details below to find your next great hire.</p>
    </div>

    <form action="{{ route('jobs.store') }}" method="POST" class="job-form">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="title">Job Title</label>
                <input type="text" name="title" id="title" placeholder="e.g. Senior Laravel Developer" value="{{ old('title') }}" required>
                @error('title') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="company_name">Company Name</label>
                <input type="text" name="company_name" id="company_name" placeholder="e.g. Tech Solutions Inc." value="{{ old('company_name') }}" required>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select name="category" id="category" required>
                    <option value="">Select Category</option>
                    <option value="IT & Software">IT & Software</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Design">Design</option>
                    <option value="Management">Management</option>
                </select>
            </div>

            <div class="form-group">
                <label for="job_type">Job Type</label>
                <select name="job_type" id="job_type" required>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Remote">Remote</option>
                    <option value="Contract">Contract</option>
                </select>
            </div>

            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" name="location" id="location" placeholder="e.g. New York, NY or Remote" value="{{ old('location') }}" required>
            </div>

            <div class="form-group">
                <label for="salary_range">Salary Range (Optional)</label>
                <input type="text" name="salary_range" id="salary_range" placeholder="e.g. $80k - $100k" value="{{ old('salary_range') }}">
            </div>
        </div>

        <div class="form-group full-width">
            <label for="description">Job Description</label>
            <textarea name="description" id="description" rows="5" placeholder="Describe the role and responsibilities..." required>{{ old('description') }}</textarea>
        </div>

        <div class="form-group full-width">
            <label for="requirements">Requirements</label>
            <textarea name="requirements" id="requirements" rows="4" placeholder="Skills, experience, and qualifications..." required>{{ old('requirements') }}</textarea>
        </div>

        <div class="form-group">
            <label for="contact_email">Application/Contact Email</label>
            <input type="email" name="contact_email" id="contact_email" placeholder="jobs@company.com" value="{{ old('contact_email') }}" required>
        </div>

        <div class="form-actions">
            <button type="reset" class="btn-secondary">Reset Form</button>
            <button type="submit" class="btn-primary">Post Job Now</button>
        </div>
    </form>
</section>

@endsection