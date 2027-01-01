<?php
require_once '../skupne/database.php';
require_once __DIR__ . '/../skupne/zascita.php';
// zapisovati v bazo sme samo prijavljen zdravnik (pristop 2 ali več - enako kot gumb "shrani")
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !imaPristop(2)) {
	echo '<script>';
	echo 'alert("NI SHRANJENO: niste prijavljeni, seja je potekla ali nimate pravic. Prijavite se in poskusite znova.");';
	echo 'window.history.back();';
	echo '</script>';
	exit();
}
require_once('../skupne/aktivace.php');
//echo"<script>alert('GDPR='.$gdpr);</script>";
if($gdpr==1){
if ($_SERVER['REQUEST_METHOD']== 'POST') {
	if (isset($_POST['doBaze'])&&isset($_POST['ustanova'])){
		$doBaze  = $_POST['doBaze'];
	} else {
		$doBaze  = "";
	}
//var_dump($doBaze);
switch ($doBaze) {
  case 'vloz':
  if (!jeZapisIstegaBolnika($_POST['bolnikId'] ?? "")) {
	$novaVnosVrstice = new PrviVpis;
	} else {
	$novaVnosVrstice = new SpremeniVpis;
	}	
    break;
  case 'vyber':
    // branje zapisov je dovoljeno samo prijavljenim s pristopom 3 (enako kot v vybere.php)
    if (!imaPristop(3)) {
        echo 'Za iskanje zapisov nimate pravic.';
        break;
    }
    $najdi = new PreberiVpis;
//var_dump ($najdi ->prebranoFunction());
	$prebrano = $najdi->prebranoFunction();
	require_once '../skupne/prikazPolja.php';
    require_once 'zapisPoId.php';	
    break;
  case 'prikazi':
    $prikazi = new PreberiVpis;
// prikaže preiskavo pod id v formi;
    break;
  case 'aktualizuj':
    break;
  case '':
    if (!jeZapisIstegaBolnika($_POST['bolnikId'] ?? "")) {
	$novaVnosVrstice = new PrviVpis;
	} else {
	$novaVnosVrstice = new SpremeniVpis;
	}	
    break;
  default:	
	echo 'doBaze ni v definiranih vrednosteh';
}
}//od if $_SERVER
}//od if base gdpr 
else{
	  echo '<script>';
	  echo 'alert("NI SHRANJENO!");';
	  echo 'window.location.href = "bolnik\.php";';
	  echo '</script>';	
	//header('Location: bolnik.php');
}

/* Ali zapis bolnikId v bazi pripada bolniku iz obrazca. Če ne, se shrani nov zapis,
   da se ne prepiše pregled drugega bolnika (npr. če pred novim bolnikom ni bil kliknjen "Nov bolnik").
   Isti bolnik: enaki bolnišnica in matična številka ter enako ime in priimek ali datum rojstva. */
function jeZapisIstegaBolnika($bolnikId) {
	if (!ctype_digit((string)$bolnikId)) {
		return false;
	}
	$baza = new Database();
	$zapis = $baza->vyber('bolnikTbl', array('ustanova', 'stevMaticna', 'ime', 'priimek', 'datRojstva'), array('pregledId'=>$bolnikId));
	if (!is_array($zapis) || count($zapis) != 1) {
		return false;
	}
	$zapis = $zapis[0];
	$besedilo = function ($v) {
		return mb_strtolower(trim(html_entity_decode((string)$v, ENT_QUOTES, 'UTF-8')), 'UTF-8');
	};
	$enako = function ($polje) use ($zapis, $besedilo) {
		$vBazi = $besedilo($zapis[$polje]);
		return $vBazi !== '' && $vBazi === $besedilo($_POST[$polje] ?? '');
	};
	// datum je v obrazcu brez vodilnih ničel (1980-5-3), v bazi pa z njimi
	$rojenBaza = strtotime((string)$zapis['datRojstva']);
	$rojenObrazec = strtotime((string)($_POST['datRojstva'] ?? ''));
	$enakDatum = $rojenBaza !== false && $rojenObrazec !== false && date('Y-m-d', $rojenBaza) === date('Y-m-d', $rojenObrazec);
	return $enako('ustanova') && $enako('stevMaticna') && (($enako('ime') && $enako('priimek')) || $enakDatum);
}

Class Apregled {
	public $conn;
	public $zaklad;
	public $upstatus;
	public $pristop;
	public $nameTable;
	public $stolpci;
	public function __construct() {
	  $this->conn = new Database();
	  $this->zaklad = new stdClass();
	  if ($_SERVER['SERVER_NAME']=="localhost"){
		 $this->zaklad->url = 'http://' . $_SERVER['SERVER_NAME'].'/kardiosi/frontend/'; 
	  }else {
		 $this->zaklad->url = 'http://' . $_SERVER['SERVER_NAME'].'/frontend/';  
	  } 
	  $this->nameTable = 'bolnikTbl';
	  
      $this->stolpci = array("datPregleda", "imeZdravnika", "stevMaticna","ustanova", "EMSO", "dan", "mesec", "leto", "datRojstva", "starost", "ime", "priimek", "oddelek", "dgOperativna", "opNacrtovana", "teza", "visina", "bmi", "krvniTlak", "pulz", "spo2", "hb", "ks", "inr", "aptc", "trombociti", "kreatinin", "laktat", "pbnp", "pct", "crp", "na", "k", "drugiIzvidi", "ekg", "rtg", "dgPridruzene", "terPredhodna", "asa", "mallampati", "opiati", "dovisnosti", "alergija", "izvidiInOpombe", "premedVecer", "premedPredOp", "navodila", "sklep"); 
	  
	}	
	
}//od class prihlaseni

