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

namespace local_aihub\local;

use advanced_testcase;

/**
 * Tests for how the key store encrypts, reads, migrates, counts and deletes the stored keys.
 *
 * @package    local_aihub
 * @category   test
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_aihub\local\keys
 */
final class keys_encryption_test extends advanced_testcase {
    /**
     * Makes sure the test site has an encryption key: the PHPUnit data directory is emptied between tests.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        if (!\core\encryption::key_exists()) {
            \core\encryption::create_key();
        }
    }

    /**
     * Points the encryption key location at an empty directory, as on a site that never had one.
     */
    private function without_key(): void {
        global $CFG;

        $CFG->secretdataroot = make_request_directory();
    }

    /**
     * Reads a preference straight from the database, past every cache.
     *
     * @param int $userid The user.
     * @param string $name The preference.
     * @return string The stored value, '' when absent.
     */
    private function stored_preference(int $userid, string $name): string {
        global $DB;

        return (string) $DB->get_field('user_preferences', 'value', ['userid' => $userid, 'name' => $name]);
    }

    /**
     * A saved personal key is stored sealed: the database never holds it in plain text.
     */
    public function test_saved_personal_key_is_stored_sealed(): void {
        $user = $this->getDataGenerator()->create_user();

        keys::save_user_key(keys::PROVIDER_GEMINI, 'personal-secret', (int) $user->id);

        $stored = $this->stored_preference((int) $user->id, 'local_aihub_gemini_key');
        $this->assertStringStartsWith(secret::MARKER, $stored);
        $this->assertStringNotContainsString('personal-secret', $stored);
        $this->assertSame('personal-secret', keys::get_personal_key(keys::PROVIDER_GEMINI, (int) $user->id));
        $this->assertSame(secret::STATE_SEALED, keys::personal_key_state(keys::PROVIDER_GEMINI, (int) $user->id));
    }

    /**
     * A personal key left in plain text is read, and encrypted in place on the way.
     */
    public function test_legacy_personal_key_is_read_and_encrypted(): void {
        $user = $this->getDataGenerator()->create_user();
        set_user_preference('local_aihub_groq_key', 'legacy-groq', $user->id);

        $this->assertSame('legacy-groq', keys::get_personal_key(keys::PROVIDER_GROQ, (int) $user->id));

        $stored = $this->stored_preference((int) $user->id, 'local_aihub_groq_key');
        $this->assertStringStartsWith(secret::MARKER, $stored);
        $this->assertSame('legacy-groq', secret::open($stored));
    }

    /**
     * On a command line with no encryption key, a legacy key is read and left as it is.
     */
    public function test_legacy_key_without_an_encryption_key_is_read_and_left_alone(): void {
        $user = $this->getDataGenerator()->create_user();
        set_user_preference('local_aihub_groq_key', 'legacy-groq', $user->id);
        set_config('groq_key', 'legacy-site', 'local_aihub');
        $this->without_key();

        $this->assertSame('legacy-groq', keys::get_personal_key(keys::PROVIDER_GROQ, (int) $user->id));
        $this->assertSame('legacy-site', keys::get_site_key(keys::PROVIDER_GROQ));
        $this->assertSame('legacy-groq', $this->stored_preference((int) $user->id, 'local_aihub_groq_key'));
        $this->assertSame('legacy-site', get_config('local_aihub', 'groq_key'));
    }

    /**
     * A personal key that cannot be decrypted is no key: empty, reported as unreadable, not counted.
     */
    public function test_unreadable_personal_key_counts_as_none(): void {
        $user = $this->getDataGenerator()->create_user();
        set_user_preference('local_aihub_gemini_key', secret::MARKER . 'sodium:broken', $user->id);

        $this->assertSame('', keys::get_personal_key(keys::PROVIDER_GEMINI, (int) $user->id));
        $this->assertSame(secret::STATE_UNREADABLE, keys::personal_key_state(keys::PROVIDER_GEMINI, (int) $user->id));
        $this->assertFalse(keys::has_personal_key((int) $user->id));
        // Never deleted on its own: a restored key file would make it readable again.
        $this->assertSame(secret::MARKER . 'sodium:broken', $this->stored_preference((int) $user->id, 'local_aihub_gemini_key'));
    }

