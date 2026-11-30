<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class InputAutomationClientInformation extends \org\allbinary\logic\system\security\licensing\AbeClientInformation {
    public static $jci_InputAutomationClientInformation = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationClientInformation) {
            return;
        }
        self::$jci_InputAutomationClientInformation = true;
    }

    public function initFields_InputAutomationClientInformation() {
        return $this;
    }
    public function jinit_InputAutomationClientInformation_0() {
        $this->jinit_AbeClientInformation_4('InputAutomationTool', '0.0.1', 'InputAutomationTool 0.0.1', 'IA');
        $this->initFields_InputAutomationClientInformation();
        return $this;
    }
}

\org\allbinary\logic\system\security\licensing\InputAutomationClientInformation::jclinit();

