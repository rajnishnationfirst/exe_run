<?php

try {
    $wmi = new COM("winmgmts://./root/cimv2");
    $process = $wmi->Get("Win32_Process");
    $result = $process->Create($exePath);

    if (is_object($result) && property_exists($result, 'ReturnValue')) {
        if ($result->ReturnValue === 0) {
            echo "AnyDesk launched via WMI, PID: {$result->ProcessId}\n";
        } else {
            echo "WMI failed, code: {$result->ReturnValue}\n";
        }
    } else {
        echo "WMI result was invalid or empty\n";
    }
} catch (Throwable $e) {
    echo "COM/WMI exception: " . $e->getMessage() . "\n";
}
?>