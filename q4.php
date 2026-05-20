<?php
$students=array("Present", "Absent", "Present", "Present", "Absent");
$totalPresent=0;
echo"<h2>Student Attendance</h2>";
for($i=0; $i<count($students); $i++){
    echo "Student".($i+1).": ".$students[$i]."<br>";
    if ($students[$i]=="Present"){
        $totalPresent++;
    }
}
    echo "<br>Total Present Students: ".$totalPresent;
    ?>