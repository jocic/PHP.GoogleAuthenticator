<?php
    
    /**
     * Example 03: Setting an Existing Secret
     *
     * Demonstrates how to set a previously generated (or imported) secret
     * value on a new Secret instance.
     */
    
    require __DIR__ . "/vendor/autoload.php";
    
    use Jocic\GoogleAuthenticator\Secret;
    
    /////////////////////////////////////////////////
    
    $existing_secret = "RMB4AMUMDHODBYNR";
    
    try
    {
        $secret = new Secret($existing_secret);
        
        echo "Secret set successfully: " . $secret->getValue() . "\n";
    }
    catch (\Exception $e)
    {
        echo "Failed to set secret: " . $e->getMessage() . "\n";
    }
    
    /////////////////////////////////////////////////
    
    try
    {
        $secret->setValue("4JT4TVALIJOHCRZX");
        
        echo "Secret updated successfully: " . $secret->getValue() . "\n";
    }
    catch (\Exception $e)
    {
        echo "Failed to update secret: " . $e->getMessage() . "\n";
    }
