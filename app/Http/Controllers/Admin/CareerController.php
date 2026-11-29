<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CareerController extends Controller
{
    public function index(): View
    {
        $applications = CareerApplication::latest()->paginate(15);

        return view('admin.careers.index', compact('applications'));
    }

    public function downloadResume(int $id): StreamedResponse|RedirectResponse
    {
        $application = CareerApplication::findOrFail($id);

        if (! Storage::disk('public')->exists($application->resume_path)) {
            return redirect()->back()->with('error', 'Resume file not found on disk.');
        }

        $extension = pathinfo($application->resume_path, PATHINFO_EXTENSION);
        $safeName = preg_replace('/[^A-Za-z0-9\-_]/', '_', $application->name) . '_Resume.' . ($extension ?: 'pdf');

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
