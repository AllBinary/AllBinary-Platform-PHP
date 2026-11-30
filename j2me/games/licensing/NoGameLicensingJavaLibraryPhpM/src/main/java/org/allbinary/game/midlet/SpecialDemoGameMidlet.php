<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class SpecialDemoGameMidlet extends \org\allbinary\game\midlet\DemoGameMidlet {
    public static $jci_SpecialDemoGameMidlet = false;

    public static function jclinit() {
        if (self::$jci_SpecialDemoGameMidlet) {
            return;
        }
        self::$jci_SpecialDemoGameMidlet = true;
    }

    public function initFields_SpecialDemoGameMidlet() {
        return $this;
    }
    public function jinit_SpecialDemoGameMidlet_4($clientInformationFactory, $licenseLoadingType, $demoSetupFactory, $licenseCheckRunnableFactory) {
        $this->jinit_DemoGameMidlet_1($clientInformationFactory);
        $this->initFields_SpecialDemoGameMidlet();
        return $this;
    }
    public function initView_0() {
    }
    public function preInit_0() {
        (new \org\allbinary\logic\system\security\licensing\LicenseServerInitFileUtil())->jinit_LicenseServerInitFileUtil_0()->init_0();
    }
}

\org\allbinary\game\midlet\SpecialDemoGameMidlet::jclinit();

