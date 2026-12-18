<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
class SettingController extends Controller {
 public function edit(){ return view('admin.settings',['settings'=>Setting::pluck('value','key')]); }
 public function update(Request $request){ $data=$request->validate(['company_name'=>'required|string|max:190','whatsapp'=>'nullable|string|max:40','phone'=>'nullable|string|max:40','email'=>'nullable|email|max:190','address'=>'nullable|string|max:500','maps_embed'=>'nullable|string|max:2000','google_maps_api_key'=>'nullable|string|max:255']); foreach($data as $key=>$value) { if($key==='google_maps_api_key' && blank($value)) continue; Setting::updateOrCreate(['key'=>$key],['value'=>$value]); } return back()->with('success','Pengaturan disimpan.'); }
}
