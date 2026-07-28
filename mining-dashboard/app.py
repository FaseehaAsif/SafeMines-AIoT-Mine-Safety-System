from fastapi import FastAPI
from pydantic import BaseModel
import joblib
import numpy as np
from tensorflow.keras.models import load_model

# ---------------------------
# APP INIT
# ---------------------------
app = FastAPI()

# ---------------------------
# LOAD MODELS
# ---------------------------
imputer = joblib.load("imputer.pkl")
iso_model = joblib.load("isolation_forest_model.pkl")
scaler = joblib.load("Scaler.pkl")
lstm_model = load_model("lstm_model (1).h5", compile=False)


# ---------------------------
# REQUEST FORMAT (IMPORTANT)
# ---------------------------
class InputData(BaseModel):
    features: list


# ---------------------------
# HEALTH CHECK
# ---------------------------
@app.get("/api/health")
def health():
    return {
        "status": "OK",
        "message": "SafeMines FastAPI is running"
    }


# ---------------------------
# PREDICTION ROUTE
# ---------------------------
@app.post("/api/predict")
def predict(data: InputData):
    try:
        # Convert input to numpy array
        features = np.array(data.features).reshape(1, -1)

        # Step 1: Imputer
        features = imputer.transform(features)

        # Step 2: Scaling
        scaled_input = scaler.transform(features)

        # Step 3: Isolation Forest
        iso_result = iso_model.predict(scaled_input)
        anomaly = bool(iso_result[0] == -1)

        # Step 4: LSTM Prediction
        lstm_input = scaled_input.reshape(1, 1, scaled_input.shape[1])
        lstm_result = lstm_model.predict(lstm_input)

        prediction_value = float(lstm_result[0][0])

        return {
            "anomaly_detected": anomaly,
            "lstm_prediction": prediction_value
        }

    except Exception as e:
        return {
            "error": str(e)
        }