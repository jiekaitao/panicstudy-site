import mysql.connector
import sys

arg1 = sys.argv[1]
arg2 = sys.argv[2]
"""
class ImportedVars:
    def __init__(self, arg):
        print(arg)

db_host = ImportedVars("null")
db_user = ImportedVars("null")
db_passwd = ImportedVars("null")

arg1 = ImportedVars("null")
arg2 = ImportedVars("null")

db = mysql.connector.connect(
  host=db_host,
  user=db_user,
  passwd=db_passwd
)

mycursor = db.cursor()

mycursor.execute("SHOW TABLES")

# Please leave this alone guys, this is to connect to the database and it shouldn't be touched.
print(db)
"""

#Begin Script Below Here
print(f"yo, this is a sentence, dog. Heres ther variables: {arg1}, {arg2}")