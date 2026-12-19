from machine import UART
import time
import network
from micropyGPS import MicropyGPS
import urequests

# Connexion Wi-Fi
ssid = "YOUR_WIFI_SSID"
password = "YOUR_WIFI_PASSWORD"

wifi = network.WLAN(network.STA_IF)
wifi.active(True)
wifi.connect(ssid, password)

while not wifi.isconnected():
    time.sleep(1)

print("Connecté au Wi-Fi")
print("Adresse IP :", wifi.ifconfig()[0])

# Initialisation GPS
gps = MicropyGPS(location_formatting='dd')  # Format décimal
uart = UART(2, baudrate=9600, tx=2, rx=4)   # TX=GPIO2, RX=GPIO4

last_update = time.time()

while True:
    try:
        # Lecture des données GPS
        while uart.any():
            gps.update(chr(uart.read(1)[0]))

        if gps.latitude and gps.longitude and gps.speed[2] is not None and len(gps.timestamp) == 3 and gps.date:
            latitude = gps.latitude[0]
            longitude = gps.longitude[0]
            speed = gps.speed[2]
            altitude = gps.altitude if gps.altitude else 0.0
            timestamp = f"{int(gps.timestamp[0]):02d}:{int(gps.timestamp[1]):02d}:{int(gps.timestamp[2]):02d}"

            year = gps.date[2] + 2000
            month = gps.date[1]
            day = gps.date[0]
            date_utc = f"{year:04d}-{month:02d}-{day:02d}"

            print("---- Données GPS ----")
            print(f"Latitude : {latitude}")
            print(f"Longitude : {longitude}")
            print(f"Vitesse : {speed} km/h")
            print(f"Altitude : {altitude} m")
            print(f"Heure UTC : {timestamp}")
            print(f"Date UTC : {date_utc}")
            print("---------------------")

            if time.time() - last_update > 10:
                try:
                    timestamp_encoded = timestamp.replace(":", "%3A")
                    date_encoded = date_utc.replace("-", "%2D")

                    url = (
                        "http://YOUR_SERVER_IP/terrain-management/insert_gps.php"
                        f"?latitude={latitude}&longitude={longitude}"
                        f"&speed={speed}&altitude={altitude}"
                        f"&timestamp={timestamp_encoded}&date_utc={date_encoded}"
                    )

                    response = urequests.get(url)
                    print("Réponse serveur :", response.text)
                    response.close()
                    last_update = time.time()

                except Exception as e:
                    print("Erreur HTTP :", e)

        time.sleep(1)

    except Exception as e:
        print("Erreur générale :", e)
        time.sleep(5)