//___________________________________- potomstvo_______________________________________________
Class PrviVpis extends Apregled {
		
	public function __construct() {
		    parent::__construct();


if(!empty($_POST)) {
// define variables and set to empty values
  $najdene = $ime = $priimek = $datRojstva  = $stevMaticna = $EMSO = "";
// Looping through an array using for 
//echo "\nLOOPING array z uporabo for: \n"; 
  foreach ($this->stolpci as $stolpec) {
    if(isset($_POST[$stolpec])){
//echo $_POST[$stolpec];
      $data[$stolpec] = trim($_POST[$stolpec]);
      $data[$stolpec] = stripslashes($data[$stolpec]); 
      $data[$stolpec] = htmlspecialchars($data[$stolpec]);
      }else{
            echo $stolpec . ' ne obstaja';
           }
  }//od foreach
  $ulozeno = $this->conn->vloz($this->nameTable, $data);

//var_dump ($ulozeno);			
//echo '<br>počet vloženych: '.$ulozeno["pocetVlozenych"];
  echo '<br>last id: '.$ulozeno["lastId"];
  $bolnikId = $ulozeno["lastId"];
  if ($bolnikId === false) {
    echo '<script>alert("NAPAKA: zapis NI shranjen v bazo"); window.location.href = "bolnik.php";</script>';
    return;
  }
  echo '<script>';
  echo 'sessionStorage.setItem("bolnikId",'. (int)$bolnikId .');';		
//echo 'alert("vnos vrstice: "+sessionStorage.getItem("bolnikId"));';
  echo 'alert("shranjeno v bazo");';	
  echo 'window.location.href = "bolnik\.php";';
  echo '</script>';	
  return;		
} //od if 
	} //od construct
	} //od class PrviVpis
	
	
//-------------------------------------------konec PrviVpis---------------------------

Class SpremeniVpis extends Apregled {
	public function __construct() {
		    parent::__construct();
//exit("V spremeni Vpis");
  if(!empty($_POST)) {
// define variables and set to empty values
    $najdene = $ime = $priimek = $datRojstva  = $stevMaticna = $EMSO = "";
// Looping through an array using for 
//echo "\nLOOPING array z uporabo for: \n"; 
    foreach ($this->stolpci as $stolpec) {
    if(isset($_POST[$stolpec])) {
//echo $_POST[$stolpec];
      $data[$stolpec] = ($_POST[$stolpec]);
      }else{
           echo $stolpec . ' ne obstaja';
           }	
}//od foreach
	
if(isset($_POST['bolnikId'])) {
//echo $_POST['bolnikId'];
  $podminka['pregledId'] = ($_POST['bolnikId']);
  } else {
        echo 'bolnik Id ne obstaja';
        echo '<script>';
//echo 'alert("bolnik Id ne obstaja");';
        echo 'window.location.href = "bolnik\.php";';
        echo '</script>';	
        }
    $ulozeno = $this->conn->aktualizuj($this->nameTable, $data, $podminka );
//exit("<br>počet vloženych: ".var_dump ($ulozeno));
	if($ulozeno==1){
		echo "<script>alert('Zapis posodobljen');
		window.location.href = 'bolnik\.php';
		</script>";
	}else{
		header('Location: bolnik.php');
	}


    }//od if
} //od construct
	} //od class SpremeniVpis
	
//-------------------------------------------konec SpremeniVpis---------------------------	

Class PreberiVpis extends Apregled {
    public $podminka;
	
	public function __construct() {
		    parent::__construct();
			//echo 'v preberi vpis';
	$podminka = array();
			
 if (!empty($_POST)) {	
//var_dump($_POST);
//echo '<script> alert("$_POST   ni prazen"); </script> ';	
	foreach ($this->stolpci as $stolpec) {	
       if (isset($_POST[$stolpec])) {
	     //echo $_POST[$stolpec];
		  $podminka[$stolpec] = ($_POST[$stolpec]);
		// echo 'Podminka[stolpec]= '.$podminka[$stolpec];
       } else {
	  //echo $_POST[$stolpec] . " ne obstaja" ;
     }
   }//od foreach		
 }//od if !empty
	else  {
	echo ' alert("$_POST   je prazen");  ';			
   } 
	$this->podminka = $podminka;	
} //od construct
  
 function prebranoFunction() {
//var_dump($podminka);	
//var_dump($_POST['data']);
	// varnost: dovoljeni so samo znani stolpci tabele (prej so imena stolpcev prišla neposredno v SQL)
	$dovoljeni = array_merge(array("pregledId"), $this->stolpci);
	$zahtevani = isset($_POST['data']) ? json_decode($_POST['data'], true) : null;
	if (!is_array($zahtevani)) { $zahtevani = array(); }
	$zahtevani = array_values(array_intersect($zahtevani, $dovoljeni));
	if (count($zahtevani) == 0) { $zahtevani = array("pregledId", "datPregleda", "imeZdravnika"); }
	$this->stolpci = $zahtevani;
	//var_dump($this->stolpci);
	//$database = new database;
   //var_dump ($database);
   $prebrano = $this->conn->vyber($this->nameTable, $this->stolpci, $this->podminka);
           //echo '<br>';
          //var_dump($prebrano);		  
			echo 'Število najdenih zapisov: '.count($prebrano);			
Return	$prebrano;		
} 
  
} //od class PreberiVpis

//-------------------------------------------konec PreberiVpis---------------------------	-------------------------------------------konec PreberiVpis---------------------------		
?>
