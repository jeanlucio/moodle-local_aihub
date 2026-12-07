# 🧩 Como os consumidores usam

Um plugin irmão consome o hub através de um guard em runtime e mantém o próprio fallback para `core_ai`:

```php
// Disponibilidade: a opção do próprio curso primeiro, depois as chaves do hub, depois o fallback core_ai.
public static function has_ai(\context $context): bool {
    if (!self::enabled_in_context($context)) {
        return false;                      // "Permitir ferramentas de IA para este curso" está desligada
    }
    if (class_exists(\local_aihub\ai::class) && \local_aihub\ai::is_available()) {
        return true;                       // BYOK via hub
    }
    return self::has_core_ai();            // funciona sem o hub
}

// Geração.
$result = \local_aihub\ai::generate_text(
    '',                    // prompt de sistema (opcional)
    $prompt,               // prompt do usuário
    false,                 // modo JSON
    'your_frankenstyle',   // 4º arg: componente chamador, para o log de uso
    'Rótulo curto'         // 5º arg: o que está sendo gerado, exibido no relatório de admin
);
if ($result['success']) {
    // $result['data'] é texto CRU e não-confiável — valide e passe por format_text().
}
```

**O hub não sabe de que curso vem um pedido**, então não tem como respeitar um curso com a opção
"Permitir ferramentas de IA para este curso" desligada (Moodle 5.1+). Essa checagem cabe ao consumidor, uma vez, antes
de escolher a fonte, e vale para o hub tanto quanto para o `core_ai`: a opção diz se o curso aceita
ferramentas de IA, venham de onde vierem. Pergunte ao core com
`\core_ai\manager::is_action_enabled_in_context($context, \core_ai\aiactions\generate_text::class)`
no contexto do curso ou da atividade, protegido com `method_exists()` (o método não existe no
Moodle 4.5, onde a resposta é sim). Confira tanto onde o botão de IA aparece quanto onde o pedido é
enviado, já que um web service pode ser chamado direto. Uma página que só funciona no contexto do
sistema não precisa da checagem: ali o método sempre responde sim.

O texto devolvido é **cru e não-confiável**: valide sua estrutura e passe por `format_text()` antes de exibir ou persistir.

Duas observações sobre o retorno. O texto gerado fica em **`data`**, e o motivo da falha em
**`message`** — ler o array como objeto devolve `null` sem erro nenhum, o que transforma todo
sucesso num fallback silencioso. E uma chamada pode gerar várias linhas de log: o hub registra
**cada provedor que tentou**, sob o componente e o rótulo que você passou, então uma requisição que
caiu para um segundo provedor aparece duas vezes no relatório, uma com falha e outra com sucesso.
