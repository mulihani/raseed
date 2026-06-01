<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function __invoke()
    {
        return view('audit.index', ['logs' => AuditLog::with('user')->latest()->paginate(25)]);
    }
}
