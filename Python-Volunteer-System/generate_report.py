import sqlite3

conn = sqlite3.connect("volunteers.db")
cursor = conn.cursor()

cursor.execute("SELECT * FROM volunteers")

rows = cursor.fetchall()

with open("Volunteer_Report.txt", "w") as file:

    file.write("NayePankh Foundation\n")
    file.write("Volunteer Report\n")
    file.write("="*40 + "\n\n")

    for row in rows:

        file.write(f"ID: {row[0]}\n")
        file.write(f"Name: {row[1]}\n")
        file.write(f"Email: {row[2]}\n")
        file.write(f"City: {row[3]}\n")
        file.write("-"*30 + "\n")

conn.close()

print("Report Generated Successfully!")