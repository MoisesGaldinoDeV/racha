# Racha L'Oz Bombaduz — MMDinfotech
Portal PHP 8.1+ com MySQL/MariaDB e extensão PDO MySQL. Não requer Composer.

## XAMPP
1. Extraia a pasta racha-blog em htdocs. Inicie Apache e MySQL.
2. Abra http://localhost/phpmyadmin e crie um banco vazio chamado racha_blog (utf8mb4).
3. Confira config.php (host localhost, usuário root, senha vazia são apenas os padrões locais).
4. Abra http://localhost/racha-blog/install.php e crie o usuário e a senha administrativa.
5. Acesse http://localhost/racha-blog/admin.php para cadastrar notícias. O público acessa http://localhost/racha-blog/index.php.

## InfinityFree / hospedagem
1. Crie um banco MySQL no painel da hospedagem. Copie host, nome completo do banco, usuário e senha para config.php. Não use localhost se o painel informar outro host.
2. Envie o conteúdo da pasta racha-blog (inclusive assets e .htaccess) para htdocs pelo FTP ou gerenciador de arquivos.
3. Abra https://SEU-DOMINIO/install.php e crie o administrador. O instalador cria as tabelas; não é necessário importar o SQL manualmente. Alternativamente, importe schema.sql no phpMyAdmin antes de executar o instalador.
4. Após instalação, exclua install.php e schema.sql do servidor. Use HTTPS. Se Options -Indexes causar erro 500, retire apenas essa linha do .htaccess e confira as regras restantes.
5. Painel: /admin.php. Portal: /index.php. Use o phpMyAdmin para exportar backups do banco.

## Recursos e limites
CRUD de publicações, categorias, busca, destaque, rascunho, links de imagem externos, compartilhamento WhatsApp, autenticação administrativa, senhas com hash, CSRF, consultas preparadas e escape de HTML. O público lê sem login. O escudo provisório usa as cores e o nome da referência, sem mascote. Não inclui resultados ao vivo, upload de fotos ou cadastro de leitores. Nenhum conteúdo real foi inventado. Testes de sintaxe PHP realizados; teste de integração MySQL deve ser realizado no ambiente de instalação (driver indisponível no ambiente de geração).

## Atualização 1.1
- Link administrativo removido do menu público. Acesso direto continua em /admin.php.
- Giro esportivo no final da página inicial: até seis manchetes de futebol do RSS do ge, links originais, horários e fonte. Consulta a cada hora quando houver visita; sem cron, API paga ou alteração no banco. Cache preserva últimas manchetes caso a fonte falhe. A pasta cache deve ser gravável pelo PHP e bloqueada para acesso HTTP pela regra .htaccess incluída. Requer SimpleXML e acesso HTTPS externo via cURL ou allow_url_fopen. Se a hospedagem bloquear a consulta, aparece um link direto ao ge. Não há garantia de novas manchetes em determinado horário.
- Para atualizar uma instalação existente, copie bootstrap.php, index.php, football-feed.php, football-section.php, assets/style.css e a pasta cache; atualize também as regras de proteção em .htaccess. Preserve config.php, banco e demais arquivos. Não execute o instalador novamente.

## v1.2 — Upload de mídia
Preserve config.php, uploads/ e o banco ao atualizar. Faça backup antes. A tabela post_videos é criada automaticamente ao salvar ou excluir a primeira publicação (requer CREATE TABLE). No painel, selecione uma foto de capa e/ou um vídeo. Uma foto e um vídeo por publicação; novos arquivos substituem os anteriores. Limites do sistema: foto 5 MB, vídeo 50 MB, sujeitos aos limites PHP e da hospedagem. No XAMPP, configure php.ini (upload_max_filesize=50M, post_max_size=64M) e reinicie Apache se necessário. Em hospedagem compartilhada respeite os limites do provedor. A pasta uploads precisa de permissão de escrita pelo PHP. O vídeo aparece na página individual da notícia. Não execute o instalador novamente.

