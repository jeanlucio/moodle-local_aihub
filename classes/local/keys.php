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
 * BYOK key store and resolution for local_aihub.
 *
 * @package    local_aihub
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_aihub\local;

/**
 * Resolves AI API keys for the hub, personal-first then site.
 *
 * This is a pure BYOK store: it knows about personal (per-user, opt-in) keys and
 * site (admin-wide) keys only. It never consults core_ai — that fallback is the
 * responsibility of each consumer plugin.
 *
 * @package    local_aihub
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class keys {
    /** @var int Longest model name kept, the size of the usage log column that later records it. */
    public const MODEL_MAX_LENGTH = 100;

    /** @var string Gemini provider identifier. */
    const PROVIDER_GEMINI = 'gemini';

    /** @var string Groq provider identifier. */
    const PROVIDER_GROQ = 'groq';

    /** @var string DeepSeek provider identifier. */
    const PROVIDER_DEEPSEEK = 'deepseek';

    /** @var string OpenAI-compatible provider identifier. */
    const PROVIDER_OPENAI = 'openai';

    /**
     * @var int Longest API key accepted.
     *
     * A key is stored sealed, which makes it about a third longer, in user_preferences.value (1333 characters): above
     * 947 characters the sealed value no longer fits and the write fails. 900 leaves a margin and still takes long tokens.
     */
    public const MAX_KEY_LENGTH = 900;

    /** @var string[] The personal preferences that only make sense next to a key, removed with the keys. */
    public const PERSONAL_COMPANIONS = ['local_aihub_openai_url', 'local_aihub_openai_model'];

    /**
     * Returns every provider, in the built-in order.
     *
     * Free/fast tiers first (Gemini, Groq), paid last (OpenAI). This is the canonical list and the
     * default order; the order actually used for a request is provider_order(), which puts the
     * user's choice and the site default ahead of it.
     *
     * @return string[]
     */
    public static function providers(): array {
        return [self::PROVIDER_GEMINI, self::PROVIDER_GROQ, self::PROVIDER_DEEPSEEK, self::PROVIDER_OPENAI];
    }

    /**
     * Returns the order in which providers are tried for a user, within one group of keys.
     *
     * The user's own order goes first, then the site's, then whatever is still missing in the
     * built-in order, so every provider appears exactly once and a provider left out of a list is
     * only tried later, never lost. The order never decides which group of keys is tried first:
     * personal keys still come before the site's, and that is resolved by the caller, not here.
     *
     * @param int|null $userid User whose order counts. Defaults to $USER->id; 0 means no user
     *                         (cron), where only the site's order applies.
     * @return string[] Every provider exactly once.
     */
    public static function provider_order(?int $userid = null): array {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        $wanted = $userid > 0 ? self::get_user_provider_order($userid) : [];

        return self::normalize_order(array_merge($wanted, self::get_site_provider_order(), self::providers()));
    }

    /**
     * Reduces a list of providers to the known ones, once each, in the order given.
     *
     * Anything that is not a provider is dropped, so a stale value or a tampered form field cannot
     * put a made-up provider in the list.
     *
     * @param string|string[] $value A list of providers, or the comma separated text it is stored as.
     * @return string[]
     */
    public static function normalize_order(string|array $value): array {
        $items = is_array($value) ? $value : explode(',', $value);

        $order = [];
        foreach ($items as $item) {
            $item = trim((string) $item);
            if (in_array($item, self::providers(), true) && !in_array($item, $order, true)) {
                $order[] = $item;
            }
        }
        return $order;
    }

    /**
     * Returns the order the user chose, or an empty list for "automatic" (the site's order).
     *
     * @param int|null $userid Defaults to $USER->id.
     * @return string[]
     */
    public static function get_user_provider_order(?int $userid = null): array {
        global $USER;

        $userid = $userid ?? (int) $USER->id;

        return self::normalize_order((string) get_user_preferences('local_aihub_providerorder', '', $userid));
    }

    /**
     * Saves the order the user chose. An empty list, or one with no provider in it, clears the choice.
     *
     * @param string|string[] $order The providers, in the order wanted.
     * @param int|null $userid Defaults to $USER->id.
     * @return void
     */
    public static function save_user_provider_order(string|array $order, ?int $userid = null): void {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        $list = self::normalize_order($order);
        if ($list === []) {
            unset_user_preference('local_aihub_providerorder', $userid);
        } else {
            set_user_preference('local_aihub_providerorder', implode(',', $list), $userid);
        }
    }

    /**
     * Returns the order the administrator chose for the site, or an empty list for "automatic".
     *
     * @return string[]
     */
    public static function get_site_provider_order(): array {
        return self::normalize_order((string) get_config('local_aihub', 'providerorder'));
    }

    /**
     * Saves the site's order. An empty list, or one with no provider in it, goes back to automatic.
     *
     * @param string|string[] $order The providers, in the order wanted.
     * @return void
     */
    public static function save_site_provider_order(string|array $order): void {
        $list = self::normalize_order($order);
        set_config('providerorder', implode(',', $list), 'local_aihub');
    }

    /**
     * Returns true when personal keys may be used for the given user.
     *
     * Requires both the site toggle (enablepersonalkeys) and the capability
     * local/aihub:usepersonalkey. Teachers get their role from a course enrolment, whose
     * capabilities never reach the system context, so the capability counts when it is held
     * at the system level or in any course. Without a user, as in cron, there is no personal
     * key to use.
     *
     * @param int|null $userid Defaults to $USER->id.
     * @return bool
     */
    public static function personal_keys_allowed(?int $userid = null): bool {
        global $USER;

        if (!get_config('local_aihub', 'enablepersonalkeys')) {
            return false;
        }
        $userid = $userid ?? (int) $USER->id;
        if ($userid <= 0) {
            return false;
        }
        $capability = 'local/aihub:usepersonalkey';

        if (has_capability($capability, \context_system::instance(), $userid)) {
            return true;
        }

        // Looking through every course is the costly part, and this runs on every AI call and page that offers AI,
        // so its answer is kept for the request. A role given or taken in the same request is seen on the next one.
        $cache = \cache::make_from_params(\cache_store::MODE_REQUEST, 'local_aihub', 'personalkeysincourse');
        $incourse = $cache->get($userid);
        if ($incourse === false) {
            $incourse = (int) !empty(get_user_capability_course($capability, $userid, false, '', '', 1));
            $cache->set($userid, $incourse);
        }

        return (bool) $incourse;
    }

    /**
     * Tells whether a value can be an API key.
     *
     * A key goes into an HTTP header line as it is, so it may only hold visible ASCII characters: a space, a line
     * break or another control character could break the header or add one. Provider keys never need anything else.
     *
     * @param string $key The key.
     * @return bool
     */
    public static function is_valid_key(string $key): bool {
        return (bool) preg_match('/^[\x21-\x7E]{1,' . self::MAX_KEY_LENGTH . '}$/', $key);
    }

    /**
     * Returns the name of the preference that holds a personal key.
     *
     * @param string $provider One of the PROVIDER_* constants.
     * @return string
     */
    public static function personal_key_name(string $provider): string {
        return 'local_aihub_' . $provider . '_key';
    }

    /**
     * Returns the personal (per-user, opt-in) API key for a provider, or '' if unset or unreadable.
     *
     * A key still stored in plain text is encrypted in place on the way, when this process can do it
     * (secret::can_encrypt()): this is how the keys an upgrade could not migrate get migrated.
     *
     * @param string $provider One of the PROVIDER_* constants.
     * @param int|null $userid Defaults to $USER->id.
     * @return string
     */
    public static function get_personal_key(string $provider, ?int $userid = null): string {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        $name = self::personal_key_name($provider);
        $stored = (string) get_user_preferences($name, '', $userid);
        if (secret::is_plain($stored)) {
            $sealed = secret::seal($stored);
            if ($sealed !== $stored) {
                set_user_preference($name, $sealed, $userid);
            }
        }

        // A value that is not a valid key never reaches a request, whatever route stored it.
        $key = secret::open($stored);
        return $key === '' || self::is_valid_key($key) ? $key : '';
    }

    /**
     * Says how a personal key is stored, without changing anything.
     *
     * @param string $provider One of the PROVIDER_* constants.
     * @param int|null $userid Defaults to $USER->id.
     * @return string One of the secret::STATE_* constants.
     */
    public static function personal_key_state(string $provider, ?int $userid = null): string {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        return secret::state((string) get_user_preferences(self::personal_key_name($provider), '', $userid));
    }

    /**
     * Returns the site-wide (admin-configured) API key for a provider, or '' if unset or unreadable.
     *
     * A key still stored in plain text (saved before encryption, or with admin/cli/cfg.php) is encrypted
     * in place on the way, when this process can do it.
     *
     * @param string $provider One of the PROVIDER_* constants.
     * @return string
     */
    public static function get_site_key(string $provider): string {
        $stored = (string) get_config('local_aihub', $provider . '_key');
        if (secret::is_plain($stored)) {
            $sealed = secret::seal($stored);
            if ($sealed !== $stored) {
                set_config($provider . '_key', $sealed, 'local_aihub');
            }
        }

        // A value that is not a valid key (one set with admin/cli/cfg.php, say) never reaches a request.
        $key = secret::open($stored);
        return $key === '' || self::is_valid_key($key) ? $key : '';
    }

    /**
     * Returns the resolved key for a provider: personal first (when allowed), then site.
     *
     * @param string $provider One of the PROVIDER_* constants.
     * @param int|null $userid User whose personal key is checked first. Defaults to $USER->id.
     * @return string
     */
    public static function get_key(string $provider, ?int $userid = null): string {
        if (self::personal_keys_allowed($userid)) {
            $personal = self::get_personal_key($provider, $userid);
            if ($personal !== '') {
                return $personal;
            }
        }
        return self::get_site_key($provider);
    }

    /**
     * Returns true when the user has at least one personal key set (any provider).
     *
     * @param int|null $userid Defaults to $USER->id.
     * @return bool
     */
    public static function has_personal_key(?int $userid = null): bool {
        foreach (self::providers() as $provider) {
            if (self::get_personal_key($provider, $userid) !== '') {
                return true;
            }
        }
        return false;
    }

    /**
     * Returns true when at least one BYOK source is available for the user.
     *
     * Considers personal keys only when personal keys are allowed; otherwise just
     * site keys. core_ai is intentionally not considered here.
     *
     * @param int|null $userid Defaults to $USER->id.
     * @return bool
     */
    public static function has_any_key(?int $userid = null): bool {
        if (self::personal_keys_allowed($userid) && self::has_personal_key($userid)) {
            return true;
        }
        foreach (self::providers() as $provider) {
            if (self::get_site_key($provider) !== '') {
                return true;
            }
        }
        return false;
    }

    /**
     * Returns the configured OpenAI-compatible base URL (site value).
     *
     * @return string
     */
    public static function get_openai_baseurl(): string {
        $url = (string) get_config('local_aihub', 'openai_baseurl');
        if ($url === '') {
            return 'https://api.openai.com/v1';
        }
        return $url;
    }

    /**
     * Returns the configured OpenAI-compatible model name (site value).
     *
     * @return string
     */
    public static function get_openai_model(): string {
        $model = (string) get_config('local_aihub', 'openai_model');
        if ($model === '') {
            return 'gpt-4o-mini';
        }
        return $model;
    }

    /**
     * Returns the personal OpenAI-compatible base URL, or '' if unset.
     *
     * @param int|null $userid Defaults to $USER->id.
     * @return string
     */
    public static function get_personal_openai_url(?int $userid = null): string {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        return (string) get_user_preferences('local_aihub_openai_url', '', $userid);
    }

    /**
     * Returns the personal OpenAI-compatible model name, or '' if unset.
     *
     * @param int|null $userid Defaults to $USER->id.
     * @return string
     */
    public static function get_personal_openai_model(?int $userid = null): string {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        return (string) get_user_preferences('local_aihub_openai_model', '', $userid);
    }

    /**
     * Saves a personal API key as a user preference. Empty value clears it.
     *
     * @param string $provider One of the PROVIDER_* constants.
     * @param string $key The API key value (empty to clear).
     * @param int|null $userid Defaults to $USER->id.
     * @return void
     */
    public static function save_user_key(string $provider, string $key, ?int $userid = null): void {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        $prefname = self::personal_key_name($provider);

        if ($key === '') {
            unset_user_preference($prefname, $userid);
        } else {
            set_user_preference($prefname, secret::seal($key), $userid);
        }
    }

    /**
     * Saves the personal OpenAI-compatible base URL. Empty value clears it.
     *
     * @param string $url The base URL (empty to clear).
     * @param int|null $userid Defaults to $USER->id.
     * @return void
     */
    public static function save_user_openai_url(string $url, ?int $userid = null): void {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        if ($url === '') {
            unset_user_preference('local_aihub_openai_url', $userid);
        } else {
            set_user_preference('local_aihub_openai_url', $url, $userid);
        }
    }

    /**
     * Saves the personal OpenAI-compatible model name. Empty value clears it.
     *
     * @param string $model The model identifier (empty to clear).
     * @param int|null $userid Defaults to $USER->id.
     * @return void
     */
    public static function save_user_openai_model(string $model, ?int $userid = null): void {
        global $USER;

        $userid = $userid ?? (int) $USER->id;
        $model = \core_text::substr($model, 0, self::MODEL_MAX_LENGTH);
        if ($model === '') {
            unset_user_preference('local_aihub_openai_model', $userid);
        } else {
            set_user_preference('local_aihub_openai_model', $model, $userid);
        }
    }

    /**
     * Encrypts every key still stored in plain text: the site keys and every user's personal keys.
     *
     * Never destructive: a value is only replaced once secret::seal() has checked that it decrypts back to
     * the original, and nothing is written when this process cannot encrypt (a command line on a site with
     * no encryption key yet). The personal endpoint and model are not secrets and are left alone.
     *
     * @return int How many values were encrypted.
     */
    public static function migrate_legacy(): int {
        global $DB;

        $count = 0;
        if (!secret::can_encrypt()) {
            return $count;
        }

        foreach (self::providers() as $provider) {
            $stored = (string) get_config('local_aihub', $provider . '_key');
            if (secret::is_plain($stored)) {
                $sealed = secret::seal($stored);
                if ($sealed !== $stored) {
                    set_config($provider . '_key', $sealed, 'local_aihub');
                    $count++;
                }
            }
        }

        $names = array_map([self::class, 'personal_key_name'], self::providers());
        [$insql, $params] = $DB->get_in_or_equal($names, SQL_PARAMS_NAMED);
        $params['marker'] = $DB->sql_like_escape(secret::MARKER) . '%';
        $rows = $DB->get_records_select(
            'user_preferences',
            "name $insql AND value <> '' AND " . $DB->sql_like('value', ':marker', true, true, true),
            $params,
            '',
            'id, userid, name, value'
        );
        // One write per value: each needs its own ciphertext, and set_user_preference() also tells the
        // user's sessions that their preferences changed.
        foreach ($rows as $row) {
            $sealed = secret::seal((string) $row->value);
            if ($sealed !== $row->value) {
                set_user_preference($row->name, $sealed, (int) $row->userid);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Counts the stored keys by how they are stored, for the security check.
     *
     * @return int[] Counts keyed by 'plain', 'sealed' and 'unreadable'. Empty values are not counted.
     */
    public static function storage_report(): array {
        global $DB;

        $values = [];
        foreach (self::providers() as $provider) {
            $values[] = (string) get_config('local_aihub', $provider . '_key');
        }
        $names = array_map([self::class, 'personal_key_name'], self::providers());
        [$insql, $params] = $DB->get_in_or_equal($names);
        $values = array_merge($values, $DB->get_fieldset_select('user_preferences', 'value', "name $insql", $params));

        $report = [secret::STATE_PLAIN => 0, secret::STATE_SEALED => 0, secret::STATE_UNREADABLE => 0];
        foreach ($values as $value) {
            $state = secret::state((string) $value);
            if (isset($report[$state])) {
                $report[$state]++;
            }
        }

        return $report;
    }

    /**
     * Counts the saved personal keys, per provider.
     *
     * @return int[] Count keyed by provider, zero for a provider nobody saved a key for.
     */
    public static function count_personal_keys(): array {
        global $DB;

        $names = array_map([self::class, 'personal_key_name'], self::providers());
        [$insql, $params] = $DB->get_in_or_equal($names, SQL_PARAMS_NAMED);
        $rows = $DB->get_records_sql_menu(
            "SELECT name, COUNT(1)
               FROM {user_preferences}
              WHERE name $insql
           GROUP BY name",
            $params
        );

        $counts = [];
        foreach (self::providers() as $provider) {
            $counts[$provider] = (int) ($rows[self::personal_key_name($provider)] ?? 0);
        }

        return $counts;
    }

    /**
     * Deletes every saved personal key of every user, with the personal endpoint and model.
     *
     * Only the exact preference names are deleted, never a prefix: the same prefix also names the
     * provider order. A new request reloads a user's preferences from the database, but a request
     * already running keeps them in memory and only rechecks after two minutes, against the flag set
     * here (check_user_preferences_loaded()).
     *
     * @return int The number of users whose personal keys were deleted.
     */
    public static function purge_personal_keys(): int {
        global $DB;

        $names = array_merge(array_map([self::class, 'personal_key_name'], self::providers()), self::PERSONAL_COMPANIONS);
        [$insql, $params] = $DB->get_in_or_equal($names, SQL_PARAMS_NAMED);
        $userids = $DB->get_fieldset_select('user_preferences', 'DISTINCT userid', "name $insql", $params);
        if (!$userids) {
            return 0;
        }

        $DB->delete_records_select('user_preferences', "name $insql", $params);
        // One cache flag per user: core has no bulk form of this call.
        foreach ($userids as $userid) {
            mark_user_preferences_changed((int) $userid);
        }

        \local_aihub\event\personal_keys_purged::create([
            'context' => \context_system::instance(),
            'other' => ['users' => count($userids)],
        ])->trigger();

        return count($userids);
    }
}
