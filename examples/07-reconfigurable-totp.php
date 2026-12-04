<?php
    
    /**
     * Example 07: Reconfigurable TOTP
     *
     * Demonstrates how to generate a QR code for an account using the
     * non-generic (reconfigured) TOTP parameters.
     * 
     * Note: Google Authenticator will always default to the 30-second
     * refresh period regardless of what you set it to.
     */
    
    require __DIR__ . "/vendor/autoload.php";
    
    use Jocic\GoogleAuthenticator\Account;
    use Jocic\GoogleAuthenticator\Encoder;
    use Jocic\GoogleAuthenticator\Password;
    use Jocic\GoogleAuthenticator\QrCode;
    use Jocic\GoogleAuthenticator\Encoders\Endroid;
    
    /////////////////////////////////////////////////
    
    $encoder = new Endroid();
    
    $encoder->setSize(300);
    $encoder->setMargin(10);
    $encoder->setBackgroundColor("#ffffff");
    $encoder->setForegroundColor("#000000");
    $encoder->setErrorCorrection(Encoder::ECC_MEDIUM);
    $encoder->setFormat(Encoder::FORMAT_PNG);
    
    $qrCode = new QrCode();
    
    $qrCode->setDirectory(sys_get_temp_dir());
    $qrCode->setFilename("example-qr.png");
    $qrCode->setEncoder($encoder);
    
    $account = new Account();
    
    $account->setService("Admin Section");
    $account->setIdentifier("john@doe.com");
    $account->setSecret("RMB4AMUMDHODBYNR");
    
    $account->getPassword()->setAlgorithm(Password::HASH_SHA512);
    $account->getPassword()->setPeriod(30);
    $account->getPassword()->setLength(8);
    
    if ($qrCode->generate($account))
    {
        echo "File Path\n";
        echo "  " . $qrCode->getPath() . "\n\n";
        
        echo "Embeddable Data\n";
        echo "  " . $qrCode->getEncoder()->getEmbeddable() . "\n\n";
        
        echo "OTP URI\n";
        echo "  " . $account->getUri() . "\n\n";
        
        echo "Current TOTP\n";
        echo "  " . $account->getPassword()->generate() . "\n";
    }
    else
    {
        echo "QR code generation failed.\n";
    }