## Versão 1.3 — notícias externas
Cards responsivos com título, descrição do RSS em texto simples (até 220 caracteres), imagem quando fornecida pelo feed em CDN glbimg.com, data, fonte e link original. Sem descrição, informa a ausência; sem foto, usa a ilustração local. O cache usa um novo arquivo `cache/football-v13.json` e atualiza por visita após uma hora. Preserve `config.php`, `uploads/` e o banco existente ao atualizar. A integração precisa de SimpleXML e acesso HTTPS ao RSS; não exige migração de banco.

## Versão 2.0
Atualização: faça backup do banco e arquivos; copie os novos arquivos preservando config.php e uploads/. Não reinstale. A Central esportiva cria três tabelas adicionais automaticamente; o usuário MySQL precisa de CREATE. Acesse admin.php e o link Central esportiva. Cadastre jogadores, partidas, galeria, patrocinadores e emissoras. Gols, assistências e demais números são informados manualmente. Presença e votação são por sessão de navegador e partida, não são autenticação de atletas; não use como votação oficial. O aniversário completo fica apenas no painel. Rádio: link oficial Jovem Pan por padrão; para áudio dentro do site cadastre URL HTTPS direta de stream autorizada e compatível com HTML5 (MP3/AAC, conforme navegador). Não use URL de página como stream. O portal não retransmite a rádio pelo servidor. PWA requer HTTPS ou localhost, cache apenas de recursos estáticos, instalação depende do navegador. Visitas contam carregamentos, não pessoas únicas. Verifique os limites de upload na hospedagem. Teste MySQL, uploads, RSS e reprodução no servidor real.

## Atualização 2.1 — Rádio integrada
Preserve config.php, uploads e o banco. Substitua os demais arquivos. O player HTML5 aparece na página inicial, com a Jovem Pan FM São Paulo como padrão quando não houver emissoras cadastradas (ou quando o cadastro Jovem Pan estiver sem stream). Na Central esportiva > Rádio, configure uma URL HTTPS direta de áudio MP3/AAC autorizada, não uma página HTML. O endereço padrão foi localizado em um diretório público de streams e não teve reprodução ao vivo confirmada neste ambiente. Confirme a disponibilidade e as condições de uso com a emissora antes da publicação. Caso falhe, o player informa o erro e oferece o link oficial. Não há reprodução automática nem retransmissão pelo servidor. A reprodução não persiste ao navegar para outra página.

## Atualização 2.2 — Rádio no topo
Substitua os arquivos, preservando config.php, uploads e MySQL. A rádio Jovem Pan FM usa o redirecionador HTTPS StreamTheWorld em vez do servidor numerado antigo. Não é necessário alterar o banco. O player é iniciado por clique, tem volume, timeout e link oficial. URLs antigas de servidores numerados cadastradas para Jovem Pan são ignoradas na reprodução; outras URLs HTTPS cadastradas para Jovem Pan são alternativas. Outras emissoras continuam cadastradas na central, mas não aparecem na faixa dedicada. O streaming depende da disponibilidade e autorização da emissora. Teste no navegador; a conexão externa não pôde ser validada neste ambiente. Atualize com Ctrl+F5 se necessário.

