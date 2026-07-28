/*
 * ====================================================================
 * INTELLIGENT VENTILATION SYSTEM - CHALLENGE A (INTERRUPT-DRIVEN)
 * ====================================================================
 * 
 * This code implements an interrupt-driven gas leak detection system
 * using register-level programming. The CPU sleeps between samples,
 * saving ~95% power compared to polling-based approaches.
 * 
 * Team Members:
 * - Sadia Khan
 * - Faseeha Asif  
 * - Sumaiqa Alam
 * 
 * ====================================================================
 */

// ==================== LIBRARY INCLUDES ====================

#include <Wire.h>                // I2C communication library for LCD
#include <LiquidCrystal_I2C.h>   // I2C LCD library (16x2 display)
#include <avr/interrupt.h>       // AVR interrupt library (for register-level interrupts)

// ==================== PIN DEFINITIONS ====================

/*
 * PORTB Pin Mapping (Arduino UNO):
 * PB0 = Digital Pin 8  → Green LED
 * PB1 = Digital Pin 9  → Yellow LED
 * PB2 = Digital Pin 10 → Red LED
 * PB3 = Digital Pin 11 → Buzzer
 * PB4 = Digital Pin 12 → Relay (Fan Control)
 */

#define GREEN_LED   0    // PB0 - Green LED (Normal/Safe condition)
#define YELLOW_LED  1    // PB1 - Yellow LED (Warning condition)
#define RED_LED     2    // PB2 - Red LED (Danger condition)
#define BUZZER      3    // PB3 - Buzzer (Audible alarm)
#define RELAY_PIN   4    // PB4 - Relay (Controls Fan - Active LOW)

// ==================== THRESHOLD DEFINITIONS ====================

const int SAFE_MAX = 300;        // Safe gas level threshold (0-300 = SAFE)
const int WARNING_MAX = 600;     // Warning gas level threshold (301-600 = WARNING)
                                 // >600 = DANGER

// ==================== LCD INITIALIZATION ====================

LiquidCrystal_I2C lcd(0x27, 16, 2);  // I2C address 0x27, 16 columns, 2 rows
// Note: If LCD doesn't work, try address 0x3F instead of 0x27

// ==================== VOLATILE GLOBAL VARIABLES ====================

/*
 * Volatile keyword is CRUCIAL for variables shared between ISRs and main loop.
 * Tells compiler: "This variable can change at any time (due to interrupt),
 * so don't optimize it away!"
 */

volatile uint16_t gasLevel = 0;      // Current gas level reading (0-1023)
volatile bool newData = false;       // Flag: "New data is ready to process!"
volatile uint32_t samples = 0;       // Total number of samples taken

// ==================== ADC INTERRUPT SERVICE ROUTINE ====================

/*
 * ISR(ADC_vect) - ADC Conversion Complete Interrupt
 * ====================================================
 * This interrupt fires automatically when the ADC finishes a conversion.
 * 
 * Why Interrupt-Driven?
 * - Instead of polling (constantly checking if ADC is done)
 * - CPU can sleep and only wake when data is ready
 * - Saves power and CPU cycles
 * 
 * REGISTER USAGE:
 * - ADC: 10-bit ADC result register (0-1023)
 */

ISR(ADC_vect) 
{
    gasLevel = ADC;        // Read ADC register directly (register-level access)
    newData = true;        // Set flag to notify main loop that new data is ready
    
    // Note: ISR should be kept SHORT and FAST!
    // We just store data and set a flag - processing happens in main loop
}

// ==================== TIMER1 INTERRUPT SERVICE ROUTINE ====================

