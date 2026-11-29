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
            // Step 1 - Account Object
            
            $account = new Account("A", "B", "YPPMQXR6UGWBP3UI");
            
            $this->assertSame("YPPMQXR6UGWBP3UI",
                Util::getSecret($account));
            
            // Step 2 - Secret Object
            
            $secret = new Secret("RMB4AMUMDHODBYNR");
            
            $this->assertSame("RMB4AMUMDHODBYNR",
                Util::getSecret($secret));
        }
        
        /**
         * Tests <i>getOtpUri</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testOtpUri()
        {
            $testValues = [
                "otpauth://totp/A:B?secret=YPPMQXR6UGWBP3UI" =>
                    [ "A", "B", "YPPMQXR6UGWBP3UI" ],
                "otpauth://totp/A%20A:B%20B?secret=YPPMQXR6UGWBP3UI" =>
                    [ "A A", "B B", "YPPMQXR6UGWBP3UI" ]
            ];
            
            foreach ($testValues as $testResult => $testValue)
            {
                $account = new Account(
                    $testValue[0],
                    $testValue[1],
                    $testValue[2]
                );
                
                $this->assertSame($testResult,
                    Util::getOtpUri($account));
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
            $testValues = [
                Encoder::FORMAT_PNG  => "png",
                Encoder::FORMAT_JPG  => "jpg",
                Encoder::FORMAT_GIF  => "gif",
                Encoder::FORMAT_SVG  => "svg",
                Encoder::FORMAT_EPS  => "eps",
                Encoder::FORMAT_WEBP => "webp"
            ];
            
            foreach ($testValues as $testValue => $testResult)
            {
                $this->assertSame($testResult,
                    Util::getFormatExtension($testValue));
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
            $testValues = [
                "#000000"     => true,
                " #000000"    => true,
                "#000000 "    => true,
                " #000000 "   => true,
                "#0000ff"     => true,
                "#00FF00"     => true,
                "#ffffff"     => true,
                "#FFFFFF"     => true,
                "#AABBCC"     => true,
                "#FGFGFG"     => false,
                "#fgfgfg"     => false,
                "ffffff"      => false,
                " ffffff"     => false,
                " ffffff "    => false,
                "red"         => false,
                "red-red-red" => false,
                "255"         => false,
                "255-255-255" => false,
            ];
            
            foreach ($testValues as $testValue => $testResult)
            {
                $this->assertSame($testResult,
                    Util::isColorValid($testValue));
            }
        }
    }
    
?>
