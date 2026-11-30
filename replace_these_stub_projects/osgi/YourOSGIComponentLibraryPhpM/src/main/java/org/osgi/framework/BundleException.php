<?php
// Generated Code Do Not Modify
namespace org\osgi\framework;

class BundleException extends \java\lang\Exception {
    public static $jci_BundleException = false;

    public static function jclinit() {
        if (self::$jci_BundleException) {
            return;
        }
        self::$jci_BundleException = true;
    }

    public function initFields_BundleException() {
        return $this;
    }

    public function jinit_BundleException_0() {
        $this->jinit_Exception_0();
        $this->initFields_BundleException();
        return $this;
    }
}

\org\osgi\framework\BundleException::jclinit();

