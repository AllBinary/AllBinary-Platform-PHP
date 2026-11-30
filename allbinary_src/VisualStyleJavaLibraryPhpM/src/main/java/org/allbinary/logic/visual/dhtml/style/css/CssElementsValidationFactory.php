<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css;

class CssElementsValidationFactory extends \java\lang\Object_ {
    public static $jci_CssElementsValidationFactory = false;

    public static function jclinit() {
        if (self::$jci_CssElementsValidationFactory) {
            return;
        }
        self::$jci_CssElementsValidationFactory = true;
    }

    public function initFields_CssElementsValidationFactory() {
        return $this;
    }
    public function jinit_CssElementsValidationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CssElementsValidationFactory();
        return $this;
    }
    public static function getInstance_1_BasicArrayList($cssElementStyleNodeList) {
        $styles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $cssElementStyleNodeList->size_0();
        $cssElementStyleNode = null;
        $cssValidationInterface = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $cssElementStyleNode = $cssElementStyleNodeList->get_1($index);
            $cssValidationInterface = \org\allbinary\logic\visual\dhtml\style\css\CssElementValidationFactory::getInstance_1($cssElementStyleNode);
            $styles->add_1($cssValidationInterface);
        }
        return $styles;
    }
    public static function getInstance_1_HashMap($hashMap) {
        $styles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $styles;
    }
    public static function getInstance_1($a1) {
        if (\JR::isA($a1, 'BasicArrayList')) {
            return self::getInstance_1_BasicArrayList($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return self::getInstance_1_HashMap($a1);
        }
        return self::getInstance_1_BasicArrayList($a1);
    }
}

\org\allbinary\logic\visual\dhtml\style\css\CssElementsValidationFactory::jclinit();

