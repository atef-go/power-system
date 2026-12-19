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
    <h2>إضافة محول جديد</h2>
    <form method="POST" action="/transformers">
        @csrf

        <div class="field">
            <label>مكان التركيب</label>
            <select name="installation_location" required>
                <option value="">اختر مكان التركيب</option>
                <option value="داخل مبنى">داخل مبنى</option>
                <option value="داخل حاوية">داخل حاوية</option>
                <option value="خارجي">خارجي</option>
            </select>
        </div>

        <div class="field">
            <label>نوع المحول</label>
            <select name="transformer_type" required>
                <option value="">اختر النوع</option>
                <option value="جاف">جاف</option>
                <option value="زيت">زيت</option>
            </select>
        </div>

        <div class="field">
            <label>قدرة المحول KVA</label>
            <input type="text" name="transformer_capacity_kva" placeholder="مثال: 500">
        </div>

        <!--  -->

        <div class="field">
            <label>تاريخ التركيب</label>
            <input type="date" name="installation_date">
        </div>

        <!--  -->
        <div class="field">
            <label>تاريخ دخول الخدمة</label>
            <input type="date" name="date_entered_into_service">
        </div>
        <!--  -->

        <div class="field">
            <label>تاريخ الصيانة</label>
            <input type="date" name="maintenance_date">
        </div>

        <!--  -->

        <div class="field">
            <label>تكلفة الصيانة</label>
            <input type="text" name="maintenance_cost" placeholder="مثال: 1000">
        </div>

        <button type="submit">حفظ</button>
    </form>
    
   
</div>