<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\loader;

class SecuredNativeLibraryHelperWrapper extends \org\allbinary\logic\system\loader\NativeLibraryHelperWrapper {
    public $securedNativeLibraryInterface = null;
    public static $jci_SecuredNativeLibraryHelperWrapper = false;

    public static function jclinit() {
        if (self::$jci_SecuredNativeLibraryHelperWrapper) {
            return;
        }
        self::$jci_SecuredNativeLibraryHelperWrapper = true;
    }

    public function initFields_SecuredNativeLibraryHelperWrapper() {
        return $this;
    }
    public function jinit_SecuredNativeLibraryHelperWrapper_1($securedNativeLibraryInterface) {
        $this->jinit_NativeLibraryHelperWrapper_1($securedNativeLibraryInterface->getLibraryName_0());
        $this->initFields_SecuredNativeLibraryHelperWrapper();
        $this->securedNativeLibraryInterface = $securedNativeLibraryInterface;
        return $this;
    }
    public function unlock_1($abeClientInformation) {
        return $this->securedNativeLibraryInterface->unlock_1(\org\allbinary\logic\system\security\AbKeys::getInstance_0()->getKey_2($abeClientInformation, $this->securedNativeLibraryInterface->getName_0()));
    }
}

\org\allbinary\logic\system\loader\SecuredNativeLibraryHelperWrapper::jclinit();

