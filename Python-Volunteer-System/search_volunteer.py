import sqlite3

search_name = input("Enter Volunteer Name: ")

conn = sqlite3.connect("volunteers.db")
cursor = conn.cursor()

cursor.execute(
    "SELECT * FROM volunteers WHERE name LIKE ?",
    ('%' + search_name + '%',)
)

rows = cursor.fetchall()

if len(rows) == 0:
    print("No volunteer found")
else:
    for row in rows:
        print(row)

conn.close()