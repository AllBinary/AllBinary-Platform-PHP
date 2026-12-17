<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security;

class AbKeys extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_AbKeys = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbKeys) {
            return;
        }
        self::$jci_AbKeys = true;
        self::$instance = (new \org\allbinary\logic\system\security\AbKeys())->jinit_AbKeys_0();
    }

    public function initFields_AbKeys() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AbKeys_0() {
        $this->jinit_Object_0();
        $this->initFields_AbKeys();
        return $this;
    }
    public function getKey_2($abeClientInformation, $keyName) {
        try {
            $this->logUtil->putF_3(('Getting Key: ' . \JR::s($keyName)), $this, 'getKey');
            if (((((\JS::compareTo_1($keyName, 'DirectX 8') == 0) || (\JS::compareTo_1($keyName, 'DirectX') == 0)) || (\JS::compareTo_1($keyName, 'Low Level') == 0)) || (\JS::compareTo_1($keyName, 'System Drivers') == 0))) {
                return 'Temp For Input Library';
            }
            return \org\allbinary\logic\system\security\licensing\AbeLicenseInterfaceFactory::getInstance_0()->getLicenseInstance_1($abeClientInformation)->getKey_1($keyName);
        } catch (\Throwable $jxN68355) {
            $jcN68355 = \JR::caught($jxN68355);
            if (($jcN68355 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN68355;
            throw \JR::t($e);
            } else if (($jcN68355 instanceof \java\lang\Exception)) {
                $e = $jcN68355;
            $this->logUtil->put_4('Licensing Failure', $this, 'getKey()', $e);
            throw \JR::t((new \org\allbinary\logic\system\security\licensing\LicensingException())->jinit_LicensingException_1('Unknown License Failure'));
            } else {
                throw $jxN68355;
            }
        }
    }
}

\org\allbinary\logic\system\security\AbKeys::jclinit();

