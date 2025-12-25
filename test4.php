<?php
//$exePath = '"C:\\Rajnish_PC_Data\\Data_backup_25_11_2023\\D Drive\\Anydesk.exe"';
$exePath = '"C:\\Rajnish_PC_Data\\Data_backup_25_11_2023\\Downloads\\Firefox Installer.exe"';

// Launch using shell_exec
shell_exec('start "" ' . $exePath);
echo "✅ Firefox launched using shell_exec()\n";

// Optional: Launch using popen (also works)
//pclose(popen("start /B " . $exePath, "r"));
echo "✅ Firefox launched using popen()\n";
?>
