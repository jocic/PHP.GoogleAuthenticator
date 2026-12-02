<?php
    
    /**
     * Example 04: Creating an Account
     *
     * Demonstrates how to create an Account that bundles a service name,
     * an account name, and a secret together. Accounts are used for code
     * generation and QR code creation.
     */
    
    require __DIR__ . "/vendor/autoload.php";
    
    use Jocic\GoogleAuthenticator\Account;
    use Jocic\GoogleAuthenticator\Secret;
    
    /////////////////////////////////////////////////
    
    $account_1 = new Account(
        "My Service",
        "john@doe.com",
        "RMB4AMUMDHODBYNR"
    );
    
    echo "Account\n";
    echo "  Service: " . $account_1->getService() . "\n";
    echo "  Name:    " . $account_1->getName() . "\n";
    echo "  Secret:  " . $account_1->getSecret()->getValue() . "\n\n";
    
    /////////////////////////////////////////////////
    
    $account_2 = new Account();
    
    $account_2->setService("Hosting ABC");
    $account_2->setName("jane@doe.com");
    $account_2->setSecret(new Secret());
    
    echo "Account\n";
    echo "  Service: " . $account_2->getService() . "\n";
    echo "  Name:    " . $account_2->getName() . "\n";
    echo "  Secret:  " . $account_2->getSecret()->getValue() . "\n";
