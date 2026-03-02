@extends('backend.layouts.dashboard')

@section('title','dashboard')
<style>
    .admin-wrapper {
    background-color: var(--bg-light);
    padding: 2rem;
    min-height: 100vh;
    font-family: 'Inter', system-ui, sans-serif;
}

.admin-header h1 {
    font-size: 1.875rem;
    color: var(--text-main);
    margin-bottom: 0.5rem;
}

.admin-header p {
    color: var(--text-muted);
    margin-bottom: 2rem;
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: var(--white);
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.stat-label {
    color: var(--text-muted);
    font-size: 0.875rem;
    font-weight: 500;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-main);
    margin: 0.5rem 0;
}

.stat-change {
    font-size: 0.75rem;
    font-weight: 600;
}

.stat-change.positive { color: var(--success); }
.stat-change.warning { color: var(--warning); }

/* Table Styling */
.table-container {
    background: var(--white);
    border-radius: 12px;
    border: 1px solid var(--border);
    overflow: hidden;
}

.table-header {
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--border);
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.admin-table th {
    background: #f1f5f9;
    padding: 1rem 1.5rem;
    font-size: 0.75rem;
    text-transform: uppercase;
    color: var(--text-muted);
}

.admin-table td {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    color: var(--text-main);
}

/* Badges */
.badge {
    padding: 4px 10px;
    border-radius: 99px;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge.active { background: #dcfce7; color: #166534; }
.badge.pending { background: #fef3c7; color: #92400e; }

/* Buttons */
.btn-edit {
    background: transparent;
    border: 1px solid var(--border);
    padding: 5px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-edit:hover {
    background: var(--primary);
    color: white;
}
</style>

@section('content')


<div class="admin-wrapper">
    <header class="admin-header">
        <h1>Dashboard Overview</h1>
        <p>Welcome back, Admin. Here is what's happening today.</p>
    </header>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-label">Total Jobs</span>
            <div class="stat-value">1,284</div>
            <span class="stat-change positive">+12% this month</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Active Candidates</span>
            <div class="stat-value">8,540</div>
            <span class="stat-change positive">+5.2% this month</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Pending Reviews</span>
            <div class="stat-value">42</div>
            <span class="stat-change warning">Action Required</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Revenue (MTD)</span>
            <div class="stat-value">$12,450</div>
            <span class="stat-change positive">+8% vs last month</span>
        </div>
    </div>

    <div class="admin-content">
        <div class="table-container">
            <div class="table-header">
                <h3>Recent Job Postings</h3>
                <a href="#" class="btn-view-all">View All</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Senior Software Engineer</td>
                        <td>TechCorp Inc.</td>
                        <td><span class="badge active">Live</span></td>
                        <td>Oct 24, 2023</td>
                        <td><button class="btn-edit">Edit</button></td>
                    </tr>
                    <tr>
                        <td>Product Designer</td>
                        <td>Creative Flow</td>
                        <td><span class="badge pending">Pending</span></td>
                        <td>Oct 23, 2023</td>
                        <td><button class="btn-edit">Edit</button></td>
                    </tr>
                    <tr>
                        <td>Marketing Manager</td>
                        <td>Global Reach</td>
                        <td><span class="badge active">Live</span></td>
                        <td>Oct 22, 2023</td>
                        <td><button class="btn-edit">Edit</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection