from machine import Pin, SPI
import max7219
from time import sleep
import dht
import time
import network
import urequests

# === Configuration SPI ===
spi = SPI(1, baudrate=10000000, polarity=0, phase=0, sck=Pin(18), mosi=Pin(23))

# === Initialisation des afficheurs ===
display_cascade = max7219.Matrix8x8(spi, Pin(5), 8)  # 8x64
display_cascade.brightness(1)

display_independant = max7219.Matrix8x8(spi, Pin(4), 4)
display_independant.brightness(1)

display_independant2 = max7219.Matrix8x8(spi, Pin(14), 4)
display_independant2.brightness(1)

display_independant3 = max7219.Matrix8x8(spi, Pin(27), 4)
display_independant3.brightness(1)

display_independant4 = max7219.Matrix8x8(spi, Pin(26), 4)
display_independant4.brightness(1)

# === Capteur DHT22 ===
sensor = dht.DHT22(Pin(21))

# === Connexion Wi-Fi ===
ssid = "YOUR_WIFI_SSID"
password = "YOUR_WIFI_PASSWORD"

def connecter_wifi():
    wlan = network.WLAN(network.STA_IF)
    wlan.active(True)
    if not wlan.isconnected():
        print("Connexion au Wi-Fi...")
        wlan.connect(ssid, password)
        while not wlan.isconnected():
            sleep(1)
    print("Connecté au Wi-Fi")
    print("Adresse IP de l'ESP32 : ", wlan.ifconfig()[0])
    return wlan

wlan = connecter_wifi()

# === Envoi HTTP des données ===
def envoyer_donnees_au_serveur(temp, hum):
    if not wlan.isconnected():
        connecter_wifi()
    try:
        print("Temp:", temp, " Humidity:", hum)
        url = "http://YOUR_SERVER_IP/terrain-management/receive_data.php?temperature={}&humidity={}".format(temp, hum)
        response = urequests.get(url)
        print("Réponse du serveur:", response.text)
        response.close()
    except Exception as e:
        print("Erreur d'envoi HTTP:", e)

def envoyer_scores(score1, score2):
    if not wlan.isconnected():
        connecter_wifi()
    try:
        url = "http://YOUR_SERVER_IP/terrain-management/get_scores.php?score1={}&score2={}".format(score1, score2)
        response = urequests.get(url)
        print("Réponse update scores:", response.text)
        response.close()
    except Exception as e:
        print("Erreur d'envoi des scores:", e)


def get_scores():
    try:
        response = urequests.get("http://YOUR_SERVER_IP/terrain-management/update_scores.php")
        if response.status_code == 200:
            print("Réponse update scores:", response.text)  # Toujours afficher la réponse
            data = response.json()
            return data.get("score1", 0), data.get("score2", 0)
        else:
            print("Erreur HTTP:", response.status_code)
            return 0, 0
    except Exception as e:
        print("Erreur lors de la récupération des scores:", e)
        return 0, 0


# === Affichage initial ===
display_cascade.fill(0)
display_cascade.text("Hello!", 0, 0, 1)
display_cascade.show()

display_independant3.fill(0)
display_independant3.text(" Eq1: ", 0, 0, 1)
display_independant3.show()

display_independant4.fill(0)
display_independant4.text(" Eq2: ", 0, 0, 1)
display_independant4.show()

# === Boutons de contrôle ===
btn_score1_up = Pin(32, Pin.IN, Pin.PULL_UP)
btn_score1_down = Pin(33, Pin.IN, Pin.PULL_UP)
btn_score2_up = Pin(12, Pin.IN, Pin.PULL_UP)
btn_score2_down = Pin(13, Pin.IN, Pin.PULL_UP)
btn_scores_reset = Pin(25, Pin.IN, Pin.PULL_UP)
btn_reset_timer = Pin(19, Pin.IN, Pin.PULL_UP)

# === Variables d’état ===
score1 = 0
score2 = 0
prev_btn1 = [1, 1]
prev_btn2 = [1, 1]
prev_scores_reset = 1
prev_reset_btn = 1

TOTAL_DURATION = 90 * 60
start_time = time.time()
last_display_switch = time.ticks_ms()
display_mode = 0

def update_display(display, score):
    display.fill(0)
    text = "{:02}".format(score)
    display.text(text, 0, 0, 1)
    display.show()

def update_temperature_display():
    try:
        sensor.measure()
        temperature = sensor.temperature()
        humidity = sensor.humidity()
        envoyer_donnees_au_serveur(temperature, humidity)
        text = "Temp:{}C".format(int(temperature))
    except Exception as e:
        print("Erreur capteur:", e)
        text = "Err DHT"
    display_cascade.fill(0)
    display_cascade.text(text[:8], 0, 0, 1)
    display_cascade.show()

def update_time_display():
    t = time.localtime()
    time_str = "TM {:02}:{:02}".format(t[3], t[4])
    display_cascade.fill(0)
    display_cascade.text(time_str[:8], 0, 0, 1)
    display_cascade.show()

def update_remaining_time_display():
    global start_time
    elapsed = time.time() - start_time
    remaining = TOTAL_DURATION - elapsed
    display_cascade.fill(0)
    if remaining > 0:
        minutes = int(remaining // 60)
        display_text = "Rest:{:02d}".format(minutes)
    else:
        display_text = "Congrats"
    display_cascade.text(display_text[:8], 0, 0, 1)
    display_cascade.show()

# === Affichage initial des scores ===
update_display(display_independant, score1)
update_display(display_independant2, score2)

# === Boucle principale ===
while True:
    curr_btn1 = [btn_score1_up.value(), btn_score1_down.value()]
    curr_btn2 = [btn_score2_up.value(), btn_score2_down.value()]
    curr_scores_reset = btn_scores_reset.value()

    if curr_btn1[0] == 0 and prev_btn1[0] == 1:
        if score1 < 99:
            score1 += 1
            update_display(display_independant, score1)
            envoyer_scores(score1, score2)
        sleep(0.2)
    if curr_btn1[1] == 0 and prev_btn1[1] == 1:
        if score1 > 0:
            score1 -= 1
            update_display(display_independant, score1)
            envoyer_scores(score1, score2)
        sleep(0.2)

    if curr_btn2[0] == 0 and prev_btn2[0] == 1:
        if score2 < 99:
            score2 += 1
            update_display(display_independant2, score2)
            envoyer_scores(score1, score2)
        sleep(0.2)
    if curr_btn2[1] == 0 and prev_btn2[1] == 1:
        if score2 > 0:
            score2 -= 1
            update_display(display_independant2, score2)
            envoyer_scores(score1, score2)
        sleep(0.2)

    if curr_scores_reset == 0 and prev_scores_reset == 1:
        score1 = 0
        score2 = 0
        update_display(display_independant, score1)
        update_display(display_independant2, score2)
        envoyer_scores(score1, score2)
        sleep(0.2)

    prev_btn1 = curr_btn1
    prev_btn2 = curr_btn2
    prev_scores_reset = curr_scores_reset

    curr_reset_btn = btn_reset_timer.value()
    if curr_reset_btn == 0 and prev_reset_btn == 1:
        start_time = time.time()
        sleep(0.2)
    prev_reset_btn = curr_reset_btn

    if time.ticks_diff(time.ticks_ms(), last_display_switch) > 5000:
        display_mode = (display_mode + 1) % 3
        last_display_switch = time.ticks_ms()

    if display_mode == 0:
        update_temperature_display()
    elif display_mode == 1:
        update_time_display()
    elif display_mode == 2:
        update_remaining_time_display()

    sleep(0.05)
