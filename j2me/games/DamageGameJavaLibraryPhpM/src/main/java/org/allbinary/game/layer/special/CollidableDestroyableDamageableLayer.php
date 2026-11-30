<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class CollidableDestroyableDamageableLayer extends \org\allbinary\game\layer\CollidableCompositeLayer implements \org\allbinary\game\combat\destroy\DestroyableInterface, \org\allbinary\game\combat\damage\DamageableInterface, \org\allbinary\game\layer\pickup\PickupCompositeInterface, \org\allbinary\game\layer\special\SpecialGameInputInterface {
    public $groupInterface = null;
    public $readyForExplosion = false;
    public $initWidth = 0;
    public $initHeight = 0;
    public $initX = 0;
    public $initY = 0;
    public $initZ = 0;
    public $partInterfaceArrayP = null;
    public $pickupBehavior = null;
    public $allBinaryGameLayerManagerP = null;
    public $isDraggable = false;
    public $isDragged = false;
    public $isDropped = false;
    public static $jci_CollidableDestroyableDamageableLayer = false;
    public static $NULL_COLLIDABLE_DESTROYABLE_DAMAGE_LAYER = null;
    public static $READYFOREXPLOSION = 'ReadyForExplosion: ';

    public static function jclinit() {
        if (self::$jci_CollidableDestroyableDamageableLayer) {
            return;
        }
        self::$jci_CollidableDestroyableDamageableLayer = true;
        self::$NULL_COLLIDABLE_DESTROYABLE_DAMAGE_LAYER = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_CollidableDestroyableDamageableLayer() {
        $this->partInterfaceArrayP = \org\allbinary\game\part\PartInterfaceUtil::getZeroArray_0();
        $this->allBinaryGameLayerManagerP = \org\allbinary\game\layer\AllBinaryGameLayerManager::getNullInstance_0();
        $this->isDraggable = false;
        $this->isDragged = false;
        $this->isDropped = false;
        return $this;
    }
    public static function getNullInstance_0() {
        if ((\JR::same(self::$NULL_COLLIDABLE_DESTROYABLE_DAMAGE_LAYER, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_COLLIDABLE_DESTROYABLE_DAMAGE_LAYER = (new \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer())->jinit_CollidableDestroyableDamageableLayer_4(\org\allbinary\game\identification\BasicGroupFactory::getInstance_0()->NONE_ARRAY, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\graphics\RectangleFactory::$SINGLETON, \org\allbinary\view\ViewPositionBase::$NULL_VIEW_POSITION);
        }
        return self::$NULL_COLLIDABLE_DESTROYABLE_DAMAGE_LAYER;
    }
    public function jinit_CollidableDestroyableDamageableLayer_4($groupInterface, $name, $layerInfo, $viewPosition) {
        $this->jinit_CollidableCompositeLayer_4($name, $layerInfo, $viewPosition, \org\allbinary\game\collision\CollidableNeverCollideBehaviorFactory::getInstance_0());
        $this->initFields_CollidableDestroyableDamageableLayer();
        $this->initWidth = $layerInfo->getWidth_0();
        $this->initHeight = $layerInfo->getHeight_0();
        $this->groupInterface = $groupInterface;
        $this->pickupBehavior = \org\allbinary\game\layer\pickup\PickupBehavior::getNullInstance_0();
        return $this;
    }
    public function initPosition_0() {
        $this->setPosition_3($this->initX, $this->initY, $this->initZ);
    }
    public function initPositionXYZ_3($x, $y, $z) {
        $this->initX = $x;
        $this->initY = $y;
        $this->initZ = $z;
    }
    public function paint_1($graphics) {
        parent::paint_1($graphics);
    }
    public function damage_2($damage, $damageType) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function getDamage_1($damageType) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function isDestroyed_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function getGroupInterface_0() {
        return $this->groupInterface;
    }
    public function setGroupInterface_1($teamInterface) {
        $this->groupInterface = $teamInterface;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        $this->allBinaryGameLayerManagerP = $allBinaryGameLayerManager;
        if (($this->allBinaryGameLayerManagerP === null)) {
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
        }
    }
    public function isReadyForExplosion_0() {
        return $this->readyForExplosion;
    }
    public function setReadyForExplosion_1($isReadyForExplosion) {
        $this->readyForExplosion = $isReadyForExplosion;
    }
    public function getInitWidth_0() {
        return $this->initWidth;
    }
    public function getInitHeight_0() {
        return $this->initHeight;
    }
    public function getInitX_0() {
        return $this->initX;
    }
    public function getInitY_0() {
        return $this->initY;
    }
    public function up_0() {
    }
    public function down_0() {
    }
    public function right_0() {
    }
    public function left_0() {
    }
    public function strafeLeft_0() {
    }
    public function strafeRight_0() {
    }
    public function fire_2($layerManager, $gameKeyEvent) {
    }
    public function special1_2($layerManager, $gameKeyEvent) {
    }
    public function special2_2($layerManager, $gameKeyEvent) {
    }
    public function special3_2($layerManager, $gameKeyEvent) {
    }
    public function special4_2($layerManager, $gameKeyEvent) {
    }
    public function special5_2($layerManager, $gameKeyEvent) {
    }
    public function upAnalog_1($yAnalogValue) {
    }
    public function downAnalog_1($yAnalogValue) {
    }
    public function rightAnalog_1($xAnalogValue) {
    }
    public function leftAnalog_1($xAnalogValue) {
    }
    public function rightTrigger_3($layerManager, $gameKeyEvent, $xAnalogValue) {
    }
    public function leftTrigger_3($layerManager, $gameKeyEvent, $xAnalogValue) {
    }
    public function onDestroyed_1($destroyedEvent) {
    }
    public function getPickupBehavior_0() {
        return $this->pickupBehavior;
    }
    public function setPickupBehavior_1($pickupBehavior) {
        $this->pickupBehavior = $pickupBehavior;
    }
    public function addPart_1($pickedUpLayerInterfaceFactoryInterface) {
    }
    public function setPartInterfaceArray_1($partInterfaceArray) {
        $this->partInterfaceArrayP = $partInterfaceArray;
    }
    public function getPartInterfaceArray_0() {
        return $this->partInterfaceArrayP;
    }
    public function toStringAppend_1($stringBuffer) {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $positionStrings = \org\allbinary\math\PositionStrings::getInstance_0();
        parent::toStringAppend_1($stringBuffer);
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $groupInterfaceArray = $this->getGroupInterface_0();
        $size = \count($groupInterfaceArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1(\JV::toString_0($groupInterfaceArray[$index]));
            $stringBuffer->append_1($commonSeps->COMMA);
        }
        $pickupBehavior = $this->getPickupBehavior_0();
        if (($pickupBehavior !== null)) {
            $stringBuffer->append_1($commonSeps->NEW_LINE);
            $stringBuffer->append_1($pickupBehavior->toString_0());
        }
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1(self::$READYFOREXPLOSION);
        $stringBuffer->appendboolean_1($this->readyForExplosion);
        $stringBuffer->append_1($commonSeps->NEW_LINE);
        $stringBuffer->append_1($this->commonStrings->INIT);
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->X_LABEL);
        $stringBuffer->appendint_1($this->initX);
        $stringBuffer->append_1($positionStrings->Y_LABEL);
        $stringBuffer->appendint_1($this->initX);
        $stringBuffer->append_1($positionStrings->Z_LABEL);
        $stringBuffer->appendint_1($this->initZ);
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->toStringAppend_1($stringBuffer);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::jclinit();

