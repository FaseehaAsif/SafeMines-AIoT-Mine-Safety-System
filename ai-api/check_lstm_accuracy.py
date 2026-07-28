import pandas as pd
import numpy as np
import joblib

from sklearn.model_selection import train_test_split
from tensorflow.keras.models import load_model
from tensorflow.keras.utils import to_categorical

# Load files
df = pd.read_excel(r"C:\xampp\htdocs\FYP_PROJECT\ai-api\corrected_dataset_without_precaution.xlsx")

imputer = joblib.load("future_imputer.pkl")
scaler = joblib.load("future_scaler.pkl")
label_encoder = joblib.load("label_encoder.pkl")

FEATURES = [
    "Temperature",
    "Humidity",
    "Methane",
    "H2S",
    "CO",
    "CO2",
    "Pressure"
]

# Preprocess
X = imputer.transform(df[FEATURES])
X = scaler.transform(X)

y = label_encoder.transform(df["Label"])

# Create sequences
SEQUENCE_LENGTH = 80
FUTURE_OFFSET = 100

X_sequences = []
y_future = []

for i in range(len(X) - SEQUENCE_LENGTH - FUTURE_OFFSET):
    X_sequences.append(X[i:i+SEQUENCE_LENGTH])
    y_future.append(y[i+SEQUENCE_LENGTH+FUTURE_OFFSET])

X_sequences = np.array(X_sequences)
y_future = np.array(y_future)

y_categorical = to_categorical(y_future)

# Same split as training
X_train, X_test, y_train, y_test = train_test_split(
    X_sequences,
    y_categorical,
    test_size=0.2,
    random_state=42,
    shuffle=False
)

# Load model
model = load_model("future_risk_lstm.keras")

# Evaluate
loss, accuracy = model.evaluate(X_test, y_test, verbose=0)

print(f"LSTM Accuracy: {accuracy * 100:.2f}%")