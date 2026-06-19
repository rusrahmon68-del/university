$ErrorActionPreference = "Continue"

$Root = "C:\xampp\htdocs\web"
$Php = "C:\xampp\php\php.exe"
$ReportDir = Join-Path $Root "_reports"

if (!(Test-Path $ReportDir)) {
    New-Item -ItemType Directory -Path $ReportDir | Out-Null
}

$DatePart = Get-Date -Format "yyyyMMdd-HHmmss"
$ReportFile = Join-Path $ReportDir ("php-check-" + $DatePart + ".txt")

Set-Content -Path $ReportFile -Value "PROJECT CHECK REPORT" -Encoding UTF8
Add-Content -Path $ReportFile -Value ("Root: " + $Root) -Encoding UTF8
Add-Content -Path $ReportFile -Value ("Date: " + (Get-Date)) -Encoding UTF8
Add-Content -Path $ReportFile -Value "" -Encoding UTF8

$PhpFiles = Get-ChildItem -Path $Root -Filter "*.php" -Recurse | Where-Object {
    $_.FullName -notlike "*\vendor\*" -and
    $_.FullName -notlike "*\_reports\*"
}

$ErrorCount = 0

foreach ($File in $PhpFiles) {
    $Relative = $File.FullName.Replace($Root + "\", "")

    $Output = & $Php -l $File.FullName 2>&1

    if ($LASTEXITCODE -eq 0) {
        Add-Content -Path $ReportFile -Value ("[OK] " + $Relative) -Encoding UTF8
    } else {
        $ErrorCount++

        Add-Content -Path $ReportFile -Value ("[ERROR] " + $Relative) -Encoding UTF8
        Add-Content -Path $ReportFile -Value $Output -Encoding UTF8
        Add-Content -Path $ReportFile -Value "" -Encoding UTF8
    }
}

Add-Content -Path $ReportFile -Value "" -Encoding UTF8
Add-Content -Path $ReportFile -Value "================ HTML CSS SIMPLE CHECKS ================" -Encoding UTF8

foreach ($File in $PhpFiles) {
    $Relative = $File.FullName.Replace($Root + "\", "")
    $Content = Get-Content -Path $File.FullName -Raw -Encoding UTF8

    if ($Content -match '<style>[\s\S]*<style>') {
        Add-Content -Path $ReportFile -Value ("[WARNING] nested style tag found: " + $Relative) -Encoding UTF8
    }

    if ($Content -match '\.\.[a-zA-Z0-9_-]+') {
        Add-Content -Path $ReportFile -Value ("[WARNING] broken CSS selector like ..class found: " + $Relative) -Encoding UTF8
    }

    $OpenNav = ([regex]::Matches($Content, '<nav\b')).Count
    $CloseNav = ([regex]::Matches($Content, '</nav>')).Count

    if ($OpenNav -ne $CloseNav) {
        Add-Content -Path $ReportFile -Value ("[WARNING] nav tags mismatch: " + $Relative + " | open=" + $OpenNav + " close=" + $CloseNav) -Encoding UTF8
    }

    $OpenStyle = ([regex]::Matches($Content, '<style\b')).Count
    $CloseStyle = ([regex]::Matches($Content, '</style>')).Count

    if ($OpenStyle -ne $CloseStyle) {
        Add-Content -Path $ReportFile -Value ("[WARNING] style tags mismatch: " + $Relative + " | open=" + $OpenStyle + " close=" + $CloseStyle) -Encoding UTF8
    }
}

Add-Content -Path $ReportFile -Value "" -Encoding UTF8
Add-Content -Path $ReportFile -Value ("TOTAL PHP SYNTAX ERRORS: " + $ErrorCount) -Encoding UTF8

Write-Host ""
Write-Host "Done. Report created:" -ForegroundColor Green
Write-Host $ReportFile -ForegroundColor Yellow
Write-Host ""

Get-Content -Path $ReportFile