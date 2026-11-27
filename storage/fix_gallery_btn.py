with open('resources/views/public/home.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

target_str = """        <div class="mt-10 text-center">
            <a href="{{ route('gallery') }}" class="btn-gold !py-3.5 !px-8 text-xs uppercase tracking-wider font-bold shadow-md inline-flex items-center gap-2">
                <span>View Complete Visual Archive & Official Seals Directory</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
"""

print('Occurrences of button:', content.count(target_str))
content_clean = content.replace(target_str, '')

idx = content_clean.find('image20.jpeg')
if idx != -1:
    grid_end = content_clean.find('        </div>\n\n    </div>\n</section>', idx)
    if grid_end != -1:
        replacement = '        </div>\n\n' + target_str + '    </div>\n</section>'
        content_clean = content_clean[:grid_end] + replacement + content_clean[grid_end + len('        </div>\n\n    </div>\n</section>'):]
        print('Successfully placed button exactly after the gallery grid!')

with open('resources/views/public/home.blade.php', 'w', encoding='utf-8') as f:
    f.write(content_clean)
print('Done!')

