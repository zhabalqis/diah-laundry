<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $r)
    {
        $q = trim((string) $r->query('q', ''));

        $pelanggans = Pelanggan::withCount('orders')
            ->withSum(['orders as belanja' => fn ($o) => $o->where('status', 'Sukses')], 'total')
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $query->where(fn ($w) => $w->where('nama', 'like', $like)->orWhere('telepon', 'like', $like));
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan', ['pelanggans' => $pelanggans, 'q' => $q]);
    }

    public function store(Request $r)
    {
        $this->siapkan($r);
        $d = $r->validate([
            'nama' => $this->aturanNama(),
            'telepon' => ['required', 'regex:' . Pelanggan::ATURAN_TELEPON, 'unique:pelanggans,telepon'],
            'alamat' => 'nullable|string|max:150',
        ], $this->pesan());

        Pelanggan::create($d);
        return back()->with('ok', 'Pelanggan baru berhasil ditambahkan.');
    }

    public function update(Request $r, Pelanggan $pelanggan)
    {
        $this->siapkan($r);
        $d = $r->validate([
            'nama' => $this->aturanNama(),
            'telepon' => ['required', 'regex:' . Pelanggan::ATURAN_TELEPON, Rule::unique('pelanggans', 'telepon')->ignore($pelanggan->id)],
            'alamat' => 'nullable|string|max:150',
        ], $this->pesan());

        $pelanggan->update($d);
        // nama di order lama ikut diperbarui supaya laporan dan penilaian pelanggan terbaik tetap konsisten
        Order::where('pelanggan_id', $pelanggan->id)->update(['pelanggan' => $d['nama']]);
        return back()->with('ok', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->orders()->exists()) {
            return back()->withErrors(['pelanggan' => 'Pelanggan ini sudah punya order, jadi datanya tidak bisa dihapus.']);
        }
        $pelanggan->delete();
        return back()->with('ok', 'Data pelanggan berhasil dihapus.');
    }

    private function siapkan(Request $r): void
    {
        $r->merge([
            'nama' => Pelanggan::rapikanNama($r->input('nama')),
            'telepon' => Pelanggan::normalisasiTelepon($r->input('telepon')),
            'alamat' => trim(preg_replace('/\s+/u', ' ', (string) $r->input('alamat'))),
        ]);
    }

    private function aturanNama(): array
    {
        return ['required', 'string', 'min:2', 'max:60', 'regex:/^(?=(?:.*\pL){2})[\pL .\'\-]+$/u'];
    }

    private function pesan(): array
    {
        return [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'nama.min' => 'Nama pelanggan minimal 2 karakter.',
            'nama.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda petik, dan tanda hubung.',
            'telepon.required' => 'Nomor HP wajib diisi.',
            'telepon.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'telepon.unique' => 'Nomor HP ini sudah dipakai pelanggan lain.',
            'alamat.max' => 'Alamat maksimal 150 karakter.',
        ];
    }
}
