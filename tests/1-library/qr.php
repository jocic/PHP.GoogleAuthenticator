<?php
    
    /*******************************************************************\
    |* Author: Djordje Jocic                                           *|
    |* Year: 2026                                                      *|
    |* License: MIT License (MIT)                                      *|
    |* =============================================================== *|
    |* Personal Website: http://www.djordjejocic.com/                  *|
    |* =============================================================== *|
    |* Permission is hereby granted, free of charge, to any person     *|
    |* obtaining a copy of this software and associated documentation  *|
    |* files (the "Software"), to deal in the Software without         *|
    |* restriction, including without limitation the rights to use,    *|
    |* copy, modify, merge, publish, distribute, sublicense, and/or    *|
    |* sell copies of the Software, and to permit persons to whom the  *|
    |* Software is furnished to do so, subject to the following        *|
    |* conditions.                                                     *|
    |* --------------------------------------------------------------- *|
    |* The above copyright notice and this permission notice shall be  *|
    |* included in all copies or substantial portions of the Software. *|
    |* --------------------------------------------------------------- *|
    |* THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, *|
    |* EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES *|
    |* OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND        *|
    |* NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT     *|
    |* HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,    *|
    |* WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, RISING     *|
    |* FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR   *|
    |* OTHER DEALINGS IN THE SOFTWARE.                                 *|
    \*******************************************************************/
    
    use PHPUnit\Framework\TestCase;
    
    use Jocic\GoogleAuthenticator\Secret;
    use Jocic\GoogleAuthenticator\Account;
    use Jocic\GoogleAuthenticator\Encoder;
    use Jocic\GoogleAuthenticator\QrCode;
    use Jocic\GoogleAuthenticator\Encoders\Endroid;
    
    /**
     * <i>TestQr</i> class is used for testing method implementation
     * of the class <i>QrCode</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestQr extends TestCase
    {
        /*****************\
        |* DEFAULT STATE *|
        \*****************/
        
        /**
         * Tests the default state of a freshly instantiated object.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testDefaults() : void
        {
            $qrCode = new QrCode();
            
            $this->assertSame(null,
                $qrCode->getDirectory());
            
            $this->assertSame(null,
                $qrCode->getFilename());
                
            $this->assertSame(null,
                $qrCode->getPath());
                
            $this->assertSame(null,
                $qrCode->getEncoder());
        }
        
        /*********************\
        |* GET & SET METHODS *|
        \*********************/
        
        /**
         * Tests <i>setDirectory</i> & <i>getDirectory</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testDirectoryMethods() : void
        {
            // Step 1 - Test Valid Paths
            
            $qrCode = new QrCode();
            
            $tmpDir = sys_get_temp_dir();
            $subDir = "$tmpDir/dir";
            
            if (!file_exists($subDir))
            {
                mkdir($subDir);
            }
            
            $validValues = [
                "$tmpDir"     => $tmpDir,
                "$tmpDir "    => $tmpDir,
                " $tmpDir"    => $tmpDir,
                " $tmpDir "   => $tmpDir,
                "$subDir/../" => $tmpDir,
            ];
            
            foreach ($validValues as $relativeDirectory
                => $absoluteDirectory)
            {
                $qrCode->setDirectory($relativeDirectory);
                
                $this->assertSame($absoluteDirectory,
                    $qrCode->getDirectory());
            }
            
            // Step 2 - Test Invalid Paths
            
            $qr = new QrCode();
            
            $invalidValues = [
                "/tmp1", "/tmp2  ", "  /tmp3  ", "/tmp4/../"
            ];
            
            foreach ($invalidValues as $testValue)
            {
                try
                {
                    $qrCode->setDirectory($testValue);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertEquals("Invalid directory provided.",
                        $e->getMessage());
                }
            }
        }
        
        /**
         * Tests <i>setFilename</i> & <i>getFilename</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testFilenameMethods() : void
        {
            // Step 1 - Test Valid Filenames
            
            $qrCode = new QrCode();
            
            $testValues = [
                "a-b.svg"          => "a-b.svg",
                "a b c.svg"        => "a b c.svg",
                "  test.png  "     => "test.png",
                "test.png"         => "test.png",
                "/tmp/test.png"    => "test.png",
                "test.jpg"         => "test.jpg",
                "/tmp/../test.jpg" => "test.jpg",
            ];
            
            foreach ($testValues as $providedFilename
                => $processedFilename)
            {
                $qrCode->setFilename($providedFilename);
                
                $this->assertSame($processedFilename,
                    $qrCode->getFilename());
            }
            
            // Step 2 - Test Invalid Filenames
            
            $qrCode = new QrCode();
            
            $invalidValues = [
                "", " ", "   "
            ];
            
            foreach ($invalidValues as $testValue)
            {
                try
                {
                    $qrCode->setFilename($testValue);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertEquals("Invalid filename provided.",
                        $e->getMessage());
                }
            }
        }
        
        /**
         * Tests <i>getPath</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testPathMethod() : void
        {
            $qrCode = new QrCode();
            
            $tmpDir = sys_get_temp_dir();
            $subDir = "$tmpDir/path";
            
            if (!file_exists($subDir))
            {
                mkdir($subDir);
            }
            
            $testValues = [
                [ "$tmpDir", "001.png", "$tmpDir/001.png" ],
                [ "$subDir", "002.jpg", "$subDir/002.jpg" ],
                [ "$tmpDir", "  003.gif  ", "$tmpDir/003.gif" ],
                [ "  $tmpDir  ", "004.svg", "$tmpDir/004.svg" ]
            ];
            
            foreach ($testValues as $testValue)
            {
                $qrCode->setDirectory($testValue[0]);
                $qrCode->setFilename($testValue[1]);
                
                $this->assertSame($testValue[2],
                    $qrCode->getPath());
            }
        }
        
        /**
         * Tests <i>setEncoder</i> & <i>getEncoder</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testEncoderMethods() : void
        {
            $qrCode  = new QrCode();
            $encoder = new Endroid();
            
            $this->assertSame(null,
                $qrCode->getEncoder());
            
            $qrCode->setEncoder($encoder);
            
            $this->assertSame($encoder,
                $qrCode->getEncoder());
        }
        
        /*******************\
        |* PRIMARY METHODS *|
        \*******************/
        
        /**
         * Tests <i>generate</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testGenerateMethod() : void
        {
            $tmpDir = sys_get_temp_dir();
            
            /////////////////////////////
            
            $account = new Account();
            
            $account->setService("My Service");
            $account->setName("john@doe.com");
            $account->setSecret("RMB4AMUMDHODBYNR");
            
            /////////////////////////////
            
            $encoder = new Endroid();
            
            $encoder->setSize(200);
            $encoder->setMargin(5);
            $encoder->setBackgroundColor("#ffffff");
            $encoder->setForegroundColor("#000000");
            $encoder->setErrorCorrection(Encoder::ECC_LOW);
            $encoder->setFormat(Encoder::FORMAT_PNG);
            
            /////////////////////////////
            
            $qrCode = new QrCode(); 
            
            $qrCode->setDirectory($tmpDir);
            $qrCode->setFilename("test.png");
            $qrCode->setEncoder($encoder);
            
            /////////////////////////////
            
            $this->assertSame(true, $qrCode->generate($account),
                "QR Code - Procedure");
            
            $this->assertSame(true, file_exists($qrCode->getPath()),
                "QR Code - Existence");
            
            $this->assertSame(488, filesize($qrCode->getPath()),
                "QR Code - File Size");
        }
    }
    
?>
