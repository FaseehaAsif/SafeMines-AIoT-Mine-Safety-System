from fastapi import FastAPI
from pydantic import BaseModel
from typing import List
import numpy as np
import joblib

from tensorflow.keras.models import load_model

# ============================================================
# LOAD MODELS
# ============================================================

rf_model = joblib.load(
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\random_forest_model.pkl"
)

iso_model = joblib.load(
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\isolation_forest_model.pkl"
)

scaler = joblib.load(
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\future_scaler.pkl"
)

imputer = joblib.load(
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\future_imputer.pkl"
)

label_encoder = joblib.load(
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\label_encoder.pkl"
)

# ============================================================
# LOAD LSTM MODEL
# ============================================================
lstm_model = load_model(
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\future_risk_lstm.keras"
)

# ============================================================
# CREATE FASTAPI APP
# ============================================================

app = FastAPI()

# ============================================================
# INPUT DATA FORMAT
# ============================================================

class SensorData(BaseModel):

    Temperature: float
    Humidity: float
    Methane: float
    H2S: float
    CO: float
    CO2: float
    Pressure: float
    LSTM_Sequence: List[List[float]]
# ============================================================
# HOME ROUTE
# ============================================================

@app.get("/")
def home():

    return {

        "message":
        "SAFEMINES AI API RUNNING"
    }

# ============================================================
# MAIN PREDICTION ROUTE
# ============================================================

@app.post("/predict")
def predict(data: SensorData):

    # --------------------------------------------------------
    # CONVERT INPUT TO ARRAY
    # --------------------------------------------------------

    input_data = np.array([[
        data.Temperature,
        data.Humidity,
        data.Methane,
        data.H2S,
        data.CO,
        data.CO2,
        data.Pressure
    ]])

    # --------------------------------------------------------
    # PREPROCESSING
    # --------------------------------------------------------

    input_imputed = imputer.transform(
        input_data
    )

    input_scaled = scaler.transform(
        input_imputed
    )

    # ========================================================
    # RANDOM FOREST PREDICTION
    # ========================================================

    rf_prediction = rf_model.predict(
        input_scaled
    )[0]

    predicted_label = label_encoder.inverse_transform(
        [rf_prediction]
    )[0]

    # ========================================================
    # ISOLATION FOREST
    # ========================================================

    anomaly_score = iso_model.score_samples(
        input_scaled
    )[0]

    NORMAL_THRESHOLD = -0.70

    if anomaly_score > NORMAL_THRESHOLD:

        anomaly_status = "NORMAL"

    else:

        anomaly_status = "ANOMALY DETECTED"

    # ========================================================
    # LSTM FUTURE FORECASTING
    # ========================================================

      # ========================================================
    # LSTM FUTURE FORECASTING
    # USING REAL TEMPORAL SEQUENCE
    # ========================================================

    sequence_array = np.array(

        data.LSTM_Sequence
    )

    # --------------------------------------------------------
    # VALIDATE SEQUENCE LENGTH
    # --------------------------------------------------------

    if sequence_array.shape != (60, 7):

        return {

            "error":

            "LSTM_Sequence must have shape (60,7)"
        }

    # --------------------------------------------------------
    # SCALE ALL TIMESTEPS
    # --------------------------------------------------------

    sequence_scaled = scaler.transform(

        sequence_array
    )

    # --------------------------------------------------------
    # RESHAPE FOR LSTM
    # Shape:
    # (1, 60, 7)
    # --------------------------------------------------------

    lstm_input = np.reshape(

        sequence_scaled,

        (1, 60, 7)
    )

    # --------------------------------------------------------
    # PREDICT FUTURE CLASS
    # --------------------------------------------------------

    future_prediction = lstm_model.predict(

        lstm_input
    )

    future_class_index = np.argmax(

        future_prediction,

        axis=1

    )[0]

    future_label = label_encoder.inverse_transform(

        [future_class_index]

    )[0]
    # ========================================================
    # RETURN RESULTS
    # ========================================================

    return {

        "current_condition":
        predicted_label,

        "anomaly_status":
        anomaly_status,

        "anomaly_score":
        float(anomaly_score),

        "future_prediction":
        future_label
    }