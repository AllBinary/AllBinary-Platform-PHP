<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class BasicPopupMenuPaintable extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $basicSetColorUtil = null;
    public $drawStringUtil = null;
    public $label = null;
    public $foregroundBasicColor = null;
    public $myFontProcessor = null;
    public $rectangle = null;
    public $BORDER = 0;
    public $heightOffset = 0;
    public $offset = 0;
    public $animationInterface = null;
    public static $jci_BasicPopupMenuPaintable = false;
    public static $NAME = 'MENU';

    public static function jclinit() {
        if (self::$jci_BasicPopupMenuPaintable) {
            return;
        }
        self::$jci_BasicPopupMenuPaintable = true;
    }

    public function initFields_BasicPopupMenuPaintable() {
        $this->basicSetColorUtil = \org\allbinary\graphics\color\BasicColorSetUtil::getInstance_0();
        $this->drawStringUtil = \org\allbinary\graphics\draw\DrawVerticalStringUtil::getInstance_0();
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        return $this;
    }
    public function jinit_BasicPopupMenuPaintable_3($rectangle, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_Paintable_0();
        $this->initFields_BasicPopupMenuPaintable();
        $this->foregroundBasicColor = $foregroundBasicColor;
        $this->label = self::$NAME;
        $this->rectangle = $rectangle;
        if ((\org\allbinary\J2MEUtil::isJ2ME_0() || \org\allbinary\J2MEUtil::isHTML_0())) {
            $this->animationInterface = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        } else {
            $this->animationInterface = (new \org\allbinary\animation\vector\RectangleFilledAnimation())->jinit_RectangleFilledAnimation_3($this->rectangle->getWidth_0(), $this->rectangle->getHeight_0(), \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->TRANSPARENT_GREY);
        }
        $this->init_1($rectangle);
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $isOpenGL = $features->isDefault_1(\org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0()->OPENGL);
        $this->drawStringUtil->updateMeasurement_2($graphics, $this->label);
        $BORDER = 0;
        if ((\org\allbinary\J2MEUtil::isHTML_0() || $isOpenGL)) {
            $BORDER = \JR::idiv(\org\allbinary\graphics\font\MyFontProcessor::defaultCharWidth_1($font), 2);
        } else if (((\org\allbinary\AndroidUtil::isAndroid_0() || \org\allbinary\J2MEUtil::isJ2SE_0()) || \org\allbinary\game\layer\SWTUtil::$isSWT)) {
            $BORDER = \org\allbinary\graphics\font\MyFontProcessor::defaultCharWidth_1($font);
        } else {
            $BORDER = \JR::i32(\org\allbinary\graphics\font\MyFontProcessor::defaultCharWidth_1($font) * 2);
        }
        $this->BORDER = $BORDER;
        $this->heightOffset = \JR::i32($this->rectangle->getHeight_0() - (\JR::i32($font->getHeight_0() * \JS::length_0(self::$NAME))));
        if (\org\allbinary\graphics\opengles\OpenGLFeatureUtil::getInstance_0()->isAnyThreed_0()) {
            $this->heightOffset = \JR::i32($this->heightOffset - \JR::i32($font->getHeight_0() + 2));
            if (\org\allbinary\AndroidUtil::isAndroid_0()) {
                $this->heightOffset = $font->getHeight_0();
            } else {
                $this->heightOffset = \JR::i32($this->heightOffset - \JR::i32($font->getHeight_0() + 2));
            }
        }
        $this->offset = \JR::i32((\JR::shr($this->heightOffset, 1)) + ((\org\allbinary\graphics\threed\SWTJOGLProcessor::getInstance_0()->isJOGL_0() ? 4 : 0)));
        if ((!\org\allbinary\animation\text\TextAnimation::isFontTextureOffset_0())) {
            $this->BORDER = \JR::shr($this->rectangle->getWidth_0(), 1);
            $this->offset = \JR::shr((\JR::i32($this->rectangle->getHeight_0() - (\JR::i32($font->getHeight_0() * \JS::length_0($this->label))))), 1);
        }
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function init_1($rectangle) {
        $this->rectangle = $rectangle;
        $width = $this->rectangle->getWidth_0();
        $height = $this->rectangle->getHeight_0();
        if ((\org\allbinary\J2MEUtil::isJ2ME_0() || \org\allbinary\J2MEUtil::isHTML_0())) {
        } else {
            $rectangleFilledAnimation = $this->animationInterface;
            $rectangleFilledAnimation->setWidth_1($width);
            $rectangleFilledAnimation->setHeight_1($height);
        }
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $point = $this->rectangle->getPoint_0();
        $x = $point->getX_0();
        $y = $point->getY_0();
        $width = $this->rectangle->getWidth_0();
        $height = $this->rectangle->getHeight_0();
        $this->animationInterface->paintXY_3($graphics, $x, $y);
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->foregroundBasicColor);
        $this->drawStringUtil->paintVerticle_5($graphics, $this->label, \JR::i32($x + $this->BORDER), \JR::i32($y + $this->offset), 0);
        $graphics->drawRect_4($x, $y, $width, $height);
    }
}

\org\allbinary\game\displayable\canvas\BasicPopupMenuPaintable::jclinit();

