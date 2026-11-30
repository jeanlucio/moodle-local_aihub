# 🔐 Security & Privacy

* Personal keys need the site toggle **and** the capability `local/aihub:usepersonalkey`, so an administrator can turn them off for the whole site or for a role.
* **Write-only** personal keys — never returned to the page after saving, even under *Log in as*.
* Keys are stored **encrypted with the site encryption key** (Moodle's `\core\encryption`): site keys in the plugin configuration, personal keys in user preferences. Site keys show "set and encrypted" with an edit button and can no longer be revealed on screen.
* Upgrading from an older version encrypts the keys already stored. If the upgrade runs from the command line on a site that has no encryption key yet, nothing is changed then, and each key is encrypted the first time a page of the site uses it. The command line never creates the encryption key itself.
* A course backup that includes users carries the personal keys **encrypted**; restored on another site, they cannot be read there and show as "saved, but cannot be used — save it again".
* **Moving or restoring the whole site:** take the site encryption key along — `secret/key` in the data directory, or `$CFG->secretdataroot` if set. Copying the whole data directory already does it. Without it the stored keys cannot be read and have to be saved again; nothing else breaks.
* **Site administration → Reports → Security checks** shows how many keys are still unencrypted or cannot be read.
* **Saved personal AI keys** (linked from the personal keys setting): counts the saved keys per provider and deletes them all after a confirmation, with no user or key shown and the deletion recorded in the site log.
* No prompt or AI response is stored. The usage log keeps who asked, which plugin, a short label, provider, model, key tier and outcome, and a scheduled task deletes rows older than the configured retention.
* `require_sesskey()` on the key form; capability `local/aihub:viewusage` on the usage report.
* Privacy API: export and deletion of the usage log and personal preferences (keys appear redacted in the export), with the four external destinations declared.
* The SSRF guard protects the configurable endpoint.
* The provider may be outside your country, and some providers may use the content they receive to improve their services, especially on free plans: check the chosen provider's terms of use and privacy policy.
* Compliance with data-protection laws such as LGPD or GDPR is the responsibility of the institution that runs the site; the hub provides the controls described here.
