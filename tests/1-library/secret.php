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
                
            $this->assertSame(true, $secret->getValue() != null);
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
            
            $validValues = [
                "RMB4AMUMDHODBYNR",
                "rmb4amumdhodbynr",
                " rmb4amumdhodbynr",
                "rmb4amumdhodbynr ",
                " rmb4amumdhodbynr ",
                "4JT4TVALIJOHCRZX",
                "4jt4tvalijohcrzx",
                " 4jt4tvalijohcrzx",
                "4jt4tvalijohcrzx ",
                " 4jt4tvalijohcrzx "
            ];
            
            foreach ($validValues as $testValue)
            {
                
                $secret->setValue($testValue);
                
                $this->assertSame($secret->normalize($testValue),
                    $secret->getValue());
            }
            
            // Step 2 - Test Invalid Value
            
            $secret = new Secret();
            
            $invalidValues = [
                "RMB4AMUMD HODBYNR",
                "RMB4AMUM",
                "RMB4AMUMDHODBNR",
                "4JT4TVALIJOHCTRZX",
                "YPPMQ#R6UGWBP3UI",
                "YPPMQ#",
                ""
            ];
            
            foreach ($invalidValues as $testValue)
            {
                try
                {
                    $secret->setValue($testValue);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertEquals("Invalid secret provided: $testValue",
                        $e->getMessage());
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
            
            $testValues = [
                "RMB4AMUMDHODBYNR"   => true,
                "rmb4amumdhodbynr"   => true,
                "4JT4TVALIJOHCRZX"   => true,
                "4jt4tvalijohcrzx"   => true,
                "YPPMQXR6UGWBP3UI"   => true,
                " YPPMQXR6UGWBP3UI"  => true,
                "YPPMQXR6UGWBP3UI "  => true,
                " YPPMQXR6UGWBP3UI " => true,
                "YPPMQXR6UmWBP3UI"   => true,
                "RMB4AMU=DHODBYNR"   => false,
                "RMB4AMU=DHODBY"     => false,
                "RMB4AMU=DHOD"       => false,
                "RMB4AMU=DH"         => false,
                "RMB4AMU="           => false,
                "4JT4T#ALIJOHCRZX"   => false,
            ];
            
            foreach ($testValues as $testValue => $testResult)
            {
                $this->assertSame($testResult,
                    $secret->isValid($testValue), $testValue);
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
                $this->assertEquals("Invalid method selected.",
                    $e->getMessage());
            }
        }
    }
    
?>
