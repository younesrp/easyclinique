<?php

namespace App\Http\Controllers;

use App\Services\StatisticsService;

class DashboardController extends Controller
{
    public function __construct(private StatisticsService $statisticsService) {}

    public function index()
    {
        $data = $this->statisticsService->getDashboardData();
        return view('dashboard', $data);
    }
}
