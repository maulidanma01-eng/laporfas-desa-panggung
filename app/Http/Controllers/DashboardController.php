<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function warga(Request $request): View
    {
        return $this->renderStub($request, 'Dashboard Warga');
    }

    public function rt(Request $request): View
    {
        return $this->renderStub($request, 'Dashboard Ketua RT');
    }

    public function kadus(Request $request): View
    {
        return $this->renderStub($request, 'Dashboard Kepala Dusun');
    }

    public function kades(Request $request): View
    {
        return $this->renderStub($request, 'Dashboard Kepala Desa');
    }

    public function admin(Request $request): View
    {
        return $this->renderStub($request, 'Dashboard Admin');
    }

    private function renderStub(Request $request, string $title): View
    {
        return view('dashboard.stub', [
            'title' => $title,
            'user' => $request->user(),
        ]);
    }
}
