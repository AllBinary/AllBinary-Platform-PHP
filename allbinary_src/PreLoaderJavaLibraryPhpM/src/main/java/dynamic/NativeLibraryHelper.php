<?php
// Generated Code Do Not Modify
namespace dynamic;

class NativeLibraryHelper extends \java\lang\Object_ {
    public $library = null;
    public static $jci_NativeLibraryHelper = false;

    public static function jclinit() {
        if (self::$jci_NativeLibraryHelper) {
            return;
        }
        self::$jci_NativeLibraryHelper = true;
    }

    public function initFields_NativeLibraryHelper() {
        return $this;
    }
    public function jinit_NativeLibraryHelper_1($library) {
        $this->jinit_Object_0();
        $this->initFields_NativeLibraryHelper();
        $this->library = $library;
        return $this;
    }
    public function load_0() {
        \java\lang\System::loadLibrary_1($this->library);
    }
}

\dynamic\NativeLibraryHelper::jclinit();

