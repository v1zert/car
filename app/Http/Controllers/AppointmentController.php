<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function create()
    {
        $services = DB::table('services')
            ->where('is_active', 1)
            ->orderBy('title')
            ->get();
        $selectedServiceSlug = request()->query('service');
        $selectedServiceId = null;
        if ($selectedServiceSlug) {
            $service = DB::table('services')->where('slug', $selectedServiceSlug)->first();
            if ($service) {
                $selectedServiceId = $service->id;
            }
        }

        return view('appointments.create', compact('services', 'selectedServiceId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);

        $existing = DB::table('appointments')
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existing) {
            return back()->withErrors(['appointment_time' => 'Это время уже занято. Выберите другое.'])->withInput();
        }

        DB::table('appointments')->insert([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status' => 'pending',
            'notes' => $request->notes,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('appointments.history')->with('success', 'Запись успешно создана. Ожидайте подтверждения.');
    }

    public function history()
    {
        $appointments = DB::table('appointments')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->select('appointments.*', 'services.title as service_title', 'services.price')
            ->where('appointments.user_id', Auth::id())
            ->orderByDesc('appointments.appointment_date')
            ->orderByDesc('appointments.appointment_time')
            ->paginate(10);

        $statuses = [
            'pending' => 'Ожидает подтверждения',
            'confirmed' => 'Подтверждена',
            'completed' => 'Выполнена',
            'cancelled' => 'Отменена',
        ];

        return view('appointments.history', compact('appointments', 'statuses'));
    }

    public function cancel($id)
    {
        $appointment = DB::table('appointments')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$appointment) {
            abort(404);
        }

        if (in_array($appointment->status, ['pending', 'confirmed'])) {
            DB::table('appointments')
                ->where('id', $id)
                ->update(['status' => 'cancelled', 'updated_at' => now()]);
        }

        return redirect()->route('appointments.history')->with('success', 'Запись отменена.');
    }
}