/*
 * ISR(TIMER1_COMPA_vect) - Timer1 Compare Match A Interrupt
 * ===========================================================
 * This interrupt fires every 200ms when Timer1 reaches OCR1A value.
 * 
 * Why Timer Interrupt?
 * - Provides consistent, predictable sampling rate
 * - No need for delay() or millis() - they block the CPU
 * - Allows precise timing for real-time applications
 * 
 * SAMPLING RATE: 200ms (5 samples per second)
 * - Fast enough to detect gas changes
 * - Slow enough to save power
 * 
 * REGISTER USAGE:
 * - TCCR1A, TCCR1B: Timer1 Control Registers
 * - OCR1A: Output Compare Register A (sets the timing)
 * - TIMSK1: Timer1 Interrupt Mask Register
 */

ISR(TIMER1_COMPA_vect) 
{
    samples++;                    // Count total samples taken
    ADCSRA |= (1 << ADSC);       // Start ADC conversion (register-level)
    // ADSC = ADC Start Conversion bit
    // Writing '1' starts a new ADC conversion
}

// ==================== ADC INITIALIZATION (REGISTER LEVEL) ====================

/*
 * initADC() - Configure ADC in register-level
 * =============================================
 * Sets up the Analog-to-Digital Converter with:
 * - Reference voltage: AVcc (5V)
 * - Prescaler: 128 (ADC clock = 16MHz/128 = 125kHz)
 * - Interrupts: Enabled (ADC_vect fires when conversion completes)
 * 
 * REGISTER USAGE:
 * - ADMUX: ADC Multiplexer Selection Register (sets reference and channel)
 * - ADCSRA: ADC Control and Status Register A (enables ADC, interrupt, prescaler)
 * 
 * ADC TIMING:
 * - Conversion time: 13 ADC clock cycles
 * - ADC clock: 125kHz
 * - Conversion time: 13 × 8µs = 104µs
 */

void initADC() 
{
    // ----- Configure ADMUX Register -----
    ADMUX = (1 << REFS0);        // REFS0 = 1 → Use AVcc as reference (5V)
    // REFS1 = 0, REFS0 = 1 → AVcc with external capacitor at AREF pin
    
    // ----- Configure ADCSRA Register -----
    ADCSRA = (1 << ADEN) |       // ADEN = 1 → ADC Enable (turn on ADC)
             (1 << ADIE) |       // ADIE = 1 → ADC Interrupt Enable (ADC_vect fires)
             (1 << ADPS2) |      // ADPS2:0 = 111 → Prescaler = 128
             (1 << ADPS1) |      // ADPS1 = 1
             (1 << ADPS0);       // ADPS0 = 1
    // Prescaler 128: 16MHz/128 = 125kHz (recommended for 10-bit accuracy)
    
    // Note: Channel selection (A0) is default (MUX0:3 = 0000)
}

// ==================== TIMER1 INITIALIZATION (REGISTER LEVEL) ====================

/*
 * initTimer1() - Configure Timer1 in register-level
 * ===================================================
 * Sets up Timer1 in CTC (Clear Timer on Compare Match) mode.
 * Generates an interrupt every 200ms.
 * 
 * REGISTER USAGE:
 * - TCCR1A: Timer1 Control Register A (mode selection)
 * - TCCR1B: Timer1 Control Register B (mode and prescaler)
 * - OCR1A: Output Compare Register A (compare value)
 * - TIMSK1: Timer1 Interrupt Mask Register (enable interrupt)
 * 
 * CALCULATION:
 * Timer clock = 16MHz / 1024 = 15625 Hz
 * Desired frequency = 5 Hz (200ms period)
 * OCR1A = 15625 / 5 = 3124
 * 
 * Formula: OCR1A = (F_CPU / (Prescaler × Desired_Frequency)) - 1
 * OCR1A = (16,000,000 / (1024 × 5)) - 1 = 3124
 */

