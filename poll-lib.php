<?php
function pollSchema($d){
    // Existing installations do not need CREATE privileges on every request.
    try{$d->query('SELECT round_id,candidates,is_open FROM club_polls LIMIT 0');}catch(PDOException $ex){if($ex->getCode()!=='42S02')throw $ex;$d->exec('CREATE TABLE IF NOT EXISTS club_polls (round_id INT PRIMARY KEY, candidates TEXT NOT NULL, is_open TINYINT NOT NULL DEFAULT 0) ENGINE=InnoDB CHARACTER SET utf8mb4');}
}
function pollIds($values){return array_values(array_unique(array_filter(array_map('intval',is_array($values)?$values:[]),fn($id)=>$id>0)));}
function pollCandidates($poll){return pollIds(json_decode($poll['candidates']??'[]',true));}
function pollVisitor(){
    // Trust only the address supplied by the web server, not client-controlled headers.
    $ip=$_SERVER['REMOTE_ADDR']??'';
    if(!filter_var($ip,FILTER_VALIDATE_IP))throw new RuntimeException('Não foi possível identificar o IP da conexão.');
    $packed=inet_pton($ip);
    if(strlen($packed)===16 && substr($packed,0,12)===str_repeat("\x00",10)."\xff\xff")$packed=substr($packed,12);
    global $c;
    // Use the existing installation credentials as a stable per-installation secret.
    $key=hash('sha256',json_encode([$c['host'],$c['database'],$c['user'],$c['password']]),true);
    return hash_hmac('sha256','poll-ip:'.$packed,$key);
}
function pollHasVote($d,$round){$s=$d->prepare("SELECT 1 FROM club_interactions WHERE kind='vote' AND round_id=? AND visitor IN (?,?)");$s->execute([$round,pollVisitor(),hash('sha256',session_id())]);return (bool)$s->fetchColumn();}
function pollError($ex){error_log('Bombaduz votação: '.$ex->getMessage());return $ex instanceof PDOException?'Erro no banco de dados da votação (SQLSTATE '. $ex->getCode().'). Verifique as tabelas e permissões do MySQL.':$ex->getMessage();}

function pollTitles($d){$titles=array_column(clubRows($d,"matches"),"data","id");foreach(clubRows($d,"poll") as $r)$titles[$r["id"]]=$r["data"];return $titles;}
