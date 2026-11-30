<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\loader;

class NativeLibraryClassLoader extends \java\lang\ClassLoader {
    public $message = null;
    public static $jci_NativeLibraryClassLoader = false;

    public static function jclinit() {
        if (self::$jci_NativeLibraryClassLoader) {
            return;
        }
        self::$jci_NativeLibraryClassLoader = true;
    }

    public function initFields_NativeLibraryClassLoader() {
        $this->message = 'This Class Loader Does Not Load Classes - Only For Loading and Unloading of Native Libraries';
        return $this;
    }
    public function jinit_NativeLibraryClassLoader_1($parent) {
        $this->jinit_ClassLoader_1($parent);
        $this->initFields_NativeLibraryClassLoader();
        return $this;
    }
}

\org\allbinary\logic\system\loader\NativeLibraryClassLoader::jclinit();

