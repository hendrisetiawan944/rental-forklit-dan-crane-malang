<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Article;
use App\Models\News;
use App\Models\Contact;
use Carbon\Carbon;
class DashboardController extends Controller {
 public function index(){
  $today=Carbon::now('Asia/Jakarta')->startOfDay();
  $firstDay=$today->copy()->subDays(29);
  $periodContacts=Contact::whereBetween('created_at',[$firstDay->copy()->utc(),$today->copy()->endOfDay()->utc()])->get(['created_at']);
  $countsByDay=$periodContacts->groupBy(fn($contact)=>$contact->created_at->timezone('Asia/Jakarta')->format('Y-m-d'))->map->count();
  $dailyMessages=collect(range(29,0))->map(function($daysAgo)use($today,$countsByDay){
   $day=$today->copy()->subDays($daysAgo);
   return ['label'=>$day->format('d').' '.['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][$day->month-1],'count'=>$countsByDay->get($day->format('Y-m-d'),0)];
  });
  $chartMax=max(10,(int)(ceil($dailyMessages->max('count')/10)*10));
  $chartLeft=42;$chartRight=930;$chartTop=20;$chartBottom=210;$chartStep=($chartRight-$chartLeft)/max(1,$dailyMessages->count()-1);
  $dailyMessages=$dailyMessages->values()->map(function($point,$index)use($chartLeft,$chartStep,$chartBottom,$chartTop,$chartMax){
   $point['x']=$chartLeft+$index*$chartStep;
   $point['y']=$chartBottom-($point['count']/$chartMax)*($chartBottom-$chartTop);
   return $point;
  });
  $linePath='M '.$dailyMessages->first()['x'].' '.$dailyMessages->first()['y'];
  for($index=0;$index<$dailyMessages->count()-1;$index++){
   $previous=$dailyMessages->get(max(0,$index-1));
   $start=$dailyMessages->get($index);
   $end=$dailyMessages->get($index+1);
   $next=$dailyMessages->get(min($dailyMessages->count()-1,$index+2));
   $controlOneX=$start['x']+($end['x']-$previous['x'])/6;
   $controlOneY=$start['y']+($end['y']-$previous['y'])/6;
   $controlTwoX=$end['x']-($next['x']-$start['x'])/6;
   $controlTwoY=$end['y']-($next['y']-$start['y'])/6;
   $linePath.=' C '.$controlOneX.' '.$controlOneY.' '.$controlTwoX.' '.$controlTwoY.' '.$end['x'].' '.$end['y'];
  }
  $areaPath=$linePath.' L '.$chartRight.' '.$chartBottom.' L '.$chartLeft.' '.$chartBottom.' Z';

  return view('admin.dashboard',[
   'counts'=>['Armada & Layanan'=>Service::count(),'Artikel'=>Article::count(),'Berita'=>News::count(),'Pesanan masuk'=>Contact::count()],
   'unreadCount'=>Contact::where('status','new')->count(),
   'dailyMessages'=>$dailyMessages,
   'chartMax'=>$chartMax,
   'chartTotal'=>$dailyMessages->sum('count'),
   'chartLinePath'=>$linePath,
   'chartAreaPath'=>$areaPath,
   'popularServices'=>Service::where('is_published',true)->orderByDesc('views')->take(5)->get(['id','title','slug','views']),
   'contacts'=>Contact::latest()->take(6)->get(),
  ]);
 }
}

