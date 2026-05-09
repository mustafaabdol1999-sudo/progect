<?php
$file="students.tex";
//حفظ البيانات
if($-SERVER["REQUEST-METH0D"]=="POST"){
    $data=$-post["name"].",".
    $-post["email"].",".
    $-post["id"].",".
    $-post["year"].",".    
    $-post["batch"]."/n";
file-put-contents($file,$data,
FILE-APPEND);
echo"<style='color:green;'>تم التسجيل بنجاح
</p>;}
//عرض البيانات
if(file-exists($file)){
$students=file($file);
echo"<h3>المسجلين الطلاب
</h3>";
echo"<table>"
echo"<tr>
<th>الاسم</th>
<th>البريد</th>
<th>الرقم</th>
<th>السنة</th>
<th>الدفعة</th>
</tr>
foreach($students as $student){$data=explode(",",trim($student));
echo"<tr>";
foreach($data as$item){
    echo"<td>$item</td>";}
    each"</th>";
    }
    <?
    
