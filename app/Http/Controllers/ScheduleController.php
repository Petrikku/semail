<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ScheduleController extends Controller
{
    // tampilkan tabel jadwal + search
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pending = Schedule::where('status', 'pending')
            ->when($search, function ($query, $search) {
                $query->where('nama', $search) // exact match
                      ->orWhere('email_tujuan', $search)
                      ->orWhere('judul', $search);
            })
            ->get();

        $sent = Schedule::where('status', 'sent')
            ->when($search, function ($query, $search) {
                $query->where('nama', $search) // exact match
                      ->orWhere('email_tujuan', $search)
                      ->orWhere('judul', $search);
            })
            ->get();

        return view('schedules.index', compact('pending', 'sent', 'search'));
    }

    // tampilkan form buat bikin jadwal
    public function create()
    {
        return view('schedules.create');
    }

    // simpan data schedule
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email_tujuan' => 'required|email',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_dikirim' => 'required|date',
        ]);

        Schedule::create([
            'nama' => $request->nama,
            'email_tujuan' => $request->email_tujuan,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal_dikirim' => $request->tanggal_dikirim,
            'status' => 'pending',
        ]);

        return redirect()->route('schedules.index')->with('success', 'Jadwal email berhasil dibuat');
    }

    // tampilkan form edit
    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        return view('schedules.edit', compact('schedule'));
    }

    // update schedule
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email_tujuan' => 'required|email',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal_dikirim' => 'required|date',
        ]);

        $schedule = Schedule::findOrFail($id);
        $schedule->update($request->only(['nama','email_tujuan','judul','isi','tanggal_dikirim']));

        return redirect()->route('schedules.index')->with('success', 'Jadwal email berhasil diperbarui');
    }

    // hapus schedule
    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal email berhasil dihapus');
    }

    // jalankan pengiriman email (manual trigger)
    public function sendEmails()
    {
        $now = now();
        $emails = Schedule::where('status', 'pending')
            ->where('tanggal_dikirim', '<=', $now)
            ->get();

        foreach ($emails as $email) {
            Mail::raw($email->isi, function ($message) use ($email) {
                $message->to($email->email_tujuan)
                        ->subject($email->judul);
            });

            $email->update(['status' => 'sent']);
        }

        return redirect()->route('schedules.index')->with('success', 'Email terjadwal sudah dikirim');
    }
}