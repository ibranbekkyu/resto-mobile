$target = "d:\MobileApp\resto\jalankan_api.bat"
$shortcutDir = "$env:APPDATA\Microsoft\Windows\Start Menu\Programs\Startup"
$shortcutPath = Join-Path $shortcutDir "Delicioso_API.lnk"

Write-Host "Creating shortcut for $target..."
Write-Host "Shortcut location: $shortcutPath"

try {
    $shell = New-Object -ComObject WScript.Shell
    $shortcut = $shell.CreateShortcut($shortcutPath)
    $shortcut.TargetPath = $target
    $shortcut.WorkingDirectory = "d:\MobileApp\resto"
    $shortcut.WindowStyle = 7 # Minimized
    $shortcut.Save()
    Write-Host "SUCCESS: Shortcut created successfully!" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Failed to create shortcut. $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}
