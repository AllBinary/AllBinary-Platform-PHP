<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\anyType\clazz\loader;

class ClassLoaderUtil extends \java\lang\Object_ {
    public static $jci_ClassLoaderUtil = false;

    public static function jclinit() {
        if (self::$jci_ClassLoaderUtil) {
            return;
        }
        self::$jci_ClassLoaderUtil = true;
    }

    public function initFields_ClassLoaderUtil() {
        return $this;
    }
    public function jinit_ClassLoaderUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ClassLoaderUtil();
        return $this;
    }
    public static function getName_1($anyType) {
        $classLoader = \JR::getClass($anyType)->getClassLoader_0();
        if (($classLoader !== null)) {
            return ('ClassLoader: ' . \JR::s(\JR::getClass($classLoader)->getName_0()));
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Unable to get ClassLoader'));
    }
}

\org\allbinary\logic\java\anyType\clazz\loader\ClassLoaderUtil::jclinit();