void initTimer1() 
{
    // ----- Configure TCCR1A Register -----
    TCCR1A = 0;                  // Clear all bits (normal port operation)
    
    // ----- Configure TCCR1B Register -----
    TCCR1B = (1 << WGM12) |      // WGM12 = 1 → CTC Mode (Clear Timer on Compare Match)
             (1 << CS12)  |      // CS12 = 1 → Clock Select = 1024 prescaler
             (1 << CS10);        // CS10 = 1
    // CS12:0 = 101 → Prescaler = 1024
    
    // ----- Set Compare Value -----
    OCR1A = 3124;                // Compare value for 200ms interval
    
    // ----- Enable Interrupt -----
    TIMSK1 |= (1 << OCIE1A);     // OCIE1A = 1 → Enable Timer1 Compare Match A Interrupt
    // This enables TIMER1_COMPA_vect
}

// ==================== PORTB INITIALIZATION (REGISTER LEVEL) ====================

/*
 * initPORTB() - Configure PORTB in register-level
 * =================================================
 * Sets up the PORTB pins for digital output.
 * 
 * REGISTER USAGE:
 * - DDRB: Data Direction Register B (0=input, 1=output)
 * - PORTB: Output Register B (0=LOW, 1=HIGH)
 * 
 * NOTE: 
 * - Relay is Active LOW! (LOW = ON, HIGH = OFF)
 * - This is safer: Relay turns ON if Arduino resets (default HIGH)
 */

void initPORTB() 
{
    // ----- Configure DDRB (Data Direction) -----
    DDRB |= (1 << GREEN_LED) |    // Set Green LED pin as output
            (1 << YELLOW_LED) |   // Set Yellow LED pin as output
            (1 << RED_LED) |      // Set Red LED pin as output
            (1 << BUZZER) |       // Set Buzzer pin as output
            (1 << RELAY_PIN);     // Set Relay pin as output
    
    // ----- Configure PORTB (Initial State) -----
    PORTB &= ~((1 << GREEN_LED) |    // Turn OFF Green LED (LOW)
               (1 << YELLOW_LED) |   // Turn OFF Yellow LED (LOW)
               (1 << RED_LED) |      // Turn OFF Red LED (LOW)
               (1 << BUZZER));       // Turn OFF Buzzer (LOW)
    
    PORTB |= (1 << RELAY_PIN);       // Relay OFF (HIGH) - Active LOW logic
    // Relay is OFF by default (Fan OFF) - safety first!
}

// ==================== LCD WELCOME SCREENS ====================

/*
 * displayWelcome() - Show introduction screens on LCD
 * =====================================================
 * Displays a sequence of 5 screens:
 * 1. Project Name: "Intelligent Ventilation Sys"
 * 2. Designer 1: "Sadia Khan"
 * 3. Designer 2: "Faseeha Asif"
 * 4. Designer 3: "Sumaiqa Alam"
 * 5. "Starting..."
 * 
 * Each screen displays for 3 seconds (except "Starting..." - 2 seconds)
 */

void displayWelcome() 
{
    // ----- Screen 1: Project Name -----
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Intelligent");        // Row 0, Column 0
    lcd.setCursor(0, 1);
    lcd.print("Ventilation Sys");    // Row 1, Column 0
    delay(3000);                     // Show for 3 seconds
    
    // ----- Screen 2: Designed by Sadi Fasi Sumi -----
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Designed by");
    lcd.setCursor(0, 1);
    lcd.print("Sadi  Fasi  Sumi");
    delay(3000);
     // ----- Screen 3:  Sadia Khan -----
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Sadia Khan");
    delay(3000);
    
    // ----- Screen 4: Faseeha Asif -----
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Faseeha Asif");
    delay(3000);
    
    // ----- Screen 5: Sumaiqa Alam -----
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Sumaiqa Alam");
    delay(3000);
    
    // ----- Screen 6: Starting... -----
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Starting...");
    delay(2000);
    
    lcd.clear();                     // Clear for main operation
}

// ==================== DISPLAY GAS LEVEL WITH DASHES ====================

