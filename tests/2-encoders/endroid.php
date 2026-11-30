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
    use Jocic\GoogleAuthenticator\Encoders\Endroid;
    
    /**
     * <i>TestEndroid</i> class is used for testing method implementation
     * of the class <i>Endroid</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestEndroid extends TestCase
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
            $endroid = new Endroid();
            
            $this->assertSame(320, $endroid->getSize());
            $this->assertSame(Encoder::ECC_LOW, $endroid->getErrorCorrection());
            $this->assertSame(Encoder::FORMAT_PNG, $endroid->getFormat());
            $this->assertSame(5, $endroid->getMargin());
            $this->assertSame("#FFFFFF", $endroid->getBackgroundColor());
            $this->assertSame("#000000", $endroid->getForegroundColor());
            $this->assertSame(null, $endroid->getData());
            $this->assertSame(null, $endroid->getEncoding());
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
            $endroid = new Endroid();
            
            // Step 1 - Test Valid Values
            
            foreach ([ Encoder::ECC_LOW, Encoder::ECC_MEDIUM,
                Encoder::ECC_HIGH ] as $ecc)
            {
                $this->assertSame($endroid, $endroid->setErrorCorrection($ecc));
                $this->assertSame($ecc, $endroid->getErrorCorrection());
            }
            
            // Step 2 - Test Invalid Value
            
            try
            {
                $endroid->setErrorCorrection(3);
                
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
         * <strong>Note:</strong> The Endroid library supports every format
         * except for the <i>JPG</i> one.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testFormatMethods() : void
        {
            $endroid = new Endroid();
            
            // Step 1 - Test Valid Values
            
            foreach ([ Encoder::FORMAT_PNG, Encoder::FORMAT_GIF,
                Encoder::FORMAT_SVG, Encoder::FORMAT_EPS,
                Encoder::FORMAT_WEBP ] as $format)
            {
                $this->assertSame($endroid, $endroid->setFormat($format));
                $this->assertSame($format, $endroid->getFormat());
            }
            
            // Step 2 - Test Invalid Values
            
            foreach ([ Encoder::FORMAT_JPG, 6 ] as $format)
            {
                try
                {
                    $endroid->setFormat($format);
                    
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
            $endroid = new Endroid();
            
            // Step 1 - Test Valid Values
            
            $this->assertSame($endroid, $endroid->setBackgroundColor("#123456"));
            $this->assertSame("#123456", $endroid->getBackgroundColor());
            
            $this->assertSame($endroid, $endroid->setForegroundColor("#ABCDEF"));
            $this->assertSame("#ABCDEF", $endroid->getForegroundColor());
            
            // Step 2 - Test Invalid Values
            
            try
            {
                $endroid->setBackgroundColor("nope");
                
                $this->fail("Exception should've been thrown!");
            }
            catch (\Exception $e)
            {
                $this->assertEquals("Invalid color provided.", $e->getMessage());
            }
            
            try
            {
                $endroid->setForegroundColor("nope");
                
                $this->fail("Exception should've been thrown!");
            }
            catch (\Exception $e)
            {
                $this->assertEquals("Invalid color provided.", $e->getMessage());
            }
        }
    }
    
?>
