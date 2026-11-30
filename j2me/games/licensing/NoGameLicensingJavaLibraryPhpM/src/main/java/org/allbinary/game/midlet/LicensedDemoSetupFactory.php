<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class LicensedDemoSetupFactory extends \java\lang\Object_ {
    public static $jci_LicensedDemoSetupFactory = false;

    public static function jclinit() {
        if (self::$jci_LicensedDemoSetupFactory) {
            return;
        }
        self::$jci_LicensedDemoSetupFactory = true;
    }

    public function initFields_LicensedDemoSetupFactory() {
        return $this;
    }

    public function jinit_LicensedDemoSetupFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LicensedDemoSetupFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\game\midlet\DemoSetup())->jinit_DemoSetup_0();
    }
}

\org\allbinary\game\midlet\LicensedDemoSetupFactory::jclinit();

