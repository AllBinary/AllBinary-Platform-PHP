<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class CollidableCompositeLayer extends \org\allbinary\game\layer\AllBinaryGameLayer implements \org\allbinary\game\collision\CollidableInterfaceCompositeInterface {
    public $collidableInferface = null;
    public static $jci_CollidableCompositeLayer = false;
    public static $NULL_COLLIDABLE_COMPOSITE_LAYER = null;

    public static function jclinit() {
        if (self::$jci_CollidableCompositeLayer) {
            return;
        }
        self::$jci_CollidableCompositeLayer = true;
        self::$NULL_COLLIDABLE_COMPOSITE_LAYER = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_CollidableCompositeLayer() {
        $this->collidableInferface = \org\allbinary\game\collision\CollidableNeverCollideBehaviorFactory::getInstance_0()->createBehavior_0();
        return $this;
    }
    public static function getNullInstance_0() {
        if ((\JR::same(self::$NULL_COLLIDABLE_COMPOSITE_LAYER, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_COLLIDABLE_COMPOSITE_LAYER = (new \org\allbinary\game\layer\CollidableCompositeLayer())->jinit_CollidableCompositeLayer_4(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\graphics\RectangleFactory::$SINGLETON, \org\allbinary\view\ViewPositionBase::$NULL_VIEW_POSITION, \org\allbinary\game\collision\CollidableNeverCollideBehaviorFactory::getInstance_0());
        }
        return self::$NULL_COLLIDABLE_COMPOSITE_LAYER;
    }
    public function jinit_CollidableCompositeLayer_4($name, $layerInfo, $viewPosition, $collidableBaseBehaviorFactory) {
        $this->jinit_AllBinaryGameLayer_3($name, $layerInfo, $viewPosition);
        $this->initFields_CollidableCompositeLayer();
        if ((!\JR::same($collidableBaseBehaviorFactory, \org\allbinary\game\collision\CollidableNeverCollideBehaviorFactory::getInstance_0()))) {
            $this->setCollidableInferface_1($collidableBaseBehaviorFactory->createBehavior_0());
        }
        return $this;
    }
    public function getArtificialIntelligenceInterface_0() {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($this->commonStrings->NOT_IMPLEMENTED, $this);
        return \org\allbinary\ai\ArtificialIntelligence::getInstance_0();
    }
    public function getCollidableInferface_0() {
        return $this->collidableInferface;
    }
    public function setCollidableInferface_1($collidableInferface) {
        $this->collidableInferface = $collidableInferface;
    }
    public function implmentsCollidableInterface_0() {
        return true;
    }
    public function toStringAppend_1($stringBuffer) {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        parent::toStringAppend_1($stringBuffer);
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1($this->getCollidableInferface_0()->toString_0());
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->toStringAppend_1($stringBuffer);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\layer\CollidableCompositeLayer::jclinit();

