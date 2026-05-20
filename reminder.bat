@echo off
echo Starting reminder script at %date% %time% >> "C:\Programming\XAMPP\htdocs\sadproj\ParishReservation\batch_log.txt"
"C:\Programming\XAMPP\php\php.exe" -f "C:\Programming\XAMPP\htdocs\sadproj\ParishReservation\email-reminder.php" >> "C:\Programming\XAMPP\htdocs\sadproj\ParishReservation\batch_log.txt" 2>&1
echo Finished at %date% %time% >> "C:\Programming\XAMPP\htdocs\sadproj\ParishReservation\batch_log.txt"