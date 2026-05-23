<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = DB::table('appointments')
            ->join('users', 'appointments.user_id', '=', 'users.id')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->select(
                'appointments.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.phone as user_phone',
                'services.title as service_title',
                'services.price as service_price'
            );

        if ($status) {
            $query->where('appointments.status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', '%' . $search . '%')
                    ->orWhere('users.email', 'like', '%' . $search . '%')
                    ->orWhere('users.phone', 'like', '%' . $search . '%')
                    ->orWhere('services.title', 'like', '%' . $search . '%');
            });
        }

        $appointments = $query
            ->orderByDesc('appointments.appointment_date')
            ->orderByDesc('appointments.appointment_time')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'all' => DB::table('appointments')->count(),
            'pending' => DB::table('appointments')->where('status', 'pending')->count(),
            'confirmed' => DB::table('appointments')->where('status', 'confirmed')->count(),
            'completed' => DB::table('appointments')->where('status', 'completed')->count(),
            'cancelled' => DB::table('appointments')->where('status', 'cancelled')->count(),
        ];

        return view('admin.appointments.index', [
            'appointments' => $appointments,
            'stats' => $stats,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ], [
            'status.required' => 'Выберите статус записи.',
            'status.in' => 'Выбран некорректный статус.',
        ]);

        $appointment = DB::table('appointments')
            ->where('id', $id)
            ->first();

        if (!$appointment) {
            abort(404);
        }

        DB::table('appointments')
            ->where('id', $id)
            ->update([
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->back()
            ->with('success', 'Статус записи успешно обновлён.');
    }
}
