# ============================================================
# test_sms.ps1
# GSM SMS Test Script using PowerShell
# For SIM800L / SIM900 / GSM modem via USB Serial CH340
# Example port: COM9
# ============================================================

param(
    [string]$Port = "COM9",
    [string]$Mobile = "09499028728",
    [string]$StudentName = "Juan Dela Cruz",
    [string]$Status = "Test Message"
)

# -------------------------------
# SETTINGS
# -------------------------------
$BaudRate = 9600
$ReadTimeout = 5000
$WriteTimeout = 5000

$SchoolName = "JAEN NHS ATTENDANCE"

$DateNow = Get-Date -Format "MMMM dd, yyyy"
$TimeNow = Get-Date -Format "hh:mm tt"

$Message = @"
$SchoolName

Student: $StudentName
Status: $Status
Date: $DateNow
Time: $TimeNow

This is an automated message.
DO NOT REPLY.
"@

# -------------------------------
# FUNCTIONS
# -------------------------------
function Send-ATCommand {
    param(
        [System.IO.Ports.SerialPort]$Serial,
        [string]$Command,
        [int]$DelayMs = 1000
    )

    Write-Host ">> $Command" -ForegroundColor Cyan

    $Serial.WriteLine($Command)
    Start-Sleep -Milliseconds $DelayMs

    try {
        $response = $Serial.ReadExisting()
        if ($response.Trim() -ne "") {
            Write-Host $response -ForegroundColor Gray
        }
        return $response
    } catch {
        return ""
    }
}

function Wait-GSMResponse {
    param(
        [System.IO.Ports.SerialPort]$Serial,
        [int]$Seconds = 15
    )

    $allResponse = ""
    $endTime = (Get-Date).AddSeconds($Seconds)

    while ((Get-Date) -lt $endTime) {
        Start-Sleep -Milliseconds 500

        try {
            $part = $Serial.ReadExisting()
            if ($part -ne "") {
                $allResponse += $part
                Write-Host $part -ForegroundColor Gray

                if ($allResponse -match "\+CMGS:" -or $allResponse -match "OK") {
                    break
                }

                if ($allResponse -match "ERROR") {
                    break
                }
            }
        } catch {
            break
        }
    }

    return $allResponse
}

# -------------------------------
# START
# -------------------------------
Write-Host ""
Write-Host "============================================" -ForegroundColor Yellow
Write-Host " GSM SMS TEST" -ForegroundColor Yellow
Write-Host "============================================" -ForegroundColor Yellow
Write-Host "Port: $Port"
Write-Host "Mobile: $Mobile"
Write-Host "Student: $StudentName"
Write-Host "Status: $Status"
Write-Host ""

try {
    $serial = New-Object System.IO.Ports.SerialPort
    $serial.PortName = $Port
    $serial.BaudRate = $BaudRate
    $serial.Parity = [System.IO.Ports.Parity]::None
    $serial.DataBits = 8
    $serial.StopBits = [System.IO.Ports.StopBits]::One
    $serial.Handshake = [System.IO.Ports.Handshake]::None
    $serial.ReadTimeout = $ReadTimeout
    $serial.WriteTimeout = $WriteTimeout
    $serial.NewLine = "`r"

    Write-Host "[INFO] Opening serial port $Port..." -ForegroundColor Yellow
    $serial.Open()

    Start-Sleep -Seconds 2

    if (!$serial.IsOpen) {
        throw "Could not open serial port."
    }

    Write-Host "[OK] Serial port opened." -ForegroundColor Green

    # Clear old buffer
    $serial.DiscardInBuffer()
    $serial.DiscardOutBuffer()

    # Basic AT test
    $res = Send-ATCommand -Serial $serial -Command "AT" -DelayMs 1000

    # Disable echo
    Send-ATCommand -Serial $serial -Command "ATE0" -DelayMs 1000 | Out-Null

    # Check SIM
    Send-ATCommand -Serial $serial -Command "AT+CPIN?" -DelayMs 1000 | Out-Null

    # Check signal
    Send-ATCommand -Serial $serial -Command "AT+CSQ" -DelayMs 1000 | Out-Null

    # Check network registration
    Send-ATCommand -Serial $serial -Command "AT+CREG?" -DelayMs 1000 | Out-Null

    # SMS text mode
    Send-ATCommand -Serial $serial -Command "AT+CMGF=1" -DelayMs 1000 | Out-Null

    # Set character set
    Send-ATCommand -Serial $serial -Command 'AT+CSCS="GSM"' -DelayMs 1000 | Out-Null

    Write-Host ""
    Write-Host "[INFO] Sending SMS..." -ForegroundColor Yellow
    Write-Host "Message:"
    Write-Host "--------------------------------------------"
    Write-Host $Message
    Write-Host "--------------------------------------------"

    # Send SMS command
    $serial.WriteLine("AT+CMGS=`"$Mobile`"")
    Start-Sleep -Seconds 2

    $prompt = $serial.ReadExisting()
    Write-Host $prompt -ForegroundColor Gray

    # Message + CTRL+Z
    $ctrlZ = [char]26
    $serial.Write($Message + $ctrlZ)

    $finalResponse = Wait-GSMResponse -Serial $serial -Seconds 30

    if ($finalResponse -match "\+CMGS:" -or $finalResponse -match "OK") {
        Write-Host ""
        Write-Host "[SUCCESS] SMS sent or accepted by GSM module." -ForegroundColor Green
    } else {
        Write-Host ""
        Write-Host "[FAILED] SMS may not have been sent. Check SIM load, signal, antenna, and COM port." -ForegroundColor Red
    }

} catch {
    Write-Host ""
    Write-Host "[ERROR] $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
    Write-Host "Possible fixes:" -ForegroundColor Yellow
    Write-Host "1. Check Device Manager kung tama ang COM port."
    Write-Host "2. Close Arduino Serial Monitor or any app using the COM port."
    Write-Host "3. Make sure may SIM card, load, signal, and antenna."
    Write-Host "4. Try COM9 based sa screenshot mo: USB-SERIAL CH340 (COM9)."
} finally {
    if ($serial -and $serial.IsOpen) {
        Start-Sleep -Milliseconds 500
        $serial.Close()
        Write-Host "[INFO] Serial port closed." -ForegroundColor Yellow
    }
}