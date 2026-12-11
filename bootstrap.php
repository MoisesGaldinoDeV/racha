<?php
session_start();
$c=require __DIR__.'/config.php';
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function db(){global $c; static $db; return $db ??= new PDO('mysql:host='.$c['host'].';dbname='.$c['database'].';charset=utf8mb4',$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
function token(){return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function check(){if(!hash_equals(token(),$_POST['csrf']??'')){http_response_code(403);exit('Solicitação inválida.');}}
function go($url){header('Location: '.$url);exit;}
function head($title){global $c; if(!headers_sent())header('Cache-Control: no-store, private'); ?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> | <?=e($c['name'])?></title><link rel="stylesheet" href="assets/style.css?v=3.1"><link rel="manifest" href="manifest.webmanifest"><meta name="theme-color" content="#080e1c"><link rel="icon" href="assets/crest.svg" type="image/svg+xml"></head><body><header><div class="nav"><a class="brand" href="index.php"><img src="assets/crest.svg" alt="Escudo"><span>RACHA L’OZ <b>BOMBADUZ</b><small>FUTEBOL • DESDE 2009</small></span></a><nav><a href="index.php">Início</a><a href="index.php?cat=Notícias">Notícias</a><a href="index.php?cat=Jogos">Jogos</a><a href="index.php?cat=Resenha">Resenha</a><a href="club.php">Central esportiva</a><a href="polls.php">Votação</a><a href="club.php?type=gallery">Galeria</a></nav></div></header><main><?php }
function foot(){?><footer>RACHA L’OZ BOMBADUZ · Desde 2009<br><small>Desenvolvido por MMDinfotech</small></footer></main><script src="assets/pwa.js" defer></script></body></html><?php }
function cover($p){return !empty($p['image']) ? e($p['image']) : 'assets/field.svg';}
function validImage($s){return $s==='' || (filter_var($s,FILTER_VALIDATE_URL) && in_array(parse_url($s,PHP_URL_SCHEME),['https','http'],true));}
