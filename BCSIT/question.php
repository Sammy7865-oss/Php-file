<?php
// create an array of 10 numbers and calculate their sum
$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$sum = 0;
foreach ($numbers as $number) {
    $sum += $number;
}
echo "The sum of the array is: ".$sum."<br>";

// largest and smallest number
$number =[2,4,6,5,3,6];
$largest = $number[0];
$smallest = $number[0];
foreach ($number as $num) {
    if($num>$largest)
    {
        $largest = $num;
    }
    else if($num<$smallest)
    {
        $smallest = $num;
    }
}
echo "The largest number is: ".$largest."<br>";
echo "The smallest number is: ".$smallest."<br>";


// associative array
$total = 0;
$marks = array(
    
    "Maths" => 90,
    "Science" => 85,
    "Social" => 95,
    "English" => 80,
    "Nepali" => 88,
);
foreach ($marks as $Subject => $mark) {
 echo $Subject.": ".$mark."<br>";
 $total += $mark;
 $average = $total / count($marks);
 
};
echo "Total Marks: ".$total."<br>";
 echo "Average Marks: ".$average."<br>";


 // employees and thier salary
$employees = array(
    "John" => 50000,
    "Alice" => 60000,
    "Bob" => 25000,
    "Eve" => 30000,
);
foreach ($employees as $employee => $salary) {
    if ($salary > 30000) {
        echo $employee . " has a salary greater than 30000.<br>";
    }
}


// number to count even and odd numbers
$numbers = [1, 8, 3, 4, 3, 6, 11, 8, 9, 10,13];
$evenCount = 0;
$oddCount = 0;
foreach ($numbers as $number) {
    if ($number % 2 == 0) {
        $evenCount++;
    } else {
        $oddCount++;
    }
}
echo "Even numbers: ".$evenCount."<br>";
echo "Odd numbers: ".$oddCount."<br>";

//multidimentional array of product containing product name, price, and quantity .calculate thier total cost of ech product
$products = array(
    array("name" => "Soap ", "price" => 10, "quantity" => 2),
    array("name" => "Paste", "price" => 15, "quantity" => 3),
    array("name" => "Brush", "price" => 20, "quantity" => 1),
);

foreach ($products as $product) {
    $totalCost = $product["price"] * $product["quantity"];
    echo $product["name"].": ".$totalCost."<br>";
}


// fuction to find largest and smallest number in an array

function number($a,$b){
    if($a>$b){
        echo "Largest number is a: ".$a."<br>";
    }
    else{
        echo "Largest number is b: ".$b."<br>";
    }

}
number(10,20);
