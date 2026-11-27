import sqlite3
import os

conn = sqlite3.connect('database/database.sqlite')
cursor = conn.cursor()

cursor.execute("SELECT id, key, value, type, label FROM website_settings WHERE [group] = 'seo' OR key LIKE '%index%' OR key LIKE '%meta%'")
rows = cursor.fetchall()
print("=== SEO SETTINGS IN DATABASE ===")
for r in rows:
    print(r)

print("\n=== .ENV FILE SEO VALUES ===")
if os.path.exists('.env'):
    with open('.env', 'r') as f:
        for line in f:
            if any(k in line.lower() for k in ['seo', 'index', 'app_url', 'robot']):
                print(line.strip())

