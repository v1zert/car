<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $user = DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select(
                'users.*',
                'roles.name as role_name'
            )
            ->where('users.id', $userId)
            ->first();

        if (!$user) {
            abort(404);
        }

        $user->can_access_admin = in_array($user->role_name, ['admin', 'manager']);

        $stats = [
            'total' => DB::table('appointments')
                ->where('user_id', $userId)
                ->count(),

            'pending' => DB::table('appointments')
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->count(),

            'confirmed' => DB::table('appointments')
                ->where('user_id', $userId)
                ->where('status', 'confirmed')
                ->count(),

            'completed' => DB::table('appointments')
                ->where('user_id', $userId)
                ->where('status', 'completed')
                ->count(),
        ];

        $nearestAppointment = DB::table('appointments')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->select(
                'appointments.*',
                'services.title as service_title',
                'services.price as service_price'
            )
            ->where('appointments.user_id', $userId)
            ->whereIn('appointments.status', ['pending', 'confirmed'])
            ->where(function ($query) {
                $query->where('appointments.appointment_date', '>', now()->toDateString())
                    ->orWhere(function ($q) {
                        $q->where('appointments.appointment_date', now()->toDateString())
                            ->where('appointments.appointment_time', '>=', now()->format('H:i:s'));
                    });
            })
            ->orderBy('appointments.appointment_date')
            ->orderBy('appointments.appointment_time')
            ->first();

        $recentAppointments = DB::table('appointments')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->select(
                'appointments.*',
                'services.title as service_title',
                'services.price as service_price'
            )
            ->where('appointments.user_id', $userId)
            ->orderByDesc('appointments.appointment_date')
            ->orderByDesc('appointments.appointment_time')
            ->limit(5)
            ->get();

        return view('profile', [
            'user' => $user,
            'stats' => $stats,
            'nearestAppointment' => $nearestAppointment,
            'recentAppointments' => $recentAppointments,
        ]);
    }

    public function update(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],

            'phone' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Введите имя.',
            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'email.unique' => 'Пользователь с таким email уже существует.',
            'phone.max' => 'Телефон не должен быть длиннее 20 символов.',
        ]);

        DB::table('users')
            ->where('id', $userId)
            ->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('profile')
            ->with('success', 'Данные профиля успешно обновлены.');
    }

    public function history()
    {
        $appointments = DB::table('appointments')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->select(
                'appointments.*',
                'services.title as service_title',
                'services.price as service_price'
            )
            ->where('appointments.user_id', Auth::id())
            ->orderByDesc('appointments.appointment_date')
            ->orderByDesc('appointments.appointment_time')
            ->paginate(10);

        return view('appointments.history', [
            'appointments' => $appointments,
        ]);
    }

    public function cancelAppointment($id)
    {
        $appointment = DB::table('appointments')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) {
                $query->where('appointment_date', '>', now()->toDateString())
                    ->orWhere(function ($q) {
                        $q->where('appointment_date', now()->toDateString())
                            ->where('appointment_time', '>', now()->format('H:i:s'));
                    });
            })
            ->first();

        if (!$appointment) {
            return redirect()
                ->back()
                ->with('error', 'Эту запись нельзя отменить.');
        }

        DB::table('appointments')
            ->where('id', $appointment->id)
            ->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Запись успешно отменена.');
    }
}
