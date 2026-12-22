<?php 
require_once __DIR__ . '/../skupne/verzija.php';
require_once __DIR__ . '/../skupne/zascita.php'; // zaščita: samo admin (upstatus 4)
zahtevajPrijavo(4);
 /* V tom failu so funkcije za spreminjanje tabele databaze*/
 require_once('../skupne/seznamBolnisnic.php');
 require_once('sabloni/vkladane/zahlavi.php');
 require_once('sabloni/formBaze.php');
 require_once '../skupne/database.php';
 require_once '../skupne/gesla.php';

//_____________________________________________________________
if (isset($_REQUEST["zaUrejat"])) {
	  $zaUrejat = new Test_input($_REQUEST["zaUrejat"]);
	  $zaUrejat = $zaUrejat->get_test();
//var_dump($zaUrejat);
		if($zaUrejat==""){
			$zaUrejat=[];
		}else{
			  $zaUrejat=(explode(',',$zaUrejat));
//var_dump($zaUrejat);
		}

	}else{
		$zaUrejat=[];
	}
if (isset($_REQUEST["akce"])) {
	  $akce = new Test_input($_REQUEST["akce"]);
	  $akce = $akce->get_test();
if (isset($_REQUEST["pogoj"])){
	 //$pogoj = new Test_input($_REQUEST['pogoj']); 
      //$pogoj = $pogoj->get_test();
	  $pogoj = $_REQUEST['pogoj'];
	 // exit($pogoj);
  }else {
	 $pogoj = "";   
  } 
 if (isset($tabulka)){
	  $tabulka= $tabulka; 
  }else if (isset($_REQUEST["tabulka"])){
	  $tabulka= new Test_input($_REQUEST["tabulka"]);
	  $tabulka = $tabulka->get_test();
  }else {
	  echo "ni tabulke v post";
  }
//var_dump($akce);
//var_dump($zaUrejat);
    echo strtoupper($akce) .': ';
    echo htmlspecialchars(mb_strtoupper($pogoj, 'UTF-8'), ENT_QUOTES, 'UTF-8') .'<br>';
 //exit($pogoj);
  // varnost: dovoljene so samo znane akcije (prej je bilo mogoče ustvariti katerikoli razred)
  $dovoljeneAkcije = array('uredi', 'vyber', 'vloz', 'edit', 'odstrani');
  if (!in_array(strtolower($akce), $dovoljeneAkcije, true)) {
	  exit('Neznana akcija.');
  }
  new $akce($pogoj, $tabulka, $zaUrejat);

	  
}//od if
//_________________________________
 
 	// edine dovoljene vrednosti polj v uporabnikiTbl (enak seznam je v js/manipulacePogoj.js)
	// vrne prazno polje (array), če stolpec nima omejenih vrednosti
	function dovoljeneVrednosti($tabulka, $stolpec) {
		if ($tabulka != 'uporabnikiTbl') { return array(); }
		switch (strtolower($stolpec)) {
		case 'upstatus':
			return array('0' => '0 izključen', '0.5' => '0,5 dostop do razpisa', '1' => '1 pridruženi', '2' => '2 član', '3' => '3 vodstvo', '4' => '4 admin');
		case 'pristop':
			return array('0' => '0 ni na seznamu pregledovalcev', '1' => '1 na seznamu', '2' => '2 vlaganje v bazo', '3' => '3 pogled v bazo');
		case 'gdpr':
			return array('0' => '0 prevzame nastavitev programa', '1' => '1 baza vedno dostopna', '2' => '2 baza nedostopna');
		}
		return array();
	}
	// vrne dovoljeno vrednost kot niz (0,5 / 0.50 -> "0.5", 1.0 -> "1") ali NULL, če vrednost ni dovoljena
	function preveriVrednost($vrednost, $dovoljene) {
		$vrednost = str_replace(',', '.', trim((string)$vrednost));
		if (!is_numeric($vrednost)) { return NULL; }
		foreach ($dovoljene as $dovoljena => $opis) {
			if ((float)$vrednost === (float)$dovoljena) { return (string)$dovoljena; }
		}
		return NULL;
	}

	class Test_input {
	public $test;	
  function __construct($test) {
	//parent::__construct($test);
   $test = trim($test);
  $test = stripslashes($test);
  $this->test = htmlspecialchars($test);
  }//od construct
  function get_test() {
    return $this->test;
  }  
}//od class Test_input

