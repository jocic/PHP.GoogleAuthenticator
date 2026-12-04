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
            $qrCode = new QrCode();
            
            $testValues = [ [
                "input"  => "/",
                "output" => "/",
                "create" => null
            ], [
                "input"  => " /",
                "output" => "/",
                "create" => null
            ], [
                "input"  => "/ ",
                "output" => "/",
                "create" => null
            ], [
                "input"  => " / ",
                "output" => "/",
                "create" => null
            ], [
                "input"  => "/tmp",
                "output" => "/tmp",
                "create" => null
            ], [
                "input"  => "/tmp/a/..",
                "output" => "/tmp",
                "create" => "/tmp/a"
            ], [
                "input"  => "/tmp/a/../a/b",
                "output" => "/tmp/a/b",
                "create" => "/tmp/a/b"
            ], [
                "input"  => "/tmp/a/../a/b/../..",
                "output" => "/tmp",
                "create" => null
            ], [
                "input"  => "/tmp1",
                "output" => null,
                "create" => null
            ], [
                "input"  => "/tmp1/a",
                "output" => null,
                "create" => null
            ], [
                "input"  => "/tmp1/a/b",
                "output" => null,
                "create" => null
            ], [
                "input"  => "/tmp1/a/../b",
                "output" => null,
                "create" => null
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($create !== null && !file_exists($create))
                {
                    mkdir($create);
                }
                
                if ($output === null)
                {
                    try
                    {
                        $qrCode->setDirectory($input);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals("Invalid directory",
                            $e->getMessage());
                    }
                }
                else
                {
                    $qrCode->setDirectory($input);
                    
                    $this->assertSame($output,
                        $qrCode->getDirectory());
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
            $qrCode = new QrCode();
            
            $testValues = [ [
                "input"  => "a-b.svg",
                "output" => "a-b.svg"
            ], [
                "input"  => "a b c.svg",
                "output" => "a b c.svg"
            ], [
                "input"  => "test.png",
                "output" => "test.png"
            ], [
                "input"  => " test.png",
                "output" => "test.png"
            ], [
                "input"  => "test.png ",
                "output" => "test.png"
            ], [
                "input"  => " test.png ",
                "output" => "test.png"
            ], [
                "input"  => "/tmp/test.png",
                "output" => "test.png"
            ], [
                "input"  => "/tmp/../test.jpg",
                "output" => "test.jpg"
            ], [
                "input"  => "",
                "output" => null
            ], [
                "input"  => " ",
                "output" => null
            ], [
                "input"  => "  ",
                "output" => null
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($output === null)
                {
                    try
                    {
                        $qrCode->setFilename($input);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals("Invalid filename",
                            $e->getMessage());
                    }
                }
                else
                {
                    $qrCode->setFilename($input);
                    
                    $this->assertSame($output,
                        $qrCode->getFilename());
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
            $testValues = [ [
                "directory" => "/",
                "filename"  => "test.png",
                "path"      => "/test.png"
            ], [
                "directory" => null,
                "filename"  => "test.jpg",
                "path"      => getcwd() . "/test.jpg"
            ], [
                "directory" => "/",
                "filename"  => null,
                "path"      => "/"
            ], [
                "directory" => "",
                "filename"  => "test.svg",
                "path"      => getcwd() . "/test.svg"
            ] ];
            
            foreach ($testValues as $testValue)
            {
                $qrCode = new QrCode();
                
                extract($testValue);
                
                if ($directory !== null)
                {
                    $qrCode->setDirectory($directory);
                }
                
                if ($filename !== null)
                {
                    $qrCode->setFilename($filename);
                }
                
                $this->assertSame($path,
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
         * Tests <i>generate</i> method - 001 test case.
         * 
         * Normal implemenation.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testGenerate_001() : void
        {
            $account = new Account();
            
            $account->setService("My Service");
            $account->setIdentifier("john@doe.com");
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
            
            $qrCode->setDirectory("/tmp");
            $qrCode->setFilename("001.png");
            $qrCode->setEncoder($encoder);
            
            /////////////////////////////
            
            $this->assertTrue(
                $qrCode->generate($account));
            
            $this->assertTrue(
                file_exists($qrCode->getPath()));
            
            $this->assertTrue(
                filesize($qrCode->getPath()) > 0);
        }
        
        /**
         * Tests <i>generate</i> method - 002 test case.
         * 
         * Implementation without a directory specified.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testGenerate_002() : void
        {
            $account = new Account();
            
            $account->setService("My Service");
            $account->setIdentifier("john@doe.com");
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
            
            $qrCode->setFilename("002.png");
            $qrCode->setEncoder($encoder);
            
            /////////////////////////////
            
            $this->assertTrue(
                $qrCode->generate($account));
            
            $this->assertTrue(
                file_exists($qrCode->getPath()));
            
            $this->assertTrue(
                filesize($qrCode->getPath()) > 0);
        }
        
        /**
         * Tests <i>generate</i> method - 003 test case.
         * 
         * Implementation without a filename specified.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testGenerate_003() : void
        {
            $account = new Account();
            
            $account->setService("My Service");
            $account->setIdentifier("john@doe.com");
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
            
            $qrCode->setDirectory("/tmp");
            $qrCode->setEncoder($encoder);
            
            /////////////////////////////
            
            $this->assertTrue(
                $qrCode->generate($account));
            
            $this->assertTrue(
                file_exists($qrCode->getPath()));
            
            $this->assertTrue(
                filesize($qrCode->getPath()) > 0);
        }
        
        /**
         * Tests <i>generate</i> method - 004 test case.
         * 
         * Implementation targeting non-writtable directory.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testGenerate_004() : void
        {
            $account = new Account();
            
            $account->setService("My Service");
            $account->setIdentifier("john@doe.com");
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
            
            $qrCode->setDirectory("/root");
            $qrCode->setFilename("005.png");
            $qrCode->setEncoder($encoder);
            
            /////////////////////////////
            
            $this->assertFalse(
                $qrCode->generate($account));
        }
        
        /**
         * Tests <i>generate</i> method - 004 test case.
         * 
         * Implementation without an encoder specified.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testGenerate_005() : void
        {
            $qrCode = new QrCode(); 
            
            $qrCode->setDirectory("/tmp");
            $qrCode->setFilename("test.png");
            
            try
            {
                $qrCode->generate(new Account());
                
                $this->fail("Exception should've been thrown!");
            }
            catch(\Exception $e)
            {
                $this->assertEquals("Encoder missing",
                    $e->getMessage());
            }
        }
    }
    
?>
