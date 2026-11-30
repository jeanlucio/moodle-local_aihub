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
 * English language strings for local_aihub.
 *
 * @package    local_aihub
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihub:usepersonalkey'] = 'Use a personal AI API key';
$string['aihub:viewusage'] = 'View site AI usage';
$string['cachedef_providerhealth'] = 'Providers that failed recently';
$string['check_keys_none'] = 'No AI API key is stored.';
$string['check_keys_ok'] = 'All stored AI API keys are encrypted.';
$string['check_keys_warning'] = 'AI API keys not encrypted yet: {$a->plain}. AI API keys that cannot be decrypted: {$a->unreadable}.';
$string['check_keys_warning_details'] = 'Keys not encrypted yet are encrypted the next time they are used on a page of the site. If the number does not go down, check that the site encryption key file (secret/key in the data directory) exists and can be read by the web server. Keys that cannot be decrypted were saved with a different site encryption key, usually because the database was restored on another server without the secret directory. Their owners need to save them again; site keys are in the plugin settings.';
$string['checkkeys_encrypted'] = 'AI API keys encrypted';
$string['download_csv'] = 'Download CSV';
$string['download_excel'] = 'Download Excel';
$string['emptyresponse'] = 'the provider answered without any text';
$string['emptyresponsewhy'] = 'the provider answered without any text ({$a})';
$string['enablepersonalkeys'] = 'Enable personal API keys';
$string['enablepersonalkeys_desc'] = 'Allow users with the capability to store their own AI API keys.';
$string['endpointblocked'] = 'The endpoint must be an HTTPS address that resolves to a public IP. Plain http, localhost and private networks are not allowed.';
$string['endpointinvalid'] = 'The endpoint is not a valid web address. Use a host name, not an IP address in brackets.';
$string['event_personal_keys_purged'] = 'Personal AI keys deleted';
$string['keyinvalid'] = 'An API key can only contain letters, digits and symbols, with no spaces or line breaks, and be at most {$a} characters long. Nothing was saved.';
$string['keysource_personal'] = 'Your key';
$string['keysource_site'] = 'Site key';
$string['mykeys'] = 'My AI keys';
$string['mykeys_advanced'] = 'Advanced OpenAI-compatible settings';
$string['mykeys_endpointrefused'] = 'Your keys and model were saved, but the endpoint was not. {$a}';
$string['mykeys_intro'] = 'Store your own API keys to use AI features with your personal quota. For security, a saved key is never shown again — leave a field blank to keep the current key.';
$string['mykeys_keyssaved'] = 'Your AI key settings were saved.';
$string['mykeys_log_action'] = 'What was done';
$string['mykeys_log_component'] = 'Requested by';
$string['mykeys_log_date'] = 'Date';
$string['mykeys_log_empty'] = 'No AI requests yet.';
$string['mykeys_log_heading'] = 'Recent AI usage';
$string['mykeys_log_keysource'] = 'Key';
$string['mykeys_log_model'] = 'Model';
$string['mykeys_log_provider'] = 'Provider';
$string['mykeys_notallowed'] = 'Personal AI keys are not enabled for your account.';
$string['mykeys_notice'] = 'Your keys are stored encrypted in Moodle. What you send to an AI feature goes to the chosen provider, which may be outside your country. Some providers may use the content they receive to improve their services, especially on free plans: check the provider\'s terms of use and privacy policy. Do not send personal data about students.';
$string['mykeys_providerorder'] = 'Provider order';
$string['mykeys_providerorder_help'] = 'Drag the providers to choose the order they are tried in, among your own keys and among the site\'s. Your personal keys are still tried before the site\'s.';
$string['mykeys_providerorder_isauto'] = 'You are using the site\'s order.';
$string['mykeys_providerorder_isown'] = 'You chose this order.';
$string['mykeys_remove'] = 'Remove the saved key';
$string['mykeys_replacehint'] = 'Leave blank to keep the current key.';
$string['mykeys_save'] = 'Save';
$string['mykeys_showhide'] = 'Show or hide the key while typing';
$string['mykeys_status_set'] = 'Configured';
$string['mykeys_status_unreadable'] = 'Saved, but cannot be read — save it again';
$string['mykeys_status_unset'] = 'Not configured';
$string['pluginname'] = 'AI Hub';
$string['privacy:metadata:external:deepseek'] = 'When a DeepSeek key resolves, the prompt is sent to the DeepSeek API to generate text.';
$string['privacy:metadata:external:gemini'] = 'When a Gemini key resolves, the prompt is sent to the Google Gemini API to generate text.';
$string['privacy:metadata:external:groq'] = 'When a Groq key resolves, the prompt is sent to the Groq API to generate text.';
$string['privacy:metadata:external:openai'] = 'When an OpenAI-compatible key resolves, the prompt is sent to the configured OpenAI-compatible API to generate text.';
$string['privacy:metadata:external:prompt'] = 'The prompt text submitted for generation.';
$string['privacy:metadata:logtable'] = 'A log of AI generation requests made by the user.';
$string['privacy:metadata:logtable:component'] = 'The plugin that requested the generation.';
$string['privacy:metadata:logtable:description'] = 'A short label of what was generated.';
$string['privacy:metadata:logtable:errormessage'] = 'Why the attempt failed, when it did.';
$string['privacy:metadata:logtable:keysource'] = 'Whether the request used a personal or a site API key.';
$string['privacy:metadata:logtable:model'] = 'The model used for the generation.';
$string['privacy:metadata:logtable:provider'] = 'The provider that served the generation.';
$string['privacy:metadata:logtable:success'] = 'Whether the attempt succeeded.';
$string['privacy:metadata:logtable:timecreated'] = 'The time the request was made.';
$string['privacy:metadata:logtable:userid'] = 'The user who made the request.';
$string['privacy:metadata:preference:deepseek_key'] = 'The personal DeepSeek API key.';
$string['privacy:metadata:preference:gemini_key'] = 'The personal Gemini API key.';
$string['privacy:metadata:preference:groq_key'] = 'The personal Groq API key.';
$string['privacy:metadata:preference:openai_key'] = 'The personal OpenAI-compatible API key.';
$string['privacy:metadata:preference:openai_model'] = 'The personal OpenAI-compatible model name.';
$string['privacy:metadata:preference:openai_url'] = 'The personal OpenAI-compatible base URL.';
$string['privacy:metadata:preference:providerorder'] = 'The order in which the user wants the AI providers to be tried.';
$string['privacy:redacted'] = 'A personal API key is stored (its value is hidden for security).';
$string['provider_deepseek'] = 'DeepSeek';
$string['provider_gemini'] = 'Gemini';
$string['provider_groq'] = 'Groq';
$string['provider_openai'] = 'OpenAI-compatible';
$string['providerorder_intro'] = 'Drag the providers to choose the order they are tried in, within each group of keys (personal keys first, then the site\'s). A provider with no key is skipped, and one that failed recently is tried last for a few minutes. Each user can choose their own order on the My AI keys page.';
$string['providerorder_move'] = 'Move {$a}';
$string['providerorder_nokey'] = 'No site key';
$string['providerorder_reset'] = 'Back to automatic';
$string['providerorder_save'] = 'Save order';
$string['providerorder_saved'] = 'The provider order was saved.';
$string['providerorder_title'] = 'Provider order';
$string['purgekeys_col_count'] = 'Saved keys';
$string['purgekeys_col_provider'] = 'Provider';
$string['purgekeys_confirm'] = 'I understand that this deletes the saved personal keys of every user, with their personal endpoint and model, and cannot be undone.';
$string['purgekeys_done'] = 'The saved personal keys of {$a} users were deleted.';
$string['purgekeys_intro'] = 'Personal AI keys that users saved in the AI Hub, counted per provider. Deleting them removes the keys, the personal endpoint and the model of every user; users can save them again while personal keys are allowed. Keys saved by other plugins are not affected.';
$string['purgekeys_noconfirm'] = 'Tick the confirmation box to delete the keys.';
$string['purgekeys_none'] = 'No personal key is saved in the AI Hub.';
$string['purgekeys_purge'] = 'Delete all saved personal keys';
$string['purgekeys_settings_link'] = 'Change in the plugin settings';
$string['purgekeys_state_off'] = 'Personal keys are turned off: saved keys are not used.';
$string['purgekeys_state_on'] = 'Personal keys are turned on.';
$string['purgekeys_title'] = 'Saved personal AI keys';
$string['report_empty'] = 'No AI requests have used the site keys yet.';
$string['report_errormessage'] = 'Reason';
$string['report_failed'] = 'Failed';
$string['report_filter_all'] = 'All attempts';
$string['report_filter_failures'] = 'Only failures';
$string['report_filter_successes'] = 'Only successes';
$string['report_intro'] = 'AI generation requests served by the site-wide API keys, across all users. One row per provider called, so a request that fell back to another provider appears more than once.';
$string['report_nofailures'] = 'No failed attempts have been recorded.';
$string['report_nosuccesses'] = 'No successful attempts have been recorded.';
$string['report_status'] = 'Status';
$string['report_succeeded'] = 'Succeeded';
$string['report_systemuser'] = 'System';
$string['report_title'] = 'Site AI usage report';
$string['report_unknownuser'] = 'User #{$a}';
$string['report_user'] = 'User';
$string['settings_deepseek_key'] = 'DeepSeek API key';
$string['settings_deepseek_key_desc'] = 'Site-wide API key for DeepSeek.';
$string['settings_failurememory'] = 'Minutes to remember a failing provider';
$string['settings_failurememory_desc'] = 'When a provider times out, is overloaded or refuses the key, it moves to the end of the list for this many minutes, so the next requests do not wait for it again. It is never removed: if every provider is in this state, all of them are still tried. 0 turns this off.';
$string['settings_gemini_key'] = 'Gemini API key';
$string['settings_gemini_key_desc'] = 'Site-wide API key for Google Gemini. Used when a user has no personal key.';
$string['settings_groq_key'] = 'Groq API key';
$string['settings_groq_key_desc'] = 'Site-wide API key for Groq.';
$string['settings_logretentiondays'] = 'Usage log retention (days)';
$string['settings_logretentiondays_desc'] = 'Delete AI usage log entries older than this many days. Set to 0 to keep them indefinitely.';
$string['settings_openai_baseurl'] = 'OpenAI-compatible base URL';
$string['settings_openai_baseurl_desc'] = 'Base URL of an OpenAI-compatible API. Defaults to https://api.openai.com/v1.';
$string['settings_openai_key'] = 'OpenAI-compatible API key';
$string['settings_openai_key_desc'] = 'Site-wide API key for the OpenAI-compatible endpoint.';
$string['settings_openai_model'] = 'OpenAI-compatible model';
$string['settings_openai_model_desc'] = 'Model identifier sent to the OpenAI-compatible API. Defaults to gpt-4o-mini.';
$string['settings_providerorder_link'] = 'The order the providers are tried in is set on a page of its own: {$a}.';
$string['settings_purgekeys_link'] = 'Personal keys saved by users stay stored until removed, even with personal keys turned off: {$a}.';
$string['settings_sitekeys_desc'] = 'These keys are used for any user who has not set a personal key. Leave blank to rely on personal keys or core_ai. They are stored encrypted with the site encryption key. Prompts go to the provider of the key used, which may be outside the country, and some providers may use what they receive to improve their services, especially on free plans: check each provider\'s terms.';
$string['settings_sitekeys_heading'] = 'Site API keys';
$string['task_purge_old_logs'] = 'Purge old AI usage logs';
