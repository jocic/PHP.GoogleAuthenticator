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
    
    namespace Jocic\GoogleAuthenticator;
    
    use Jocic\GoogleAuthenticator\Account;
    use Jocic\GoogleAuthenticator\Password;
    use Jocic\GoogleAuthenticator\Helpers\Util;
    use Jocic\Encoders\Base\Base32;
    
    /**
     * <i>Validator</i> class is used for generating and validating
     * one-time passwords.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class Validator implements Interfaces\ValidatorInterface
    {
        /*****************\
        |* CHECK METHODS *|
        \*****************/
        
        /**
         * Checks if the provided one-time password is valid or not.
         * 
         * Valid one-time-passwords are generated for the previous, current,
         * and the following time cycles, then compared to the provided one. If
         * there is a match then the code is considered to be valid.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $code
         *   Six-digit code that should be used for validation.
         * @param Account $account
         *   Account that should be used for code validation.
         * @return bool
         *   Value <i>TRUE</i> if the provide code is valid, and vice versa.
         */
        public function isValid(string $code, Account $account) : bool
        {
            $password = $account->getPassword();
            
            $code_tp = $password->generate(-1);
            $code_tc = $password->generate(0);
            $code_tn = $password->generate(1);
            
            return (   hash_equals($code_tp, $code)
                    || hash_equals($code_tc, $code)
                    || hash_equals($code_tn, $code));
        }
    }
