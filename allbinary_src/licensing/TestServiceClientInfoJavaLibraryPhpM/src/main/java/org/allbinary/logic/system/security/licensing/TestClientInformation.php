<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class TestClientInformation extends \org\allbinary\logic\system\security\licensing\AbeClientInformation {
    public static $jci_TestClientInformation = false;

    public static function jclinit() {
        if (self::$jci_TestClientInformation) {
            return;
        }
        self::$jci_TestClientInformation = true;
    }

    public function initFields_TestClientInformation() {
        return $this;
    }
    public function jinit_TestClientInformation_0() {
        $this->jinit_AbeClientInformation_4('Test App Name', '0.0.1', 'Test App Name 0.0.1', 'TA');
        $this->initFields_TestClientInformation();
        return $this;
    }
}

\org\allbinary\logic\system\security\licensing\TestClientInformation::jclinit();

