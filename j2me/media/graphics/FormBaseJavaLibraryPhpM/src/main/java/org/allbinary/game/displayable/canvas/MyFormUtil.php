<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class MyFormUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $popupMenuRectangle = null;
    public static $jci_MyFormUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MyFormUtil) {
            return;
        }
        self::$jci_MyFormUtil = true;
        self::$instance = (new \org\allbinary\game\displayable\canvas\MyFormUtil())->jinit_MyFormUtil_0();
    }

    public function initFields_MyFormUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->popupMenuRectangle = \org\allbinary\graphics\RectangleFactory::$SINGLETON;
        return $this;
    }

    public function jinit_MyFormUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MyFormUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $isOpenGL = $features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL);
        $TOTAL_CHAR_WIDTH = ((\org\allbinary\graphics\threed\SWTJOGLProcessor::getInstance_0()->isJOGL_0() && $isOpenGL) ? 2 : 3);
        $width = \org\allbinary\graphics\font\MyFontProcessor::defaultStringWidth_2($font, $TOTAL_CHAR_WIDTH);
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        if (($displayInfo->getLastHeight_0() < 320)) {
            $this->popupMenuRectangle = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3($pointFactory->createXY_2(0, 25), $width, \JR::i32((\JR::i32($font->getHeight_0() * 4)) + 2));
        } else {
            $this->popupMenuRectangle = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3($pointFactory->createXY_2(0, \JR::i32($displayInfo->getLastHalfHeight_0() - 70)), $width, (\JR::i32($font->getHeight_0() * 5)));
        }
    }
    public function getPopupMenuRectangle_0() {
        return $this->popupMenuRectangle;
    }
}

\org\allbinary\game\displayable\canvas\MyFormUtil::jclinit();

