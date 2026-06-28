<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\AuditService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'currency'     => 'nullable|string|max:10',
            'tax_rate'     => 'nullable|numeric|min:0|max:100',
            'inss_rate'    => 'nullable|numeric|min:0|max:100',
        ]);

        foreach ($data as $key => $value) {
            if ($value !== null) {
                Setting::setValue($key, $value, is_numeric($value) ? 'float' : 'string');
            }
        }

        AuditService::log('config:atualizada');

        return back()->with('success', 'Configuracoes atualizadas.');
    }
}
