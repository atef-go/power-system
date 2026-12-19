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



<div class="box">

<h2>تعديل بيانات المحول</h2>
<form action="/transformers/{{ $t->id }}" method="POST">
    @csrf
    @method('PUT')

    <div class="field">
    <label>الموقع</label>
    <input type="text" name="location" value="{{ $t->location }}">
    </div>

     <div class="field">
    <label>مكان التركيب</label>
    <input type="text" name="installation_location" value="{{ $t->installation_location }}"><br>

    <label> نوع المحول</label>
    <input type="text" name="transformer_type" value="{{ $t->transformer_type }}"><br>

    <label> قدرة المحول</label>
    <input type="text" name="transformer_capacity_kva" value="{{ $t->transformer_capacity_kva }}"><br>

    <label> تاريخ التركيب</label>
    <input type="date" name="installation_date" value="{{ $t->installation_date }}"><br>

    <label>تاريخ دخول الخدمة</label>
    <input type="date" name="date_entered_into_service" value="{{ $t->date_entered_into_service }}"><br>

    <label>تاريخ الصيانة</label>
    <input type="date" name="maintenance_date" value="{{ $t->maintenance_date }}"><br>

    <label>تكلفة الصيانة</label>
    <input type="text" name="maintenance_cost" value="{{ $t->maintenance_cost }}"><br>

    <label>اخدت كام</label>
    <input type="number" step="0.01" name="amount_received"
     value="{{ old('amount_received',
      $transformer->amount_received ?? '') }}"
       style="width:100%; padding:8px; border-radius:8px;
        border:1px solid #ccc;">

    <button type="submit">حفظ التعديل</button>
</form>
<div>



