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
    
    use Jocic\Encoders\Base\Base32;
    
    /**
     * <i>Password</i> class is used for generating TOTPs and
     * TOTP URIs based on the set parameters.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class Password implements Interfaces\PasswordInterface
    {
        /******************\
        |* HASH CONSTANTS *|
        \******************/
        
        /**
         * Hash constant for specifying use of the <i>SHA1</i>
         * hashing algorithm in the TOTP-related procedures.
         * 
         * @var    int
         * @access public
         */
        const HASH_SHA1 = 0;
        
        /**
         * Hash constant for specifying use of the <i>SHA256</i>
         * hashing algorithm in the TOTP-related procedures.
         * 
         * @var    int
         * @access public
         */
        const HASH_SHA256 = 1;
        
        /**
         * Hash constant for specifying use of the <i>SHA512</i>
         * hashing algorithm in the TOTP-related procedures.
         * 
         * @var    int
         * @access public
         */
        const HASH_SHA512 = 2;
        
        /******************\
        |* CORE VARIABLES *|
        \******************/
        
        /**
         * BASE64 encoded secret, ex. <i>RMB4AMUMDHODBYNR</i>.
         * 
         * @var    Secret|null
         * @access protected
         */
        protected Secret|null $secret = null;
        
        /**
         * Hashing algorithm used in the TOTP-related procedures.
         * 
         * @var    int
         * @access protected
         */
        protected int $algorithm = self::HASH_SHA1;
        
        /**
         * Length of the generated TOTP.
         * 
         * @var    int
         * @access protected
         */
        protected int $length = 6;
        
        /**
         * Refresh period of the TOTP expressed in seconds.
         * 
         * @var    int
         * @access protected
         */
        protected int $period = 30;
        
        /*******************\
        |* MAGIC FUNCTIONS *|
        \*******************/
        
        /**
         * Generic PHP constructor for the class <i>Password</i>.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return void
         */
        public function __construct()
        {
            $this->secret = new Secret();
        }
        
        /***************\
        |* GET METHODS *|
        \***************/
        
        /**
         * Returns the account's secret.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return Secret
         *   Secret that should be used in the TOTP-related procedures.
         */
        public function getSecret() : Secret
        {
            return $this->secret;
        }
        
        /**
         * Returns the set hashing algorithm used in the
         * TOTP-related procedures.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return int
         *   Hashing algorithm used in the TOTP-related procedures.
         */
        public function getAlgorithm() : int
        {
            return $this->algorithm;
        }
        
        /**
         * Returns the set length of the generated TOTP.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return int
         *   Length of the generated TOTP.
         */
        public function getLength() : int
        {
            return $this->length;
        }
        
        /**
         * Returns the set refresh period of the TOTP expressed in seconds.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return int
         *   Size of the QR Code that should be generated by the encoder.
         */
        public function getPeriod() : int
        {
            return $this->period;
        }
        
        /***************\
        |* SET METHODS *|
        \***************/
        
        /**
         * Sets the secret that should be used in the TOTP-related procedures.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param mixed $secret
         *   Secret, ex. <i>RMB4AMUMDHODBYNR</i>.
         * @return object
         *   Reference to the object calling the method - current object.
         */
        public function setSecret(Secret|string $secret) : self
        {
            if (is_string($secret))
            {
                $this->secret = new Secret($secret);
            }
            else
            {
                $this->secret = $secret;
            }
            
            return $this;
        }
        
        /**
         * Sets the hashing algorithm used in the TOTP-related procedures.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param int $hash
         *   Hashing algorithm, e.g. <i>1</i> for <i>SHA256</i>.
         * @return object
         *   Reference to the object calling the method - current object.
         */
        public function setAlgorithm(int $hash) : self
        {
            if (!in_array($hash, [ self::HASH_SHA1,
                self::HASH_SHA256, self::HASH_SHA512]))
            {
                throw new \Exception("Invalid value");
            }
            
            $this->algorithm = $hash;
            
            return $this;
        }
        
        /**
         * Sets the length of the generated TOTP.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param int $length
         *   TOTP length, e.g. <i>8</i> for <i>5555 6666</i> TOTP.
         * @return object
         *   Reference to the object calling the method - current object.
         */
        public function setLength(int $length) : self
        {
            if ($length < 0 || $length > 8)
            {
                throw new \Exception("Invalid value");
            }
            
            $this->length = $length;
            
            return $this;
        }
        
        /**
         * Sets the refresh period of the TOTP expressed in seconds.
         * 
         * <strong>Note:</strong> Period will always default to 30 seconds
         * on Google Authenticator. This parameter is intended for use
         * with different authentication apps.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param int $period
         *   TOTP period, e.g. <i>60</i> for 1-minute refresh period.
         * @return object
         *   Reference to the object calling the method - current object.
         */
        public function setPeriod(int $period) : self
        {
            if ($period < 10 || $period > 300)
            {
                throw new \Exception("Invalid value");
            }
            
            $this->period = $period;
            
            return $this;
        }
        
        /****************\
        |* CORE METHODS *|
        \****************/
        
        /**
         * Returns the valid TOTP for a selected time period per
         * <i>RFC 6238</i> specifications.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param int $offset
         *   Offset of the time slice.
         * @param int $time
         *   Specific Unix time for which to calculate TOTP against.
         * @return string
         *   Generated TOTP, ex. <i>555 666</i>.
         */
        public function generate(int $offset = 0, int $time = 0) : string
        {
            if ($time === 0)
            {
                $time = time();
            }
            
            $timeValue = floor($time / $this->period) + $offset;
            
            $timeSteps = sprintf("%c%c%c%c", 0x00, 0x00, 0x00, 0x00)
                . sprintf("%c", ($timeValue & 0xFF000000) >> 0x18)
                . sprintf("%c", ($timeValue & 0x00FF0000) >> 0x10)
                . sprintf("%c", ($timeValue & 0x0000FF00) >> 0x08)
                . sprintf("%c", ($timeValue & 0x000000FF) >> 0x00);
            
            ////////////////////////////////////////
            
            $secret = (new Base32())->decode(
                $this->secret->getValue());
            
            switch ($this->algorithm)
            {
                case self::HASH_SHA1:
                    $hash = hash_hmac("sha1", $timeSteps, $secret, true);
                    break;
                case self::HASH_SHA256:
                    $hash = hash_hmac("sha256", $timeSteps, $secret, true);
                    break;
                case self::HASH_SHA512:
                    $hash = hash_hmac("sha512", $timeSteps, $secret, true);
                    break;
            }
            
            ////////////////////////////////////////
            
            $digitsPower = [ 1, 10, 100, 1000, 10000,
                100000, 1000000, 10000000, 100000000 ];
            
            $hashDigest = str_split($hash);
            
            switch ($this->algorithm)
            {
                case self::HASH_SHA1:
                    $hashOffset = ord($hashDigest[19]) & 0x0F;
                    break;
                case self::HASH_SHA256:
                    $hashOffset = ord($hashDigest[31]) & 0x0F;
                    break;
                case self::HASH_SHA512:
                    $hashOffset = ord($hashDigest[63]) & 0x0F;
                    break;
            }
            
            $hashBinary = (ord($hashDigest[$hashOffset]) << 0x18)
                | (ord($hashDigest[$hashOffset + 1]) << 0x10)
                | (ord($hashDigest[$hashOffset + 2]) << 0x08)
                | (ord($hashDigest[$hashOffset + 3]) << 0x00);
            
            $totp = strval(($hashBinary & 0x7FFFFFFF) %
                $digitsPower[$this->length]);
            
            $totp = str_pad($totp, $this->length, "0", STR_PAD_LEFT);
            
            return $totp;
        }
    }
