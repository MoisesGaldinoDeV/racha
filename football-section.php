<?php require_once __DIR__.'/football-feed.php'; $football=football_news(); $tz=new DateTimeZone('America/Fortaleza'); ?>
<section class="football-section" aria-labelledby="football-title">
<div class="sectionbar"><div><span class="tag">GIRO ESPORTIVO · NOTÍCIAS EXTERNAS</span><h2 id="football-title">Futebol pelo mundo</h2><p class="muted">Acompanhe as manchetes do ge, com atualização automática.</p></div><a class="button outline" href="https://ge.globo.com/futebol/" target="_blank" rel="noopener noreferrer">Mais notícias ↗</a></div>
<?php if ($football['items']): ?>
<div class="football-grid"><?php foreach ($football['items'] as $item): ?>
<article class="football-card">
<a class="football-cover" href="<?=e($item['url'])?>" target="_blank" rel="noopener noreferrer" tabindex="-1" aria-hidden="true"><img src="<?=e(football_image_url($item['image']??'') ?: 'assets/field.svg')?>" alt="" loading="lazy" referrerpolicy="no-referrer"></a>
<div class="football-content"><div class="football-meta"><span class="tag">⚽ ge · Futebol</span><small><?= $item['date'] ? e((new DateTimeImmutable('@'.$item['date']))->setTimezone($tz)->format('d/m/Y H:i')) : 'Data não informada' ?></small></div>
<h3><a href="<?=e($item['url'])?>" target="_blank" rel="noopener noreferrer"><?=e($item['title'])?></a></h3>
<p class="football-summary"><?=e(($item['summary']??'') ?: 'Resumo não disponibilizado pela fonte. Consulte a notícia original para conferir os detalhes.')?></p>
<a class="football-read" href="<?=e($item['url'])?>" target="_blank" rel="noopener noreferrer">Ler notícia completa <span aria-hidden="true">↗</span></a></div></article>
<?php endforeach; ?></div>
<p class="muted football-note">Última coleta bem-sucedida: <?=e((new DateTimeImmutable('@'.$football['updated']))->setTimezone($tz)->format('d/m/Y H:i'))?>. Títulos, resumos e imagens disponibilizados pela fonte original; imagem ilustrativa quando não houver foto no feed.</p>
<?php else: ?><div class="panel">As manchetes estão temporariamente indisponíveis. <a href="https://ge.globo.com/futebol/" target="_blank" rel="noopener noreferrer">Confira as notícias diretamente no ge ↗</a>.</div><?php endif; ?>
</section>
