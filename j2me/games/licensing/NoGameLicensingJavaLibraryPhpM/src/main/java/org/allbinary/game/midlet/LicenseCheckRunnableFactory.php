<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class LicenseCheckRunnableFactory extends \java\lang\Object_ {
    public static $jci_LicenseCheckRunnableFactory = false;

    public static function jclinit() {
        if (self::$jci_LicenseCheckRunnableFactory) {
            return;
        }
        self::$jci_LicenseCheckRunnableFactory = true;
    }

    public function initFields_LicenseCheckRunnableFactory() {
        return $this;
    }

    public function jinit_LicenseCheckRunnableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseCheckRunnableFactory();
        return $this;
    }
    public function getInstance_1($specialDemoGameMidlet) {
        return \org\allbinary\thread\NullABRunnable::getInstance_0();
    }
}

\org\allbinary\game\midlet\LicenseCheckRunnableFactory::jclinit();

