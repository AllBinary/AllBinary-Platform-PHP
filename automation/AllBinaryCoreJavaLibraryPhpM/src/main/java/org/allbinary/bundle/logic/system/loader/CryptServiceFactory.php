<?php
// Generated Code Do Not Modify
namespace org\allbinary\bundle\logic\system\loader;

class CryptServiceFactory extends \java\lang\Object_ implements \org\osgi\framework\ServiceFactory {
    public $logUtil = null;
    public $commonStrings = null;
    public $cryptService = null;
    public static $jci_CryptServiceFactory = false;

    public static function jclinit() {
        if (self::$jci_CryptServiceFactory) {
            return;
        }
        self::$jci_CryptServiceFactory = true;
    }

    public function initFields_CryptServiceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->cryptService = (new \org\allbinary\bundle\logic\system\loader\CryptService())->jinit_CryptService_0();
        return $this;
    }
    public function jinit_CryptServiceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CryptServiceFactory();
        return $this;
    }
    public function getService_2($bundle, $registration) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getService');
        return $this->cryptService;
    }
    public function ungetService_3($bundle, $registration, $service) {
    }
}

\org\allbinary\bundle\logic\system\loader\CryptServiceFactory::jclinit();

