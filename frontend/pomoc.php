<?php
/* POMOČ (menuFile1.php?p=pomoc): navodila glede na status prijavljenega uporabnika.
   Prikaže se samo tisto, do česar ima uporabnik dostop; navodila za višje statuse se ne izpišejo.
   Najprej so odprte teme njegovega statusa, teme nižjih statusov so spodaj zaprte.

   Dodajanje teme: v ustrezno skupino vpiši  array('od' => najnižji status, 'naslov' => '...', 'html' => '...').
   Statusi: -1 neprijavljen, 0 neoverjen, 0.5 samo razpis, 1 pridruženi, 2 član, 3 vodstvo, 4 admin. */
require_once __DIR__ . '/../skupne/zascita.php';

$pPrijavljen = jePrijavljen();
$pStatus = $pPrijavljen ? upstatusUporabnika() : -1;
$pPristop = $pPrijavljen ? (int)($_SESSION['pristop'] ?? 0) : 0;
$pSejaPotekla = !$pPrijavljen && !empty($_SESSION['uporabnikPrihlasen']);

$pStatusi = array('0' => 'registracija še ni overjena ali pa je dostop izključen', '0.5' => 'dostop do razpisa',
	'1' => 'pridruženi', '2' => 'član', '3' => 'vodstvo', '4' => 'admin');
$pPristopi = array(0 => 'niste na seznamu pregledovalcev', 1 => 'na seznamu pregledovalcev',
	2 => 'shranjevanje pregledov v bazo', 3 => 'shranjevanje in iskanje pregledov v bazi');

// shranjevanje in iskanje bolnikov sta odvisna od pristopa, ne od statusa
if ($pPristop >= 2) {
	$pShrani = '<li>Kliknite <b>shrani</b> in potrdite. Shranjevanje mora biti vključeno tudi za vašo bolnišnico.</li>
<li>Počakajte na sporočilo <b>shranjeno v bazo</b> ali <b>Zapis posodobljen</b>.</li>';
	$pShraniOpomba = '';
} else {
	$pShrani = '';
	$pShraniOpomba = '<p>Za shranjevanje v bazo morate biti prijavljeni in imeti pristop 2 ali 3. Pristop dodeli vodstvo ali admin.</p>';
}

