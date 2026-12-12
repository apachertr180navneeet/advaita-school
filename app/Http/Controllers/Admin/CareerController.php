<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use App\Models\CareerOpening;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CareerController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = CareerApplication::latest();

        if ($status && in_array($status, ['new', 'shortlisted', 'contacted', 'archived'], true)) {
            $query->where('status', $status);
        }

        $applications = $query->paginate(15)->withQueryString();
        $openings = CareerOpening::orderBy('sort_order')->latest()->get();

        $counts = [
            'all' => CareerApplication::count(),
            'new' => CareerApplication::where('status', 'new')->count(),
            'shortlisted' => CareerApplication::where('status', 'shortlisted')->count(),
            'contacted' => CareerApplication::where('status', 'contacted')->count(),
            'archived' => CareerApplication::where('status', 'archived')->count(),
            'openings_active' => $openings->where('is_active', true)->count(),
        ];

        return view('admin.careers.index', compact('applications', 'openings', 'counts'));
    }

    public function storeOpening(Request $request): RedirectResponse
    {
        $validated = $this->validateOpening($request);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        CareerOpening::create($validated);

        return redirect()->back()->with('success', 'Job opening added successfully.');
    }

    public function updateOpening(Request $request, CareerOpening $opening): RedirectResponse
    {
        $validated = $this->validateOpening($request);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        $opening->update($validated);

        return redirect()->back()->with('success', 'Job opening updated successfully.');
    }

    public function toggleOpening(CareerOpening $opening): RedirectResponse
    {
        $opening->update(['is_active' => ! $opening->is_active]);

        return redirect()->back()->with('success', 'Job opening visibility updated.');
    }

    public function destroyOpening(CareerOpening $opening): RedirectResponse
    {
        $opening->delete();

        return redirect()->back()->with('success', 'Job opening deleted.');
    }

    /**
     * Validate job opening payload.
     *
     * @return array<string, mixed>
     */
    protected function validateOpening(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'string', 'max:100'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }

    public function downloadResume(int $id): StreamedResponse|RedirectResponse
    {
        $application = CareerApplication::findOrFail($id);

        if (! Storage::disk('public')->exists($application->resume_path)) {
            return redirect()->back()->with('error', 'Resume file not found on disk.');
        }

        $extension = pathinfo($application->resume_path, PATHINFO_EXTENSION);
        $safeName = preg_replace('/[^A-Za-z0-9\-_]/', '_', $application->name).'_Resume.'.($extension ?: 'pdf');

        return Storage::disk('public')->download($application->resume_path, $safeName);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,shortlisted,contacted,archived'],
        ]);

        $application = CareerApplication::findOrFail($id);
        $application->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Application status updated.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $application = CareerApplication::findOrFail($id);

        if ($application->resume_path && Storage::disk('public')->exists($application->resume_path)) {
            Storage::disk('public')->delete($application->resume_path);
        }

        $application->delete();

        return redirect()->back()->with('success', 'Career application deleted.');
    }
}
