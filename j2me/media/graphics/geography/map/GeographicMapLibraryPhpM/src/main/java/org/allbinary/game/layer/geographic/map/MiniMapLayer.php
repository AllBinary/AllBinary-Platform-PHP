<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geographic\map;

class MiniMapLayer extends \org\allbinary\layer\AllBinaryLayer implements \org\allbinary\media\graphics\geography\map\event\GeographicMapCellPositionEventListenerInterface {
    public $allBinaryTiledLayer = null;
    public $geographicMapCellPositionFactory = null;
    public $list = null;
    public $basicColorList = null;
    public $positionList = null;
    public $animationInterface = null;
    public static $jci_MiniMapLayer = false;

    public static function jclinit() {
        if (self::$jci_MiniMapLayer) {
            return;
        }
        self::$jci_MiniMapLayer = true;
    }

    public function initFields_MiniMapLayer() {
        return $this;
    }
    public function jinit_MiniMapLayer_2($geographicMapInterface, $viewPosition) {
        $this->jinit_AllBinaryLayer_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2(0, $viewPosition->getY_0()), $geographicMapInterface->getAllBinaryTiledLayer_0()->getWidth_0(), $geographicMapInterface->getAllBinaryTiledLayer_0()->getHeight_0()), $viewPosition);
        $this->initFields_MiniMapLayer();
        $this->allBinaryTiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $this->geographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
        $this->animationInterface = (new \org\allbinary\animation\vector\CircleFilledAnimation())->jinit_CircleFilledAnimation_3($this->allBinaryTiledLayer->getCellWidth_0(), $this->allBinaryTiledLayer->getCellHeight_0(), \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->basicColorList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->positionList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        \org\allbinary\media\graphics\geography\map\event\GeographicMapCellPositionEventHandler::getInstance_0()->addListener_1($this);
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->allBinaryTiledLayer->setPosition_3($this->x, $this->y, $this->z);
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onRemoveGeographicMapCellPositionEvent_1($geographicMapCellPositionEvent) {
        $colorCompositeInterface = $geographicMapCellPositionEvent->getSource_0();
        $index = $this->list->indexOf_1($colorCompositeInterface);
        if (($index >= 0)) {
            $this->list->removeAt_1($index);
            $this->basicColorList->removeAt_1($index);
            $this->positionList->removeAt_1($index);
        }
    }
    public function onGeographicMapCellPositionEvent_1($geographicMapCellPositionEvent) {
        $colorCompositeInterface = $geographicMapCellPositionEvent->getSource_0();
        $layerIndex = -1;
        $size = $this->list->size_0();
        $nextColorCompositeInterface = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextColorCompositeInterface = $this->list->get_1($index);
            if (($nextColorCompositeInterface === $colorCompositeInterface)) {
                $layerIndex = $index;
                break;
            }
        }
        $geographicMapCellPosition = $this->geographicMapCellPositionFactory->getInstance_1($geographicMapCellPositionEvent->getGeographicMapCellPosition_0());
        $point = $geographicMapCellPosition->getPoint_0();
        if (($layerIndex == -1)) {
            $this->list->add_1($colorCompositeInterface);
            $basicColor = $colorCompositeInterface->getBasicColorP_0();
            $this->basicColorList->add_1($basicColor);
            $this->positionList->add_1($point);
            $layerIndex = \JR::i32($this->basicColorList->size_0() - 1);
        } else {
            $this->positionList->set_2($layerIndex, $point);
        }
    }
    public function paintDots_1($graphics) {
        $localPositionList = $this->positionList;
        $localBasicColorList = $this->basicColorList;
        $length = $localPositionList->size_0();
        $point = null;
        $basicColor = null;
        $index = $length;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $point = $localPositionList->get_1($index);
            $basicColor = $localBasicColorList->get_1($index);
            $graphics->setColor_1($basicColor->intValue_0());
            $this->animationInterface->setBasicColorP_1($basicColor);
            $this->animationInterface->paintXY_3($graphics, \JR::arith('PLUS', $point->getX_0(), $this->x), \JR::arith('PLUS', $point->getY_0(), $this->y));
        }
    }
    public function paint_1($graphics) {
        $this->allBinaryTiledLayer->paint_1($graphics);
        $this->paintDots_1($graphics);
    }
}

\org\allbinary\game\layer\geographic\map\MiniMapLayer::jclinit();

