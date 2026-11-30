<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\loader;

class NativeLibraryHelperWrapper extends \java\lang\Object_ {
    public $libraryName = null;
    public $loader = null;
    public $anyType = null;
    public static $jci_NativeLibraryHelperWrapper = false;

    public static function jclinit() {
        if (self::$jci_NativeLibraryHelperWrapper) {
            return;
        }
        self::$jci_NativeLibraryHelperWrapper = true;
    }

    public function initFields_NativeLibraryHelperWrapper() {
        return $this;
    }
    public function jinit_NativeLibraryHelperWrapper_1($libraryName) {
        $this->jinit_Object_0();
        $this->initFields_NativeLibraryHelperWrapper();
        $this->setLibraryName_1($libraryName);
        return $this;
    }
    public function load_0() {
        $params = \JR::newArray(1, null);
        $params[0] = $this->getLibraryName_0();
        $classes = \JR::newArray(1, null);
        $classes[0] = \JR::getClass($this->getLibraryName_0());
        $this->loader = (new \org\allbinary\logic\system\loader\NativeLibraryClassLoader())->jinit_NativeLibraryClassLoader_1(\JR::getClass($this)->getClassLoader_0());
        $myClass = $this->loader->loadClass_1('dynamic.NativeLibraryHelper');
        $constructor = $myClass->getConstructor_1($classes);
        $this->anyType = $constructor->newInstance_1($params);
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $method = \JR::getClass($this->anyType)->getMethod_2($commonStrings->LOAD, null);
        $method->invoke_2($this->anyType, null);
    }
    public function unload_0() {
        $this->anyType = null;
        $this->loader = null;
        \java\lang\System::gc_0();
        \java\lang\System::gc_0();
    }
    public function toString_0() {
        return ('Library: ' . \JR::str($this->getLibraryName_0()));
    }
    public function getLibraryName_0() {
        return $this->libraryName;
    }
    public function setLibraryName_1($libraryName) {
        $this->libraryName = $libraryName;
    }
}

\org\allbinary\logic\system\loader\NativeLibraryHelperWrapper::jclinit();

