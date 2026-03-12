<?php

// app/Http/Controllers/FoodDonationController.php

namespace App\Http\Controllers;

use App\Models\FoodDonation;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class FoodDonationController extends Controller
{
    /**
     * Display landing page with featured donations.
     */
    public function index(): View
    {
        $donations = FoodDonation::with('user')
            ->latest()
            ->take(6)
            ->get();
        
        $stats = [
            'total_portions' => FoodDonation::sum('quantity'),
            'total_donors' => FoodDonation::distinct('user_id')->count(),
            'total_distributed' => FoodDonation::where('status', 'Distributed')->count(),
        ];
        
        return view('index', compact('donations', 'stats'));
    }

    /**
     * Display dashboard with all donations.
     */
    public function dashboard(Request $request): View
    {
        $user = auth()->user();
        $query = FoodDonation::with('user');
        
        // Filter berdasarkan role
        if ($user->isDonator()) {
            // Donator hanya lihat donasi miliknya sendiri
            $query->where('user_id', $user->id);
        }
        // Admin bisa lihat semua donasi (tidak perlu filter)
        
        // Filter berdasarkan status jika ada
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('provider_name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }
        
        $donations = $query->latest()->paginate(10)->withQueryString();
        
        // Stats berdasarkan role
        if ($user->isDonator()) {
            $stats = [
                'total' => FoodDonation::where('user_id', $user->id)->count(),
                'available' => FoodDonation::where('user_id', $user->id)->where('status', 'Available')->count(),
                'in_transit' => FoodDonation::where('user_id', $user->id)->where('status', 'In Transit')->count(),
                'distributed' => FoodDonation::where('user_id', $user->id)->where('status', 'Distributed')->count(),
            ];
        } else {
            $stats = [
                'total' => FoodDonation::count(),
                'available' => FoodDonation::where('status', 'Available')->count(),
                'in_transit' => FoodDonation::where('status', 'In Transit')->count(),
                'distributed' => FoodDonation::where('status', 'Distributed')->count(),
            ];
        }
        
        return view('dashboard', compact('donations', 'stats'));
    }

    /**
     * Show the form for creating a new donation.
     */
    public function create(): View
    {
        return view('create');
    }

    /**
     * Store a newly created donation in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'provider_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:Available,In Transit,Distributed',
            'location' => 'required|string',
            'expiry_time' => 'required|date|after:now',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'notes' => 'nullable|string|max:1000',
        ], [
            'title.required' => 'Nama makanan wajib diisi.',
            'provider_name.required' => 'Nama provider wajib diisi.',
            'quantity.required' => 'Jumlah porsi wajib diisi.',
            'quantity.min' => 'Jumlah porsi minimal 1.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'location.required' => 'Alamat lengkap wajib diisi.',
            'expiry_time.required' => 'Batas waktu kadaluarsa wajib diisi.',
            'expiry_time.after' => 'Batas waktu harus lebih dari waktu sekarang.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus: jpeg, png, jpg, atau gif.',
            'image.max' => 'Ukuran gambar maksimal 5MB.',
        ]);

        // Handle upload image jika ada
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('donations', 'public');
            $validated['image_url'] = Storage::url($imagePath);
        }

        // Simpan ke database
        $validated['user_id'] = auth()->id();
        FoodDonation::create($validated);

        // Redirect dengan pesan sukses
        return redirect()->route('dashboard')
            ->with('success', 'Donasi makanan berhasil ditambahkan! Terima kasih telah berkontribusi.');
    }

    /**
     * Display the specified donation.
     */
    public function show(string $id): View
    {$donation = FoodDonation::with('user')->findOrFail($id);
        
        return view('show', compact('donation'));
    }

    /**
     * Show the form for editing the specified donation.
     */
    public function edit(string $id): View
    {
        $donation = FoodDonation::findOrFail($id);
        
        // Check if user is authorized to edit (admin can edit all, donator only their own)
        if (auth()->user()->isDonator() && $donation->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit donasi ini.');
        }
        
        return view('edit', compact('donation'));
    }

    /**
     * Update the specified donation in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $donation = FoodDonation::findOrFail($id);
        
        // Check if user is authorized to update (admin can update all, donator only their own)
        if (auth()->user()->isDonator() && $donation->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengupdate donasi ini.');
        }
        
        // Validasi input
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'provider_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|in:Available,In Transit,Distributed',
            'location' => 'required|string',
            'expiry_time' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'notes' => 'nullable|string|max:1000',
        ], [
            'title.required' => 'Nama makanan wajib diisi.',
            'provider_name.required' => 'Nama provider wajib diisi.',
            'quantity.required' => 'Jumlah porsi wajib diisi.',
            'quantity.min' => 'Jumlah porsi minimal 1.',
            'status.required' => 'Status wajib dipilih.',
            'location.required' => 'Alamat lengkap wajib diisi.',
            'expiry_time.required' => 'Batas waktu kadaluarsa wajib diisi.',
        ]);

        // Handle upload image baru jika ada
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($donation->image_url && Storage::disk('public')->exists($donation->image_url)) {
                Storage::disk('public')->delete($donation->image_url);
            }
            
            $imagePath = $request->file('image')->store('donations', 'public');
            $validated['image_url'] = Storage::url($imagePath);
        }

        // Update database
        $donation->update($validated);

        // Redirect dengan pesan sukses
        return redirect()->route('dashboard')
            ->with('success', 'Data donasi berhasil diperbarui.');
    }

    /**
     * Remove the specified donation from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $donation = FoodDonation::findOrFail($id);
        
        // Check if user is authorized to delete (admin can delete all, donator only their own)
        if (auth()->user()->isDonator() && $donation->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus donasi ini.');
        }
        
        // Delete image if exists
        if ($donation->image_url && Storage::disk('public')->exists($donation->image_url)) {
            Storage::disk('public')->delete($donation->image_url);
        }
        
        // Delete donation
        $donation->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('dashboard')
            ->with('success', 'Donasi berhasil dihapus.');
    }
}
