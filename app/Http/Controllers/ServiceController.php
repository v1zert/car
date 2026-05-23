<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $services = DB::table('services')
            ->where('is_active', 1)
            ->orderBy('price')
            ->orderBy('title')
            ->paginate(9);

        return view('services.index', compact('services'));
    }

    public function show($slug)
    {
        $service = DB::table('services')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        if (!$service) {
            abort(404, 'Услуга не найдена');
        }

        $similarServices = DB::table('services')
            ->where('is_active', 1)
            ->where('id', '!=', $service->id)
            ->orderBy('price')
            ->limit(3)
            ->get();

        return view('services.show', compact('service', 'similarServices'));
    }
}