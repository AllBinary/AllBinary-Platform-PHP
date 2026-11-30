<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class PointsDomUtil extends \java\lang\Object_ {
    public $LINES = null;
    public $POINTONE = null;
    public $POINTTWO = null;
    public $ROTATEDPOINTONE = null;
    public $ROTATEDPOINTTWO = null;
    public $LINE = null;
    public static $jci_PointsDomUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PointsDomUtil) {
            return;
        }
        self::$jci_PointsDomUtil = true;
        self::$instance = (new \org\allbinary\graphics\j2me\workarea\tools\PointsDomUtil())->jinit_PointsDomUtil_0();
    }

    public function initFields_PointsDomUtil() {
        $this->LINES = 'lines';
        $this->POINTONE = 'pointOne';
        $this->POINTTWO = 'pointTwo';
        $this->ROTATEDPOINTONE = 'rotatedPointOne';
        $this->ROTATEDPOINTTWO = 'rotatedPointTwo';
        $this->LINE = 'line';
        return $this;
    }

    public function jinit_PointsDomUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PointsDomUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function toDom_2($canvasDom, $pointVector) {
        $tempPointVector = \org\allbinary\graphics\j2me\workarea\tools\PointsUtil::getInstance_0()->doTransforms_3($pointVector, \JR::box('Double', $canvasDom->getAngle_0()), \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($canvasDom->getDimension_0()->getWidth_0(), $canvasDom->getDimension_0()->getHeight_0()));
        $document = \org\allbinary\graphics\j2me\workarea\WorkAreaJPanel::getDocument_0();
        $linesNode = $document->createElement_1($this->LINES);
        $size2 = $tempPointVector->size_0();
        $size = $pointVector->size_0();
        $firstPoint = null;
        $rotatedFirstPoint = null;
        $index = 0;
        if ((($index < $size) && ($index < $size2))) {
            $rotatedFirstPoint = $tempPointVector->get_1($index);
            $firstPoint = $pointVector->get_1($index);
            $index = \JR::i32($index + 1);
        }
        while ((($index < $size) && ($index < $size2))) {
            $lineNode = $document->createElement_1($this->LINE);
            $rotatedSecondPoint = $tempPointVector->get_1($index);
            $secondPoint = $pointVector->get_1($index);
            $pointOneNode = $this->getPointNode_2($firstPoint, $this->POINTONE);
            $pointTwoNode = $this->getPointNode_2($secondPoint, $this->POINTTWO);
            $rotatedPointOneNode = $this->getPointNode_2($rotatedFirstPoint, $this->ROTATEDPOINTONE);
            $rotatedPointTwoNode = $this->getPointNode_2($rotatedSecondPoint, $this->ROTATEDPOINTTWO);
            $lineNode->appendChild_1($pointOneNode);
            $lineNode->appendChild_1($pointTwoNode);
            $lineNode->appendChild_1($rotatedPointOneNode);
            $lineNode->appendChild_1($rotatedPointTwoNode);
            $firstPoint = $secondPoint;
            $rotatedFirstPoint = $rotatedSecondPoint;
            $linesNode->appendChild_1($lineNode);
            $index = \JR::i32($index + 1);
        }
        return $linesNode;
    }
    public function getPointNode_2($point, $pointName) {
        $document = \org\allbinary\graphics\j2me\workarea\WorkAreaJPanel::getDocument_0();
        $pointNode = $document->createElement_1($pointName);
        $xNode = $document->createElement_1(\org\allbinary\math\PositionStrings::getInstance_0()->X);
        $xTextNode = $document->createTextNode_1(\java\lang\Integer::toString_1($point->getX_0()));
        $xNode->appendChild_1($xTextNode);
        $yNode = $document->createElement_1(\org\allbinary\math\PositionStrings::getInstance_0()->Y);
        $yTextNode = $document->createTextNode_1(\java\lang\Integer::toString_1($point->getY_0()));
        $yNode->appendChild_1($yTextNode);
        $pointNode->appendChild_1($xNode);
        $pointNode->appendChild_1($yNode);
        return $pointNode;
    }
}

\org\allbinary\graphics\j2me\workarea\tools\PointsDomUtil::jclinit();

