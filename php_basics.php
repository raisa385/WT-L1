

<?php
    $marks = array("45","51","27","58","50");
    echo "Marks: ";
    foreach($marks as $mark){echo $mark, ",\r\n";}
    echo "<br>";

    //functions
    function sum($arr,$x){
        $sum = 0;
        for($i=0;$i<$x;$i++){
            $num=(int)$arr[$i];
            $sum+=$num;
        }
        return $sum;
    }
    function average($arr,$x){
        
        $avg=(float)sum($arr,$x)/$x;
        return $avg;
    }
    function minM($arr,$x){
        $minimum = 100;
        for($i=0;$i<$x;$i++){
           $num=(int)$arr[$i];
           if($num<$minimum){{$minimum = $num;}} 
        }
        return $minimum;
    }
    function maxM($arr,$x){
        $maximum = 0;
        for($i=0;$i<$x;$i++){
           $num=(int)$arr[$i];
           if($num>$maximum){{$maximum = $num;}} 
        }
        return $maximum;
    }
    function passed($arr,$x){
        $count=0;
        for($i=0;$i<$x;$i++){
           $num=(int)$arr[$i];
           if($num>=50){$count++;}
        }
        return $count;
    }
    function failed($arr,$x){
        $count=0;
        for($i=0;$i<$x;$i++){
           $num=(int)$arr[$i];
           if($num<50){$count++;}
        }
        return $count;
    }

    echo "Total marks: ",sum($marks,5), "<br>";
    echo "Average mark: ",average($marks,5), "<br>";
    echo "Highest mark: ",maxM($marks,5), "<br>";
    echo "Lowest mark: ",minM($marks,5), "<br>";
    echo "Total passed: ",passed($marks,5), "<br>";
    echo "Total failed: ",passed($marks,5);

    $student = (
        "NAME" =>  "Raisa",
        "ID" => "23-53251-3",
        "CGPA" =>"3.97"
    );

    echo "NAME: ",strtoupper($student["NAME"]);
?>