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
    
    use Jocic\GoogleAuthenticator\Account;
    use Jocic\GoogleAuthenticator\Password;
    use Jocic\GoogleAuthenticator\Secret;
    use Jocic\GoogleAuthenticator\Encoder;
    use Jocic\GoogleAuthenticator\Helpers\Util;
    
    /**
     * <i>TestUtil</i> class is used for testing method implementation
     * of the helper class <i>Util</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestUtil extends TestCase
    {
        /*********************\
        |* GET & SET METHODS *|
        \*********************/
        
        /**
         * Tests <i>getSecret</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testSecret()
        {
            // Step 1 - Account as Parameter
            
            $accountValues = [ [
                "service"    => "A",
                "identifier" => "B",
                "secret"     => "YPPMQXR6UGWBP3UI"
            ], [
                "service"    => "A A",
                "identifier" => "B B",
                "secret"     => "4DHY74TMEFDB4BQU"
            ], [
                "service"    => "A A A",
                "identifier" => "B B B",
                "secret"     => "SVMXWX7RN7VO4TCO"
            ], [
                "service"    => "A A A A",
                "identifier" => "B B B B",
                "secret"     => "GYGXWLXBNMEVHY2S"
            ], [
                "service"    => "A A A A A",
                "identifier" => "B B B B B",
                "secret"     => "45KIQQRDFZEV3A6O"
            ] ];
            
            foreach ($accountValues as $accountValue)
            {
                extract($accountValue);
                
                $account = new Account($service, $identifier, $secret);
                
                $this->assertSame($secret,
                    Util::getSecret($account));
            }
            
            // Step 2 - Password as Parameter
            
            $passwordValues = [ [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ] ];
            
            foreach ($passwordValues as $passwordValue)
            {
                extract($passwordValue);
                
                $password = new Password();
                
                $password->setSecret($value);
                
                $this->assertSame($value,
                    Util::getSecret($password));
            }
            
            // Step 3 - Secret & String as Parameter
            
            $secretValues = [ [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ] ];
            
            foreach ($secretValues as $secretValue)
            {
                extract($secretValue);
                
                $secret = new Secret($value);
                
                $this->assertSame($value,
                    Util::getSecret($secret));
            }
            
            // Step 4 - String as Parameter
            
            $stringValues = [ [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ], [
                "value"  => "YPPMQXR6UGWBP3UI"
            ] ];
            
            foreach ($stringValues as $stringValue)
            {
                extract($stringValue);
                
                $this->assertSame($value,
                    Util::getSecret($value));
            }
            
            // Step 5 - Invalid Parameters
            
            $invalidValues = [ [
                "value"  => 1
            ], [
                "value"  => []
            ], [
                "value"  => new stdClass()
            ], [
                "value"  => null
            ] ];
            
            foreach ($invalidValues as $invalidValue)
            {
                extract($invalidValue);
                
                try
                {
                    $secret = Util::getSecret($value);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertEquals($e->getMessage(),
                        "Unsupported type");
                }
            }
        }
        
        /**
         * Tests <i>getFormatExtension</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testFormatExtension()
        {
            $testValues = [ [
                "code"      => Encoder::FORMAT_PNG,
                "extension" => "png"
            ], [
                "code"      => Encoder::FORMAT_JPG,
                "extension" => "jpg"
            ], [
                "code"      => Encoder::FORMAT_GIF,
                "extension" => "gif"
            ], [
                "code"      => Encoder::FORMAT_SVG,
                "extension" => "svg"
            ], [
                "code"      => Encoder::FORMAT_EPS,
                "extension" => "eps"
            ], [
                "code"      => Encoder::FORMAT_WEBP,
                "extension" => "webp"
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $this->assertSame($extension,
                    Util::getFormatExtension($code));
            }
            
            $this->assertSame(null, Util::getFormatExtension(-1));
        }
        
        /*****************\
        |* CHECK METHODS *|
        \*****************/
        
        /**
         * Tests <i>isColorValid</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testColorValid()
        {
            $testValues = [ [
                "value" => "#000000",
                "valid" => true
            ], [
                "value" => " #000000",
                "valid" => true
            ], [
                "value" => "#000000 ",
                "valid" => true
            ], [
                "value" => " #000000 ",
                "valid" => true
            ], [
                "value" => "#0000ff",
                "valid" => true
            ], [
                "value" => "#0000FF",
                "valid" => true
            ], [
                "value" => "#00ff00",
                "valid" => true
            ], [
                "value" => "#00FF00",
                "valid" => true
            ], [
                "value" => "#ffffff",
                "valid" => true
            ], [
                "value" => "#FFFFFF",
                "valid" => true
            ], [
                "value" => "#AABBCC",
                "valid" => true
            ], [
                "value" => "#FGFGFG",
                "valid" => false
            ], [
                "value" => "#fgfgfg",
                "valid" => false
            ], [
                "value" => "#fgfgfg",
                "valid" => false
            ], [
                "value" => "FFFFFF",
                "valid" => false
            ], [
                "value" => "fffffff",
                "valid" => false
            ], [
                "value" => " ffffff",
                "valid" => false
            ], [
                "value" => "ffffff ",
                "valid" => false
            ], [
                "value" => " ffffff ",
                "valid" => false
            ], [
                "value" => "red",
                "valid" => false
            ],  [
                "value" => "red-red-red",
                "valid" => false
            ], [
                "value" => "255",
                "valid" => false
            ],  [
                "value" => "255-255-255",
                "valid" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $this->assertSame($valid,
                    Util::isColorValid($value));
            }
        }
    }
