<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePegawaiRequest;
use App\Http\Requests\UpdatePegawaiRequest;
use App\Models\Pegawai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class PegawaiController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $jabatan = $request->string('jabatan')->trim()->toString();

        $pegawai = Pegawai::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->when($jabatan !== '', fn ($query) => $query->where('jabatan', $jabatan))
            ->orderBy('nama')
            ->paginate(5)
            ->withQueryString();

        return view('pegawai.index', [
            'pegawai' => $pegawai,
            'totalPegawai' => Pegawai::count(),
            'jumlahPerDepartemen' => Pegawai::query()
                ->select('departemen')
                ->selectRaw('COUNT(*) AS jumlah')
                ->groupBy('departemen')
                ->orderBy('departemen')
                ->get(),
            'daftarJabatan' => Pegawai::query()
                ->select('jabatan')
                ->distinct()
                ->orderBy('jabatan')
                ->pluck('jabatan'),
            'search' => $search,
            'jabatan' => $jabatan,
        ]);
    }

    public function create(): View
    {
        return view('pegawai.create', ['pegawai' => new Pegawai]);
    }

    public function store(StorePegawaiRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pegawai', 'public');

            if ($fotoPath === false) {
                throw new RuntimeException('Foto pegawai gagal disimpan.');
            }

            $data['foto'] = $fotoPath;
        }

        Pegawai::create($data);

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function show(Pegawai $pegawai): View
    {
        return view('pegawai.show', compact('pegawai'));
    }

    public function edit(Pegawai $pegawai): View
    {
        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(UpdatePegawaiRequest $request, Pegawai $pegawai): RedirectResponse
    {
        $data = $request->validated();
        $fotoLama = $pegawai->foto;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pegawai', 'public');

            if ($fotoPath === false) {
                throw new RuntimeException('Foto pegawai gagal disimpan.');
            }

            $data['foto'] = $fotoPath;
        }

        $pegawai->update($data);

        if (isset($data['foto']) && $fotoLama !== null) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Pegawai $pegawai): RedirectResponse
    {
        $foto = $pegawai->foto;
        $pegawai->delete();

        if ($foto !== null) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}
