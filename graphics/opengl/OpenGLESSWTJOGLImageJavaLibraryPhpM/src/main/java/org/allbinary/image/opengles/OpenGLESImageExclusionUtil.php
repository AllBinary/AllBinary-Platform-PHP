<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESImageExclusionUtil extends \java\lang\Object_ {
    public $EXCLUSION = null;
    public $list = null;
    public static $jci_OpenGLESImageExclusionUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLESImageExclusionUtil) {
            return;
        }
        self::$jci_OpenGLESImageExclusionUtil = true;
        self::$instance = (new \org\allbinary\image\opengles\OpenGLESImageExclusionUtil())->jinit_OpenGLESImageExclusionUtil_0();
    }

    public function initFields_OpenGLESImageExclusionUtil() {
        $this->EXCLUSION = 'font';
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_OpenGLESImageExclusionUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESImageExclusionUtil();
        return $this;
    }
    public function isCustomScaling_1($image) {
        $imageName = $image->getName_0();
        $isNormalScaling = (($this->list->size_0() == 0) || \JS::startsWith_1($imageName, $this->EXCLUSION));
        if ($isNormalScaling) {
            return false;
        } else {
            $size = $this->list->size_0();
            $name = null;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $name = $this->list->get_1($index);
                if (\JS::startsWith_1($imageName, $name)) {
                    $isNormalScaling = true;
                }
            }
        }
        if ($isNormalScaling) {
            return false;
        } else {
            return true;
        }
    }
}

\org\allbinary\image\opengles\OpenGLESImageExclusionUtil::jclinit();

