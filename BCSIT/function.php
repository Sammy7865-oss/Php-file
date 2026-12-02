<?php
// String function
$str = "Hello, World!";
$wordstr = "welcome to PHP Programming";

//1. strlen()
echo "Length: ". strlen("Hello")."<br>";

//2.str_word_count()
echo "Word Count: ". str_word_count($wordstr)."<br>";

// 3. strrev() - Reverse a string
echo "Reverse: ". strrev("Nepal")."<br>";

// 4. strpos() - Find the position of the first occurrence of a substring in a string
echo "Position of 'PHP': ". strpos($wordstr, "PHP")."<br>";

// 5. str_replace() - Replace text
echo str_replace("World","Student","Hello World")."<br>";

// strtolower() $ strtoupper()
echo strtolower("HELLO")."<br>";
echo strtoupper("hello")."<br>";


//7.  trim ()-REmove extra spaces from string
echo "Trimmed:".trim($str)."<br>";

//8. subtr() - Extract a substring from a string(start at index 0,length 7)
echo "Substring: ".substr($str,0,7)."<br>";

echo "<br>";

//Math Function
//1. abs() -Absolute (positive) value
echo "Absolute value of -25: ".abs(-25)."<br>";

//2. sqrt() - Square root
echo "Square root of 16: ".sqrt(49)."<br>";

//3.round() -round up to nearest integer
echo "Rounded value of 3.7: ".round(3.7)."<br>";

//4.pow() - Power (base, exponent)
echo "2 to the power of 4: ".pow(2,4)."<br>";

// 5.ceil() - Round up to nearest integer
echo "Ceil value of 3.2: ".ceil(3.2)."<br>";

//6.floor() - Round down to nearest integer
echo "Floor value of 4.9: ".floor(4.9)."<br>";

// 7.min() $ max() - Find the minimum and maximum values
echo "Minimum value: ".min(5.2,10,15,5.1)."<br>";
echo "Maximum value: ".max(5,10,15)."<br>";

//8.rand() - Generate a random number
echo "Random number between 1 and 100: ".rand(1,100)."<br>";

//Dste and Time Function
// 1.date_default_timezone_set() - Set the local timezone
date_default_timezone_set("Asia/Kathmandu");

//2. date() - Format a local date and time
echo "date(Y-m-d):".date("Y-m-d")."<br>";
echo "date(d/m/Y):".date("d/m/Y")."<br>";
echo"day of the week:".date("l")."<br>";
echo "Current time:".date("h:i:s A")."<br>";
echo "Current time:".date("H:i:s")."<br>";

//time() -current Unix timestamp
$currentTimestamp = time();
echo "Current Timestamp: ".$currentTimestamp."<br>";

//mktime() - Create a Unix timestamp for a specific date and time
$customDate = mktime(10, 30, 0, 1, 15, 2026); 
echo "custom DAte: ".date("Y-m-d H:i:s", $customDate)."<br>";

//5. strtotime() - convert text to timestamp
$tomorrow=strtotime("tomorrow");
echo "Tomorrow's date: ".date("Y-m-d H:i:s",$tomorrow)."<br>"; // Output the date for tomorrow