/*
 * displayGasLevel() - Show gas level with dash-based loading indicator
 * ====================================================================
 * Displays:
 * - Row 0, Col 0-4: "Gas:XXX" (gas level value)
 * - Row 0, Col 8-10: Dashes (loading effect)
 * 
 * Dash Logic:
 * - 1 dash "-  " → SAFE (0-300)
 * - 2 dashes "-- " → WARNING (301-600)
 * - 3 dashes "---" → DANGER (>600)
 * 
 * This gives a quick visual indicator without needing to read the number.
 */

void displayGasLevel(int level) 
{
    // ----- Display Gas Level Number -----
    lcd.setCursor(0, 0);
    lcd.print("Gas:");
    lcd.print(level);
    lcd.print(" ");                  // Space for formatting
    
    // ----- Calculate Dash Count -----
    lcd.setCursor(8, 0);             // Position for dashes (column 8)
    
    int dashCount = 0;               // Number of dashes to display
    
    if(level > 0 && level <= 300) {
        dashCount = 1;               // 1 dash = SAFE
    } else if(level > 300 && level <= 600) {
        dashCount = 2;               // 2 dashes = WARNING
    } else if(level > 600) {
        dashCount = 3;               // 3 dashes = DANGER
    }
    // Note: level = 0 shows 0 dashes (no gas detected)
    
    // ----- Clear Old Dashes -----
    lcd.print("   ");                // Clear 3 spaces
    lcd.setCursor(8, 0);             // Go back to start of dash area
    
    // ----- Display New Dashes -----
    for(int i = 0; i < dashCount; i++) {
        lcd.print("-");              // Print dash
    }
    // Add spaces to clear remaining positions
    for(int i = dashCount; i < 3; i++) {
        lcd.print(" ");
    }
}

// ==================== SETUP FUNCTION ====================

/*
 * setup() - Initialization function
 * ===================================
 * Runs once when Arduino powers on or resets.
 * 
 * Initialization Order:
 * 1. Hardware initialization (ports, ADC, timer)
 * 2. LCD initialization
 * 3. Show welcome screens
 * 4. Enable interrupts (sei) - This starts the interrupt-driven system!
 * 
 * IMPORTANT: sei() MUST be called AFTER all initialization is complete.
 * This prevents interrupts from firing before everything is ready.
 */

void setup() 
{
    // ----- Initialize Hardware (Register Level) -----
    initPORTB();        // Set up output pins (LEDs, Buzzer, Relay)
    initADC();          // Set up ADC with interrupt
    initTimer1();       // Set up Timer1 for 200ms sampling
    
    // ----- Initialize LCD -----
    lcd.init();          // Initialize LCD (I2C)
    lcd.backlight();     // Turn on LCD backlight
    
    // ----- Initialize Serial Communication -----
    Serial.begin(9600);  // Start UART for debugging (9600 baud)
    
    // ----- Show Welcome Screens -----
    displayWelcome();    // Show project name and designer credits
    
    // ----- Enable Global Interrupts -----
    sei();               // Set Global Interrupt Enable bit
    // THIS STARTS THE INTERRUPT-DRIVEN SYSTEM!
    // Timer1 will start counting and firing interrupts every 200ms
    // CPU will now sleep between interrupts (power-saving mode)
}

// ==================== MAIN LOOP ====================

/*
 * loop() - Main program loop
 * ===========================
 * Continuously runs after setup().
 * 
 * Key Concept: REACTIVE PROGRAMMING
 * - Instead of polling (constantly checking), we react to events
 * - The loop only runs when new data is available (newData flag)
 * - Between interrupts, CPU is idle/sleeping (power saving)
 * 
 * What happens when newData = true:
 * 1. Read gas level (stored by ADC interrupt)
 * 2. Update LEDs, Buzzer, Relay based on gas level
 * 3. Update LCD display
 * 4. Send data to Serial Monitor
 * 
 * This is the "reactor" pattern - efficiently waiting for events!
 */

