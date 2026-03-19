import pymysql
from textblob import TextBlob

# Connect to database
db = pymysql.connect(host="localhost", user="root", password="", database="shop_db")
cursor = db.cursor()

# Fetch messages where sentiment is NULL
cursor.execute("SELECT id, message FROM message WHERE sentiment IS NULL")
messages = cursor.fetchall()

for msg in messages:
    msg_id = msg[0]
    text = msg[1]

    analysis = TextBlob(text)
    polarity = analysis.sentiment.polarity  # range -1 to 1

    if polarity > 0.1:
        sentiment = "positive"
    elif polarity < -0.1:
        sentiment = "negative"
    else:
        sentiment = "neutral"

    sentiment_score = abs(polarity)

    # Update database
    cursor.execute(
        "UPDATE message SET sentiment=%s, sentiment_score=%s WHERE id=%s",
        (sentiment, sentiment_score, msg_id)
    )

db.commit()
db.close()
