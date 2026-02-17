<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;

class LogController extends Controller
{
    public function index()
    {
        $logs = LogAktivitas::with('user')
            ->latest()
            ->get();

        return view('admin.log.index', compact('logs'));
    }
}