<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\canvas;

class CanvasDom extends \java\lang\Object_ {
    public $graphicsStrings = null;
    public $graphicItemHashMap = null;
    public $angle = 0.0;
    public $dimension = null;
    public $grid = null;
    public static $jci_CanvasDom = false;
    public static $FRAME = 'frame';
    public static $ROTATE = 'rotate';
    public static $SIZE = 'size';
    public static $X = 'X';
    public static $Y = 'Y';
    public static $ZOOM = 'zoom';
    public static $GRID = 'grid';
    public static $ENABLED = 'enabled';
    public static $POSSIBLE = 'possible';
    public static $GRAPHICITEMS = 'graphicItems';
    public static $REAL_SIZE = 'realSize';

    public static function jclinit() {
        if (self::$jci_CanvasDom) {
            return;
        }
        self::$jci_CanvasDom = true;
    }

    public function initFields_CanvasDom() {
        $this->graphicsStrings = \org\allbinary\graphics\GraphicsStrings::getInstance_0();
        return $this;
    }
    public function jinit_CanvasDom_1_Node($canvasNode) {
        $this->jinit_Object_0();
        $this->initFields_CanvasDom();
        $this->grid = (new \org\allbinary\graphics\j2me\workarea\canvas\Grid())->jinit_Grid_0();
        $this->grid->grid = \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2(0, 0);
        $this->dimension = (new \org\allbinary\graphics\j2me\workarea\canvas\IntegerDimension())->jinit_IntegerDimension_2(0, 0);
        $name = $canvasNode->getNodeName_0();
        if ((\JS::compareTo_1($name, self::$FRAME) == 0)) {
            $this->graphicItemHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $angleNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$ROTATE, $canvasNode->getChildNodes_0());
            $angleTextNode = $angleNode->getFirstChild_0();
            $angle = \JN::doubleValue_0(\JR::box('Double', $angleTextNode->getNodeValue_0()));
            $this->setAngle_1($angle);
            $sizeNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$SIZE, $canvasNode->getChildNodes_0());
            $xNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$X, $sizeNode->getChildNodes_0());
            $xTextNode = $xNode->getFirstChild_0();
            $x = \JN::intValue_0(\JR::box('Integer', $xTextNode->getNodeValue_0()));
            $yNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$Y, $sizeNode->getChildNodes_0());
            $yTextNode = $yNode->getFirstChild_0();
            $y = \JN::intValue_0(\JR::box('Integer', $yTextNode->getNodeValue_0()));
            $this->setWorkArea_2($x, $y);
            $zoomNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$ZOOM, $canvasNode->getChildNodes_0());
            $zoomTextNode = $zoomNode->getFirstChild_0();
            $this->grid->setZoom_1(\JN::intValue_0(\JR::box('Integer', $zoomTextNode->getNodeValue_0())));
            $gridNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$GRID, $canvasNode->getChildNodes_0());
            $gridSizeNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$SIZE, $gridNode->getChildNodes_0());
            $gridXNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$X, $gridSizeNode->getChildNodes_0());
            $gridXTextNode = $gridXNode->getFirstChild_0();
            $gridX = \JN::intValue_0(\JR::box('Integer', $gridXTextNode->getNodeValue_0()));
            $gridYNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$Y, $gridSizeNode->getChildNodes_0());
            $gridYTextNode = $gridYNode->getFirstChild_0();
            $gridY = \JN::intValue_0(\JR::box('Integer', $gridYTextNode->getNodeValue_0()));
            $this->setGrid_2($gridX, $gridY);
            $enableNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$ENABLED, $gridNode->getChildNodes_0());
            $enableTextNode = $enableNode->getFirstChild_0();
            $this->grid->showGrid_1(\JN::booleanValue_0(\JR::box('Boolean', $enableTextNode->getNodeValue_0())));
            $possibleNode = \org\allbinary\dom\DomHelper::getInstance_0()->searchNodeList_2(self::$POSSIBLE, $gridNode->getChildNodes_0());
            $possibleTextNode = $possibleNode->getFirstChild_0();
            $this->grid->isGridPossible = \JN::booleanValue_0(\JR::box('Boolean', $possibleTextNode->getNodeValue_0()));
            $graphicItemNodeList = \org\allbinary\dom\DomHelper::getInstance_0()->getChildrenWithoutTextNodes_2(self::$GRAPHICITEMS, $canvasNode->getChildNodes_0());
            if (($graphicItemNodeList !== null)) {
                $this->graphicItemHashMap = \org\allbinary\graphics\j2me\workarea\tools\GraphicItemFactory::getInstance_0()->getInstance_1($graphicItemNodeList);
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Frame Element Not Found but Found: ' . \JR::s($name))));
        }
        return $this;
    }
    public function jinit_CanvasDom_1_CanvasJPanel($canvasJPanel) {
        $this->jinit_Object_0();
        $this->initFields_CanvasDom();
        $this->angle = $canvasJPanel->getAngle_0();
        $this->graphicItemHashMap = $canvasJPanel->getGraphicItemHashMap_0();
        $this->dimension = $canvasJPanel->getCanvasDimension_0();
        $this->grid = (new \org\allbinary\graphics\j2me\workarea\canvas\Grid())->jinit_Grid_1($canvasJPanel->getGrid_0());
        $this->angle = $canvasJPanel->getAngle_0();
        return $this;
    }
    public function getAngle_0() {
        return $this->angle;
    }
    public function getGraphicItemHashMap_0() {
        return $this->graphicItemHashMap;
    }
    public function setAngle_1($angle) {
        $this->angle = $angle;
    }
    public function setWorkArea_2($x, $y) {
        $this->setDimension_1((new \org\allbinary\graphics\j2me\workarea\canvas\IntegerDimension())->jinit_IntegerDimension_2($x, $y));
    }
    public function setGrid_2($gridX, $gridY) {
        $this->grid->grid = \org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($gridX, $gridY);
    }
    public function getPointNode_2($point, $pointName) {
        $document = \org\allbinary\graphics\j2me\workarea\WorkAreaJPanel::getDocument_0();
        $pointNode = $document->createElement_1($pointName);
        $xNode = $document->createElement_1(self::$X);
        $xTextNode = $document->createTextNode_1(\java\lang\Integer::toString_1($point->getX_0()));
        $xNode->appendChild_1($xTextNode);
        $yNode = $document->createElement_1(self::$Y);
        $yTextNode = $document->createTextNode_1(\java\lang\Integer::toString_1($point->getY_0()));
        $yNode->appendChild_1($yTextNode);
        $pointNode->appendChild_1($xNode);
        $pointNode->appendChild_1($yNode);
        return $pointNode;
    }
    public function toDom_0() {
        $document = \org\allbinary\graphics\j2me\workarea\WorkAreaJPanel::getDocument_0();
        $frameNode = $document->createElement_1(self::$FRAME);
        $angleNode = $document->createElement_1(self::$ROTATE);
        $angleTextNode = $document->createTextNode_1(\JN::toString_0(\JR::box('Double', $this->getAngle_0())));
        $angleNode->appendChild_1($angleTextNode);
        $sizeNode = $this->getPointNode_2(\org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2($this->getDimension_0()->getWidth_0(), $this->getDimension_0()->getHeight_0()), self::$SIZE);
        $zoomNode = $document->createElement_1(self::$ZOOM);
        $zoomTextNode = $document->createTextNode_1(\JN::toString_0(\JR::box('Integer', $this->getGrid_0()->getZoom_0())));
        $zoomNode->appendChild_1($zoomTextNode);
        $gridNode = $document->createElement_1(self::$GRID);
        $gridSizeNode = $this->getPointNode_2($this->getGrid_0()->grid, self::$SIZE);
        $gridNode->appendChild_1($gridSizeNode);
        $enableNode = $document->createElement_1(self::$ENABLED);
        $enableTextNode = $document->createTextNode_1(\JN::toString_0(\JR::box('Boolean', $this->getGrid_0()->isGridOn_0())));
        $enableNode->appendChild_1($enableTextNode);
        $gridNode->appendChild_1($enableNode);
        $possibleNode = $document->createElement_1(self::$POSSIBLE);
        $possibleTextNode = $document->createTextNode_1(\JN::toString_0(\JR::box('Boolean', $this->getGrid_0()->isGridPossible_0())));
        $possibleNode->appendChild_1($possibleTextNode);
        $gridNode->appendChild_1($possibleNode);
        $realSizeNode = $document->createElement_1(self::$REAL_SIZE);
        $vectorCenterGenerator = (new \org\allbinary\animation\vector\VectorCenterGenerator())->jinit_VectorCenterGenerator_0();
        $vectorCenterGenerator->calculate_1($this->getGraphicItemHashMap_0());
        $widthNode = $document->createElement_1($this->graphicsStrings->WIDTH);
        $widthTextNode = $document->createTextNode_1(\java\lang\Integer::toString_1($vectorCenterGenerator->getWidth_0()));
        $widthNode->appendChild_1($widthTextNode);
        $realSizeNode->appendChild_1($widthNode);
        $heightNode = $document->createElement_1($this->graphicsStrings->HEIGHT);
        $heightTextNode = $document->createTextNode_1(\java\lang\Integer::toString_1($vectorCenterGenerator->getHeight_0()));
        $heightNode->appendChild_1($heightTextNode);
        $realSizeNode->appendChild_1($heightNode);
        $frameNode->appendChild_1($angleNode);
        $frameNode->appendChild_1($sizeNode);
        $frameNode->appendChild_1($zoomNode);
        $frameNode->appendChild_1($gridNode);
        $frameNode->appendChild_1($realSizeNode);
        $graphicItemNode = $document->createElement_1(self::$GRAPHICITEMS);
        $graphicItemArray = $this->getGraphicItemHashMap_0()->keySet_0()->toArray_0();
        $size = \count($graphicItemArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $item = $this->graphicItemHashMap->get_1($graphicItemArray[$index]);
            if ((\JR::same($item->getName_0(), \org\allbinary\graphics\j2me\workarea\tools\LinesGraphicItem::getStaticName_0()))) {
                if ($item->isValid_0()) {
                    $graphicItemNode->appendChild_1($item->toDom_1($this));
                }
            }
        }
        $frameNode->appendChild_1($graphicItemNode);
        return $frameNode;
    }
    public function getDimension_0() {
        return $this->dimension;
    }
    public function setDimension_1($dimension) {
        $this->dimension = $dimension;
    }
    public function getGrid_0() {
        return $this->grid;
    }
    public function jinit_CanvasDom_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_CanvasDom_1_Node($a1);
        }
        if (\JR::isA($a1, 'CanvasJPanel')) {
            return $this->jinit_CanvasDom_1_CanvasJPanel($a1);
        }
        return $this->jinit_CanvasDom_1_Node($a1);
    }
}

\org\allbinary\graphics\j2me\workarea\canvas\CanvasDom::jclinit();

