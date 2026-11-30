<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway;

class PaymentGateway extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayInterface {
    public $storeName = null;
    public $name = null;
    public $enable = null;
    public $paymentMethod = null;
    public $mode = null;
    public $testProtocol = null;
    public $testServer = null;
    public $testPort = null;
    public $testPath = null;
    public $serverProtocol = null;
    public $server = null;
    public $serverPort = null;
    public $serverPath = null;
    public $timeout = null;
    public $userName = null;
    public $password = null;
    public $proxyProtocol = null;
    public $proxyServer = null;
    public $proxyPort = null;
    public $proxyPath = null;
    public $proxyUserName = null;
    public $proxyPassword = null;
    public $proxyTimeout = null;
    public $special1 = null;
    public $special2 = null;
    public $special3 = null;
    public $special4 = null;
    public $special5 = null;
    public $special6 = null;
    public $special7 = null;
    public $special8 = null;
    public $special9 = null;
    public $lastModified = null;
    public $timeEntered = null;
    public static $jci_PaymentGateway = false;

    public static function jclinit() {
        if (self::$jci_PaymentGateway) {
            return;
        }
        self::$jci_PaymentGateway = true;
    }

    public function initFields_PaymentGateway() {
        return $this;
    }
    public function jinit_PaymentGateway_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_PaymentGateway();
        $this->getFormData_1($hashMap);
        return $this;
    }
    public function getFormData_1($hashMap) {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $empty = $stringUtil->EMPTY_STRING;
        $this->storeName = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME));
        $this->name = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME));
        $this->enable = $stringUtil->getNonNull_1($hashMap->get_1(\JS::toString_0(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE)));
        $this->paymentMethod = $stringUtil->getNonNull_1($hashMap->get_1(\JS::toString_0(\org\allbinary\business\user\commerce\money\payment\PaymentData::$METHOD)));
        $this->mode = $stringUtil->getNonNull_1($hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$MODE)));
        $this->testProtocol = $stringUtil->getNonNull_1($hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPROTOCOL)));
        $this->testServer = $stringUtil->getNonNull_1($hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTSERVER)));
        $this->testPort = $stringUtil->getNonNull_1($hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPORT)));
        $this->testPath = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPATH));
        if (($this->testPath === null)) {
            $this->testPath = $empty;
        }
        $this->serverProtocol = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPROTOCOL));
        if (($this->serverProtocol === null)) {
            $this->serverProtocol = $empty;
        }
        $this->server = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVER));
        if (($this->server === null)) {
            $this->server = $empty;
        }
        $this->serverPort = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPORT));
        if (($this->serverPort === null)) {
            $this->serverPort = $empty;
        }
        $this->serverPath = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPATH));
        if (($this->serverPath === null)) {
            $this->serverPath = $empty;
        }
        $this->userName = $hashMap->get_1(\JS::toString_0(\org\allbinary\business\user\UserData::$USERNAME));
        if (($this->userName === null)) {
            $this->userName = $empty;
        }
        $this->password = $hashMap->get_1(\JS::toString_0(\org\allbinary\business\user\UserData::$PASSWORD));
        if (($this->password === null)) {
            $this->password = $empty;
        }
        $this->timeout = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TIMEOUT));
        if (($this->timeout === null)) {
            $this->timeout = $empty;
        }
        $this->proxyProtocol = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPROTOCOL));
        if (($this->proxyProtocol === null)) {
            $this->proxyProtocol = $empty;
        }
        $this->proxyServer = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYSERVER));
        if (($this->proxyServer === null)) {
            $this->proxyServer = $empty;
        }
        $this->proxyPort = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPORT));
        if (($this->proxyPort === null)) {
            $this->proxyPort = $empty;
        }
        $this->proxyPath = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPATH));
        if (($this->proxyPath === null)) {
            $this->proxyPath = $empty;
        }
        $this->proxyUserName = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYUSERNAME));
        if (($this->proxyUserName === null)) {
            $this->proxyUserName = $empty;
        }
        $this->proxyPassword = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPASSWORD));
        if (($this->proxyPassword === null)) {
            $this->proxyPassword = $empty;
        }
        $this->proxyTimeout = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYTIMEOUT));
        if (($this->proxyTimeout === null)) {
            $this->proxyTimeout = $empty;
        }
        $this->special1 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL1));
        if (($this->special1 === null)) {
            $this->special1 = $empty;
        }
        $this->special2 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL2));
        if (($this->special2 === null)) {
            $this->special2 = $empty;
        }
        $this->special3 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL3));
        if (($this->special3 === null)) {
            $this->special3 = $empty;
        }
        $this->special4 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL4));
        if (($this->special4 === null)) {
            $this->special4 = $empty;
        }
        $this->special5 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL5));
        if (($this->special5 === null)) {
            $this->special5 = $empty;
        }
        $this->special6 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL6));
        if (($this->special6 === null)) {
            $this->special6 = $empty;
        }
        $this->special7 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL7));
        if (($this->special7 === null)) {
            $this->special7 = $empty;
        }
        $this->special8 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL8));
        if (($this->special8 === null)) {
            $this->special8 = $empty;
        }
        $this->special9 = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL9));
        if (($this->special9 === null)) {
            $this->special9 = $empty;
        }
        $this->lastModified = $hashMap->get_1(\JS::toString_0(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED));
        if (($this->lastModified === null)) {
            $this->lastModified = $empty;
        }
        $this->timeEntered = $hashMap->get_1(\JS::toString_0(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED));
        if (($this->timeEntered === null)) {
            $this->timeEntered = $empty;
        }
    }
    public function getStoreName_0() {
        return $this->storeName;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getEnable_0() {
        return $this->enable;
    }
    public function getPaymentMethod_0() {
        return $this->paymentMethod;
    }
    public function getMode_0() {
        return $this->mode;
    }
    public function getTestProtocol_0() {
        return $this->testProtocol;
    }
    public function getTestServer_0() {
        return $this->testServer;
    }
    public function getTestPort_0() {
        return $this->testPort;
    }
    public function getTestPath_0() {
        return $this->testPath;
    }
    public function getServerProtocol_0() {
        return $this->serverProtocol;
    }
    public function getServer_0() {
        return $this->server;
    }
    public function getServerPort_0() {
        return $this->serverPort;
    }
    public function getServerPath_0() {
        return $this->serverPath;
    }
    public function getUserName_0() {
        return $this->userName;
    }
    public function getPassword_0() {
        return $this->password;
    }
    public function getProxyProtocol_0() {
        return $this->proxyProtocol;
    }
    public function getProxyServer_0() {
        return $this->proxyServer;
    }
    public function getProxyPath_0() {
        return $this->proxyPath;
    }
    public function getProxyPort_0() {
        return $this->proxyPort;
    }
    public function getProxyUserName_0() {
        return $this->proxyUserName;
    }
    public function getProxyPassword_0() {
        return $this->proxyPassword;
    }
    public function getTimeout_0() {
        return $this->timeout;
    }
    public function getProxyTimeout_0() {
        return $this->proxyTimeout;
    }
    public function getSpecial1_0() {
        return $this->special1;
    }
    public function getSpecial2_0() {
        return $this->special2;
    }
    public function getSpecial3_0() {
        return $this->special3;
    }
    public function getSpecial4_0() {
        return $this->special4;
    }
    public function getSpecial5_0() {
        return $this->special5;
    }
    public function getSpecial6_0() {
        return $this->special6;
    }
    public function getSpecial7_0() {
        return $this->special7;
    }
    public function getSpecial8_0() {
        return $this->special8;
    }
    public function getSpecial9_0() {
        return $this->special9;
    }
    public function getLastModified_0() {
        return $this->lastModified;
    }
    public function getTimeEntered_0() {
        return $this->timeEntered;
    }
    public function setEnable_1($value) {
        $this->enable = $value;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function setName_1($value) {
        $this->name = $value;
    }
    public function setPaymentMethod_1($value) {
        $this->paymentMethod = $value;
    }
    public function setMode_1($value) {
        $this->mode = $value;
    }
    public function setTestProtocol_1($value) {
        $this->testProtocol = $value;
    }
    public function setTestServer_1($value) {
        $this->testServer = $value;
    }
    public function setTestPort_1($value) {
        $this->testPort = $value;
    }
    public function setTestPath_1($value) {
        $this->testPath = $value;
    }
    public function setServerProtocol_1($value) {
        $this->serverProtocol = $value;
    }
    public function setServer_1($value) {
        $this->server = $value;
    }
    public function setServerPort_1($value) {
        $this->serverPort = $value;
    }
    public function setServerPath_1($value) {
        $this->serverPath = $value;
    }
    public function setTimeout_1($value) {
        $this->timeout = $value;
    }
    public function setUserName_1($value) {
        $this->userName = $value;
    }
    public function setPassword_1($value) {
        $this->password = $value;
    }
    public function setProxyProtocol_1($value) {
        $this->proxyProtocol = $value;
    }
    public function setProxyServer_1($value) {
        $this->proxyServer = $value;
    }
    public function setProxyPort_1($value) {
        $this->proxyPort = $value;
    }
    public function setProxyPath_1($value) {
        $this->proxyPath = $value;
    }
    public function setProxyUserName_1($value) {
        $this->proxyUserName = $value;
    }
    public function setProxyPassword_1($value) {
        $this->proxyPassword = $value;
    }
    public function setProxyTimeout_1($value) {
        $this->proxyTimeout = $value;
    }
    public function setSpecial1_1($value) {
        $this->special1 = $value;
    }
    public function setSpecial2_1($value) {
        $this->special2 = $value;
    }
    public function setSpecial3_1($value) {
        $this->special3 = $value;
    }
    public function setSpecial4_1($value) {
        $this->special4 = $value;
    }
    public function setSpecial5_1($value) {
        $this->special5 = $value;
    }
    public function setSpecial6_1($value) {
        $this->special6 = $value;
    }
    public function setSpecial7_1($value) {
        $this->special7 = $value;
    }
    public function setSpecial8_1($value) {
        $this->special8 = $value;
    }
    public function setSpecial9_1($value) {
        $this->special9 = $value;
    }
    public function setLastModified_1($value) {
        $this->lastModified = $value;
    }
    public function setTimeEntered_1($value) {
        $this->timeEntered = $value;
    }
    public function toHashMap_0() {
        return $this->toHashMap_1(true);
    }
    public function toHashMap_1($isEncrypted) {
        $paymentGatewayHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $paymentGatewayHashMap->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE, $this->enable);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME), $this->storeName);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME), $this->getName_0());
        $paymentGatewayHashMap->put_2(\JS::toString_0(\org\allbinary\business\user\commerce\money\payment\PaymentData::$METHOD), $this->paymentMethod);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$MODE), $this->mode);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPROTOCOL), $this->testProtocol);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTSERVER), $this->testServer);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPORT), $this->testPort);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPATH), $this->testPath);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPROTOCOL), $this->serverProtocol);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVER), $this->server);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPORT), $this->serverPort);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPATH), $this->serverPath);
        if ($isEncrypted) {
            $superCrypt = (new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$CRYPTNUM);
            $paymentGatewayHashMap->put_2(\JS::toString_0(\org\allbinary\business\user\UserData::$USERNAME), $superCrypt->encrypt_1($this->userName));
            $paymentGatewayHashMap->put_2(\JS::toString_0(\org\allbinary\business\user\UserData::$PASSWORD), $superCrypt->encrypt_1($this->password));
        } else {
            $paymentGatewayHashMap->put_2(\JS::toString_0(\org\allbinary\business\user\UserData::$USERNAME), $this->userName);
            $paymentGatewayHashMap->put_2(\JS::toString_0(\org\allbinary\business\user\UserData::$PASSWORD), $this->password);
        }
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TIMEOUT), $this->timeout);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPROTOCOL), $this->proxyProtocol);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYSERVER), $this->proxyServer);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPORT), $this->proxyPort);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPATH), $this->proxyPath);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYUSERNAME), $this->proxyUserName);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPASSWORD), $this->proxyPassword);
        $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYTIMEOUT), $this->proxyTimeout);
        if ($isEncrypted) {
            $superCrypt = (new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$CRYPTNUM);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL1), $superCrypt->encrypt_1($this->special1));
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL2), $superCrypt->encrypt_1($this->special2));
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL3), $superCrypt->encrypt_1($this->special3));
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL4), $superCrypt->encrypt_1($this->special4));
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL5), $superCrypt->encrypt_1($this->special5));
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL6), $superCrypt->encrypt_1($this->special6));
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL7), $superCrypt->encrypt_1($this->special7));
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL8), $superCrypt->encrypt_1($this->special8));
        } else {
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL1), $this->special1);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL2), $this->special2);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL3), $this->special3);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL4), $this->special4);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL5), $this->special5);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL6), $this->special6);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL7), $this->special7);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL8), $this->special8);
            $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL9), $this->special9);
        }
        $paymentGatewayHashMap->put_2(\JS::toString_0(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED), $this->lastModified);
        return $paymentGatewayHashMap;
    }
    public function toVector_0() {
        return $this->toVector_1(true);
    }
    public function toVector_1($isEncrypted) {
        $updateVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $updateVector->add_1($this->enable);
        $updateVector->add_1($this->storeName);
        $updateVector->add_1($this->getName_0());
        $updateVector->add_1($this->paymentMethod);
        $updateVector->add_1($this->mode);
        $updateVector->add_1($this->testProtocol);
        $updateVector->add_1($this->testServer);
        $updateVector->add_1($this->testPort);
        $updateVector->add_1($this->testPath);
        $updateVector->add_1($this->serverProtocol);
        $updateVector->add_1($this->server);
        $updateVector->add_1($this->serverPort);
        $updateVector->add_1($this->serverPath);
        if ($isEncrypted) {
            $superCrypt = (new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$CRYPTNUM);
            $updateVector->add_1($superCrypt->encrypt_1($this->userName));
            $updateVector->add_1($superCrypt->encrypt_1($this->password));
        } else {
            $updateVector->add_1($this->userName);
            $updateVector->add_1($this->password);
        }
        $updateVector->add_1($this->timeout);
        $updateVector->add_1($this->proxyProtocol);
        $updateVector->add_1($this->proxyServer);
        $updateVector->add_1($this->proxyPort);
        $updateVector->add_1($this->proxyPath);
        $updateVector->add_1($this->proxyUserName);
        $updateVector->add_1($this->proxyPassword);
        $updateVector->add_1($this->proxyTimeout);
        if ($isEncrypted) {
            $superCrypt = (new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$CRYPTNUM);
            $updateVector->add_1($superCrypt->encrypt_1($this->special1));
            $updateVector->add_1($superCrypt->encrypt_1($this->special2));
            $updateVector->add_1($superCrypt->encrypt_1($this->special3));
            $updateVector->add_1($superCrypt->encrypt_1($this->special4));
            $updateVector->add_1($superCrypt->encrypt_1($this->special5));
            $updateVector->add_1($superCrypt->encrypt_1($this->special6));
            $updateVector->add_1($superCrypt->encrypt_1($this->special7));
            $updateVector->add_1($superCrypt->encrypt_1($this->special8));
            $updateVector->add_1($superCrypt->encrypt_1($this->special9));
        } else {
            $updateVector->add_1($this->special1);
            $updateVector->add_1($this->special2);
            $updateVector->add_1($this->special3);
            $updateVector->add_1($this->special4);
            $updateVector->add_1($this->special5);
            $updateVector->add_1($this->special6);
            $updateVector->add_1($this->special7);
            $updateVector->add_1($this->special8);
            $updateVector->add_1($this->special9);
        }
        return $updateVector;
    }
    public function getKey_0() {
        return (new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayPrimaryKey())->jinit_PaymentGatewayPrimaryKey_2($this->getStoreName_0(), $this->getName_0());
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGateway::jclinit();

