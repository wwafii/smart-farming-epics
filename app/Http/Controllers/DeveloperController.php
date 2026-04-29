<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DeveloperController extends Controller
{
    public function logs()
    {
        $logPath = storage_path('logs/laravel.log');
        $logs = "";
        if (File::exists($logPath)) {
            $logs = File::get($logPath);
            // Just get the last 100 lines for performance
            $lines = explode("\n", $logs);
            $logs = implode("\n", array_slice($lines, -100));
        }
        
        return view('developer.logs', compact('logs'));
    }
}
