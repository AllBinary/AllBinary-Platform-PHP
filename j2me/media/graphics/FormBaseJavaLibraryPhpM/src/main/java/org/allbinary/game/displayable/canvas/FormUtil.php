<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class FormUtil extends \java\lang\Object_ {
    public static $jci_FormUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FormUtil) {
            return;
        }
        self::$jci_FormUtil = true;
        self::$instance = (new \org\allbinary\game\displayable\canvas\FormUtil())->jinit_FormUtil_0();
    }

    public function initFields_FormUtil() {
        return $this;
    }

    public function jinit_FormUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_FormUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createFormRectangle_0() {
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        $rectangle = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3($pointFactory->createXY_2(30, 10), \JR::i32($displayInfo->getLastWidth_0() - 30), \JR::i32($displayInfo->getLastHeight_0() - 35));
        return $rectangle;
    }
}

\org\allbinary\game\displayable\canvas\FormUtil::jclinit();

