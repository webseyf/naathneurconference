import shutil
import sqlite3

# 1. Update leader images
shutil.copy2('public/images/leaders/david-khoat-hd.jpg', 'public/images/leaders/khoat-chuol.jpg')
shutil.copy2('public/images/leaders/gokgok-pelpel-hd.jpg', 'public/images/leaders/gokgok-pelpel.jpg')
shutil.copy2('public/images/client/image30.jpeg', 'public/images/leaders/rebecca-nyajesus-hd.jpg')
print("Updated leader photos in public/images/leaders/")

# 2. Update database records
conn = sqlite3.connect('database/database.sqlite')
cursor = conn.cursor()

cursor.execute("UPDATE leadership_profiles SET photo_path = 'images/leaders/rebecca-nyajesus-hd.jpg' WHERE id = 1")
cursor.execute("UPDATE leadership_profiles SET photo_path = 'images/leaders/khoat-chuol.jpg' WHERE id = 2")
cursor.execute("UPDATE leadership_profiles SET photo_path = 'images/leaders/gokgok-pelpel.jpg' WHERE id = 3")

# Update venue
venue = "Adwa Victory Memorial Hall, Addis Ababa, Ethiopia"
cursor.execute("INSERT OR REPLACE INTO website_settings (`key`, `value`, `group`, `type`, `label`, `created_at`, `updated_at`) VALUES ('conference_venue', ?, 'conference', 'text', 'Conference Venue', datetime('now'), datetime('now'))", (venue,))

# Also update conferences table
cursor.execute("UPDATE conferences SET venue = ? WHERE status = 'upcoming'", (venue,))

conn.commit()
print("Database leadership and venue updated successfully!")

