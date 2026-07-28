# ============================================================
# SAFEMINES - COMPLETE AI TRAINING PIPELINE
# RF + ISOLATION FOREST + LSTM
# ============================================================

import warnings
warnings.filterwarnings("ignore")

import numpy as np
import pandas as pd
import joblib

from sklearn.model_selection import train_test_split

from sklearn.preprocessing import (
    LabelEncoder,
    StandardScaler
)

from sklearn.impute import SimpleImputer

from sklearn.ensemble import (
    RandomForestClassifier,
    IsolationForest
)

from sklearn.metrics import (
    classification_report,
    confusion_matrix,
    accuracy_score
)

from sklearn.utils.class_weight import (
    compute_class_weight
)

from tensorflow.keras.models import Sequential

from tensorflow.keras.layers import (
    LSTM,
    Dense,
    Dropout,
    BatchNormalization
)

from tensorflow.keras.callbacks import (
    EarlyStopping
)

from tensorflow.keras.utils import (
    to_categorical
)

# ============================================================
# LOAD DATASET
# ============================================================

print("=" * 60)
print("LOADING TEMPORAL DATASET")
print("=" * 60)

# df = pd.read_excel(
#     "safemines_temporal_forecasting_dataset.xlsx"
# )
df = pd.read_excel(
r"C:\xampp\htdocs\FYP_PROJECT\ai-api\corrected_balanced_temporal_dataset.xlsx"
)
print("\nDataset Loaded Successfully!")
print("Dataset Shape:")
print(df.shape)

# ============================================================
# FEATURES
# ============================================================

# Danger_Index REMOVED
# To avoid target leakage

FEATURES = [

    "Temperature",

    "Humidity",

    "Methane",

    "H2S",

    "CO",

    "CO2",

    "Pressure"
]

TARGET = "Label"

# ============================================================
# HANDLE MISSING VALUES
# ============================================================

print("\nHandling missing values...")

imputer = SimpleImputer(
    strategy="mean"
)

X_imputed = imputer.fit_transform(
    df[FEATURES]
)

joblib.dump(
    imputer,
   r"C:\xampp\htdocs\FYP_PROJECT\ai-api\future_imputer.pkl"
)

# ============================================================
# FEATURE SCALING
# ============================================================

print("Scaling features...")

scaler = StandardScaler()

X_scaled = scaler.fit_transform(
    X_imputed
)

joblib.dump(
    scaler,
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\future_scaler.pkl"
)

# ============================================================
# LABEL ENCODING
# ============================================================

print("Encoding labels...")

label_encoder = LabelEncoder()

y_encoded = label_encoder.fit_transform(
    df[TARGET]
)

joblib.dump(
    label_encoder,
   r"C:\xampp\htdocs\FYP_PROJECT\ai-api\label_encoder.pkl"
)

print("\nClass Mapping:")

for i, label in enumerate(
    label_encoder.classes_
):

    print(f"{label} -> {i}")

# ============================================================
# TRAIN TEST SPLIT FOR RF + IF
# ============================================================

print("\nSplitting dataset...")

X_train, X_test, y_train, y_test = train_test_split(

    X_scaled,

    y_encoded,

    test_size=0.2,

    random_state=42,

    shuffle=False
)

print("\nTrain Shape:")
print(X_train.shape)

print("\nTest Shape:")
print(X_test.shape)

# ============================================================
# RANDOM FOREST TRAINING
# ============================================================

print("\n" + "=" * 60)
print("TRAINING RANDOM FOREST")
print("=" * 60)

rf_model = RandomForestClassifier(

    n_estimators=300,

    max_depth=15,

    min_samples_split=5,

    min_samples_leaf=2,

    random_state=42,

    n_jobs=-1
)

rf_model.fit(
    X_train,
    y_train
)

print("\nRandom Forest Training Complete!")

# ============================================================
# SAVE RF MODEL
# ============================================================

joblib.dump(
    rf_model,
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\random_forest_model.pkl"
)

print("Random Forest Model Saved!")

# ============================================================
# RF EVALUATION
# ============================================================

rf_predictions = rf_model.predict(
    X_test
)

rf_accuracy = accuracy_score(
    y_test,
    rf_predictions
)

print("\n" + "=" * 60)
print("RANDOM FOREST RESULTS")
print("=" * 60)

print(
    f"\nAccuracy: "
    f"{rf_accuracy * 100:.2f}%"
)

print("\nClassification Report:\n")

print(

    classification_report(

        y_test,

        rf_predictions,

        target_names=
        label_encoder.classes_
    )
)

print("\nConfusion Matrix:\n")

print(

    confusion_matrix(
        y_test,
        rf_predictions
    )
)

# ============================================================
# FEATURE IMPORTANCE
# ============================================================

print("\n" + "=" * 60)
print("FEATURE IMPORTANCE")
print("=" * 60)

importance_df = pd.DataFrame({

    "Feature":
        FEATURES,

    "Importance":
        rf_model.feature_importances_
})

importance_df = importance_df.sort_values(

    by="Importance",

    ascending=False
)

print(importance_df)

# ============================================================
# ISOLATION FOREST
# ============================================================

print("\n" + "=" * 60)
print("TRAINING ISOLATION FOREST")
print("=" * 60)

safe_class = label_encoder.transform(
    ["Safe"]
)[0]

precaution_class = label_encoder.transform(
    ["Precaution"]
)[0]

normal_indices = np.where(

    (y_train == safe_class) |

    (y_train == precaution_class)

)[0]

X_normal = X_train[
    normal_indices
]

print("\nTraining on SAFE + PRECAUTION samples")

print("Normal Training Shape:")
print(X_normal.shape)

iso_model = IsolationForest(

    n_estimators=300,

    contamination=0.01,

    max_samples='auto',

    random_state=42,

    n_jobs=-1
)

