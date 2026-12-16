<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgendaController extends Controller
{
    // Halaman utama publik
    public function index()
    {
        $agendas = Agenda::latest()->get();

        return view('agendas.index', compact('agendas'));
    }

    // Halaman khusus admin untuk mengelola agenda
    public function manage()
    {
        $agendas = Agenda::latest()->get();

        return view('admin.manage', compact('agendas'));
    }

    // Form tambah agenda
    public function create()
    {
        return view('agendas.create');
    }

    // Menyimpan agenda baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'penyelenggara' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('agenda', 'public');
        }

        Agenda::create($validated);

        return redirect()->route('agendas.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    // Detail agenda
    public function show(Agenda $agenda)
    {
        return view('agendas.show', compact('agenda'));
    }

    // Form edit agenda
    public function edit(Agenda $agenda)
    {
        return view('agendas.edit', compact('agenda'));
    }

    // Memperbarui agenda
    public function update(Request $request, Agenda $agenda)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'penyelenggara' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            if ($agenda->gambar) {
                Storage::disk('public')->delete($agenda->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('agenda', 'public');
        }

        $agenda->update($validated);

        return redirect()->route('agendas.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

  // Menghapus agenda
    public function destroy(Agenda $agenda)
    {
        if ($agenda->gambar) {
            Storage::disk('public')->delete($agenda->gambar);
        }

        $agenda->delete();

        return redirect()->route('agendas.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }

    // Menampilkan laporan agenda untuk dicetak
    public function print()
    {
        $agendas = Agenda::orderBy('tanggal_kegiatan', 'asc')->get();

        return view('admin.print', compact('agendas'));
    }
}