$pSkupine = array(

// ------------------------------------------------------------------ status 4
array('naslov' => 'Admin', 'teme' => array(
	array('od' => 4, 'naslov' => 'Urejanje uporabnika', 'html' => '
<ol>
<li>Odprite <b>ADMIN</b> &gt; <b>upravljanje z uporabniki</b> in kliknite <b>izberi</b>.</li>
<li>Iščite po bolnišnici, priimku, imenu ali statusu. Brez pogoja se izpišejo vsi uporabniki.</li>
<li>Kliknite <b>potrdi</b> in pri uporabniku <b>edit</b>.</li>
<li>Popravite podatke in kliknite <b>potrdi</b>.</li>
<li>Uporabnika poiščite znova in preverite spremembo.</li>
</ol>
<p>Novega uporabnika dodate z <b>vlož</b>. Z <b>odstrani</b> ga trajno izbrišete. Če želite dostop le ustaviti, nastavite status 0.</p>
<table>
<tr><th>Status</th><th>Pomen</th></tr>
<tr><td>0</td><td>izključen ali še neoverjen</td></tr>
<tr><td>0,5</td><td>samo dostop do razpisa</td></tr>
<tr><td>1</td><td>pridruženi</td></tr>
<tr><td>2</td><td>član</td></tr>
<tr><td>3</td><td>vodstvo</td></tr>
<tr><td>4</td><td>admin</td></tr>
</table>'),
	array('od' => 4, 'naslov' => 'Novo geslo za uporabnika', 'html' => '
<ol>
<li>Ob zahtevi za novo geslo preverite, ali jo je res poslal uporabnik.</li>
<li>Uporabnika odprite z <b>edit</b>. V polju <b>geslo</b> je zakodirana vrednost.</li>
<li>Celotno vsebino polja zamenjajte z novim geslom in kliknite <b>potrdi</b>.</li>
<li>Geslo sporočite uporabniku in ga prosite, naj ga po prijavi spremeni.</li>
</ol>'),
	array('od' => 4, 'naslov' => 'Bolnišnice, omejitve in drugi seznami', 'html' => '
<table>
<tr><th>Izbira</th><th>Kaj urejate</th></tr>
<tr><td>upravljanje statusi</td><td>opise statusov</td></tr>
<tr><td>upravljanje bolnišnice</td><td>bolnišnice: 0 izključena, 1 vključena, 2 vključena s shranjevanjem v bazo</td></tr>
<tr><td>upravljanje pregledovalci</td><td>seznam pregledovalcev</td></tr>
<tr><td>upravljanje limiti</td><td>mejne vrednosti izvidov</td></tr>
<tr><td>upravljanje omejitve</td><td>omejitve programa; zapis <b>gdpr</b> z nivojem 1 vključi uporabo baze</td></tr>
</table>'),
	array('od' => 4, 'naslov' => 'Posegi v bazo', 'html' => '
<p>Možnosti <b>naredi bazo</b>, <b>naredi tabele</b> in <b>Vertikal Menu</b> (tudi vnos stavkov SQL) posegajo neposredno v bazo. Uporabljajte jih le, če poznate posledice, in pred posegom naredite varnostno kopijo.</p>'),
)),

// ------------------------------------------------------------------ status 3
array('naslov' => 'Vodstvo', 'teme' => array(
	array('od' => 3, 'naslov' => 'Letni razpisi', 'html' => '
<ol>
<li>Kliknite <b>ORGANIZATOR</b>.</li>
<li>Izberite <b>sedanji</b> ali <b>arhiv</b>, vpišite letnico in kliknite <b>potrdi!</b></li>
<li>Odpre ali prenese se preglednica za izbrano leto.</li>
</ol>'),
	array('od' => 3, 'naslov' => 'Objava mesečnega razpisa', 'html' => '
<ol>
<li>Odprite <b>ORGANIZATOR</b> &gt; <b>Servis</b> &gt; <b>naloži mesečni razpis PDF</b>.</li>
<li>Izberite mesec in datoteko PDF, veliko največ 500 KB.</li>
<li>Če razpis za ta mesec že obstaja, izberite <b>Zamenjaj</b>.</li>
<li>Kliknite <b>Naloži mesečni razpis</b> in počakajte na sporočilo <b>Datoteka je naložena</b>.</li>
<li>Odprite <b>RAZPIS</b> in preverite objavljeni mesec.</li>
</ol>'),
	array('od' => 3, 'naslov' => 'Novo besedilo v Kuharici', 'html' => '
<ol>
<li>V <b>Servis</b> izberite <b>naloži besedilo</b>.</li>
<li>Vpišite naslov in izberite datoteko PDF, JPG, GIF ali PNG, veliko največ 2 MB.</li>
<li>Kliknite <b>Naloži besedilo</b> in preverite prikaz v razdelku <b>KUHARICA</b>.</li>
</ol>
<p>Možnost <b>Zamenjaj</b> prepiše datoteko z istim imenom, vendar v Kuharico doda še en vnos.</p>'),
	array('od' => 3, 'naslov' => 'Overjanje registracij in pravice', 'html' => '
<ol>
<li>V <b>Servis</b> izberite <b>kompetence</b> in nato <b>izberi po priimku</b>.</li>
<li>Vpišite priimek ali pustite polje prazno za vse uporabnike s statusi od 0 do 2. Kliknite <b>Submit</b>.</li>
<li>Pri uporabniku kliknite <b>uredi</b>.</li>
<li>Nastavite <b>upstatus</b> in <b>pristop</b> ter kliknite <b>submit</b>.</li>
<li>Počakajte na sporočilo <b>Shranjeno</b>.</li>
</ol>
<p>Pristop: 0 ni na seznamu pregledovalcev, 1 na seznamu, 2 shranjevanje v bazo, 3 shranjevanje in iskanje. Uporabnike s statusom 3 ali 4 ureja samo admin.</p>'),
	array('od' => 3, 'naslov' => 'Pregledovalci, sklepi in mejne vrednosti', 'html' => '
<table>
<tr><th>Izbira v Servisu</th><th>Kaj urejate</th></tr>
<tr><td>pregledovalci</td><td>zdravnike, ki se ponudijo na začetku pregleda</td></tr>
<tr><td>prednastavljeni sklepi</td><td>sklepe, ki se ponudijo v obrazcu</td></tr>
<tr><td>Mejne vrednosti</td><td>spodnjo in zgornjo mejo za obarvanje izvidov</td></tr>
</table>
<p>Za pregled seznama kliknite <b>izberi</b>, za nov vnos <b>vlož</b>. V seznamu izberite <b>uredi</b> ali <b>odstrani</b>.</p>
<p>Spremembe veljajo za vse uporabnike, zato mejne vrednosti pred shranjevanjem strokovno preverite. Odstranjenega zapisa ni mogoče obnoviti v programu.</p>'),
	array('od' => 3, 'naslov' => 'Koledar za novo leto', 'html' => '
<ol>
<li>V <b>Servis</b> izberite <b>KOLEDAR</b>.</li>
<li>Vpišite letnico in kliknite <b>potrdi</b>.</li>
<li>Odprite ponujeno datoteko in preverite datume.</li>
</ol>
<p>Obstoječega koledarja program ne prepiše.</p>'),
)),

// ------------------------------------------------------------------ status 2
array('naslov' => 'Član', 'teme' => array(
	array('od' => 2, 'naslov' => 'Statistika', 'html' => '
<ol>
<li>Kliknite <b>PREGLED</b> in nato <b>STATISTIKA</b>.</li>
<li>Izberite kazalnik, na primer preglede po zdravnikih, ASA, starost ali Hb.</li>
<li>Najprej se prikažejo vsi shranjeni pregledi. Za izbrano obdobje nastavite datuma <b>od</b> in <b>do</b> ter kliknite <b>Submit</b>.</li>
<li>Na seznam kazalnikov se vrnete s klikom na <b>Nazaj</b>.</li>
</ol>
<p>Če gumba <b>STATISTIKA</b> ni, je uporaba baze v programu izključena.</p>'),
)),

// ------------------------------------------------------------------ prijavljeni (0, 0.5, 1)
array('naslov' => $pStatus >= 1 ? 'Razpis, zdravniki in profil' : ($pStatus >= 0.5 ? 'Razpis in profil' : 'Profil'), 'teme' => array(
	array('od' => 0.5, 'naslov' => 'Razpis', 'html' => '
<p>Kliknite <b>RAZPIS</b> in izberite mesec. Razpis se odpre kot PDF.</p>'),
	array('od' => 1, 'naslov' => 'Zdravniki in e-pošta', 'html' => '
<ol>
<li>Kliknite <b>ZDRAVNIKI</b> in izberite <b>ČLANI</b> ali <b>PRIDRUŽENI</b>.</li>
<li>Kliknite ime. Odprejo se podatki z e-poštnim naslovom.</li>
<li>Sporočilo pošljite s programom za pošto, z Gmailom ali Outlookom ali pa naslov kopirajte.</li>
<li>Za sporočilo celi skupini uporabite <b>okrožnica</b>. Kopirane naslove prilepite v polje <b>Skp</b>, da prejemniki ne vidijo drug drugega.</li>
</ol>'),
	array('od' => 0, 'naslov' => 'Moj profil in odjava', 'html' => '
<p>V <b>Moj profil</b> vidite svoje podatke, status in pristop. Tu spremenite geslo ali uporabniško ime in vpišete številko zdravnika.</p>
<p>Po končanem delu kliknite <b>Odjava</b>. Po 30 minutah nedejavnosti se morate prijaviti znova.</p>'),
)),

// ------------------------------------------------------------------ za vse
array('naslov' => 'Za vse uporabnike', 'teme' => array(
	array('od' => -1, 'do' => -1, 'naslov' => 'Registracija', 'html' => '
<ol>
<li>Kliknite <b>Moj profil</b> in nato <b>Registracija</b>.</li>
<li>Izberite bolnišnico ter vpišite ime, priimek in e-poštni naslov. Številka zdravnika ni obvezna.</li>
<li>Vpišite uporabniško ime (<b>uname</b>).</li>
<li>Vpišite in ponovite geslo. Imeti mora vsaj 8 znakov, med njimi številko in malo črko.</li>
<li>Kliknite <b>Sign Up</b>.</li>
</ol>
<p>Dokler registracija ni overjena, razpisa in seznama zdravnikov ne vidite.</p>'),
	array('od' => -1, 'do' => -1, 'naslov' => 'Prijava in pozabljeno geslo', 'html' => '
<p>Kliknite <b>Prijava</b>, vpišite uporabniško ime in geslo ter kliknite <b>Login</b>. Po preveč napačnih poskusih je prijava zaklenjena 15 minut.</p>
<p>Če ste geslo pozabili, v <b>Moj profil</b> kliknite <b>Pozabljeno geslo</b>, vpišite e-poštni naslov iz registracije in kliknite <b>Pošlji zahtevo</b>. Novo geslo vam pošlje administrator.</p>'),
	array('od' => -1, 'naslov' => 'Pregled bolnika: izpolnjevanje', 'html' => '
<ol>
<li>Kliknite <b>PREGLED</b> in nato <b>PREGLED BOLNIKA</b>.</li>
<li>Izberite bolnišnico in zdravnika ter kliknite <b>Naprej</b>.</li>
<li>Pred vsakim novim bolnikom kliknite <b>Nov bolnik</b>, da v obrazcu ne ostanejo podatki prejšnjega.</li>
<li>Vpišite ime, priimek, datum rojstva in matično številko ter kliknite <b>Naprej</b>.</li>
<li>Izpolnite obvezna polja: oddelek, operativna diagnoza, načrtovana operacija, teža, višina, opiati, izvidi in opombe ter sklep.</li>
<li>Višino vpišite v metrih, na primer 1,75. BMI in starost se izračunata sama.</li>
<li>Vpišite laboratorijske izvide. Vrednosti zunaj nastavljenih mej se obarvajo rdeče.</li>
<li>Vpišite ASA (1 do 5), Mallampati (1 do 4) in alergije. Pri alergijah je vnaprej vpisano »ni znano«.</li>
<li>Pri teži pod 45 kg se pojavi <b>premedikacija otroka</b>. Izbira zdravila izpolni polje <b>Pred op.</b> in navodila. Odmerek vedno preverite.</li>
</ol>'),
	array('od' => -1, 'naslov' => $pPristop >= 2 ? 'Pregled bolnika: tiskanje in shranjevanje' : 'Pregled bolnika: tiskanje', 'html' => '
<ol>
<li>Kliknite <b>predogled</b> in preverite podatke. Popravite jih s klikom na <b>nazaj</b>.</li>
<li>Izberite <b>natisni</b>, <b>naredi PDF</b> ali <b>prenos</b> (besedilo pregleda za kopiranje).</li>
' . $pShrani . '
<li>Ob koncu dela kliknite <b>RESET</b>, da na računalniku ne ostanejo podatki bolnika.</li>
</ol>' . $pShraniOpomba),
	array('od' => -1, 'pristop' => 3, 'naslov' => 'Pregled bolnika: iskanje v bazi', 'html' => '
<ol>
<li>Na začetku pregleda izberite <b>najdi</b> in <b>matična št.</b></li>
<li>Preverite bolnišnico, vpišite matično številko in potrdite.</li>
<li>V seznamu kliknite želeni pregled. Podatki se prenesejo v obrazec.</li>
</ol>
<p>Če najdeni pregled spremenite in shranite, nastane nov zapis. Prvotni ostane nespremenjen.</p>'),
	array('od' => -1, 'naslov' => 'Kuharica in povezave', 'html' => '
<p>V razdelku <b>KUHARICA</b> so strokovna navodila, v razdelku <b>POVEZAVE</b> pa zunanje strokovne strani. Na začetno stran se vrnete s klikom na <b>domov</b>.</p>'),
	array('od' => -1, 'naslov' => 'Otroška premedikacija', 'html' => '
<p><b>Pripomoček je namenjen zdravstvenemu osebju. Izračunani odmerek pred uporabo vedno preverite.</b></p>
<ol>
<li>V razdelku <b>KUHARICA</b> kliknite <b>otroška premedikacija</b>.</li>
<li>Najprej vpišite otrokovo težo v kilogramih. Polje ima vnaprej vpisano vrednost 2 kg, zato jo vedno zamenjajte. Decimalke lahko pišete z vejico ali piko, na primer 12,5.</li>
<li>Izberite midazolam, dexmedetomidin ali ketamin. Izpišejo se odmerek, količina v ml in navodila.</li>
<li>Drsnik <b>Sprememba doze</b> pustite na 1 za običajni odmerek. Vrednost 0,5 odmerek prepolovi, 2 ga podvoji.</li>
<li>Po vsaki spremembi preverite, ali se je izpis osvežil. Ob sporočilu <b>za to težo ni navodil</b> ali <b>teža ni pravilno vpisana</b> na zaslonu ostane prejšnji izpis, ki ga ne uporabite.</li>
</ol>'),
)),
);
?>
<style>
#pomoc { max-width: 760px; padding: 10px 20px 60px 20px; line-height: 1.5; box-sizing: border-box; }
#pomoc h1 { margin: 10px 0; }
#pomoc h2 { margin: 28px 0 8px 0; font-size: 130%; }
#pomoc .stanje { background: #eeeeff; border-left: 5px solid #4444FF; padding: 10px 14px; }
#pomoc .stanje p { margin: 2px 0; }
#pomoc details { border: 1px solid #ccc; border-radius: 6px; margin: 8px 0; padding: 0 14px; }
#pomoc summary { cursor: pointer; font-weight: bold; padding: 10px 0; }
#pomoc li { margin: 5px 0; }
#pomoc table { border-collapse: collapse; margin: 10px 0; }
#pomoc th, #pomoc td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; }
#pomoc th { background: #eee; }
#pomoc .gumbi { margin: 14px 0; }
#pomoc .gumbi button { background: #4444FF; color: #fff; border: 0; border-radius: 6px; padding: 10px 14px; margin: 0 6px 6px 0; font-size: 100%; cursor: pointer; }
#pomoc .gumbi button:hover { background: #2222AA; }
@media screen and (max-width: 768px) { #pomoc { padding: 10px 12px 40px 12px; } }
@media print {
	body { height: auto !important; }
	#topnav, #nav, #sos, #pomoc .gumbi { display: none !important; }
	#vsebina { position: static !important; min-width: 0 !important; }
	#pomoc { max-width: none; padding: 0; }
	#pomoc details { border: 0; padding: 0; }
	#pomoc summary { list-style: none; break-after: avoid; }
	#pomoc h2 { break-after: avoid; }
	#pomoc li, #pomoc tr { break-inside: avoid; }
}
</style>
<div id="pomoc">
<h1>Pomoč</h1>
<div class="stanje">
<?php if ($pPrijavljen) {
	$pKljuc = (string)$pStatus; ?>
	<p>Vaš status: <b><?php echo htmlspecialchars(str_replace('.', ',', $pKljuc) . (isset($pStatusi[$pKljuc]) ? ' – ' . $pStatusi[$pKljuc] : '')); ?></b></p>
	<p>Vaš pristop: <b><?php echo htmlspecialchars($pPristop . (isset($pPristopi[$pPristop]) ? ' – ' . $pPristopi[$pPristop] : '')); ?></b></p>
<?php } elseif ($pSejaPotekla) { ?>
	<p><b>Seja je potekla.</b> Prikazana je pomoč za neprijavljene. Za pomoč za svoj status se prijavite znova.</p>
<?php } else { ?>
	<p><b>Niste prijavljeni.</b> Po prijavi se prikaže pomoč za vaš status.</p>
<?php } ?>
</div>
<div class="gumbi">
	<button type="button" onclick="pomocVse(true)">Odpri vse</button>
	<button type="button" onclick="pomocVse(false)">Zapri vse</button>
	<button type="button" onclick="window.print()">Natisni</button>
</div>
<?php
$pPrva = true; // teme najvišje vidne skupine so odprte
foreach ($pSkupine as $pSkupina) {
	$pVidne = array_filter($pSkupina['teme'], function ($t) use ($pStatus, $pPristop) {
		return $pStatus >= $t['od'] && (!isset($t['do']) || $pStatus <= $t['do']) && $pPristop >= ($t['pristop'] ?? 0);
	});
	if (count($pVidne) === 0) { continue; }
	echo '<h2>' . htmlspecialchars($pSkupina['naslov']) . "</h2>\n";
	foreach ($pVidne as $pTema) {
		echo '<details' . ($pPrva ? ' open' : '') . '><summary>' . htmlspecialchars($pTema['naslov']) . '</summary>' . $pTema['html'] . "\n</details>\n";
	}
	$pPrva = false;
}
?>
</div>
<script>
function pomocVse(odpri) {
	document.querySelectorAll('#pomoc details').forEach(function (d) { d.open = odpri; });
}
// natisnejo se vse teme, tudi zaprte; po tiskanju se vrne prejšnje stanje
window.addEventListener('beforeprint', function () {
	document.querySelectorAll('#pomoc details').forEach(function (d) { d.dataset.prej = d.open ? '1' : ''; d.open = true; });
});
window.addEventListener('afterprint', function () {
	document.querySelectorAll('#pomoc details').forEach(function (d) { d.open = d.dataset.prej === '1'; });
});
</script>
