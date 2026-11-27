import re

def validate_sql(filename):
    print(f"Validating {filename}...")
    with open(filename, 'r', encoding='utf-8') as f:
        sql = f.read()

    # Split into statements
    statements = []
    current = []
    in_single_quote = False
    escape = False

    for char in sql:
        if escape:
            escape = False
            current.append(char)
            continue

        if char == '\\':
            escape = True
            current.append(char)
            continue

        if char == "'":
            in_single_quote = not in_single_quote
            current.append(char)
            continue

        if char == ';' and not in_single_quote:
            stmt = ''.join(current).strip()
            if stmt:
                statements.append(stmt)
            current = []
        else:
            current.append(char)

    print(f"Total valid parsed statements: {len(statements)}")
    
    table_creates = [s for s in statements if re.search(r'CREATE\s+TABLE', s, re.IGNORECASE)]
    print(f"CREATE TABLE statements found: {len(table_creates)}")
    
    tables = []
    for tc in table_creates:
        m = re.search(r'CREATE\s+TABLE\s+`?(\w+)`?', tc, re.IGNORECASE)
        if m:
            tables.append(m.group(1))

    print("Tables created in SQL dump:", tables)
    assert 'book_orders' in tables, "ERROR: book_orders missing!"
    print("SUCCESS: book_orders verified in dump!")

if __name__ == '__main__':
    validate_sql('naathnuerassembly_mysql.sql')
    validate_sql('database/naathnuerassembly_mysql.sql')

