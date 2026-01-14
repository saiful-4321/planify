<?php

namespace App\Modules\System\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\System\Services\SystemHealthService;

class SystemHealthController extends Controller
{
    private $service;

    public function __construct(SystemHealthService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $health = $this->service->getFullHealth();
        return view('System::pages.system_health.index', compact('health'));
    }
}
