@extends('backend.layouts.dashboard')

@section('title', 'All Jobs')
<style>
    /* Container & Header */
    .admin-container {
        padding: 20px;
        background: #f8fafc;
        min-height: 100vh;
    }

    .table-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .btn-add {
        background: #4f46e5;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }

    /* Table Styling */
    .table-responsive {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        overflow-x: auto;
    }

    .job-admin-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Inter', sans-serif;
    }

    .job-admin-table th {
        background: #f1f5f9;
        padding: 16px;
        text-align: left;
        font-size: 13px;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
    }

    .job-admin-table td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    /* Cell Specific Styles */
    .job-main-info .job-title {
        display: block;
        font-weight: 700;
        color: #1e293b;
        font-size: 15px;
    }

    .job-main-info .job-company {
        font-size: 13px;
        color: #64748b;
    }

    .category-tag {
        display: inline-block;
        background: #e0e7ff;
        color: #4338ca;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .truncate-text {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #64748b;
        font-size: 13px;
    }

    .salary-text {
        font-weight: 600;
        color: #059669;
        font-size: 14px;
    }

    /* Actions */
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .btn-icon {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        background: white;
        transition: 0.2s;
    }

    .btn-icon.edit:hover {
        background: #eff6ff;
        border-color: #3b82f6;
        color: #3b82f6;
    }

    .btn-icon.delete:hover {
        background: #fef2f2;
        border-color: #ef4444;
        color: #ef4444;
    }

    .empty-state {
        text-align: center;
        padding: 40px !important;
        color: #94a3b8;
    }

    /* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .modal-content {
        background-color: #fff;
        margin: 5% auto;
        padding: 30px;
        border-radius: 12px;
        width: 90%;
        max-width: 600px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .close-modal {
        font-size: 12px;
        cursor: pointer;
        padding: 4px 8px;
        border: none;
        border-radius: 4px;
        background: black;
        color: white;
    }

    .modal-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .input-group {
        margin-bottom: 15px;
    }

    .input-group label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 5px;
        color: #475569;
    }

    .input-group input,
    .input-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
    }

    .modal-footer {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
</style>

@section('content')
    <div class="admin-container">
        <div class="table-header-flex">
            <h2>Manage All Jobs</h2>
            <a href="{{ route('admin.addJob') }}" class="btn-add">+ Post New Job</a>
        </div>

        <div class="table-responsive">
            <table class="job-admin-table">
                <thead>
                    <tr>
                        <th>Job Title & Company</th>
                        <th>Category & Type</th>
                        <th>Location</th>
                        <th>Salary</th>
                        <th>Description</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobs as $job)
                        <tr>
                            <td>
                                <div class="job-main-info">
                                    <span class="job-title">{{ $job->title }}</span>
                                    <span class="job-company">{{ $job->company_name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="job-meta">
                                    <span class="category-tag">{{ $job->category }}</span>
                                    <small>{{ $job->job_type }}</small>
                                </div>
                            </td>
                            <td><i class="location-icon">📍</i> {{ $job->location }}</td>
                            <td class="salary-text">{{ $job->salary_range ?? 'Not Disclosed' }}</td>
                            <td>
                                <p class="truncate-text" title="{{ $job->description }}">
                                    {{ $job->description }}
                                </p>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn-icon edit edit-job-btn" data-id="{{ $job->id }}"
                                        data-title="{{ $job->title }}" data-company="{{ $job->company_name }}"
                                        data-location="{{ $job->location }}" data-category="{{ $job->category }}"
                                        data-type="{{ $job->job_type }}" data-salary="{{ $job->salary_range }}"
                                        data-desc="{{ $job->description }}" data-req="{{ $job->requirements }}"
                                        data-email="{{ $job->contact_email }}">
                                        ✏️ Edit
                                    </button>
                                    <form action="#" method="POST" onsubmit="return confirm('Delete this job?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon delete">🗑️ Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No jobs found in the database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div id="editJobModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Job Posting</h3>
                <span class="close-modal">&times;</span>
            </div>
            {{-- action will be set via JavaScript when the edit button is clicked --}}
            <form action="#" id="editJobForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-grid">
                    <div class="input-group">
                        <label>Job Title</label>
                        <input type="text" name="title" id="edit_title" required>
                    </div>
                    <div class="input-group">
                        <label>Company</label>
                        <input type="text" name="company_name" id="edit_company" required>
                    </div>
                    <div class="input-group">
                        <label>Location</label>
                        <input type="text" name="location" id="edit_location" required>
                    </div>
                    <div class="input-group">
                        <label>Salary</label>
                        <input type="text" name="salary_range" id="edit_salary">
                    </div>
                </div>
                <div class="input-group">
                    <label>Description</label>
                    <textarea name="description" id="edit_description" rows="4" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary close-modal">Cancel</button>
                    <button  type="submit" class="btn-primary">Update Job</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('editJobModal');
        const form = document.getElementById('editJobForm');

        // Using event delegation is more efficient
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('edit-job-btn')) {
                const btn = e.target;

                // Fill fields
                document.getElementById('edit_title').value = btn.getAttribute('data-title');
                document.getElementById('edit_company').value = btn.getAttribute('data-company');
                document.getElementById('edit_location').value = btn.getAttribute('data-location');
                document.getElementById('edit_salary').value = btn.getAttribute('data-salary');
                document.getElementById('edit_description').value = btn.getAttribute('data-desc');

                // Set Form Action
                const id = btn.getAttribute('data-id');
                form.action = `/admin/update-job/${id}`;

                modal.style.display = "block";
            }

            // Close logic
            if (e.target && e.target.classList.contains('close-modal')) {
                modal.style.display = "none";
            }

            // Background click close
            if (e.target == modal) {
                modal.style.display = "none";
            }
        });
    });
</script>
@endpush

