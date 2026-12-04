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
    use Jocic\GoogleAuthenticator\Password;
    use Jocic\Encoders\Base\Base32;
    
    /**
     * <i>TestPassword</i> class is used for testing method implementation
     * of the class <i>Password</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestPassword extends TestCase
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
            $password = new Password();
            
            $this->assertNotNull(
                $password->getSecret());
            
            $this->assertSame(Password::HASH_SHA1,
                $password->getAlgorithm());
            
            $this->assertSame(30,
                $password->getPeriod());
            
            $this->assertSame(6,
                $password->getLength());
        }
        
        /*********************\
        |* GET & SET METHODS *|
        \*********************/
        
        /**
         * Tests <i>setSecret</i> & <i>getSecret</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testSecretMethods() : void
        {
            $password = new Password();
            
            $testValues = [ [
                "value" => "3ALNHKER6VP7XK67",
                "valid" => true
            ], [
                "value" => "PZUL4EXYQNMX7XZV",
                "valid" => true
            ], [
                "value" => new Secret("3ALNHKER6VP7XK67"),
                "valid" => true
            ], [
                "value" => new Secret("PZUL4EXYQNMX7XZV"),
                "valid" => true
            ], [
                "value" => "3ALNHKER6V7XK67",
                "valid" => false
            ], [
                "value" => "PZUL4EXYQNMX7XZVP",
                "valid" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($valid)
                {
                    $password->setSecret($value);
                    
                    if ($value instanceof Secret)
                    {
                        $this->assertSame($value->getValue(),
                            $password->getSecret()->getValue());
                    }
                    else
                    {
                        $this->assertSame($value,
                            $password->getSecret()->getValue());
                    }
                }
                else
                {
                    try
                    {
                        $password->setSecret($value);
                        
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
        
        /**
         * Tests <i>setAlgorithm</i> & <i>getAlgorithm</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testAlgorithmMethods() : void
        {
            $testValues = [ [
                "value"  => -1,
                "result" => false
            ], [
                "value"  => Password::HASH_SHA1,
                "result" => true
            ], [
                "value"  => Password::HASH_SHA256,
                "result" => true
            ], [
                "value"  => Password::HASH_SHA512,
                "result" => true
            ], [
                "value"  => 10,
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                    $password = new Password();
                    
                    $password->setAlgorithm($value);
                    
                    $this->assertSame($value,
                        $password->getAlgorithm());
                }
                else
                {
                    try
                    {
                        $password = new Password();
                        
                        $password->setAlgorithm($value);
                        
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
        
        /**
         * Tests <i>setLength</i> & <i>getLength</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testLengthMethods() : void
        {
            $testValues = [ [
                "value"  => -1,
                "result" => false
            ], [
                "value"  => 0,
                "result" => true
            ], [
                "value"  => 1,
                "result" => true
            ], [
                "value"  => 2,
                "result" => true
            ], [
                "value"  => 3,
                "result" => true
            ], [
                "value"  => 4,
                "result" => true
            ], [
                "value"  => 5,
                "result" => true
            ], [
                "value"  => 6,
                "result" => true
            ], [
                "value"  => 7,
                "result" => true
            ], [
                "value"  => 8,
                "result" => true
            ], [
                "value"  => 9,
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                    $password = new Password();
                    
                    $password->setLength($value);
                    
                    $this->assertSame($value,
                        $password->getLength());
                }
                else
                {
                    try
                    {
                        $password = new Password();
                        
                        $password->setLength($value);
                        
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
        
        /**
         * Tests <i>setPeriod</i> & <i>getPeriod</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testPeriodMethods() : void
        {
            $testValues = [ [
                "value"  => 5,
                "result" => false
            ], [
                "value"  => 10,
                "result" => true
            ], [
                "value"  => 30,
                "result" => true
            ], [
                "value"  => 60,
                "result" => true
            ], [
                "value"  => 300,
                "result" => true
            ], [
                "value"  => 310,
                "result" => false
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                if ($result)
                {
                    $password = new Password();
                    
                    $password->setPeriod($value);
                    
                    $this->assertSame($value,
                        $password->getPeriod());
                }
                else
                {
                    try
                    {
                        $password = new Password();
                        
                        $password->setPeriod($value);
                        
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
        
        /**
         * Tests generate method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testGenerate()
        {
            $password = new Password();
            
            $testValues = [ [
                "secret"    => "M2GFWB5ICQSOIX5C",
                "algorithm" => Password::HASH_SHA1,
                "period"    => 30,
                "length"    => 6,
                "offset"    => 0,
                "time"      => 1796323043,
                "expected"  => "592629"
            ], [
                "secret"    => "M2GFWB5ICQSOIX5C",
                "algorithm" => Password::HASH_SHA256,
                "period"    => 30,
                "length"    => 6,
                "offset"    => 0,
                "time"      => 1796323043,
                "expected"  => "901351"
            ], [
                "secret"    => "M2GFWB5ICQSOIX5C",
                "algorithm" => Password::HASH_SHA512,
                "period"    => 30,
                "length"    => 6,
                "offset"    => 0,
                "time"      => 1796323043,
                "expected"  => "181300"
            ], [
                "secret"    => "7IK57GFB35RMORWP",
                "algorithm" => Password::HASH_SHA1,
                "period"    => 30,
                "length"    => 8,
                "offset"    => 0,
                "time"      => 1796323043,
                "expected"  => "75584209"
            ], [
                "secret"    => "7IK57GFB35RMORWP",
                "algorithm" => Password::HASH_SHA256,
                "period"    => 30,
                "length"    => 8,
                "offset"    => 0,
                "time"      => 1796323043,
                "expected"  => "71108909"
            ], [
                "secret"    => "7IK57GFB35RMORWP",
                "algorithm" => Password::HASH_SHA512,
                "period"    => 30,
                "length"    => 8,
                "offset"    => 0,
                "time"      => 1796323043,
                "expected"  => "01397627"
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $password = new Password();
                
                $password->setSecret($secret);
                $password->setAlgorithm($algorithm);
                $password->setPeriod($period);
                $password->setLength($length);
                
                $this->assertSame($expected,
                    $password->generate(0, $time));
            }
        }
    }
