<?php
/* PODATKI ZA POVEZAVO Z BAZO
   Ta datoteka NI shranjena v Gitu (glej .gitignore), zato jo je treba na strežnik naložiti ročno.
   Po spremembi gesla baze na strežniku tukaj popravi 'password' v delu 'streznik'. */
return array(
	'streznik' => array(
		'servername' => 'localhost',
		'username'   => 'kardiosi',
		'password'   => 'jebiga',
		'dbname'     => 'kardiosi_biznis',
	),
	'lokalno' => array(   // XAMPP
		'servername' => 'localhost',
		'username'   => 'root',
		'password'   => '',
		'dbname'     => 'biznis',
	),
);
