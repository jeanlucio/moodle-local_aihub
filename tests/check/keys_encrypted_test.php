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

namespace local_aihub\check;

use advanced_testcase;
use core\check\result;
use local_aihub\local\secret;

/**
 * Tests for the security check on the stored AI API keys.
 *
 * @package    local_aihub
 * @category   test
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_aihub\check\keys_encrypted
 */
final class keys_encrypted_test extends advanced_testcase {
    /**
     * Makes sure the test site has an encryption key and starts with no stored key.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        if (!\core\encryption::key_exists()) {
            \core\encryption::create_key();
        }
        foreach (['gemini', 'groq', 'deepseek', 'openai'] as $provider) {
            set_config($provider . '_key', '', 'local_aihub');
        }
    }

    /**
     * Nothing stored: OK, saying so.
     */
    public function test_nothing_stored(): void {
        $result = (new keys_encrypted())->get_result();

        $this->assertSame(result::OK, $result->get_status());
        $this->assertSame(get_string('check_keys_none', 'local_aihub'), $result->get_summary());
    }

    /**
     * Everything sealed: OK.
     */
    public function test_everything_sealed(): void {
        set_config('gemini_key', secret::seal('site'), 'local_aihub');
        set_user_preference('local_aihub_groq_key', secret::seal('personal'), $this->getDataGenerator()->create_user()->id);

        $result = (new keys_encrypted())->get_result();

        $this->assertSame(result::OK, $result->get_status());
        $this->assertSame(get_string('check_keys_ok', 'local_aihub'), $result->get_summary());
    }

    /**
     * One personal key in plain text and one site key that cannot be decrypted: a warning with both counts.
     */
    public function test_plain_and_unreadable_keys_warn(): void {
        set_user_preference('local_aihub_groq_key', 'plain-personal', $this->getDataGenerator()->create_user()->id);
        set_config('openai_key', secret::MARKER . 'sodium:broken', 'local_aihub');

        $result = (new keys_encrypted())->get_result();

        $this->assertSame(result::WARNING, $result->get_status());
        $this->assertSame(
            get_string('check_keys_warning', 'local_aihub', (object) ['plain' => 1, 'unreadable' => 1]),
            $result->get_summary()
        );
        $this->assertSame(get_string('check_keys_warning_details', 'local_aihub'), $result->get_details());
    }

    /**
     * The check is named, belongs to the plugin and links to its settings.
     */
    public function test_name_component_and_link(): void {
        $check = new keys_encrypted();

        $this->assertSame('keys_encrypted', $check->get_id());
        $this->assertSame('local_aihub', $check->get_component());
        $this->assertSame(get_string('checkkeys_encrypted', 'local_aihub'), $check->get_name());
        $this->assertStringContainsString('section=local_aihub', $check->get_action_link()->url->out(false));
    }
}
