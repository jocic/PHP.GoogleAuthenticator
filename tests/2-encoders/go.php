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
        /*******************\
        |* CONSTANTS CHECK *|
        \*******************/
        
        /**
         * Checks values of certain constants.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testConstants() : void
        {
            $this->assertTrue(str_starts_with(
                Go::API_ENDPOINT, "https://"));
        }
        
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
            $endroid = new Go();
            
            $this->assertSame(320,
                $endroid->getSize());
            
            $this->assertSame(Encoder::ECC_LOW,
                $endroid->getErrorCorrection());
            
            $this->assertSame(Encoder::FORMAT_PNG,
                $endroid->getFormat());
            
            $this->assertSame(5,
                $endroid->getMargin());
            
            $this->assertSame("#FFFFFF",
                $endroid->getBackgroundColor());
            
            $this->assertSame("#000000",
                $endroid->getForegroundColor());
            
            $this->assertSame(null,
                $endroid->getData());
                
            $this->assertSame(null,
                $endroid->getEncoding());
        }
        
        /*********************\
        |* GET & SET METHODS *|
        \*********************/
        
        /**
         * Tests <i>setSize</i> & <i>getSize</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testSizeMethods() : void
        {
            $encoder = new Go();
            
            $testValues = [ [
                "value"  => -10,
                "result" => false
            ], [
                "value"  => 5,
                "result" => false
            ], [
                "value"  => 9,
                "result" => false
            ], [
                "value"  => 10,
                "result" => true
            ], [
                "value"  => 320,
                "result" => true
            ], [
                "value"  => 640,
                "result" => true
            ], [
                "value"  => 1000,
                "result" => true
            ], [
                "value"  => 1001,
                "result" => false
            ], [
                "value"  => 1200,
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                
                    $this->assertSame($encoder,
                        $encoder->setSize($value));
                        
                    $this->assertSame($value,
                        $encoder->getSize());
                }
                else
                {
                    try
                    {
                        $encoder->setSize($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals("Invalid size provided.",
                            $e->getMessage());
                    }
                }
            }
        }
        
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
            $encoder = new Go();
            
            $testValues = [ [
                "value"  => Encoder::ECC_LOW,
                "result" => true
            ], [
                "value"  => Encoder::ECC_MEDIUM,
                "result" => true
            ], [
                "value"  => Encoder::ECC_HIGH,
                "result" => true
            ], [
                "value"  => -10,
                "result" => false
            ], [
                "value"  => -1,
                "result" => false
            ], [
                "value"  => 100,
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                
                    $this->assertSame($encoder,
                        $encoder->setErrorCorrection($value));
                        
                    $this->assertSame($value,
                        $encoder->getErrorCorrection());
                }
                else
                {
                    try
                    {
                        $encoder->setErrorCorrection($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals("Invalid ECC value provided.",
                            $e->getMessage());
                    }
                }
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
            $encoder = new Go();
            
            $testValues = [ [
                "value"  => Encoder::FORMAT_PNG,
                "result" => true
            ], [
                "value"  => Encoder::FORMAT_JPG,
                "result" => true
            ], [
                "value"  => Encoder::FORMAT_GIF,
                "result" => true
            ], [
                "value"  => Encoder::FORMAT_SVG,
                "result" => true
            ], [
                "value"  => Encoder::FORMAT_EPS,
                "result" => true
            ], [
                "value"  => Encoder::FORMAT_WEBP,
                "result" => false
            ], [
                "value"  => -10,
                "result" => false
            ], [
                "value"  => -1,
                "result" => false
            ], [
                "value"  => 100,
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                
                    $this->assertSame($encoder,
                        $encoder->setFormat($value));
                        
                    $this->assertSame($value,
                        $encoder->getFormat());
                }
                else
                {
                    try
                    {
                        $encoder->setFormat($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals("Invalid format value provided.",
                            $e->getMessage());
                    }
                }
            }
        }
        
        /**
         * Tests <i>setMargin</i> & <i>getMargin</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testMarginMethods() : void
        {
            $encoder = new Go();
            
            $testValues = [ [
                "value"  => -10,
                "result" => false
            ], [
                "value"  => -5,
                "result" => false
            ], [
                "value"  => -1,
                "result" => false
            ], [
                "value"  => 0,
                "result" => true
            ], [
                "value"  => 10,
                "result" => true
            ], [
                "value"  => 20,
                "result" => true
            ], [
                "value"  => 30,
                "result" => true
            ], [
                "value"  => 40,
                "result" => true
            ], [
                "value"  => 50,
                "result" => true
            ], [
                "value"  => 51,
                "result" => false
            ], [
                "value"  => 55,
                "result" => false
            ], [
                "value"  => 60,
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                
                    $this->assertSame($encoder,
                        $encoder->setMargin($value));
                        
                    $this->assertSame($value,
                        $encoder->getMargin());
                }
                else
                {
                    try
                    {
                        $encoder->setMargin($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals("Invalid margin provided.",
                            $e->getMessage());
                    }
                }
            }
        }
        
        /**
         * Tests <i>setBackgroundColor</i>, <i>setForegroundColor</i> and
         * their corresponding getter methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testColorMethods() : void
        {
            $encoder = new class extends Go
            {
                public function normalize(string $value) : string
                {
                    return $this->normalizeColor($value);
                }
            };
            
            $testValues = [ [
                "value"  => "#000000",
                "result" => true
            ], [
                "value"  => " #000000",
                "result" => true
            ], [
                "value"  => "#000000 ",
                "result" => true
            ], [
                "value"  => " #000000 ",
                "result" => true
            ], [
                "value"  => "#0000ff",
                "result" => true
            ], [
                "value"  => "#0000FF",
                "result" => true
            ], [
                "value"  => "#00ff00",
                "result" => true
            ], [
                "value"  => "#00FF00",
                "result" => true
            ], [
                "value"  => "#ffffff",
                "result" => true
            ], [
                "value"  => "#FFFFFF",
                "result" => true
            ], [
                "value"  => "#AABBCC",
                "result" => true
            ], [
                "value"  => "#FGFGFG",
                "result" => false
            ], [
                "value"  => "#fgfgfg",
                "result" => false
            ], [
                "value"  => "#fgfgfg",
                "result" => false
            ], [
                "value"  => "FFFFFF",
                "result" => false
            ], [
                "value"  => "fffffff",
                "result" => false
            ], [
                "value"  => " ffffff",
                "result" => false
            ], [
                "value"  => "ffffff ",
                "result" => false
            ], [
                "value"  => " ffffff ",
                "result" => false
            ], [
                "value"  => "red",
                "result" => false
            ],  [
                "value"  => "red-red-red",
                "result" => false
            ], [
                "value"  => "255",
                "result" => false
            ],  [
                "value"  => "255-255-255",
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                
                    $this->assertSame($encoder,
                        $encoder->setBackgroundColor($value));
                        
                    $this->assertSame($encoder->normalize($value),
                        $encoder->getBackgroundColor());
                        
                    $this->assertSame($encoder,
                        $encoder->setForegroundColor($value));
                        
                    $this->assertSame($encoder->normalize($value),
                        $encoder->getForegroundColor());
                }
                else
                {
                    try
                    {
                        $encoder->setBackgroundColor($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals("Invalid color provided.",
                            $e->getMessage());
                    }
                    
                    try
                    {
                        $encoder->setForegroundColor($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals("Invalid color provided.",
                            $e->getMessage());
                    }
                }
            }
        }
        
        /****************\
        |* CORE METHODS *|
        \****************/
        
        /**
         * Tests <i>process</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testProcess() : void
        {
            $encoder = new Go();
            
            $testValues = [ [
                "size"       => 200,
                "ecc"        => Encoder::ECC_LOW,
                "format"     => Encoder::FORMAT_PNG,
                "margin"     => 5,
                "background" => "#ffffff",
                "foreground" => "#000000",
                "data"       => "A A A",
                "encoding"   => "go-1.png",
                "embeddable" => "go-1.txt"
            ], [
                "size"       => 300,
                "ecc"        => Encoder::ECC_MEDIUM,
                "format"     => Encoder::FORMAT_JPG,
                "margin"     => 10,
                "background" => "#000000",
                "foreground" => "#ffffff",
                "data"       => "B B B",
                "encoding"   => "go-2.jpg",
                "embeddable" => "go-2.txt"
            ], [
                "size"       => 400,
                "ecc"        => Encoder::ECC_HIGH,
                "format"     => Encoder::FORMAT_GIF,
                "margin"     => 15,
                "background" => "#ffff00",
                "foreground" => "#0000ff",
                "data"       => "C C C",
                "encoding"   => "go-3.gif",
                "embeddable" => "go-3.txt"
            ], [
                "size"       => 500,
                "ecc"        => Encoder::ECC_LOW,
                "format"     => Encoder::FORMAT_SVG,
                "margin"     => 20,
                "background" => "#ff00ff",
                "foreground" => "#00ff00",
                "data"       => "D D D",
                "encoding"   => "go-4.svg",
                "embeddable" => "go-4.txt"
            ], [
                "size"       => 600,
                "ecc"        => Encoder::ECC_MEDIUM,
                "format"     => Encoder::FORMAT_EPS,
                "margin"     => 25,
                "background" => "#00ffff",
                "foreground" => "#ff0000",
                "data"       => "E E E",
                "encoding"   => "go-5.eps",
                "embeddable" => "go-5.txt"
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $encoder->setSize($size);
                $encoder->setErrorCorrection($ecc);
                $encoder->setFormat($format);
                $encoder->setMargin($margin);
                $encoder->setBackgroundColor($background);
                $encoder->setForegroundColor($foreground);
                $encoder->setData($data);
                
                $this->assertTrue($encoder->process());
                
                $encoding = file_get_contents(join(DIRECTORY_SEPARATOR, [
                    __DIR__, "qr-codes", $encoding ]));
                
                if ($format == Encoder::FORMAT_EPS)
                {
                    $this->assertEquals(substr($encoding, 323),
                        substr($encoder->getEncoding(), 323));
                }
                else
                {
                    $this->assertEquals($encoding,
                        $encoder->getEncoding());
                }
                
                $embeddable = file_get_contents(join(DIRECTORY_SEPARATOR, [
                    __DIR__, "qr-codes", $embeddable ]));
                
                $this->assertEquals(trim($embeddable),
                    $encoder->getEmbeddable());
            }
        }
    }
    
?>
