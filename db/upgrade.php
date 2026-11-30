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
 * Database upgrade steps.
 *
 * @package    local_aihub
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Applies the schema changes of each released version in turn.
 *
 * @param int $oldversion The version the site is upgrading from.
 * @return bool
 */
function xmldb_local_aihub_upgrade(int $oldversion): bool {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026072800) {
        // Holds why a failed attempt failed. Rows written before this step are all
        // successes, so leaving them null says exactly what happened.
        $table = new xmldb_table('local_aihub_log');
        $field = new xmldb_field('errormessage', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'success');

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(true, 2026072800, 'local', 'aihub');
    }

    if ($oldversion < 2026112900) {
        // Encrypt the keys stored in plain text. Run from the command line on a site that has no encryption
        // key yet, this writes nothing (secret::can_encrypt()); the keys are then encrypted the first time a
        // page of the site uses them.
        local_aihub_upgrade_seal_keys();
        upgrade_plugin_savepoint(true, 2026112900, 'local', 'aihub');
    }

    return true;
}

// The functions below hold the work of single upgrade steps, frozen as it was in the version of that step. An
// upgrade step must not call the plugin's own classes: it runs against the schema of its version but with the
// newest code, so a later change to a class would silently change, or break, what an old step does on a site
// that skips versions. Change a step here only to fix it; give new behaviour a new step.

/**
 * Step 2026112900: seals every API key still stored in plain text, site keys and personal keys.
 *
 * Writes nothing when this process may not encrypt: a command line run as root on a site with no encryption key
 * yet would create a key file the web server cannot read. The keys are then sealed the first time a page uses
 * them. A value is only replaced once its sealed form decrypts back to it. The personal endpoint and model, and
 * the provider order, stay as they are.
 *
 * @return int How many values were sealed.
 */
function local_aihub_upgrade_seal_keys(): int {
    global $CFG, $DB;

    $count = 0;
    $cli = defined('CLI_SCRIPT') && CLI_SCRIPT;
    if (!\core\encryption::key_exists() && (!empty($CFG->nokeygeneration) || $cli)) {
        return $count;
    }

    $providers = ['gemini', 'groq', 'deepseek', 'openai'];
    foreach ($providers as $provider) {
        $stored = (string) get_config('local_aihub', $provider . '_key');
        $sealed = local_aihub_upgrade_seal_v1($stored);
        if ($sealed !== $stored) {
            set_config($provider . '_key', $sealed, 'local_aihub');
            $count++;
        }
    }

    $names = array_map(fn(string $provider): string => 'local_aihub_' . $provider . '_key', $providers);
    [$insql, $params] = $DB->get_in_or_equal($names, SQL_PARAMS_NAMED);
    $params['marker'] = $DB->sql_like_escape('enc:v1:') . '%';
    $rows = $DB->get_records_select(
        'user_preferences',
        "name $insql AND value <> '' AND " . $DB->sql_like('value', ':marker', true, true, true),
        $params,
        '',
        'id, userid, name, value'
    );
    // One write per value: each needs its own ciphertext, and set_user_preference() also tells the user's
    // sessions that their preferences changed.
    foreach ($rows as $row) {
        $sealed = local_aihub_upgrade_seal_v1((string) $row->value);
        if ($sealed !== $row->value) {
            set_user_preference($row->name, $sealed, (int) $row->userid);
            $count++;
        }
    }

    return $count;
}

/**
 * Seals a value in the enc:v1: format, for the 2026112900 step.
 *
 * Returns the value unchanged when it is empty, already sealed, or cannot be sealed and decrypted back.
 *
 * @param string $value The stored value.
 * @return string The value to store.
 */
function local_aihub_upgrade_seal_v1(string $value): string {
    if ($value === '' || str_starts_with($value, 'enc:v1:')) {
        return $value;
    }
    try {
        $encrypted = \core\encryption::encrypt($value);
        return \core\encryption::decrypt($encrypted) === $value ? 'enc:v1:' . $encrypted : $value;
    } catch (\Throwable $e) {
        return $value;
    }
}
