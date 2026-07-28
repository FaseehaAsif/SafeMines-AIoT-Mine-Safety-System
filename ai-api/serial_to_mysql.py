import serial
import pymysql
from datetime import datetime

SERIAL_PORT = "COM5"      # change to your Arduino COM port
BAUD_RATE = 9600

db = pymysql.connect(
    host="localhost",
    user="root",
    password="",
    database="mining_database"
)

cursor = db.cursor()

ser = serial.Serial(SERIAL_PORT, BAUD_RATE, timeout=1)

while True:
    try:
        line = ser.readline().decode().strip()

        if not line:
            continue

        print("Received:", line)

        values = line.split(',')

        if len(values) != 8:
            continue

        temperature = float(values[0])
        humidity = float(values[1])
        pressure = float(values[2])
        co2 = float(values[3])
        methane = float(values[4])
        air_quality = float(values[5])
        carbon_monoxide = float(values[6])
        h2s = float(values[7])

        sql = """
        INSERT INTO sensor_readings
        (
            methane,
            carbon_monoxide,
            temperature,
            humidity,
            pressure,
            air_quality,
            h2s,
            co2,
            created_at,
            updated_at
        )
        VALUES
        (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)
        """

        now = datetime.now()

        cursor.execute(sql, (
            methane,
            carbon_monoxide,
            temperature,
            humidity,
            pressure,
            air_quality,
            h2s,
            co2,
            now,
            now
        ))

        db.commit()

        print("Inserted into database")

        prediction = "Danger"

        if prediction == "Safe":
            ser.write(b'0')
            print("Sent SAFE")

        elif prediction == "Warning":
            ser.write(b'1')
            print("Sent WARNING")

        elif prediction == "Danger":
            ser.write(b'2')
            print("Sent DANGER")

    except Exception as e:
        print("Error:", e)