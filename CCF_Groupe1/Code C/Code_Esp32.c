#include <WiFi.h>
#include <HTTPClient.h>
#include "DHT.h"


// =================== CONFIG ===================
#define DHTPIN 4          // GPIO 4
#define DHTTYPE DHT11


const char* ssid = "WIFI_FOR_ESP32";
const char* password = "WIFI_FOR_ESP32";


// Adresse du serveur PHP
const char* serverUrl = "http://10.209.205.186/supervision.php?action=insert";


// Identification du capteur
const char* SALLE = "Serveur"; //Changer Serveur pour mettre la vrai salle 
// ==============================================


DHT dht(DHTPIN, DHTTYPE);


void setup() {
  Serial.begin(9600);
  delay(1000);
 
  Serial.println("Initialisation du capteur DHT11...");
  dht.begin();


  Serial.print("Connexion au WiFi ");
  Serial.println(ssid);
  WiFi.begin(ssid, password);


  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }


  Serial.println("\nWiFi connecté !");
  Serial.print("IP ESP32 : ");
  Serial.println(WiFi.localIP());
  Serial.println("-----------------------------------");
}


void loop() {
  Serial.println("Lecture des valeurs du DHT11...");
  float humidite = dht.readHumidity();
  float temperature = dht.readTemperature();


  if (isnan(humidite) || isnan(temperature)) {
    Serial.println("Erreur lecture DHT11 ! Tentative dans 5 secondes...");
    delay(5000);
    return;
  }


  Serial.print("Température : ");
  Serial.print(temperature);
  Serial.print(" °C, Humidité : ");
  Serial.print(humidite);
  Serial.println(" %");


  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;


    Serial.println("Envoi des données au serveur...");
    http.begin(serverUrl);
    http.addHeader("Content-Type", "application/x-www-form-urlencoded");


    String postData =
      "salle=" + String(SALLE) +
      "&temperature=" + String(temperature, 2) +
      "&humidite=" + String(humidite, 2);


    int httpResponseCode = http.POST(postData);


    if (httpResponseCode > 0) {
      Serial.print("POST réussi, Code HTTP : ");
      Serial.println(httpResponseCode);
      String response = http.getString();
      Serial.print("Réponse du serveur : ");
      Serial.println(response);
    } else {
      Serial.print("Erreur POST : ");
      Serial.println(httpResponseCode);
    }


    http.end();
  } else {
    Serial.println("WiFi déconnecté ! Vérifiez la connexion.");
  }


  Serial.println("Attente 1 minute avant la prochaine lecture...");
  Serial.println("-----------------------------------");
  delay(60000); // 1 minute
}





