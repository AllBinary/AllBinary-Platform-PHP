<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\text;

class CustomTextAnimationFactory extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterfaceFactoryInterface {
    public $logUtil = null;
    public $animationBehaviorFactory = null;
    public $basicColor = null;
    public $text = null;
    public $initScaleHeight = 0;
    public $dx = 0;
    public $dy = 0;
    public $font = null;
    public $scaleProperties = null;
    public static $jci_CustomTextAnimationFactory = false;

    public static function jclinit() {
        if (self::$jci_CustomTextAnimationFactory) {
            return;
        }
        self::$jci_CustomTextAnimationFactory = true;
    }

    public function initFields_CustomTextAnimationFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK;
        $this->dx = 0;
        $this->dy = 0;
        return $this;
    }
    public static function createDXY_5($text, $fontSize, $dx, $dy, $animationBehaviorFactory) {
        $customTextAnimationFactory = (new \org\allbinary\animation\text\CustomTextAnimationFactory())->jinit_CustomTextAnimationFactory_3($text, $fontSize, $animationBehaviorFactory);
        $customTextAnimationFactory->dx = $dx;
        $customTextAnimationFactory->dy = $dy;
        return $customTextAnimationFactory;
    }
    public function jinit_CustomTextAnimationFactory_3($text, $fontSize, $animationBehaviorFactory) {
        $this->jinit_Object_0();
        $this->initFields_CustomTextAnimationFactory();
        $this->scaleProperties = (new \org\allbinary\media\ScaleProperties())->jinit_ScaleProperties_0();
        $this->text = $text;
        $this->scaleProperties->scaleHeight = \JR::i32($fontSize - (\JR::idiv($fontSize, 4)));
        $this->initScaleHeight = $this->scaleProperties->scaleHeight;
        $this->animationBehaviorFactory = $animationBehaviorFactory;
        $this->font = \javax\microedition\lcdui\Font::getFont_3(\javax\microedition\lcdui\Font::$FACE_SYSTEM, \javax\microedition\lcdui\Font::$STYLE_PLAIN, $this->initScaleHeight);
        return $this;
    }
    public function getInstance_1($instanceId) {
        $customTextAnimation = null;
        if ((($this->dx != 0) || ($this->dy != 0))) {
            $customTextAnimation = (new \org\allbinary\animation\text\AdjustCustomTextAnimation())->jinit_AdjustCustomTextAnimation_5($this->text, $this->scaleProperties->scaleHeight, $this->dx, $this->dy, $this->animationBehaviorFactory->getOrCreateInstance_0());
        } else {
            $customTextAnimation = (new \org\allbinary\animation\text\CustomTextAnimation())->jinit_CustomTextAnimation_3($this->text, $this->scaleProperties->scaleHeight, $this->animationBehaviorFactory->getOrCreateInstance_0());
        }
        $customTextAnimation->setBasicColorP_1($this->basicColor);
        return $customTextAnimation;
    }
    public function setInitialScale_1($scaleProperties) {
    }
    public function getWidth_0() {
        return $this->font->stringWidth_1($this->text);
    }
    public function getHeight_0() {
        return $this->font->getHeight_0();
    }
}

\org\allbinary\animation\text\CustomTextAnimationFactory::jclinit();

