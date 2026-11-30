<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\text;

class CustomTextBoxIndexedAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $logUtil = null;
    public $scaleProperties = null;
    public $maxLength = 0;
    public static $jci_CustomTextBoxIndexedAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_CustomTextBoxIndexedAnimationFactory) {
            return;
        }
        self::$jci_CustomTextBoxIndexedAnimationFactory = true;
    }

    public function initFields_CustomTextBoxIndexedAnimationFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CustomTextBoxIndexedAnimationFactory_2($fontSize, $maxLength) {
        $this->jinit_Object_0();
        $this->initFields_CustomTextBoxIndexedAnimationFactory();
        $this->scaleProperties = (new \org\allbinary\media\ScaleProperties())->jinit_ScaleProperties_0();
        $this->scaleProperties->scaleHeight = $fontSize;
        $this->maxLength = $maxLength;
        return $this;
    }
    public function getInstance_1($instanceId) {
        $abToGBUtil = \org\allbinary\game\canvas\ABToGBUtil::getInstance_0();
        $abCanvas = $abToGBUtil->abCanvas;
        $font = \javax\microedition\lcdui\Font::getFont_3(\javax\microedition\lcdui\Font::$FACE_SYSTEM, \javax\microedition\lcdui\Font::$STYLE_PLAIN, $this->scaleProperties->scaleHeight);
        $customTextBox = (new \org\allbinary\animation\text\CustomTextBox2())->jinit_CustomTextBox2_8($abCanvas->getCustomCommandListener_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, $this->maxLength, \javax\microedition\lcdui\TextField::$ANY, $font, $abCanvas->getLayerManager_0()->getBackgroundBasicColor_0(), $abCanvas->getLayerManager_0()->getForegroundBasicColor_0());
        return (new \org\allbinary\animation\text\CustomTextBoxIndexedAnimation())->jinit_CustomTextBoxIndexedAnimation_1($customTextBox);
    }
    public function setInitialScale_1($scaleProperties) {
        $fontSize = $this->scaleProperties->scaleHeight;
        $this->scaleProperties = $scaleProperties;
        if (($this->scaleProperties->scaleHeight < 6)) {
            $this->scaleProperties->scaleHeight = $fontSize;
        }
    }
}

\org\allbinary\animation\text\CustomTextBoxIndexedAnimationFactory::jclinit();

