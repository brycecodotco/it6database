<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index()
    {
        $logs = AuditLog::with('product')->orderBy('ChangeDate', 'desc')->get();
        
        return view('audit.index', compact('logs'));
    }
}