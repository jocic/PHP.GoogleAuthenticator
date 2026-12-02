<?php
    
    /**
     * Example 05: Code Validation
     *
     * Demonstrates how to validate a one-time password (TOTP) provided by
     * the user against an account's secret.
     */
    
    require __DIR__ . "/vendor/autoload.php";
    
    use Jocic\GoogleAuthenticator\Account;
    use Jocic\GoogleAuthenticator\Secret;
    use Jocic\GoogleAuthenticator\Validator;
    
    /////////////////////////////////////////////////
    
    $validator = new Validator();
    
    $account = new Account(
        "My Service",
        "john@doe.com",
        "RMB4AMUMDHODBYNR"
    );
    
    $user_code = "123456";
    
    echo "Validating code: " . $user_code . "\n";
    
    if ($validator->isValid($user_code, "RMB4AMUMDHODBYNR"))
    {
        echo "Code is VALID - Authentication Successful\n";
    }
    else
    {
        echo "Code is INVALID - Authentication Failed\n";
    }
