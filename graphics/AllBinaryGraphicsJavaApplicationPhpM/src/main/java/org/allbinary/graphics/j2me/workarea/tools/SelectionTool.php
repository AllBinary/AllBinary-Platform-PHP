<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class SelectionTool extends \java\lang\Object_ implements \org\allbinary\graphics\j2me\workarea\tools\GraphicItemInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $canvasJPanel = null;
    public $active = false;
    public $controlIdDown = false;
    public $rectColor = null;
    public $startPoint = null;
    public $endPoint = null;
    public static $jci_SelectionTool = false;
    public static $NAME = 'Selection Tool';

    public static function jclinit() {
        if (self::$jci_SelectionTool) {
            return;
        }
        self::$jci_SelectionTool = true;
    }

    public function initFields_SelectionTool() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->active = true;
        $this->rectColor = (new \org\allbinary\graphics\j2me\workarea\tools\Color())->jinit_Color_1(\JV::intValue_0(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->RED));
        $this->startPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
        $this->endPoint = $this->startPoint;
        return $this;
    }
    public function jinit_SelectionTool_1($canvasJPanel) {
        $this->jinit_Object_0();
        $this->initFields_SelectionTool();
        $this->canvasJPanel = $canvasJPanel;
        return $this;
    }
    public function setColor_1($color) {
    }
    public function getTreeNode_0() {
        return null;
    }
    public function getPointsInterface_0() {
        return null;
    }
    public function setPointsInterface_1($points) {
    }
    public function isValid_0() {
        return true;
    }
    public function isActive_0() {
        return $this->active;
    }
    public function deactivate_0() {
    }
    public function activate_0() {
    }
    public function setFulcrumPoint_1($point) {
    }
    public function translate_2($x, $y) {
    }
    public function setRotate_1($theta) {
    }
    public function addRotate_1($theta) {
    }
    public function setAngle_1($angle) {
    }
    public function addAngle_1($angle) {
    }
    public function getAngle_0() {
        return 0.0;
    }
    public function makeSelection_0() {
        $xRect = $this->getXRect_0();
        $xRect2 = \JR::arith('PLUS', \java\lang\Math::abs_1(\JR::i32($this->endPoint->getX_0() - $this->startPoint->getX_0())), $xRect);
        $yRect = $this->getYRect_0();
        $yRect2 = \JR::arith('PLUS', \java\lang\Math::abs_1(\JR::i32($this->endPoint->getY_0() - $this->startPoint->getY_0())), $yRect);
        $hashMap = $this->canvasJPanel->getGraphicItemHashMap_0();
        $graphicItemArray = $hashMap->keySet_0()->toArray_0();
        $size = \count($graphicItemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $hashMap->get_1($graphicItemArray[$index]);
            if ((\JR::same($item->getName_0(), \org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItem::getStaticName_0()))) {
                if (\org\allbinary\math\RectangleCollisionPointUtil::allPointsInsideCell_7($xRect, $yRect, $xRect2, $yRect2, $item->getPointsInterface_0()->getPoints_0(), $this->canvasJPanel->getXPixelsPerWorkAreaPixel_0(), $this->canvasJPanel->getYPixelsPerWorkAreaPixel_0())) {
                    $item->setColor_1(\org\allbinary\graphics\j2me\workarea\tools\Color::$YELLOW);
                    $item->activate_0();
                } else if ((!$this->controlIdDown)) {
                    $item->setColor_1(\org\allbinary\graphics\j2me\workarea\tools\Color::$WHITE);
                    $item->deactivate_0();
                }
            }
        }
    }
    public function getXRect_0() {
        $xDiff = \JR::i32($this->endPoint->getX_0() - $this->startPoint->getX_0());
        $xRect = $this->startPoint->getX_0();
        if (($xDiff < 0)) {
            $xRect = $this->endPoint->getX_0();
        }
        return $xRect;
    }
    public function getYRect_0() {
        $yDiff = \JR::i32($this->endPoint->getY_0() - $this->startPoint->getY_0());
        $yRect = $this->startPoint->getY_0();
        if (($yDiff < 0)) {
            $yRect = $this->endPoint->getY_0();
        }
        return $yRect;
    }
    public function paint_5($g, $canvasAngle, $dimension, $x, $y) {
        $g->setColor_1($this->rectColor);
        $xRect = $this->getXRect_0();
        $width = \java\lang\Math::abs_1(\JR::i32($this->endPoint->getX_0() - $this->startPoint->getX_0()));
        $yRect = $this->getYRect_0();
        $height = \java\lang\Math::abs_1(\JR::i32($this->endPoint->getY_0() - $this->startPoint->getY_0()));
        $g->drawRect_4($xRect, $yRect, $width, $height);
    }
    public function toDom_1($canvasDom) {
        return null;
    }
    public function removePoint_0() {
        return null;
    }
    public function addPoint_1($point) {
    }
    public function getName_0() {
        return self::$NAME;
    }
    public static function getStaticName_0() {
        return self::$NAME;
    }
    public function mouseClicked_3($mouseEvent, $xPixelsPerCell, $yPixelsPerCell) {
    }
    public function mouseMoved_3($mouseEvent, $xPixelsPerCell, $yPixelsPerCell) {
    }
    public function mouseEntered_1($mouseEvent) {
    }
    public function mouseExited_1($mouseEvent) {
    }
    public function mousePressed_3($mouseEvent, $xPixelsPerCell, $yPixelsPerCell) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, \org\allbinary\graphics\j2me\workarea\tools\MouseStrings::getInstance_0()->MOUSE_PRESSED);
        $this->startPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($mouseEvent->getX_0(), $mouseEvent->getY_0());
        $this->endPoint = $this->startPoint;
    }
    public function mouseReleased_3($mouseEvent, $xPixelsPerCell, $yPixelsPerCell) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, \org\allbinary\graphics\j2me\workarea\tools\MouseStrings::getInstance_0()->MOUSE_RELEASED);
        $this->endPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($mouseEvent->getX_0(), $mouseEvent->getY_0());
        $this->active = false;
        $this->makeSelection_0();
    }
    public function mouseDragged_3($mouseEvent, $xPixelsPerCell, $yPixelsPerCell) {
        $this->endPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($mouseEvent->getX_0(), $mouseEvent->getY_0());
    }
    public function keyPressed_1($keyEvent) {
        if ((\JR::same($keyEvent->getKeyCode_0(), $keyEvent->VK_CONTROL))) {
            $this->controlIdDown = true;
        }
    }
    public function keyReleased_1($keyEvent) {
        if ((\JR::same($keyEvent->getKeyCode_0(), $keyEvent->VK_CONTROL))) {
            $this->controlIdDown = false;
        }
    }
    public function keyTyped_1($keyEvent) {
    }
    public function duplicate_0() {
        return null;
    }
}

\org\allbinary\graphics\j2me\workarea\tools\SelectionTool::jclinit();

