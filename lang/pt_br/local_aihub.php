<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Brazilian Portuguese language strings for local_aihub.
 *
 * @package    local_aihub
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihub:usepersonalkey'] = 'Usar uma chave de API de IA pessoal';
$string['aihub:viewusage'] = 'Ver o uso de IA do site';
$string['cachedef_providerhealth'] = 'Provedores que falharam recentemente';
$string['check_keys_none'] = 'Nenhuma chave de API de IA está armazenada.';
$string['check_keys_ok'] = 'Todas as chaves de API de IA armazenadas estão criptografadas.';
$string['check_keys_warning'] = 'Chaves de API de IA ainda não criptografadas: {$a->plain}. Chaves de API de IA que não podem ser descriptografadas: {$a->unreadable}.';
$string['check_keys_warning_details'] = 'As chaves ainda não criptografadas serão criptografadas no próximo uso numa página do site. Se o número não diminuir, confira se o arquivo da chave de criptografia do site (secret/key, no diretório de dados) existe e pode ser lido pelo servidor web. As chaves que não podem ser descriptografadas foram salvas com outra chave de criptografia do site, em geral porque o banco foi restaurado em outro servidor sem o diretório secret. Os donos precisam salvá-las de novo; as chaves do site ficam nas configurações do plugin.';
$string['checkkeys_encrypted'] = 'Chaves de API de IA criptografadas';
$string['download_csv'] = 'Baixar CSV';
$string['download_excel'] = 'Baixar Excel';
$string['emptyresponse'] = 'o provedor respondeu sem nenhum texto';
$string['emptyresponsewhy'] = 'o provedor respondeu sem nenhum texto ({$a})';
$string['enablepersonalkeys'] = 'Habilitar chaves de API pessoais';
$string['enablepersonalkeys_desc'] = 'Permite que usuários com a capacidade guardem suas próprias chaves de API de IA.';
$string['endpointblocked'] = 'O endpoint deve ser um endereço HTTPS que resolva para um IP público. http simples, localhost e redes privadas não são permitidos.';
$string['endpointinvalid'] = 'O endpoint não é um endereço web válido. Use um nome de domínio, não um endereço IP entre colchetes.';
$string['event_personal_keys_purged'] = 'Chaves de IA pessoais apagadas';
$string['keyinvalid'] = 'Uma chave de API só pode ter letras, números e símbolos, sem espaços nem quebras de linha, e no máximo {$a} caracteres. Nada foi salvo.';
$string['keysource_personal'] = 'Sua chave';
$string['keysource_site'] = 'Chave do site';
$string['mykeys'] = 'Minhas chaves de IA';
$string['mykeys_advanced'] = 'Configurações avançadas compatíveis com OpenAI';
$string['mykeys_endpointrefused'] = 'Suas chaves e o modelo foram salvos, mas o endpoint não. {$a}';
$string['mykeys_intro'] = 'Guarde suas próprias chaves de API para usar recursos de IA com sua cota pessoal. Por segurança, uma chave salva nunca é exibida novamente — deixe um campo em branco para manter a chave atual.';
$string['mykeys_keyssaved'] = 'Suas configurações de chave de IA foram salvas.';
$string['mykeys_log_action'] = 'O que foi feito';
$string['mykeys_log_component'] = 'Solicitado por';
$string['mykeys_log_date'] = 'Data';
$string['mykeys_log_empty'] = 'Nenhuma requisição de IA ainda.';
$string['mykeys_log_heading'] = 'Uso recente de IA';
$string['mykeys_log_keysource'] = 'Chave';
$string['mykeys_log_model'] = 'Modelo';
$string['mykeys_log_provider'] = 'Provedor';
$string['mykeys_notallowed'] = 'Chaves de IA pessoais não estão habilitadas para a sua conta.';
$string['mykeys_notice'] = 'Suas chaves ficam guardadas criptografadas no Moodle. O que você envia a um recurso de IA vai para o provedor escolhido, que pode estar fora do Brasil. Alguns provedores podem usar o conteúdo recebido para melhorar seus serviços, especialmente em planos gratuitos: consulte os termos de uso e a política de privacidade do provedor. Não envie dados pessoais de estudantes.';
$string['mykeys_providerorder'] = 'Ordem dos provedores';
$string['mykeys_providerorder_help'] = 'Arraste os provedores para escolher a ordem em que são tentados, entre as suas chaves e entre as do site. Suas chaves pessoais continuam sendo tentadas antes das do site.';
$string['mykeys_providerorder_isauto'] = 'Você está usando a ordem do site.';
$string['mykeys_providerorder_isown'] = 'Você escolheu esta ordem.';
$string['mykeys_remove'] = 'Remover a chave salva';
$string['mykeys_replacehint'] = 'Deixe em branco para manter a chave atual.';
$string['mykeys_save'] = 'Salvar';
$string['mykeys_showhide'] = 'Mostrar ou ocultar a chave enquanto digita';
$string['mykeys_status_set'] = 'Configurada';
$string['mykeys_status_unreadable'] = 'Salva, mas não pode ser usada — salve de novo';
$string['mykeys_status_unset'] = 'Não configurada';
$string['pluginname'] = 'Central de IA';
$string['privacy:metadata:external:deepseek'] = 'Quando uma chave DeepSeek é resolvida, o prompt é enviado à API DeepSeek para gerar texto.';
$string['privacy:metadata:external:gemini'] = 'Quando uma chave Gemini é resolvida, o prompt é enviado à API Google Gemini para gerar texto.';
$string['privacy:metadata:external:groq'] = 'Quando uma chave Groq é resolvida, o prompt é enviado à API Groq para gerar texto.';
$string['privacy:metadata:external:openai'] = 'Quando uma chave compatível com OpenAI é resolvida, o prompt é enviado à API compatível com OpenAI configurada para gerar texto.';
$string['privacy:metadata:external:prompt'] = 'O texto do prompt enviado para geração.';
$string['privacy:metadata:logtable'] = 'Um registro das requisições de geração de IA feitas pelo usuário.';
$string['privacy:metadata:logtable:component'] = 'O plugin que solicitou a geração.';
$string['privacy:metadata:logtable:description'] = 'Um rótulo curto do que foi gerado.';
$string['privacy:metadata:logtable:errormessage'] = 'O motivo da falha, quando houve.';
$string['privacy:metadata:logtable:keysource'] = 'Se a requisição usou uma chave de API pessoal ou do site.';
$string['privacy:metadata:logtable:model'] = 'O modelo usado na geração.';
$string['privacy:metadata:logtable:provider'] = 'O provedor que atendeu a geração.';
$string['privacy:metadata:logtable:success'] = 'Se a tentativa teve sucesso.';
$string['privacy:metadata:logtable:timecreated'] = 'O momento em que a requisição foi feita.';
$string['privacy:metadata:logtable:userid'] = 'O usuário que fez a requisição.';
$string['privacy:metadata:preference:deepseek_key'] = 'A chave de API DeepSeek pessoal.';
$string['privacy:metadata:preference:gemini_key'] = 'A chave de API Gemini pessoal.';
$string['privacy:metadata:preference:groq_key'] = 'A chave de API Groq pessoal.';
$string['privacy:metadata:preference:openai_key'] = 'A chave de API compatível com OpenAI pessoal.';
$string['privacy:metadata:preference:openai_model'] = 'O nome do modelo compatível com OpenAI pessoal.';
$string['privacy:metadata:preference:openai_url'] = 'A URL base compatível com OpenAI pessoal.';
$string['privacy:metadata:preference:providerorder'] = 'A ordem em que o usuário quer que os provedores de IA sejam tentados.';
$string['privacy:redacted'] = 'Uma chave de API pessoal está armazenada (o valor é ocultado por segurança).';
$string['provider_deepseek'] = 'DeepSeek';
$string['provider_gemini'] = 'Gemini';
$string['provider_groq'] = 'Groq';
$string['provider_openai'] = 'Compatível com OpenAI';
$string['providerorder_intro'] = 'Arraste os provedores para escolher a ordem em que são tentados, dentro de cada grupo de chaves (primeiro as pessoais, depois as do site). Um provedor sem chave é pulado, e um que falhou recentemente é tentado por último por alguns minutos. Cada usuário pode escolher a sua própria ordem na página Minhas chaves de IA.';
$string['providerorder_move'] = 'Mover {$a}';
$string['providerorder_nokey'] = 'Sem chave do site';
$string['providerorder_reset'] = 'Voltar ao automático';
$string['providerorder_save'] = 'Salvar ordem';
$string['providerorder_saved'] = 'A ordem dos provedores foi salva.';
$string['providerorder_title'] = 'Ordem dos provedores';
$string['purgekeys_col_count'] = 'Chaves salvas';
$string['purgekeys_col_provider'] = 'Provedor';
$string['purgekeys_confirm'] = 'Entendo que isso apaga as chaves pessoais salvas de todos os usuários, junto com o endereço e o modelo pessoais, e não pode ser desfeito.';
$string['purgekeys_done'] = 'As chaves pessoais salvas de {$a} usuários foram apagadas.';
$string['purgekeys_intro'] = 'Chaves de IA pessoais que os usuários salvaram na Central de IA, contadas por provedor. Apagá-las remove as chaves, o endereço e o modelo pessoais de todos os usuários; eles podem salvá-las de novo enquanto as chaves pessoais estiverem permitidas. As chaves salvas por outros plugins não são afetadas.';
$string['purgekeys_noconfirm'] = 'Marque a caixa de confirmação para apagar as chaves.';
$string['purgekeys_none'] = 'Nenhuma chave pessoal está salva na Central de IA.';
$string['purgekeys_purge'] = 'Apagar todas as chaves pessoais salvas';
$string['purgekeys_settings_link'] = 'Alterar nas configurações do plugin';
$string['purgekeys_state_off'] = 'As chaves pessoais estão desligadas: as chaves salvas não são usadas.';
$string['purgekeys_state_on'] = 'As chaves pessoais estão ligadas.';
$string['purgekeys_title'] = 'Chaves de IA pessoais salvas';
$string['report_empty'] = 'Nenhuma requisição de IA usou as chaves do site ainda.';
$string['report_errormessage'] = 'Motivo';
$string['report_failed'] = 'Falhou';
$string['report_filter_all'] = 'Todas as tentativas';
$string['report_filter_failures'] = 'Somente falhas';
$string['report_filter_successes'] = 'Somente sucessos';
$string['report_intro'] = 'Requisições de geração de IA atendidas pelas chaves de API do site, de todos os usuários. Uma linha por provedor chamado, então uma requisição que caiu para outro provedor aparece mais de uma vez.';
$string['report_nofailures'] = 'Nenhuma tentativa com falha foi registrada.';
$string['report_nosuccesses'] = 'Nenhuma tentativa com sucesso foi registrada.';
$string['report_status'] = 'Situação';
$string['report_succeeded'] = 'Sucesso';
$string['report_systemuser'] = 'Sistema';
$string['report_title'] = 'Relatório de uso de IA do site';
$string['report_unknownuser'] = 'Usuário #{$a}';
$string['report_user'] = 'Usuário';
$string['settings_deepseek_key'] = 'Chave de API DeepSeek';
$string['settings_deepseek_key_desc'] = 'Chave de API de todo o site para o DeepSeek.';
$string['settings_failurememory'] = 'Minutos para lembrar de um provedor com falha';
$string['settings_failurememory_desc'] = 'Quando um provedor esgota o tempo, está sobrecarregado ou recusa a chave, ele vai para o fim da fila por este número de minutos, para as próximas chamadas não esperarem por ele de novo. Ele nunca é removido: se todos estiverem nesse estado, todos continuam sendo tentados. 0 desliga.';
$string['settings_gemini_key'] = 'Chave de API Gemini';
$string['settings_gemini_key_desc'] = 'Chave de API de todo o site para o Google Gemini. Usada quando o usuário não tem chave pessoal.';
$string['settings_groq_key'] = 'Chave de API Groq';
$string['settings_groq_key_desc'] = 'Chave de API de todo o site para o Groq.';
$string['settings_logretentiondays'] = 'Retenção do log de uso (dias)';
$string['settings_logretentiondays_desc'] = 'Apaga entradas do log de uso de IA mais antigas que esta quantidade de dias. Use 0 para mantê-las indefinidamente.';
$string['settings_openai_baseurl'] = 'URL base compatível com OpenAI';
$string['settings_openai_baseurl_desc'] = 'URL base de uma API compatível com OpenAI. Padrão: https://api.openai.com/v1.';
$string['settings_openai_key'] = 'Chave de API compatível com OpenAI';
$string['settings_openai_key_desc'] = 'Chave de API de todo o site para o endpoint compatível com OpenAI.';
$string['settings_openai_model'] = 'Modelo compatível com OpenAI';
$string['settings_openai_model_desc'] = 'Identificador do modelo enviado à API compatível com OpenAI. Padrão: gpt-4o-mini.';
$string['settings_providerorder_link'] = 'A ordem em que os provedores são tentados é definida em uma página própria: {$a}.';
$string['settings_purgekeys_link'] = 'As chaves pessoais salvas pelos usuários ficam guardadas até serem removidas, mesmo com as chaves pessoais desligadas: {$a}.';
$string['settings_sitekeys_desc'] = 'Estas chaves são usadas para qualquer usuário que não tenha definido uma chave pessoal. Deixe em branco para depender de chaves pessoais ou do core_ai. Ficam armazenadas criptografadas com a chave de criptografia do site. Os prompts vão para o provedor da chave usada, que pode estar fora do país, e alguns provedores podem usar o que recebem para melhorar seus serviços, especialmente em planos gratuitos: consulte os termos de cada provedor.';
$string['settings_sitekeys_heading'] = 'Chaves de API do site';
$string['task_purge_old_logs'] = 'Limpar registros antigos de uso de IA';
