import pandas as pd
import mysql.connector

# Load Excel file
df = pd.read_excel("books_dataset.xlsx")

# Connect to MySQL
conn = mysql.connector.connect(
    host="localhost",       # Change if not local
    user="root",            # Your MySQL username
    password="your_password", # Your MySQL password
    database="LibraryDB"    # Database name
)
cursor = conn.cursor()

# Create table if it doesn’t exist
cursor.execute("""
CREATE TABLE IF NOT EXISTS Books (
    BookID INT PRIMARY KEY,
    Title VARCHAR(255),
    Author VARCHAR(255),
    Genre VARCHAR(100),
    YearPublished INT,
    CopiesAvailable INT
)
""")

# Insert data from Excel
for _, row in df.iterrows():
    cursor.execute("""
        INSERT INTO Books (BookID, Title, Author, Genre, YearPublished, CopiesAvailable)
        VALUES (%s, %s, %s, %s, %s, %s)
        ON DUPLICATE KEY UPDATE
            Title=VALUES(Title),
            Author=VALUES(Author),
            Genre=VALUES(Genre),
            YearPublished=VALUES(YearPublished),
            CopiesAvailable=VALUES(CopiesAvailable)
    """, (int(row['BookID']), row['Title'], row['Author'], row['Genre'], int(row['YearPublished']), int(row['CopiesAvailable'])))

# Commit and close
conn.commit()
cursor.close()
conn.close()

print("Books data imported successfully!")
