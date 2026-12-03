<?php
//NOn-Parameterized Function
function gt(){
    echo "Samir";
}
gt();
echo "<br>";

function generateOTP(){
    return rand(1000,9999);
}
$otp = generateOTP();
echo $otp."<br>";
$otp1 = $otp*2 ;
echo $otp1."<br>";


//Parameterized Function
function add($a,$b){
    $sum = $a + $b;
    echo "sum=".$sum;
}
add(20, 10);
echo "<br>";

function St($name,$age){
    echo "Name: ".$name."<br>";
    echo "Age: ".$age."<br>";
}
st("Ram",22);
st("Sita",21);

//default Augument Function
function greet($name="Ram",$age=20){
    echo "Hello, ".$name."<br>";
    echo "Age: ".$age."<br>";
}
greet("Alice",25);
greet("Shyam",30);
greet();

//local scope
function localScope(){
    $localVar = "I am a local variable";
    echo $localVar."<br>";
}
localScope();
 
//global scope
$globalVar = 20;
function globalScope(){
    global $globalVar;
    echo "Global variable: ".$globalVar."<br>";
}
globalScope();

// pass by value
function passByValue($num){
     $num += 10;
    echo "After passing by value: ".$num."<br>";
} 

//pass by reference
function passByReference(&$num){
    $num += 10;
    echo "After passing by reference: ".$num."<br>";
}
$a=10;
passByValue($a);
echo "before passing: ".$a."<br>";

passByReference($a);
echo "before passing: ".$a."<br>";

