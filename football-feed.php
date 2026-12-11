<?php
// Fixed upstream; feed descriptions are displayed as escaped plain text.
function football_summary(string $raw, string $title): string {
    $raw = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $raw = preg_replace('~<(?:script|style)\b[^>]*>.*?</(?:script|style)>~is', '', $raw) ?? '';
    $plain = trim(preg_replace('/\s+/u', ' ', strip_tags($raw)) ?? '');
    if ($plain === $title) return '';
    $chars = preg_split('//u', $plain, -1, PREG_SPLIT_NO_EMPTY);
    if ($chars === false) return '';
    if (count($chars) > 220) {
        $plain = implode('', array_slice($chars, 0, 220));
        $plain = preg_replace('/\s+\S*$/u', '', $plain) ?: $plain;
        $plain .= '…';
    }
    return $plain;
}
function football_image_url(string $url): string {
    $host = strtolower((string)parse_url($url, PHP_URL_HOST));
    return filter_var($url, FILTER_VALIDATE_URL) && parse_url($url, PHP_URL_SCHEME) === 'https' && ($host === 'glbimg.com' || str_ends_with($host, '.glbimg.com')) ? $url : '';
}
function football_parse($xml) {
    if (!function_exists('simplexml_load_string') || stripos($xml,'<!DOCTYPE') !== false) return [];
    $doc = @simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
    if (!$doc || !isset($doc->channel->item)) return [];
    $out=[];
    foreach ($doc->channel->item as $item) {
        $url=trim((string)$item->link); $title=trim(strip_tags((string)$item->title));
        $host=strtolower((string)parse_url($url,PHP_URL_HOST));
        if (!$title || !filter_var($url,FILTER_VALIDATE_URL) || parse_url($url,PHP_URL_SCHEME)!=='https' || !($host==='ge.globo.com' || str_ends_with($host,'.ge.globo.com'))) continue;
        if (!str_starts_with((string)parse_url($url,PHP_URL_PATH),'/futebol/')) continue;
        $date=strtotime((string)$item->pubDate);
        $description = (string)$item->description;
        $image = '';
        foreach ($item->children('http://search.yahoo.com/mrss/') as $media) {
            if (!in_array($media->getName(), ['thumbnail','content'], true)) continue;
            $attrs = $media->attributes();
            if ($media->getName() === 'content' && !str_starts_with((string)$attrs['type'], 'image/') && (string)$attrs['medium'] !== 'image') continue;
            $image = football_image_url((string)$attrs['url']); if ($image) break;
        }
        if (!$image && isset($item->enclosure) && str_starts_with((string)$item->enclosure['type'], 'image/')) $image = football_image_url((string)$item->enclosure['url']);
        if (!$image && preg_match('~<img\b[^>]*\bsrc=["\']([^"\']+)["\']~i', $description, $match)) $image = football_image_url(html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $out[$url]=['title'=>$title,'url'=>$url,'date'=>$date?:0,'summary'=>football_summary($description,$title),'image'=>$image];
    }
    usort($out,fn($a,$b)=>$b['date']<=>$a['date']);
    return array_slice($out,0,6);
}
function football_download() {
    $url='https://pox.globo.com/rss/ge/';
    if (function_exists('curl_init')) {
        $ch=curl_init($url); curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>6,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_USERAGENT=>'Bombaduz RSS Reader/1.1',CURLOPT_SSL_VERIFYPEER=>true]);
        $data=curl_exec($ch); $status=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
        return $status===200 && is_string($data) && strlen($data)<2000000 ? $data : '';
    }
    $ctx=stream_context_create(['http'=>['timeout'=>6,'follow_location'=>0,'user_agent'=>'Bombaduz RSS Reader/1.1'],'ssl'=>['verify_peer'=>true,'verify_peer_name'=>true]]);
    return @file_get_contents($url,false,$ctx,0,2000000) ?: '';
}
function football_news($cacheFile=null,$fetch=null,$now=null) {
    $now=$now??time(); $cacheFile=$cacheFile??__DIR__.'/cache/football-v13.json'; $fetch=$fetch??'football_download';
    $cache=json_decode(@file_get_contents($cacheFile)?:'{}',true)?:[];
    $items=$cache['items']??[]; $updated=$cache['updated']??0;
    if ($now-($cache['attempt']??0)>=3600) {
        try {$fresh=football_parse($fetch());} catch (Throwable $ex) {$fresh=[];}
        if ($fresh) {$items=$fresh;$updated=$now;}
        @file_put_contents($cacheFile,json_encode(['items'=>$items,'updated'=>$updated,'attempt'=>$now],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE),LOCK_EX);
    }
    return ['items'=>$items,'updated'=>$updated];
}
