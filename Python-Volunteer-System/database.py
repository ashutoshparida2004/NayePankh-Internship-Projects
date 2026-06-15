import sqlite3

conn = sqlite3.connect("volunteers.db")

cursor = conn.cursor()

cursor.execute("""
CREATE TABLE IF NOT EXISTS volunteers(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    email TEXT,
    city TEXT
)
""")

conn.commit()
conn.close()

print("Database Created Successfully")