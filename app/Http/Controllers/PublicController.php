<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use App\Models\Guide;
use App\Models\PlantStatus;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        return view('public.index');
    }

    public function tutorial()
    {
        $tutorials = Tutorial::all();
        return view('public.tutorial', compact('tutorials'));
    }

    public function guide()
    {
        $guides = Guide::all();
        return view('public.guide', compact('guides'));
    }

    public function plantStatus()
    {
        $plantStatuses = PlantStatus::all();
        $latestData = \App\Models\SensorData::latest()->first();
        return view('public.plant_status', compact('plantStatuses', 'latestData'));
    }
}
