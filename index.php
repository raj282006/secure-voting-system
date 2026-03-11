<?php

$conn = new mysqli("localhost","root","","voting_system");

if(isset($_POST['setwinner']))
{
$winner=$_POST['winner'];

$sql="UPDATE result SET winner='$winner' WHERE id=1";
$conn->query($sql);
}

$sql="SELECT winner FROM result WHERE id=1";
$res=$conn->query($sql);
$row=$res->fetch_assoc();
$currentWinner=$row['winner'];

?>

<!DOCTYPE html>
<html>
<head>
<title>Secure Fingerprint Voting System</title>

<style>

body{
font-family: Arial;
text-align:center;
color:white;
margin:0;
background: linear-gradient(-45deg,#1e3c72,#2a5298,#ff512f,#dd2476);
background-size:400% 400%;
animation:bgmove 12s infinite;
}

@keyframes bgmove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.menu{
background:rgba(0,0,0,0.6);
padding:10px;
}

.menu button{
background:#00c6ff;
border:none;
padding:10px 15px;
margin:5px;
font-size:15px;
border-radius:5px;
cursor:pointer;
}

.section{
display:none;
background:rgba(0,0,0,0.6);
margin:20px;
padding:20px;
border-radius:10px;
}

.candidateCard{
background:white;
color:black;
padding:15px;
border-radius:10px;
width:200px;
display:inline-block;
margin:10px;
}

</style>

<script>

function showPage(page)
{
let sections=document.querySelectorAll(".section");
sections.forEach(sec=>sec.style.display="none");
document.getElementById(page).style.display="block";
}

</script>

</head>

<body>

<h1>Secure Fingerprint Voting System</h1>

<div class="menu">

<button onclick="showPage('home')">Home</button>
<button onclick="showPage('candidates')">Candidates</button>
<button onclick="showPage('admin')">Admin</button>
<button onclick="showPage('result')">Result</button>

</div>

<!-- HOME -->

<div id="home" class="section" style="display:block">

<h2>Welcome</h2>
<p>This website demonstrates a Secure Fingerprint Voting System.</p>
<p>Voting is done using a fingerprint voting machine.</p>

</div>

<!-- CANDIDATES -->

<div id="candidates" class="section">

<h2>Candidates</h2>

<div class="candidateCard">
<h3>Candidate A</h3>
<p>Party AAA</p>
</div>

<div class="candidateCard">
<h3>Candidate B</h3>
<p>Party BBB</p>
</div>

<div class="candidateCard">
<h3>Candidate C</h3>
<p>Party CCC</p>
</div>

</div>

<!-- ADMIN -->

<div id="admin" class="section">

<h2>Admin Login</h2>

<form method="POST">

<input type="password" id="pass" placeholder="Password">

<br><br>

<h3>Set Winner</h3>

<input type="text" name="winner" placeholder="Enter Winner">

<button type="submit" name="setwinner">Update Winner</button>

</form>

</div>

<!-- RESULT -->

<div id="result" class="section">

<h2>Election Result</h2>

<h3><?php echo $currentWinner; ?></h3>

</div>

</body>
</html>