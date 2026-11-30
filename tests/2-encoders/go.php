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
    
    use Jocic\GoogleAuthenticator\Encoder;
    use Jocic\GoogleAuthenticator\Encoders\Go;
    
    /**
     * <i>TestGo</i> class is used for testing method implementation
     * of the class <i>Go</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestGo extends TestCase
    {
        /*****************\
        |* DEFAULT STATE *|
        \*****************/
        
        /**
         * Tests the default state of a freshly instantiated encoder.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testDefaults() : void
        {
            $go = new Go();
            
            $this->assertSame(320, $go->getSize());
            $this->assertSame(Encoder::ECC_LOW, $go->getErrorCorrection());
            $this->assertSame(Encoder::FORMAT_PNG, $go->getFormat());
            $this->assertSame(5, $go->getMargin());
            $this->assertSame("#FFFFFF", $go->getBackgroundColor());
            $this->assertSame("#000000", $go->getForegroundColor());
            $this->assertSame(null, $go->getData());
            $this->assertSame(null, $go->getEncoding());
        }
        
        /*********************\
        |* GET & SET METHODS *|
        \*********************/
        
        /**
         * Tests <i>setErrorCorrection</i> & <i>getErrorCorrection</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testErrorCorrectionMethods() : void
        {
            $go = new Go();
            
            // Step 1 - Test Valid Values
            
            foreach ([ Encoder::ECC_LOW, Encoder::ECC_MEDIUM,
                Encoder::ECC_HIGH ] as $ecc)
            {
                $this->assertSame($go, $go->setErrorCorrection($ecc));
                $this->assertSame($ecc, $go->getErrorCorrection());
            }
            
            // Step 2 - Test Invalid Value
            
            try
            {
                $go->setErrorCorrection(3);
                
                $this->fail("Exception should've been thrown!");
            }
            catch (\Exception $e)
            {
                $this->assertEquals("Unsupported ECC.", $e->getMessage());
            }
        }
        
        /**
         * Tests <i>setFormat</i> & <i>getFormat</i> methods.
         * 
         * <strong>Note:</strong> The GO QR API supports every format except
         * for the <i>WEBP</i> one.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testFormatMethods() : void
        {
            $go = new Go();
            
            // Step 1 - Test Valid Values
            
            foreach ([ Encoder::FORMAT_PNG, Encoder::FORMAT_JPG,
                Encoder::FORMAT_GIF, Encoder::FORMAT_SVG,
                Encoder::FORMAT_EPS ] as $format)
            {
                $this->assertSame($go, $go->setFormat($format));
                $this->assertSame($format, $go->getFormat());
            }
            
            // Step 2 - Test Invalid Values
            
            foreach ([ Encoder::FORMAT_WEBP, 6 ] as $format)
            {
                try
                {
                    $go->setFormat($format);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertEquals("Unsupported format.", $e->getMessage());
                }
            }
        }
        
        /**
         * Tests <i>setBackgroundColor</i> & <i>setForegroundColor</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testColorMethods() : void
        {
            $go = new Go();
            
            // Step 1 - Test Valid Values
            
            $this->assertSame($go, $go->setBackgroundColor("#123456"));
            $this->assertSame("#123456", $go->getBackgroundColor());
            
            $this->assertSame($go, $go->setForegroundColor("#ABCDEF"));
            $this->assertSame("#ABCDEF", $go->getForegroundColor());
            
            // Step 2 - Test Invalid Values
            
            try
            {
                $go->setBackgroundColor("nope");
                
                $this->fail("Exception should've been thrown!");
            }
            catch (\Exception $e)
            {
                $this->assertEquals("Invalid color provided.", $e->getMessage());
            }
            
            try
            {
                $go->setForegroundColor("nope");
                
                $this->fail("Exception should've been thrown!");
            }
            catch (\Exception $e)
            {
                $this->assertEquals("Invalid color provided.", $e->getMessage());
            }
        }
        
        /*****************\
        |* OTHER METHODS *|
        \*****************/
        
        /**
         * Tests the <i>API_ENDPOINT</i> constant.
         * 
         * <strong>Note:</strong> The secret is transmitted within the request
         * so the endpoint must always use the <i>HTTPS</i> scheme.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testApiEndpoint() : void
        {
            $this->assertTrue(str_starts_with(Go::API_ENDPOINT, "https://"));
        }
    }
    
?>
