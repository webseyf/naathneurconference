import sqlite3

conn = sqlite3.connect('database/database.sqlite')
cursor = conn.cursor()
cursor.execute("SELECT name FROM sqlite_master WHERE type='table'")
tables = [r[0] for r in cursor.fetchall()]
print("Tables:", tables)

for t in tables:
    if 'lead' in t or 'member' in t or 'offic' in t or 'user' in t:
        print(f"\n--- {t} ---")
        cursor.execute(f"PRAGMA table_info({t})")
        print("Columns:", [col[1] for col in cursor.fetchall()])
        cursor.execute(f"SELECT * FROM {t} LIMIT 5")
        for r in cursor.fetchall():
            print(r)

