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
            if ($length < 6 || $length > 9)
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
         * Returns the valid TOTP for a selected time period.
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
            $encoder = new Base32();
            
            $secretValue = $this->secret->getValue();
            
            $binarySecret = $encoder->decode($secretValue);
            
            $timeFactor = $this->calculateTimeFactor($offset, $time);
            
            $timeBasedPassword = $this->calculateTimeBasedPassword(
                $binarySecret, $timeFactor);
            
            return $this->calculateTimeCode($timeBasedPassword);
        }
        
        /*****************\
        |* OTHER METHODS *|
        \*****************/
        
        /**
         * Calculates time factor per <i>RFC 6238</i> specifications.
         * 
         * <strong>Note:</strong> Review page 3, section 4 of the mentioned
         *  document for additional details.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param int $offset
         *   Unix time to start counting time steps - default value is 0.
         * @param int $timeStep
         *   Time step in seconds - default value is 30 seconds.
         * @return string
         *   Calculated time factor in a binary format.
         */
        private function calculateTimeFactor(
            int $offset = 0, int $time = 0) : string
        {
            if ($time === 0)
            {
                $time = time();
            }
            
            $timeFactor = floor($time / $this->period) + $offset;
            
            return sprintf("%c%c%c%c", 0x00, 0x00, 0x00, 0x00)
                . sprintf("%c", ($timeFactor & 0xFF000000) >> 0x18)
                . sprintf("%c", ($timeFactor & 0x00FF0000) >> 0x10)
                . sprintf("%c", ($timeFactor & 0x0000FF00) >> 0x08)
                . sprintf("%c", ($timeFactor & 0x000000FF) >> 0x00);
        }
        
        /**
         * Calculates time-based password per <i>RFC 6238</i> specifications.
         * 
         * <strong>Note:</strong> Review page 3, section 4 of the mentioned
         * document for additional details.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $secret
         *  Secret that should be used in the calculation.
         * @param string $timeFactor
         *   Time factor that should be used in the calculation.
         * @return string
         *   Calculated time-based password.
         */
        private function calculateTimeBasedPassword(
            string $binarySecret, string $timeFactor) : string
        {
            switch ($this->algorithm)
            {
                case self::HASH_SHA1:
                    return hash_hmac(
                        "sha1", $timeFactor, $binarySecret, true);
                case self::HASH_SHA256:
                    return hash_hmac(
                        "sha256", $timeFactor, $binarySecret, true);
                case self::HASH_SHA512:
                    return hash_hmac(
                        "sha512", $timeFactor, $binarySecret, true);
            }
            
            return "";
        }
        
        /**
         * Calculates a 6-digit time code per <i>RFC 6238</i> specifications.
         * 
         * <strong>Note:</strong> Review page 12, section 4 of the mentioned
         * document for additional details.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $timeBasedPassword
         *   Time-based password that should be used in the calculation.
         * @return string
         *   Calculated TOTP.
         */
        private function calculateTimeCode(string $timeBasedPassword) : string
        {
            $timeDigest = str_split($timeBasedPassword);
            
            $offset = ord($timeDigest[19]) & 0x0F;
            
            $binary = (ord($timeDigest[$offset]) << 0x18)
                | (ord($timeDigest[$offset + 1]) << 0x10)
                | (ord($timeDigest[$offset + 2]) << 0x08)
                | (ord($timeDigest[$offset + 3]) << 0x00);
            
            $timeCode = strval(($binary & 0x7FFFFFFF) % 0x000F4240);
            
            while (strlen($timeCode) < $this->length)
            {
                $timeCode = "0" . $timeCode;
            }
            
            return $timeCode;
        }
    }
