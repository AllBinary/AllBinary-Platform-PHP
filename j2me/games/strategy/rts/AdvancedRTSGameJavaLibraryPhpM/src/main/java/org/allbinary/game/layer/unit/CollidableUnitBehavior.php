<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\unit;

class CollidableUnitBehavior extends \org\allbinary\game\layer\CollidableRTSBehavior {
    public $layerPartialCellPositionsUtil = null;
    public $simpleSteeringVisitor = null;
    public static $jci_CollidableUnitBehavior = false;

    public static function jclinit() {
        if (self::$jci_CollidableUnitBehavior) {
            return;
        }
        self::$jci_CollidableUnitBehavior = true;
    }

    public function initFields_CollidableUnitBehavior() {
        $this->layerPartialCellPositionsUtil = \org\allbinary\game\layer\geographic\map\LayerPartialCellPositionsUtil::getInstance_0();
        $this->simpleSteeringVisitor = (new \org\allbinary\game\layer\unit\CollidableUnitBehavior_SimpleSteeringVisitor())->jinit_CollidableUnitBehavior_SimpleSteeringVisitor_0($this);
        return $this;
    }
    public function jinit_CollidableUnitBehavior_1($collidable) {
        $this->jinit_CollidableRTSBehavior_1($collidable);
        $this->initFields_CollidableUnitBehavior();
        return $this;
    }
    public function collideNone_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        $this->chase_2($ownerLayer, $collidableInterfaceCompositeInterface);
        $rtsLayer = $collidableInterfaceCompositeInterface;
        if (($rtsLayer->getType_0() == \org\allbinary\game\layer\unit\UnitLayer::getStaticType_0())) {
            $this->collideUnit_2($ownerLayer, $rtsLayer);
        }
    }
    public function steer_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        $ownerUnitLayer = $ownerLayer;
        $unitLayer = $collidableInterfaceCompositeInterface;
        $angleInfo2 = $unitLayer->getRotationAnimationInterface_0()->getAngleInfoP_0();
        $angleInfo = $ownerUnitLayer->getRotationAnimationInterface_0()->getAngleInfoP_0();
        $angle = \JR::i32($angleInfo->getAngle_0() - $angleInfo2->getAngle_0());
        if ((($angle < 90) || ($angle > 270))) {
            return true;
        } else if ((($angle >= 90) || ($angle <= 270))) {
            $ownerUnitLayer->getGameKeyEventList_0()->add_1(\org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0()->getInstanceForKey_2($ownerUnitLayer, \javax\microedition\lcdui\Canvas::$RIGHT));
            return false;
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Error'));
    }
    public function chase_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        $rtsLayer = $collidableInterfaceCompositeInterface;
        if (($rtsLayer->getType_0() == \org\allbinary\game\layer\unit\UnitLayer::getStaticType_0())) {
            if ((!\JV::contains_1($this->simpleSteeringVisitor->getList_0(), $collidableInterfaceCompositeInterface))) {
                $this->simpleSteeringVisitor->getList_0()->add_1($collidableInterfaceCompositeInterface);
            }
            $ownerUnitLayer = $ownerLayer;
            $list = $ownerUnitLayer->getUnitWaypointBehavior_0()->getSteeringVisitorList_0();
            if ((!$list->contains_1($this->simpleSteeringVisitor))) {
                $list->add_1($this->simpleSteeringVisitor);
            }
        }
    }
    public function collideUnit_2($ownerLayer, $unitLayer) {
        $ownerUnitLayer = $ownerLayer;
        $partialPositionList = \org\allbinary\game\layer\unit\UnitLayer::getPartialpositionlist_0();
        $geographicMapCompositeInterface = $ownerUnitLayer->allBinaryGameLayerManagerP;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $basicGeographicMap = $geographicMapInterface;
        $dropCellPositionHistory = \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0();
        $tiledLayerUtil = \org\allbinary\game\layer\TiledLayerUtil::getInstance_0();
        $tiledLayer = $basicGeographicMap->getAllBinaryTiledLayer_0();
        if ((($ownerLayer->getXP_0() < $unitLayer->getXP_0()) && ($ownerLayer->getX2_0() > $unitLayer->getXP_0()))) {
            $diff = \JR::i32($ownerLayer->getWidth_0() + 1);
            $this->layerPartialCellPositionsUtil->getAllDXY_5($basicGeographicMap, $ownerLayer, \JR::i32(-$diff), 0, $partialPositionList);
            if ((!$dropCellPositionHistory->anyCellPositionWithDrop_1($partialPositionList))) {
                $x = \JR::i32($unitLayer->getXP_0() - $diff);
                $y = $ownerLayer->getYP_0();
                $x = $tiledLayerUtil->keepOnMapX_3($tiledLayer, $x, $ownerLayer->getWidth_0());
                $y = $tiledLayerUtil->keepOnMapY_3($tiledLayer, $y, $ownerLayer->getHeight_0());
                $ownerLayer->setPosition_3($x, $y, $ownerLayer->getZP_0());
            }
            $this->layerPartialCellPositionsUtil->getAllDXY_5($basicGeographicMap, $unitLayer, $diff, 0, $partialPositionList);
            if ((!$dropCellPositionHistory->anyCellPositionWithDrop_1($partialPositionList))) {
                $x = \JR::i32($unitLayer->getXP_0() + $diff);
                $y = $unitLayer->getYP_0();
                $x = $tiledLayerUtil->keepOnMapX_3($tiledLayer, $x, $unitLayer->getWidth_0());
                $y = $tiledLayerUtil->keepOnMapY_3($tiledLayer, $y, $unitLayer->getHeight_0());
                $unitLayer->setPosition_3($x, $y, $unitLayer->getZP_0());
            }
        }
        if ((($ownerLayer->getYP_0() < $unitLayer->getYP_0()) && ($ownerLayer->getY2_0() > $unitLayer->getYP_0()))) {
            $diff = \JR::i32($ownerLayer->getHeight_0() + 1);
            $this->layerPartialCellPositionsUtil->getAllDXY_5($basicGeographicMap, $ownerLayer, 0, \JR::i32(-$diff), $partialPositionList);
            if ((!$dropCellPositionHistory->anyCellPositionWithDrop_1($partialPositionList))) {
                $x = $ownerLayer->getXP_0();
                $y = \JR::i32($unitLayer->getYP_0() - $diff);
                $x = $tiledLayerUtil->keepOnMapX_3($tiledLayer, $x, $ownerLayer->getWidth_0());
                $y = $tiledLayerUtil->keepOnMapY_3($tiledLayer, $y, $ownerLayer->getHeight_0());
                $ownerLayer->setPosition_3($x, $y, $ownerLayer->getZP_0());
            }
            $this->layerPartialCellPositionsUtil->getAllDXY_5($basicGeographicMap, $unitLayer, 0, $diff, $partialPositionList);
            if ((!$dropCellPositionHistory->anyCellPositionWithDrop_1($partialPositionList))) {
                $x = $unitLayer->getXP_0();
                $y = \JR::i32($unitLayer->getYP_0() + $diff);
                $x = $tiledLayerUtil->keepOnMapX_3($tiledLayer, $x, $unitLayer->getWidth_0());
                $y = $tiledLayerUtil->keepOnMapY_3($tiledLayer, $y, $unitLayer->getHeight_0());
                $unitLayer->setPosition_3($x, $y, $unitLayer->getZP_0());
            }
        }
    }
}