## Atualização 2.3
Preserve config.php, uploads/ e o banco de dados. A página inicial exibe até três líderes de gols e assistências (dados acumulados cadastrados) e o vencedor ou empatados na partida mais recente com votos válidos. Sem dados, exibe estado vazio. A rádio padrão é Radio Paradise via widget de terceiros Skywave DX (https://skywavedx.com/widgets); a transmissão não foi validada neste ambiente. Confirme autorização de uso e disponibilidade no navegador. O painel Central esportiva > Rádio aceita uma URL HTTPS de áudio autorizada de outra emissora, que substitui o widget padrão; registros antigos da Jovem Pan são ignorados no topo, não excluídos. O link oficial permanece disponível. Nenhuma migração de banco necessária.

## 2.4 — Votação e galeria
Preserve config.php, uploads e MySQL ao atualizar. Cadastre jogadores e partidas na Central esportiva, abra Gerenciar votação de melhor jogador no painel, escolha partida e pelo menos dois candidatos e abra a votação. Encerrar bloqueia novos votos e revela resultados. Um voto por sessão do navegador, sem garantia de identidade única. Reabrir conserva votos anteriores; alterar candidatos pode excluir votos da contagem exibida. A tabela club_polls é criada automaticamente. A galeria usa os registros já existentes: cadastre fotos individualmente em Gerenciar galeria de fotos; as nove mais recentes aparecem na página inicial. Testes de integração requerem MySQL e navegador.

## 2.5 — Correção de votação
Preserve config.php, uploads e banco existente. Cadastre pelo menos dois jogadores e uma partida. Em polls.php?manage=1 selecione a partida e candidatos, abra a votação e teste em uma janela anônima. O voto é limitado por sessão, não por pessoa. Encerre no painel e confira os resultados. Caso haja erro SQLSTATE, confira as permissões do MySQL e o log PHP. Não reinstale.

## 2.6 — Votação independente
Preserve config.php, uploads e MySQL. No painel de votação, selecione dois ou mais jogadores e informe um título opcional. Não é necessário cadastrar partida. Cada abertura cria uma nova votação; reabrir uma votação existente mantém seus votos. Votações antigas continuam disponíveis. O destaque público usa a última votação encerrada com votos válidos (por ID). Nenhuma nova tabela ou alteração de coluna é necessária. Teste a integração no servidor MySQL.

## Atualização 2.7
Placar público parcial e final, votos e percentuais, limite de um voto por endereço IP por votação usando a chave única existente em club_interactions. O IP não é gravado em texto aberto; utiliza HMAC com segredo derivado da configuração existente. Preserve config.php, uploads e banco. Não altere as credenciais usadas na configuração durante uma votação, pois o identificador depende delas. Votos antigos por sessão são preservados, mas não podem ser associados retroativamente aos IPs; inicie uma nova votação para aplicar o limite integralmente. Redes compartilhadas/CGNAT podem impedir votos de pessoas diferentes, e mudança de IP pode permitir outro voto. Em proxy reverso, configure o servidor para fornecer REMOTE_ADDR confiável; não são aceitos cabeçalhos de IP enviados pelo cliente. Placar atualizado ao carregar a página ou clicar em atualizar.

## Atualização 2.8 — Rádio 98 FM Correio
A faixa superior usa o widget HTTPS disponibilizado em https://radiosnainternet.com.br/radios/radio-98-fm-correio. O player expande ao clicar em Ouvir rádio. Se indisponível, use Abrir transmissão. A reprodução real não foi validada. Somente um cadastro de 98 FM com URL de áudio HTTPS autorizada substitui o widget; demais registros permanecem no banco. Preserve config.php, uploads/ e o banco de dados. Nenhuma migração necessária.

## 2.9 — Panorâmica FM
Remove o iframe anterior. Player HTML5 tenta o endereço HTTPS experimental derivado do endereço HTTP publicado em https://github.com/yunusdgntr/radio-online-json-url/blob/master/Brazil.json. Não foi possível confirmar DNS, TLS ou áudio ao vivo no ambiente de desenvolvimento. O link oficial permanece disponível independentemente do player. Para configurar um streaming HTTPS confirmado pela emissora, cadastre uma rádio com nome Panorâmica FM e URL de streaming na central esportiva administrativa. Não use URL de página HTML. Não é necessário alterar o banco. Preserve config.php e uploads na atualização.

### Atualização 3.0 — rádio dinâmica
Preserve config.php, uploads e o banco. Em Central esportiva > Rádio, o registro mais recente é exibido no topo público, com o nome, URL de áudio HTTPS e página cadastrados. Edite esse registro ou crie outro para trocar a emissora. Sem URL direta, o play é desativado; o link da página permanece disponível. Não há migração de banco. Atualize o navegador após substituir os arquivos. A reprodução depende do servidor externo e da autorização da emissora.

## Atualização 3.1 — remoção da rádio
A rádio foi removida do cabeçalho e da central esportiva administrativa. Os registros antigos permanecem no banco, sem exposição pública. Preserve config.php, uploads/ e o banco. Substitua os arquivos e atualize o navegador. Não é necessária migração.