//____________________________________________________________________________________________
 
/*******************class dostopPost določa, kateri stolpci se lahko urejajo********************************************/
 class DostopPost{
  public $pogoj;		
  public $tabulka;
  public $zaUrejat;
  function __construct($pogoj="", $tabulka="", $zaUrejat=[]) {
	    $pogoj=strtolower($pogoj); 
        $pogoj=ucfirst($pogoj); 
	    $this->pogoj = $pogoj;
        $this->tabulka = $tabulka; 
		
	 if(sizeof($zaUrejat)===0){
			  exit('ni seznama stolpcev za:'.$tabulka);
		  }else{
//echo('linija 75'); 
// var_dump($zaUrejat); 
			$this->zaUrejat= $zaUrejat; 
// var_dump($this->zaUrejat);
		  }	
		
  } //od construct
}//od class dostopPost
//____________________________________________________________________________________________
	class Uredi extends DostopPost{
  public $id;
  public $ime;
  public $priimek;
  public $podminka; 
  public $data;
  public function __construct($pogoj, $tabulka, $zaUrejat) {
	parent::__construct($pogoj, $tabulka, $zaUrejat);	
	echo "case uredi <br>";
//echo('linija 92');
//var_dump($zaUrejat);
    $id= new test_input($_POST["id"]);
	$this->id = $id->get_test();
	$data=array();
 function array_push_assoc($data, $key, $value){
   $data[$key] = $value;
// var_dump ($data);
   return $data;
}
//var_dump($this->zaUrejat);
foreach ($this->zaUrejat as $key) {
//echo "$key <br>";
    $value= new Test_input($_REQUEST[$key]); 
	$value= $value->get_test();	
	// geslo uporabnika se shrani zgoščeno; že zgoščeno (nespremenjeno pri urejanju) ostane kot je
	if ($this->tabulka == 'uporabnikiTbl' && $key == 'geslo' && !jeZgoscenoGeslo($_REQUEST[$key])) {
		$value = zgostiGeslo($_REQUEST[$key]);
	}
	// upstatus, pristop in gdpr: samo dovoljene vrednosti (0,5 se zapiše s piko, kot pričakuje baza)
	$dovoljene = dovoljeneVrednosti($this->tabulka, $key);
	if (count($dovoljene) > 0) {
		$value = preveriVrednost($value, $dovoljene);
		if ($value === NULL) {
			echo "<b>Ni shranjeno:</b> $key je lahko samo: " . implode('; ', $dovoljene) . ".";
			return;
		}
	}
    $data =array_push_assoc($data, $key, $value);
}	
	$this->podminka = array("id"=>$this->id);
	$this->data = $data;
	$aktualizuj = new database();
	$aktualizovano=$aktualizuj->aktualizuj($this->tabulka,$this->data,$this->podminka);
}
}// od class uredi
//_____________________________________________________________________________________

	class Vyber extends DostopPost{ 
//najde vse zapise v tabulki za pogoj. Če ni določen, najde vse
	  public $stolpci;
	  public $pogoj; 
	  public $tabulka;
	  public $poradi;
	  public $podminka;
  function __construct($pogoj, $tabulka,  $zaUrejat, $stolpci=["*"], $poradi=NULL) {
	parent::__construct($pogoj, $tabulka, $zaUrejat);
    $this->stolpci = $stolpci;
	//$this->pogoj = $pogoj;
//echo "v class vyber";
	if ($pogoj == "") {
	  $this->podminka = NULL;
  } else {
//var_dump($pogoj);
	$this->pogoj= json_decode(html_entity_decode($pogoj, ENT_QUOTES, 'UTF-8'), true);	
	// varnost: v pogoju so dovoljeni samo stolpci te tabele (iz zaUrejat) in neprazne vrednosti
	$this->podminka = array();
	if (is_array($this->pogoj)) {
		foreach ($this->pogoj as $stolpec => $vrednost) {
			if (in_array($stolpec, $this->zaUrejat, true) && is_scalar($vrednost) && trim((string)$vrednost) !== '') {
				$this->podminka[$stolpec] = trim((string)$vrednost);
			}
		}
	}
	if (count($this->podminka) == 0) {
		$this->podminka = NULL;
	}
  }//od else
	$this->poradi=$poradi;
	$this->tabulka=$tabulka;
	$vyber = new database();
	// ime in priimek se iščeta tudi po delnem zadetku (npr. "Nov" najde "Novak")
	$vybrano=$vyber->vyber($this->tabulka, $this->stolpci, $this->podminka, $this->poradi, array('ime', 'priimek') );
	echo "<br>";
	if(count($vybrano)>0){	
//var_dump($vybrano);
	  foreach(new TableRows(new RecursiveArrayIterator($vybrano)) as $k=>$v) {
      echo $v;
//	var_dump($v);
// echo $v;
	}//od foreach
  }//od if(cout)
	else{
	   echo "za izbrani pogoj ni zapisa v bazi";	
	}//od else
  }//od vyberFunction  
}//od class vyber

