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
    use Jocic\GoogleAuthenticator\Password;
    
    /**
     * <i>TestAccount</i> class is used for testing method implementation
     * of the class <i>Account</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestAccount extends TestCase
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
            $account = new Account();
            
            $this->assertSame(null,
                $account->getService());
            
            $this->assertSame(null,
                $account->getIdentifier());
            
            $this->assertNotNull(
                $account->getSecret());
            
            $this->assertNotNull(
                $account->getPassword());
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
                "service"    => null,
                "identifier" => null,
                "secret"     => null
            ], [
                "service"    => "",
                "identifier" => null,
                "secret"     => null
            ], [
                "service"    => "",
                "identifier" => "",
                "secret"     => null
            ], [
                "service"    => "A",
                "identifier" => null,
                "secret"     => null
            ], [
                "service"    => "A",
                "identifier" => "B",
                "secret"     => null
            ], [
                "service"    => "A",
                "identifier" => "B",
                "secret"     => "RMB4AMUMDHODBYNR"
            ], [
                "service"    => "A",
                "identifier" => "B",
                "secret"     => new Secret("RMB4AMUMDHODBYNR")
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $account = new Account(
                    $service,
                    $identifier,
                    $secret
                );
                
                $this->assertSame($service,
                    $account->getService());
                
                $this->assertSame($identifier,
                    $account->getIdentifier());
                
                if ($secret instanceof Secret)
                {
                    $this->assertSame($secret->getValue(),
                        $account->getPassword()->getSecret()->getValue());
                }
                else if (is_string($secret))
                {
                    $this->assertSame($secret,
                        $account->getPassword()->getSecret()->getValue());
                }
                else
                {
                    $this->assertNotNull(
                        $account->getPassword()->getSecret());
                }
            }
        }
        
        /*********************\
        |* GET & SET METHODS *|
        \*********************/
        
        /**
         * Tests <i>setService</i> & <i>getService</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testServiceMethods() : void
        {
            $account = new class extends Account
            {
                public function normalize(string $value) : string
                {
                    return $this->normalizeService($value);
                }
            };
            
            $testValues = [ [
                "value" => "A"
            ], [
                "value" => "A B"
            ], [
                "value" => "A B C"
            ], [
                "value" => "A B C D"
            ], [
                "value" => " AAAA"
            ], [
                "value" => "AAAA "
            ], [
                "value" => " AAAA "
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $account->setService($value);
                
                $this->assertSame($account->normalize($value),
                    $account->getService());
            }
        }
        
        /**
         * Tests <i>setIdentifier</i> & <i>getIdentifier</i> methods.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testIdentifierMethods() : void
        {
            $account = new class extends Account
            {
                public function normalize(string $value) : string
                {
                    return $this->normalizeIdentifier($value);
                }
            };
            
            $testValues = [ [
                "value" => "John Doe"
            ], [
                "value" => "john@doe.com"
            ], [
                "value" => "Jane Doe"
            ], [
                "value" => "jane@doe.com"
            ], [
                "value" => " John 123"
            ], [
                "value" => "John 123 "
            ], [
                "value" => " John 123 "
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $account->setIdentifier($value);
                
                $this->assertSame($account->normalize($value),
                    $account->getIdentifier());
            }
        }
        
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
            $account = new Account();
            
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
                    $account->setSecret($value);
                    
                    if ($value instanceof Secret)
                    {
                        $this->assertSame($value->getValue(),
                            $account->getSecret()->getValue());
                    }
                    else
                    {
                        $this->assertSame($value,
                            $account->getSecret()->getValue());
                    }
                }
                else
                {
                    try
                    {
                        $account->setSecret($value);
                        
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
         * Tests <i>getUri</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testUriMethod() : void
        {
            // Step 1 - Test Regular Use-Cases
            
            $testValues = [ [
                "service"    => "Admin Section",
                "identifier" => "john@doe.com",
                "secret"     => "RMB4AMUMDHODBYNR",
                "algorithm"  => null,
                "length"     => null,
                "period"     => null,
                "expected"   => "otpauth://totp/Admin%20Section:john%40doe.com?secret=RMB4AMUMDHODBYNR&algorithm=SHA1&digits=6&period=30"
            ], [
                "service"    => "Admin Section",
                "identifier" => "john@doe.com",
                "secret"     => "WNMULONLEU3QPXD7",
                "algorithm"  => Password::HASH_SHA1,
                "length"     => 6,
                "period"     => 30,
                "expected"   => "otpauth://totp/Admin%20Section:john%40doe.com?secret=WNMULONLEU3QPXD7&algorithm=SHA1&digits=6&period=30"
            ], [
                "service"    => "Product Management",
                "identifier" => "jane@doe.com",
                "secret"     => "5SIMIPKQZVTQUHGY",
                "algorithm"  => Password::HASH_SHA256,
                "length"     => 7,
                "period"     => 45,
                "expected"   => "otpauth://totp/Product%20Management:jane%40doe.com?secret=5SIMIPKQZVTQUHGY&algorithm=SHA256&digits=7&period=45"
            ], [
                "service"    => "A & B - C & D",
                "identifier" => "aaa@bbb.ddd",
                "secret"     => "MQPE27ZK5QRT3QSV",
                "algorithm"  => Password::HASH_SHA512,
                "length"     => 8,
                "period"     => 60,
                "expected"   => "otpauth://totp/A%20%26%20B%20-%20C%20%26%20D:aaa%40bbb.ddd?secret=MQPE27ZK5QRT3QSV&algorithm=SHA512&digits=8&period=60"
            ] ];
            
            foreach ($testValues as $testValue)
            {
                extract($testValue);
                
                $account = new Account();
                
                $account->setService($service);
                $account->setIdentifier($identifier);
                
                if ($secret !== null)
                {
                    $account->getPassword()->setSecret($secret);
                }
                
                if ($algorithm !== null)
                {
                    $account->getPassword()->setAlgorithm($algorithm);
                }
                
                if ($length !== null)
                {
                    $account->getPassword()->setLength($length);
                }
                
                if ($period !== null)
                {
                    $account->getPassword()->setPeriod($period);
                }
                
                $this->assertEquals($expected,
                    $account->getUri());
            }
            
            // Step 2 - Test Edge Cases
            
            $account = new class extends Account
            {
                public function __construct()
                {
                    parent::__construct();
                    
                    $this->password = new class extends Password {
                    
                        public function __construct()
                        {
                            parent::__construct();
                            
                            $this->algorithm = -1;
                        }
                    };
                }
            };
            
            try
            {
                $uri = $account->getUri();
                
                $this->fail("Exception should've been thrown!");
            }
            catch (\Exception $e)
            {
                $this->assertEquals($e->getMessage(),
                    "Unsupported algorithm");
            }
        }
    }
