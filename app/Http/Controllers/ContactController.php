<?php
namespace App\Http\Controllers;
use App\Models\Contact;
use Illuminate\Http\Request;
class ContactController extends Controller {
 public function store(Request $request){
  $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email|max:190','phone'=>'nullable|string|max:40','subject'=>'nullable|string|max:190','message'=>'required|string|max:5000']);
  Contact::create($data);
  return back()->with('success','Terima kasih. Pesan Anda berhasil dikirim.');
 }
}
