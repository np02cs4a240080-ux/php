<?php
$task = isset($_GET['task']) ? $_GET['task'] : '';

function headerText($title){
    echo "<h2>$title</h2>";
    echo "<a href='index.html'>⬅ Back to Menu</a><hr>";
}

switch($task){

// ===============================
// 1) Basic Output
// ===============================
case 1:
    headerText("1) Basic Output");

    echo "Your Name: Student<br>";
    echo "Today's Date: " . date("Y-m-d") . "<br>";

    $h = date("H");
    if($h < 12) echo "Morning";
    elseif($h < 18) echo "Afternoon";
    else echo "Evening";

    break;


// ===============================
// 2) Temperature
// ===============================
case 2:
    headerText("2) Temperature Decision");

    echo '
    <form method="post">
        Temperature: <input type="number" name="temp">
        <button>Check</button>
    </form>
    ';

    if(isset($_POST['temp'])){
        $t = $_POST['temp'];
        if($t < 15) echo "Cold";
        elseif($t <= 30) echo "Warm";
        else echo "Hot";
    }

    break;

// 3) Multiplication
// ===============================
case 3:
    headerText("3) Multiplication Table");

    echo '
    <form method="post">
        Number: <input type="number" name="num">
        <button>Generate</button>
    </form>
    ';

    if(isset($_POST['num'])){
        $n=$_POST['num'];
        for($i=1;$i<=10;$i++)
            echo "$n x $i = ".($n*$i)."<br>";
    }

    break;

// 4) Reverse String

case 4:
    headerText("4) Reverse a String");

    echo '
    <form method="post">
        Word: <input name="word">
        <button>Reverse</button>
    </form>
    ';

    if(isset($_POST['word'])){
        $s=$_POST['word'];
        $rev="";
        for($i=strlen($s)-1;$i>=0;$i--)
            $rev .= $s[$i];

        echo "Reversed: " . $rev;
    }

    break;

// 5) Count Vowels

case 5:
    headerText("5) Count Vowels");

    echo '
    <form method="post">
        Sentence: <input name="txt">
        <button>Count</button>
    </form>
    ';

    if(isset($_POST['txt'])){
        $s=strtolower($_POST['txt']);
        $v=0;
        $arr=['a','e','i','o','u'];

        for($i=0;$i<strlen($s);$i++)
            if(in_array($s[$i],$arr)) $v++;

        echo "Total vowels: $v";
    }

    break;

// 6) User Info Preview

case 6:
    headerText("6) User Info Preview");

    echo '
    <form method="post">
        Name: <input name="name"><br>
        Age: <input name="age"><br>
        Language: <input name="lang"><br>
        <button>Show</button>
    </form>
    ';

    if(isset($_POST['name'])){
        if(empty($_POST['name']) || empty($_POST['age']) || empty($_POST['lang']))
            echo "All fields required!";
        else {
            echo "<b>Preview:</b><br>";
            echo $_POST['name']."<br>";
            echo $_POST['age']."<br>";
            echo $_POST['lang']."<br>";
        }
    }

    break;

// 7) Required Fields

case 7:
    headerText("7) Required Fields Validation");

    echo '
    <form method="post">
        Full Name: <input name="fn"><br>
        Email: <input name="em"><br>
        <button>Submit</button>
    </form>
    ';

    if(isset($_POST['fn'])){
        if(empty($_POST['fn']) || empty($_POST['em']))
            echo "<span style='color:red'>All fields required!</span>";
        else
            echo "<span style='color:green'>All Good!</span>";
    }

    break;

// 8) Manual Email Check

case 8:
    headerText("8) Email Format Check");

    echo '
    <form method="post">
        Email: <input name="email">
        <button>Check</button>
    </form>
    ';

    if(isset($_POST['email'])){
        $e=$_POST['email'];
        if(strpos($e,"@")===false || strpos($e,".")===false || strpos($e,"@")==0)
            echo "Incorrect email format";
        else
            echo "Valid email";
    }

    break;

// 9) Password Rules

case 9:
    headerText("9) Password Validation");

    echo '
    <form method="post">
        Password: <input name="pass">
        <button>Validate</button>
    </form>
    ';

    if(isset($_POST['pass'])){
        $p=$_POST['pass'];
        $err=[];

        if(strlen($p) < 8) $err[]="Minimum 8 characters";
        if(!preg_match("/[0-9]/",$p)) $err[]="Must contain number";
        if(!preg_match("/\W/",$p)) $err[]="Must contain special char";

        if($err) foreach($err as $e) echo $e . "<br>";
        else echo "Password Valid!";
    }

    break;

// 10) Calculator

case 10:
    headerText("10) Simple Calculator");

    echo '
    <form method="post">
        A: <input name="a"><br>
        B: <input name="b"><br>
        Operation (add/subtract/multiply/divide): <input name="op"><br>
        <button>Calculate</button>
    </form>
    ';

    if(isset($_POST['a'])){
        $a=$_POST['a']; $b=$_POST['b']; $o=$_POST['op'];

        switch($o){
            case "add": echo $a+$b; break;
            case "subtract": echo $a-$b; break;
            case "multiply": echo $a*$b; break;
            case "divide": echo $a/$b; break;
            default: echo "Invalid operation";
        }
    }

    break;

// 11) Email Finder

case 11:
    headerText("11) Email Finder");

    echo '
    <form method="post">
        Enter Email: <input name="newEmail">
        <button>Check</button>
    </form>
    ';

    if(isset($_POST['newEmail'])){
        $users = [
            ["email"=>"ram@gmail.com"],
            ["email"=>"sita@gmail.com"],
            ["email"=>"hari@gmail.com"]
        ];

        $new = $_POST['newEmail'];
        $found = false;

        foreach($users as $u){
            if($u['email'] == $new){
                $found = true;
                break;
            }
        }

        echo $found ? "Email Exists" : "Email Available";
    }

    break;

// 12) Read JSON File

case 12:
    headerText("12) Read JSON File");

    if(file_exists("products.json")){
        $j = file_get_contents("products.json");
        $arr = json_decode($j, true);

        foreach($arr as $p){
            echo $p['name']." - ".$p['price']."<br>";
        }
    } else {
        echo "products.json not found!";
    }

    break;

// 13) Registration Preview

case 13:
    headerText("13) Registration Preview");

    echo '
    <form method="post">
        Name: <input name="rn"><br>
        Email: <input name="re"><br>
        Password: <input name="rp"><br>
        Confirm Password: <input name="rc"><br>
        <button>Submit</button>
    </form>
    ';

    if(isset($_POST['rn'])){
        $n=$_POST['rn']; $e=$_POST['re']; $p=$_POST['rp']; $c=$_POST['rc'];

        if(empty($n)||empty($e)||empty($p)||empty($c))
            echo "All fields required!";
        elseif($p != $c)
            echo "Password mismatch!";
        else {
            $strength = strlen($p)>=8 ? "Strong" : "Weak";
            echo "Name: $n<br>Email: $e<br>Password Strength: $strength";
        }
    }

    break;

// 14) Convert Array to JSON

case 14:
    headerText("14) Convert Array to JSON");

    $data = [
        "username"=>"student123",
        "role"=>"learner",
        "active"=>true
    ];

    echo json_encode($data);
    break;

// 15) OTP

case 15:
    headerText("15) Random 6-digit OTP");
    echo rand(100000,999999);
    break;

// 16) Login

case 16:
    headerText("16) Simple Login");

    echo '
    <form method="post">
        Username: <input name="lu"><br>
        Password: <input name="lp"><br>
        <button>Login</button>
    </form>
    ';

    if(isset($_POST['lu'])){
        if($_POST['lu']=="admin" && $_POST['lp']=="1234@admin")
            echo "Welcome Admin!";
        else
            echo "Invalid Credentials!";
    }

    break;

default:
    echo "<h2>Select a Task from Menu</h2>";
}

?>
