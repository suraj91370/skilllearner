<?php

namespace App\Http\Controllers;

use App\Models\Qualification;
use App\Services\PortalDataService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class QualificationController extends Controller
{
    /**
     * User / Student / Affiliate Portal: View Qualification Contests and Posters
     */
    public function index(Request $request): View
    {
        PortalDataService::ensureUserSession();

        $this->ensureSampleQualifications();

        $qualifications = Qualification::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->latest()
            ->get();

        $user = Auth::user();
        $userEarnings = $user ? (float) ($user->total_earning ?? 0) : 0;

        return view('portal.qualification', [
            'qualifications' => $qualifications,
            'userEarnings' => $userEarnings,
            'active' => 'qualification',
        ]);
    }

    /**
     * Download Qualification Poster
     */
    public function download(Qualification $qualification): BinaryFileResponse|RedirectResponse
    {
        $qualification->increment('download_count');

        if (! empty($qualification->poster)) {
            $fullPath = public_path($qualification->poster);
            if (file_exists($fullPath)) {
                $extension = pathinfo($fullPath, PATHINFO_EXTENSION);
                $downloadName = Str::slug($qualification->title).'-qualification-poster.'.$extension;

                return response()->download($fullPath, $downloadName);
            }
        }

        if (! empty($qualification->poster_url)) {
            return redirect()->away($qualification->poster_url);
        }

        return back()->with('error', 'Poster file not found on server.');
    }

    /**
     * Admin Panel: Manage Qualification Contests & Posters
     */
    public function adminIndex(Request $request): View
    {
        $this->ensureSampleQualifications();

        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = Qualification::query()->orderBy('sort_order', 'asc')->latest();

        if ($statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'hidden') {
            $query->where('is_active', false);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('badge', 'like', "%{$search}%")
                    ->orWhere('rewards', 'like', "%{$search}%")
                    ->orWhere('target_criteria', 'like', "%{$search}%");
            });
        }

        $qualifications = $query->paginate(15)->withQueryString();

        $counts = [
            'total' => Qualification::count(),
            'active' => Qualification::where('is_active', true)->count(),
            'hidden' => Qualification::where('is_active', false)->count(),
            'downloads' => (int) Qualification::sum('download_count'),
        ];

        return view('admin.qualifications', compact('qualifications', 'counts', 'statusFilter', 'search'));
    }

    /**
     * Store new qualification with poster upload
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:10240',
            'poster_url' => 'nullable|url|max:500',
            'badge' => 'nullable|string|max:100',
            'rewards' => 'nullable|string|max:500',
            'target_criteria' => 'nullable|string|max:255',
            'target_amount' => 'nullable|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $folder = 'uploads/qualifications/posters';
            $destPath = public_path($folder);
            if (! file_exists($destPath)) {
                mkdir($destPath, 0755, true);
            }
            $filename = 'qualification_poster_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($destPath, $filename);
            $posterPath = $folder.'/'.$filename;
        }

        Qualification::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'poster' => $posterPath,
            'poster_url' => $validated['poster_url'] ?? null,
            'badge' => ! empty($validated['badge']) ? trim($validated['badge']) : '🏖️ NATIONAL TOUR',
            'rewards' => $validated['rewards'] ?? null,
            'target_criteria' => $validated['target_criteria'] ?? null,
            'target_amount' => ! empty($validated['target_amount']) ? (float) $validated['target_amount'] : null,
            'starts_at' => $validated['starts_at'] ?? Carbon::now(),
            'ends_at' => $validated['ends_at'] ?? null,
            'description' => $validated['description'] ?? null,
            'sort_order' => isset($validated['sort_order']) ? (int) $validated['sort_order'] : (Qualification::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.qualifications')->with('success', 'Qualification contest & poster uploaded successfully! All users can now view it.');
    }

    /**
     * Update qualification
     */
    public function update(Request $request, Qualification $qualification): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:10240',
            'poster_url' => 'nullable|url|max:500',
            'badge' => 'nullable|string|max:100',
            'rewards' => 'nullable|string|max:500',
            'target_criteria' => 'nullable|string|max:255',
            'target_amount' => 'nullable|numeric|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $posterPath = $qualification->poster;
        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $folder = 'uploads/qualifications/posters';
            $destPath = public_path($folder);
            if (! file_exists($destPath)) {
                mkdir($destPath, 0755, true);
            }
            $filename = 'qualification_poster_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($destPath, $filename);

            // Clean up old file if local
            if (! empty($qualification->poster) && file_exists(public_path($qualification->poster))) {
                @unlink(public_path($qualification->poster));
            }

            $posterPath = $folder.'/'.$filename;
        }

        $qualification->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'poster' => $posterPath,
            'poster_url' => $validated['poster_url'] ?? $qualification->poster_url,
            'badge' => ! empty($validated['badge']) ? trim($validated['badge']) : $qualification->badge,
            'rewards' => $validated['rewards'] ?? null,
            'target_criteria' => $validated['target_criteria'] ?? null,
            'target_amount' => ! empty($validated['target_amount']) ? (float) $validated['target_amount'] : null,
            'starts_at' => $validated['starts_at'] ?? $qualification->starts_at,
            'ends_at' => $validated['ends_at'] ?? $qualification->ends_at,
            'description' => $validated['description'] ?? null,
            'sort_order' => isset($validated['sort_order']) ? (int) $validated['sort_order'] : $qualification->sort_order,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.qualifications')->with('success', 'Qualification details and poster updated successfully!');
    }

    /**
     * Toggle active/hidden
     */
    public function toggleStatus(Qualification $qualification): RedirectResponse
    {
        $qualification->update([
            'is_active' => ! $qualification->is_active,
        ]);

        $status = $qualification->is_active ? 'active and visible to all users' : 'hidden from users';

        return back()->with('success', "Qualification '{$qualification->title}' is now {$status}.");
    }

    /**
     * Delete qualification and remove its poster file
     */
    public function destroy(Qualification $qualification): RedirectResponse
    {
        $title = $qualification->title;

        if (! empty($qualification->poster) && file_exists(public_path($qualification->poster))) {
            @unlink(public_path($qualification->poster));
        }

        $qualification->delete();

        return redirect()->route('admin.qualifications')->with('success', "Qualification '{$title}' deleted successfully.");
    }

    /**
     * Seed initial sample qualification if table is empty
     */
    private function ensureSampleQualifications(): void
    {
        if (Qualification::count() > 0) {
            return;
        }

        $now = Carbon::now();

        Qualification::create([
            'title' => 'Goa National Tour Qualification 2026',
            'subtitle' => '3 Days / 2 Nights 5-Star Luxury Beach Resort Stay + Main Stage Trophy Recognition',
            'badge' => '🏖️ NATIONAL TOUR',
            'rewards' => 'All-Expense Paid 5-Star Hotel + Flight Tickets + Gala Dinner + Stage Trophy',
            'target_criteria' => 'Achieve ₹50,000 Direct Commission Earnings',
            'target_amount' => 50000.00,
            'poster_url' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1200&auto=format&fit=crop&q=80',
            'starts_at' => $now,
            'ends_at' => $now->copy()->addDays(35),
            'description' => 'Hit the milestone and secure your invitation to SkillLearner\'s National Affiliate Tour in Goa! Meet founders, top earners, mastermind with leaders and get felicitated with an official trophy.',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
