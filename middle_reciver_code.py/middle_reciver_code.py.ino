//Reciever

#include <SPI.h>
#include <nRF24L01.h>
#include <RF24.h>
#include <Wire.h>
#include <LiquidCrystal_I2C.h>

#define CE_PIN 7
#define CSN_PIN 8

RF24 radio(CE_PIN, CSN_PIN);
const byte sensorPipe[6] = "00001";
const byte predictionPipe[6] = "00002";
// LCD
LiquidCrystal_I2C lcd(0x27, 16, 2);

// Optional buzzer
#define BUZZER_PIN 6

struct SensorData
{
float temperature;
float humidity;
float pressure;
int co2;
float ch4_ppm;
float airq_ppm;
float co_ppm;
float h2s_ppm;
bool calibrated;
};
struct PredictionPacket
{
    uint8_t risk;
};
SensorData rxData;

unsigned long lastPageChange = 0;
int page = 0;
PredictionPacket predictionPacket;
char currentPrediction = '0';

void setup()
{
Serial.begin(9600);

pinMode(BUZZER_PIN, OUTPUT);
digitalWrite(BUZZER_PIN, LOW);

lcd.init();
lcd.backlight();

lcd.clear();
lcd.setCursor(0,0);
lcd.print("SafeMines RX");

delay(2000);

if (!radio.begin())
{
    lcd.clear();
    lcd.print("NRF Failed");

    Serial.println("NRF FAILED");

    while(1);
}

radio.setAutoAck(false);
radio.setPALevel(RF24_PA_MAX);
radio.setDataRate(RF24_250KBPS);

radio.openReadingPipe(1, sensorPipe);

radio.startListening();

lcd.clear();
lcd.print("RX Ready");

Serial.println("RX READY");


}

void loop()
{

   if (Serial.available())
    {
       currentPrediction = Serial.read();

predictionPacket.risk = currentPrediction - '0';
struct PredictionPacket
{
    uint8_t risk;
};


radio.stopListening();

radio.openWritingPipe(predictionPipe);

bool sent = radio.write(&predictionPacket,
                        sizeof(predictionPacket));

radio.startListening();

if(sent)
{
    Serial.println("Prediction sent to TX");
}

        Serial.print("Prediction Received: ");
        Serial.println(currentPrediction);
    }

if (radio.available())
{
radio.read(&rxData, sizeof(rxData));
Serial.print(rxData.temperature);
Serial.print(",");

Serial.print(rxData.humidity);
Serial.print(",");

Serial.print(rxData.pressure);
Serial.print(",");

Serial.print(rxData.co2);
Serial.print(",");

Serial.print(rxData.ch4_ppm);
Serial.print(",");

Serial.print(rxData.airq_ppm);
Serial.print(",");

Serial.print(rxData.co_ppm);
Serial.print(",");

Serial.println(rxData.h2s_ppm);

    

    bool danger = false;

    if(rxData.co2 > 2000) danger = true;
    if(rxData.co_ppm > 600) danger = true;
    if(rxData.ch4_ppm > 700) danger = true;
    if(rxData.h2s_ppm > 50) danger = true;

    if(danger)
    {
        tone(BUZZER_PIN, 2000);
    }
    else
    {
        noTone(BUZZER_PIN);
    }
}

if(millis() - lastPageChange > 3000)
{
    lastPageChange = millis();

    page++;

    if(page > 2)
        page = 0;

    lcd.clear();

    switch(page)
    {
        case 0:

            lcd.setCursor(0,0);
            lcd.print("T:");
            lcd.print(rxData.temperature,1);

            lcd.print(" H:");
            lcd.print(rxData.humidity,0);

            lcd.setCursor(0,1);
            lcd.print("CO2:");
            lcd.print(rxData.co2);

            break;

        case 1:

            lcd.setCursor(0,0);
            lcd.print("CH4:");
            lcd.print(rxData.ch4_ppm,0);

            lcd.setCursor(0,1);
            lcd.print("CO:");
            lcd.print(rxData.co_ppm,0);

            break;

        case 2:

            lcd.setCursor(0,0);
            lcd.print("AQ:");
            lcd.print(rxData.airq_ppm,0);

            lcd.setCursor(0,1);
            lcd.print("H2S:");
            lcd.print(rxData.h2s_ppm,1);

            break;
    }
}


}