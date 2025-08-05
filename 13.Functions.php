<?php
//Defining A Function (Function name (par1,par n){Code;}   call a function By It's Name)

//Single responsiblilty function
function sum_two_nums ($num_1,$num_2){ //input
    if ($num_1 <0 || $num_2 <0){
        return 'Bad Input';
    }
  return $num_1 +  $num_2;
}
//usage
$sum = sum_two_nums(10,15);
if( $sum == 0){
    echo "Bad Input";
}else{
echo $sum ."\n";
}

//Use it With Arrays([])
function sumNums ($numbers):int{
    $the_result = array_sum($numbers);
    return $the_result;
}
$result = sumNums([10,15,20]);
echo $result;
//The End OF The Lesson
//Thanks To God
//Mohamed Abdel Baqi
//Abdel Baqi Code Art
?>