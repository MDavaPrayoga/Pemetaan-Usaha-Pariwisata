<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;

class AdminPenggunaController extends Controller
{
    /**
     * Menampilkan daftar seluruh akun administrator dan pimpinan dinas.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Filter peran (admin atau pimpinan)
        if ($request->filled('role') && in_array($request->role, ['admin', 'pimpinan'])) {
            $query->where('role', $request->role);
        }

        // Pencarian kata kunci (nama lengkap, username, nip, atau jabatan)
        if ($request->filled('cari')) {
            $q = trim($request->input('cari'));
            $query->where(function (Builder $b) use ($q) {
                $b->where('nama_lengkap', 'like', "%{$q}%")
                  ->orWhere('username', 'like', "%{$q}%")
                  ->orWhere('nip', 'like', "%{$q}%")
                  ->orWhere('jabatan', 'like', "%{$q}%");
            });
        }

        // Pengurutan: utamakan peran admin, lalu berdasarkan nama
        $daftarPengguna = $query->orderBy('role', 'asc')
            ->orderBy('nama_lengkap', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Statistik kartu metrik
        $totalPengguna = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPimpinan = User::where('role', 'pimpinan')->count();

        return view('admin.pengguna.pengguna', compact(
            'daftarPengguna',
            'totalPengguna',
            'totalAdmin',
            'totalPimpinan'
        ));
    }

    /**
     * Menyimpan data akun pengguna internal baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => strtolower(trim((string) $request->username)),
        ]);

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nip' => 'nullable|string|max:30',
            'jabatan' => 'nullable|string|max:100',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'role' => ['required', Rule::in(['admin', 'pimpinan'])],
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama_lengkap.required' => 'Nama lengkap pengguna wajib diisi.',
            'nip.max' => 'NIP maksimal 30 karakter.',
            'jabatan.max' => 'Nama jabatan maksimal 100 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh memuat huruf, angka, tanda hubung (-), dan garis bawah (_).',
            'username.unique' => 'Username tersebut sudah terdaftar, silakan gunakan username lain.',
            'role.required' => 'Peran pengguna wajib ditentukan.',
            'role.in' => 'Peran pengguna harus Administrator atau Pimpinan.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'nama_lengkap' => trim($request->nama_lengkap),
            'nip' => $request->filled('nip') ? trim($request->nip) : null,
            'jabatan' => $request->filled('jabatan') ? trim($request->jabatan) : null,
            'username' => strtolower(trim($request->username)),
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.pengguna.index')
            ->with('success', "Akun pengguna baru atas nama '{$user->nama_lengkap}' ({$user->role}) berhasil dibuat.");
    }

    /**
     * Memperbarui informasi akun pengguna dan kata sandi (opsional).
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $request->merge([
            'username' => strtolower(trim((string) $request->username)),
        ]);

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nip' => 'nullable|string|max:30',
            'jabatan' => 'nullable|string|max:100',
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'role' => ['required', Rule::in(['admin', 'pimpinan'])],
            'password' => 'nullable|string|min:6',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nip.max' => 'NIP maksimal 30 karakter.',
            'jabatan.max' => 'Nama jabatan maksimal 100 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh memuat huruf, angka, tanda hubung (-), dan garis bawah (_).',
            'username.unique' => 'Username tersebut sudah digunakan oleh akun lain.',
            'role.required' => 'Peran pengguna wajib ditentukan.',
            'role.in' => 'Peran pengguna harus Administrator atau Pimpinan.',
            'password.min' => 'Kata sandi baru minimal 6 karakter jika ingin diganti.',
        ]);

        // Pengaman: Jika akun yang diedit adalah satu-satunya admin aktif, tidak boleh diturunkan perannya jadi pimpinan
        if ($user->isAdmin() && $request->role !== 'admin') {
            $jumlahAdminLain = User::where('role', 'admin')->where('id_user', '!=', $user->id_user)->count();
            if ($jumlahAdminLain < 1) {
                return redirect()->route('admin.pengguna.index')
                    ->with('error', 'Peran akun ini tidak dapat diubah menjadi Pimpinan karena sistem harus memiliki minimal 1 Administrator aktif.');
            }
        }

        $user->nama_lengkap = trim($request->nama_lengkap);
        $user->nip = $request->filled('nip') ? trim($request->nip) : null;
        $user->jabatan = $request->filled('jabatan') ? trim($request->jabatan) : null;
        $user->username = strtolower(trim($request->username));
        $roleBerubah = $user->role !== $request->role;
        $user->role = $request->role;

        // Pembaruan kata sandi hanya jika diisi oleh admin
        $sandiBerubah = $request->filled('password');
        if ($sandiBerubah) {
            $user->password = Hash::make($request->password);
        }

        // Rotasi remember_token jika sandi atau peran berubah agar cookie ingat-saya lama tidak berlaku lagi
        if ($sandiBerubah || $roleBerubah) {
            $user->setRememberToken(Str::random(60));
        }

        $user->save();

        return redirect()->route('admin.pengguna.index')
            ->with('success', "Data akun '{$user->nama_lengkap}' berhasil diperbarui.");
    }

    /**
     * Menghapus akun pengguna dari sistem dengan pengaman integritas.
     */
    public function destroy(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();

        // Pengaman 1: Dilarang menghapus akun sendiri yang sedang aktif login
        if ($currentUser && (int) $currentUser->id_user === (int) $user->id_user) {
            return redirect()->route('admin.pengguna.index')
                ->with('error', 'Tindakan ditolak: Anda tidak dapat menghapus akun Anda sendiri saat sedang aktif masuk.');
        }

        // Pengaman 2: Dilarang menghapus administrator jika hanya tersisa 1 di sistem
        if ($user->isAdmin()) {
            $totalAdmin = User::where('role', 'admin')->count();
            if ($totalAdmin <= 1) {
                return redirect()->route('admin.pengguna.index')
                    ->with('error', 'Tindakan ditolak: Akun Administrator tidak dapat dihapus karena sistem harus memiliki minimal satu Administrator aktif.');
            }
        }

        // Pengaman 3: Dilarang menghapus akun yang masih memiliki riwayat pengesahan klaster (ON DELETE RESTRICT)
        if ($user->konfigurasiKlaster()->exists()) {
            return redirect()->route('admin.pengguna.index')
                ->with('error', "Tindakan ditolak: Akun '{$user->nama_lengkap}' tercatat pernah mengesahkan konfigurasi sentra di basis data dan harus dipertahankan sebagai jejak audit.");
        }

        $nama = $user->nama_lengkap;

        try {
            $user->delete();
        } catch (QueryException $e) {
            return redirect()->route('admin.pengguna.index')
                ->with('error', "Tindakan ditolak: Akun '{$nama}' masih terhubung dengan data riwayat sistem lain.");
        }

        return redirect()->route('admin.pengguna.index')
            ->with('success', "Akun pengguna '{$nama}' berhasil dihapus dari sistem.");
    }
}

