<?php
// pregledovati zapis bolnika sme samo prijavljen zdravnik s pristopom 3 (enako kot iskanje)
require_once __DIR__ . '/../skupne/zascita.php';
if (!imaPristop(3)) {
	http_response_code(403);
	exit('<h2>Za pregled zapisov morate biti prijavljeni (pristop 3).</h2>');
}
require_once 'sabloni/zahlavi.php';
require_once '../skupne/database.php';
$conn = new Database();
//var_dump($_GET);
$id = $_GET["id"];
//echo '<p>sprejeto: '.$id.'</p>';
$nameTable = "bolnikTbl";
$stolpci = array('*');
$podminka = array("pregledId"=>$id);
$prebrano = $conn->vyber($nameTable, $stolpci, $podminka);
//var_dump($prebrano[0]);
// tu treba odstraniti pregledId
unset($prebrano[0]['pregledId']);
$iskaniPregled = json_encode($prebrano[0]);
$GLOBALS['testJSON'] = $iskaniPregled;
?>
<script>
  console.log('test1');  
  stringJson=JSON.stringify(<?php echo $GLOBALS['testJSON']; ?>);
  console.log('test1');
//alert(stringJson);
// najdeni pregled ne sme podedovati id prej shranjenega bolnika (sicer bi "shrani" prepisal njegov zapis)
  sessionStorage.removeItem("bolnikId");
  sessionStorage.setItem("testJSON", stringJson); 
//alert(sessionStorage.getItem("testJSON"));  
  window.location.href = "bolnik.php";   
  </script>
 <?php 
 require_once 'sabloni/zapati.php';
 ?>
