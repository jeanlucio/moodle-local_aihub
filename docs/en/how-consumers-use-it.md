# 🧩 How consumers use it

A sibling plugin consumes the hub through a runtime guard and keeps its own `core_ai` fallback:

```php
// Availability: the course's own switch first, then hub keys, then the consumer's core_ai fallback.
public static function has_ai(\context $context): bool {
    if (!self::enabled_in_context($context)) {
        return false;                      // "Allow AI tools for this course" is off
    }
    if (class_exists(\local_aihub\ai::class) && \local_aihub\ai::is_available()) {
        return true;                       // BYOK via the hub
    }
    return self::has_core_ai();            // works without the hub
}

// Generation.
$result = \local_aihub\ai::generate_text(
    '',                    // system prompt (optional)
    $prompt,               // user prompt
    false,                 // JSON mode
    'your_frankenstyle',   // 4th arg: caller component, for the usage log
    'Short label'          // 5th arg: what is being generated, shown in the admin report
);
if ($result['success']) {
    // $result['data'] is RAW, untrusted text — validate and format_text() it.
}
```

**The hub does not know which course a request comes from**, so it cannot honour a course whose
"Allow AI tools for this course" setting is off (Moodle 5.1+). That check belongs to the consumer, once, before it
chooses a source, and it covers the hub as well as `core_ai`: the setting says whether the course
accepts AI tools at all, whoever provides them. Ask core with
`\core_ai\manager::is_action_enabled_in_context($context, \core_ai\aiactions\generate_text::class)`
in the course or activity context, guarded with `method_exists()` (the method does not exist on
Moodle 4.5, where the answer is yes). Check it both where the AI button is shown and where the
request is sent, since a web service can be called directly. A page that only works in the system
context needs no check: the method always answers yes there.

The returned text is **raw and untrusted**: validate its structure and pass it through `format_text()` before displaying or persisting it.

Two notes on the return value. The generated text is under **`data`**, and the reason for a failure
under **`message`** — reading the array as an object returns `null` without erroring, which turns
every success into a silent fallback. And one call can log several rows: the hub records **each
provider it tried**, under the component and label you passed, so a request that fell through to a
second provider appears twice in the report, once failed and once succeeded.
