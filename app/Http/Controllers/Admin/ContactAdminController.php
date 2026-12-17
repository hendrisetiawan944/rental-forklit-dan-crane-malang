<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
class ContactAdminController extends Controller {
 public function index(){ return view('admin.contacts',['items'=>Contact::latest()->paginate(15)]); }
 public function update(Request $request,Contact $contact){ $request->validate(['status'=>'required|in:new,read,replied']); $contact->update(['status'=>$request->status]); return back()->with('success','Status pesan diperbarui.'); }
 public function destroy(Contact $contact){ $contact->delete(); return back()->with('success','Pesan dihapus.'); }
}
