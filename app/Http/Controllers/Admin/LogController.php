<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WebhookLog;

class LogController extends Controller
{
    public function webhookLogs()
    {
        $logs = WebhookLog::orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.logs.webhook', compact('logs'));
    }
    
    public function clearWebhookLogs()
    {
        WebhookLog::truncate();
        
        return redirect()->route('admin.webhook-logs')->with('success', 'Webhook logs cleared successfully.');
    }
}
