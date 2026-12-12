@extends('layouts.admin')

@section('title', 'Careers & Resumes · Advaita Admin')
@section('page_title', 'Careers & Resumes')

@section('content')
<div class="academic-mgmt-wrapper">

    <!-- 1. Top Header Action Bar -->
    <div class="academic-top-bar">
        <div class="cph-title-wrap">
            <div class="cph-icon-box" style="background: linear-gradient(135deg, #083B7A 0%, #062b59 100%); color: #fff;">
                <i class="fa-solid fa-briefcase"></i>
            </div>
            <div class="academic-top-title">
                <h3>Careers, Job Openings &amp; Resumes</h3>
                <p>Publish teaching &amp; staff vacancies, customize page content, and review candidate applications.</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-12 flex-wrap">
            <a href="{{ route('admin.pages.edit', 'careers') }}" class="btn-admin btn-secondary" title="Edit Careers page text & headings">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Page Content</span>
            </a>
            <a href="{{ route('careers') }}" target="_blank" class="btn-admin btn-secondary" title="View live Careers page">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>View Live Page</span>
            </a>
            <button type="button" onclick="openAddOpeningModal()" class="btn-admin btn-primary">
                <i class="fa-solid fa-plus"></i>
                <span>Add Job Opening</span>
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="cards-table-card p-18 mb-20" style="border-left: 4px solid #DC2626; background: #FEF2F2;">
            <div class="font-extrabold fs-13 mb-6" style="color: #991B1B;">
                <i class="fa-solid fa-circle-exclamation me-1"></i> Please check the form:
            </div>
            <ul class="m-0 ps-20 fs-12" style="color: #991B1B;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 2. Overview Metrics Row -->
    <div class="pages-directory-metrics-grid">
        <div class="directory-metric-card">
            <div class="dm-info">
                <h4>{{ $counts['all'] ?? 0 }}</h4>
                <span>Total Applications</span>
            </div>
            <div class="dm-icon dm-icon-pages">
                <i class="fa-solid fa-file-lines"></i>
            </div>
        </div>

        <div class="directory-metric-card">
            <div class="dm-info">
                <h4>{{ $counts['new'] ?? 0 }}</h4>
                <span>New / Unreviewed</span>
            </div>
            <div class="dm-icon dm-icon-fields">
                <i class="fa-solid fa-bell"></i>
            </div>
        </div>

        <div class="directory-metric-card">
            <div class="dm-info">
                <h4>{{ ($counts['shortlisted'] ?? 0) + ($counts['contacted'] ?? 0) }}</h4>
                <span>Shortlisted &amp; Contacted</span>
            </div>
            <div class="dm-icon dm-icon-images">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <div class="directory-metric-card">
            <div class="dm-info">
                <h4>{{ $counts['openings_active'] ?? 0 }} / {{ $openings->count() }}</h4>
                <span>Active Job Openings</span>
            </div>
            <div class="dm-icon dm-icon-sync">
                <i class="fa-solid fa-briefcase"></i>
            </div>
        </div>
    </div>

    <!-- 3. Current Job Openings Card -->
    <div class="cards-table-card mb-24">
        <div class="table-top-actions-bar">
            <div class="d-flex align-items-center gap-12 flex-wrap">
                <h3 class="text-navy fs-16 font-extrabold d-flex align-items-center gap-8 m-0">
                    <i class="fa-solid fa-bullhorn text-orange"></i>
                    <span>Current Job Openings ({{ $openings->count() }})</span>
                </h3>
                <span class="badge-blue-pill">
                    {{ $counts['openings_active'] ?? 0 }} Live on /careers
                </span>
            </div>
            <button type="button" onclick="openAddOpeningModal()" class="btn-admin btn-primary" style="padding: 7px 14px; font-size: 12.5px;">
                <i class="fa-solid fa-plus"></i>
                <span>New Vacancy</span>
            </button>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 70px; text-align: center;">Order</th>
                        <th>Position Title &amp; Summary</th>
                        <th style="width: 190px;">Department / Wing</th>
                        <th style="width: 120px;">Type</th>
                        <th>Qualification</th>
                        <th style="width: 115px; text-align: center;">Visibility</th>
                        <th style="width: 110px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($openings as $opening)
                        <tr>
                            <td style="text-align: center;">
                                <span class="badge-neutral font-bold">{{ $opening->sort_order }}</span>
                            </td>
                            <td>
                                <div class="font-extrabold text-navy fs-14">{{ $opening->title }}</div>
                                @if($opening->description)
                                    <div class="text-muted fs-12 mt-2">{{ \Illuminate\Support\Str::limit($opening->description, 85) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="fs-12 font-bold text-dark">{{ $opening->department ?: 'General' }}</span>
                            </td>
                            <td>
                                <span class="badge-blue-pill font-bold">{{ $opening->employment_type }}</span>
                            </td>
                            <td>
                                <span class="text-muted fs-12">{{ $opening->qualification ?: '—' }}</span>
                            </td>
                            <td style="text-align: center;">
                                <form action="{{ route('admin.careers.openings.toggle', $opening) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="btn-admin {{ $opening->is_active ? 'btn-primary' : 'btn-secondary' }}"
                                            style="padding: 5px 12px; font-size: 11.5px; {{ $opening->is_active ? 'background: #16A34A; border-color: #16A34A;' : '' }}"
                                            title="Click to toggle visibility">
                                        <i class="fa-solid {{ $opening->is_active ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                        <span>{{ $opening->is_active ? 'Active' : 'Hidden' }}</span>
                                    </button>
                                </form>
                            </td>
                            <td style="text-align: right;">
                                <div class="btn-action-group">
                                    <button type="button"
                                            class="btn-act btn-act-edit"
                                            onclick='openEditOpeningModal(@json($opening))'
                                            title="Edit Job Opening">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('admin.careers.openings.destroy', $opening) }}"
                                          method="POST"
                                          class="m-0"
                                          data-confirm="Delete the job opening '{{ addslashes($opening->title) }}'?"
                                          data-confirm-title="Delete Job Opening">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-act btn-act-del" title="Delete Job Opening">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-30">
                                <div class="empty-state-box p-24">
                                    <i class="fa-solid fa-briefcase fs-32 text-muted mb-10"></i>
                                    <div class="font-bold text-navy fs-14 mb-4">No Job Openings Published Yet</div>
                                    <p class="text-muted fs-12 mb-14">Add open teaching or staff positions so candidates can apply directly for specific roles.</p>
                                    <button type="button" onclick="openAddOpeningModal()" class="btn-admin btn-primary" style="padding: 8px 16px; font-size: 12.5px;">
                                        <i class="fa-solid fa-plus"></i>
                                        <span>Add First Job Opening</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Application Status Filter Pills -->
    <div class="d-flex align-items-center justify-content-between gap-16 flex-wrap mb-16">
        <div class="stage-filter-pills-bar m-0 flex-grow-1">
            <a href="{{ route('admin.careers.index') }}"
               class="btn-stage-pill {{ !request('status') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i>
                <span>All Applications</span>
                <span class="pill-badge">{{ $counts['all'] ?? 0 }}</span>
            </a>
            @foreach([
                'new' => ['label' => 'New', 'icon' => 'fa-solid fa-bell'],
                'shortlisted' => ['label' => 'Shortlisted', 'icon' => 'fa-solid fa-star'],
                'contacted' => ['label' => 'Contacted', 'icon' => 'fa-solid fa-phone-volume'],
                'archived' => ['label' => 'Archived', 'icon' => 'fa-solid fa-box-archive'],
            ] as $stKey => $st)
                <a href="{{ route('admin.careers.index', ['status' => $stKey]) }}"
                   class="btn-stage-pill {{ request('status') === $stKey ? 'active' : '' }}">
                    <i class="{{ $st['icon'] }}"></i>
                    <span>{{ $st['label'] }}</span>
                    <span class="pill-badge">{{ $counts[$stKey] ?? 0 }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- 5. Submitted Applications & Resumes Table Card -->
    <div class="cards-table-card">
        <div class="table-top-actions-bar">
            <div class="d-flex align-items-center gap-12 flex-wrap">
                <h3 class="text-navy fs-16 font-extrabold d-flex align-items-center gap-8 m-0">
                    <i class="fa-solid fa-file-arrow-down text-orange"></i>
                    <span>Submitted Applications &amp; Resumes ({{ $applications->total() }})</span>
                </h3>
                <span class="badge-blue-pill">
                    {{ $counts['new'] ?? 0 }} Pending Review
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 65px; text-align: center;">ID</th>
                        <th>Applicant Details</th>
                        <th>Subject / Role Applied</th>
                        <th style="width: 175px;">Contact &amp; WhatsApp</th>
                        <th style="width: 165px;">Review Status</th>
                        <th style="width: 155px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        <tr>
                            <td style="text-align: center;">
                                <span class="badge-neutral font-bold">#{{ $app->id }}</span>
                            </td>
                            <td>
                                <div class="font-extrabold text-navy fs-14">
                                    <i class="fa-solid fa-user-tie text-orange me-1"></i>
                                    {{ $app->name }}
                                </div>
                                <div class="text-muted fs-11 mt-2">
                                    <i class="fa-regular fa-clock me-1"></i>
                                    {{ $app->created_at?->format('d M Y, h:i A') }}
                                    @if($app->created_at)
                                        ({{ $app->created_at->diffForHumans() }})
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge-blue-pill font-bold">{{ $app->subject }}</span>
                            </td>
                            <td>
                                <a href="tel:{{ $app->phone }}" class="text-navy font-extrabold fs-13 d-inline-flex align-items-center gap-6" title="Call applicant">
                                    <i class="fa-solid fa-phone text-orange"></i>
                                    <span>{{ $app->phone }}</span>
                                </a>
                                <div class="mt-4">
                                    <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $app->phone) }}?text={{ urlencode('Hello ' . $app->name . ', greetings from Advaita School of Excellence, Parbhani regarding your application for ' . $app->subject . '.') }}"
                                       target="_blank"
                                       class="fs-11 font-bold text-success d-inline-flex align-items-center gap-4"
                                       title="Chat on WhatsApp">
                                        <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp
                                    </a>
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.careers.status', $app->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status"
                                            class="form-control"
                                            style="padding: 6px 10px; font-size: 12.5px; font-weight: 700;"
                                            onchange="this.form.submit()">
                                        @foreach(['new' => 'New', 'shortlisted' => 'Shortlisted', 'contacted' => 'Contacted', 'archived' => 'Archived'] as $val => $label)
                                            <option value="{{ $val }}" {{ $app->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td style="text-align: right;">
                                <div class="btn-action-group">
                                    <a href="{{ route('admin.careers.download', $app->id) }}"
                                       class="btn-admin btn-primary"
                                       style="padding: 6px 12px; font-size: 12px;"
                                       title="Download CV / Resume">
                                        <i class="fa-solid fa-download"></i>
                                        <span>CV</span>
                                    </a>
                                    <form action="{{ route('admin.careers.destroy', $app->id) }}"
                                          method="POST"
                                          class="m-0"
                                          data-confirm="Delete application and resume for '{{ addslashes($app->name) }}'?"
                                          data-confirm-title="Delete Career Application">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-act btn-act-del" title="Delete Application">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-40">
                                <div class="empty-state-box p-30">
                                    <i class="fa-solid fa-inbox fs-36 text-muted mb-12"></i>
                                    <div class="font-bold text-navy fs-15 mb-4">No Career Applications Found</div>
                                    <p class="text-muted fs-13 mb-16">
                                        {{ request('status') ? 'No applications match the selected status filter.' : 'Candidate resumes submitted via /careers will appear here.' }}
                                    </p>
                                    <a href="{{ route('careers') }}" target="_blank" class="btn-admin btn-secondary" style="padding: 8px 16px; font-size: 13px;">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        <span>View Public Careers Page</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="p-18 border-top">
                {{ $applications->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Add Job Opening Modal -->
<div id="addOpeningModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div class="modal-box" style="background: #ffffff; width: 100%; max-width: 600px; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
        <div class="modal-head" style="background: #083B7A; color: #ffffff; padding: 18px 24px; display: flex; align-items: center; justify-content: space-between;">
            <h4 class="m-0 fs-16 font-extrabold text-white">
                <i class="fa-solid fa-briefcase text-orange me-2"></i> Add Job Opening
            </h4>
            <button type="button" onclick="closeOpeningModal('addOpeningModal')" style="background: transparent; border: none; color: #ffffff; font-size: 18px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('admin.careers.openings.store') }}" method="POST">
            @csrf
            <div style="padding: 24px; max-height: 75vh; overflow-y: auto;">
                <div class="form-group mb-16">
                    <label class="form-label" for="addTitle">
                        <span>Position Title</span>
                        <span class="required">*</span>
                    </label>
                    <input type="text" id="addTitle" name="title" class="form-control" placeholder="e.g., TGT Mathematics" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;" class="mb-16">
                    <div class="form-group m-0">
                        <label class="form-label" for="addDepartment">Department / Wing</label>
                        <input type="text" id="addDepartment" name="department" class="form-control" placeholder="e.g., Secondary Wing (Grades 6–10)">
                    </div>
                    <div class="form-group m-0">
                        <label class="form-label" for="addType">
                            <span>Employment Type</span>
                            <span class="required">*</span>
                        </label>
                        <select id="addType" name="employment_type" class="form-control" required>
                            <option value="Full-Time">Full-Time</option>
                            <option value="Part-Time">Part-Time</option>
                            <option value="Contract">Contract</option>
                            <option value="Visiting Faculty">Visiting Faculty</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-16">
                    <label class="form-label" for="addQualification">Qualification &amp; Experience</label>
                    <input type="text" id="addQualification" name="qualification" class="form-control" placeholder="e.g., B.Sc., B.Ed. (Min 2 yrs exp)">
                </div>

                <div class="form-group mb-16">
                    <label class="form-label" for="addDescription">Short Description</label>
                    <textarea id="addDescription" name="description" rows="3" class="form-control" placeholder="Key responsibilities or requirements..."></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 140px 1fr; gap: 16px; align-items: end;" class="mb-18">
                    <div class="form-group m-0">
                        <label class="form-label" for="addOrder">Display Order</label>
                        <input type="number" id="addOrder" name="sort_order" class="form-control" value="0" min="0">
                    </div>
                    <label class="d-flex align-items-center gap-8 fs-13 font-bold text-navy pb-8" style="cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" checked>
                        <span>Visible on public Careers page</span>
                    </label>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-12 pt-12 border-top">
                    <button type="button" class="btn-admin btn-secondary" onclick="closeOpeningModal('addOpeningModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary">
                        <i class="fa-solid fa-check"></i>
                        <span>Publish Opening</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Job Opening Modal -->
<div id="editOpeningModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div class="modal-box" style="background: #ffffff; width: 100%; max-width: 600px; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
        <div class="modal-head" style="background: #083B7A; color: #ffffff; padding: 18px 24px; display: flex; align-items: center; justify-content: space-between;">
            <h4 class="m-0 fs-16 font-extrabold text-white" id="editModalHeading">
                <i class="fa-solid fa-pen-to-square text-orange me-2"></i> Edit Job Opening
            </h4>
            <button type="button" onclick="closeOpeningModal('editOpeningModal')" style="background: transparent; border: none; color: #ffffff; font-size: 18px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="editOpeningForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div style="padding: 24px; max-height: 75vh; overflow-y: auto;">
                <div class="form-group mb-16">
                    <label class="form-label" for="editTitle">
                        <span>Position Title</span>
                        <span class="required">*</span>
                    </label>
                    <input type="text" id="editTitle" name="title" class="form-control" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;" class="mb-16">
                    <div class="form-group m-0">
                        <label class="form-label" for="editDepartment">Department / Wing</label>
                        <input type="text" id="editDepartment" name="department" class="form-control">
                    </div>
                    <div class="form-group m-0">
                        <label class="form-label" for="editType">
                            <span>Employment Type</span>
                            <span class="required">*</span>
                        </label>
                        <select id="editType" name="employment_type" class="form-control" required>
                            <option value="Full-Time">Full-Time</option>
                            <option value="Part-Time">Part-Time</option>
                            <option value="Contract">Contract</option>
                            <option value="Visiting Faculty">Visiting Faculty</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-16">
                    <label class="form-label" for="editQualification">Qualification &amp; Experience</label>
                    <input type="text" id="editQualification" name="qualification" class="form-control">
                </div>

                <div class="form-group mb-16">
                    <label class="form-label" for="editDescription">Short Description</label>
                    <textarea id="editDescription" name="description" rows="3" class="form-control"></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 140px 1fr; gap: 16px; align-items: end;" class="mb-18">
                    <div class="form-group m-0">
                        <label class="form-label" for="editOrder">Display Order</label>
                        <input type="number" id="editOrder" name="sort_order" class="form-control" min="0">
                    </div>
                    <label class="d-flex align-items-center gap-8 fs-13 font-bold text-navy pb-8" style="cursor: pointer;">
                        <input type="checkbox" id="editActive" name="is_active" value="1">
                        <span>Visible on public Careers page</span>
                    </label>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-12 pt-12 border-top">
                    <button type="button" class="btn-admin btn-secondary" onclick="closeOpeningModal('editOpeningModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-primary">
                        <i class="fa-solid fa-check"></i>
                        <span>Save Changes</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openAddOpeningModal() {
    document.getElementById('addOpeningModal').style.display = 'flex';
}

function openEditOpeningModal(opening) {
    const form = document.getElementById('editOpeningForm');
    form.action = "{{ url('admin/careers/openings') }}/" + opening.id;

    document.getElementById('editTitle').value = opening.title || '';
    document.getElementById('editDepartment').value = opening.department || '';
    document.getElementById('editType').value = opening.employment_type || 'Full-Time';
    document.getElementById('editQualification').value = opening.qualification || '';
    document.getElementById('editDescription').value = opening.description || '';
    document.getElementById('editOrder').value = opening.sort_order ?? 0;
    document.getElementById('editActive').checked = Boolean(opening.is_active);

    document.getElementById('editOpeningModal').style.display = 'flex';
}

function closeOpeningModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

['addOpeningModal', 'editOpeningModal'].forEach(function (modalId) {
    const el = document.getElementById(modalId);
    if (el) {
        el.addEventListener('click', function (e) {
            if (e.target === this) {
                closeOpeningModal(modalId);
            }
        });
    }
});
</script>
@endsection
