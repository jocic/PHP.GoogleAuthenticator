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
    
    use Jocic\GoogleAuthenticator\Helpers\File;
    
    /**
     * <i>TestFile</i> class is used for testing method implementation
     * of the helper class <i>File</i>.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class TestFile extends TestCase
    {
        /****************\
        |* CORE METHODS *|
        \****************/
        
        /**
         * Tests <i>save</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testSave()
        {
            // Step 1 - Test Normal Usage
            
            $validValues = [
                "A"       => 1,
                "A B"     => 3,
                "A B C"   => 5,
                "A B C D" => 7
            ];
            
            foreach ($validValues as $testContents => $bytesWritten)
            {
                $testPath = tempnam(sys_get_temp_dir(), "save_");
                
                $this->assertSame($bytesWritten,
                    File::save($testPath, $testContents), $testPath);
                
                $this->assertSame($testContents,
                    file_get_contents($testPath));
            }
            
            // Step 2 - Test Iregular Usage
            
            $tmpDir = sys_get_temp_dir();
            
            $invalidValues = [
                "/a",
                "/a/b",
                "/a/b/c",
                "/a/test.txt",
                "/a/b/test.txt",
                "/a/c/test.txt",
                "$tmpDir"
            ];
            
            foreach ($invalidValues as $testPath)
            {
                $this->assertSame(0, @File::save($testPath, "A"));
            }
        }
        
        /**
         * Tests <i>load</i> method.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function testLoad()
        {
            // Step 1 - Test Normal Usage
            
            $validValues = [
                "A",
                "A B",
                "A B C",
                "A B C D"
            ];
            
            foreach ($validValues as $testContents)
            {
                $testPath = tempnam(sys_get_temp_dir(), "load_");
                
                $this->assertTrue(
                    File::save($testPath, $testContents) > 0);
                
                $this->assertSame($testContents,
                    File::load($testPath));
            }
            
            // Step 2 - Test Iregular Usage
            
            $tmpDir = sys_get_temp_dir();
            
            $invalidValues = [
                "/a",
                "/a/b",
                "/a/b/c",
                "/a/test.txt",
                "/a/b/test.txt",
                "/a/c/test.txt",
                "$tmpDir"
            ];
            
            foreach ($invalidValues as $testPath)
            {
                $this->assertFalse(@File::load($testPath));
            }
        }
    }
    
?>
