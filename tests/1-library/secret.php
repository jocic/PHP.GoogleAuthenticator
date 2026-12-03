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
    
    /**
     * <i>TestSecret</i> class is used for testing method implementation
     * of the class <i>Secret</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestSecret extends TestCase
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
            $secret = new Secret();
                
            $this->assertNotNull($secret->getValue());
        }
        
        /***************\
        |* CONSTRUCTOR *|
        \***************/
        
        /**
         * Tests constructor of the class.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testConstructor() : void
        {
            $testValues = [ [
                "param"  => null,
                "result" => true
            ], [
                "param"  => Secret::METHOD_BASE,
                "result" => true
            ], [
                "param"  => Secret::METHOD_NUMERICAL,
                "result" => true
            ], [
                "param"  => Secret::METHOD_BINARY,
                "result" => true
            ], [
                "param"  => "RMB4AMUMDHODBYNR",
                "result" => true
            ], [
                "param"  => -1,
                "result" => false
            ], [
                "param"  => "RMB4A",
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                    $secret = new Secret($param);
                }
                else
                {
                    try
                    {
                        $secret = new Secret($param);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        if (is_numeric($param))
                        {
                            $this->assertEquals($e->getMessage(),
                                "Invalid method");
                        }
                        else
                        {
                            $this->assertEquals($e->getMessage(),
                                "Invalid value");
                        }
                    }
                }
            }
        }
        
        /*********************\
        |* GET & SET METHODS *|
        \*********************/
        
        /**
         * Tests <i>setValue</i> & <i>getValue</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testValueMethods() : void
        {
            // Step 1 - Test Valid Values
            
            $secret = new class extends Secret
            {
                public function normalize(string $value) : string
                {
                    return $this->normalizeSecret($value);
                }
            };
            
            $testValues = [ [
                "value"  => "RMB4AMUMDHODBYNR",
                "result" => true
            ], [
                "value"  => "rmb4amumdhodbynr",
                "result" => true
            ], [
                "value"  => " rmb4amumdhodbynr",
                "result" => true
            ], [
                "value"  => "rmb4amumdhodbynr ",
                "result" => true
            ], [
                "value"  => " rmb4amumdhodbynr ",
                "result" => true
            ], [
                "value"  => "4JT4TVALIJOHCRZX",
                "result" => true
            ], [
                "value"  => "4jt4tvalijohcrzx",
                "result" => true
            ], [
                "value"  => " 4jt4tvalijohcrzx",
                "result" => true
            ], [
                "value"  => "4jt4tvalijohcrzx ",
                "result" => true
            ], [
                "value"  => " 4jt4tvalijohcrzx ",
                "result" => true
            ], [
                "value"  => "RMB4AMUMD HODBYNR",
                "result" => false
            ], [
                "value"  => "RMB4AMUM",
                "result" => false
            ], [
                "value"  => "RMB4AMUMDHODBNR",
                "result" => false
            ], [
                "value"  => "4JT4TVALIJOHCTRZX",
                "result" => false
            ], [
                "value"  => "YPPMQ#R6UGWBP3UI",
                "result" => false
            ], [
                "value"  => "YPPMQ#",
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                    $secret->setValue($value);
                    
                    $this->assertSame($secret->normalize($value),
                        $secret->getValue());
                }
                else
                {
                    try
                    {
                        $secret->setValue($value);
                        
                        $this->fail("Exception should've been thrown!");
                    }
                    catch (\Exception $e)
                    {
                        $this->assertEquals($e->getMessage(),
                            "Invalid value");
                    }
                }
            }
        }
        
        /*****************\
        |* CHECK METHODS *|
        \*****************/
        
        /**
         * Tests <i>isValid</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testValidation() : void
        {
            $secret = new Secret();
            
            $testValues = [ [
                "value"  => "RMB4AMUMDHODBYNR",
                "result" => true
            ], [
                "value"  => "rmb4amumdhodbynr",
                "result" => true
            ], [
                "value"  => " rmb4amumdhodbynr",
                "result" => true
            ], [
                "value"  => "rmb4amumdhodbynr ",
                "result" => true
            ], [
                "value"  => " rmb4amumdhodbynr ",
                "result" => true
            ], [
                "value"  => "4JT4TVALIJOHCRZX",
                "result" => true
            ], [
                "value"  => "4jt4tvalijohcrzx",
                "result" => true
            ], [
                "value"  => " 4jt4tvalijohcrzx",
                "result" => true
            ], [
                "value"  => "4jt4tvalijohcrzx ",
                "result" => true
            ], [
                "value"  => " 4jt4tvalijohcrzx ",
                "result" => true
            ], [
                "value"  => "RMB4AMUMD HODBYNR",
                "result" => false
            ], [
                "value"  => "RMB4AMUM",
                "result" => false
            ], [
                "value"  => "RMB4AMUMDHODBNR",
                "result" => false
            ], [
                "value"  => "4JT4TVALIJOHCTRZX",
                "result" => false
            ], [
                "value"  => "YPPMQ#R6UGWBP3UI",
                "result" => false
            ], [
                "value"  => "YPPMQ#",
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $this->assertEquals($result,
                    $secret->isValid($value));
            }
        }
        
        /*******************\
        |* PRIMARY METHODS *|
        \*******************/
        
        /**
         * Tests <i>reset</i> method of the <i>Secret</i> class.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testReset() : void
        {
            // Step 1 - Base Method
            
            for ($i = 0; $i < 10; $i ++)
            {
                $secret = new Secret();
                
                $prev_value = $secret->getValue();
                
                $secret->reset(Secret::METHOD_BASE);
                
                $curr_value = $secret->getValue();
                
                $this->assertNotSame($prev_value, $curr_value);
            }
            
            // Step 2 - Numerical Method
            
            for ($i = 0; $i < 10; $i ++)
            {
                $secret = new Secret();
                
                $prev_value = $secret->getValue();
                
                $secret->reset(Secret::METHOD_NUMERICAL);
                
                $curr_value = $secret->getValue();
                
                $this->assertNotSame($prev_value, $curr_value);
            }
            
            // Step 3 - Binary Method
            
            for ($i = 0; $i < 10; $i ++)
            {
                $secret = new Secret();
                
                $prev_value = $secret->getValue();
                
                $secret->reset(Secret::METHOD_BINARY);
                
                $curr_value = $secret->getValue();
                
                $this->assertNotSame($prev_value, $curr_value);
            }
            
            // Step 4 - Invalid Method
            
            try
            {
                $secret = new Secret();
                
                $secret->reset(1337);
                
                $this->fail("Exception should've been thrown!");
            }
            catch (\Exception $e)
            {
                $this->assertEquals($e->getMessage(),
                    "Invalid method");
            }
        }
    }
