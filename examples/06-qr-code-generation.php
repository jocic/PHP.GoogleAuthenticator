<?php
    
    /**
     * Example 06: QR Code Generation
     *
     * Demonstrates how to generate a QR code for an account using the
     * built-in Endroid encoder (local, no external API required). The QR
     * code can be saved to a file or embedded as a Base64 data URI.
     */
    
    require __DIR__ . "/vendor/autoload.php";
    
    use Jocic\GoogleAuthenticator\Account;
    use Jocic\GoogleAuthenticator\Encoder;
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
    
    if ($qrCode->generate($account))
    {
        echo "File Path\n";
        echo "  " . $qrCode->getPath() . "\n\n";
        
        echo "Embeddable Data\n";
        echo "  " . $qrCode->getEncoder()->getEmbeddable() . "\n\n";
        
        echo "Current TOTP\n";
        echo "  " . $account->getPassword()->generate() . "\n";
    }
    else
    {
        echo "QR code generation failed.\n";
    }
