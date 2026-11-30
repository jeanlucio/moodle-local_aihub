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
 * Tests for the "My AI keys" page renderable.
 *
 * @package    local_aihub
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_aihub\output;

use local_aihub\local\keys;
use local_aihub\local\usage_log;

/**
 * Tests for {@see mykeys}.
 *
 * @package    local_aihub
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_aihub\output\mykeys
 * @covers     \local_aihub\output\renderer
 */
final class mykeys_test extends \advanced_testcase {
    /**
     * The provider rows reflect each provider's personal-key status, with no key values.
     *
     * @return void
     */
    public function test_export_for_template_provider_status(): void {
        global $PAGE;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        keys::save_user_key(keys::PROVIDER_GEMINI, 'personal-gemini');

        $output = $PAGE->get_renderer('core');
        $context = (new mykeys((int) $user->id))->export_for_template($output);

        $providers = [];
        foreach ($context['providers'] as $row) {
            $providers[$row['name']] = $row;
        }

        $this->assertTrue($providers[keys::PROVIDER_GEMINI]['isset']);
        $this->assertFalse($providers[keys::PROVIDER_DEEPSEEK]['isset']);
        $this->assertSame('key_' . keys::PROVIDER_DEEPSEEK, $providers[keys::PROVIDER_DEEPSEEK]['fieldkey']);
        $this->assertSame('remove_' . keys::PROVIDER_DEEPSEEK, $providers[keys::PROVIDER_DEEPSEEK]['fieldremove']);

        // No key value is ever placed in the context, only the configured/not-configured status.
        foreach ($context['providers'] as $row) {
            $this->assertArrayNotHasKey('key', $row);
            $this->assertArrayNotHasKey('value', $row);
        }
    }

    /**
     * The recent usage rows carry the correct provider icon, including a fallback.
     *
     * @return void
     */
    public function test_export_for_template_log_rows_and_icons(): void {
        global $PAGE;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        usage_log::record((int) $user->id, 'local_aiassess', 'Forum review', 'DeepSeek', 'deepseek-flash', true);
        usage_log::record((int) $user->id, 'local_aiassess', 'Unknown source', 'SomeFutureProvider', '', true);

        $output = $PAGE->get_renderer('core');
        $context = (new mykeys((int) $user->id))->export_for_template($output);

        $this->assertTrue($context['loghasrows']);
        $icons = array_column($context['logrows'], 'providericon', 'provider');
        $this->assertSame('fa-search', $icons['DeepSeek']);
        $this->assertSame('fa-cog', $icons['SomeFutureProvider']);
    }

    /**
     * The page renders end to end, with no unresolved string placeholders and no
     * key value written into the markup.
     *
     * @return void
     */
    public function test_template_renders_without_revealing_a_key(): void {
        global $PAGE;
        $this->resetAfterTest();
        $PAGE->set_url('/local/aihub/mykeys.php');
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        set_config('enablepersonalkeys', 1, 'local_aihub');

        keys::save_user_key(keys::PROVIDER_GEMINI, 'supersecretkey');
        usage_log::record((int) $user->id, 'mod_codereview', 'Review', 'Gemini', 'flash', false, 'personal', 'Gemini: down');

        $output = $PAGE->get_renderer('local_aihub');
        $html = $output->render(new mykeys((int) $user->id));

        $this->assertStringNotContainsString('[[', $html);
        $this->assertStringNotContainsString('supersecretkey', $html);
        $this->assertStringContainsString('Gemini: down', $html);
        // The red badge sets its own text colour: Moodle 4.5 gives it dark text, 3:1 on that red.
        $this->assertStringContainsString('badge bg-danger text-white', $html);
    }

    /**
     * A user sees why their own key failed, not just that something happened.
     *
     * @return void
     */
    public function test_log_rows_show_a_failure_reason(): void {
        global $PAGE;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        usage_log::record((int) $user->id, 'mod_codereview', 'Review', 'Gemini', '', false, 'personal', 'Gemini: invalid key');

        $output = $PAGE->get_renderer('core');
        $context = (new mykeys((int) $user->id))->export_for_template($output);

        $row = $context['logrows'][0];
        $this->assertTrue($row['failed']);
        $this->assertSame('Gemini: invalid key', $row['errormessage']);
        $this->assertSame(get_string('report_failed', 'local_aihub'), $row['statuslabel']);
    }

    /**
     * The history says whose key served each request. Without it a teacher who only ever used
     * the site's keys reads "success" as something spent on their own account.
     *
     * @return void
     */
    public function test_log_rows_say_whose_key_was_used(): void {
        global $PAGE;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        usage_log::record((int) $user->id, 'x', 'legacy', 'Gemini', '', true);
        usage_log::record((int) $user->id, 'x', 'site', 'Gemini', '', true, 'site');
        usage_log::record((int) $user->id, 'x', 'mine', 'Gemini', '', true, 'personal');

        $output = $PAGE->get_renderer('core');
        $context = (new mykeys((int) $user->id))->export_for_template($output);

        $byaction = array_column($context['logrows'], 'keysourcelabel', 'description');
        $this->assertSame(get_string('keysource_personal', 'local_aihub'), $byaction['mine']);
        $this->assertSame(get_string('keysource_site', 'local_aihub'), $byaction['site']);
        $this->assertSame('', $byaction['legacy'], 'rows from before the origin was recorded say nothing');
        $this->assertSame(get_string('mykeys_log_keysource', 'local_aihub'), $context['logkeysourcelabel']);
    }

