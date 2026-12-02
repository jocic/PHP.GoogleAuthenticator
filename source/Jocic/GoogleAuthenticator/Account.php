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
    
    /**
     * <i>Account</i> class is used for specifying various account-related
     * information required for <i>2FA</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     */
    class Account implements Interfaces\AccountInterface
    {
        /******************\
        |* CORE VARIABLES *|
        \******************/
        
        /**
         * Name of the 2FA service used by the account, ex. <i>Hosting ABC</i>.
         * 
         * <strong>Note:</strong> This line will be shown in the 2FA apps.
         * 
         * @var    string|null
         * @access protected
         */
        protected string|null $service = null;
        
        /**
         * Identifier of the account, ex. <i>john@doe.com</i>.
         * 
         * <strong>Note:</strong> This line will be shown in the 2FA apps.
         * 
         * @var    string|null
         * @access protected
         */
        protected string|null $identifier = null;
        
        /**
         * Secret of the account, ex. <i>RMB4AMUMDHODBYNR</i>.
         * 
         * @var    Secret|null
         * @access protected
         */
        protected Secret|null $secret = null;
        
        /**
         * Password of the account.
         * 
         * @var    Password|null
         * @access protected
         */
        protected Password|null $password = null;
        
        /*******************\
        |* MAGIC FUNCTIONS *|
        \*******************/
        
        /**
         * Generic PHP constructor for the class <i>Account</i>.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string|null $service
         *   Account's service name that should be set.
         * @param string|null $name
         *   Account's name that should be set.
         * @param object|null $secret
         *   Account's secret that should be set.
         * @return void
         */
        public function __construct(
            string|null $service = null,
            string|null $identifier = null,
            Secret|string|null $secret = null)
        {
            if ($service !== null)
            {
                $this->setService($service);
            }
            
            if ($identifier !== null)
            {
                $this->setIdentifier($identifier);
            }
            
            if ($secret !== null)
            {
                $this->setSecret($secret);
            }
            
            $this->password = new Password();
        }
        
        /***************\
        |* GET METHODS *|
        \***************/
        
        /**
         * Returns the 2FA service name used by the account.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return string|null
         *   Name of the 2FA service, ex. <i>Hosting ABC</i>, or the value
         *   <i>NULL</i> if the account's service name wasn't previously set.
         */
        public function getService() : string|null
        {
            return $this->service;
        }
        
        /**
         * Returns the account's identifier.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return string|null
         *   Identifier of the account, ex. <i>john@doe.com</i>, or the value
         *   <i>NULL</i> if the account's name wasn't previously set.
         */
        public function getIdentifier() : string|null
        {
            return $this->identifier;
        }
        
        /**
         * Returns the account's secret.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return Secret|null
         *   Secret of the account, ex. <i>RMB4AMUMDHODBYNR</i>, or the value
         *   <i>NULL</i> if the account's secret wasn't previously set.
         */
        public function getSecret() : Secret|null
        {
            return $this->secret;
        }
        
        /**
         * Returns the account's password.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @return Password|null
         *   Password of the account.
         */
        public function getPassword() : Password
        {
            return $this->password;
        }
        
        /***************\
        |* SET METHODS *|
        \***************/
        
        /**
         * Sets the 2FA service name of the acocunt.
         * 
         * <strong>Note:</strong> Service name parameter is required.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $service
         *   New account's service name, ex. <i>Hosting ABC</i>.
         * @return object
         *   Reference to the object calling the method - current object.
         */
        public function setService(string $service) : self
        {
            $this->service = $this->normalizeService($service);
            
            return $this;
        }
        
        /**
         * Sets the account's identifier.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $identifier
         *   New account's identifier, ex. <i>john@doe.com</i>.
         * @return object
         *   Reference to the object calling the method - current object.
         */
        public function setIdentifier(string $identifier) : self
        {
            $this->identifier = $this->normalizeIdentifier($identifier);
            
            return $this;
        }
        
        /**
         * Sets the account's secret.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param mixed $secret
         *   New account's secret, ex. <i>RMB4AMUMDHODBYNR</i>.
         * @return object
         *   Reference to the object calling the method - current object.
         */
        public function setSecret(Secret|string $secret) : self
        {
            if (is_string($secret))
            {
                $secret = new Secret($secret);
            }
            
            $this->secret = $secret;
            
            return $this;
        }
        
        /**
         * Returns the TOTP URI.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param Account $account
         *   Account that should be used in the derivation.
         * @return string
         *   OTP URI formatted as: <i>otpauth://totp/%s:%s?secret=%s</i>
         */
        public function getUri() : string
        {
            // Step 1 - Prepare URI Parameters
            
            $service = rawurlencode(empty($this->service) ?
                "Default Service" : $this->service);
            
            $identifier = rawurlencode(empty($this->identifier) ?
                "N/A" : $this->identifier);
            
            $secret = rawurlencode(empty($this->secret) ?
                "" : $this->secret->getValue());
            
            switch ($this->password->getAlgorithm())
            {
                case Password::HASH_SHA1:
                    $algorithm = "SHA1";
                    break;
                case Password::HASH_SHA256:
                    $algorithm = "SHA256";
                    break;
                case Password::HASH_SHA512:
                    $algorithm = "SHA512";
                    break;
                default:
                    throw new \Exception("Unsupported algorithm");
            }
            
            $length = intval($this->password->getLength());
            
            $period = intval($this->password->getPeriod());
            
            // Step 2 - Generate URI
            
            $uriPattern = "otpauth://totp/%s:%s?secret=%s" .
                "&algorithm=%s&digits=%s&period=%s";
            
            return sprintf($uriPattern,
                $service, $identifier, $secret, $algorithm, $length, $period);
        }
        
        /*****************\
        |* OTHER METHODS *|
        \*****************/
        
        /**
         * Normalizes the <i>service</i> value.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $value
         *   User-provided <i>service</i> value.
         * @return string
         *   Normalized <i>service</i> value.
         */
        protected function normalizeService(string $value) : string
        {
            return trim($value);
        }
        
        /**
         * Normalizes the <i>identifier</i> value.
         * 
         * @author    Djordje Jocic <office@djordjejocic.com>
         * @copyright 2026 All Rights Reserved
         * @version   1.0.0
         * 
         * @param string $value
         *   User-provided <i>identifier</i> value.
         * @return string
         *   Normalized <i>identifier</i> value.
         */
        protected function normalizeIdentifier(string $value) : string
        {
            return trim($value);
        }
    }
