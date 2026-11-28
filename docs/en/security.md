# 🔐 Security & Privacy

* Personal keys need the site toggle **and** the capability `local/aihub:usepersonalkey`, so an administrator can turn them off for the whole site or for a role.
* **Write-only** personal keys — never returned to the page after saving, even under *Log in as*.
* Keys are masked on screen, but stored unencrypted in the Moodle database: site keys in the plugin configuration (`admin_setting_configpasswordunmask`), personal keys in user preferences. Keep database backups, and course backups that include users, as protected as the keys themselves.
* No prompt or AI response is stored. The usage log keeps who asked, which plugin, a short label, provider, model, key tier and outcome, and a scheduled task deletes rows older than the configured retention.
* `require_sesskey()` on the key form; capability `local/aihub:viewusage` on the usage report.
* Privacy API: export and deletion of the usage log and personal preferences (keys appear redacted in the export), with the four external destinations declared.
* The SSRF guard protects the configurable endpoint.
* Compliance with data-protection laws such as LGPD or GDPR is the responsibility of the institution that runs the site; the hub provides the controls described here.
