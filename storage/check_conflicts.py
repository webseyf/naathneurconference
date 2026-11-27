import re

with open('storage/generate_clean_mysql.py', 'r', encoding='utf-8') as f:
    content = f.read()

# Look for conflicting options like "DEFAULT NULL NOT NULL" or "NOT NULL ... DEFAULT NULL"
conflicts = []
lines = content.split('\n')
for i, line in enumerate(lines):
    l = line.strip().upper()
    if 'NOT NULL' in l and 'DEFAULT NULL' in l:
        conflicts.append((i+1, line))
    if 'AUTO_INCREMENT' in l and 'DEFAULT' in l:
        conflicts.append((i+1, line))

print("Found conflicts:", len(conflicts))
for c in conflicts:
    print(c)

