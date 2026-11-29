@extends('layouts.admin')

@section('title', 'Career Applications & Resumes')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #083B7A;">Career Applications &amp; Resumes</h2>
            <p class="text-muted mb-0">Review teaching &amp; staff applications submitted via the Join Our Team page.</p>
        </div>
        <a href="{{ route('careers') }}" target="_blank" class="btn btn-outline-primary">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Form
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Applicant Name</th>
                            <th>Subject / Role</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                            <tr>
                                <td class="ps-4">{{ $app->id }}</td>
                                <td class="fw-semibold">{{ $app->name }}</td>
                                <td>{{ $app->subject }}</td>
                                <td><a href="tel:{{ $app->phone }}">{{ $app->phone }}</a></td>
                                <td>
                                    <form action="{{ route('admin.careers.status', $app->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm" style="width: 130px;" onchange="this.form.submit()">
                                            @foreach(['new' => 'New', 'shortlisted' => 'Shortlisted', 'contacted' => 'Contacted', 'archived' => 'Archived'] as $val => $label)
                                                <option value="{{ $val }}" {{ $app->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $app->created_at?->format('d M Y, h:i A') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.careers.download', $app->id) }}" class="btn btn-sm btn-primary me-1">
                                        <i class="fa-solid fa-download me-1"></i> CV
                                    </a>
                                    <form action="{{ route('admin.careers.destroy', $app->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this application and resume?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    No career applications submitted yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($applications->hasPages())
            <div class="card-footer bg-white">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
