<?php

namespace App\Http\Controllers;

use App\Models\Installation;
use App\Models\InstallationPhoto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class InstallationController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'installations' => Installation::count(),
            'photos' => InstallationPhoto::count(),
            'technicians' => User::where('role', 'technician')->count(),
        ];

        $recent = Installation::with('technician')
            ->latest()
            ->limit(30)
            ->get();

        $year = (int) now()->year;
        // Selalu pakai tanggal 1 agar Februari tidak “overflow” ke Maret (bug now()->setMonth saat hari 29–31)
        $chart = collect(range(1, 12))->map(function (int $month) use ($year) {
            $date = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $start = $date->copy()->startOfMonth()->toDateString();
            $end = $date->copy()->endOfMonth()->toDateString();

            return [
                'label' => $date->format('M'),
                'value' => Installation::whereBetween('installation_date', [$start, $end])->count(),
            ];
        })->values()->all();

        return view('dashboard', compact('stats', 'recent', 'chart'));
    }

    public function index()
    {
        return $this->searchIndex(request());
    }

    public function searchIndex(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $rows = Installation::query()
            ->with(['technician'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($x) use ($q) {
                    $x->where('customer_name', 'like', "%{$q}%")
                        ->orWhere('address', 'like', "%{$q}%")
                        ->orWhereHas('technician', function ($t) use ($q) {
                            $t->where('name', 'like', "%{$q}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('instalasi.index', [
            'rows' => $rows,
            'q' => $q,
        ]);
    }

    public function create()
    {
        $technicians = User::where('role', 'technician')->orderBy('name')->get();
        return view('instalasi.create', compact('technicians'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'installation_date' => ['required', 'date'],
            'technician_id' => ['required', 'integer', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $isTechnician = User::where('id', (int) $data['technician_id'])->where('role', 'technician')->exists();
        if (!$isTechnician) {
            return back()->withErrors(['technician_id' => 'Teknisi tidak valid.'])->withInput();
        }

        // Status & tipe jaringan tidak digunakan di UI.
        $data['status'] = 'Installed';
        $data['network_type'] = '-';

        $installation = Installation::create($data);

        return redirect()->route('upload', ['installation_id' => $installation->id]);
    }

    public function show(Installation $installation)
    {
        $installation->load(['technician', 'photos']);
        return view('instalasi.show', ['item' => $installation]);
    }

    public function edit(Installation $installation)
    {
        $installation->load('technician');
        $technicians = User::where('role', 'technician')->orderBy('name')->get();

        return view('instalasi.edit', [
            'item' => $installation,
            'technicians' => $technicians,
        ]);
    }

    public function update(Request $request, Installation $installation)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'installation_date' => ['required', 'date'],
            'technician_id' => ['required', 'integer', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $isTechnician = User::where('id', (int) $data['technician_id'])->where('role', 'technician')->exists();
        if (!$isTechnician) {
            return back()->withErrors(['technician_id' => 'Teknisi tidak valid.'])->withInput();
        }

        $installation->update($data);
        // Normalisasi kolom legacy agar tidak ada "Pending"/tipe jaringan yang terisi.
        $installation->status = 'Installed';
        $installation->network_type = '-';
        $installation->save();

        return redirect()->route('instalasi.show', $installation)->with('success', 'Data instalasi berhasil diperbarui.');
    }

    public function destroy(Installation $installation)
    {
        $installation->load('photos');

        foreach ($installation->photos as $p) {
            // hapus file fisik juga
            \Illuminate\Support\Facades\Storage::disk('public')->delete($p->path);
        }

        $installation->delete();

        return redirect()->route('instalasi.index')->with('success', 'Data instalasi berhasil dihapus.');
    }
}

