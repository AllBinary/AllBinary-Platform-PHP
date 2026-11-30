<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollidableBaseBehavior extends \java\lang\Object_ implements \org\allbinary\game\collision\CollidableInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $layerCollisionUtil = null;
    public $collidable = false;
    public static $jci_CollidableBaseBehavior = false;

    public static function jclinit() {
        if (self::$jci_CollidableBaseBehavior) {
            return;
        }
        self::$jci_CollidableBaseBehavior = true;
    }

    public function initFields_CollidableBaseBehavior() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->layerCollisionUtil = \org\allbinary\game\collision\LayerCollisionUtil::getInstance_0();
        $this->collidable = true;
        return $this;
    }
    public function jinit_CollidableBaseBehavior_1($collidable) {
        $this->jinit_Object_0();
        $this->initFields_CollidableBaseBehavior();
        $this->collidable = $collidable;
        return $this;
    }
    public function update_0() {
    }
    public function getName_0() {
        return \JR::getClass($this)->getName_0();
    }
    public function setCollidable_1($collidable) {
        $this->collidable = $collidable;
    }
    public function isCollidable_1($ownerLayer) {
        return $this->collidable;
    }
    public function collide_2($ownerLayer, $allbinaryCollidableLayer) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->NOT_IMPLEMENTED)->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->COLON_SEP)->append_1(\JR::getClass($this)->getName_0())->toString_0()));
    }
    public function isCollision_2($ownerLayer, $collisionLayer) {
        return $this->layerCollisionUtil->isCollision_2($ownerLayer, $collisionLayer);
    }
    public function isCollisionInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        return $this->layerCollisionUtil->isCollision_2($ownerLayer, $collidableInterfaceCompositeInterface);
    }
    public function collideInterface_2($ownerLayer, $collidableInterfaceCompositeInterface) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function paint_2($ownerLayer, $graphics) {
    }
    public function getCollisionTypeWith_1($layerInterface) {
        return \org\allbinary\game\collision\CollisionTypeFactory::getInstance_0()->NONE;
    }
}

\org\allbinary\game\collision\CollidableBaseBehavior::jclinit();