class CollidableUnitBehavior_SimpleSteeringVisitor extends \org\allbinary\game\layer\SteeringVisitor {
    public $jouter = null;
    public static $jci_CollidableUnitBehavior_SimpleSteeringVisitor = false;

    public static function jclinit() {
        if (self::$jci_CollidableUnitBehavior_SimpleSteeringVisitor) {
            return;
        }
        self::$jci_CollidableUnitBehavior_SimpleSteeringVisitor = true;
    }

    public function initFields_CollidableUnitBehavior_SimpleSteeringVisitor() {
        return $this;
    }

    public function jinit_CollidableUnitBehavior_SimpleSteeringVisitor_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_SteeringVisitor_0();
        $this->initFields_CollidableUnitBehavior_SimpleSteeringVisitor();
        return $this;
    }
        public function visit_1($anyType) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            try {
                $ownerLayer = $anyType;
                if (($this->getList_0()->size_0() > 0)) {
                    $allbinaryLayer = $this->getList_0()->get_1(0);
                    $clear = $this->jouter->steer_2($ownerLayer, $allbinaryLayer);
                    if ($clear) {
                        $this->getList_0()->clear_0();
                        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
                    }
                    return \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE;
                }
                return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
            } catch (\Throwable $jxN87224) {
                $jcN87224 = \JR::caught($jxN87224);
                if (($jcN87224 instanceof \java\lang\Exception)) {
                    $e = $jcN87224;
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, $this, 'visit', $e);
                return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
                } else {
                    throw $jxN87224;
                }
            }
        }
}

\org\allbinary\game\layer\unit\CollidableUnitBehavior::jclinit();
\org\allbinary\game\layer\unit\CollidableUnitBehavior_SimpleSteeringVisitor::jclinit();

