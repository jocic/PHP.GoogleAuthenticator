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
    
    /**
     * <i>TestEncoder</i> class is used for testing method implementation
     * of the class <i>Encoder</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestEncoder extends TestCase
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
            $encoder = new Encoder();
            
            $this->assertSame(320,
                $encoder->getSize());
            
            $this->assertSame(Encoder::ECC_LOW,
                $encoder->getErrorCorrection());
                
            $this->assertSame(Encoder::FORMAT_PNG,
                $encoder->getFormat());
                
            $this->assertSame(5,
                $encoder->getMargin());
                
            $this->assertSame("#FFFFFF",
                $encoder->getBackgroundColor());
                
            $this->assertSame("#000000",
                $encoder->getForegroundColor());
                
            $this->assertSame(null,
                $encoder->getData());
                
            $this->assertSame(null,
                $encoder->getEncoding());
                
            $this->assertSame(null,
                $encoder->getEmbeddable());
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
            $encoder = new Encoder();
            
            $testValues = [ [
                "value"  => -50,
                "result" => false
            ], [
                "value"  => 0,
                "result" => false
            ], [
                "value"  => 50,
                "result" => false
            ], [
                "value"  => 99,
                "result" => false
            ], [
                "value"  => 100,
                "result" => true
            ], [
                "value"  => 250,
                "result" => true
            ], [
                "value"  => 500,
                "result" => true
            ], [
                "value"  => 1000,
                "result" => true
            ], [
                "value"  => 1001,
                "result" => false
            ], [
                "value"  => 1050,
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
                        $this->assertEquals($e->getMessage(),
                            "Invalid size");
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
            $encoder = new Encoder();
            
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
                "value"  => -5,
                "result" => false
            ], [
                "value"  => 5,
                "result" => false
            ], [
                "value"  => 10,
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
                        $this->assertEquals($e->getMessage(),
                            "Invalid ECC");
                    }
                }
            }
        }
        
        /**
         * Tests <i>setFormat</i> & <i>getFormat</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testFormatMethods() : void
        {
            $encoder = new Encoder();
            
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
                "result" => true
            ], [
                "value"  => -20,
                "result" => false
            ], [
                "value"  => -10,
                "result" => false
            ], [
                "value"  => 10,
                "result" => false
            ], [
                "value"  => 20,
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
                        $this->assertEquals($e->getMessage(),
                            "Invalid format");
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
            $encoder = new Encoder();
            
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
                "value"  => 5,
                "result" => true
            ], [
                "value"  => 10,
                "result" => true
            ], [
                "value"  => 15,
                "result" => true
            ], [
                "value"  => 20,
                "result" => true
            ], [
                "value"  => 25,
                "result" => true
            ], [
                "value"  => 30,
                "result" => true
            ], [
                "value"  => 35,
                "result" => true
            ], [
                "value"  => 40,
                "result" => true
            ], [
                "value"  => 45,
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
                        $this->assertEquals($e->getMessage(),
                            "Invalid margin");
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
            $encoder = new class extends Encoder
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
                        $this->assertEquals($e->getMessage(),
                            "Invalid color");
                    }
                    
                    try
                    {
                        $encoder->setForegroundColor($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals($e->getMessage(),
                            "Invalid color");
                    }
                }
            }
        }
        
        /**
         * Tests <i>setData</i> & <i>getData</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testDataMethods() : void
        {
            $encoder = new class extends Encoder
            {
                public function normalize(string $value) : string
                {
                    return $this->normalizeData($value);
                }
            };
            
            $testValues = [ [
                "value"  => "A",
                "result" => true
            ], [
                "value"  => "AB",
                "result" => true
            ], [
                "value"  => "ABC",
                "result" => true
            ], [
                "value"  => "AA BB",
                "result" => true
            ], [
                "value"  => "AA BB CC",
                "result" => true
            ], [
                "value"  => "A ",
                "result" => true
            ], [
                "value"  => " A",
                "result" => true
            ], [
                "value"  => " A ",
                "result" => true
            ], [
                "value"  => "",
                "result" => false
            ], [
                "value"  => " ",
                "result" => false
            ], [
                "value"  => "  ",
                "result" => false
            ], [
                "value"  => "   ",
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                    $this->assertSame($encoder,
                        $encoder->setData($value));
                        
                    $this->assertSame($encoder->normalize($value),
                        $encoder->getData());
                }
                else
                {
                    try
                    {
                        $encoder->setData($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals($e->getMessage(),
                            "Invalid data");
                    }
                }
            }
        }
        
        /**
         * Tests the <i>getEmbeddable</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testEmbeddableMethod() : void
        {
            $encoder = new class extends Encoder
            {
                public function inject(string|null $encoding, int $format) : void
                {
                    $this->encoding = $encoding;
                    $this->format   = $format;
                }
            };
            
            $testValues = [ [
                "format"   => Encoder::FORMAT_PNG,
                "encoding" => "A",
                "result"   => "data:image/png;base64,QQ=="
            ], [
                "format"   => Encoder::FORMAT_JPG,
                "encoding" => "B",
                "result"   => "data:image/jpg;base64,Qg=="
            ], [
                "format"   => Encoder::FORMAT_GIF,
                "encoding" => "C",
                "result"   => "data:image/gif;base64,Qw=="
            ], [
                "format"   => Encoder::FORMAT_SVG,
                "encoding" => "D",
                "result"   => "data:image/svg+xml;base64,RA=="
            ], [
                "format"   => Encoder::FORMAT_EPS,
                "encoding" => "E",
                "result"   => null
            ], [
                "format"   => Encoder::FORMAT_WEBP,
                "encoding" => "F",
                "result"   => "data:image/webp;base64,Rg=="
            ], [
                "format"   => Encoder::FORMAT_PNG,
                "encoding" => null,
                "result"   => null
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $encoder->inject($encoding, $format);
                
                $this->assertSame($result,
                    $encoder->getEmbeddable());
            }
        }
        
        /****************\
        |* CORE METHODS *|
        \****************/
        
        /**
         * Tests the <i>process</i> method of the base class.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testProcessMethod() : void
        {
            $encoder = new Encoder();
            
            $this->assertFalse($encoder->process());
        }
    }