    /**
     * The page carries the provider order: the list shows the effective order, the hidden field
     * carries only what the user saved (nothing for "automatic"), and the button back to automatic is
     * offered only when the user has an order of their own.
     *
     * @return void
     */
    public function test_provider_order_context(): void {
        global $PAGE;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $output = $PAGE->get_renderer('core');

        keys::save_site_provider_order([keys::PROVIDER_OPENAI]);
        $context = (new mykeys((int) $user->id))->export_for_template($output);

        $this->assertSame(
            [keys::PROVIDER_OPENAI, keys::PROVIDER_GEMINI, keys::PROVIDER_GROQ, keys::PROVIDER_DEEPSEEK],
            array_column($context['providerorder']['items'], 'name'),
            'the list shows the order that is in effect'
        );
        $this->assertSame('', $context['providerorder']['inputvalue'], 'automatic sends nothing');
        $this->assertFalse($context['orderhasown']);
        $this->assertSame(get_string('mykeys_providerorder_isauto', 'local_aihub'), $context['orderstatus']);

        keys::save_user_provider_order([keys::PROVIDER_DEEPSEEK, keys::PROVIDER_GROQ], (int) $user->id);
        $context = (new mykeys((int) $user->id))->export_for_template($output);

        $this->assertSame(
            [keys::PROVIDER_DEEPSEEK, keys::PROVIDER_GROQ, keys::PROVIDER_OPENAI, keys::PROVIDER_GEMINI],
            array_column($context['providerorder']['items'], 'name')
        );
        $this->assertSame('deepseek,groq', $context['providerorder']['inputvalue']);
        $this->assertTrue($context['orderhasown']);
        $this->assertSame(get_string('mykeys_providerorder_isown', 'local_aihub'), $context['orderstatus']);
    }

    /**
     * The rendered page has the draggable list, named by its heading, and the hidden field.
     *
     * @return void
     */
    public function test_provider_order_list_is_rendered(): void {
        global $PAGE;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        keys::save_user_provider_order([keys::PROVIDER_GROQ], (int) $user->id);

        $html = $PAGE->get_renderer('local_aihub')->render(new mykeys((int) $user->id));

        $this->assertStringContainsString('id="aihub-providerorder-list"', $html);
        $this->assertStringContainsString('aria-labelledby="aihub-providerorder-label"', $html);
        $this->assertStringContainsString('id="aihub-providerorder-label"', $html);
        $this->assertStringContainsString('name="providerorder" value="groq"', $html);
        $this->assertStringContainsString('name="resetorder"', $html);
        $this->assertSame(4, substr_count($html, 'data-drag-type="move"'), 'one drag handle per provider');
        $this->assertLessThan(strpos($html, 'data-provider="gemini"'), strpos($html, 'data-provider="groq"'));
    }

    /**
     * A user who never chose an order is not offered the way back to it.
     *
     * @return void
     */
    public function test_no_reset_button_without_an_order_of_their_own(): void {
        global $PAGE;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $html = $PAGE->get_renderer('local_aihub')->render(new mykeys((int) $user->id));

        $this->assertStringNotContainsString('name="resetorder"', $html);
        $this->assertStringContainsString('name="providerorder" value=""', $html);
    }

    /**
     * Each provider shows one of three states, a key that cannot be decrypted can still be removed, and no
     * stored value reaches the context or the page.
     *
     * @return void
     */
    public function test_three_states_and_no_value(): void {
        global $PAGE, $OUTPUT;
        $this->resetAfterTest();
        if (!\core\encryption::key_exists()) {
            \core\encryption::create_key();
        }
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        keys::save_user_key(keys::PROVIDER_GEMINI, 'sealed-secret');
        set_user_preference('local_aihub_groq_key', 'plain-secret');
        set_user_preference('local_aihub_deepseek_key', \local_aihub\local\secret::MARKER . 'sodium:broken');

        $context = (new mykeys((int) $user->id))->export_for_template($PAGE->get_renderer('core'));
        $rows = [];
        foreach ($context['providers'] as $row) {
            $rows[$row['name']] = $row;
        }

        $this->assertTrue($rows['gemini']['isset']);
        $this->assertTrue($rows['groq']['isset']);
        $this->assertTrue($rows['deepseek']['unreadable']);
        $this->assertFalse($rows['deepseek']['isset']);
        $this->assertTrue($rows['deepseek']['stored']);
        $this->assertSame(get_string('mykeys_status_unreadable', 'local_aihub'), $rows['deepseek']['statuslabel']);
        $this->assertFalse($rows['openai']['stored']);

        $html = $OUTPUT->render_from_template('local_aihub/mykeys', $context);
        $this->assertStringNotContainsString('secret', $html);
        $this->assertStringContainsString('name="remove_deepseek"', $html);
        $this->assertStringNotContainsString('name="remove_openai"', $html);
        $this->assertStringContainsString(get_string('mykeys_notice', 'local_aihub'), html_entity_decode($html, ENT_QUOTES));
    }

    /**
     * A key that is saved but cannot be used shows the warning, not "Configured", and can be removed.
     *
     * @return void
     */
    public function test_an_unusable_key_shows_the_warning(): void {
        global $PAGE, $OUTPUT;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        set_user_preference('local_aihub_groq_key', 'gsk-ação');

        $context = (new mykeys((int) $user->id))->export_for_template($PAGE->get_renderer('core'));
        $rows = [];
        foreach ($context['providers'] as $row) {
            $rows[$row['name']] = $row;
        }

        $this->assertTrue($rows['groq']['unreadable']);
        $this->assertFalse($rows['groq']['isset']);
        $html = $OUTPUT->render_from_template('local_aihub/mykeys', $context);
        $this->assertStringContainsString(get_string('mykeys_status_unreadable', 'local_aihub'), $html);
        $this->assertStringContainsString('name="remove_groq"', $html);
    }
}
