<?php
// Os contatos ficam no cookie em JSON. O cookie pode ser alterado pelo usuario,
// por isso nunca use unserialize() nele: isso permite criar objetos PHP arbitrarios.

function lerContatosDoCookie() {
	$contatos = isset($_COOKIE['api_contatos']) ? json_decode($_COOKIE['api_contatos'], true) : null;
	return is_array($contatos) ? array_values($contatos) : array();
}

function gravarContatosNoCookie($contatos) {
	setcookie('api_contatos', json_encode($contatos), 0, '', '', false, true);
}