//________________________________________________________________________________________	
	class Vloz extends DostopPost {
	public $tabulka;
	public $data;
  function __construct($pogoj, $tabulka, $zaUrejat) {
	parent::__construct($pogoj, $tabulka, $zaUrejat);
//var_dump($zaUrejat);
	echo $tabulka;
	$this->tabulka = $tabulka;
	$data=array();
 function array_push_assoc($data, $key, $value){
   $data[$key] = $value;
   return $data;
}
//var_dump($this->zaUrejat);
foreach ($this->zaUrejat as $key) {
 //echo "$key <br>";
    // polja, ki niso bila poslana, preskočimo (prej: opozorila "Undefined array key" in vnos prazne vrstice)
    if (!isset($_REQUEST[$key])) { continue; }
    $value= new Test_input($_REQUEST[$key]); 
	$value= $value->get_test();	
	// geslo uporabnika se shrani zgoščeno; že zgoščeno (nespremenjeno pri urejanju) ostane kot je
	if ($this->tabulka == 'uporabnikiTbl' && $key == 'geslo' && !jeZgoscenoGeslo($_REQUEST[$key])) {
		$value = zgostiGeslo($_REQUEST[$key]);
	}
	// upstatus, pristop in gdpr: samo dovoljene vrednosti (0,5 se zapiše s piko, kot pričakuje baza)
	$dovoljene = dovoljeneVrednosti($this->tabulka, $key);
	if (count($dovoljene) > 0) {
		$value = preveriVrednost($value, $dovoljene);
		if ($value === NULL) {
			echo "<b>Ni shranjeno:</b> $key je lahko samo: " . implode('; ', $dovoljene) . ".";
			return;
		}
	}
    $data =array_push_assoc($data, $key, $value);
}
     $this->data = $data;
     if (count($data) == 0) {
         echo "Ni podatkov za vnos - nič ni shranjeno.";
         return;
     }
     $vloz = new database();
     $vlozeno=$vloz->vloz($this->tabulka,$this->data);
    //echo $vlozeno[1];
     echo "<br>";
     print_r($vlozeno);
     echo "<br>";
     echo count($vlozeno);
     echo "<br>";	 
  }	    
}// od class Vloz

//-------------------------iterator-----------------------------------------------------
	class TableRows extends RecursiveIteratorIterator {
    function __construct($vybrano) {
		//echo $_REQUEST["tabulka"];
		// legenda nad tabelo uporabnikov
		if (($_REQUEST["tabulka"] ?? '') === 'uporabnikiTbl') {
			echo "<div class='legenda' style='margin: 8px 0;'>"
				. "<p><b>upstatus:</b> 0=izključen 0,5=dostop do razpisa 1=pridruženi 2=član 3=vodstvo 4=admin</p>"
				. "<p><b>pristop:</b> 0=ni na seznamu pregledovalcev 1=na seznamu 2=vlaganje v bazo 3=pogled v bazo</p>"
				. "<p><b>GDPR:</b> 0=prevzame nastavitev programa (0 ali 1) 1=baza vedno dostopna 2=baza nedostopna</p>"
				. "</div>";
		}
		echo "<table id='osebe' style='border: solid 1px black;'>";
		$glave=(array_keys($vybrano[0]));
		echo '<tr>';
		foreach ($glave as $value) {
  echo "<th>$value </th>";
}
		echo '</tr>';

			parent::__construct($vybrano, self::LEAVES_ONLY);
    }
    function current() :mixed { 
		 return "<td  >"  . parent::current() . "</td>";
    }
    function beginChildren() :void {
        echo "<tr>";
    }
    function endChildren() :void {
		$tabulka = $_REQUEST["tabulka"];
        echo "<td class='urediCls' onclick=\"izborFunction('edit', '$tabulka')\">edit</td>
		<td class='odstraniCls' onclick=\"izborFunction('odstrani', '$tabulka')\">odstrani</td>		
		</tr>" . "\n";
    }
	
} // od class TableRows

