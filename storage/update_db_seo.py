import sqlite3

conn = sqlite3.connect('database/database.sqlite')
c = conn.cursor()
c.execute("UPDATE website_settings SET value = '1' WHERE key = 'indexing_enabled'")

for k, label in [('google_site_verification', 'Google Search Console Verification Code'), ('bing_site_verification', 'Bing Webmaster Tools Verification Code')]:
    c.execute("SELECT id FROM website_settings WHERE key = ?", (k,))
    if not c.fetchone():
        c.execute("INSERT INTO website_settings (key, value, [group], type, label, created_at, updated_at) VALUES (?, '', 'seo', 'text', ?, datetime('now'), datetime('now'))", (k, label))
        print(f"Inserted setting: {k}")

conn.commit()
print("Database website_settings verified and committed!")