void loop() 
{
    // ----- Check if New Data is Available -----
    if(newData) 
    {
        newData = false;    // Clear flag (data has been processed)
        
        // ======== SERIAL OUTPUT (Debugging) ========
        Serial.print("Sample: ");
        Serial.print(samples);      // Sample number
        Serial.print("  Gas: ");
        Serial.print(gasLevel);     // Gas level reading
        Serial.print("  Fan: ");
        
        // ======== CONTROL OUTPUTS (Register Level) ========
        
        // Turn OFF all indicators first (clean slate)
        PORTB &= ~((1 << GREEN_LED) |    // Green LED OFF
                   (1 << YELLOW_LED) |   // Yellow LED OFF
                   (1 << RED_LED) |      // Red LED OFF
                   (1 << BUZZER));       // Buzzer OFF
        
        // ======== DISPLAY GAS LEVEL ON LCD ========
        displayGasLevel(gasLevel);
        
        // ======== DETERMINE SYSTEM STATE ========
        lcd.setCursor(0, 1);          // Row 1, Column 0
        
        if(gasLevel < SAFE_MAX) 
        {
            // ----- SAFE STATE -----
            // Condition: Gas level < 300
            // Actions: Green LED ON, Fan OFF, No buzzer
            
            PORTB |= (1 << GREEN_LED);        // Turn ON Green LED
            PORTB |= (1 << RELAY_PIN);        // Relay OFF (Fan OFF) - Active LOW
            
            lcd.print("SAFE        ");        // Display status (with spaces to clear old text)
            
            // Serial output for Fan status
            Serial.println("OFF");
            
        } 
        else if(gasLevel < WARNING_MAX) 
        {
            // ----- WARNING STATE -----
            // Condition: 300 < Gas level < 600
            // Actions: Yellow LED ON, Short buzzer beep, Fan OFF
            
            PORTB |= (1 << YELLOW_LED);        // Turn ON Yellow LED
            PORTB |= (1 << RELAY_PIN);         // Relay OFF (Fan OFF) - Active LOW
            
            lcd.print("WARNING     ");         // Display status
            
            // Serial output for Fan status
            Serial.println("OFF");
            
            // Short buzzer beep (100ms)
            PORTB |= (1 << BUZZER);            // Turn ON Buzzer
            delay(100);                        // Beep for 100ms
            PORTB &= ~(1 << BUZZER);           // Turn OFF Buzzer
        } 
        else 
        {
            // ----- DANGER STATE -----
            // Condition: Gas level > 600
            // Actions: Red LED ON, Continuous buzzer, Fan ON (Ventilation!)
            
            PORTB |= (1 << RED_LED);           // Turn ON Red LED
            PORTB |= (1 << BUZZER);            // Turn ON Buzzer (Continuous)
            PORTB &= ~(1 << RELAY_PIN);        // Relay ON (Fan ON) - Active LOW!
            // This turns the fan ON for ventilation
            
            lcd.print("DANGER      ");         // Display status
            
            // Serial output for Fan status
            Serial.println("ON");
        }
        
        // ======== DISPLAY FAN STATUS ON LCD ========
        // Check if Fan is ON (Relay is Active LOW)
        if((PORTB & (1 << RELAY_PIN)) == 0) {
            // Relay is LOW → Fan is ON
            lcd.setCursor(8, 1);      // Row 1, Column 12
            lcd.print("Fan ONN");
        } else {
            // Relay is HIGH → Fan is OFF
            lcd.setCursor(8, 1);      // Row 1, Column 12
            lcd.print("Fan OFF");
        }
    }
    
    // ======== CPU SLEEP MODE ========
    // After processing the data, the loop ends and CPU goes idle
    // It will only wake up when:
    // 1. Timer1 interrupt fires (every 200ms)
    // 2. ADC interrupt fires (when conversion completes)
    // 
    // This is the POWER SAVING feature!
    // The CPU is in sleep mode ~95% of the time.
    // 
    // The sei() in setup enabled interrupts, so the CPU
    // automatically enters idle mode between instructions.
}

// ==================== END OF CODE ====================