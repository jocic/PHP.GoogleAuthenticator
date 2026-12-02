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
    
    use Jocic\GoogleAuthenticator\Helpers\Http;
    
    /**
     * <i>TestHttp</i> class is used for testing method implementation
     * of the helper class <i>Http</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestHttp extends TestCase
    {
        /****************\
        |* CORE METHODS *|
        \****************/
        
        /**
         * Tests <i>get</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testGet()
        {
            // Step 1 - Test Valid Values
            
            $validValues = [ [
                "endpoint"   => "https://dummyjson.com/test",
                "params"     => [],
                "json_key"   => "status",
                "json_value" => "ok"
            ], [
                "endpoint"   => "https://dummyjson.com/ip",
                "params"     => [],
                "json_key"   => "userAgent",
                "json_value" => ""
            ], [
                "endpoint"   => "https://dummyjson.com/products",
                "params"     => [ "limit" => 1, "select" => "title" ],
                "json_key"   => "limit",
                "json_value" => 1,
            ], [
                "endpoint"   => "https://dummyjson.com/products",
                "params"     => [ "limit" => 2, "select" => "price" ],
                "json_key"   => "limit",
                "json_value" => 2
            ] ];
            
            foreach ($validValues as $validValue)
            {
                extract($validValue);
                
                $response = Http::get($endpoint, $params);
                
                $this->assertNotEquals(null, $response);
                
                $this->assertTrue(json_validate($response));
                
                $json = json_decode($response);
                
                $this->assertEquals($json->$json_key, $json_value);
            }
            
            // Step 2 - Test Invalid Values
            
            $invalidValues = [ [
                "endpoint" => "https://dummyjson.com/no-test",
                "params" => []
            ], [
                "endpoint" => "https://dummyjson.com/no-ip",
                "params" => []
            ], [
                "endpoint" => "https://dummyjson.com/no-products",
                "params" => []
            ], [
                "endpoint" => "www://dummyjson.com/no-products",
                "params" => []
            ], [
                "endpoint" => "ftp://dummyjson.com/no-products",
                "params" => []
            ], [
                "endpoint" => "httpsss://dummyjson.com/no-products",
                "params" => []
            ] ];
            
            foreach ($invalidValues as $invalidValue)
            {
                extract($invalidValue);
                
                $response = Http::get($endpoint, $params);
                
                $this->assertEquals(null, $response);
            }
        }
    }
