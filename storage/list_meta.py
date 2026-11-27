import glob
import re

for f in sorted(glob.glob('resources/views/public/**/*.blade.php', recursive=True)):
    with open(f, 'r', encoding='utf-8') as fp:
        txt = fp.read()
    title_m = re.search(r"@section\('title',\s*'([^']+)'\)", txt)
    desc_m = re.search(r"@section\('meta_description',\s*'([^']+)'\)", txt)
    title = title_m.group(1) if title_m else 'DEFAULT'
    desc = desc_m.group(1) if desc_m else 'DEFAULT'
    print(f"{f}:")
    print(f"   Title: {title}")
    print(f"   Desc : {desc}\n")

