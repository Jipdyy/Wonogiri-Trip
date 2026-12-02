<?php

namespace App\Http\Controllers;

use App\Models\Vacation;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $reservations = Reservation::query()
                ->when($request->search, function ($query, $search) {
                    $query->where('code', 'like', "%{$search}%")
                          ->orWhere('name', 'like', "%{$search}%")
                          ->orWhere('status', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(5)
                ->WithQueryString();
        
        return view('reservations.index');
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
        $validated = $request->validate(
            [
                'code' => ['required', 'string', 'unique:reservations,code'],
                'vacation_id' => ['required', 'string', 'exists:vacations,id'],
                'name' => ['required', 'string'],
                'no_hp' => ['required', 'string', 'min:10'],
                'kunjungan' => ['required', 'date', 'after_or_equal:today'],
                'jumlah_peserta' => ['required', 'integer'],
                'status' => ['required', 'exists:reservations,status'],
                'note' => ['nullable'],
            ]
        );

        $vacation = Vacation::findOrFail($validated['vacation_id']);
        $jumlahPeserta = (int) $validated['jumlah_peserta'];

        if($vacation->status === 'Nonaktif') {
            return back()
                ->withInput()
                ->withErrors(['vacation_id' => "Tempat wisata { $vacation->name } sedang tidak tersedia!"]);
        }

        if($jumlahPeserta > $vacation->kuota){
            return back()
                ->withInput()
                ->withErrors(['jumlah_peserta' => "Tempat wisata { $vacation->name } maksimal { $vacation->kuota } orang per hari!"]);
        }

        $totalPrice = $vacation->price * $jumlahPeserta;

        Reservation::firstOrCreate([
            'code' => $validated['code'],
            'vacation_id' => $validated['vacation_id'],
            'name' => $validated['name'],
            'no_hp' => $validated['no_hp'],
            'kunjungan' => $validated['kunjungan'],
            'jumlah_peserta' => $jumlahPeserta,
            'total_bayar' => $totalPrice,
            'status' => $validated['status'],
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibuat!');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        $vacation = Vacation::find($reservation->vacation_id);
        if($vacation) {
            $vacation->update([
                'kuota' => $vacation->kuota + $reservation->jumlah_peserta,
            ]);
        }

        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dihapus.');
    }
}
