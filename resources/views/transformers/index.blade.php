<style>
    .box {
         max-width: 500px;
         margin: 20px auto;
         direction: rtl;
         font-family: Arial;
    }
   
    .field { 
        margin-bottom: 15px;
    }
  
    .field label {
         display: block;
         margin-bottom: 5px;
         font-weight: bold;
    }
   
    .field input, .field select {
         display: block;
         width: 100%;
         padding: 10px;
         box-sizing: border-box;
    }
  

    button {
        width: 100%;
        padding: 12px; 
        background: #1e3a5f;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 16px;
    }
   
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
        direction: rtl;
    }

    table th, table td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }

    table th {
         background: #1e3a5f;
         color: white;
    }
</style>

<a href="/dashboard"
    style="display: inline-block;
    margin: 15px;
    padding: 10px 20px;
    background: #eee;
    color: #1e3a5f; 
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;">⬅ dashboard-رجوع للوحة التحكم</a>

<!-- -------------------------  -------------- -->
 
    <div style="display: flex;
     align-items: center;
      gap: 15px;">

    <h2 style="margin:0;"> Information Transformers</h2>
    <span style="background: #f0170f;
     color: #fff;
     padding: 5px 15px;
     border-radius: 20px;
     font-size: 18px;
     font-weight: bold;">
        إلاجمالي : {{ count($transformers) }}
    </span>
</div>
<!--  -->
<form method="GET" action="/transformers" style="display:flex; gap:10px; margin-bottom:15px; align-items:center;">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث بمكان التركيب أو نوع المحول..." style="flex:1; padding:8px; border:1px solid #ccc; border-radius:5px;">
    <button style="padding:8px 20px; background:#0d6efd; color:white; border:none; border-radius:5px; white-space:nowrap;">بحث</button>
    <a href="/transformers" style="padding:8px 20px; background:#6c757d; color:white; border-radius:5px; text-decoration:none; white-space:nowrap;">الكل</a>


    
</form>
<!--  -------------------------- export  --------->
 
   <a href="{{ route('transformers.export') }}"
    class="btn btn-success">تصدير Excel</a>
   <button type="submit" class="btn btn-success">
    تصدير  Update Excel
   </button>
 <!-- </a> -->
 
   <hr>
 <!--  ------------------------ Import ------------------->
 <form action="{{ route('transformers.import') }}" 
 method="POST" enctype="multipart/form-data" 
 style="display:inline-flex; gap:5px; align-items:center;">
 @csrf
   <input type="file" name="file" required accept=".xlsx,.xls,.csv" style="font-size:13px;">
   <button type="submit" class="btn btn-success">استيراد Import Excel</button>

</form>
<!-- ----------- -->

<a href="{{ route('transformers.cost-chart') }}"
 class="btn btn-primary" style="background:#2563eb; color:white;
  padding:10px 18px; border-radius:8px; text-decoration:none;">
    📊 رسم بيانى لتكلفة الصيانة للكل
</a>
<!--  ----------------- tabel------------>
    <table>
        <tr>
            <th>الموقع</th>
            <th>مكان التركيب</th>
            <th>نوع المحول</th>
            <th>القدرة</th>
            <th>تاريخ التركيب</th>         
            <th>تاريخ دخول الخدمة</th>
            <th>تاريخ الصيانة</th>
            <th>تكلفة الصيانة</th>
            <th>اخدت كام</th>
            <th>الباقي</th>
            <th>الإجراءات</th>            
        </tr>
        @foreach($transformers as $t)
        <tr>
            <td>{{ $t->location }}</td>
            <td>{{ $t->installation_location }}</td>
            <td>{{ $t->transformer_type }}</td>
            <td>{{ $t->transformer_capacity_kva }}</td>
            <td>{{ $t->installation_date }}</td>
            <td>{{ $t->date_entered_into_service }}</td>
            <td>{{ $t->maintenance_date }}</td>
            <td>{{ $t->maintenance_cost }}</td>
            <td>{{ $t->amount_received }}</td>
            <td>{{ ($t->amount_received ?? 0) - ($t->maintenance_cost ?? 0) }}</td>
            <td>
            <a href="/transformers/{{ $t->id }}/edit">تعديل</a>
            <form action="/transformers/{{ $t->id }}" method="POST" 
            style="display:inline" onsubmit="return confirm('متأكد تحذف؟')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">حذف</button>
            </form>
            </td>             
        </tr>
        @endforeach
    </table>
    
</div>