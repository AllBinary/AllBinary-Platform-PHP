<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButton extends \org\allbinary\graphics\paint\Paintable {
    public $logUtil = null;
    public $commonStrings = null;
    public $touchButtonInput = null;
    public $animationInterface = null;
    public $hintAnimationInterface = null;
    public $rawRectangle = null;
    public $xBorder = 0;
    public $yBorder = 0;
    public $rectangleP = null;
    public $cellPositionP = null;
    public $animationX = 0;
    public $animationY = 0;
    public $hintAnimationY = 0;
    public static $jci_TouchButton = false;

    public static function jclinit() {
        if (self::$jci_TouchButton) {
            return;
        }
        self::$jci_TouchButton = true;
    }

    public function initFields_TouchButton() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->rectangleP = \org\allbinary\graphics\RectangleFactory::$SINGLETON;
        return $this;
    }
    public static function createButton_6($touchButtonInput, $touchButtonResource, $rawRectangle, $cellPosition, $xBorder, $yBorder) {
        return (new \org\allbinary\input\motion\button\TouchButton())->jinit_TouchButton_7($touchButtonInput, \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->get_1($touchButtonResource->RESOURCE)->getInstance_1(0), \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->get_1($touchButtonResource->HINT)->getInstance_1(0), $rawRectangle, $cellPosition, $xBorder, $yBorder);
    }
    public function jinit_TouchButton_7($touchButtonInput, $animationInterface, $hintAnimationInterface, $rawRectangle, $cellPosition, $xBorder, $yBorder) {
        $this->jinit_Paintable_0();
        $this->initFields_TouchButton();
        $this->touchButtonInput = $touchButtonInput;
        $this->animationInterface = $animationInterface;
        $this->hintAnimationInterface = $hintAnimationInterface;
        $this->rawRectangle = $rawRectangle;
        $this->cellPositionP = $cellPosition;
        $this->xBorder = $xBorder;
        $this->yBorder = $yBorder;
        $this->updateRectangle_0();
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Created: ')->append_1($this->toString_0())->toString_0(), $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function paintHint_1($graphics) {
        $this->hintAnimationInterface->paintXY_3($graphics, $this->animationX, $this->hintAnimationY);
    }
    public function paint_1($graphics) {
        $this->animationInterface->paintXY_3($graphics, $this->animationX, $this->animationY);
    }
    public function updateRectangle_0() {
        try {
            $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
            $x = \JR::i32($this->rawRectangle->getWidth_0() * $this->cellPositionP->getColumn_0());
            $y = \JR::i32($this->rawRectangle->getHeight_0() * $this->cellPositionP->getRow_0());
            $this->rectangleP = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3($pointFactory->createXY_2(\JR::i32($x + $this->xBorder), \JR::i32($y + $this->yBorder)), $this->rawRectangle->getWidth_0(), $this->rawRectangle->getHeight_0());
            $point = $this->rectangleP->getPoint_0();
            $this->animationX = $point->getX_0();
            $this->animationY = $point->getY_0();
            $this->hintAnimationY = \JR::i32($this->animationY - 32);
        } catch (\Throwable $jxN71522) {
            $jcN71522 = \JR::caught($jxN71522);
            if (($jcN71522 instanceof \java\lang\Exception)) {
                $e = $jcN71522;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'updateRectangle', $e);
            } else {
                throw $jxN71522;
            }
        }
    }
    public function getCellPosition_0() {
        return $this->cellPositionP;
    }
    public function getRectangle_0() {
        return $this->rectangleP;
    }
    public function getTouchButtonInput_0() {
        return $this->touchButtonInput;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $stringBuffer->append_1('TouchButton: ');
        $stringBuffer->append_1($stringUtil->toString_1($this->getRectangle_0()));
        $stringBuffer->append_1(' CellPosition: ');
        $stringBuffer->append_1($stringUtil->toString_1($this->cellPositionP));
        $stringBuffer->append_1(' xBorder: ');
        $stringBuffer->appendint_1($this->xBorder);
        $stringBuffer->append_1(' yBorder: ');
        $stringBuffer->appendint_1($this->yBorder);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\input\motion\button\TouchButton::jclinit();

