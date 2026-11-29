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
 * Administrator's page to review and delete the personal AI keys saved in the AI Hub.
 *
 * @package    local_aihub
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use core\output\notification;
use local_aihub\local\keys;

require(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

// Checks login and moodle/site:config, the capability the page is registered with.
admin_externalpage_setup('local_aihub_purgekeys');

$pageurl = new moodle_url('/local/aihub/purgekeys.php');

if (optional_param('action', '', PARAM_ALPHA) === 'purge') {
    require_sesskey();
    if (!optional_param('confirm', 0, PARAM_BOOL)) {
        redirect($pageurl, get_string('purgekeys_noconfirm', 'local_aihub'), null, notification::NOTIFY_WARNING);
    }
    $users = keys::purge_personal_keys();
    redirect($pageurl, get_string('purgekeys_done', 'local_aihub', $users), null, notification::NOTIFY_SUCCESS);
}

$rows = [];
$total = 0;
foreach (keys::count_personal_keys() as $provider => $count) {
    $rows[] = ['provider' => get_string('provider_' . $provider, 'local_aihub'), 'count' => $count];
    $total += $count;
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('purgekeys_title', 'local_aihub'));
echo $OUTPUT->render_from_template('local_aihub/admin_purgekeys', [
    'rows' => $rows,
    'has_keys' => $total > 0,
    'enabled' => (bool) get_config('local_aihub', 'enablepersonalkeys'),
    'action_url' => $pageurl->out(false),
    'settings_url' => (new moodle_url('/admin/settings.php', ['section' => 'local_aihub']))->out(false),
    'sesskey' => sesskey(),
]);
echo $OUTPUT->footer();
