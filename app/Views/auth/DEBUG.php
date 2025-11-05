<!DOCTYPE html>
<html>
<head>
    <title>Debug Info</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .info { background: #e7f3ff; padding: 15px; margin: 10px 0; border-left: 4px solid #2196F3; }
        .success { background: #d4edda; border-left-color: #28a745; }
        .error { background: #f8d7da; border-left-color: #dc3545; }
        pre { background: #f4f4f4; padding: 10px; overflow-x: auto; }
        h2 { color: #333; border-bottom: 2px solid #333; padding-bottom: 5px; }
    </style>
</head>
<body>
    <h1>🔍 CodeIgniter Debug Information</h1>
    
    <div class="info">
        <h2>Environment</h2>
        <pre><?php 
        echo "CI Environment: " . ENVIRONMENT . "\n";
        echo "Base URL: " . base_url() . "\n";
        echo "Current URL: " . current_url() . "\n";
        echo "PHP Version: " . PHP_VERSION . "\n";
        ?></pre>
    </div>

    <div class="info">
        <h2>Request Information</h2>
        <pre><?php 
        $request = \Config\Services::request();
        echo "Request Method: " . $request->getMethod() . "\n";
        echo "Request URI: " . $request->getUri() . "\n";
        echo "Is AJAX: " . ($request->isAJAX() ? 'Yes' : 'No') . "\n";
        echo "Is Secure: " . ($request->isSecure() ? 'Yes' : 'No') . "\n";
        ?></pre>
    </div>

    <div class="info">
        <h2>Session Information</h2>
        <pre><?php 
        $session = session();
        echo "Session ID: " . session_id() . "\n";
        echo "Session Data:\n";
        print_r($session->get());
        ?></pre>
    </div>

    <div class="info">
        <h2>POST Test Form</h2>
        <form method="POST" action="<?= base_url('auth/register') ?>">
            <?= csrf_field() ?>
            <input type="text" name="name" value="Test User" placeholder="Name"><br><br>
            <input type="email" name="email" value="test@example.com" placeholder="Email"><br><br>
            <input type="password" name="password" value="password123" placeholder="Password"><br><br>
            <input type="password" name="password_confirm" value="password123" placeholder="Confirm"><br><br>
            <button type="submit">Submit Test Registration</button>
        </form>
    </div>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <div class="success">
        <h2>POST Data Received</h2>
        <pre><?php print_r($_POST); ?></pre>
    </div>
    <?php endif; ?>

    <div class="info">
        <h2>Database Connection Test</h2>
        <pre><?php 
        try {
            $db = \Config\Database::connect();
            echo "✓ Database connection successful!\n";
            echo "Database: " . $db->database . "\n";
            echo "Driver: " . $db->DBDriver . "\n";
            
            $query = $db->query("SHOW TABLES LIKE 'users'");
            if ($query->getNumRows() > 0) {
                echo "✓ 'users' table exists\n";
                
                $fields = $db->getFieldData('users');
                echo "\nTable Structure:\n";
                foreach ($fields as $field) {
                    echo "  - {$field->name} ({$field->type})\n";
                }
            } else {
                echo "✗ 'users' table does NOT exist!\n";
            }
        } catch (\Exception $e) {
            echo "✗ Database Error: " . $e->getMessage() . "\n";
        }
        ?></pre>
    </div>

    <div class="info">
        <h2>Routes Test</h2>
        <pre><?php 
        echo "Register URL: " . base_url('auth/register') . "\n";
        echo "Login URL: " . base_url('auth/login') . "\n";
        echo "Dashboard URL: " . base_url('dashboard') . "\n";
        ?></pre>
    </div>

    <div class="info">
        <h2>Recent Logs</h2>
        <pre><?php 
        $logPath = WRITEPATH . 'logs/log-' . date('Y-m-d') . '.php';
        if (file_exists($logPath)) {
            $logs = file_get_contents($logPath);
            $lines = explode("\n", $logs);
            $recentLogs = array_slice($lines, -30); 
            echo implode("\n", $recentLogs);
        } else {
            echo "No log file found for today.";
        }
        ?></pre>
    </div>

    <div class="info">
        <h2>Quick Links</h2>
        <p>
            <a href="<?= base_url('auth/register') ?>">→ Go to Register Page</a><br>
            <a href="<?= base_url('auth/login') ?>">→ Go to Login Page</a><br>
            <a href="<?= base_url('dashboard') ?>">→ Go to Dashboard</a>
        </p>
    </div>
</body>
</html>