<?php

namespace App\Http\Controllers;

use App\Imports\TransformersImport;
use App\Models\Transformer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TransformerController extends Controller
{

    // ------------------ import -----------------
    public function import(Request $request) {
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv'
        
    ]);
    Excel::import(new TransformersImport, $request->file('file'));
    return redirect('/transformers')->with('success', 'تم الاستيراد بنجاح');
}
// --------------------  destroy ----------
    public function destroy($id) {
    Transformer::findOrFail($id)->delete();
    return redirect('/transformers')->with('success', 'تم الحذف بنجاح');
}
// -------------  edit --------------------------
    public function edit($id) {
    $t = Transformer::findOrFail($id);
    return view('transformers.edit', compact('t'));
}
// -------------------- update ---------------------
public function update(Request $request, $id) {    
    $t = Transformer::findOrFail($id);
    $t->update($request->all());
    return redirect('/transformers');
}
// ----------------- create -----------
    public function create() {
    return view('transformers.create');
    }
// -------------------- index ----------------------------
    public function index(Request $request)
{
    $query = Transformer::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('installation_location', 'LIKE', "%{$search}%")
          ->orWhere('transformer_type', 'LIKE', "%{$search}%");
        } 
    $transformers = $query->get();
    $costByLocation = Transformer::select('location', DB::raw('SUM(maintenance_cost) as total_cost'))
    ->whereNotNull('maintenance_cost')
    ->groupBy('location')
    ->pluck('total_cost', 'location');

return view('transformers.index', compact('transformers', 'costByLocation'));

    // return view('transformers.index', compact('transformers'));    
}
// ------------------ store ------------
    public function store(Request $request) {
        Transformer::create($request->all());
        return redirect('/transformers');
    }
// ------------- costChart -------------------------------

    public function costChart(Request $request)
{
    $locations = Transformer::whereNotNull('location')
        ->distinct()->orderBy('location')->pluck('location');
    $years = Transformer::whereNotNull('maintenance_date')
        ->selectRaw('YEAR(maintenance_date) as year')
        ->distinct()->orderBy('year', 'desc')->pluck('year');
    $selectedLocation = $request->location;
    $selectedYear = $request->year ?? now()->year;
$selectedMonth = $request->month;


$allCentrals = Transformer::whereNotNull('location')->distinct()->
orderBy('location')->pluck('location');



$centralList = Transformer::whereNotNull('maintenance_date')
  ->whereYear('maintenance_date', $selectedYear)
  ->when($selectedMonth, fn($q) => $q->whereMonth('maintenance_date',
   $selectedMonth))
  ->distinct()->orderBy('location')->pluck('location');
    // نجيب تكلفة كل شهر

  if ($selectedLocation) {
    // سنترال واحد -> حسب الشهر
    $labels = ['يناير','فبراير','مارس','ابريل','مايو','يونيو',
    'يوليو','اغسطس','سبتمبر','اكتوبر','نوفمبر','ديسمبر'];
  
    $monthly = Transformer::selectRaw('MONTH(maintenance_date) as k,
     SUM(maintenance_cost) as total_cost,
      SUM(amount_received) as total_received')
        ->whereNotNull('maintenance_date')
        ->whereYear('maintenance_date', $selectedYear)
        ->where('location', $selectedLocation)
        ->groupBy('k')->get()->keyBy('k');
    $costByMonth = []; $receivedByMonth = [];

    for ($m=1; $m<=12; $m++) {
        $costByMonth[] = $monthly[$m]->total_cost ?? 0;
        $receivedByMonth[] = $monthly[$m]->total_received ?? 0;
    }

if ($selectedMonth) {
    $centralList = Transformer::whereYear('maintenance_date',
     $selectedYear)
        ->whereMonth('maintenance_date', $selectedMonth)
        ->whereNotNull('location')
        ->distinct()->orderBy('location')->pluck('location');
}
    $data = null;
if ($selectedMonth) {
    $data = Transformer::selectRaw('COUNT(*) as count,
     SUM(maintenance_cost) as total_cost')
        ->whereYear('maintenance_date', $selectedYear)
        ->whereMonth('maintenance_date', $selectedMonth)->first();
}
    $xLabel = 'الشهر';
} else {
   $labels = ['يناير', 'فبراير', 'مارس', 'ابريل', 'مايو', 'يونيو',
    'يوليو', 'اغسطس', 'سبتمبر', 'اكتوبر', 'نوفمبر', 'ديسمبر'];
$monthly = Transformer::selectRaw('MONTH(maintenance_date) as k,
SUM(maintenance_cost) as total_cost,
SUM(amount_received) as total_received')
    ->whereNotNull('maintenance_date')
    ->whereYear('maintenance_date', $selectedYear)
    ->when($selectedMonth, function($q) use ($selectedMonth) {
        $q->whereMonth('maintenance_date', $selectedMonth);
    })
    ->groupBy('k')->get()->keyBy('k');
    
$costByMonth = []; $receivedByMonth = [];
for ($m = 1; $m <= 12; $m++) {
    $costByMonth[] = $monthly[$m]->total_cost ?? 0;
   $receivedByMonth[] = $monthly[$m]->total_received ?? 0;
}

$data = null;
if ($selectedMonth) {
    $data = Transformer::selectRaw('COUNT(*) as count,
     SUM(maintenance_cost) as total_cost')
        ->whereYear('maintenance_date', $selectedYear)
        ->whereMonth('maintenance_date', $selectedMonth)->first();
}
$xLabel = 'الشهر';    
}   
$xLabel = $labels;
return view('transformers.cost-chart',
    compact('centralList', 'costByMonth', 'locations', 'years',
    'selectedLocation',
    'selectedYear', 'receivedByMonth', 'xLabel', 'labels' ,
     'data' ,'selectedMonth'));
}
}