//____________________________________________________________________________________________________

    class Edit {
	public $id;	
	public $tabulka;
	function __construct($tabulka, $id) {
		$id = new test_input($_GET["id"]);
		$this->id = $id->get_test();
//echo "id uporabnika= " .  $id;
  	 $tabulka = new test_input($_GET["tabulka"]);
	 $this->tabulka = $tabulka->get_test();	 
	 $podminka = array("id"=>$this->id);	
	 $stolpci=["*"];
	 $vyber = new database();
	 $vybrano=$vyber->vyber($this->tabulka, $stolpci, $podminka );
//echo "število vybranych zapisov= " . count($vybrano);
     $dolzina=count($vybrano);
     echo "<form  method='post'>";
     for ($i = 0; $i < $dolzina; $i++) {
       foreach ($vybrano[$i] as $key => $value) {
// echo "$key: $value\n";
 if($key=="id"){
	   echo " $key: <input name=$key value=$value readonly\n></input>";	
}	else if (count($dovoljene = dovoljeneVrednosti($this->tabulka, $key)) > 0) {
	   // upstatus, pristop in gdpr se izberejo s seznama; če je v bazi nedovoljena vrednost, je treba izbrati novo
	   $trenutni = preveriVrednost($value, $dovoljene);
	   echo " $key: <select id='$key' name='$key' required>";
	   if ($trenutni === NULL) {
		   echo "<option value='' selected>izberi (zdaj: ".htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8').")</option>";
	   }
	   foreach ($dovoljene as $dovoljena => $opis) {
		   $izbran = ((string)$dovoljena === $trenutni) ? ' selected' : '';
		   echo "<option value='$dovoljena'$izbran>$opis</option>";
	   }
	   echo "</select><br>";
}	else{ 
	   echo " $key: <input id=$key name=$key value='".$value."'></input><br>";
	   }
      }//od foreach	 
	 echo "<input type='hidden' name='akce' value='uredi'></input><button class='submit' type='submit'>potrdi</button><button type='reset'>reset</button> ";
     echo "</form>";
       }//od for	
	 }//od construct	
	}//od class edit
//________________________________________________________________________________________________

    class odstrani {
	public $id;	
	public $tabulka;
	 function __construct($tabulka, $id) {		 
	 $tabulka = new test_input($_GET["tabulka"]);
	 $this->tabulka = $tabulka->get_test();
     $id = new test_input($_GET["id"]);
	 $this->id = $id->get_test();
	// echo "id uporabnika= " .  $id;
	 echo "<br>";
	 $stolpci=["*"];	 
	 $podminka = array("id"=>$this->id);
	 $odstrani = new database();
    $najdeno=$odstrani->vyber($this->tabulka, $stolpci, $podminka );
	print_r($najdeno);
	$odstranjeno=$odstrani->odstrani($this->tabulka, $podminka );
	echo 'Odstranjen je bil '.$odstranjeno.' uporabnik';
	 }//od construct
	 }//od class odstrani
if (isset($_REQUEST["tabulka"])){

switch($_REQUEST["tabulka"]){

/*case "pregledovalciTbl":
echo '<script src="js/manipulacePregledovalci.js?'.verzija('js/manipulacePregledovalci.js').'"></script>'; 
break;*/
case "statusiTbl":
/*echo '<script src="js/manipulacePogoj.js?'.verzija('js/manipulacePogoj.js').'"></script>'; */
break;
case "uporabnikiTbl":
/*echo '<script src="js/manipulacePogoj.js?'.verzija('js/manipulacePogoj.js').'"></script>'; */
break;


}
}
?>
<!--zapati-->
</body>
</html>	