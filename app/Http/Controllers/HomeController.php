<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index()
    {
        $pageTitle = 'Home';

        // Grafik 1: Jumlah Karyawan per Posisi
        $positions = Position::withCount('employees')->get();

        // Grafik 2: Jumlah Karyawan per Kelompok Umur
        $ageGroups = [
            '20-29 Tahun' => Employee::whereBetween('age', [20, 29])->count(),
            '30-39 Tahun' => Employee::whereBetween('age', [30, 39])->count(),
            '40-50 Tahun' => Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => array_keys($ageGroups),
            'ageCounts' => array_values($ageGroups),
        ]);
    }

        public function chartData()
    {
        $positions = Position::withCount('employees')->get();

        return response()->json([
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
        ]);
    }
}
