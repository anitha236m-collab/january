<?php
//select salary from employee order by salary desc limit 1,1;

// $n = 10;

// $number1 = 0;
// $number2 = 1;

// for($i=0; $i<$n; $i++){
// 	echo $number1. ",";
// 	$number3 = $number1 + $number2;
// 	$number1 = $number2;
// 	$number2 = $number3;
// }

// $number = 12321;
// $sum = 0;
// while(floor($number)){
// 	$rem = $number % 10;
// 	$sum = $sum * 10 + $rem;
// 	$number = $number/10;
// }
// echo $sum; echo "</br>";


// echo "test";
// Var_dump(true and false);
// 	Var_dump(0123 ==123);
// 	Var_dump(‘0123’ == 123);
// 	Var_dump(‘0123’ === 123);

// $str = 'hhsbjhkierhn'; 
// $s_array = str_split($str, 1);
// $i = 0;
//  foreach($s_array as $value){
// 	if($value == 'h'){
// 		$i++;
// 	}

//  }
//  echo $i; 

// $str1 = 'hhsbjhkierhn'; 
// $str2 = 'n';
// if(strpos($str1,$str2)){
//   echo "1";
// }
// else{
// 	echo "0";
// }



	// $sum = 0;
	// for ($i = 1; $i <= 5; $i++) {
    // 	$sum += $i;
	// }
	// echo $sum;

	// for ($i; $i < 5; $i++) {
    // 	echo $i;
	// }


	// $quote = "This is a quote from shakespeare.";
	// echo "Shakespeare said, "$quote"";

	// $a = 10;
	// $b = 20;
	// $c = $a + $b;
	// $d = $a * $b;
	// $e = $d % $c;
	// echo $c;
	// echo $d;
	// echo $e;

	// $str1 = "One, ";
	// $str2 = "Two";
	// $str3 = $str1 . $str2;
	// echo $str3;

	// $str1 = "Hello, ";
	// $str2 = "world!";
	// $str3 = $str1 - $str2;
	// echo $str3;

	// $arr = array(5, 8, 3, 1);
	// sort($arr);
	// echo $arr[2];

	// $num = 5;
	// if $num > 0 {
    // 	echo "Positive";
	// }



	// function fibonacciSeries($n){
	// 	$num1 = 0;
	// 	$num2 = 1;
	  
	// 	  for ( $i = 0; $i < $n; $i++ ) {
	// 		echo $num1 . ", ";
	// 		$num3 = $num1 + $num2;
	// 		$num1 = $num2;
	// 		$num2 = $num3;
	// 	}

	// }
	
	// // Driver Code
	// $n = 10;
	// fibonacciSeries($n);



	// function palindrome($n){  
	// 	$number = $n;  
	// 	$sum = 0;  
	// 	while(floor($number)) { 
	// 	echo $number; echo "</br>";	 
	// 	$rem = $number % 10; 
	// 	echo $rem; echo "</br>";
	// 	$sum = $sum * 10 + $rem; 
	// 	echo $sum; echo "</br>"; 
	// 	$number = $number/10; 
	// 	echo $number; echo "</br>"; 
	// 	echo "-------------";echo "</br>";
	// 	}  
	// 	return $sum;  
	// 	}  
	// 	$input = 1235321;  
	// 	$num = palindrome($input);  
	// 	if($input==$num){  
	// 	//echo "$input is a Palindrome number";  
	// 	} else {  
	// 	//echo "$input is not a Palindrome";  
	// 	}


// 	$x = true or false;
// 	var_dump($x);

// 	$array = array(1, 2, 3, 4, 5);
// $array = array_map(function($value) {
//     return $value * 2;
// }, $array);
// print_r($array);

// echo implode(", ", $array);


// $array = [1, 2, 3, 4, 5];
// foreach ($array as &$value) {
//     $value *= 2;
// }
// //unset($value);
// print_r($array);
// $result = array_map(function($v) { return $v - 1; }, $array);
// echo implode(", ", $result);

// echo 'Hello'.'World';
// echo (true)?1:0 ;
// echo (int)(0.1 + 0.7) *10 ;


// // Declare an array with repeated elements 
// $arr = array(2, 3, 5, 3, 5, 9); 

// // // Get the length of an array 
// // $length = sizeof($arr); 

// // // Using Nested for Loop to get the 
// // // repeated elements 
// // for ($i = 0; $i < $length; $i++) { 
// //     for ($j = $i + 1; $j < $length; $j++) { 
// //         if ($arr[$i] == $arr[$j]) 
// //             echo $j++; 
// //     } 
// // }

// $counts = [];

// foreach ($arr as $value) {  
// 	echo $value;echo "</br>";
// 	print_r($counts);echo "</br>";
// 	if (isset($counts[$value])) { 
// 		echo "if";echo  $counts[$value];echo "</br>";
// 		$counts[$value]++;  
// 		echo "if2";echo  $counts[$value];echo "</br>";
// 	} else {  
// 		$counts[$value] = 1; 
// 		echo "else";echo $counts[$value] ;echo "</br>";
// 	}  
// } 

// //print_r($counts);


// $array = ['apple', 'banana', 'apple', 'orange', 'banana', 'banana']; 
 
// $counted = array_count_values($arr); 
 
//print_r($counted); 


$str = 'anitha';
$array_string = str_split($str);
$count =[];
foreach($array_string as $key =>$arr){
  if (isset($count[$arr])) { 
	$count[$arr]++;  
	echo $arr;	
    } else {  
        $count[$arr] = 1; 
    } 
  }
?>