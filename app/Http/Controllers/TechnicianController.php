<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TechnicianController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $rows = User::query()
            ->where('role', 'technician')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($x) use ($q) {
                    $x->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('teknisi.index', [
            'rows' => $rows,
            'q' => $q,
        ]);
    }

    public function create()
    {
        return view('teknisi.form', [
            'mode' => 'create',
            'item' => new User(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            // demo app: teknisi dibuat tanpa input password
            'password' => bcrypt('teknisi123'),
            'role' => 'technician',
        ]);

        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil ditambahkan.');
    }

    public function edit(User $technician)
    {
        abort_unless($technician->role === 'technician', 404);

        return view('teknisi.form', [
            'mode' => 'edit',
            'item' => $technician,
        ]);
    }

    public function update(Request $request, User $technician)
    {
        abort_unless($technician->role === 'technician', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($technician->id),
            ],
        ]);

        $technician->name = $data['name'];
        $technician->email = $data['email'];
        $technician->role = 'technician';
        $technician->save();

        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil diperbarui.');
    }

    public function destroy(User $technician)
    {
        abort_unless($technician->role === 'technician', 404);

        if ($technician->installationsAsTechnician()->exists()) {
            return back()->withErrors(['delete' => 'Teknisi tidak bisa dihapus karena sudah dipakai di data instalasi.']);
        }

        $technician->delete();

        return redirect()->route('teknisi.index')->with('success', 'Teknisi berhasil dihapus.');
    }
}

