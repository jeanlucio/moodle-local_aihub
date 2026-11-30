# 🔐 Segurança e Privacidade

* Chaves pessoais exigem o toggle de site **e** a capability `local/aihub:usepersonalkey`, então o administrador pode desligá-las para o site inteiro ou para um papel.
* Chaves pessoais **write-only** — nunca devolvidas à página após salvas, mesmo sob *Entrar como*.
* As chaves ficam guardadas **criptografadas com a chave de criptografia do site** (`\core\encryption` do Moodle): as do site na configuração do plugin, as pessoais nas preferências do usuário. As chaves do site mostram "(Definido e criptografado)" com um botão de editar e não podem mais ser reveladas na tela.
* A atualização a partir de uma versão anterior criptografa as chaves já guardadas. Se o upgrade rodar pela linha de comando num site que ainda não tem chave de criptografia, nada muda nesse momento, e cada chave é criptografada na primeira vez que uma página do site a usa. A linha de comando nunca cria a chave de criptografia.
* Um backup de curso que inclui usuários leva as chaves pessoais **criptografadas**; restauradas em outro site, elas não podem ser lidas lá e aparecem como "Salva, mas não pode ser usada — salve de novo".
* **Ao mover ou restaurar o site inteiro**, leve junto a chave de criptografia do site: `secret/key` no diretório de dados, ou `$CFG->secretdataroot`, se definido. Copiar o diretório de dados inteiro já faz isso. Sem ela, as chaves guardadas não podem ser lidas e precisam ser salvas de novo; nada mais quebra.
* **Administração do site → Relatórios → Verificações de segurança** mostra quantas chaves ainda não estão criptografadas ou não podem ser lidas.
* **Chaves de IA pessoais salvas** (link na configuração das chaves pessoais): conta as chaves salvas por provedor e apaga todas depois de uma confirmação, sem mostrar usuário nem chave e com a exclusão registrada no log do site.
* Nenhum prompt nem resposta da IA é guardado. O log de uso registra quem pediu, qual plugin, um rótulo curto, provedor, modelo, nível da chave e resultado, e uma tarefa agendada apaga as linhas mais antigas que a retenção configurada.
* `require_sesskey()` no formulário de chaves; capability `local/aihub:viewusage` no relatório de uso.
* Privacy API: exportação e exclusão do log de uso e das preferências pessoais (as chaves aparecem ocultadas na exportação), com os quatro destinos externos declarados.
* O guard SSRF protege o endpoint configurável.
* O provedor pode estar fora do Brasil, e alguns provedores podem usar o conteúdo recebido para melhorar seus serviços, especialmente em planos gratuitos: consulte os termos de uso e a política de privacidade do provedor escolhido.
* A conformidade com leis de proteção de dados, como a LGPD ou o GDPR, é responsabilidade da instituição que opera o site; a Central de IA oferece os controles descritos aqui.
