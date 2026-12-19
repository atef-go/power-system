@php
$monthNames = [1=>'يناير',2=>'فبراير',3=>'مارس',4=>'ابريل'
,5=>'مايو',6=>'يونيو',7=>'يوليو',8=>'اغسطس'
,9=>'سبتمبر',10=>'اكتوبر',11=>'نوفمبر'
,12=>'ديسمبر'];
@endphp
<form method="GET" 
    action="/transformers/cost-chart" 
    style="text-align:center; margin:20px;">
        <select name="location" style="padding:8px 12px; border-radius:8px;">
            <option value="">-- كل السنترالات --</option>
            @foreach($locations as $loc)
                <option value="{{ $loc }}" {{ $selectedLocation == $loc ?
                'selected' : '' }}>{{ $loc }}</option>
            @endforeach
        </select>

        <select name="year" style="padding:8px 12px; border-radius:8px;">
            @foreach($years as $y)
                <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>
                    {{ $y }}</option>
            @endforeach
        </select>

        <button type="submit" 
        style="background:#2563eb; color:white;
        padding:8px 16px; border-radius:8px; border:none;">عرض</button>
</form>

<h2 style="text-align:center;">تكلفة الصيانة لكل سنترال</h2>

<div style="max-width:900px; margin:20px auto; background:white;
 padding:20px; border-radius:10px;">

    <canvas id="costChart"></canvas>
 <div style="display:flex; gap:15px; margin-top:15px; flex-wrap:wrap;">
  
  <div style="flex:1; border:1px solid #ddd;
   padding:15px; text-align:center;">

  <div>السنترالات التي تم عمل صيانة لها</div>

<div style="border: 1px solid #ddd; flex: 1;
 min-width: 250px; padding: 15px; border-radius: 8px;
  text-align: right;">

  @foreach($centralList as $name)
    <div>{{ $name }}</div>
  @endforeach
</div>
</div>
<div style="flex:1; border:1px solid #ddd; padding:15px; text-align:center;">
  <div>اختر الشهر</div>
 
  <form method="GET">
  <input type="hidden" name="year" value="{{ request('year') }}">
  <input type="hidden" name="location" value="{{ request('location') }}">
  <select name="month" onchange="this.form.submit()" style="width:100%; padding:8px;">
    <option value="">كل الشهور</option>
    <option value="1" {{ request('month')=='1' ? 'selected' : '' }}>يناير</option>
    <option value="2" {{ request('month')=='2' ? 'selected' : '' }}>فبراير</option>
    <option value="3" {{ request('month')=='3' ? 'selected' : '' }}>مارس</option>
    <option value="4" {{ request('month')=='4' ? 'selected' : '' }}>ابريل</option>
    <option value="5" {{ request('month')=='5' ? 'selected' : '' }}>مايو</option>
    <option value="6" {{ request('month')=='6' ? 'selected' : '' }}>يونيو</option>
    <option value="7" {{ request('month')=='7' ? 'selected' : '' }}>يوليو</option>
    <option value="8" {{ request('month')=='8' ? 'selected' : '' }}>اغسطس</option>
    <option value="9" {{ request('month')=='9' ? 'selected' : '' }}>سبتمبر</option>
    <option value="10" {{ request('month')=='10' ? 'selected' : '' }}>اكتوبر</option>
    <option value="11" {{ request('month')=='11' ? 'selected' : '' }}>نوفمبر</option>
    <option value="12" {{ request('month')=='12' ? 'selected' : '' }}>ديسمبر</option>
  </select>
</form>
</div>
</div>
<div style="text-align: center; margin-top: 20px;">
    <a href="/transformers">رجوع للمحولات</a></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('costChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['يناير','فبراير','مارس','ابريل','مايو','يونيو','يوليو',
        'اغسطس','سبتمبر','اكتوبر','نوفمبر','ديسمبر'],
        datasets: [{
    label: 'اخدت',
    data: @json(array_values($receivedByMonth)),
    backgroundColor: '#22c55e',
}, {
    label: 'صرفت',
    data: @json(array_values($costByMonth)),
    backgroundColor: '#ef4444',
}]
    },
    options: {
        scales: {
            y: { beginAtZero: true, title: { display: true, text: 'التكلفة' } },
            x: { title: { display: true, text: 'الشهر' } }
        }
    }
});
datasets: [{
    label: 'اخدت',
    data: @json(array_values($receivedByMonth)),
    backgroundColor: '#22c55e',
}, {
    label: 'صرفت',
    data: @json(array_values($costByMonth)),
    backgroundColor: '#ef4444',
}]

</script>