<?php
// Generated Code Do Not Modify
namespace org\allbinary\bundle\logic\preloader;

class AllBinaryPreloaderActivator extends \java\lang\Object_ implements \org\osgi\framework\BundleActivator {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_AllBinaryPreloaderActivator = false;
    public static $context = null;
    public static $CRYPT_REGISTRY_NAME = 'bundle.abcs.logic.system.loader.CryptService';

    public static function jclinit() {
        if (self::$jci_AllBinaryPreloaderActivator) {
            return;
        }
        self::$jci_AllBinaryPreloaderActivator = true;
    }

    public function initFields_AllBinaryPreloaderActivator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AllBinaryPreloaderActivator_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryPreloaderActivator();
        return $this;
    }
    public static function getBundleContext_0() {
        return self::$context;
    }
    public function start_1($context) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'start');
            self::$context = $context;
            $this->registerAsService_0();
        } catch (\Throwable $jxN69279) {
            $jcN69279 = \JR::caught($jxN69279);
            if (($jcN69279 instanceof \java\lang\Exception)) {
                $e = $jcN69279;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'start', $e);
            throw \JR::t($e);
            } else {
                throw $jxN69279;
            }
        }
    }
    public function registerAsService_0() {
        $properties = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $serviceRegistration = self::$context->registerService_3(self::$CRYPT_REGISTRY_NAME, (new \org\allbinary\bundle\logic\system\loader\CryptServiceFactory())->jinit_CryptServiceFactory_0(), $properties);
        $serviceReference = $serviceRegistration->getReference_0();
        $serviceReference = self::$context->getServiceReference_1(self::$CRYPT_REGISTRY_NAME);
        if (($serviceReference === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such Service Reference'));
        }
    }
    public function stop_1($context) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'stop');
    }
}

\org\allbinary\bundle\logic\preloader\AllBinaryPreloaderActivator::jclinit();

