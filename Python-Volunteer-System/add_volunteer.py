import sqlite3

name = input("Enter Name: ")
email = input("Enter Email: ")
city = input("Enter City: ")

conn = sqlite3.connect("volunteers.db")

cursor = conn.cursor()

cursor.execute(
    "INSERT INTO volunteers(name,email,city) VALUES(?,?,?)",
    (name, email, city)
)

conn.commit()
conn.close()

print("Volunteer Added Successfully!")