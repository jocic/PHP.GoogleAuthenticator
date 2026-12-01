<?php
    
    /**
     * Example 01: Creating a Secret
     *
     * Demonstrates how to generate a random secret that can be used for
     * implementing Multi-Factor Authentication.
     */
    
    require __DIR__ . "/vendor/autoload.php";
    
    /////////////////////////////////////////////////
    
    use Jocic\GoogleAuthenticator\Secret;
    
    /////////////////////////////////////////////////
    
    $secret = new Secret();
    
    $secret_value  = $secret->getValue();
    $secret_length = strlen($secret_value);
    $secret_valid  = $secret->isValid($secret_value) ? "Yes" : "No";
    
    echo "Value:  $secret_value\n";
    echo "Length: $secret_length\n";
    echo "Valid:  $secret_valid\n";
