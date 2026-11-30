<?php
// Generated Code Do Not Modify
namespace org\platform;

class OpenGLResources extends \java\lang\Object_ {
    public static $jci_OpenGLResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLResources) {
            return;
        }
        self::$jci_OpenGLResources = true;
        self::$instance = (new \org\platform\OpenGLResources())->jinit_OpenGLResources_0();
    }

    public function initFields_OpenGLResources() {
        return $this;
    }

    public function jinit_OpenGLResources_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLResources();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_0() {
    }
    public function isExcluded_1($name) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getIdentifier_3($name, $defType, $defPackage) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function openRawResource_1($id) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function openRawResourceFromName_1($resourceName) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getResourceAsStream_1($resourceName) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getPackageName_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\platform\OpenGLResources::jclinit();

