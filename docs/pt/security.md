# 🔐 Segurança e Privacidade

* Chaves pessoais exigem o toggle de site **e** a capability `local/aihub:usepersonalkey`, então o administrador pode desligá-las para o site inteiro ou para um papel.
* Chaves pessoais **write-only** — nunca devolvidas à página após salvas, mesmo sob *Entrar como*.
* As chaves são mascaradas na tela, mas guardadas sem criptografia no banco do Moodle: as do site na configuração do plugin (`admin_setting_configpasswordunmask`), as pessoais nas preferências do usuário. Proteja os backups do banco, e os backups de curso que incluem usuários, como se fossem as próprias chaves.
* Nenhum prompt nem resposta da IA é guardado. O log de uso registra quem pediu, qual plugin, um rótulo curto, provedor, modelo, nível da chave e resultado, e uma tarefa agendada apaga as linhas mais antigas que a retenção configurada.
* `require_sesskey()` no formulário de chaves; capability `local/aihub:viewusage` no relatório de uso.
* Privacy API: exportação e exclusão do log de uso e das preferências pessoais (as chaves aparecem ocultadas na exportação), com os quatro destinos externos declarados.
* O guard SSRF protege o endpoint configurável.
* A conformidade com leis de proteção de dados, como a LGPD ou o GDPR, é responsabilidade da instituição que opera o site; a Central de IA oferece os controles descritos aqui.
