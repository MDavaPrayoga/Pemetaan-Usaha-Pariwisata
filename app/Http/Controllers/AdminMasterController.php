<?php

namespace App\Http\Controllers;

use App\Models\Kbli;
use App\Models\Kecamatan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminMasterController extends Controller
{
    public function index(Request $request): View
    {
        $activeTab = $request->input('tab') === 'kecamatan' ? 'kecamatan' : 'kbli';

        $daftarKbli = Kbli::withCount('usahaPariwisata')
            ->orderBy('kode_kbli', 'asc')
            ->get();

        $daftarKecamatan = Kecamatan::withCount('usahaPariwisata')
            ->orderBy('nama_kecamatan', 'asc')
            ->get();

        return view('admin.master.master', compact(
            'activeTab',
            'daftarKbli',
            'daftarKecamatan'
        ));
    }

    public function storeKbli(Request $request): RedirectResponse
    {
        $request->merge([
            'kode_kbli' => trim((string) $request->input('kode_kbli')),
            'judul_kbli' => trim((string) $request->input('judul_kbli')),
        ]);

        $validated = $request->validate([
            'kode_kbli' => 'required|string|max:10|unique:kbli,kode_kbli',
            'judul_kbli' => 'required|string|max:150',
        ], [
            'kode_kbli.required' => 'Kode KBLI wajib diisi.',
            'kode_kbli.max' => 'Kode KBLI maksimal 10 karakter.',
            'kode_kbli.unique' => 'Kode KBLI tersebut sudah terdaftar.',
            'judul_kbli.required' => 'Nama kategori KBLI wajib diisi.',
            'judul_kbli.max' => 'Nama kategori KBLI maksimal 150 karakter.',
        ]);

        $kbli = Kbli::create([
            'kode_kbli' => $validated['kode_kbli'],
            'judul_kbli' => $validated['judul_kbli'],
        ]);

        return redirect()->route('admin.master.index', ['tab' => 'kbli'])
            ->with('success', "Kategori KBLI '{$kbli->kode_kbli} - {$kbli->judul_kbli}' berhasil ditambahkan.");
    }

    public function updateKbli(Request $request, int $id): RedirectResponse
    {
        $kbli = Kbli::findOrFail($id);

        $request->merge([
            'kode_kbli' => trim((string) $request->input('kode_kbli')),
            'judul_kbli' => trim((string) $request->input('judul_kbli')),
        ]);

        $validated = $request->validate([
            'kode_kbli' => [
                'required',
                'string',
                'max:10',
                Rule::unique('kbli', 'kode_kbli')->ignore($kbli->id_kbli, 'id_kbli'),
            ],
            'judul_kbli' => 'required|string|max:150',
        ], [
            'kode_kbli.required' => 'Kode KBLI wajib diisi.',
            'kode_kbli.max' => 'Kode KBLI maksimal 10 karakter.',
            'kode_kbli.unique' => 'Kode KBLI tersebut sudah digunakan oleh kategori lain.',
            'judul_kbli.required' => 'Nama kategori KBLI wajib diisi.',
            'judul_kbli.max' => 'Nama kategori KBLI maksimal 150 karakter.',
        ]);

        $kbli->update([
            'kode_kbli' => $validated['kode_kbli'],
            'judul_kbli' => $validated['judul_kbli'],
        ]);

        return redirect()->route('admin.master.index', ['tab' => 'kbli'])
            ->with('success', "Kategori KBLI '{$kbli->kode_kbli} - {$kbli->judul_kbli}' berhasil diperbarui.");
    }

    public function destroyKbli(int $id): RedirectResponse
    {
        $kbli = Kbli::withCount('usahaPariwisata')->findOrFail($id);
        $label = "{$kbli->kode_kbli} - {$kbli->judul_kbli}";

        if ($kbli->usaha_pariwisata_count > 0) {
            return redirect()->route('admin.master.index', ['tab' => 'kbli'])
                ->with('error', "Kategori KBLI '{$label}' tidak dapat dihapus karena masih digunakan oleh {$kbli->usaha_pariwisata_count} data usaha.");
        }

        try {
            $kbli->delete();
        } catch (QueryException) {
            return redirect()->route('admin.master.index', ['tab' => 'kbli'])
                ->with('error', "Kategori KBLI '{$label}' masih terhubung dengan data lain di sistem.");
        }

        return redirect()->route('admin.master.index', ['tab' => 'kbli'])
            ->with('success', "Kategori KBLI '{$label}' berhasil dihapus.");
    }

    public function storeKecamatan(Request $request): RedirectResponse
    {
        $request->merge([
            'nama_kecamatan' => trim((string) $request->input('nama_kecamatan')),
        ]);

        $validated = $request->validate([
            'nama_kecamatan' => 'required|string|max:100|unique:kecamatan,nama_kecamatan',
        ], [
            'nama_kecamatan.required' => 'Nama kecamatan wajib diisi.',
            'nama_kecamatan.max' => 'Nama kecamatan maksimal 100 karakter.',
            'nama_kecamatan.unique' => 'Nama kecamatan tersebut sudah terdaftar.',
        ]);

        $kecamatan = Kecamatan::create([
            'nama_kecamatan' => $validated['nama_kecamatan'],
        ]);

        return redirect()->route('admin.master.index', ['tab' => 'kecamatan'])
            ->with('success', "Kecamatan '{$kecamatan->nama_kecamatan}' berhasil ditambahkan.");
    }

    public function updateKecamatan(Request $request, int $id): RedirectResponse
    {
        $kecamatan = Kecamatan::findOrFail($id);

        $request->merge([
            'nama_kecamatan' => trim((string) $request->input('nama_kecamatan')),
        ]);

        $validated = $request->validate([
            'nama_kecamatan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kecamatan', 'nama_kecamatan')->ignore($kecamatan->id_kecamatan, 'id_kecamatan'),
            ],
        ], [
            'nama_kecamatan.required' => 'Nama kecamatan wajib diisi.',
            'nama_kecamatan.max' => 'Nama kecamatan maksimal 100 karakter.',
            'nama_kecamatan.unique' => 'Nama kecamatan tersebut sudah terdaftar.',
        ]);

        $kecamatan->update([
            'nama_kecamatan' => $validated['nama_kecamatan'],
        ]);

        return redirect()->route('admin.master.index', ['tab' => 'kecamatan'])
            ->with('success', "Nama kecamatan berhasil diperbarui menjadi '{$kecamatan->nama_kecamatan}'.");
    }

    public function destroyKecamatan(int $id): RedirectResponse
    {
        $kecamatan = Kecamatan::withCount('usahaPariwisata')->findOrFail($id);
        $nama = $kecamatan->nama_kecamatan;

        if ($kecamatan->usaha_pariwisata_count > 0) {
            return redirect()->route('admin.master.index', ['tab' => 'kecamatan'])
                ->with('error', "Kecamatan '{$nama}' tidak dapat dihapus karena masih digunakan oleh {$kecamatan->usaha_pariwisata_count} data usaha.");
        }

        try {
            $kecamatan->delete();
        } catch (QueryException) {
            return redirect()->route('admin.master.index', ['tab' => 'kecamatan'])
                ->with('error', "Kecamatan '{$nama}' masih terhubung dengan data lain di sistem.");
        }

        return redirect()->route('admin.master.index', ['tab' => 'kecamatan'])
            ->with('success', "Kecamatan '{$nama}' berhasil dihapus.");
    }
}
