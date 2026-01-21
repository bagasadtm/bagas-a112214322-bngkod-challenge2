<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeTicket;
use Illuminate\Http\Request;

class TipeTicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipeTickets = TipeTicket::all();
        return view('admin.tipe-ticket.index', compact('tipeTickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $payload = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tikets,nama',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        if (!isset($payload['nama'])) {
            return redirect()->route('admin.ticket-types.index')->with('error', 'Nama tipe tiket wajib diisi');
        }

        TipeTicket::create([
            'nama' => $payload['nama'],
            'deskripsi' => $payload['deskripsi'] ?? null,
            'status' => $payload['status'],
        ]);

        return redirect()->route('admin.ticket-types.index')->with('success', 'Tipe tiket berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $payload = $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_tikets,nama,' . $id,
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        if (!isset($payload['nama'])) {
            return redirect()->route('admin.ticket-types.index')->with('error', 'Nama tipe tiket wajib diisi');
        }

        $tipeTicket = TipeTicket::findOrFail($id);
        $tipeTicket->nama = $payload['nama'];
        $tipeTicket->deskripsi = $payload['deskripsi'] ?? null;
        $tipeTicket->status = $payload['status'];
        $tipeTicket->save();

        return redirect()->route('admin.ticket-types.index')->with('success', 'Tipe tiket berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        TipeTicket::destroy($id);
        return redirect()->route('admin.ticket-types.index')->with('success', 'Tipe tiket berhasil dihapus');
    }
}
