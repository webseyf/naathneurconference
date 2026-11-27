with open('resources/views/public/home.blade.php', 'r', encoding='utf-8') as f:
    lines = f.readlines()

btn_block = [
    '        <div class="mt-10 text-center">\n',
    '            <a href="{{ route(\'gallery\') }}" class="btn-gold !py-3.5 !px-8 text-xs uppercase tracking-wider font-bold shadow-md inline-flex items-center gap-2">\n',
    '                <span>View Complete Visual Archive & Official Seals Directory</span>\n',
    '                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>\n',
    '            </a>\n',
    '        </div>\n'
]

indices = []
for i in range(len(lines) - len(btn_block)):
    if lines[i:i+len(btn_block)] == btn_block:
        indices.append(i)

print('Indices of btn_block:', indices)
if len(indices) > 1:
    for idx in reversed(indices[:-1]):
        del lines[idx:idx+len(btn_block)]

with open('resources/views/public/home.blade.php', 'w', encoding='utf-8') as f:
    f.writelines(lines)

print('Cleaned! Exactly', len(indices), 'found, kept 1.')

