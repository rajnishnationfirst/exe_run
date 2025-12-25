<?php
// Remote system credentials
$remote_host = "192.168.100.164";


$username = "WORKGROUP\\AUDUSER"; 
$password = "dbpassword";    
$exe_path = "C:\\Rajnish_PC_Data\\Data_backup_25_11_2023\\D Drive\\Anydesk.exe";

// Method 1: Using PSExec
function executePSExec($remote_host, $username, $password, $exe_path) {
    try {
        $psexec_path = "C:\\PSTools\\PsExec.exe";
        $command = "$psexec_path \\\\$remote_host -u $username -p $password \"$exe_path\"";
        
        $output = [];
        $return_var = 0;
        exec($command, $output, $return_var);
        
        if ($return_var === 0) {
            echo "Successfully executed Anydesk.exe using PSExec\n";
            echo "Output: " . implode("\n", $output);
            return true;
        } else {
            echo "PSExec execution failed. Return code: $return_var\n";
            echo "Error output: " . implode("\n", $output);
            return false;
        }
    } catch (Exception $e) {
        echo "PSExec Exception: " . $e->getMessage() . "\n";
        return false;
    }
}

// Method 2: Using WMI
function executeWMI($remote_host, $exe_path) {
    try {
        // Create WMI connection string with credentials
        $connection = "winmgmts:{impersonationLevel=impersonate,authenticationLevel=pktPrivacy}!//" . 
                     $remote_host;
        
        $wmi = new COM($connection);
        $process = $wmi->Get("Win32_Process");
        
        $result = $process->Create($exe_path);
        
        if ($result->ReturnValue === 0) {
            echo "Successfully executed Anydesk.exe using WMI\n";
            echo "Process ID: " . $result->ProcessId . "\n";
            return true;
        } else {
            echo "WMI execution failed. Return code: " . $result->ReturnValue . "\n";
            return false;
        }
    } catch (Exception $e) {
        echo "WMI Exception: " . $e->getMessage() . "\n";
        return false;
    }
}

// Try both methods
try {
    // First try PSExec
    if (!executePSExec($remote_host, $username, $password, $exe_path)) {
        echo "PSExec method failed, trying WMI...\n";
        
        // If PSExec fails, try WMI
        if (!executeWMI($remote_host, $exe_path)) {
            echo "Both execution methods failed\n";
        }
    }
    
} catch (Exception $e) {
    echo "Main Exception: " . $e->getMessage() . "\n";
    // Log error or send notification
    error_log("Remote execution failed: " . $e->getMessage());
}

// Add logging function
function logError($message) {
    $log_file = "remote_execution.log";
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
}
?>
