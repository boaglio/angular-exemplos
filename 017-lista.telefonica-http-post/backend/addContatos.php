<?php
require __DIR__ . '/cookieContatos.php';

date_default_timezone_set('America/Sao_Paulo');
header('Content-Type: application/json; charset=utf-8');
$post = file_get_contents("php://input");
if(!empty($post)){
	$contato = json_decode($post, true);
	if(!is_array($contato)){
		http_response_code(400);
		exit;
	}
	$array_contatos = lerContatosDoCookie();
	$contato['id'] = count($array_contatos)+1;
	$array_contatos[] = $contato;
	gravarContatosNoCookie($array_contatos);
}
if(isset($_COOKIE['api_contatos'])){
	$array_contatos = lerContatosDoCookie();
	if(isset($_GET['id'])){
		$indice = (int) $_GET['id']-1;
		$contato = isset($array_contatos[$indice]) ? $array_contatos[$indice] : 'Esse contato não existe';
		echo json_encode($contato);
	}else{		
	  echo json_encode($array_contatos);
	}
}
