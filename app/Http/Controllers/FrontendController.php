<?php
namespace App\Http\Controllers;
use App\Models\Service;
use App\Models\Article;
use App\Models\News;
use App\Models\Testimonial;
use App\Models\Setting;
use Illuminate\Http\Request;

class FrontendController extends Controller {
 private function settings(){ return Setting::pluck('value','key'); }
 public function home(){ return view('frontend.home',['services'=>Service::where('is_published',true)->latest()->take(6)->get(),'articles'=>Article::where('status','published')->latest('published_at')->take(3)->get(),'news'=>News::where('status','published')->latest('published_at')->take(3)->get(),'testimonials'=>Testimonial::where('is_published',true)->latest()->take(3)->get(),'settings'=>$this->settings()]); }
 public function search(Request $request){
  $request->validate(['q'=>'required|string|min:2|max:100']);
  $term=trim($request->query('q'));
  $like='%'.$term.'%';
  return view('frontend.search',[
   'term'=>$term,
   'services'=>Service::where('is_published',true)->where(function($query)use($like){$query->where('title','like',$like)->orWhere('category','like',$like)->orWhere('brand_model','like',$like)->orWhere('excerpt','like',$like);})->latest()->take(6)->get(),
   'articles'=>Article::where('status','published')->where(function($query)use($like){$query->where('title','like',$like)->orWhere('excerpt','like',$like);})->latest('published_at')->take(6)->get(),
   'news'=>News::where('status','published')->where(function($query)use($like){$query->where('title','like',$like)->orWhere('excerpt','like',$like);})->latest('published_at')->take(6)->get(),
   'settings'=>$this->settings(),
  ]);
 }
 public function services(){ return view('frontend.services',['services'=>Service::where('is_published',true)->latest()->paginate(9),'settings'=>$this->settings()]); }
 public function service($slug){ $service=Service::where('slug',$slug)->where('is_published',true)->firstOrFail(); $service->increment('views'); return view('frontend.service-detail',compact('service')+['settings'=>$this->settings()]); }
 public function articles(Request $request){ $q=Article::where('status','published'); if($request->filled('q')) $q->where('title','like','%'.$request->q.'%'); return view('frontend.posts',['title'=>'Artikel','items'=>$q->latest('published_at')->paginate(9),'settings'=>$this->settings()]); }
 public function article($slug){ $item=Article::where('slug',$slug)->where('status','published')->firstOrFail(); $item->increment('views'); $item->load('category'); $relatedQuery=Article::where('status','published')->where('id','!=',$item->id); if($item->category_id){$relatedQuery->where('category_id',$item->category_id);} $related=$relatedQuery->latest('published_at')->take(4)->get(); if($related->isEmpty()&&$item->category_id){$related=Article::where('status','published')->where('id','!=',$item->id)->latest('published_at')->take(4)->get();} return view('frontend.post-detail',compact('item','related')+['settings'=>$this->settings()]); }
 public function news(Request $request){ $q=News::where('status','published'); if($request->filled('q')) $q->where('title','like','%'.$request->q.'%'); return view('frontend.posts',['title'=>'Berita','items'=>$q->latest('published_at')->paginate(9),'settings'=>$this->settings()]); }
 public function newsDetail($slug){ $item=News::where('slug',$slug)->where('status','published')->firstOrFail(); $item->increment('views'); $item->load('category'); $relatedQuery=News::where('status','published')->where('id','!=',$item->id); if($item->category_id){$relatedQuery->where('category_id',$item->category_id);} $related=$relatedQuery->latest('published_at')->take(4)->get(); if($related->isEmpty()&&$item->category_id){$related=News::where('status','published')->where('id','!=',$item->id)->latest('published_at')->take(4)->get();} return view('frontend.post-detail',compact('item','related')+['settings'=>$this->settings()]); }
 public function contact(){ return view('frontend.contact',['settings'=>$this->settings()]); }
}
