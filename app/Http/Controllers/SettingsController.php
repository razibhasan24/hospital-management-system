<?php
namespace App\Http\Controllers;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::paginate(20);
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate(['key'=>'required|string','value'=>'nullable|string','group_name'=>'nullable|string']);
        SystemSetting::updateOrCreate(['key'=>$data['key']], ['value'=>$data['value'] ?? '', 'group_name'=>$data['group_name'] ?? 'general']);
        return back()->with('success', 'Setting saved.');
    }
}