iso_model.fit(
    X_normal
)

print("\nIsolation Forest Training Complete!")

# ============================================================
# SAVE ISOLATION FOREST
# ============================================================

joblib.dump(
    iso_model,
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\isolation_forest_model.pkl"
)

print("Isolation Forest Model Saved!")

# ============================================================
# TEST ANOMALY DETECTION
# ============================================================

print("\n" + "=" * 60)
print("TESTING ANOMALY DETECTION")
print("=" * 60)

normal_test_indices = np.where(

    (y_test == safe_class) |

    (y_test == precaution_class)

)[0]

normal_sample = X_test[
    normal_test_indices[0]
].reshape(1, -1)

normal_prediction = iso_model.predict(
    normal_sample
)[0]

normal_score = iso_model.score_samples(
    normal_sample
)[0]

print("\nNormal Sample:")

if normal_prediction == 1:

    print("Status: NORMAL")

else:

    print("Status: ANOMALY")

print(f"Raw Score: {normal_score:.4f}")

# ============================================================
# LSTM FUTURE FORECASTING
# ============================================================

print("\n" + "=" * 60)
print("TRAINING LSTM")
print("=" * 60)

SEQUENCE_LENGTH = 60
FUTURE_OFFSET = 100

print("\nCreating temporal sequences...")

X_sequences = []
y_future = []

for i in range(

    len(X_scaled)

    - SEQUENCE_LENGTH

    - FUTURE_OFFSET
):

    X_seq = X_scaled[
        i : i + SEQUENCE_LENGTH
    ]

    future_label = y_encoded[
        i + SEQUENCE_LENGTH + FUTURE_OFFSET
    ]

    X_sequences.append(X_seq)

    y_future.append(future_label)

X_sequences = np.array(
    X_sequences
)

y_future = np.array(
    y_future
)

print("\nSequence Generation Complete!")

print("X shape:", X_sequences.shape)
print("y shape:", y_future.shape)

# ============================================================
# ONE HOT ENCODING
# ============================================================

y_categorical = to_categorical(
    y_future
)

# ============================================================
# CLASS WEIGHTS
# ============================================================

print("\nCalculating class weights...")

class_weights_array = compute_class_weight(

    class_weight='balanced',

    classes=np.unique(y_future),

    y=y_future
)

class_weights = {

    i: class_weights_array[i]

    for i in range(
        len(class_weights_array)
    )
}

print("\nClass Weights:")
print(class_weights)

# ============================================================
# LSTM TRAIN TEST SPLIT
# ============================================================

X_lstm_train, X_lstm_test, y_lstm_train, y_lstm_test = train_test_split(

    X_sequences,

    y_categorical,

    test_size=0.2,

    random_state=42,

    shuffle=False
)

print("\nLSTM Train Shape:")
print(X_lstm_train.shape)

print("LSTM Test Shape:")
print(X_lstm_test.shape)

# ============================================================
# BUILD LSTM MODEL
# ============================================================

print("\nBuilding LSTM model...")

model = Sequential()

model.add(

    LSTM(

        128,

        return_sequences=True,

        input_shape=(
            SEQUENCE_LENGTH,
            len(FEATURES)
        )
    )
)

model.add(
    Dropout(0.2)
)

model.add(
    BatchNormalization()
)

model.add(

    LSTM(
        64,
        return_sequences=False
    )
)

model.add(
    Dropout(0.2)
)

model.add(
    BatchNormalization()
)

model.add(
    Dense(
        64,
        activation='relu'
    )
)

model.add(
    Dropout(0.2)
)

model.add(
    Dense(
        32,
        activation='relu'
    )
)

model.add(
    Dense(
        4,
        activation='softmax'
    )
)

# ============================================================
# COMPILE MODEL
# ============================================================

print("\nCompiling model...")

model.compile(

    optimizer='adam',

    loss='categorical_crossentropy',

    metrics=['accuracy']
)

model.summary()

# ============================================================
# EARLY STOPPING
# ============================================================

early_stopping = EarlyStopping(

    monitor='val_loss',

    patience=10,

    restore_best_weights=True
)

# ============================================================
# TRAIN LSTM
# ============================================================

print("\nStarting LSTM training...")

history = model.fit(

    X_lstm_train,

    y_lstm_train,

    validation_data=(
        X_lstm_test,
        y_lstm_test
    ),

  epochs=80,

    batch_size=32,

    callbacks=[
        early_stopping
    ],

    class_weight=class_weights,

    verbose=1
)

# ============================================================
# SAVE LSTM
# ============================================================
# ============================================================
# LSTM EVALUATION
# ============================================================

print("\nEvaluating LSTM...")

loss, accuracy = model.evaluate(

    X_lstm_test,

    y_lstm_test,

    verbose=0
)

print(f"\nLSTM Accuracy: {accuracy * 100:.2f}%")
print("\nSaving LSTM model...")
model.save(
    r"C:\xampp\htdocs\FYP_PROJECT\ai-api\future_risk_lstm.keras"
)

print("\nLSTM saved successfully!")

# ============================================================
# FINAL SUMMARY
# ============================================================

print("\n" + "=" * 60)
print("ALL MODELS TRAINED SUCCESSFULLY")
print("=" * 60)

print("""

FILES SAVED:

1. random_forest_model.pkl
2. isolation_forest_model.pkl
3. future_risk_lstm.keras
4. future_scaler.pkl
5. future_imputer.pkl
6. label_encoder.pkl

SYSTEM CAPABILITIES:

[OK] Current Condition Detection
[OK] Future Forecasting
[OK] Intelligent Anomaly Detection
[OK] Explainable AI
[OK] Root Cause Analysis

""")

print("=" * 60)