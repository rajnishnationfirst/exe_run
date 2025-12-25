<?php
/* --------------------------------------------------------------------
   Run C:\Rajnish_PC_Data\Data_backup_25_11_2023\D Drive\Anydesk.exe
   LOCALLY on the same laptop that’s executing this PHP script
---------------------------------------------------------------------*/

// Absolute path to Anydesk.exe (escape back‑slashes, wrap in quotes).
//$exePath = '"C:\\Rajnish_PC_Data\\Data_backup_25_11_2023\\Anydesk.exe"';

$exePath = '"C:\\Rajnish_PC_Data\\Data_backup_25_11_2023\\Downloads\\Firefox Installer.exe"';

/* ----------  METHOD 1: plain exec() / shell_exec()  -----------------
   `start ""` tells cmd.exe to open it in its own window and return
   immediately (non‑blocking).  */
$cmd = 'start "" ' . $exePath;      // note the empty title argument ""
shell_exec($cmd);                   // or exec($cmd);
echo "AnyDesk launched with shell_exec()\n";

/* ----------  METHOD 2: popen()/pclose()  -----------------------------
   Keeps PHP truly asynchronous/non‑blocking.  */
pclose(popen("start /B " . $exePath, "r"));
echo "AnyDesk launched with popen()\n";
echo "2nd AnyDesk launched with popen()\n";

/* ----------  METHOD 3: WMI / COM (needs php_com_dotnet enabled) ------
   Gives you the new process ID back if you need it.  */
try {
    $wmi      = new COM("winmgmts://./root/cimv2");   // “.” = this computer
    $process  = $wmi->Get("Win32_Process");
    $result   = $process->Create($exePath);
    if ($result->ReturnValue === 0) {
        echo "AnyDesk launched via WMI, PID: {$result->ProcessId}\n";
    } else {
        echo "WMI failed, code: {$result->ReturnValue}\n";
    }
} catch (Throwable $e) {
    echo "COM/WMI exception: " . $e->getMessage() . "\n";
}
?>
