@extends('layouts.admin')

@section('title', 'Career Applications & Resumes')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #083B7A;">Career Applications &amp; Resumes</h2>
            <p class="text-muted mb-0">Review teaching &amp; staff applications submitted via the Join Our Team page.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.pages.edit', 'careers') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Page Content
            </a>
            <a href="{{ route('careers') }}" target="_blank" class="btn btn-outline-primary">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Page
            </a>
        </div>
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Current Job Openings (Dynamic Vacancies) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0" style="color: #083B7A;">Current Job Openings</h5>
                <small class="text-muted">Active openings appear dynamically on the public Careers page with an "Apply Now" button.</small>
            </div>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addOpeningModal">
                <i class="fa-solid fa-plus me-1"></i> Add Job Opening
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Order</th>
                            <th>Role / Position Title</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Qualification</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($openings as $opening)
                            <tr>
                                <td class="ps-4">{{ $opening->sort_order }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $opening->title }}</div>
                                    @if($opening->description)
                                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($opening->description, 70) }}</small>
                                    @endif
                                </td>
                                <td>{{ $opening->department ?: '—' }}</td>
                                <td><span class="badge bg-info-subtle text-info-emphasis">{{ $opening->employment_type }}</span></td>
                                <td>{{ $opening->qualification ?: '—' }}</td>
                                <td>
                                    <form action="{{ route('admin.careers.openings.toggle', $opening) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $opening->is_active ? 'btn-success' : 'btn-outline-secondary' }}">
                                            {{ $opening->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editOpeningModal{{ $opening->id }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.careers.openings.destroy', $opening) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this job opening?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Opening Modal -->
                            <div class="modal fade" id="editOpeningModal{{ $opening->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form action="{{ route('admin.careers.openings.update', $opening) }}" method="POST" class="modal-content">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Job Opening</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-md-8">
                                                    <label class="form-label fw-semibold">Position Title <span class="text-danger">*</span></label>
                                                    <input type="text" name="title" class="form-control" value="{{ $opening->title }}" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Employment Type <span class="text-danger">*</span></label>
                                                    <select name="employment_type" class="form-select" required>
                                                        @foreach(['Full-Time', 'Part-Time', 'Contract', 'Visiting Faculty'] as $type)
                                                            <option value="{{ $type }}" {{ $opening->employment_type === $type ? 'selected' : '' }}>{{ $type }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Department / Wing</label>
                                                    <input type="text" name="department" class="form-control" value="{{ $opening->department }}" placeholder="e.g., Secondary Wing (Grades 6–10)">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Qualification &amp; Experience</label>
                                                    <input type="text" name="qualification" class="form-control" value="{{ $opening->qualification }}" placeholder="e.g., M.Sc. / B.Ed., Min 2 yrs">
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Short Description</label>
                                                    <textarea name="description" rows="3" class="form-control" placeholder="Key responsibilities or requirements...">{{ $opening->description }}</textarea>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-semibold">Display Order</label>
                                                    <input type="number" name="sort_order" class="form-control" value="{{ $opening->sort_order }}" min="0">
                                                </div>
                                                <div class="col-md-8 d-flex align-items-end">
                                                    <div class="form-check form-switch mb-2">
                                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editActive{{ $opening->id }}" {{ $opening->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-semibold" for="editActive{{ $opening->id }}">Visible on public Careers page</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No job openings added yet. Click "Add Job Opening" to publish open positions.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Opening Modal -->
    <div class="modal fade" id="addOpeningModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('admin.careers.openings.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Job Opening</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Position Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="e.g., TGT Mathematics" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Employment Type <span class="text-danger">*</span></label>
                            <select name="employment_type" class="form-select" required>
                                <option value="Full-Time">Full-Time</option>
                                <option value="Part-Time">Part-Time</option>
                                <option value="Contract">Contract</option>
                                <option value="Visiting Faculty">Visiting Faculty</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Department / Wing</label>
                            <input type="text" name="department" class="form-control" placeholder="e.g., Secondary Wing (Grades 6–10)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Qualification &amp; Experience</label>
                            <input type="text" name="qualification" class="form-control" placeholder="e.g., B.Sc., B.Ed. (Min 2 yrs exp)">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Short Description</label>
                            <textarea name="description" rows="3" class="form-control" placeholder="Key responsibilities or requirements..."></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Display Order</label>
                            <input type="number" name="sort_order" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addOpeningActive" checked>
                                <label class="form-check-label fw-semibold" for="addOpeningActive">Visible on public Careers page</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Publish Opening</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0" style="color: #083B7A;">Submitted Applications &amp; Resumes</h5>
        </div>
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
