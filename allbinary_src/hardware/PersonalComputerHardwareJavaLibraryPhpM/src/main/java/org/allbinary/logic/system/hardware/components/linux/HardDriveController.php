<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class HardDriveController extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\HardDriveControllerInterface {
    public $data = null;
    public static $jci_HardDriveController = false;

    public static function jclinit() {
        if (self::$jci_HardDriveController) {
            return;
        }
        self::$jci_HardDriveController = true;
    }

    public function initFields_HardDriveController() {
        return $this;
    }
    public function jinit_HardDriveController_1($data) {
        $this->jinit_Object_0();
        $this->initFields_HardDriveController();
        $this->data = $data;
        return $this;
    }
    public function compareTo_1($componentInterface) {
        return true;
    }
    public function toString_0() {
        return $this->data;
    }
}

\org\allbinary\logic\system\hardware\components\linux\HardDriveController::jclinit();

