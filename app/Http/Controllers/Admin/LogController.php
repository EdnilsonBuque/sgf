<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $q = ActivityLog::with('user')->latest('created_at');
        if ($a = $request->get('action')) $q->where('action', 'like', "%$a%");
        if ($s = $request->get('subject_type')) $q->where('subject_type', $s);
        $logs = $q->paginate(30)->withQueryString();
        return view('admin.logs.index', compact('logs'));
    }

    public function show(ActivityLog $log)
    {
        $log->load('user');
        return view('admin.logs.show', compact('log'));
    }

    public function exportCsv(Request $request)
    {
        $q = ActivityLog::with('user');
        if ($a = $request->get('action')) $q->where('action', 'like', "%$a%");
        $logs = $q->latest('created_at')->limit(5000)->get();

        $csv = "Data,Usuario,Acao,Subject,Tipo,IP,Properties\n";
        foreach ($logs as $l) {
            $props = $l->properties ? json_encode($l->properties) : '';
            $csv .= sprintf("%s,%s,%s,%s,%s,%s,%s\n",
                $l->created_at?->format('d/m/Y H:i:s'),
                $l->user?->name ?? 'Sistema',
                $l->action,
                class_basename($l->subject_type) . '#' . $l->subject_id,
                $l->subject_type,
                $l->ip_address ?? '',
                '"' . str_replace('"', '""', $props) . '"'
            );
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="auditoria.csv"',
        ]);
    }
}
