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
    
    namespace Jocic\GoogleAuthenticator\Helpers;
    
    use Jocic\GoogleAuthenticator\Encoder;
    
    /**
     * <i>File</i> class is a helper class used for file I/O.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class File
    {
        /****************\
        |* CORE METHODS *|
        \****************/
        
        /**
         * Saves the provided contents to a file.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $path
         *   Path of the file that should be saved.
         * @param string $contents
         *   Contents of the file that should be saved.
         * @return int
         *   Number of bytes that were written.
         */
        public static function save(string $path, string $contents) : int
        {
            if (is_writable(dirname($path)))
            {
                $fileHandler = fopen($path, "w");
                
                if ($fileHandler !== false)
                {
                    $bytesWritten = fwrite($fileHandler, $contents);
                    
                    if ($fileHandler !== null)
                    {
                        fclose($fileHandler);
                    }
                    
                    return $bytesWritten;
                }
            }
            
            return 0;
        }
        
        /**
         * Loads contents from the provided file.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $path
         *   Path of the file that should be saved.
         * @return string|false
         *   Contents of the file or <i>FALSE</i> on failure.
         */
        public static function load(string $path) : string|bool
        {
            if (is_writable(dirname($path)))
            {
                $fileHandler = fopen($path, "r");
                
                if ($fileHandler !== false)
                {
                    $contents = fread($fileHandler, filesize($path));
                    
                    if ($contents !== false)
                    {
                        fclose($fileHandler);
                    }
                    
                    return $contents;
                }
            }
            
            return false;
        }
    }
