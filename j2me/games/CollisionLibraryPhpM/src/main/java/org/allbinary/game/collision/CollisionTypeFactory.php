<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollisionTypeFactory extends \java\lang\Object_ {
    public $NONE = null;
    public $DAMAGE = null;
    public $PICKUP = null;
    public $COLLISION = null;
    public static $jci_CollisionTypeFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_CollisionTypeFactory) {
            return;
        }
        self::$jci_CollisionTypeFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\collision\CollisionTypeFactory())->jinit_CollisionTypeFactory_0();
    }

    public function initFields_CollisionTypeFactory() {
        $this->NONE = (new \org\allbinary\game\collision\CollisionType())->jinit_CollisionType_1('None');
        $this->DAMAGE = (new \org\allbinary\game\collision\CollisionType())->jinit_CollisionType_1('Damage');
        $this->PICKUP = (new \org\allbinary\game\collision\CollisionType())->jinit_CollisionType_1('Pickup');
        $this->COLLISION = (new \org\allbinary\game\collision\CollisionType())->jinit_CollisionType_1('Collision');
        return $this;
    }

    public function jinit_CollisionTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CollisionTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\collision\CollisionTypeFactory::jclinit();