    /**
     * The site key: legacy read and encrypted in place; unreadable gives no key.
     */
    public function test_site_key_legacy_and_unreadable(): void {
        set_config('deepseek_key', 'legacy-site-deepseek', 'local_aihub');
        $this->assertSame('legacy-site-deepseek', keys::get_site_key(keys::PROVIDER_DEEPSEEK));
        $this->assertStringStartsWith(secret::MARKER, get_config('local_aihub', 'deepseek_key'));

        set_config('openai_key', secret::MARKER . 'sodium:broken', 'local_aihub');
        $this->assertSame('', keys::get_site_key(keys::PROVIDER_OPENAI));
    }

    /**
     * The migration seals every plain key, site and personal, counts them, and repeats as a no-op. The
     * endpoint, the model, the provider order and other plugins' preferences are left alone.
     */
    public function test_migrate_legacy(): void {
        $user = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        set_config('gemini_key', 'site-gemini', 'local_aihub');
        set_config('groq_key', '', 'local_aihub');
        set_user_preference('local_aihub_gemini_key', 'user-gemini', $user->id);
        set_user_preference('local_aihub_openai_key', 'other-openai', $other->id);
        set_user_preference('local_aihub_deepseek_key', secret::MARKER . 'sodium:broken', $other->id);
        set_user_preference('local_aihub_openai_url', 'https://example.com/v1', $user->id);
        set_user_preference('local_aihub_openai_model', 'model-x', $user->id);
        set_user_preference('local_aihub_providerorder', 'groq,gemini', $user->id);
        set_user_preference('block_playerhud_gemini_key', 'not-ours', $user->id);

        $this->assertSame(3, keys::migrate_legacy());
        $this->assertSame(0, keys::migrate_legacy());

        $this->assertSame('site-gemini', secret::open(get_config('local_aihub', 'gemini_key')));
        $this->assertSame('', get_config('local_aihub', 'groq_key'));
        $this->assertSame('user-gemini', secret::open($this->stored_preference((int) $user->id, 'local_aihub_gemini_key')));
        $this->assertSame('other-openai', secret::open($this->stored_preference((int) $other->id, 'local_aihub_openai_key')));
        $this->assertSame(secret::MARKER . 'sodium:broken', $this->stored_preference((int) $other->id, 'local_aihub_deepseek_key'));
        $this->assertSame('https://example.com/v1', $this->stored_preference((int) $user->id, 'local_aihub_openai_url'));
        $this->assertSame('model-x', $this->stored_preference((int) $user->id, 'local_aihub_openai_model'));
        $this->assertSame('groq,gemini', $this->stored_preference((int) $user->id, 'local_aihub_providerorder'));
        $this->assertSame('not-ours', $this->stored_preference((int) $user->id, 'block_playerhud_gemini_key'));
    }

    /**
     * On a command line with no encryption key, the migration writes nothing.
     */
    public function test_migrate_legacy_without_an_encryption_key_writes_nothing(): void {
        $user = $this->getDataGenerator()->create_user();
        set_config('gemini_key', 'site-gemini', 'local_aihub');
        set_user_preference('local_aihub_gemini_key', 'user-gemini', $user->id);
        $this->without_key();

        $this->assertSame(0, keys::migrate_legacy());
        $this->assertSame('site-gemini', get_config('local_aihub', 'gemini_key'));
        $this->assertSame('user-gemini', $this->stored_preference((int) $user->id, 'local_aihub_gemini_key'));
    }

    /**
     * The storage report counts site and personal keys by state, and ignores empty values and other
     * preferences.
     */
    public function test_storage_report(): void {
        $user = $this->getDataGenerator()->create_user();
        set_config('gemini_key', 'plain-site', 'local_aihub');
        set_config('groq_key', secret::seal('sealed-site'), 'local_aihub');
        set_config('deepseek_key', '', 'local_aihub');
        set_user_preference('local_aihub_openai_key', secret::MARKER . 'sodium:broken', $user->id);
        set_user_preference('local_aihub_gemini_key', secret::seal('sealed-personal'), $user->id);
        set_user_preference('local_aihub_openai_url', 'https://example.com/v1', $user->id);

        $this->assertSame(
            [secret::STATE_PLAIN => 1, secret::STATE_SEALED => 2, secret::STATE_UNREADABLE => 1],
            keys::storage_report()
        );
    }
}
