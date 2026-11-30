<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LicensingException extends \java\lang\Exception {
    public static $jci_LicensingException = false;
    public static $serialVersionUID = 1;

    public static function jclinit() {
        if (self::$jci_LicensingException) {
            return;
        }
        self::$jci_LicensingException = true;
    }

    public function initFields_LicensingException() {
        return $this;
    }
    public function jinit_LicensingException_0() {
        $this->jinit_Exception_0();
        $this->initFields_LicensingException();
        return $this;
    }
    public function jinit_LicensingException_1($msg) {
        $this->jinit_Exception_1($msg);
        $this->initFields_LicensingException();
        return $this;
    }
}

\org\allbinary\logic\system\security\licensing\LicensingException::jclinit();

