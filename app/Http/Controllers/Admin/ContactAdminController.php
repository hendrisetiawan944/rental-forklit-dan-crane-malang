<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
class ContactAdminController extends Controller {
 public function index(Request $request){
  $query=Contact::query();
  if($request->filled('q')){
   $term=trim($request->query('q'));
   $like='%'.$term.'%';
   $query->where(function($search)use($like){
    $search->where('name','like',$like)->orWhere('email','like',$like)->orWhere('phone','like',$like)->orWhere('subject','like',$like)->orWhere('message','like',$like);
   });
  }
  return view('admin.contacts',['items'=>$query->latest()->paginate(15)->withQueryString()]);
 }
 public function update(Request $request,Contact $contact){ $request->validate(['status'=>'required|in:new,read,replied']); $contact->update(['status'=>$request->status]); return back()->with('success','Status pesan diperbarui.'); }
 public function destroy(Contact $contact){ $contact->delete(); return back()->with('success','Pesan dihapus.'); }
}
