import sqlite3

conn = sqlite3.connect("volunteers.db")

cursor = conn.cursor()

cursor.execute("SELECT * FROM volunteers")

rows = cursor.fetchall()

for row in rows:
    print(row)

conn.close()