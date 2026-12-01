<?php
    
    /**
     * Example 02: Secret Creation Methods
     *
     * Demonstrates the three available methods for generating secrets:
     *   - METHOD_BASE       - picks random Base 32 values (default).
     *   - METHOD_NUMERICAL  - picks random numbers between 0 and 255.
     *   - METHOD_BINARY     - picks random bits.
     */
    
    require __DIR__ . "/vendor/autoload.php";
    
    /////////////////////////////////////////////////
    
    use Jocic\GoogleAuthenticator\Secret;
    
    /////////////////////////////////////////////////
    
    $methods = [
        Secret::METHOD_BASE      => "Base Method",
        Secret::METHOD_NUMERICAL => "Numerical Method",
        Secret::METHOD_BINARY    => "Binary Method",
    ];
    
    foreach ($methods as $method_code => $method_label)
    {
        $secret = new Secret($method_code);
        
        $secret_value = $secret->getValue();
        $secret_valid = $secret->isValid($secret_value) ? "Yes" : "No";
        
        echo $method_label . ":\n";
        echo "  Secret: $secret_value\n";
        echo "  Valid:  $secret_valid\n";
    }
