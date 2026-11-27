import sqlite3
import re

def export_sqlite_to_mysql(sqlite_path, mysql_path):
    conn = sqlite3.connect(sqlite_path)
    conn.row_factory = sqlite3.Row
    cursor = conn.cursor()

    # Get all tables
    cursor.execute("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")
    tables = cursor.fetchall()

    with open(mysql_path, 'w', encoding='utf-8') as f:
        f.write("-- Naath Nuer Leadership Global Assembly MySQL Export\n")
        f.write("-- DirectAdmin / phpMyAdmin Import Ready\n")
        f.write("-- Generated: 2026-11-24\n\n")
        f.write("SET FOREIGN_KEY_CHECKS=0;\n")
        f.write("SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n")
        f.write("SET time_zone = '+00:00';\n\n")

        for table_name, create_sql in tables:
            f.write(f"-- --------------------------------------------------------\n")
            f.write(f"-- Table structure for table `{table_name}`\n")
            f.write(f"-- --------------------------------------------------------\n\n")
            f.write(f"DROP TABLE IF EXISTS `{table_name}`;\n")

            # Convert SQLite CREATE TABLE to MySQL CREATE TABLE
            mysql_create = create_sql
            mysql_create = re.sub(r'INTEGER PRIMARY KEY AUTOINCREMENT', 'BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY', mysql_create, flags=re.IGNORECASE)
            mysql_create = re.sub(r'AUTOINCREMENT', 'AUTO_INCREMENT', mysql_create, flags=re.IGNORECASE)
            mysql_create = re.sub(r'\"', '`', mysql_create)

            # Ensure Engine and Charset
            if mysql_create.strip().endswith(';'):
                mysql_create = mysql_create.strip()[:-1]
            mysql_create += " ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n\n"
            f.write(mysql_create)

            # Dump data
            cursor.execute(f"SELECT * FROM `{table_name}`")
            rows = cursor.fetchall()
            if rows:
                col_names = [description[0] for description in cursor.description]
                cols_str = ", ".join([f"`{c}`" for c in col_names])
                f.write(f"-- Dumping data for table `{table_name}`\n\n")
                for r in rows:
                    vals = []
                    for v in r:
                        if v is None:
                            vals.append("NULL")
                        elif isinstance(v, (int, float)):
                            vals.append(str(v))
                        else:
                            s = str(v).replace("\\", "\\\\").replace("'", "\\'").replace("\r", "\\r").replace("\n", "\\n")
                            vals.append(f"'{s}'")
                    vals_str = ", ".join(vals)
                    f.write(f"INSERT INTO `{table_name}` ({cols_str}) VALUES ({vals_str});\n")
                f.write("\n")

        f.write("SET FOREIGN_KEY_CHECKS=1;\n")

    print(f"Exported successfully to {mysql_path}")

if __name__ == '__main__':
    export_sqlite_to_mysql('database/database.sqlite', 'database/naathnuerassembly_mysql.sql')
